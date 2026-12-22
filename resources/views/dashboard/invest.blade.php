@extends('layouts.dashboard', ['title' => 'Investment Plans'])

@section('content')
@php
    $plans = [
        ['key' => 'beginner', 'name' => 'BEGINNER PLAN', 'min' => 1000, 'max' => 2500, 'duration' => '6 Days', 'roi' => 'Every Day', 'payout' => 'YES', 'featured' => false],
        ['key' => 'platinum', 'name' => 'PLATINUM PLAN', 'min' => 3000, 'max' => 5500, 'duration' => '18 Days', 'roi' => 'Every Day', 'payout' => 'YES', 'featured' => false],
        ['key' => 'premium', 'name' => 'PREMIUM PLAN', 'min' => 6000, 'max' => 10500, 'duration' => '21 Days', 'roi' => 'Every Day', 'payout' => 'YES', 'featured' => true],
        ['key' => 'standard-14x', 'name' => 'STANDARD 14X', 'min' => 11000, 'max' => 15500, 'duration' => '45 Days', 'roi' => 'Every Day', 'payout' => 'YES', 'featured' => false],
        ['key' => 'starter-12x', 'name' => 'STARTER 12X', 'min' => 16000, 'max' => 25000, 'duration' => '58 Days', 'roi' => 'Every Day', 'payout' => 'YES', 'featured' => false],
    ];
    $selectedPlan = request('plan');
@endphp
<style>
    .inv-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto max-w-7xl">
    <div class="mb-6 inv-enter">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Investments</p>
        <h1 class="mt-2 text-[30px] font-semibold leading-[1.2] text-slate-100 sm:text-[36px]">Investment Plans</h1>
        <p class="mt-2 max-w-3xl text-sm text-slate-400">Review every term before you submit an investment request. Minimum investment is $1,000. Choose to fund from your balance or make a new deposit.</p>
    </div>

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @foreach($plans as $plan)
            @php $isSelected = $selectedPlan === $plan['key']; @endphp
            <article class="inv-enter flex flex-col rounded-2xl border p-5 {{ $plan['featured'] ? 'border-[#d1111c]/50 bg-[#232a3d] ring-1 ring-[#d1111c]/25' : 'border-white/10 bg-[#1f2638]' }}" style="animation-delay: {{ $loop->index * 60 }}ms">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold tracking-wide text-white">{{ $plan['name'] }}</h3>
                        <p class="mt-1 text-xs text-slate-400">MirexBroker managed plan</p>
                    </div>
                    @if($plan['featured'])
                        <span class="rounded-full bg-[#d1111c] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white">Popular</span>
                    @endif
                </div>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                        <dt class="text-slate-300">Minimum</dt>
                        <dd class="font-bold text-white">${{ number_format($plan['min'], 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                        <dt class="text-slate-300">Maximum</dt>
                        <dd class="font-bold text-white">${{ number_format($plan['max'], 2) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                        <dt class="text-slate-300">Contract Lasts For</dt>
                        <dd class="font-bold text-white">{{ $plan['duration'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-white/10 pb-3">
                        <dt class="text-slate-300">ROI</dt>
                        <dd class="font-bold text-[#4ade80]">{{ $plan['roi'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-300">Principal Return</dt>
                        <dd class="font-bold text-[#4ade80]">{{ $plan['payout'] }}</dd>
                    </div>
                </dl>

                <div class="mt-auto space-y-3 pt-6">
                    <div>
                        <label for="amount-{{ $plan['key'] }}" class="mb-1.5 block text-xs font-semibold text-slate-400">Amount (USD)</label>
                        <input id="amount-{{ $plan['key'] }}" type="number" min="{{ $plan['min'] }}" max="{{ $plan['max'] }}" step="0.01" value="{{ $plan['min'] }}" class="plan-amount w-full rounded-lg border border-white/10 bg-[#2a3042] px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:border-[#d1111c] focus:outline-none focus:ring-2 focus:ring-[#d1111c]/20" required>
                        <p class="mt-1 text-[11px] text-slate-500">Min ${{ number_format($plan['min']) }} / Max ${{ number_format($plan['max']) }}</p>
                    </div>
                    <a href="{{ route('deposit', ['plan' => $plan['key']]) }}" data-plan="{{ $plan['key'] }}" class="invest-deposit-link block w-full rounded-lg bg-[#d1111c] py-3 text-center text-sm font-bold text-white transition hover:bg-[#b50e18]">Invest with new deposit</a>
                    <form method="POST" action="{{ route('invest.store') }}" class="invest-balance-form">
                        @csrf
                        <input type="hidden" name="plan" value="{{ $plan['key'] }}">
                        <input type="hidden" name="funding" value="balance">
                        <input type="hidden" name="amount" value="{{ $plan['min'] }}" class="balance-amount">
                        <button type="submit" class="w-full rounded-lg border border-white/20 py-3 text-sm font-bold text-white transition hover:border-[#d1111c] hover:text-[#fca5a5]">Invest using balance</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-6 rounded-xl border border-white/10 bg-[#1f2638] px-5 py-4 text-sm text-slate-400">
        <span class="font-semibold text-white">Note:</span> Selecting “Invest with new deposit” will take you to the deposit page with the selected plan and amount prefilled.
    </div>
</div>

<script>
(function () {
    document.querySelectorAll('.invest-deposit-link').forEach(function (link) {
        const card = link.closest('article');
        const amountInput = card ? card.querySelector('.plan-amount') : null;
        const balanceAmount = card ? card.querySelector('.balance-amount') : null;
        const form = card ? card.querySelector('.invest-balance-form') : null;
        if (!amountInput) return;

        const sync = function () {
            const val = amountInput.value || amountInput.min || '';
            const url = new URL(link.href, window.location.origin);
            if (val) url.searchParams.set('amount', val);
            link.href = url.pathname + '?' + url.searchParams.toString();
            if (balanceAmount) balanceAmount.value = val;
        };

        amountInput.addEventListener('input', sync);
        amountInput.addEventListener('change', sync);
        if (form) form.addEventListener('submit', sync);
        sync();
    });
})();
</script>
@endsection
