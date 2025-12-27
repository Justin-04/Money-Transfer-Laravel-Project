<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        "money_me_user_id",
        "location",
        "commission_rate",
        "active"
    ];

    public function getMoneyMeUser()
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id', 'id');
    }
}
