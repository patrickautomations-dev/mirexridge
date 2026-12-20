@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold tracking-tight text-[#121416]">Dashboard</h1>
    <p class="text-xs font-medium text-slate-500">{{ now()->format('H:i d/m/Y') }}</p>
</div>

<section class="mt-5 flex flex-col gap-4 rounded-lg border border-slate-200 bg-white px-5 py-4 shadow-sm md:flex-row md:items-center md:justify-between">
    <div class="min-w-0">
        <p class="text-sm font-semibold text-[#121416]">Please set your cron URL to dispatch scheduled returns</p>
        <p class="mt-1 truncate text-xs text-slate-500">{{ url('/cron/interest') }}</p>
    </div>
    <button type="button" class="shrink-0 rounded-md bg-[#F57C3C] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#e46d2f]">Set Cron Url</button>
</section>

@php
    $cards = [
        ['label' => 'Total Invest', 'value' => number_format((float) $stats['total_invest'], 2), 'suffix' => '$', 'color' => 'bg-[#2563EB]', 'icon' => '<path d="M4 15h4v5H4v-5Zm6-5h4v10h-4V10Zm6-6h4v16h-4V4Z"></path>'],
        ['label' => 'Total Interest Amount', 'value' => number_format((float) $stats['total_profit'], 2), 'suffix' => '$', 'color' => 'bg-[#16A34A]', 'icon' => '<path d="M7 5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm10 9a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM19.8 4.4 4.4 19.8l1.4 1.4L21.2 5.8l-1.4-1.4Z"></path>'],
        ['label' => 'Total Active User', 'value' => (string) $stats['active_users'], 'suffix' => '', 'color' => 'bg-[#EA580C]', 'icon' => '<path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.4 0-8 2.2-8 5v2h16v-2c0-2.8-3.6-5-8-5Z"></path>'],
        ['label' => 'Total Pending Invest', 'value' => number_format((float) $stats['pending_invest_amount'], 2), 'suffix' => '$', 'color' => 'bg-[#7C3AED]', 'icon' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5v5.6l4.3 2.5-1 1.7L11 13V7h2Z"></path>'],
        ['label' => 'Total User', 'value' => (string) $stats['users'], 'suffix' => '', 'color' => 'bg-[#0891B2]', 'icon' => '<path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM9 14c-4 0-7 2.2-7 5v1h14v-1c0-2.8-3-5-7-5Zm7 0c-.7 0-1.4.1-2 .2 2 1 3.2 2.7 3.2 4.8V20H21v-1c0-2.6-2.2-4.7-5-5Z"></path>'],
        ['label' => 'Total Pending Withdraw', 'value' => number_format((float) $stats['pending_withdraw_amount'], 2), 'suffix' => '$', 'color' => 'bg-[#E11D48]', 'icon' => '<path d="M11 3h2v10l3.5-3.5 1.4 1.4L12 17.4 6.1 10.9l1.4-1.4L11 13V3Zm-8 15h18v2H3v-2Z"></path>'],
    ];
@endphp

<section class="mt-5 grid gap-5 md:grid-cols-2">
    @foreach($cards as $card)
        <div class="rounded-lg border border-white/10 px-5 py-4 shadow-sm {{ $card['color'] }}">
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-white/80">
                        <span class="sr-only">{{ $card['label'] }}</span>
                        {{ $card['label'] }}
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-white">
                        {{ $card['value'] }}
                        @if($card['suffix'] !== '')<span class="ml-1 text-lg font-medium text-white/80">{{ $card['suffix'] }}</span>@endif
                    </p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white shadow-sm ring-1 ring-black/5 text-[#101924]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $card['icon'] !!}</svg>
                </span>
            </div>
        </div>
    @endforeach
</section>

<section class="mt-6 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
        <div>
            <h2 class="text-sm font-bold text-[#121416]">All users</h2>
            <p class="mt-1 text-xs text-slate-500">Newest registered accounts.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="rounded-md border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-[#F57C3C] hover:text-[#F57C3C]">Manage users</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-xs">
            <thead class="bg-[#EDF0FD] text-[11px] font-semibold uppercase tracking-wide text-[#121416]">
                <tr>
                    <th class="px-5 py-3">Username</th>
                    <th class="px-5 py-3">Full Name</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Country</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr>
                        <td class="px-5 py-3 font-semibold text-[#121416]">{{ '@' . ($u->username ?? 'user') }}</td>
                        <td class="px-5 py-3 text-slate-700">{{ $u->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $u->email }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $u->country ?: '—' }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold bg-[#47C363]/15 text-[#2E8B45]">Active</span>
                        </td>
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.users.show', $u) }}" class="inline-flex items-center gap-1.5 rounded-md border border-[#F57C3C] px-3 py-1.5 text-[11px] font-bold text-[#F57C3C] transition hover:bg-[#F57C3C]/10">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"></path>
                                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                                </svg>
                                Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
