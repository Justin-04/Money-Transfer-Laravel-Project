<?php

namespace App\Http\Controllers;

use App\Models\MoneyMeUser;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Account;
use App\Models\IdCard;
use App\Services\IbanGeneratorService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;
use Throwable;

class LinkedInAuthController extends Controller
{
        public function redirect()
    {
        return Socialite::driver('linkedin-openid')->stateless()->redirect();
    }

    public function callbackForBlade()
    {
        // --- 1️⃣ Handle error or missing code
        if (!request()->has('code')) {
            if (request()->has('error')) {
                return redirect()
                    ->route('login')
                    ->withErrors(['linkedin' => 'LinkedIn authentication was cancelled or denied.']);
            }

            return redirect()
                ->route('login')
                ->withErrors(['linkedin' => 'Missing authorization code. Please try again.']);
        }

        // --- 2️⃣ Fetch linkedin user
        try {
            $linkedinUser = Socialite::driver('linkedin-openid')->stateless()->user();
        } catch (Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors(['linkedin' => 'LinkedIn authentication failed: ' . $e->getMessage()]);
        }

        // --- 3️⃣ Check if user exists, here we cannot use Auth::attempt() since linkedin does not give us the password of the linkedin user
        // we must manually, check, by email only, if the user already exists in teh db or not
        $existingUser = MoneyMeUser::where('email', $linkedinUser->getEmail())->first();

        if ($existingUser) {
            Auth::login($existingUser);
            return redirect()->route("user.user_dashboard")->with('success', 'Welcome, ' . $existingUser->first_name . '! You already have an account with your through linkedin');
//            return $existingUser->role === 'admin'
//                ? redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $existingUser->first_name . '!')
//                : redirect()->route('user.dashboard')->with('success', 'Welcome back, ' . $existingUser->first_name . '!');
        }

        // --- 4️⃣ Register new user
        $fullName = $linkedinUser->getName();
        $nameParts = explode(' ', $fullName, 2);
        $firstName = $nameParts[0] ?? 'User';
        $lastName = $nameParts[1] ?? '';

        $newUser = MoneyMeUser::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $linkedinUser->getEmail(),
            'password' => Hash::make(Str::random(16)), // random password
            'role' => 'user',
            'is_active' => false,
        ]);

        // --- 5️⃣ Create currency accounts
        $currencies = ['USD', 'EUR', 'LL'];
        foreach ($currencies as $currency) {
            $iban = IbanGeneratorService::generate($currency);

            while (Account::where('iban', $iban)->exists()) {
                $iban = IbanGeneratorService::generate($currency);
            }

            Account::create([
                'money_me_user_id' => $newUser->id,
                'iban' => $iban,
                'currency' => $currency,
                'balance' => 0.00,
            ]);
        }

        // --- 6️⃣ Log user in and redirect
        Auth::login($newUser); // create a session for the user

        return redirect()
            ->route('user.user_dashboard')
            ->with('success', 'Welcome, ' . $newUser->first_name . '! Your account was created via linkedin.');
    }
}
