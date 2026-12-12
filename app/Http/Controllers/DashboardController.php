<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        return view('dashboard', [
            'user' => $user,
            'stats' => [
                ['label' => 'Account Balance', 'value' => $user->balance ?? 0, 'color' => 'from-[#3b82f6] to-[#1d4ed8]', 'icon' => 'wallet'],
                ['label' => 'Total Profit', 'value' => $user->total_profit ?? 0, 'color' => 'from-[#10b981] to-[#059669]', 'icon' => 'profit'],
                ['label' => 'Total Deposits', 'value' => $user->total_deposits ?? 0, 'color' => 'from-[#f59e0b] to-[#d97706]', 'icon' => 'deposit'],
                ['label' => 'Total Withdrawals', 'value' => $user->total_withdrawals ?? 0, 'color' => 'from-[#ef4444] to-[#dc2626]', 'icon' => 'withdraw'],
            ],
        ]);
    }
}
