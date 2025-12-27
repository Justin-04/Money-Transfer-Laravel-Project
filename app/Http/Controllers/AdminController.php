<?php

namespace App\Http\Controllers;

use App\Services\AdminDashboardService;
use Illuminate\Support\Facades\DB;
use App\Models\IdCard;
use App\Models\MoneyMeUser;
use Illuminate\Http\Request;
use App\Mail\UserNotificationMail;
use Illuminate\Support\Facades\Mail;
use App\Models\RefundRequest;

class AdminController extends Controller
{
   public function adminDashboard(AdminDashboardService $service)
{

    return view('admin.admin_dashboard', [
        'users' => $service->getUsers(),
        'refunds' => $service->getRefundsRequests(),
        'activeCount' => $service->getActiveCount(),
        'inactiveCount' => $service->getInactiveCount(),
        'usersPerRole' => $service->getUsersPerRole(),
        'transactionsPerDay' => $service->getTransactionsPerDay()
    ]);
}


    public function activate($id)
    {
        $user = MoneyMeUser::findOrFail($id);
        
        $user->update(['is_active' => true]);
        
        try {
            Mail::to($user->email)->send(new UserNotificationMail("Your account has been activated! You can now access all features of MoneyMe."));
        } catch (\Exception $e) {
            \Log::error('Failed to send activation email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }
        
        return back();
    }

    public function deactivate($id)
    {
        $user = MoneyMeUser::findOrFail($id);
        
        $user->update(['is_active' => false]);
        
        try {
            Mail::to($user->email)->send(new UserNotificationMail("Your account has been deactivated. Please contact support if you have any questions."));
        } catch (\Exception $e) {
            \Log::error('Failed to send deactivation email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }
        
        return back();
    }

    public function searchUsers(Request $request)
{
    $search = $request->query('q');

    $users = MoneyMeUser::where('role', '!=', 'admin')
        ->where(function($q) use ($search) {
            $q->where('first_name', 'LIKE', "%$search%")
              ->orWhere('last_name', 'LIKE', "%$search%")
              ->orWhere('email', 'LIKE', "%$search%");
        })
        ->get();

    return response()->json($users);
}

public function updateRefund(Request $request, $id)
{
    $refund = RefundRequest::findOrFail($id);
    $transaction = $refund->transaction;

    if ($request->action === 'approve') {
        DB::beginTransaction();
        
        try {
            $sender = $transaction->getSenderAccount;

            $sender->increment('balance', $transaction->amount);

            $refund->status = 'approved';
            $refund->save();
            
            $transaction->status = 'completed';
            $transaction->save();
            
            DB::commit();
            return back()->with('success', 'Refund approved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to approve refund: ' . $e->getMessage());
        }

    } else {
        DB::beginTransaction();
        
        try {
            $refund->status = 'declined';
            $refund->save();
            
            $transaction->status = 'failed';
            $transaction->save();
            
            DB::commit();
            return back()->with('success', 'Refund declined.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to decline refund: ' . $e->getMessage());
        }
    }
}

}
