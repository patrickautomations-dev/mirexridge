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
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;500;600;700;800&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{font-family:'Rubik',Arial,Helvetica,sans-serif}
        .font-display{font-family:'League Spartan',Arial,Helvetica,sans-serif}
        .admin-nav-group summary{list-style:none}
        .admin-nav-group summary::-webkit-details-marker{display:none}
        .admin-nav-group[open] > summary .admin-nav-chevron{transform:rotate(90deg)}
        #toast-root{position:fixed;top:1rem;right:1rem;z-index:80;display:flex;flex-direction:column;gap:.75rem;pointer-events:none;width:min(24rem,calc(100vw - 2rem))}
        .toast{pointer-events:auto;display:flex;align-items:flex-start;gap:.75rem;border:1px solid rgba(255,255,255,.12);border-radius:.75rem;padding:.9rem 1rem;background:#101924;color:#f8fafc;box-shadow:0 18px 40px rgba(0,0,0,.35);opacity:0;transform:translateY(-16px) scale(.96);transition:opacity .35s ease,transform .35s cubic-bezier(.22,1,.36,1);max-height:200px;overflow:hidden}
        .toast.toast-show{opacity:1;transform:translateY(0) scale(1)}
        .toast.toast-hide{opacity:0;transform:translateY(-12px) scale(.96);max-height:0;margin-top:-.75rem;padding-top:0;padding-bottom:0;border-width:0}
        .toast-icon{margin-top:.1rem;display:inline-flex;height:1.75rem;width:1.75rem;flex:0 0 auto;align-items:center;justify-content:center;border-radius:9999px}
        .toast-success .toast-icon{background:rgba(34,197,94,.18);color:#4ade80}
        .toast-error .toast-icon{background:rgba(209,17,28,.18);color:#f87171}
        .toast-info .toast-icon{background:rgba(245,124,60,.18);color:#f59a62}
        .toast-title{font-size:.8rem;font-weight:700}.toast-msg{font-size:.82rem;line-height:1.35;color:#cbd5e1;margin-top:.1rem}
        .toast-close{margin-left:auto;color:#94a3b8}.toast-close:hover{color:#fff}
    </style>
</head>
<body class="min-h-screen bg-[#F4F5F7] text-[#121416] antialiased">
@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->username ?? $user->name ?? 'A', 0, 1));
    $chevron = '<svg class="admin-nav-chevron h-3 w-3 shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5l7 7-7 7"></path></svg>';
    $icons = [
        'home' => '<path d="M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"></path>',
        'lock' => '<path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM5 11V8a7 7 0 0 1 14 0v3M4 11h16v10H4z"></path>',
        'chart' => '<path d="M4 19h16M4 15l4-4 3 3 5-6 4 4"></path>',
        'trend' => '<path d="M3 17l6-6 4 4 8-8M21 7v6h-6"></path>',
        'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87"></path>',
        'plus' => '<path d="M12 5v14M5 12h14"></path>',
        'list' => '<path d="M9 5h6M9 12h6M9 19h6M5 5h.01M5 12h.01M5 19h.01"></path>',
        'card' => '<path d="M3 7h18v13H3zM3 11h18M7 15h4"></path>',
        'bookmark' => '<path d="M5 3h14v18l-7-4-7 4z"></path>',
        'money' => '<path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
        'up' => '<path d="M12 19V5M5 12l7-7 7 7"></path>',
        'logs' => '<path d="M4 5h16M4 10h16M4 15h10M4 20h7"></path>',
        'shield' => '<path d="M12 3l8 4v6c0 5-3.5 8-8 10-4.5-2-8-5-8-10V7z"></path>',
        'grid' => '<path d="M4 5h16v14H4zM8 9h8M8 13h8"></path>',
        'ticket' => '<path d="M4 5h16v11H8l-4 4z"></path>',
        'link' => '<path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"></path>',
        'settings' => '<path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21h-4v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3v-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3 1.7 1.7 0 0 0 1-1.5V3h4v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1H21v4h-.1a1.7 1.7 0 0 0-1.5 1z"></path>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h10"></path>',
        'download' => '<path d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3"></path>',
        'logout' => '<path d="M10 17l5-5-5-5m5 5H3M14 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"></path>',
    ];
    $sections = [
        [
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'home', 'url' => route('admin.dashboard'), 'active_route' => 'admin.dashboard'],
                ['label' => 'Change Password', 'icon' => 'lock', 'url' => route('admin.profile')],
                ['label' => 'Manage Tickers', 'icon' => 'chart'],
                ['label' => 'Manage Asset Trades', 'icon' => 'trend'],
            ],
        ],
        [
            'label' => 'Trader Management',
            'items' => [
                ['label' => 'All Traders', 'icon' => 'users'],
                ['label' => 'Create Trader', 'icon' => 'plus'],
                ['label' => 'CopyTrader Request', 'icon' => 'list', 'url' => route('admin.requests.index', ['type' => 'all'])],
            ],
        ],
        [
            'label' => 'User Management',
            'items' => [
                [
                    'label' => 'Manage Users',
                    'icon' => 'users',
                    'children' => [
                        ['label' => 'All Users', 'url' => route('admin.users.index'), 'active_route' => 'admin.users.*'],
                        ['label' => 'Active Users', 'url' => route('admin.users.index', ['status' => 'active'])],
                        ['label' => 'Deactivated Users', 'url' => route('admin.users.index', ['status' => 'suspended']), 'count' => $adminDeactivatedUsersCount ?? 0],
                        ['label' => 'Unverified Users'],
                        ['label' => 'KYC Setting'],
                        ['label' => 'KYC Request', 'url' => route('admin.requests.index', ['type' => 'all'])],
                    ],
                ],
                ['label' => 'Deposit and Withdrawal', 'icon' => 'card', 'url' => route('admin.requests.index', ['type' => 'deposit'])],
                ['label' => 'Deposit Log', 'icon' => 'bookmark', 'url' => route('admin.requests.index', ['type' => 'deposit']), 'notification' => 'deposit'],
                [
                    'label' => 'Direct Invest Payments',
                    'icon' => 'money',
                    'notification' => 'investment',
                    'children' => [
                        ['label' => 'All Payments', 'url' => route('admin.requests.index', ['type' => 'investment'])],
                        ['label' => 'Pending Payments', 'url' => route('admin.requests.index', ['type' => 'investment', 'status' => 'pending']), 'notification' => 'investment'],
                        ['label' => 'Accepted Payments', 'url' => route('admin.requests.index', ['type' => 'investment', 'status' => 'approved'])],
                        ['label' => 'Rejected Payments', 'url' => route('admin.requests.index', ['type' => 'investment', 'status' => 'rejected'])],
                    ],
                ],
                [
                    'label' => 'Manage Withdraw',
                    'icon' => 'up',
                    'notification' => 'withdraw',
                    'children' => [
                        ['label' => 'Withdraw Method'],
                        ['label' => 'Pending Withdraws', 'url' => route('admin.withdraw.pending'), 'notification' => 'withdraw'],
                        ['label' => 'Accepted Withdraws', 'url' => route('admin.requests.index', ['type' => 'withdrawal', 'status' => 'approved'])],
                        ['label' => 'Rejected Withdraws', 'url' => route('admin.requests.index', ['type' => 'withdrawal', 'status' => 'rejected'])],
                    ],
                ],
                [
                    'label' => 'Logs',
                    'icon' => 'logs',
                    'children' => [
                        ['label' => 'Investment Log', 'url' => route('admin.requests.index', ['type' => 'investment']), 'notification' => 'investment'],
                        ['label' => 'User Interest Log', 'url' => route('admin.requests.index', ['type' => 'earnings'])],
                        ['label' => 'Commission Log', 'url' => route('admin.requests.index', ['type' => 'earnings'])],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Administration',
            'items' => [
                ['label' => 'Manage Role', 'icon' => 'shield'],
                ['label' => 'Manage Admins', 'icon' => 'users'],
                ['label' => 'Manage Plan', 'icon' => 'grid'],
                ['label' => 'Add Plan', 'icon' => 'plus'],
                ['label' => 'Schedule', 'icon' => 'list'],
                ['label' => 'Ticket', 'icon' => 'ticket', 'url' => route('admin.requests.index', ['type' => 'all'])],
                ['label' => 'Manage Referral', 'icon' => 'link'],
                [
                    'label' => 'System Settings',
                    'icon' => 'settings',
                    'children' => [
                        ['label' => 'Email Manager', 'url' => route('admin.emails.compose')],
                        ['label' => 'General Settings'],
                        ['label' => 'Manage Language'],
                        ['label' => 'Manage Theme'],
                    ],
                ],
                [
                    'label' => 'Others',
                    'icon' => 'menu',
                    'children' => [
                        ['label' => 'Frontend', 'url' => route('page.show', 'about')],
                        ['label' => 'Newsletter Subscriber'],
                        ['label' => 'Report'],
                    ],
                ],
                ['label' => 'Update System', 'icon' => 'download'],
            ],
        ],
    ];
    $isActive = function (array $item): bool {
        if (!empty($item['active_route']) && request()->routeIs($item['active_route'])) {
            return true;
        }

        return !empty($item['url']) && request()->fullUrl() === $item['url'];
    };
    $notificationCounts = $adminNotificationCounts ?? ['deposit' => 0, 'withdraw' => 0, 'investment' => 0];
    $notificationBell = function (string $type) use ($notificationCounts): string {
        $count = (int) ($notificationCounts[$type] ?? 0);
        if ($count <= 0) {
            return '';
        }

        return '<span class="ml-auto inline-flex items-center gap-1 rounded-full bg-[#F57C3C]/15 px-1.5 py-0.5 text-[9px] font-bold text-[#F57C3C]" data-notification="'.e($type).'" data-notification-count="'.$count.'" aria-label="'.$count.' pending '.e(ucfirst($type)).' requests"><svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>'.$count.'</span>';
    };
@endphp
<div class="min-h-screen bg-[#F4F5F7]">
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col border-r border-white/5 bg-[#101924] lg:flex">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/5 px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white">
                    <img src="{{ asset('images/logo.svg') }}" alt="MirexBroker" class="h-6 w-auto">
                </span>
                <span class="text-sm font-bold text-white">MirexBroker</span>
            </a>
        </div>
        <nav class="flex flex-1 flex-col overflow-y-auto px-3 py-3 text-[11px]" aria-label="Admin navigation">
            @foreach($sections as $section)
                @if(!empty($section['label']))<p class="px-3 pb-1 pt-4 text-[9px] font-bold uppercase tracking-[0.16em] text-white/35">{{ $section['label'] }}</p>@endif
                <div class="space-y-0.5">
                    @foreach($section['items'] as $item)
                        @if(!empty($item['children']))
                            <details class="admin-nav-group">
                                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold border border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    @if(!empty($item['notification'])) {!! $notificationBell($item['notification']) !!} @endif
                                    {!! $chevron !!}
                                </summary>
                                <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                                    @foreach($item['children'] as $child)
                                        @if(!empty($child['url']))
                                            <a href="{{ $child['url'] }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65 hover:text-white">
                                                <span class="flex-1">{{ $child['label'] }}</span>
                                                @if(isset($child['count']))<span data-deactivated-count="{{ $child['count'] }}" class="rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $child['count'] }}</span>@endif
                                                @if(!empty($child['notification'])) {!! $notificationBell($child['notification']) !!} @endif
                                            </a>
                                        @else
                                            <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65"><span class="flex-1">{{ $child['label'] }}</span></span>
                                        @endif
                                    @endforeach
                                </div>
                            </details>
                        @elseif(!empty($item['url']))
                            @php $active = $isActive($item); @endphp
                            <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold border {{ $active ? 'border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                {{ $item['label'] }}
                                @if(!empty($item['notification'])) {!! $notificationBell($item['notification']) !!} @endif
                            </a>
                        @else
                            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                {{ $item['label'] }}
                            </span>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="shrink-0 border-t border-white/5 p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-[11px] font-semibold text-white/70 transition hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons['logout'] !!}</svg>
                    Logout
                </button>
            </form>
            <p class="px-3 pt-2 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35">MirexBroker Admin</p>
        </div>
    </aside>

    <div class="fixed inset-0 z-40 hidden bg-black/50 lg:hidden" data-admin-menu-backdrop></div>
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-white/5 bg-[#101924] transition-transform duration-300 lg:hidden" data-admin-menu>
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/5 px-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white">
                    <img src="{{ asset('images/logo.svg') }}" alt="MirexBroker" class="h-6 w-auto">
                </span>
                <span class="text-sm font-bold text-white">MirexBroker</span>
            </a>
            <button type="button" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/20 text-slate-200" data-admin-menu-close aria-label="Close menu">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"></path></svg>
            </button>
        </div>
        <nav class="flex flex-1 flex-col overflow-y-auto px-3 py-3 text-[11px]" aria-label="Admin navigation">
            @foreach($sections as $section)
                @if(!empty($section['label']))<p class="px-3 pb-1 pt-4 text-[9px] font-bold uppercase tracking-[0.16em] text-white/35">{{ $section['label'] }}</p>@endif
                <div class="space-y-0.5">
                    @foreach($section['items'] as $item)
                        @if(!empty($item['children']))
                            <details class="admin-nav-group">
                                <summary class="flex cursor-pointer list-none items-center gap-3 rounded-md px-3 py-2 font-semibold border border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    @if(!empty($item['notification'])) {!! $notificationBell($item['notification']) !!} @endif
                                    {!! $chevron !!}
                                </summary>
                                <div class="ml-5 space-y-0.5 border-l border-white/10 pl-3 pt-1">
                                    @foreach($item['children'] as $child)
                                        @if(!empty($child['url']))
                                            <a href="{{ $child['url'] }}" class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65 hover:text-white">
                                                <span class="flex-1">{{ $child['label'] }}</span>
                                                @if(isset($child['count']))<span data-deactivated-count="{{ $child['count'] }}" class="rounded-full bg-white/10 px-1.5 py-0.5 text-[9px] font-bold text-white">{{ $child['count'] }}</span>@endif
                                                @if(!empty($child['notification'])) {!! $notificationBell($child['notification']) !!} @endif
                                            </a>
                                        @else
                                            <span class="flex items-center gap-2 rounded-md px-2 py-1.5 text-white/65"><span class="flex-1">{{ $child['label'] }}</span></span>
                                        @endif
                                    @endforeach
                                </div>
                            </details>
                        @elseif(!empty($item['url']))
                            @php $active = $isActive($item); @endphp
                            <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold border {{ $active ? 'border-[#F57C3C] bg-[#F57C3C]/10 text-[#F57C3C]' : 'border-transparent text-white/70 transition hover:border-[#F57C3C]/50 hover:text-white' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                {{ $item['label'] }}
                                @if(!empty($item['notification'])) {!! $notificationBell($item['notification']) !!} @endif
                            </a>
                        @else
                            <span class="flex items-center gap-3 rounded-md px-3 py-2 font-semibold text-white/70">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons[$item['icon']] !!}</svg>
                                {{ $item['label'] }}
                            </span>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="shrink-0 border-t border-white/5 p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-[11px] font-semibold text-white/70 transition hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">{!! $icons['logout'] !!}</svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="flex h-16 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-600 lg:hidden" data-admin-menu-open aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 17h16"></path></svg>
                </button>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-[#121416] transition hover:text-[#F57C3C]">Visit Site</a>
            </div>
            <div class="flex shrink-0 items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-xs text-slate-500">Hi,</p>
                    <p class="text-sm font-semibold text-[#121416]">{{ $user->name ?? $user->username }}</p>
                </div>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EDF0FD] text-xs font-bold text-[#101924]">{{ $initial }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-[#F57C3C] hover:text-[#F57C3C]">Logout</button>
                </form>
            </div>
        </header>
        <main class="p-4 sm:p-6">
            <div class="mx-auto max-w-[1280px]">
                @yield('content')
            </div>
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
    el.innerHTML = '<span class="toast-icon">' + icon + '</span><div class="min-w-0"><p class="toast-title">' + (title || labels[kind]) + '</p><p class="toast-msg"></p></div><button type="button" class="toast-close" aria-label="Close"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg></button>';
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
    const open = document.querySelector('[data-admin-menu-open]');
    const close = document.querySelector('[data-admin-menu-close]');
    const menu = document.querySelector('[data-admin-menu]');
    const backdrop = document.querySelector('[data-admin-menu-backdrop]');
    const show = () => { if (menu) menu.classList.remove('-translate-x-full'); if (backdrop) backdrop.classList.remove('hidden'); };
    const hide = () => { if (menu) menu.classList.add('-translate-x-full'); if (backdrop) backdrop.classList.add('hidden'); };
    if (open) open.addEventListener('click', show);
    if (close) close.addEventListener('click', hide);
    if (backdrop) backdrop.addEventListener('click', hide);
    menu?.querySelectorAll('a').forEach((link) => link.addEventListener('click', hide));

    @if(session('toast')) window.showToast(@json(session('toast')), @json(session('toast_type', 'success'))); @endif
    @if(session('status')) window.showToast(@json(session('status')), 'success'); @endif
    @if($errors->any()) window.showToast(@json($errors->first()), 'error'); @endif
})();
</script>
</body>
</html>
