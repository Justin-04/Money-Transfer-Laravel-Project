<?php

use App\Http\Controllers\GoogleMapsController;
use http\Client\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\LinkedInAuthController;
use App\Http\Controllers\MoneyMeUserController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\IdParserController;
use App\Http\Controllers\AgentController;
use App\Models\Account;
use App\Models\Transaction;

use App\Http\Controllers\PusherController;
use App\Http\Controllers\ReviewController;
use Symfony\Component\Console\Input\Input;
use App\Http\Controllers\BeneficiaryController;

// ================================
// HOME
// ================================
Route::get('/', fn() => view('welcome'));


// ================================
// AUTH ROUTES
// ================================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/signup', [AuthController::class, 'signupForm'])->name('signup.form');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.submit');

Route::post('/logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

// Google OAuth
Route::get('/auth/google/login', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callbackForBlade'])->name('auth.google.callback');

// LinkedIn OAuth
Route::get('/auth/linkedin/login', [LinkedInAuthController::class, 'redirect'])->name('auth.linkedin.redirect');
Route::get('/auth/linkedin/callback', [LinkedInAuthController::class, 'callbackForBlade'])->name('auth.linkedin.callback');

// OCR
Route::post("/parse", [IdParserController::class, "parse"])->name("parse-id-card");


// ================================
// DASHBOARDS
// ================================
Route::middleware(['auth'])->group(function () {


    Route::get("/user-dashboard", [MoneyMeUserController::class, "userDashboard"])
        ->name("user.user_dashboard")
        ->middleware('role:user');

    Route::get('/transactions-view', [MoneyMeUserController::class, 'viewTransactions'])
        ->name('user.transactions')
        ->middleware('role:user');

    Route::get("/agent/dashboard", [MoneyMeUserController::class, "agentDashboard"])
        ->name("agent.agent_dashboard")
        ->middleware('role:agent');

    Route::get("/admin-dashboard", [\App\Http\Controllers\AdminController::class, "adminDashboard"])
        ->name("admin.admin_dashboard")
        ->middleware(['auth', 'role:admin']);


    Route::get('/admin/search-users', [AdminController::class, 'searchUsers']);


    Route::post('/users/{id}/activate', [\App\Http\Controllers\AdminController::class, 'activate'])
        ->name('users.activate')
        ->middleware(['auth', 'role:admin']);
    Route::post('/users/{id}/deactivate', [\App\Http\Controllers\AdminController::class, 'deactivate'])
        ->name('users.deactivate')
        ->middleware(['auth', 'role:admin']);

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

// Route::get('/', [PusherController::class, 'index']);
// Route::post('/broadcast', [PusherController::class, 'indbroadcast']);
// Route::post('/receive', [PusherController::class, 'receive']);

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    Route::get('/accounts', fn() => Account::all());
    Route::get('/transactions', fn() => Transaction::with(['getSenderAccount', 'getReceiverAccount'])->get());
    Route::post('/transfer', [TransferController::class, 'transfer'])->name('transfer.submit');
    Route::get("/apply-for-activation", [\App\Http\Controllers\MoneyMeUserController::class, "applyForActivation"])
        ->name("user.apply_for_activation")
        ->middleware(['auth', 'role:user,agent']);

    Route::get('/topup', [\App\Http\Controllers\StripeController::class, 'topupForm'])
        ->name('user.topup')
        ->middleware(['auth', 'role:user']);

    Route::post('/topup', [\App\Http\Controllers\StripeController::class, 'createTopupSession'])
        ->name('user.topup.submit')
        ->middleware(['auth', 'role:user']);

    Route::post("/apply-for-activation", [\App\Http\Controllers\IdParserController::class, "upload"])
        ->name("id.activate.submit")
        ->middleware(['auth', 'role:user,agent']);

   Route::get('/transfer-to-person/{beneficiary_id?}',
    [App\Http\Controllers\TransferController::class, 'showTransferToPerson']
)->name('transfer.person.form')->middleware(['auth', 'role:user']);


    Route::post('/transfer-to-person', [TransferController::class, 'transferToPerson'])
        ->name('transfer.person')
        ->middleware(['auth', 'role:user']);

    // Wallet → Wallet form
    Route::get("/transfer-wallet", fn() => view("user.transfer_wallet"))
        ->name("transfer.wallet")
        ->middleware('role:user');

    // ⭐ Rating route
    Route::post('/rate', [ReviewController::class, 'store'])
        ->name('user.rate.store')
        ->middleware(['auth', 'role:user']);

    // ⭐ REFUND REQUEST (User)
    Route::post('/refund/{transactionId}', [\App\Http\Controllers\RefundController::class, 'requestRefund'])
        ->name('refund.request')
        ->middleware(['auth', 'role:user']);
// ⭐ BENEFICIARIES (Add + List + Delete)
Route::middleware(['auth', 'role:user'])->group(function () {

    // View all beneficiaries
    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])
        ->name('beneficiaries.index');

    // Store a new beneficiary
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])
        ->name('beneficiaries.store');

    // Delete beneficiary
    Route::delete('/beneficiaries/{id}', [BeneficiaryController::class, 'destroy'])
        ->name('beneficiaries.destroy');

});

});


// ================================
// APPLY FOR ACTIVATION (USER/AGENT ONLY)
// ================================
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get("/apply-for-activation", [MoneyMeUserController::class, "applyForActivation"])
        ->name("apply.for.activation");

    Route::post("/apply-for-activation", [IdParserController::class, "upload"])
        ->name("id.activate.submit");
});


// ================================
// TRANSFER ROUTES
// ================================
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::post('/transfer', [TransferController::class, 'transfer'])
        ->name('transfer.submit');

    Route::get('/transfer-form', [TransferController::class, 'transferForm'])
        ->name('transfer.submit-form');
});


// ================================
// STRIPE ROUTES
// ================================
Route::get('/success', [StripeController::class, 'stripeSuccessForm'])->name('stripe.success');
Route::get('/cancel', [StripeController::class, 'stripeCancelForm'])->name('stripe.cancel');
Route::post('/stripe-webhook', [StripeController::class, 'handleWebhook'])->name('stripe.handle_webhook');


// ⭐ ADMIN — REFUND MANAGEMENT
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/refunds', [\App\Http\Controllers\AdminRefundController::class, 'index'])
        ->name('admin.refunds.index');

    Route::post('/admin/refunds/{id}/approve', [\App\Http\Controllers\AdminRefundController::class, 'approve'])
        ->name('admin.refunds.approve');

    Route::post('/admin.refunds/{id}/decline', [\App\Http\Controllers\AdminRefundController::class, 'decline'])
        ->name('admin.refunds.decline');

});
 Route::post('/refunds/{id}/update', [\App\Http\Controllers\AdminController::class, 'updateRefund'])
        ->name('refunds.update')
        ->middleware(['auth', 'role:admin']);


// ================================
// TEST ROUTES
// ================================
Route::get('/accounts', fn() => Account::all());
Route::get('/transactions', fn() => Transaction::with(['getSenderAccount', 'getReceiverAccount'])->get());
Route::get('/broadcast-test', [TransferController::class, 'testBroadcastForm']);
Route::post('/broadcast-submit', [TransferController::class, 'testBroadcast'])->name('test_broadcast');

Broadcast::routes(['middleware' => ['auth']]);

// this endpoint will be hit when the beam's client from the blade view will send a get request to get a beams token
Route::middleware('auth:web')->get('/pusher/beams-auth', [App\Http\Controllers\BeamsController::class, 'getBeamsToken']);

//agent routes
Route::post('/agent/cashout', [AgentController::class, 'cashout'])->name('agent.cashout');
Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.agent_dashboard')->middleware(['auth', 'role:agent']);;
Route::post('/agent/cashin', [AgentController::class, 'cashin'])->name('agent.cashin');
Route::get('/agent/incoming-transfers', [AgentController::class, 'incomingTransfers'])
    ->name('agent.incoming_transfers');
Route::get('/agent/commissions', [AgentController::class, 'commissions'])
    ->name('agent.commissions');
Route::get('/agent/transactions', [AgentController::class, 'transactions'])
    ->name('agent.transactions');
// this is a route to see if the middleware for checking the activation status works
Route::get('/activation_test', function () {
    return "Your account is activated";
})->middleware("activation");


// MAPS
Route::post('/agent/maps/save', [GoogleMapsController::class, 'saveLocation'])->name('save.agent.location')
    ->middleware('auth', 'role:agent');

Route::get('/agent/maps', [GoogleMapsController::class, 'agentMaps'])->name('agent.maps')
    ->middleware('auth', 'role:agent');

Route::get('/agent/extra-info-form', [AgentController::class, 'addExtraInfoForm'])->name('agent.extra_info.form')
    ->middleware('auth', 'role:agent');

Route::post('/agent/extra-info-store', [AgentController::class, 'addExtraInfo'])->name('agent.extra_info.store')
    ->middleware('auth', 'role:agent');

Route::get('/user/map', [GoogleMapsController::class, 'usersMaps'])->name('user.maps');

// Route::get('/', [PusherController::class, 'index']);
// Route::post('/broadcast', [PusherController::class, 'indbroadcast']);
// Route::post('/receive', [PusherController::class, 'receive']);

