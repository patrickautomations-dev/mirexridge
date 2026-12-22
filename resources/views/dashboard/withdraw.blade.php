@extends('layouts.dashboard', ['title' => 'Withdraw'])

@section('content')
<style>
    .wd-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    .wd-enter-d{animation:payEnter .55s .1s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto max-w-6xl">
    <div class="mb-5 flex items-center justify-between lg:hidden wd-enter">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Withdrawals</p>
            <h2 class="text-lg font-bold text-white">Withdraw Your Funds</h2>
        </div>
        <a href="{{ route('dashboard') }}" class="flex items-center gap-1 rounded-lg border border-white/20 px-3 py-2 text-xs font-bold text-slate-300">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
            Back
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#1f2638] shadow-2xl wd-enter-d">
        <div class="grid lg:grid-cols-2">
            <div class="border-b border-white/10 px-6 py-8 sm:px-10 lg:border-b-0 lg:border-r lg:px-14 lg:py-12">
                <p class="text-sm font-semibold text-white">Balance: <span class="text-[#4ade80]">${{ number_format((float)(auth()->user()->balance ?? 0), 2) }}</span></p>

                <div class="mt-8">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">MirexBroker</p>
                    <h2 class="mt-2 text-4xl font-medium leading-tight tracking-tight text-white sm:text-5xl">Withdraw Crypto</h2>
                    <p class="mt-4 max-w-sm text-sm leading-6 text-slate-400">Request a secure withdrawal to your crypto wallet. Make sure your receiving address and network are correct.</p>

                    <div class="mt-8 space-y-4">
                        <a href="{{ route('deposit') }}" class="block text-lg font-medium text-white/70 transition hover:text-white">Deposit Crypto</a>
                        <span class="block cursor-default text-lg font-medium text-white">Withdraw Crypto</span>
                    </div>
                </div>

                <div class="mt-10 space-y-3">
                    <a href="{{ route('transactions') }}" class="block w-full rounded-lg bg-[#315cf0] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#2549c4]">View transactions</a>
                    <p class="text-center text-xs text-slate-500">Password confirmed for this session.</p>
                </div>
            </div>

            <div class="px-6 py-8 sm:px-10 lg:px-14 lg:py-12">
                <form method="POST" action="{{ route('withdraw.store') }}" class="mx-auto max-w-xl">
                    @csrf
                    <input id="withdraw-method" type="hidden" name="method" value="{{ old('method', 'ethereum') }}" required>

                    <p class="text-sm leading-6 text-slate-300">Chosen withdrawal method should correspond with your deposit method.</p>

                    <p class="mt-6 text-sm font-semibold text-white">Balance: <span class="text-[#4ade80]">${{ number_format((float)(auth()->user()->balance ?? 0), 2) }}</span></p>

                    <div class="mt-6">
                        <p class="mb-3 text-base font-medium text-white">Network</p>
                        <div class="flex flex-wrap gap-2" id="withdraw-tabs">
                            <button type="button" data-withdraw-tab data-method="ethereum" class="withdraw-tab rounded-lg border px-4 py-3 text-sm font-medium transition sm:px-6">Ethereum Withdrawal</button>
                            <button type="button" data-withdraw-tab data-method="usdt" class="withdraw-tab rounded-lg border px-4 py-3 text-sm font-medium transition sm:px-6">USDT (TRC20)</button>
                            <button type="button" data-withdraw-tab data-method="bitcoin" class="withdraw-tab rounded-lg border px-4 py-3 text-sm font-medium transition sm:px-6">Bitcoin Withdrawal</button>
                        </div>
                        @error('method')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="amount" class="mb-3 block text-base font-medium text-white">Amount</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                            <input id="amount" name="amount" type="number" min="1" step="0.01" value="{{ old('amount') }}" placeholder="Amount" class="w-full rounded-lg border border-white/10 bg-[#2a3042] py-3 pl-8 pr-4 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                        </div>
                        @error('amount')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="wallet_address" class="mb-3 block text-base font-medium text-white">Enter receiving wallet address</label>
                        <input id="wallet_address" name="wallet_address" type="text" value="{{ old('wallet_address') }}" placeholder="Enter wallet address" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                        @error('wallet_address')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <label for="transfer_code" class="mb-3 block text-base font-medium text-white">Transfer Code</label>
                        <input id="transfer_code" name="transfer_code" type="text" value="{{ old('transfer_code') }}" placeholder="Enter transfer code" class="w-full rounded-lg border border-white/10 bg-[#2a3042] px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-[#315df1] focus:outline-none focus:ring-2 focus:ring-[#315df1]/30">
                        @error('transfer_code')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="mt-8 w-full rounded-lg bg-[#315cf0] py-3.5 text-sm font-bold text-white transition hover:bg-[#2549c4]">Continue</button>

                    <a href="#" id="bank-withdraw" class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-[#00bdb0] py-3.5 text-sm font-bold text-white transition hover:bg-[#009e93]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10l9-7 9 7M4 10h16v9H4zM9 14v3M15 14v3"></path></svg>
                        Withdraw to Bank
                    </a>
                </form>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    const methodInput = document.getElementById('withdraw-method');
    const tabs = Array.from(document.querySelectorAll('[data-withdraw-tab]'));
    function setActive(method) {
        tabs.forEach((tab) => {
            const active = tab.dataset.method === method;
            tab.classList.toggle('border-[#315df1]', active);
            tab.classList.toggle('bg-[#315df1]', active);
            tab.classList.toggle('text-white', true);
            tab.classList.toggle('border-white/10', !active);
            tab.classList.toggle('bg-transparent', !active);
        });
        if (methodInput) methodInput.value = method;
    }
    tabs.forEach((tab) => tab.addEventListener('click', () => setActive(tab.dataset.method)));
    setActive(methodInput ? methodInput.value : 'ethereum');

    const bank = document.getElementById('bank-withdraw');
    if (bank) bank.addEventListener('click', function (e) {
        e.preventDefault();
        window.showToast('Bank withdrawals are not available at this time. Please use crypto withdrawal.', 'info');
    });
})();
</script>
@endsection
