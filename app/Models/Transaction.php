<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        "sender_account_id",
        "receiver_account_id",
        "reference_id",
        "type",
        "amount",
        "currency",
        "status",
        "exchange_rate",
        "fee"
    ];

   public function getSenderAccount()
   {
         return $this->belongsTo(Account::class, 'sender_account_id', 'id');
   }

    public function getReceiverAccount()
    {
            return $this->belongsTo(Account::class, 'receiver_account_id', 'id');
    }
public function refundRequest()
{
    return $this->hasOne(\App\Models\RefundRequest::class);
}

}
