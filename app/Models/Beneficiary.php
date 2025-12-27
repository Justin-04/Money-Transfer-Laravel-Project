<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Beneficiary extends Model
{
    protected $fillable = [
        'money_me_user_id',
        'full_name',
        'email',
        'nickname',
        'currency',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(MoneyMeUser::class, 'money_me_user_id');
    }
}
