<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\MoneyMeUser;
use Illuminate\Http\Request;

class MigrationsTestController extends Controller
{

    public function getAccounts()
    {
       $accounts = Account::all();
       return response()->json($accounts);
    }

    public function getMoneyMeUsersWithAccounts()
    {
        // note that you can change this so that you can eager load different aspects of the user
        $relations = ["getAccounts", "getIdCard"];
//        $relations = ["getAccounts"];
//        $relations = ["getIdCard"];
//        $relations = [];
        $users = MoneyMeUser::with($relations)->get();
        return response()->json($users);
    }

    // this is to be able to get the user from the account
    public function getUserForAccount()
    {
        $account = Account::find(1);
        $user = $account->getMoneyMeUser;
        return response()->json($user);
    }

    public function getTransactions()
    {
        $account = Account::find(1);
        $transactionsAsSender = $account->getTransactionsAsSender;
        $transactionsAsReceiver = $account->getTransactionsAsReceiver;

        return response()->json([
            'as_sender' => $transactionsAsSender,
            'as_receiver' => $transactionsAsReceiver
        ]);
    }

}

