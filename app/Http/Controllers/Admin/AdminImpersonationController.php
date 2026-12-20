<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminImpersonationController extends Controller
{
    public function destroy(Request $request)
    {
        $adminId = $request->session()->get('impersonator_id');

        if ($adminId === null) {
            return redirect()->route('dashboard')
                ->with('toast', 'There is no active impersonation session.')
                ->with('toast_type', 'error');
        }

        $admin = User::find($adminId);

        if ($admin === null || ! $admin->is_admin) {
            $request->session()->forget(['impersonator_id', 'withdraw_confirmed_until']);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('toast', 'The admin account for this session is no longer available.')
                ->with('toast_type', 'error');
        }

        Auth::login($admin);
        $request->session()->forget(['impersonator_id', 'withdraw_confirmed_until']);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')
            ->with('toast', 'You are now back in your admin account.')
            ->with('toast_type', 'success');
    }
}
