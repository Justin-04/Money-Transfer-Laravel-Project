<?php

namespace App\Services;

use App\Models\RefundRequest;
use DB;
use App\Models\MoneyMeUser;

class AdminDashboardService
{
    public function getUsers()
    {
        return MoneyMeUser::select(
                'money_me_users.id',
                'money_me_users.first_name',
                'money_me_users.last_name',
                'money_me_users.email',
                'money_me_users.role',
                'money_me_users.is_active',
                'id_cards.date_of_birth',
                'id_cards.expiry_date',
                'id_cards.gender',
                'id_cards.address',
            )
            ->leftJoin('id_cards', 'money_me_users.id', '=', 'id_cards.money_me_user_id')
            ->where('money_me_users.role', '!=', 'admin')
            ->orderBy('is_active', 'asc')
            ->get();
    }

    public function getRefundsRequests()
    {
        return RefundRequest::select(
                'refund_requests.id',
                'refund_requests.transaction_id',
                'refund_requests.status',
                'refund_requests.created_at',
                'money_me_users.first_name',
                'money_me_users.last_name',
                'money_me_users.email',
                'transactions.amount',
                'transactions.type'
            )
            ->join('money_me_users', 'refund_requests.user_id', '=', 'money_me_users.id')
            ->join('transactions', 'refund_requests.transaction_id', '=', 'transactions.id')
            ->orderBy('refund_requests.status', 'asc')
            ->orderBy('refund_requests.created_at', 'desc')
            ->get();
    }

    public function getActiveCount()
    {
        return MoneyMeUser::where('is_active', 1)
            ->where('role', '!=', 'admin')
            ->count();
    }

    public function getInactiveCount()
    {
        return MoneyMeUser::where('is_active', 0)
        ->where('role', '!=', 'admin')
        ->count();
    }

    public function getUsersPerRole()
    {
        return MoneyMeUser::select('role', DB::raw('count(*) as total'))
            ->where('role', '!=', 'admin')
            ->groupBy('role')
            ->get();
    }

    public function getTransactionsPerDay()
    {
        return DB::table('transactions')
            ->selectRaw('
                DATE(created_at) as date,
                SUM(CASE WHEN type = "deposit" THEN 1 ELSE 0 END) as deposit,
                SUM(CASE WHEN type = "wtw-transfer" THEN 1 ELSE 0 END) as wtw,
                SUM(CASE WHEN type = "wtp-transfer" THEN 1 ELSE 0 END) as wtp
            ')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'), 'ASC')
            ->get();
    }
}
