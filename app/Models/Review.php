<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'money_me_user_id',
        'rating',
        'review',
    ];
}
