<?php

namespace App\Services;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeCheckoutService
{

    public function createCheckoutSession($session_data)
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        $currency = $session_data['needed_currency'];

        $amount = in_array( $session_data['needed_currency'], ["USD", "EUR"]) ?
            $session_data['needed_amount'] * 100 :
            $session_data['needed_amount'];

        $session = \Stripe\Checkout\Session::create([
            'mode' => 'payment',
            'customer_email' => $session_data['email'],
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => $currency,
                    'unit_amount' => $amount,  // here the amount is considered as cents, so we need to multiply by 100
                    'product_data' => [
                        'name' => 'MoneyMe Wallet Top-Up',
                    ],
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'user_id' => $session_data['user_id'],
                'topup_amount' => $session_data['needed_amount'],
                'topup_currency' => $session_data['needed_currency'],
                'iban' => $session_data['iban'],
                'destination_iban' => $session_data['destination_iban'],
            ],
            'success_url' =>  route('stripe.success'),
//            'cancel_url' => route('stripe.cancel'),
            'cancel_url' => url()->previous()
        ]);

        return redirect($session->url);
    }
}
