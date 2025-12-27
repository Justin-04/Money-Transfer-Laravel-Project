<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentLocation extends Model
{
    protected $fillable = [
        'money_me_user_id',
        'longitude',
        'latitude',
    ];


      public function getMoneyMeUser()
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id', 'id');
    }

}
