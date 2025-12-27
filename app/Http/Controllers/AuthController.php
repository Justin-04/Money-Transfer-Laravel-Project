<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Agent;
use App\Models\IdCard;
use App\Models\MoneyMeUser;
use App\Services\IbanGeneratorService;
use App\Services\IdNumberGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:money_me_users,email',
            'password' => 'required|string|min:8',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'role' => 'required|in:admin,user,agent',
        ]);

        // keep this for when we make the font end a seperate application, where we will use jwt for auth and rbac
//        if ($validator->fails()) {
//            return response()->json([
//                'success' => false,
//                'message' => 'Validation failed',
//                'errors' => $validator->errors(),
//            ], 422);
//        }

        $user = MoneyMeUser::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_active' => false,
        ]);

        $currencies = ['USD', 'EUR', 'LL'];
        $accounts = [];

        foreach ($currencies as $currency) {
            $iban = IbanGeneratorService::generate($currency);

            while (Account::where('iban', $iban)->exists()) {
                $iban = IbanGeneratorService::generate($currency);
            }

            $account = Account::create([
                'money_me_user_id' => $user->id,
                'iban' => $iban,
                'currency' => $currency,
                'balance' => 0.00,
            ]);

            $accounts[] = $account;
        }

        // keep this for when we make the font end a seperate application, where we will use jwt for auth and rbac
//        return response()->json([
//            'success' => true,
//            'message' => 'User registered successfully'
//        ], 201);

        // check if the user is an agent, if he is, you must create a row for him in the agents table
        if ($request->role === 'agent') {

           // create a row for the agents table
            Agent::create([
                'money_me_user_id' => $user->id,
                'commission_rate' => 0.00, // by default, it can change later
                'active' => false,
                'location' => 'No general location',
            ]);
        }


        return redirect()->route("login");
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // keep this for when we make the font end a seperate application, where we will use jwt for auth and rbac,
        // for now the error message will automatically appear on the login blade page
//        if ($validator->fails()) {
//            return response()->json([
//                'success' => false,
//                'message' => 'Validation failed',
//                'errors' => $validator->errors(),
//            ], 422);
//        }
        $credentials = $request->only('email', 'password');
//
//        $user = MoneyMeUser::where('email', $credentials['email'])->first();
//
//        if (!$user || !Hash::check($credentials['password'], $user->password)) {
//            return response()->json([
//                'success' => false,
//                'message' => 'Invalid email or password',
//            ], 401);
//        }
//

        // check if the user is present in the database
        if(Auth::attempt($credentials)) {
            // when in here, it means the user is authenticated, you can log him in and create a session, then direct him to the dashboard
            $request->session()->regenerate();
            return match (Auth::user()->role) {
                'admin' => redirect()->route('admin.admin_dashboard'),
                'agent' => redirect()->route('agent.agent_dashboard'),
                'user' => redirect()->route('user.user_dashboard'),
                default => redirect()->route('login')
            };
        }

        // if not return an error
        return "wrong credentials";

        // keep this for when we make the font end a seperate application, where we will use jwt for auth and rbac
//        $token = JWTAuth::fromUser($user);
//
//        return response()->json([
//            'success' => true,
//            'message' => 'Login successful',
//            'token' => $token,
//        ], 200);

    }

    public function loginForm()
    {
        if(Auth::check()) {
            return match (Auth::user()->role) {
                'admin' => redirect()->route('admin.admin_dashboard'),
                'agent' => redirect()->route('agent.agent_dashboard'),
                'user' => redirect()->route('user.user_dashboard'),
                default => redirect()->route('login')
            };
//            return redirect()->route("user.user_dashboard");
        }
        return view("login");
    }

    public function signupForm()
    {
        if(Auth::check()) {
            return match (Auth::user()->role) {
                'admin' => redirect()->route('admin.admin_dashboard'),
                'agent' => redirect()->route('agent.agent_dashboard'),
                'user' => redirect()->route('user.user_dashboard'),
                default => redirect()->route('login')
            };
//            return redirect()->route("user.user_dashboard");
        }
        return view("signup");
    }

}

