@extends('layouts.dashboard', ['title' => 'Profile'])

@section('content')
@php $user = auth()->user(); $initial = strtoupper(substr($user->name ?? $user->username ?? 'U', 0, 1)); @endphp
<style>
    .pf-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto max-w-5xl pf-enter">
    <div class="mb-6">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Account</p>
        <h1 class="mt-2 text-[30px] font-semibold leading-[1.2] text-white sm:text-[36px]">Profile</h1>
        <p class="mt-2 text-sm text-slate-400">Manage your MirexBroker account details and security.</p>
    </div>

    <div class="grid gap-5 lg:grid-cols-[320px_minmax(0,1fr)] lg:items-start">
        <aside class="self-start rounded-2xl border border-white/10 bg-[#1f2638] p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#d1111c] text-2xl font-bold text-white">{{ $initial }}</div>
                <div class="min-w-0">
                    <p class="truncate text-lg font-bold text-white">{{ $user->name }}</p>
                    <p class="truncate text-sm text-slate-400">{{ '@' . ($user->username ?? 'user') }}</p>
                </div>
            </div>
            <div class="mt-6 space-y-3 border-t border-white/10 pt-5 text-sm">
                <div class="flex items-center justify-between gap-4"><span class="text-slate-400">Account type</span><span class="font-semibold text-white">{{ $user->account_type ?? 'Individual' }}</span></div>
                <div class="flex items-center justify-between gap-4"><span class="text-slate-400">Country</span><span class="font-semibold text-white">{{ $user->country ?? '—' }}</span></div>
                <div class="flex items-center justify-between gap-4"><span class="text-slate-400">Balance</span><span class="font-semibold text-[#4ade80]">${{ number_format((float)($user->balance ?? 0), 2) }}</span></div>
                <div class="flex items-center justify-between gap-4"><span class="text-slate-400">Status</span><span class="inline-flex items-center rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-400">Active</span></div>
            </div>
        </aside>

        <div class="space-y-5">
            <section class="rounded-2xl border border-white/10 bg-[#1f2638] p-6">
                <h2 class="text-lg font-bold text-white">Personal Information</h2>
                <p class="mt-1 text-sm text-slate-400">Update your account profile details.</p>
                <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">Full name</label>
                            <input name="name" type="text" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">Username</label>
                            <input name="username" type="text" value="{{ old('username', $user->username) }}" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">Email</label>
                            <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">Country</label>
                            <input name="country" type="text" value="{{ old('country', $user->country) }}" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-lg bg-[#d1111c] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#b50e18]">Save Changes</button>
                    </div>
                </form>
            </section>

            <section class="rounded-2xl border border-white/10 bg-[#1f2638] p-6">
                <h2 class="text-lg font-bold text-white">Security</h2>
                <p class="mt-1 text-sm text-slate-400">Update your password to keep your account secure.</p>
                <form method="POST" action="{{ route('profile.password') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-white">Current password</label>
                        <input name="current_password" type="password" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">New password</label>
                            <input name="password" type="password" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-white">Confirm new password</label>
                            <input name="password_confirmation" type="password" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-lg bg-[#315cf0] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#2549c4]">Update Password</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
