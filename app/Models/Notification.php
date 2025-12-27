<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{

    protected $fillable = [
        "money_me_user_id",
        "message",
        "is_read"
    ];

    public function getMoneyMeUser()
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id', 'id');
    }
}
