<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Services\ConversionAndTransferService;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Request;

class StripeController extends Controller
{
    private ConversionAndTransferService $conversionService;
    private StripeCheckoutService $stripe;

    // use di to inject the conversion service so that we can optionally modify the flow later to continue the transaction right after the webhook
    public function __construct(
        ConversionAndTransferService $conversionService,
        StripeCheckoutService $stripe
    ) {
        $this->conversionService = $conversionService;
        $this->stripe = $stripe;
    }

    public function stripeSuccessForm()
    {
        return view('stripe.success');
    }

    public function stripeCancelForm()
    {
        return view('stripe.cancel');
    }

    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = env('STRIPE_WEBHOOK_SECRET'); // from Stripe Dashboard

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Exception $e) {
            return response('Webhook Error', 400);
        }

        if ($event->type === 'checkout.session.completed') {

            // retrieve the session object
            $session = $event->data->object;

            // Retrieve metadata that we sent when we created the checkout session
            // those are needed for later if we would like to convert rates right here also.
            // Read metadata
            $userId          = $session->metadata->user_id; // id of the user who is topping up
            $amount          = $session->metadata->topup_amount; // amount to top up with
            $currency        = $session->metadata->topup_currency; // currency of the amount to top up
            $iban            = $session->metadata->iban; // iban of the account to top up
            $destinationIban = $session->metadata->destination_iban; // iban of the account that we originally wanted to send to

            /*
            /// todo: Also receive the destination iban,
            /// todo: so that you can transfer money with converted currency right from here using the service
            /// todo: This would only be done if you would like the webhook to top-up and then make the transaction immediately
            /// todo: without redirecting the user to the page where he re-clicks the 'transfer money' button
            $account = \App\Models\Account::where('iban', $iban)
                ->first();
            $destination_account = \App\Models\Account::where('iban', $destination_iban)
                ->first();
            // instead of redirection to the page where the user to click on 'transfer' again after his account
            // got topped up, the transaction will automatically be done by the webhook and the user will be redirected to
            // the success dashboard right away.
            return $this->conversionAndTransferService->transferConvertedAmount(
                $account,
                $destination_account,
                $amount);
              */

            // Update the user's in-app balance, if the account that the user wants to top up exists
            // get the sender account
            $account = Account::where('money_me_user_id', $userId)
                              ->where('iban', $iban)
                              ->first();

            if ($account) {

                // add funds
                $account->increment('balance', $amount);

                // create a transaction for the top-up, since it's a type of transaction
                Transaction::create([
                    'sender_account_id'   => null,
                    'receiver_account_id' => $account->id,
                    'reference_id'        => -1,
                    'type'                => 'deposit',
                    'amount'              => $amount,
                    'currency'            => $currency,
                    'status'              => 'completed',
                    'exchange_rate'       => 1.0,
                    'fee'                 => 0.0,
                ]);
            }
        }

        return redirect()->route('stripe.success');
    }

    public function topupForm()
    {
        return view('user.topup');
    }

    public function createTopupSession(Request $request)
    {
        $request->validate([
            'iban'   => 'required|exists:accounts,iban',
            'amount' => 'required|numeric|min:1',
        ]);

        $account = Account::where('iban', $request->iban)->first();

        $sessionData = [
            'email'            => auth()->user()->email,
            'user_id'          => auth()->id(),
            'needed_amount'    => $request->amount,
            'needed_currency'  => ($account->currency === 'LL' ? 'LBP' : $account->currency),
            'iban'             => $account->iban,
            'destination_iban' => $account->iban,
        ];

        return $this->stripe->createCheckoutSession($sessionData);
    }
}
