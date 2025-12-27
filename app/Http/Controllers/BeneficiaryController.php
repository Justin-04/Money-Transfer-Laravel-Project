<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $beneficiaries = Beneficiary::where('money_me_user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.beneficiaries', compact('beneficiaries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'nickname'  => 'nullable|string|max:255',
            'currency'  => 'required|in:USD,EUR,LL',
        ]);

        Beneficiary::create([
            'money_me_user_id' => auth()->id(),
            'full_name'        => $request->full_name,
            'email'            => $request->email,
            'nickname'         => $request->nickname,
            'currency'         => $request->currency,
        ]);

        return back()->with('success', 'Beneficiary added successfully.');
    }

    public function destroy(Beneficiary $beneficiary)
    {
        if ($beneficiary->money_me_user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $beneficiary->delete();

        return back()->with('success', 'Beneficiary removed.');
    }
}
