<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\RefundRequest;

class RefundController extends Controller
{
    public function requestRefund($transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);

        if ($transaction->getSenderAccount->money_me_user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        if (RefundRequest::where('transaction_id', $transactionId)->exists()) {
            return back()->with('error', 'Refund request already sent.');
        }

        RefundRequest::create([
            'transaction_id' => $transaction->id,
            'user_id'        => auth()->id(),
            'status'         => 'pending',
        ]);

        return back()->with('success', 'Refund request has been sent to the admin.');
    }
}
