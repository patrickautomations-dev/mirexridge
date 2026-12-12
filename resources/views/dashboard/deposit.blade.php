@extends('layouts.dashboard', ['title' => 'Deposit'])

@section('content')
<div class="mx-auto max-w-6xl">
    <div class="grid gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
        <section class="min-w-0 rounded-2xl border border-white/10 bg-[#1f2638] p-5 sm:p-7">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Deposit</p>
                <p class="mt-1 text-sm text-slate-300">Enter any amount and choose a payment method to continue.</p>
            </div>

            @php
                $selectedPlan = request('plan');
                $planNames = ['beginner' => 'Beginner Plan', 'platinum' => 'Platinum Plan', 'premium' => 'Premium Plan', 'standard-14x' => 'Standard 14X', 'starter-12x' => 'Starter 12X'];
            @endphp
            @if($selectedPlan && isset($planNames[$selectedPlan]))
                <div class="mt-5 rounded-lg border border-[#315cf0]/30 bg-[#315cf0]/10 px-4 py-3 text-sm text-blue-100">
                    Funding for <span class="font-bold text-white">{{ $planNames[$selectedPlan] }}</span>. The selected investment amount has been prefilled below.
                </div>
            @endif

            <form id="depositForm" method="GET" action="{{ route('deposit.payment') }}" class="mt-6 space-y-6">
                @if($selectedPlan)
                    <input type="hidden" name="plan" value="{{ $selectedPlan }}">
                @endif
                <div>
                    <label for="amount" class="mb-2 block text-sm font-bold text-white">Enter Amount</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">$</span>
                        <input id="amount" name="amount" type="number" min="1" step="0.01" value="{{ old('amount', request('amount')) }}" placeholder="Enter Amount" required class="w-full rounded-lg border border-white/10 bg-[#2a3042] py-3 pl-8 pr-4 text-sm text-white placeholder-slate-400 focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/30">
                    </div>
                    <p class="mt-2 text-xs text-slate-400">You can deposit any amount you want.</p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-white">Choose payment method from the list below</h3>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @php
                            $methods = [
                                ['value' => 'btc', 'label' => 'BTC', 'sub' => 'Bitcoin (BTC)', 'img' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/bitcoin.png'],
                                ['value' => 'usdt-trc20', 'label' => 'USDT', 'sub' => 'USDT (TRC20)', 'img' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
                                ['value' => 'usdt-erc20', 'label' => 'USDT', 'sub' => 'USDT (ERC20)', 'img' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
                                ['value' => 'eth', 'label' => 'ETH', 'sub' => 'Ethereum (ETH)', 'img' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/ethereum.png'],
                                ['value' => 'usdt-bep20', 'label' => 'USDT', 'sub' => 'USDT (BEP20)', 'img' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
                            ];
                        @endphp
                        @foreach($methods as $i => $m)
                            <label class="block cursor-pointer">
                                <input type="radio" name="method" value="{{ $m['value'] }}" class="peer sr-only" required {{ $i === 0 ? 'checked' : '' }}>
                                <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-[#2a3042] px-4 py-3 transition hover:border-white/25 peer-checked:border-[#d1111c] peer-checked:bg-[#d1111c]/10 peer-checked:ring-1 peer-checked:ring-[#d1111c]/40 peer-checked:[&_svg]:opacity-100">
                                    <span class="flex min-w-0 items-center gap-3">
                                        <img src="{{ $m['img'] }}" alt="{{ $m['label'] }}" class="h-7 w-7 rounded-full">
                                        <span class="min-w-0">
                                            <span class="block text-sm font-bold text-white">{{ $m['label'] }}</span>
                                            <span class="block truncate text-[11px] text-slate-400">{{ $m['sub'] }}</span>
                                        </span>
                                    </span>
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded border border-white/30 bg-transparent">
                                        <svg class="h-3.5 w-3.5 text-white opacity-0 transition" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"></path></svg>
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#315cf0] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#2549c4]">Proceed to Payment</button>
            </form>
        </section>

        <aside class="min-w-0 space-y-4">
            <div class="rounded-2xl border border-white/10 bg-[#1f2638] p-5">
                <div class="rounded-xl border border-[#315cf0] bg-[#2a3042] p-4 shadow-sm">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">TOTAL DEPOSIT</p>
                    <p id="totalDeposit" class="mt-2 text-2xl font-bold text-white">${{ number_format((float)(auth()->user()->total_deposits ?? 0), 2) }}</p>
                    <p class="mt-2 text-xs text-slate-400">Current account balance: ${{ number_format((float)(auth()->user()->balance ?? 0), 2) }}</p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#1f2638] p-5">
                <h3 class="text-sm font-bold text-white">Deposit Tips</h3>
                <ul class="mt-3 space-y-2 text-xs text-slate-400">
                    <li class="flex gap-2"><span class="text-[#d1111c]">•</span><span>Select the correct network for USDT deposits.</span></li>
                    <li class="flex gap-2"><span class="text-[#d1111c]">•</span><span>Deposits are credited after network confirmation.</span></li>
                    <li class="flex gap-2"><span class="text-[#d1111c]">•</span><span>Double-check the wallet address before sending.</span></li>
                </ul>
            </div>

            <div class="rounded-2xl border border-white/10 bg-[#1f2638] px-5 py-4">
                <a href="{{ route('transactions') }}" class="flex items-center justify-between text-sm font-semibold text-slate-200 transition hover:text-white">
                    View transactions
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </a>
            </div>
        </aside>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('depositForm');
    const amount = document.getElementById('amount');
    if (!form) return;
    form.addEventListener('submit', function (e) {
        const val = parseFloat(amount.value || '0');
        if (!val || val <= 0) {
            e.preventDefault();
            window.showToast('Please enter a valid deposit amount.', 'error');
            amount.focus();
            return;
        }
        const method = form.querySelector('input[name="method"]:checked');
        window.showToast('Preparing ' + (method ? method.value.toUpperCase() : '') + ' payment for $' + val.toFixed(2) + '...', 'success');
    });
})();
</script>
@endsection
