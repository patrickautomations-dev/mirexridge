@extends('layouts.dashboard', ['title' => 'Transactions'])

@section('content')
@php
    $type = $type ?? request('type', 'all');
    $options = [
        'all' => 'All Transactions',
        'deposit' => 'Deposits',
        'withdraw' => 'Withdrawals',
        'earnings' => 'Earnings',
        'investment' => 'Investments',
    ];
    $labels = ['deposit' => 'Deposit', 'withdraw' => 'Withdrawal', 'earnings' => 'Earning', 'investment' => 'Investment'];
@endphp
<style>
    .tx-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto max-w-7xl tx-enter">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Account</p>
            <h1 class="mt-2 text-[30px] font-semibold leading-[1.2] text-white sm:text-[36px]">Transactions</h1>
            <p class="mt-2 text-sm text-slate-400">View your account history for deposits, withdrawals, earnings, and investments.</p>
        </div>
        <form method="GET" action="{{ route('transactions') }}" class="w-full sm:w-72">
            <label for="type" class="mb-2 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">History type</label>
            <div class="relative">
                <select id="type" name="type" onchange="this.form.submit()" class="w-full appearance-none rounded-lg border border-white/10 bg-[#1f2638] px-4 py-3 pr-10 text-sm font-semibold text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                    @foreach($options as $value => $label)
                        <option value="{{ $value }}" {{ $type === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
            </div>
        </form>
    </div>



    <div class="rounded-2xl border border-white/10 bg-[#1f2638] overflow-hidden">
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-white">{{ $options[$type] ?? 'Transactions' }}</h2>
                <p class="text-xs text-slate-400">Showing {{ $transactions->count() }} {{ \Illuminate\Support\Str::plural('record', $transactions->count()) }}</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-white/5 text-left text-xs uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Details</th>
                        <th class="px-5 py-3">Amount</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-slate-300">
                    @forelse($transactions as $tx)
                        @php
                            $isCredit = in_array($tx->type, ['deposit', 'earnings']);
                            $badge = match($tx->status) {
                                'Completed', 'Credited', 'Approved' => 'bg-emerald-500/15 text-emerald-400',
                                'Pending' => 'bg-amber-500/15 text-amber-300',
                                'Failed', 'Declined' => 'bg-red-500/15 text-red-400',
                                default => 'bg-slate-500/15 text-slate-300',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <span class="font-semibold text-white">{{ $labels[$tx->type] ?? ucfirst($tx->type) }}</span>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $tx->title }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-400">{{ $tx->details ?: '—' }}</td>
                            <td class="px-5 py-4 font-semibold {{ $isCredit ? 'text-emerald-400' : 'text-slate-200' }}">{{ $isCredit ? '+' : '-' }}${{ number_format((float)$tx->amount, 2) }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $tx->status }}</span></td>
                            <td class="px-5 py-4 text-slate-400 whitespace-nowrap">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-base font-semibold text-white">No {{ strtolower($options[$type] ?? 'transactions') }} found</p>
                                <p class="mt-2 text-sm text-slate-400">Your {{ strtolower($options[$type] ?? 'transaction') }} history will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
