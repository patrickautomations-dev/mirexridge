@extends('layouts.admin', ['title' => 'Detail User: ' . ($managedUser->name ?? $managedUser->username)])

@section('content')
@php
    $profileUsername = $managedUser->username ?: 'user';
    $profileInitial = strtoupper(substr($profileUsername, 0, 1));
    $balance = (float) $managedUser->balance;
    $totalDeposits = (float) $managedUser->total_deposits;
    $totalWithdrawals = (float) $managedUser->total_withdrawals;
    $totalProfit = (float) $managedUser->total_profit;
    $pendingAmount = (float) $managedUser->transactions->where('status', 'Pending')->sum('amount');
    $accountType = $managedUser->account_type ?: 'Standard';
    $actionCards = [
        ['type' => 'deposit', 'label' => 'Credit balance', 'title' => 'Manual balance credit', 'classes' => 'bg-emerald-600 hover:bg-emerald-700 text-white'],
        ['type' => 'withdraw', 'label' => 'Debit balance', 'title' => 'Manual balance debit', 'classes' => 'bg-slate-800 hover:bg-slate-900 text-white'],
        ['type' => 'earnings', 'label' => 'Add profit', 'title' => 'Manual profit adjustment', 'classes' => 'bg-[#FF1493] hover:bg-[#d90f7f] text-white'],
        ['type' => 'investment', 'label' => 'Record investment', 'title' => 'Manual investment record', 'classes' => 'bg-indigo-600 hover:bg-indigo-700 text-white'],
        ['type' => 'withdraw', 'label' => 'Withdraw funds', 'title' => 'Manual withdrawal record', 'classes' => 'bg-rose-600 hover:bg-rose-700 text-white'],
    ];
@endphp

<header class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div class="flex min-w-0 items-center gap-3">
        <a href="{{ route('admin.users.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-[#F57C3C] hover:text-[#F57C3C]" aria-label="Back to users">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
        </a>
        <div class="min-w-0">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Detail User</p>
            <h1 class="truncate text-lg font-bold text-[#121416]">{{ $managedUser->name }}</h1>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.users.email.create', $managedUser) }}" class="inline-flex items-center gap-2 rounded-lg border border-[#F57C3C] bg-white px-3 py-2 text-xs font-bold text-[#F57C3C] transition hover:bg-[#F57C3C] hover:text-white">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
            Send Email
        </a>
        <a href="#user-transactions" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#2196F3] hover:text-[#2196F3]">User Transactions</a>
    </div>
</header>

<section class="rounded-xl border border-slate-200 bg-white px-4 py-4 shadow-sm sm:px-5">
    <div class="flex flex-wrap items-center gap-3">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#066163] text-lg font-bold text-white">{{ $profileInitial }}</div>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-[#121416]">{{ $managedUser->name }}</h2>
                @if($managedUser->is_active)
                    <span class="rounded-full bg-green-50 px-2 py-0.5 text-[10px] font-bold uppercase text-green-700">Active</span>
                @else
                    <span class="rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold uppercase text-red-700">Deactivated</span>
                @endif
                @if($managedUser->is_admin)
                    <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase bg-[#F57C3C]/10 text-[#F57C3C]">Admin</span>
                @endif
            </div>
            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $managedUser->email }}</p>
            <p class="mt-0.5 text-xs text-slate-400">{{ '@' . $profileUsername }} &middot; {{ $managedUser->country ?: 'Not provided' }} &middot; Joined {{ $managedUser->created_at?->format('M d, Y') }}</p>
        </div>
    </div>
    <div class="mt-4 flex gap-5 overflow-x-auto border-b border-slate-200" role="tablist" aria-label="User detail sections" data-user-tabs>
        <button type="button" role="tab" aria-controls="user-panel-overview" aria-selected="true" data-user-tab="overview" class="shrink-0 border-b-2 border-[#2196F3] pb-2 text-xs font-bold text-[#2196F3] transition hover:border-[#2196F3] hover:text-[#2196F3]">Overview</button>
        <button type="button" role="tab" aria-controls="user-panel-settings" aria-selected="false" data-user-tab="settings" class="shrink-0 border-b-2 border-transparent pb-2 text-xs font-bold text-slate-500 transition hover:border-[#2196F3] hover:text-[#2196F3]">Settings</button>
        <button type="button" role="tab" aria-controls="user-panel-balance" aria-selected="false" data-user-tab="balance" class="shrink-0 border-b-2 border-transparent pb-2 text-xs font-bold text-slate-500 transition hover:border-[#2196F3] hover:text-[#2196F3]">Balance</button>
        <button type="button" role="tab" aria-controls="user-panel-referral" aria-selected="false" data-user-tab="referral" class="shrink-0 border-b-2 border-transparent pb-2 text-xs font-bold text-slate-500 transition hover:border-[#2196F3] hover:text-[#2196F3]">Referral</button>
        <button type="button" role="tab" aria-controls="user-panel-currency" aria-selected="false" data-user-tab="currency" class="shrink-0 border-b-2 border-transparent pb-2 text-xs font-bold text-slate-500 transition hover:border-[#2196F3] hover:text-[#2196F3]">Currency</button>
    </div>
</section>

<div class="mt-5 grid items-start gap-5 lg:grid-cols-[230px_minmax(0,1fr)]">
    <aside class="border border-[#2196F3] bg-white p-4 shadow-sm lg:sticky lg:top-4">
        <div>
            <h2 class="text-sm font-bold text-[#121416]">Manage User</h2>
            <p class="mt-1 text-xs text-slate-500">Admin actions for this account.</p>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-1">
            @if($managedUser->id !== auth()->id() && $managedUser->is_active)
                <form method="POST" action="{{ route('admin.users.impersonate', $managedUser) }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        Login As User
                    </button>
                </form>
            @endif
            @if($managedUser->id !== auth()->id())
                <form method="POST" action="{{ route('admin.users.status', $managedUser) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="flex w-full items-center gap-2 border {{ $managedUser->is_active ? 'border-amber-500 text-amber-700 hover:bg-amber-500' : 'border-emerald-500 text-emerald-700 hover:bg-emerald-500' }} px-3 py-2 text-left text-xs font-bold transition hover:text-white">
                        {{ $managedUser->is_active ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" onsubmit="return confirm('Delete this account permanently? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex w-full items-center gap-2 border border-red-600 px-3 py-2 text-left text-xs font-bold text-red-600 transition hover:bg-red-600 hover:text-white">Delete Account</button>
                </form>
            @endif
            <button type="button" data-user-tab-link="settings" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Edit Profile</button>
            <button type="button" data-user-tab-link="balance" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Adjust Balance</button>
            <a href="{{ route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'earnings']) }}" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Commission Log</a>
            <a href="{{ route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'earnings']) }}" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Interest Log</a>
            <a href="{{ route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'investment']) }}" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Investment Log</a>
            <a href="{{ route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'withdraw']) }}" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Withdraw Log</a>
            <a href="{{ route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'deposit']) }}" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">Deposit Log</a>
            <a href="#user-transactions" class="flex w-full items-center gap-2 border border-[#2196F3] px-3 py-2 text-left text-xs font-bold text-[#2196F3] transition hover:bg-[#2196F3] hover:text-white">User Transactions</a>
        </div>
    </aside>

    <div class="min-w-0 space-y-5">
        <section id="user-panel-overview" role="tabpanel" data-user-panel="overview" class="border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-[#121416]">Overview</h2>
                <span class="rounded-full bg-[#066163]/10 px-2.5 py-1 text-[10px] font-bold uppercase text-[#066163]">{{ $accountType }}</span>
            </div>

            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-[#2196F3] text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="1"></rect><path d="M8 9h8M8 13h8M8 17h5"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Choosen Account Type</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ $accountType }}</p></div>
                </div>
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-emerald-500 text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18v12H3zM3 7l3-4h12l3 4M16 13h2"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Balance</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ number_format($balance, 2) }}$</p></div>
                </div>
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-violet-500 text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Return Interest</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ number_format($totalProfit, 2) }}$</p></div>
                </div>
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-rose-500 text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Withdraw</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ number_format($totalWithdrawals, 2) }}$</p></div>
                </div>
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-amber-500 text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Invest Amount</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ number_format($totalDeposits, 2) }}$</p></div>
                </div>
                <div class="flex items-center gap-3 border border-slate-200 bg-[#F8FAFB] px-4 py-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center bg-indigo-500 text-white"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg></div>
                    <div class="min-w-0"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pending Deposit</p><p class="mt-1 truncate text-lg font-bold text-[#121416]">{{ number_format($pendingAmount, 2) }}$</p></div>
                </div>
            </div>

            <div class="mt-5 border border-slate-200 p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs font-bold text-[#121416]">Investment Chart</p>
                    <p class="text-[10px] font-bold text-slate-400">{{ $managedUser->transactions->count() }} transactions</p>
                </div>
                <div class="mt-3 h-28 w-full overflow-hidden bg-white">
                    <svg class="h-full w-full" viewBox="0 0 320 100" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 25H320M0 50H320M0 75H320" stroke="#E5E5E5" stroke-width="1"></path>
                        <path d="M0 72C24 66 40 76 64 68S108 58 132 64S176 78 200 58S244 50 268 56S300 34 320 40L320 100H0Z" fill="#E5F3A6" fill-opacity="0.7"></path>
                        <path d="M0 72C24 66 40 76 64 68S108 58 132 64S176 78 200 58S244 50 268 56S300 34 320 40" fill="none" stroke="#2196F3" stroke-width="2.5" stroke-linejoin="round"></path>
                        <circle cx="320" cy="40" r="3.5" fill="#FF0000"></circle>
                    </svg>
                </div>
            </div>
        </section>

        <section id="user-panel-settings" role="tabpanel" data-user-panel="settings" class="hidden border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div>
                <h2 class="text-sm font-bold text-[#121416]">Profile & contact details</h2>
                <p class="mt-1 text-xs text-slate-500">Keep the account information used for support and verification up to date.</p>
            </div>
            <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2 lg:col-span-3">
                    <label for="user-name" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Full name</label>
                    <input id="user-name" name="name" value="{{ old('name', $managedUser->name) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                </div>
                <div>
                    <label for="user-username" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</label>
                    <input id="user-username" name="username" value="{{ old('username', $managedUser->username) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                </div>
                <div>
                    <label for="user-email" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</label>
                    <input id="user-email" name="email" type="email" value="{{ old('email', $managedUser->email) }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                </div>
                <div>
                    <label for="user-country" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Country</label>
                    <input id="user-country" name="country" value="{{ old('country', $managedUser->country) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                </div>
                <div>
                    <label for="user-account-type" class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Account type</label>
                    <input id="user-account-type" name="account_type" value="{{ old('account_type', $managedUser->account_type) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                </div>
                <div class="flex items-end">
                    <label class="flex w-full items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600"><input type="checkbox" name="is_admin" value="1" {{ $managedUser->is_admin ? 'checked' : '' }} class="rounded border-slate-300 text-[#F57C3C] focus:ring-[#F57C3C]"> Admin access</label>
                </div>
                <div class="sm:col-span-2 lg:col-span-3"><button type="submit" class="rounded-lg bg-[#F57C3C] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#e46d2f]">Save profile details</button></div>
            </form>
        </section>

        <section id="user-panel-balance" role="tabpanel" data-user-panel="balance" class="hidden border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-[#121416]">Manage funds</h2>
                    <p class="mt-1 text-xs text-slate-500">Apply an adjustment to {{ $managedUser->name }}'s account.</p>
                </div>
                <p class="text-xs font-bold text-[#066163]">Main balance: {{ number_format($balance, 2) }}$</p>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($actionCards as $card)
                    <form method="POST" action="{{ route('admin.users.transactions.store', $managedUser) }}" class="rounded-lg border border-slate-200 p-3">
                        @csrf
                        <input type="hidden" name="type" value="{{ $card['type'] }}">
                        <input type="hidden" name="title" value="{{ $card['title'] }}">
                        <input type="hidden" name="status" value="Approved">
                        <label for="amount-{{ $card['type'] }}-{{ $loop->index }}" class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $card['label'] }}</label>
                        <input id="amount-{{ $card['type'] }}-{{ $loop->index }}" name="amount" type="number" min="0.01" step="0.01" placeholder="0.00" required class="mt-1 w-full rounded-md border border-slate-200 px-3 py-2 text-sm focus:border-[#F57C3C] focus:outline-none">
                        <button type="submit" class="mt-2 w-full rounded-lg px-3 py-2 text-xs font-bold transition {{ $card['classes'] }}">{{ $card['label'] }}</button>
                    </form>
                @endforeach
            </div>
        </section>

        <section id="user-panel-referral" role="tabpanel" data-user-panel="referral" class="hidden border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-[#121416]">Referral & commission</h2>
                <span class="rounded-full bg-[#F57C3C]/10 px-2.5 py-1 text-[10px] font-bold uppercase text-[#F57C3C]">{{ $managedUser->transactions->count() }} records</span>
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Refferal</p><p class="mt-1 text-lg font-bold text-[#121416]">0.00$</p></div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Commission</p><p class="mt-1 text-lg font-bold text-[#121416]">{{ number_format($totalProfit, 2) }}$</p></div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Deposit</p><p class="mt-1 text-lg font-bold text-[#121416]">{{ number_format($totalDeposits, 2) }}$</p></div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Ticket</p><p class="mt-1 text-lg font-bold text-[#121416]">{{ $managedUser->transactions->count() }}</p></div>
            </div>
            <div class="mt-5 border border-slate-200 p-4">
                <div class="flex items-center justify-between gap-3"><p class="text-xs font-bold text-[#121416]">Withdraw Chart</p><p class="text-[10px] font-bold text-slate-400">{{ number_format($totalWithdrawals, 2) }}$</p></div>
                <div class="mt-3 h-28 w-full overflow-hidden bg-white">
                    <svg class="h-full w-full" viewBox="0 0 320 100" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0 25H320M0 50H320M0 75H320" stroke="#E5E5E5" stroke-width="1"></path>
                        <path d="M0 78C24 72 40 80 64 72S108 64 132 68S176 80 200 62S244 58 268 64S300 44 320 50L320 100H0Z" fill="#E5F3A6" fill-opacity="0.7"></path>
                        <path d="M0 78C24 72 40 80 64 72S108 64 132 68S176 80 200 62S244 58 268 64S300 44 320 50" fill="none" stroke="#2196F3" stroke-width="2.5" stroke-linejoin="round"></path>
                        <circle cx="320" cy="50" r="3.5" fill="#2196F3"></circle>
                    </svg>
                </div>
            </div>
        </section>

        <section id="user-panel-currency" role="tabpanel" data-user-panel="currency" class="hidden border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="text-sm font-bold text-[#121416]">Chosen Currency</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Account currency</p><p class="mt-1 text-lg font-bold text-[#121416]">USD</p></div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Main balance</p><p class="mt-1 text-lg font-bold text-[#121416]">{{ number_format($balance, 2) }}$</p></div>
                <div class="rounded-lg border border-slate-200 bg-[#F8FAFB] px-4 py-3"><p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Profit balance</p><p class="mt-1 text-lg font-bold text-[#121416]">{{ number_format($totalProfit, 2) }}$</p></div>
            </div>
        </section>
    </div>
</div>

<section id="user-transactions" class="mt-5 overflow-hidden border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
        <div>
            <h2 class="text-sm font-bold text-[#121416]">Recent Transactions</h2>
            <p class="mt-1 text-xs text-slate-500">Latest account activity for this user.</p>
        </div>
        <button type="button" data-user-tab-link="balance" class="rounded-md border border-[#F57C3C] px-3 py-2 text-xs font-bold text-[#F57C3C] transition hover:bg-[#F57C3C]/10">Add Transaction</button>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-xs">
            <thead class="bg-[#EDF0FD] text-[11px] font-semibold uppercase tracking-wide text-[#121416]">
                <tr><th class="px-5 py-3">Type</th><th class="px-5 py-3">Details</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Date</th><th class="px-5 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $tx)
                    @php $badge = match($tx->status) { 'Approved','Completed','Credited' => 'bg-emerald-50 text-emerald-700', 'Pending' => 'bg-amber-50 text-amber-700', 'Rejected','Failed','Declined' => 'bg-red-50 text-red-700', default => 'bg-slate-100 text-slate-600' }; @endphp
                    <tr>
                        <td class="px-5 py-3 font-semibold capitalize text-[#121416]">{{ $tx->type }}<span class="mt-0.5 block text-[11px] font-normal text-slate-500">{{ $tx->title }}</span></td>
                        <td class="px-5 py-3 text-slate-600">{{ $tx->details ?: '—' }}</td>
                        <td class="px-5 py-3 font-semibold text-[#121416]">${{ number_format((float) $tx->amount, 2) }}</td>
                        <td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $badge }}">{{ $tx->status }}</span></td>
                        <td class="px-5 py-3 text-slate-500">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                        <td class="px-5 py-3 text-right">
                            @if($tx->status === 'Pending')
                                <div class="flex justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Approved"><button class="rounded-md bg-emerald-600 px-3 py-1.5 text-[11px] font-bold text-white">Approve</button></form>
                                    <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Rejected"><button class="rounded-md bg-red-600 px-3 py-1.5 text-[11px] font-bold text-white">Reject</button></form>
                                </div>
                            @else
                                <span class="text-[11px] text-slate-500">Processed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<script>
(function(){
    const tablist = document.querySelector('[data-user-tabs]');
    if (!tablist) return;
    const tabs = Array.from(tablist.querySelectorAll('[data-user-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-user-panel]'));
    const activate = (key) => {
        tabs.forEach((tab) => {
            const active = tab.dataset.userTab === key;
            tab.classList.toggle('border-[#2196F3]', active);
            tab.classList.toggle('text-[#2196F3]', active);
            tab.classList.toggle('border-transparent', !active);
            tab.classList.toggle('text-slate-500', !active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.userPanel !== key));
    };
    tabs.forEach((tab) => tab.addEventListener('click', () => activate(tab.dataset.userTab)));
    document.querySelectorAll('[data-user-tab-link]').forEach((link) => link.addEventListener('click', () => {
        activate(link.dataset.userTabLink);
        tablist.scrollIntoView({behavior: 'smooth', block: 'start'});
    }));
    const requested = new URLSearchParams(window.location.search).get('tab');
    activate(tabs.some((tab) => tab.dataset.userTab === requested) ? requested : 'overview');
})();
</script>
@endsection
