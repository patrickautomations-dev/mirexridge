@extends('layouts.dashboard')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="rounded-xl border border-white/10 bg-[#1f2638] p-8">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">MirexBroker</p>
        <h2 class="mt-2 text-3xl font-extrabold text-white">{{ $heading ?? $title }}</h2>
        <p class="mt-3 max-w-2xl text-slate-300">{{ $description ?? 'This section is available in your MirexBroker account.' }}</p>
        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-lg border border-white/10 bg-[#232a3d] p-5">
                <p class="text-sm font-semibold text-white">Account</p>
                <p class="mt-2 text-sm text-slate-400">{{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
            </div>
            <div class="rounded-lg border border-white/10 bg-[#232a3d] p-5">
                <p class="text-sm font-semibold text-white">Status</p>
                <p class="mt-2 text-sm text-emerald-400">Active</p>
            </div>
        </div>
        <div class="mt-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-[#d1111c] px-5 py-3 text-sm font-bold text-white hover:bg-[#b50e18]">Back to Dashboard</a>
        </div>
    </div>
</div>
@endsection
