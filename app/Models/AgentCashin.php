<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentCashin extends Model
{
    protected $fillable = [
        'agent_id',
        'user_account_id',
        'user_iban',
        'amount',
        'agent_fee',
        'currency',
    ];

    public function agent() {
        return $this->belongsTo(MoneyMeUser::class, 'agent_id');
    }

    public function account() {
        return $this->belongsTo(Account::class, 'user_account_id');
    }
}
