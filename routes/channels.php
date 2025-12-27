<?php

use App\Models\Account;
use Illuminate\Support\Facades\Broadcast;

//Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//    return (int) $user->id === (int) $id;
//});

//Broadcast::channel('transfer-channel.{account_id}', function ($user, $account_id) {
//    // if the user owns the account, allow access to the channel, so that he can receive the notification about the transfer
//    return $user->accounts()->where('id', $account_id)->exists();
//});

Broadcast::channel('transfer-channel.{account_id}', function ($user, $account_id) {
    return Account::where('money_me_user_id', $user->id)
        ->where('id', $account_id)
        ->exists();
});

