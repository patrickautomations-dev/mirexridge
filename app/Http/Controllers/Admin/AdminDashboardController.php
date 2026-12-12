<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'active_users' => User::count(),
                'pending_deposits' => Transaction::where('type', 'deposit')->where('status', 'Pending')->count(),
                'pending_deposit_amount' => (float) Transaction::where('type', 'deposit')->where('status', 'Pending')->sum('amount'),
                'total_invest' => (float) Transaction::where('type', 'investment')->where('status', 'Approved')->sum('amount'),
                'pending_invest_amount' => (float) Transaction::where('type', 'investment')->where('status', 'Pending')->sum('amount'),
                'total_profit' => (float) User::sum('total_profit'),
                'total_withdraw' => (float) Transaction::where('type', 'withdraw')->whereIn('status', ['Approved', 'Completed'])->sum('amount'),
                'pending_withdraw_amount' => (float) Transaction::where('type', 'withdraw')->where('status', 'Pending')->sum('amount'),
            ],
            'users' => User::latest()->limit(10)->get(),
        ]);
    }
}
