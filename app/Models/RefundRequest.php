<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundRequest extends Model
{
    protected $fillable = [
        'transaction_id',
        'user_id',
        'status',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function user(): BelongsTo
    {
        // assuming your user model is MoneyMeUser and table is money_me_users
        return $this->belongsTo(MoneyMeUser::class, 'user_id');
    }
}
