<?php

namespace App\Http\Controllers;

use App\Models\MoneyMeUser;
use Illuminate\Http\Request;
use App\Models\Receipt;
use App\Models\Transaction;

use Illuminate\Support\Facades\Hash;

class MoneyMeUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // hone rajj3nehoun bala eager loading the cards
        $users = MoneyMeUser::all();
        return response()->json($users);

        // here with() eager loads the relationship defined in the MoneyMeUser model
        // I did this in case we needed to eager load them at some point, for now I will use lazy loading
//        $users = MoneyMeUser::with('getIdCard')->get();
//        return response()->json($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // here is where the logic for the ocr should happen, maybe call some service that makes use of a third party api

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // here with() eager loads the relationship defined in the MoneyMeUser model
        $user = MoneyMeUser::find($id)->with('getIdCard')->first();
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function userDashboard()
    {
       return view("user.user_dashboard");
    }

    public function agentDashboard()
    {
        return view("agent.agent_dashboard");
    }

    
    public function applyForActivation()
    {
        return view("user.apply_for_activation");
    }

    public function getIdCardImage()
    {
        return "This is your id card";
    }
public function viewTransactions()
{
    $user = auth()->user();

    // Get all user's accounts
    $accountIds = $user->getAccounts->pluck('id')->toArray();

    // 🔹 Wallet → Wallet transfers
    $walletTransfers = Transaction::whereIn('sender_account_id', $accountIds)
        ->where('type', 'wtw-transfer')
        ->orderBy('created_at', 'desc')
        ->with('refundRequest')
        ->get();

    // 🔹 Wallet → Person transfers (stored in receipts)
    $personTransfers = \App\Models\Receipt::where('money_me_user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

    return view('user.transactions', compact('walletTransfers', 'personTransfers'));
}


}
