<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $metaTitle = ($title ?? 'Dashboard') . ' | MirexBroker';
    @endphp
    <title>{{ $metaTitle }}</title>
    @include('layouts.head-meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif}
        .numeric-font{font-family:'Space Grotesk','Source Sans 3',Arial,Helvetica,sans-serif;font-variant-numeric:tabular-nums;letter-spacing:-.02em}
        .tv-wrap{min-height:420px}
        .tv-wrap-sm{min-height:320px}
        .portfolio-wave-area{animation:portfolioWaveFade .9s ease-out both}
        .portfolio-wave-line{stroke-dasharray:1;stroke-dashoffset:1;animation:portfolioWaveDraw 1.3s ease-out forwards}
        @keyframes portfolioWaveDraw{to{stroke-dashoffset:0}}
        @keyframes portfolioWaveFade{from{opacity:0}to{opacity:1}}
        #toast-root{position:fixed;top:1rem;right:1rem;z-index:80;display:flex;flex-direction:column;gap:.75rem;pointer-events:none;width:min(24rem,calc(100vw - 2rem))}
        .toast{pointer-events:auto;display:flex;align-items:flex-start;gap:.75rem;border:1px solid rgba(255,255,255,.12);border-radius:.9rem;padding:.9rem 1rem;background:#1f2638;color:#f8fafc;box-shadow:0 18px 40px rgba(0,0,0,.35);backdrop-filter:blur(8px);opacity:0;transform:translateY(-16px) scale(.96);transition:opacity .35s ease,transform .35s cubic-bezier(.22,1,.36,1),max-height .35s ease,margin .35s ease;max-height:200px;overflow:hidden}
        .toast.toast-show{opacity:1;transform:translateY(0) scale(1)}
        .toast.toast-hide{opacity:0;transform:translateY(-12px) scale(.96);max-height:0;margin-top:-.75rem;padding-top:0;padding-bottom:0;border-width:0}
        .toast-icon{margin-top:.1rem;display:inline-flex;height:1.75rem;width:1.75rem;flex:0 0 auto;align-items:center;justify-content:center;border-radius:9999px}
        .toast-success .toast-icon{background:rgba(34,197,94,.18);color:#4ade80}
        .toast-error .toast-icon{background:rgba(209,17,28,.18);color:#f87171}
        .toast-info .toast-icon{background:rgba(49,92,240,.18);color:#93c5fd}
        .toast-title{font-size:.8rem;font-weight:800;letter-spacing:.02em}
        .toast-msg{font-size:.82rem;line-height:1.35;color:#cbd5e1;margin-top:.1rem}
        .toast-close{margin-left:auto;color:#94a3b8;transition:color .2s ease}
        .toast-close:hover{color:#fff}
    </style>
</head>
<body class="bg-[#2a3042] text-slate-100 min-h-screen">
@php
    $user = auth()->user();
    $profileUsername = $user->username ?: 'user';
    $initial = strtoupper(substr($profileUsername, 0, 1));
    $nav = [
        ['label'=>'Dashboard','route'=>'dashboard','icon'=>'home'],
        ['label'=>'Stock Trading','route'=>'stocks','icon'=>'chart'],
        ['label'=>'Deposit','route'=>'deposit','icon'=>'plus'],
        ['label'=>'Investments','route'=>'invest','icon'=>'card'],
        ['label'=>'Withdrawals','route'=>'withdraw','icon'=>'up'],
        ['label'=>'Transactions','route'=>'transactions','icon'=>'list','children'=>[
            ['label'=>'All Transactions','type'=>'all'],
            ['label'=>'Deposits','type'=>'deposit'],
            ['label'=>'Withdrawals','type'=>'withdraw'],
            ['label'=>'Earnings','type'=>'earnings'],
            ['label'=>'Investments','type'=>'investment'],
        ]],
        ['label'=>'Profile','route'=>'settings','icon'=>'user'],
    ];
    if ($user->is_admin) {
        $nav[] = ['label' => 'Admin Panel', 'route' => 'admin.dashboard', 'icon' => 'shield'];
    }
    $icons = [
        'home'=>'<path d="M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path>',
        'chart'=>'<path d="M3 17l6-6 4 4 7-8"></path><path d="M14 7h7v7"></path>',
        'plus'=>'<path d="M12 4v16M4 12h16"></path>',
        'card'=>'<path d="M3 7h18v13H3zM3 11h18"></path>',
        'up'=>'<path d="M12 3v18M5 10l7-7 7 7"></path>',
        'list'=>'<path d="M4 6h16M4 12h16M4 18h16"></path>',
        'user'=>'<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
        'shield'=>'<path d="M12 3l7 3v5c0 5-3.5 7.5-7 8-3.5-.5-7-3-7-8V6l7-3z"></path><path d="M9 12l2 2 4-4"></path>',
    ];
@endphp
<div class="relative min-h-screen bg-[#2a3042] text-slate-100">
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-[300px] flex-col border-r border-white/10 bg-[#003049] lg:flex">
        <div class="flex h-20 items-center justify-center border-b border-white/10 px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}" alt="MirexBroker" class="h-10 w-auto">
                <span class="text-2xl font-extrabold tracking-tight text-white">MirexBroker</span>
            </a>
        </div>
        <div class="mx-5 mt-5 rounded-xl border border-white/10 bg-[#1d3557] p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#d1111c] text-sm font-bold text-white">{{ $initial }}</div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-white">{{ $user->name ?? $user->username }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                </div>
            </div>
            <div class="mt-4 border-t border-white/10 pt-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account balance</p>
                <p class="numeric-font mt-1 text-2xl font-bold text-white">${{ number_format((float)($user->balance ?? 0), 2) }}</p>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <a href="{{ route('deposit') }}" class="rounded-lg bg-[#d1111c] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#b50e18]">Deposit</a>
                    <a href="{{ route('invest') }}" class="rounded-lg bg-[#315cf0] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#2549c4]">Invest</a>
                </div>
            </div>
        </div>
        <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
            @foreach($nav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ $active ? 'bg-[#d1111c] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17l5-5-5-5M20 12H9M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black/60 lg:hidden"></div>
    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-[285px] -translate-x-full flex-col border-r border-white/10 bg-[#003049] transition-transform duration-300 lg:hidden">
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.svg') }}" alt="MirexBroker" class="h-9 w-auto">
                <span class="text-xl font-extrabold text-white">MirexBroker</span>
            </a>
            <button id="close-sidebar" type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-white" aria-label="Close menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
            </button>
        </div>
        <div class="mx-5 mt-5 rounded-xl border border-white/10 bg-[#1d3557] p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#d1111c] text-sm font-bold text-white">{{ $initial }}</div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-white">{{ $user->name ?? $user->username }}</p>
                    <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                </div>
            </div>
            <div class="mt-4 border-t border-white/10 pt-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Account balance</p>
                <p class="numeric-font mt-1 text-2xl font-bold text-white">${{ number_format((float)($user->balance ?? 0), 2) }}</p>
            </div>
        </div>
        <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
            @foreach($nav as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ $active ? 'bg-[#d1111c] text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 17l5-5-5-5M20 12H9M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6"></path></svg>
                    Logout
                </button>
            </form>
        </nav>
    </aside>

    <div class="lg:pl-[300px]">
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-white/10 bg-[#2a3042]/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <button id="open-sidebar" type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-white/15 text-white lg:hidden" aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
                </button>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">MirexBroker</p>
                    <h1 class="text-lg font-bold text-white sm:text-xl">{{ $title ?? 'Dashboard' }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative" id="user-profile-menu">
                    <button id="user-profile-toggle" type="button" class="flex h-10 w-10 items-center justify-center rounded-full bg-[#d1111c] text-white transition hover:bg-[#b50e18]" aria-label="Open profile menu" aria-haspopup="true" aria-expanded="false">
                        <svg data-profile-icon class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M20 21a8 8 0 0 0-16 0"></path>
                            <circle cx="12" cy="8" r="4"></circle>
                        </svg>
                    </button>
                    <div id="user-profile-dropdown" class="absolute right-0 top-full z-50 mt-3 hidden w-64 overflow-hidden rounded-xl border border-white/10 bg-[#1d3557] shadow-2xl shadow-black/30">
                        <div class="flex items-center gap-3 border-b border-white/10 px-4 py-3">
                            <span data-profile-initial="{{ $initial }}" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#d1111c] text-sm font-bold text-white">{{ $initial }}</span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-white">{{ '@' . $profileUsername }}</p>
                                <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="p-2">
                            <a href="{{ route('settings') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Profile</a>
                            <a href="{{ route('transactions') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Transactions</a>
                            <a href="{{ route('withdraw') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Withdrawals</a>
                            @if($user->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-lg px-3 py-2.5 text-sm text-slate-200 transition hover:bg-white/10 hover:text-white">Admin Panel</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-white/10 pt-1">
                                @csrf
                                <button type="submit" class="flex w-full items-center rounded-lg px-3 py-2.5 text-sm text-rose-300 transition hover:bg-white/10 hover:text-rose-200">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        @if(session('impersonator_id'))
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-amber-300/30 bg-amber-50 px-4 py-3 sm:px-6 lg:px-8" data-impersonation-banner>
                <p class="text-xs font-semibold text-amber-800">
                    Impersonation active: you are viewing as
                    <span class="font-bold">{{ '@'.($user->username ?: $user->name) }}</span>.
                </p>
                <form method="POST" action="{{ route('admin.impersonation.leave') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-amber-700">Return to admin</button>
                </form>
            </div>
        @endif

        <main class="px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</div>
<div id="toast-root" aria-live="polite" aria-atomic="true"></div>
<script>
window.showToast = function(message, type = 'info', title) {
    const root = document.getElementById('toast-root');
    if (!root) return;
    const el = document.createElement('div');
    const kind = ['success','error','info'].includes(type) ? type : 'info';
    const labels = {success:'Success', error:'Attention', info:'Notice'};
    const icon = kind === 'success'
        ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l5 5L20 7"/></svg>'
        : kind === 'error'
        ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v5M12 16h.01M12 3l9 16H3l9-16z"/></svg>'
        : '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8h.01M11 12h1v4h1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>';
    el.className = 'toast toast-' + kind;
    el.innerHTML = '<span class="toast-icon">' + icon + '</span>'
        + '<div class="min-w-0"><p class="toast-title">' + (title || labels[kind]) + '</p><p class="toast-msg"></p></div>'
        + '<button type="button" class="toast-close" aria-label="Close"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
    el.querySelector('.toast-msg').textContent = message;
    root.appendChild(el);
    requestAnimationFrame(function(){ requestAnimationFrame(function(){ el.classList.add('toast-show'); }); });
    const remove = function(){
        if (el.dataset.closing) return;
        el.dataset.closing = '1';
        el.classList.remove('toast-show');
        el.classList.add('toast-hide');
        setTimeout(function(){ el.remove(); }, 360);
    };
    el.querySelector('.toast-close').addEventListener('click', remove);
    setTimeout(remove, 4200);
};
(function(){
    const open=document.getElementById('open-sidebar');
    const close=document.getElementById('close-sidebar');
    const sidebar=document.getElementById('mobile-sidebar');
    const overlay=document.getElementById('sidebar-overlay');
    function show(){sidebar.classList.remove('-translate-x-full');overlay.classList.remove('hidden');}
    function hide(){sidebar.classList.add('-translate-x-full');overlay.classList.add('hidden');}
    if(open) open.addEventListener('click',show);
    if(close) close.addEventListener('click',hide);
    if(overlay) overlay.addEventListener('click',hide);

    document.querySelectorAll('[data-subnav-toggle]').forEach(function(btn){
        btn.addEventListener('click', function(){
            const menu = btn.parentElement.querySelector('[data-subnav-menu]');
            const arrow = btn.querySelector('[data-subnav-arrow]');
            if(!menu) return;
            const hidden = menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
            if(arrow) arrow.classList.toggle('rotate-180', !hidden);
        });
    });

    const profileToggle = document.getElementById('user-profile-toggle');
    const profileDropdown = document.getElementById('user-profile-dropdown');
    const profileMenu = document.getElementById('user-profile-menu');
    const closeProfileMenu = function(){
        if(!profileDropdown) return;
        profileDropdown.classList.add('hidden');
        if(profileToggle) profileToggle.setAttribute('aria-expanded', 'false');
    };
    if(profileToggle && profileDropdown){
        profileToggle.addEventListener('click', function(event){
            event.stopPropagation();
            const willShow = profileDropdown.classList.contains('hidden');
            profileDropdown.classList.toggle('hidden', !willShow);
            profileToggle.setAttribute('aria-expanded', willShow ? 'true' : 'false');
        });
        document.addEventListener('click', function(event){
            if(profileMenu && !profileMenu.contains(event.target)) closeProfileMenu();
        });
        document.addEventListener('keydown', function(event){
            if(event.key === 'Escape') closeProfileMenu();
        });
    }

    @if(session('toast'))
    window.showToast(@json(session('toast')), @json(session('toast_type', 'success')));
    @endif
    @if(session('status'))
    window.showToast(@json(session('status')), 'success');
    @endif
    @if($errors->any())
    window.showToast(@json($errors->first()), 'error');
    @endif
})();
</script>
@include('smartsupp')
</body>
</html>
