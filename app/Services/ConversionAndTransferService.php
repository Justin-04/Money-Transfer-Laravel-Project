<?php

namespace App\Services;
use App\Events\TransferEvent;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Pusher\PushNotifications\PushNotifications;


class ConversionAndTransferService
{

    public function getConvertedAmountAndRate(string $from, string $to, $amount): array
    {
        if ($from === $to) {
            return [$amount, 1.0];
        }

        if ($to == 'LL') {
            $to = 'LBP';
        }

        $response = Http::withoutVerifying()->get('https://api.exchangerate.host/convert', [
            'from' => $from,
            'to' => $to,
            'amount' => $amount ,
            'access_key' => env('EXCHANGE_RATE_API_KEY'),
        ]);

        // log out the response
        \Laravel\Prompts\info($response);

        if ($response->failed() || !$response->json('result')) {
            throw ValidationException::withMessages(['amount' => 'Unable to fetch the converted amount']);
        }

        $convertedAmount =  (float) $response->json('result');
        $exchange_rate =  (float) $response->json('info.quote');

        return [$convertedAmount, $exchange_rate];
    }

    public function transferConvertedAmount($sender, $receiver, $amount){

        $transaction = DB::transaction(function () use ($sender, $receiver, $amount) {
            $results = $this->getConvertedAmountAndRate($sender->currency, $receiver->currency, $amount);
            $convertedAmount = $results[0];
            $exchange_rate = $results[1];

            $fee = round($amount * 0.01, 2);

            $sender->decrement('balance', $amount + $fee);
            $receiver->increment('balance', $convertedAmount);

            // Broadcast event to notify the receiver, this is done via pusher channels
            $message = "You have received " . number_format($convertedAmount, 2) . " " . $receiver->currency . " from account " . $sender->iban . ".";
            broadcast(new TransferEvent($message, $receiver->id))->toOthers();


            // using the account of the person that we are sending to, retrieve the user of that account, then the id of that user
            $receiver_user_id = $receiver->getMoneyMeUser->id;

            // instantiate beam's client, using the env variables for instance id and secret key
            $beamsClient = new PushNotifications(array(
                "instanceId" => env('PUSHER_BEAMS_INSTANCE_ID'),
                "secretKey" => env('PUSHER_BEAMS_SECRET_KEY'),
            ));

            // Now also send a notification via pusher beams, so that if the user is offline, he will get an os level notification
            $publishResponse = $beamsClient->publishToUsers(
                array($receiver_user_id . ""),
                array(
                    "web" => array(
                        "notification" => array(
                            "title" => "Money Received",
                            "body" => $message,
                        )
                    )
                ));

            return Transaction::create([
                'sender_account_id' => $sender->id,
                'receiver_account_id' => $receiver->id,
                'reference_id' => $this->generateReference(),
                'type' => 'wtw-transfer',
                'amount' => $amount,
                'currency' => $sender->currency,
                'status' => 'completed',
                'exchange_rate' => $exchange_rate,
                'fee' => $fee,
            ]);
        });

//        $message = "You have received money";
//        broadcast(new TransferEvent($message, $receiver->id))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Transfer completed successfully.',
            'transaction' => $transaction,
        ]);
    }
    // Helper to generate a transaction reference ID
    private function generateReference(): string
    {
        return 'TXN-' . strtoupper(bin2hex(random_bytes(4)));
    }

}
