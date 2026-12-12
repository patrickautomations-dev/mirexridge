@extends('layouts.admin', ['title' => 'User Details'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">User Account</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $managedUser->name }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $managedUser->email }} · {{ '@' . ($managedUser->username ?? 'user') }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back to users</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900">Profile & Balances</h3>
            <p class="mt-1 text-xs text-slate-500">Update account details and financial totals.</p>
            <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Full name</label><input name="name" value="{{ old('name', $managedUser->name) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Username</label><input name="username" value="{{ old('username', $managedUser->username) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label><input name="email" type="email" value="{{ old('email', $managedUser->email) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Country</label><input name="country" value="{{ old('country', $managedUser->country) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Account type</label><input name="account_type" value="{{ old('account_type', $managedUser->account_type) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div class="flex items-end"><label class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_admin" value="1" {{ $managedUser->is_admin ? 'checked' : '' }} class="rounded border-slate-300 text-[#d1111c] focus:ring-[#d1111c]"> Admin access</label></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Balance</label><input name="balance" type="number" step="0.01" min="0" value="{{ old('balance', $managedUser->balance) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Total deposits</label><input name="total_deposits" type="number" step="0.01" min="0" value="{{ old('total_deposits', $managedUser->total_deposits) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Total withdrawals</label><input name="total_withdrawals" type="number" step="0.01" min="0" value="{{ old('total_withdrawals', $managedUser->total_withdrawals) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Total profit</label><input name="total_profit" type="number" step="0.01" min="0" value="{{ old('total_profit', $managedUser->total_profit) }}" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div class="sm:col-span-2 flex justify-end"><button type="submit" class="rounded-lg bg-[#d1111c] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#b50e18]">Save User</button></div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-bold text-slate-900">Add Transaction</h3>
            <p class="mt-1 text-xs text-slate-500">Create a deposit, withdrawal, earning, or investment for this user.</p>
            <form method="POST" action="{{ route('admin.users.transactions.store', $managedUser) }}" class="mt-5 space-y-4">
                @csrf
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Type</label>
                    <select name="type" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none">
                        <option value="deposit">Deposit</option>
                        <option value="withdraw">Withdrawal</option>
                        <option value="earnings">Earnings</option>
                        <option value="investment">Investment</option>
                    </select>
                </div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Amount</label><input name="amount" type="number" step="0.01" min="0.01" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Title</label><input name="title" required class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none" placeholder="e.g. Manual deposit"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Details</label><input name="details" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none" placeholder="Optional note"></div>
                <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm focus:border-[#d1111c] focus:outline-none">
                        <option value="Approved">Approved (apply now)</option>
                        <option value="Pending">Pending</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex justify-end"><button type="submit" class="rounded-lg bg-[#003049] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#00253a]">Add Transaction</button></div>
            </form>
        </section>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="text-base font-bold text-slate-900">Recent Transactions</h3>
            <p class="mt-1 text-xs text-slate-500">Latest account activity for this user.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                    <tr><th class="px-6 py-3">Type</th><th class="px-6 py-3">Details</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Status</th><th class="px-6 py-3">Date</th><th class="px-6 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $tx)
                        @php $badge = match($tx->status) { 'Approved','Completed','Credited' => 'bg-emerald-50 text-emerald-700', 'Pending' => 'bg-amber-50 text-amber-700', 'Rejected','Failed','Declined' => 'bg-red-50 text-red-700', default => 'bg-slate-100 text-slate-600' }; @endphp
                        <tr>
                            <td class="px-6 py-4"><p class="font-semibold capitalize text-slate-900">{{ $tx->type }}</p><p class="text-xs text-slate-500">{{ $tx->title }}</p></td>
                            <td class="px-6 py-4 text-slate-600">{{ $tx->details ?: '—' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">${{ number_format((float)$tx->amount, 2) }}</td>
                            <td class="px-6 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $tx->status }}</span></td>
                            <td class="px-6 py-4 text-slate-500">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                            <td class="px-6 py-4 text-right">
                                @if($tx->status === 'Pending')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Approved"><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white">Approve</button></form>
                                        <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Rejected"><button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white">Reject</button></form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-500">Processed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">No transactions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
