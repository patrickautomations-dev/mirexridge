@extends('layouts.admin', ['title' => 'Dashboard'])

@section('content')
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @php
        $cards = [
            ['label' => 'Total users', 'value' => $stats['users'], 'bg' => 'bg-[#003049] border-[#003049]', 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path>'],
            ['label' => 'Total active users', 'value' => $stats['active_users'], 'bg' => 'bg-emerald-600 border-emerald-600', 'icon' => '<path d="M9 12l2 2 4-4M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path>'],
            ['label' => 'Pending deposits', 'value' => $stats['pending_deposits'], 'bg' => 'bg-amber-500 border-amber-500', 'icon' => '<path d="M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path>'],
            ['label' => 'Total invest', 'value' => '$'.number_format((float)$stats['total_invest'], 2), 'bg' => 'bg-[#d1111c] border-[#d1111c]', 'icon' => '<path d="M3 17l6-6 4 4 8-8M21 7v6h-6"></path>'],
            ['label' => 'Total pending invest', 'value' => '$'.number_format((float)$stats['pending_invest_amount'], 2), 'bg' => 'bg-violet-600 border-violet-600', 'icon' => '<path d="M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path>'],
            ['label' => 'Total interest amount', 'value' => '$'.number_format((float)$stats['total_profit'], 2), 'bg' => 'bg-sky-600 border-sky-600', 'icon' => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>'],
            ['label' => 'Total withdraw', 'value' => '$'.number_format((float)$stats['total_withdraw'], 2), 'bg' => 'bg-teal-600 border-teal-600', 'icon' => '<path d="M12 19V5M5 12l7-7 7 7"></path>'],
            ['label' => 'Total pending withdraw', 'value' => '$'.number_format((float)$stats['pending_withdraw_amount'], 2), 'bg' => 'bg-rose-600 border-rose-600', 'icon' => '<path d="M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"></path>'],
        ];
    @endphp
    @foreach($cards as $card)
        <div class="rounded-xl border p-5 shadow-lg {{ $card['bg'] }}">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/80">{{ $card['label'] }}</p>
                    <p class="mt-3 truncate text-2xl font-bold text-white">{{ $card['value'] }}</p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white/20 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $card['icon'] !!}</svg>
                </span>
            </div>
        </div>
    @endforeach
</section>

<section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-6 py-5">
        <div>
            <h2 class="text-base font-bold text-slate-900">All users</h2>
            <p class="mt-1 text-xs text-slate-500">Every registered account, newest first. Open a user to manage funds, profile details, or activity.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-[#d1111c] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#b50e18]">Manage users</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                <tr>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Contact</th>
                    <th class="px-6 py-3">Balance</th>
                    <th class="px-6 py-3">Profit</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Joined</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ '@' . ($u->username ?? 'user') }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            <p>{{ $u->email }}</p>
                            <p class="text-xs text-slate-500">{{ $u->country ?? '—' }}</p>
                        </td>
                        <td class="px-6 py-4 font-semibold text-slate-900">${{ number_format((float)$u->balance, 2) }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-600">${{ number_format((float)$u->total_profit, 2) }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Active</span></td>
                        <td class="px-6 py-4 text-slate-500">{{ $u->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right"><a href="{{ route('admin.users.show', $u) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
