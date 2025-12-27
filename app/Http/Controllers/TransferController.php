<?php

namespace App\Http\Controllers;

use App\Events\TransferEvent;
use App\Models\Receipt;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserNotificationMail;
use App\Mail\ReceiptMail;

use App\Services\ConversionAndTransferService;
use App\Services\StripeCheckoutService;
use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Validation\ValidationException;
use Stripe\Transfer;

class TransferController extends Controller
{

    private StripeCheckoutService $stripeCheckoutService;
    private ConversionAndTransferService $conversionService;

    function __construct(StripeCheckoutService $stripeCheckoutService, ConversionAndTransferService $conversionService)
    {
        $this->stripeCheckoutService = $stripeCheckoutService;
        $this->conversionService = $conversionService;
    }

    // -------------------------------------------------------
    // WALLET → WALLET TRANSFER
    // -------------------------------------------------------
   public function transfer(Request $request)
{
    $validated = $request->validate([
        'sender_iban'   => 'required|string',
        'receiver_iban' => 'required|string',
        'amount'        => 'required|numeric|min:0.01',
    ]);

    $senderIban   = $validated['sender_iban'];
    $receiverIban = $validated['receiver_iban'];
    $amount       = $validated['amount'];

    // Look up accounts first (outside of transaction so we can branch logic)
    $sender   = Account::where('iban', $senderIban)->lockForUpdate()->first();
    $receiver = Account::where('iban', $receiverIban)->lockForUpdate()->first();

    if (!$sender || !$receiver) {
        throw ValidationException::withMessages(['iban' => 'Invalid source or destination IBAN.']);
    }

    if ($sender->id === $receiver->id) {
        throw ValidationException::withMessages(['iban' => 'Cannot transfer to the same account.']);
    }

    // --------------------------
    // INSUFFICIENT FUNDS → STRIPE
    // --------------------------
    // If insufficient funds → redirect to Stripe, sending along the needed data

    if ($sender->balance < $amount) {
        $user_id = auth()->user()->id;
        $email   = auth()->user()->email;

        $needed_amount   = $amount - $sender->balance;
        $needed_currency = ($sender->currency === "LL" ? "LBP" : $sender->currency);

        $session_data = [
            'user_id'          => $user_id,
            'email'            => $email,
            'iban'             => $sender->iban,   // this is the iban that is used for the account that is to top up
            'destination_iban' => $receiver->iban,
            'needed_amount'    => $needed_amount,
            'needed_currency'  => $needed_currency,
        ];

        // Return immediately so Laravel sends redirect
        return $this->stripeCheckoutService->createCheckoutSession($session_data);
    }

    //  Else perform normal transfer logic within transaction
    $transaction = $this->conversionService->transferConvertedAmount($sender, $receiver, $amount);

    // If this is an API / AJAX call → keep returning JSON
    if ($request->expectsJson()) {
        return response()->json([
            'success'     => true,
            'message'     => 'Transfer completed successfully.',
            'transaction' => $transaction,
        ]);
    }

    // Normal web flow → redirect back to dashboard with success message
    return redirect()
        ->route('user.user_dashboard')
        ->with('success', 'Transfer completed successfully.');
}


    public function transferForm()
    {
        return view('stripe.test_transfer');
    }

    public function testBroadcastForm()
    {
        return view('stripe.test_broadcast');
    }

    public function testBroadcast(Request $request)
    {
        broadcast(new TransferEvent($request->message, 1))->toOthers();
        return response()->json(['return_message' => 'event sent']);
    }

    // -------------------------------------------------------
    // WALLET → PERSON TRANSFER (Receipt System)
    // -------------------------------------------------------
    public function transferToPerson(Request $request)
    {
        $request->validate([
            'sender_iban'       => 'required|exists:accounts,iban',
            'receiver_full_name'=> 'required|string|max:255',
            'receiver_email'    => 'required|email',
            'amount'            => 'required|numeric|min:0.01',
        ]);

        $sender = Account::where('iban', $request->sender_iban)->first();

        if (!$sender) {
            return back()->withErrors(['sender_iban' => 'Invalid sender IBAN.']);
        }


        if ($sender->balance < $request->amount) {

            $user_id = auth()->user()->id;
            $email = auth()->user()->email;

            $needed_amount = $request->amount - $sender->balance;
            $needed_currency = ($sender->currency === 'LL' ? 'LBP' : $sender->currency);

            $session_data = [
                'user_id'           => $user_id,
                'email'             => $email,
                'iban'              => $sender->iban,
                'destination_iban'  => $sender->iban,
                'needed_amount'     => $needed_amount,
                'needed_currency'   => $needed_currency,
            ];

            return $this->stripeCheckoutService->createCheckoutSession($session_data);
        }

        // Deduct
        $sender->decrement('balance', $request->amount);

        // Generate unique MTC
        $mtc = 'MTC-' . strtoupper(bin2hex(random_bytes(4)));
        // Auto add to beneficiaries if email not found
        $exists = \App\Models\Beneficiary::where('money_me_user_id', auth()->id())
            ->where('email', $request->receiver_email)
            ->first();

        if (!$exists) {
            \App\Models\Beneficiary::create([
                'money_me_user_id' => auth()->id(),
                'full_name' => $request->receiver_full_name,
                'email' => $request->receiver_email,
                'nickname' => $request->receiver_full_name, // or blank
                'currency' => $sender->currency
            ]);
        }

        // Create receipt
        $receipt = Receipt::create([
            'money_me_user_id'   => auth()->user()->id,
            'sender_full_name'   => auth()->user()->first_name . " " . auth()->user()->last_name,
            'sender_iban'        => $sender->iban,
            'receiver_full_name' => $request->receiver_full_name,
            'receiver_email'     => $request->receiver_email,
            'amount'             => $request->amount,
            'currency'           => $sender->currency,
            'mtc_code'           => $mtc,
            'status'             => 'pending',
        ]);
        Transaction::create([
        'sender_account_id'   => $sender->id,
        'receiver_account_id' => null,             // wallet → person
        'reference_id'        => $receipt->id,     // link it to receipt
        'type'                => 'wtp-transfer',   // wallet to person
         'amount'              => $request->amount,
        'currency'            => $sender->currency,
        'status'              => 'completed',
        'exchange_rate'       => 1.0, //meshen mafi receiver currency aw shi
        'fee'                 => 0.0, // meshen lreal fees hene lama yes7ab l agent , b aleb l receipts
        ]);
        // Send email
        Mail::to($receipt->receiver_email)->send(
            new ReceiptMail("
                You have received a MoneyMe transfer from {$receipt->sender_full_name}.

                Amount: {$receipt->amount} {$receipt->currency}
                MTC Code: {$receipt->mtc_code}

                Show this code to any MoneyMe Agent to claim your funds.
            ")
        );

        return redirect()->back()->with('success', 'Transfer created. Email sent to recipient!');
    }
public function showTransferToPerson($beneficiary_id = null)
{
    $user = auth()->user();

    $beneficiaries = \App\Models\Beneficiary::where('money_me_user_id', $user->id)->get();

    $selected = null;

    if ($beneficiary_id) {
        $selected = $beneficiaries->where('id', $beneficiary_id)->first();
    }

    return view('user.transfer_person', compact('beneficiaries', 'selected'));
}

}
