@extends('layouts.dashboard', ['title' => 'Make Payment'])

@section('content')
@php
    $dt = now()->format('D, d M Y');
@endphp
<style>
    .pay-enter{animation:payEnter .55s cubic-bezier(.22,1,.36,1) both}
    .pay-enter-delay{animation:payEnter .55s .12s cubic-bezier(.22,1,.36,1) both}
    @keyframes payEnter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
</style>
<div class="mx-auto max-w-6xl">
    <div class="mb-8 pay-enter">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Deposit</p>
        <h1 class="mt-2 text-[32px] font-semibold leading-[1.2] text-slate-100 sm:text-[36px]">Make Payment</h1>
        <p class="mt-2 text-sm text-slate-400">Send your payment to the wallet address below and upload proof to complete your deposit.</p>
    </div>

    <div class="mb-5 rounded-xl border border-white/10 bg-transparent p-4 pay-enter-delay">
        <div class="grid gap-5 md:grid-cols-12">
            <div class="md:col-span-4">
                <div class="rounded-xl border border-white/10 bg-[#1f2638] p-5 shadow-[0_0_20px_rgba(0,0,0,0.12)]">
                    <small class="text-[11px] font-bold uppercase tracking-[0.16em] text-slate-400">Payment Info</small>
                    <h6 class="mb-6 mt-2 text-base font-semibold leading-[1.4] text-white">
                        You are depositing <strong class="font-black text-[#f87171]">${{ $amountDisplay }}</strong> into your account.
                    </h6>

                    <div class="space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                            <span class="text-slate-400">Date/Time</span>
                            <span class="font-medium text-[#7dd3fc]">{{ $dt }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                            <span class="text-slate-400">Mode</span>
                            <span class="font-medium text-[#7dd3fc]">{{ $method['label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                            <span class="text-slate-400">Amount</span>
                            <span class="font-medium text-[#7dd3fc]">${{ $amountDisplay }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-400">Network</span>
                            <span class="font-medium text-[#7dd3fc]">{{ $method['network'] }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('deposit') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-slate-300 transition hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"></path></svg>
                    Back to deposit
                </a>
            </div>

            <div class="md:col-span-8">
                <div class="rounded-xl border border-white/10 bg-[#1f2638] p-5 pb-8 md:p-6 md:pb-10">
                    <div class="mb-4 mt-2 text-center">
                        <span class="inline-flex items-center rounded-full border border-[#d1111c]/30 bg-[#d1111c]/10 px-4 py-1.5">
                            <span class="rounded-full bg-[#d1111c] px-2.5 py-1 text-[11px] font-bold leading-none text-white">Payment method</span>
                        </span>
                    </div>

                    <div class="mt-8 flex items-center gap-3">
                        <img src="{{ $method['icon'] }}" alt="{{ $method['label'] }}" class="h-10 w-10 rounded-full bg-white/5 p-1">
                        <div>
                            <p class="text-sm font-bold text-white">{{ $method['name'] }}</p>
                            <p class="text-xs text-slate-400">Send only {{ $method['label'] }} via the {{ $method['network'] }} network.</p>
                        </div>
                    </div>

                    <h6 class="mb-2 mt-8 text-base font-semibold text-white"><strong class="font-black">Address:</strong></h6>

                    <div class="mb-4">
                        <div class="flex">
                            <input id="reflink" type="text" value="{{ $method['address'] }}" readonly class="h-11 min-w-0 flex-1 rounded-l-md border border-r-0 border-white/15 bg-[#2a3042] px-3 text-sm leading-6 text-white shadow-[inset_0_1px_1px_rgba(0,0,0,0.2)] focus:outline-none">
                            <button id="copy-wallet-address" type="button" aria-label="Copy Address" title="Copy Address" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-r-md border border-white/15 bg-[#2d2d2d] text-slate-300 transition hover:bg-[#3a3a3a] hover:text-white">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"></path></svg>
                            </button>
                        </div>
                        <small class="mt-2 block text-[12px] leading-5 text-slate-400"><strong class="text-slate-300">Network Type:</strong> {{ $method['network'] }}</small>
                    </div>

                    <div class="mt-5 rounded-lg border border-amber-500/20 bg-amber-500/10 px-4 py-3 text-xs leading-5 text-amber-200">
                        Ensure you send the exact amount and use the correct network. Transactions sent to the wrong address or network may be lost.
                    </div>

                    <form method="POST" action="{{ route('deposit.submit') }}" enctype="multipart/form-data" class="mt-7">
                        @csrf
                        <input type="hidden" name="amount" value="{{ $amount }}">
                        <input type="hidden" name="method" value="{{ $methodKey }}">

                        <div class="mb-4 pt-2">
                            <label class="mb-2 block text-sm font-semibold text-white">Proof of payment</label>
                            <label class="block cursor-pointer">
                                <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" required>
                                <span class="flex h-[52px] w-full items-center justify-center gap-2 rounded-lg border border-white/10 bg-[#2a3042] px-5 py-3 text-sm text-slate-200 shadow-[inset_0_1px_1px_rgba(0,0,0,0.2)] transition hover:bg-[#32394f]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"></path></svg>
                                    <span id="proof-file-name">Upload Proof of Payment</span>
                                </span>
                            </label>
                            <p class="mt-2 text-xs text-slate-400">Accepted: JPG, PNG, WEBP. Max 5MB.</p>
                            @error('proof')
                                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <button type="submit" class="mt-2 w-full rounded-lg bg-[#315cf0] px-7 py-3.5 text-base font-semibold leading-6 text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition hover:bg-[#2549c4]">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const walletAddress = document.getElementById('reflink');
    const copyBtn = document.getElementById('copy-wallet-address');
    const proofInput = document.getElementById('proof');
    const proofFileName = document.getElementById('proof-file-name');

    if (copyBtn && walletAddress) {
        copyBtn.addEventListener('click', async () => {
            const address = walletAddress.value.trim();
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(address);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = address;
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';
                    document.body.appendChild(temporaryInput);
                    temporaryInput.select();
                    document.execCommand('copy');
                    temporaryInput.remove();
                }
                window.showToast('Wallet address copied.', 'success');
            } catch (e) {
                window.showToast('Could not copy address. Please copy it manually.', 'error');
            }
        });
    }

    if (proofInput && proofFileName) {
        proofInput.addEventListener('change', () => {
            proofFileName.textContent = proofInput.files[0]?.name || 'Upload Proof of Payment';
        });
    }
})();
</script>
@endsection
