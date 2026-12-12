@extends('layouts.admin', ['title' => 'Requests'])

@section('content')
@php
    $types = ['all' => 'All Types', 'deposit' => 'Deposits', 'withdraw' => 'Withdrawals', 'earnings' => 'Earnings', 'investment' => 'Investments'];
    $statuses = ['all' => 'All Statuses', 'Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected'];
@endphp
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Administration</p>
            <h1 class="mt-2 text-3xl font-extrabold text-white">User Requests</h1>
            <p class="mt-2 text-sm text-slate-400">Approve or reject deposits, withdrawals, earnings, and investment requests.</p>
        </div>
        <form method="GET" action="{{ route('admin.transactions.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">Type</label>
                <select name="type" onchange="this.form.submit()" class="w-full rounded-lg border border-white/10 bg-[#1f2638] px-4 py-3 text-sm font-semibold text-white focus:border-[#d1111c] focus:outline-none">
                    @foreach($types as $v => $label)<option value="{{ $v }}" {{ $type===$v?'selected':'' }}>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">Status</label>
                <select name="status" onchange="this.form.submit()" class="w-full rounded-lg border border-white/10 bg-[#1f2638] px-4 py-3 text-sm font-semibold text-white focus:border-[#d1111c] focus:outline-none">
                    @foreach($statuses as $v => $label)<option value="{{ $v }}" {{ $status===$v?'selected':'' }}>{{ $label }}</option>@endforeach
                </select>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-white/10 bg-[#1f2638] p-5">
        <h2 class="text-base font-bold text-white">Create / Credit Transaction</h2>
        <p class="mt-1 text-sm text-slate-400">Manually add a user deposit, withdrawal, earning, or investment. Approved entries update the user's balance/totals.</p>
        <form method="POST" action="{{ route('admin.transactions.store') }}" class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">User</label>
                <select name="user_id" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none">
                    <option value="">Select user</option>
                    @foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">Type</label>
                <select name="type" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none">
                    <option value="deposit">Deposit</option>
                    <option value="withdraw">Withdrawal</option>
                    <option value="earnings">Earnings</option>
                    <option value="investment">Investment</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">Amount (USD)</label>
                <input name="amount" type="number" min="0.01" step="0.01" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none" placeholder="0.00">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">Title</label>
                <input name="title" type="text" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none" placeholder="e.g. Manual deposit credit">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">Status</label>
                <select name="status" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none">
                    <option value="Approved">Approved (apply now)</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-white">Details (optional)</label>
                <input name="details" type="text" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none" placeholder="Note / method / reference">
            </div>
            <div class="md:col-span-2 xl:col-span-3 flex justify-end">
                <button type="submit" class="rounded-lg bg-[#d1111c] px-6 py-3 text-sm font-bold text-white hover:bg-[#b50e18]">Save Transaction</button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-white/10 bg-[#1f2638] overflow-hidden">
        <div class="border-b border-white/10 px-5 py-4">
            <h2 class="text-base font-bold text-white">Requests</h2>
            <p class="text-xs text-slate-400">All user account activity requests.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-left text-xs uppercase tracking-wider text-slate-400">
                    <tr><th class="px-5 py-3">User</th><th class="px-5 py-3">Type</th><th class="px-5 py-3">Details</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Date</th><th class="px-5 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-slate-300">
                    @forelse($transactions as $tx)
                        @php
                            $badge = match($tx->status) {
                                'Approved', 'Completed', 'Credited' => 'bg-emerald-500/15 text-emerald-400',
                                'Pending' => 'bg-amber-500/15 text-amber-300',
                                'Rejected', 'Failed', 'Declined' => 'bg-red-500/15 text-red-400',
                                default => 'bg-slate-500/15 text-slate-300',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4 align-top"><p class="font-semibold text-white">{{ $tx->user->name ?? 'User' }}</p><p class="text-xs text-slate-500">{{ $tx->user->email ?? '' }}</p></td>
                            <td class="px-5 py-4 align-top capitalize"><span class="font-semibold text-white">{{ $tx->type }}</span><p class="text-xs text-slate-500">{{ $tx->title }}</p></td>
                            <td class="px-5 py-4 align-top text-slate-400"><p>{{ $tx->details ?: '—' }}</p>@if(!empty($tx->meta['proof']))<p class="mt-1 text-xs text-slate-500">Proof: {{ $tx->meta['proof'] }}</p>@endif @if(!empty($tx->meta['admin_note']))<p class="mt-1 text-xs text-amber-300">Note: {{ $tx->meta['admin_note'] }}</p>@endif</td>
                            <td class="px-5 py-4 align-top font-semibold text-white">${{ number_format((float)$tx->amount, 2) }}</td>
                            <td class="px-5 py-4 align-top"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $tx->status }}</span></td>
                            <td class="px-5 py-4 align-top text-slate-400 whitespace-nowrap">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                            <td class="px-5 py-4 align-top">
                                @if($tx->status === 'Pending')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Approved"><button class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white hover:bg-emerald-500">Approve</button></form>
                                        <form method="POST" action="{{ route('admin.transactions.update', $tx) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="Rejected"><button class="rounded-lg bg-red-600 px-3 py-2 text-xs font-bold text-white hover:bg-red-500">Reject</button></form>
                                    </div>
                                @else
                                    <div class="text-right text-xs text-slate-500">Processed</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No transactions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-white/10 px-5 py-4">{{ $transactions->links() }}</div>
        @endif
    </div>
</div>
@endsection
