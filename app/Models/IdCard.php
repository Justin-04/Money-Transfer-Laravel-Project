<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdCard extends Model
{
    protected $fillable = [
        'id_number',
        'first_name',
        'last_name',
        'date_of_birth',
        'expiry_date',
        'gender',
        'address',
        'image_path',
        'money_me_user_id',
    ];

    public function getMoneyMeUser(){
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id', 'id');
    }
}
