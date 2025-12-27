<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'money_me_user_id',
        'sender_full_name',
        'sender_iban',
        'receiver_full_name',
        'receiver_email',
        'amount',
        'currency',
        'mtc_code',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id');
    }
}
