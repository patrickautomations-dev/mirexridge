@extends('layouts.admin', ['title' => 'Requests'])

@section('content')
@php
    $types = ['all' => 'All request types', 'deposit' => 'Deposit', 'withdraw' => 'Withdrawal', 'investment' => 'Investment', 'earnings' => 'Earnings'];
    $statuses = ['all' => 'All statuses', 'Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected'];
@endphp
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 px-6 py-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-slate-900">User requests</h2>
                <p class="mt-1 text-xs text-slate-500">Accept or reject deposit, withdrawal, investment, and earnings requests.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600">Back to dashboard</a>
        </div>
        <form method="GET" action="{{ route('admin.requests.index') }}" class="mt-5 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
            @if($userId)<input type="hidden" name="user_id" value="{{ $userId }}">@endif
            <select name="type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                @foreach($types as $v => $label)<option value="{{ $v }}" {{ $type===$v?'selected':'' }}>{{ $label }}</option>@endforeach
            </select>
            <select name="status" class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                @foreach($statuses as $v => $label)<option value="{{ $v }}" {{ $status===$v?'selected':'' }}>{{ $label }}</option>@endforeach
            </select>
            <button type="submit" class="rounded-lg bg-[#d1111c] px-4 py-2 text-sm font-bold text-white">Filter</button>
        </form>
        @if($selectedUser)<p class="mt-3 text-xs text-slate-500">Showing logs for <span class="font-semibold text-slate-900">{{ $selectedUser->name }}</span>. <a href="{{ route('admin.requests.index', ['type' => $type, 'status' => $status]) }}" class="font-semibold text-[#d1111c]">Clear user filter</a></p>@endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[1000px] text-left text-sm">
            <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                <tr><th class="px-6 py-3">User</th><th class="px-6 py-3">Type</th><th class="px-6 py-3">Details</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Status</th><th class="px-6 py-3">Date</th><th class="px-6 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $tx)
                    @php
                        $badge = match($tx->status) {
                            'Approved','Completed','Credited' => 'bg-emerald-50 text-emerald-700',
                            'Pending' => 'bg-amber-50 text-amber-700',
                            'Rejected','Failed','Declined' => 'bg-red-50 text-red-700',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 align-top"><p class="font-semibold text-slate-900">{{ $tx->user->name ?? 'User' }}</p><p class="text-xs text-slate-500">{{ $tx->user->email ?? '' }}</p></td>
                        <td class="px-6 py-4 align-top capitalize"><p class="font-semibold text-slate-900">{{ $tx->type }}</p><p class="text-xs text-slate-500">{{ $tx->title }}</p></td>
                        <td class="px-6 py-4 align-top text-slate-600"><p>{{ $tx->details ?: '—' }}</p>@if(!empty($tx->meta['proof']))<p class="mt-1 text-xs text-slate-500">Proof: {{ $tx->meta['proof'] }}</p>@endif</td>
                        <td class="px-6 py-4 align-top font-semibold text-slate-900">${{ number_format((float)$tx->amount, 2) }}</td>
                        <td class="px-6 py-4 align-top"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">{{ $tx->status }}</span></td>
                        <td class="px-6 py-4 align-top text-slate-500 whitespace-nowrap">{{ $tx->created_at?->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4 align-top">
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
                    <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">No requests found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())<div class="border-t border-slate-200 px-6 py-4">{{ $transactions->links() }}</div>@endif
</section>
@endsection
