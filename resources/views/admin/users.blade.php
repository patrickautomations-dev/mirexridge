@extends('layouts.admin', ['title' => 'Users'])

@section('content')
<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 px-6 py-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">User accounts</h2>
                <p class="mt-1 text-xs text-slate-500">Open an account to manage funds, profile details, and user activity.</p>
            </div>
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full max-w-sm items-center gap-2 sm:w-auto">
                <input type="search" name="q" value="{{ $q }}" placeholder="Search name, email, username" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-[#d1111c] focus:outline-none">
                <button type="submit" class="rounded-lg bg-[#d1111c] px-4 py-2 text-sm font-bold text-white transition hover:bg-[#b50e18]">Search</button>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[950px] text-left text-sm">
            <thead class="bg-[#003049] text-xs uppercase tracking-wider text-white">
                <tr><th class="px-6 py-3">User</th><th class="px-6 py-3">Contact</th><th class="px-6 py-3">Balance</th><th class="px-6 py-3">Deposits</th><th class="px-6 py-3">Withdrawals</th><th class="px-6 py-3">Profit</th><th class="px-6 py-3">Joined</th><th class="px-6 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4"><p class="font-semibold text-slate-900">{{ $u->name }}</p><p class="text-xs text-slate-500">{{ '@' . ($u->username ?? 'user') }} @if($u->is_admin)<span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-bold text-slate-700">Admin</span>@endif</p></td>
                        <td class="px-6 py-4 text-slate-600"><p>{{ $u->email }}</p><p class="text-xs text-slate-500">{{ $u->country ?? '—' }}</p></td>
                        <td class="px-6 py-4 font-semibold text-slate-900">${{ number_format((float)$u->balance, 2) }}</td>
                        <td class="px-6 py-4 text-slate-700">${{ number_format((float)$u->total_deposits, 2) }}</td>
                        <td class="px-6 py-4 text-slate-700">${{ number_format((float)$u->total_withdrawals, 2) }}</td>
                        <td class="px-6 py-4 font-semibold text-emerald-600">${{ number_format((float)$u->total_profit, 2) }}</td>
                        <td class="px-6 py-4 text-slate-500">{{ $u->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right"><a href="{{ route('admin.users.show', $u) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Open</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-6 py-10 text-center text-slate-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())<div class="border-t border-slate-200 px-6 py-4">{{ $users->links() }}</div>@endif
</section>
@endsection
