<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} | MirexRidge</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif}
        #toast-root{position:fixed;top:1rem;right:1rem;z-index:80;display:flex;flex-direction:column;gap:.75rem;pointer-events:none;width:min(24rem,calc(100vw - 2rem))}
        .toast{pointer-events:auto;display:flex;align-items:flex-start;gap:.75rem;border:1px solid rgba(255,255,255,.12);border-radius:.9rem;padding:.9rem 1rem;background:#1f2638;color:#f8fafc;box-shadow:0 18px 40px rgba(0,0,0,.35);opacity:0;transform:translateY(-16px) scale(.96);transition:opacity .35s ease,transform .35s cubic-bezier(.22,1,.36,1);max-height:200px;overflow:hidden}
        .toast.toast-show{opacity:1;transform:translateY(0) scale(1)}
        .toast.toast-hide{opacity:0;transform:translateY(-12px) scale(.96);max-height:0;margin-top:-.75rem;padding-top:0;padding-bottom:0;border-width:0}
        .toast-icon{margin-top:.1rem;display:inline-flex;height:1.75rem;width:1.75rem;flex:0 0 auto;align-items:center;justify-content:center;border-radius:9999px}
        .toast-success .toast-icon{background:rgba(34,197,94,.18);color:#4ade80}
        .toast-error .toast-icon{background:rgba(209,17,28,.18);color:#f87171}
        .toast-info .toast-icon{background:rgba(49,92,240,.18);color:#93c5fd}
        .toast-title{font-size:.8rem;font-weight:800}.toast-msg{font-size:.82rem;line-height:1.35;color:#cbd5e1;margin-top:.1rem}
        .toast-close{margin-left:auto;color:#94a3b8}.toast-close:hover{color:#fff}
    </style>
</head>
<body class="bg-[#eef3f8] text-slate-800 min-h-screen">
@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? 'A', 0, 1));
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'url' => route('admin.dashboard'), 'icon' => 'home'],
        ['label' => 'Users', 'route' => 'admin.users.index', 'url' => route('admin.users.index'), 'icon' => 'users'],
        ['label' => 'Requests', 'route' => 'admin.requests.index', 'url' => route('admin.requests.index'), 'icon' => 'list'],
        ['label' => 'Deposit Requests', 'route' => 'admin.requests.index', 'url' => route('admin.requests.index', ['type' => 'deposit', 'status' => 'Pending']), 'icon' => 'down'],
        ['label' => 'Pending Withdrawals', 'route' => 'admin.withdraw.pending', 'url' => route('admin.withdraw.pending'), 'icon' => 'up'],
        ['label' => 'Profile', 'route' => 'admin.profile', 'url' => route('admin.profile'), 'icon' => 'user'],
    ];
    $icons = [
        'home' => '<path d="M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path>',
        'list' => '<path d="M4 6h16M4 12h16M4 18h16"></path>',
        'down' => '<path d="M12 3v18M5 14l7 7 7-7"></path>',
        'up' => '<path d="M12 21V3M5 10l7-7 7 7"></path>',
        'user' => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
    ];
@endphp
<div class="relative min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col bg-[#003049] lg:flex">
        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
            <img src="{{ asset('images/logo.svg') }}" alt="MirexRidge" class="h-10 w-auto">
            <div>
                <p class="text-xl font-extrabold text-white">MirexRidge</p>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-300">Admin</p>
            </div>
        </div>
        <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
            @foreach($nav as $item)
                @php
                    $active = request()->url() === $item['url'];
                    if ($item['route'] === 'admin.dashboard') $active = request()->routeIs('admin.dashboard');
                    if ($item['route'] === 'admin.users.index') $active = request()->routeIs('admin.users.*');
                    if ($item['route'] === 'admin.requests.index' && $item['label'] === 'Requests') $active = request()->routeIs('admin.requests.*') && !request()->has('type') && !request()->routeIs('admin.withdraw.pending');
                    if ($item['label'] === 'Deposit Requests') $active = request()->fullUrl() === $item['url'];
                    if ($item['route'] === 'admin.withdraw.pending') $active = request()->routeIs('admin.withdraw.pending');
                    if ($item['route'] === 'admin.profile') $active = request()->routeIs('admin.profile');
                @endphp
                <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium transition {{ $active ? 'bg-[#d1111c] text-white' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('dashboard') }}" class="mt-2 flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"></path></svg>
                User Dashboard
            </a>
        </nav>
        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#d1111c] text-sm font-bold text-white">{{ $initial }}</div>
                <div class="min-w-0"><p class="truncate text-sm font-bold text-white">{{ $user->name }}</p><p class="truncate text-xs text-slate-300">{{ $user->email }}</p></div>
            </div>
        </div>
    </aside>

    <div id="admin-overlay" class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden"></div>
    <aside id="admin-mobile" class="fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col bg-[#003049] transition-transform duration-300 lg:hidden">
        <div class="flex h-20 items-center justify-between border-b border-white/10 px-5">
            <div class="flex items-center gap-2"><img src="{{ asset('images/logo.svg') }}" alt="MirexRidge" class="h-9 w-auto"><span class="text-lg font-extrabold text-white">MirexRidge</span></div>
            <button id="admin-close" type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </div>
        <nav class="mt-5 flex-1 space-y-1 overflow-y-auto px-4 pb-6 text-sm">
            @foreach($nav as $item)
                <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">User Dashboard</a>
        </nav>
    </aside>

    <div class="lg:pl-[280px]">
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <button id="admin-open" type="button" class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 lg:hidden"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">MirexRidge Admin</p>
                    <h1 class="text-lg font-bold text-slate-900 sm:text-xl">{{ $title ?? 'Dashboard' }}</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 sm:inline-flex">Administrator</span>
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#d1111c] text-sm font-bold text-white">{{ $initial }}</div>
            </div>
        </header>
        <main class="p-4 sm:p-8">@yield('content')</main>
    </div>
</div>
<div id="toast-root" aria-live="polite" aria-atomic="true"></div>
<script>
window.showToast = function(message, type = 'info', title) {
    const root = document.getElementById('toast-root'); if (!root) return;
    const el = document.createElement('div'); const kind = ['success','error','info'].includes(type) ? type : 'info';
    const labels = {success:'Success', error:'Attention', info:'Notice'};
    const icon = kind === 'success' ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12l5 5L20 7"/></svg>' : kind === 'error' ? '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v5M12 16h.01M12 3l9 16H3l9-16z"/></svg>' : '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8h.01M11 12h1v4h1M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>';
    el.className = 'toast toast-' + kind;
    el.innerHTML = '<span class="toast-icon">'+icon+'</span><div class="min-w-0"><p class="toast-title">'+(title||labels[kind])+'</p><p class="toast-msg"></p></div><button type="button" class="toast-close" aria-label="Close"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
    el.querySelector('.toast-msg').textContent = message; root.appendChild(el);
    requestAnimationFrame(function(){ requestAnimationFrame(function(){ el.classList.add('toast-show'); }); });
    const remove=function(){ if(el.dataset.closing) return; el.dataset.closing='1'; el.classList.remove('toast-show'); el.classList.add('toast-hide'); setTimeout(function(){ el.remove(); },360); };
    el.querySelector('.toast-close').addEventListener('click', remove); setTimeout(remove, 4200);
};
(function(){
    const open=document.getElementById('admin-open'), close=document.getElementById('admin-close'), sidebar=document.getElementById('admin-mobile'), overlay=document.getElementById('admin-overlay');
    function show(){sidebar.classList.remove('-translate-x-full');overlay.classList.remove('hidden');}
    function hide(){sidebar.classList.add('-translate-x-full');overlay.classList.add('hidden');}
    if(open) open.addEventListener('click',show); if(close) close.addEventListener('click',hide); if(overlay) overlay.addEventListener('click',hide);
    @if(session('toast')) window.showToast(@json(session('toast')), @json(session('toast_type', 'success'))); @endif
    @if(session('status')) window.showToast(@json(session('status')), 'success'); @endif
    @if($errors->any()) window.showToast(@json($errors->first()), 'error'); @endif
})();
</script>
</body>
</html>
