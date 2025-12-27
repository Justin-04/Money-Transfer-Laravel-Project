<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCashout extends Model
{
    protected $fillable = [
        'agent_id',
        'receipt_id',
        'sender_full_name',
        'sender_iban',
        'receiver_full_name',
        'amount',
        'agent_fee',
        'currency',
    ];

    public function agent() {
        return $this->belongsTo(MoneyMeUser::class, 'agent_id');
    }

    public function receipt() {
        return $this->belongsTo(Receipt::class);
    }
}
