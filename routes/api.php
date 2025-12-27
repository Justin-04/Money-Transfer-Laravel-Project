<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/user', function (Request $request) {
    return "Hello there";
});

Route::get('/test', function (Request $request) {
    return response()->json(['message' => 'Test endpoint is working!']);
});

Route::apiResource('/money_me-users', App\Http\Controllers\MoneyMeUserController::class);

Route::get('/get-accounts', [App\Http\Controllers\MigrationsTestController::class, "getAccounts"]);
Route::get('/get-users-with-accounts', [App\Http\Controllers\MigrationsTestController::class, "getMoneyMeUsersWithAccounts"]);
Route::get('/get-user-from-account', [App\Http\Controllers\MigrationsTestController::class, "getUserForAccount"]);
