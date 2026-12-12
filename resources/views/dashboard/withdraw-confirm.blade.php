@extends('layouts.dashboard', ['title' => 'Confirm Password'])

@section('content')
<style>
    .wd-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto flex min-h-[60vh] max-w-lg items-center justify-center">
    <div class="wd-enter w-full rounded-2xl border border-white/10 bg-[#1f2638] p-6 shadow-2xl sm:p-8">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#d1111c]/15 text-[#f87171]">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="11" width="14" height="10" rx="2"></rect><path d="M8 11V7a4 4 0 1 1 8 0v4"></path></svg>
        </div>
        <h2 class="mt-5 text-center text-2xl font-bold text-white">Confirm Password</h2>
        <p class="mt-2 text-center text-sm text-slate-400">For your security, enter your password to continue to withdrawals.</p>

        <form method="POST" action="{{ route('withdraw.confirm.store') }}" class="mt-7 space-y-4">
            @csrf
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-white">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autofocus placeholder="Enter your password" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 pr-12 text-sm text-white placeholder-slate-500 focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20">
                    <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-slate-400 hover:text-white" aria-label="Show password">
                        <svg id="eye-icon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full rounded-lg bg-[#d1111c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#b50e18]">Confirm &amp; Continue</button>
            <a href="{{ route('dashboard') }}" class="block text-center text-sm font-semibold text-slate-400 transition hover:text-white">Back to dashboard</a>
        </form>
    </div>
</div>

<script>
(function () {
    const input = document.getElementById('password');
    const btn = document.getElementById('toggle-password');
    if (!input || !btn) return;
    btn.addEventListener('click', function () {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
})();
</script>
@endsection
