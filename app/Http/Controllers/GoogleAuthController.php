<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\IdCard;
use App\Models\MoneyMeUser;
use App\Services\IbanGeneratorService;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

//    public function callback()
//    {
//        if (!request()->has('code')) {
//            if (request()->has('error')) {
//                return response()->json([
//                    'success' => false,
//                    'message' => 'Google authentication was cancelled or denied.',
//                    'error' => request()->get('error_description', request()->get('error')),
//                ], 401);
//            }
//
//            return response()->json([
//                'success' => false,
//                'message' => 'Missing authorization code. Please initiate the OAuth flow by visiting /api/auth/google/redirect first.',
//                'error' => 'No authorization code provided',
//            ], 400);
//        }
//
//        try {
//            $googleUser = Socialite::driver('google')->stateless()->user();
//        } catch (Throwable $e) {
//            return response()->json([
//                'success' => false,
//                'message' => 'Google authentication failed.',
//                'error' => $e->getMessage(),
//            ], 401);
//        }
//
//        $existingUser = MoneyMeUser::where('email', $googleUser->getEmail())->first();
//
//        if ($existingUser) {
//            $token = JWTAuth::fromUser($existingUser);
//
//            return response()->json([
//                'success' => true,
//                'message' => 'Login successful',
//                'token' => $token,
//            ], 200);
//        }
//
//        $fullName = $googleUser->getName();
//        $nameParts = explode(' ', $fullName, 2);
//        $firstName = $nameParts[0] ?? 'User';
//        $lastName = $nameParts[1] ?? '';
//
//        $newUser = MoneyMeUser::create([
//            'first_name' => $firstName,
//            'last_name' => $lastName,
//            'email' => $googleUser->getEmail(),
//            'password' => Hash::make(Str::random(16)), // Random password since Google handles auth
//            'role' => 'user',
//            'is_active' => false,
//        ]);
//
//        $currencies = ['USD', 'EUR', 'LL'];
//
//        foreach ($currencies as $currency) {
//            $iban = IbanGeneratorService::generate($currency);
//
//            // Ensure IBAN is unique
//            while (Account::where('iban', $iban)->exists()) {
//                $iban = IbanGeneratorService::generate($currency);
//            }
//
//            Account::create([
//                'money_me_user_id' => $newUser->id,
//                'iban' => $iban,
//                'currency' => $currency,
//                'balance' => 0.00,
//            ]);
//        }
//
//        $token = JWTAuth::fromUser($newUser);
//
//        return response()->json([
//            'success' => true,
//            'message' => 'User registered successfully via Google',
//            'token' => $token,
//        ], 201);
//    }

    public function callbackForBlade()
    {
        // --- 1️⃣ Handle error or missing code
        if (!request()->has('code')) {
            if (request()->has('error')) {
                return redirect()
                    ->route('login')
                    ->withErrors(['google' => 'Google authentication was cancelled or denied.']);
            }

            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Missing authorization code. Please try again.']);
        }

        // --- 2️⃣ Fetch Google user
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (Throwable $e) {
            return redirect()
                ->route('login')
                ->withErrors(['google' => 'Google authentication failed: ' . $e->getMessage()]);
        }

        // --- 3️⃣ Check if user exists, here we cannot use Auth::attempt() since google does not give us the password of the google user
        // we must manually, check, by email only, if the user already exists in teh db or not
        $existingUser = MoneyMeUser::where('email', $googleUser->getEmail())->first();

        if ($existingUser) {
            Auth::login($existingUser);
            return redirect()->route("user.user_dashboard")->with('success', 'Welcome, ' . $existingUser->first_name . '! You already have an account with your through google');
//            return $existingUser->role === 'admin'
//                ? redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $existingUser->first_name . '!')
//                : redirect()->route('user.dashboard')->with('success', 'Welcome back, ' . $existingUser->first_name . '!');
        }

        // --- 4️⃣ Register new user
        $fullName = $googleUser->getName();
        $nameParts = explode(' ', $fullName, 2);
        $firstName = $nameParts[0] ?? 'User';
        $lastName = $nameParts[1] ?? '';

        $newUser = MoneyMeUser::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $googleUser->getEmail(),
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
            ->with('success', 'Welcome, ' . $newUser->first_name . '! Your account was created via Google.');
    }
}
