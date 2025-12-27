<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        "money_me_user_id",
        "iban",
        "currency",
        "balance"
    ];

    public function getMoneyMeUser()
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id', 'id');
    }

    public function getTransactionsAsSender()
    {
        return $this->hasMany(Transaction::class, 'sender_account_id', 'id');
    }

    public function getTransactionsAsReceiver()
    {
        return $this->hasMany(Transaction::class, 'receiver_account_id', 'id');
    }

    public function getAgent(){
        return $this->hasOne(Agent::class);
    }
}
