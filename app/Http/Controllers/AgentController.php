<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AgentCashout;
use App\Models\Receipt;
use App\Models\Account;
use App\Models\AgentCashin;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function cashout(Request $request)
    {
        $request->validate([
            'mtc_code' => 'required|string'
        ]);

        $receipt = Receipt::where('mtc_code', $request->mtc_code)->first();

        if (!$receipt) {
            return back()->withErrors(['mtc_code' => 'Invalid MTC code']);
        }

        if ($receipt->status === 'claimed') {
            return back()->withErrors(['mtc_code' => 'This transfer has already been claimed']);
        }

//        $fee = round($receipt->amount * 0.02, 2);
          // 3ti lal agent wa2ta ya3ml cashout
          $fee = round($receipt->amount * Auth::user()->getAgent->commission_rate, 2);

        $receipt->update([
            'status' => 'claimed',
            'updated_at' => now(),
        ]);

        $cashout = AgentCashout::create([
            'agent_id'          => auth()->user()->id,
            'receipt_id'        => $receipt->id,
            'sender_full_name'  => $receipt->sender_full_name,
            'sender_iban'       => $receipt->sender_iban,
            'receiver_full_name'=> $receipt->receiver_full_name,
            'amount'            => $receipt->amount,
            'agent_fee'         => $fee,
            'currency'          => $receipt->currency,
        ]);

        $agentAccount = Account::where('money_me_user_id', auth()->user()->id)->first();

        if ($agentAccount) {
            $agentAccount->increment('balance', $fee);
        }

        return back()->with('success', "Cashout completed! Agent profit: $fee {$receipt->currency}");
    }
    public function dashboard()
    {
        $cashouts = AgentCashout::where('agent_id', auth()->user()->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('agent.agent_dashboard', compact('cashouts'));
    }
    public function cashin(Request $request)
    {
        $request->validate([
            'user_iban' => 'required|exists:accounts,iban',
            'amount'    => 'required|numeric|min:1'
        ]);

        $account = Account::where('iban', $request->user_iban)->first();

        $fee = round($request->amount * 0.02, 2);

        $account->increment('balance', $request->amount);

        $agentAccount = Account::where('money_me_user_id', auth()->user()->id)->first();
        if ($agentAccount) {
            $agentAccount->increment('balance', $fee);
        }

        AgentCashin::create([
            'agent_id'        => auth()->user()->id,
            'user_account_id' => $account->id,
            'user_iban'       => $account->iban,
            'amount'          => $request->amount,
            'agent_fee'       => $fee,
            'currency'        => $account->currency,
        ]);

        return back()->with('success', 'Cash-in completed successfully!');
    }
    public function incomingTransfers()
    {
        $receipts = Receipt::where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('agent.incoming_transfers', compact('receipts'));
    }
    public function commissions()
    {
        $agentId = auth()->user()->id;

        $total = AgentCashout::where('agent_id', $agentId)->sum('agent_fee')
                + AgentCashin::where('agent_id', $agentId)->sum('agent_fee');

        $monthly_cashout = AgentCashout::where('agent_id', $agentId)
                                ->whereMonth('created_at', now()->month)
                                ->sum('agent_fee');

        $monthly_cashin = AgentCashin::where('agent_id', $agentId)
                                ->whereMonth('created_at', now()->month)
                                ->sum('agent_fee');

        $monthly_total = $monthly_cashout + $monthly_cashin;

        $transaction_count =
            AgentCashout::where('agent_id', $agentId)->count()
            + AgentCashin::where('agent_id', $agentId)->count();

        return view('agent.commissions', compact(
            'total', 'monthly_total', 'transaction_count'
        ));
    }
    public function transactions()
    {
        $agentId = auth()->user()->id;

        $cashouts = AgentCashout::where('agent_id', $agentId)
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'cashouts_page');

        $cashins = AgentCashin::where('agent_id', $agentId)
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'cashins_page');


        return view('agent.transactions', compact('cashouts', 'cashins'));
    }

    public function addExtraInfoForm() {
        return view('agent.extra_agent_info');
    }

    public function addExtraInfo(Request $request) {
        $request->validate([
            'commission_rate' => 'required|numeric|min:0|max:100',
            'location' => 'required|string|max:255',
        ]);


        $current_user_id = auth()->user()->id;

        $agent = \App\Models\Agent::where('money_me_user_id', $current_user_id)->first();

        if (!$agent) {
            return back()->withErrors(['general' => 'Agent record not found.']);
        }

        $agent->commission_rate = $request->commission_rate;
        $agent->location = $request->location;
        $agent->active = true;
        $agent->save();

        return redirect()->route('agent.agent_dashboard')->with('success', 'Extra information added successfully!');
    }

}
