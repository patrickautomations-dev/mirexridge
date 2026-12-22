<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MirexBroker' }}</title>
    @include('layouts.head-meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--red:#d1111c;--red-dark:#b50e18;--ink:#1a1a1a;--muted:#555;--line:#e5e5e5;--bg:#fff;--bg-alt:#f7f7f7;}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif;color:var(--ink);background:var(--bg);line-height:1.45;-webkit-font-smoothing:antialiased}
        a{color:inherit;text-decoration:none} img{max-width:100%;display:block}
        .container{max-width:1280px;margin:0 auto;padding:0 32px}
        .topbar{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:50}
        .topbar .container{display:flex;align-items:center;justify-content:space-between;height:72px;gap:20px}
        .brand{display:inline-flex;align-items:center;gap:10px;color:#111}
        .site-logo{height:44px;width:auto;display:block}
        .brand-name{font-size:30px;font-weight:800;letter-spacing:-.8px;line-height:1;color:#1a1a1a;white-space:nowrap}
        .nav{display:flex;align-items:center;gap:24px;color:#2b2b2b;font-weight:600;font-size:15px}
        .nav a:hover{color:var(--red)}
        .nav-actions{display:flex;align-items:center;gap:16px}
        .login{font-weight:600;color:#333}
        .menu-toggle{display:none;background:none;border:0;font:inherit;color:#333;cursor:pointer;padding:8px;margin:-8px}
        .menu-toggle svg{width:28px;height:28px;display:block}
        .mobile-menu-backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:80;opacity:0;transition:opacity .25s ease}
        .mobile-menu-backdrop.open{display:block;opacity:1}
        .mobile-menu{position:fixed;top:0;right:0;bottom:0;width:min(340px,calc(100vw - 32px));background:#fff;z-index:90;transform:translateX(100%);transition:transform .25s ease;box-shadow:-10px 0 30px rgba(0,0,0,.12);display:flex;flex-direction:column}
        .mobile-menu.open{transform:translateX(0)}
        .mobile-menu-head{display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid var(--line)}
        .mobile-menu-close{background:none;border:0;font:inherit;color:#444;cursor:pointer;padding:8px;margin:-8px}
        .mobile-menu-close svg{width:24px;height:24px;display:block}
        .mobile-menu-user{padding:20px;border-bottom:1px solid var(--line);background:#fafafa}
        .mobile-menu-user .name{font-size:16px;font-weight:800;color:#1a1a1a}
        .mobile-menu-user .meta{font-size:13px;color:#666;margin-top:4px;word-break:break-word}
        .mobile-menu-nav{padding:12px 20px;display:flex;flex-direction:column}
        .mobile-menu-nav a{padding:14px 0;border-bottom:1px solid #efefef;font-size:16px;font-weight:700;color:#222}
        .mobile-menu-nav a:last-child{border-bottom:0}
        .mobile-menu-actions{margin-top:auto;padding:20px;border-top:1px solid var(--line);display:flex;flex-direction:column;gap:12px}
        .mobile-menu-actions .btn-outline,.mobile-menu-actions .btn-solid{display:block;text-align:center;padding:13px 16px;border-radius:4px;font-weight:700;font-size:15px}
        .mobile-menu-actions .btn-outline{border:1px solid #cfcfcf;color:#1a1a1a;background:#fff}
        .mobile-menu-actions .btn-solid{background:var(--red);color:#fff;border:1px solid var(--red)}
        .mobile-menu-actions form{margin:0}
        .mobile-menu-actions button.btn-outline{width:100%;font:inherit;cursor:pointer}
        .btn{display:inline-block;padding:12px 24px;border-radius:4px;font-weight:700;font-size:15px;border:0;cursor:pointer}
        .btn-primary{background:var(--red);color:#fff}.btn-primary:hover{background:var(--red-dark)}
        .btn-outline{border:1px solid #cfcfcf;background:#fff;color:#1a1a1a}
        .page-hero{background:#f4f5f6;border-bottom:1px solid #e6e6e6;padding:64px 0}
        .eyebrow{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#666;margin-bottom:14px}
        .dot{width:10px;height:10px;background:var(--red);border-radius:2px;display:inline-block}
        h1{font-size:56px;line-height:1.05;letter-spacing:-1.5px;font-weight:800;margin-bottom:18px;color:#111;max-width:900px}
        .lead{font-size:22px;color:#444;max-width:860px;line-height:1.6}
        .content{padding:56px 0 80px}
        .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;margin-top:10px}
        .card{background:#fff;border:1px solid #e5e5e5;border-radius:4px;padding:28px}
        .card h3{font-size:22px;margin-bottom:10px;color:#111}
        .card p,.card li{font-size:17px;color:#444;line-height:1.7}
        .card ul{padding-left:20px}
        .cta-row{margin-top:34px;display:flex;gap:14px;align-items:center;flex-wrap:wrap}
        .footer{background:#f2f2f2;padding:36px 0 24px;color:#555;font-size:13px;border-top:1px solid #ddd}
        .footer .row{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}
        .footer a:hover{color:var(--red)}
        @media(max-width:1000px){.nav{display:none}.nav-actions .login,.nav-actions .btn-primary{display:none}.menu-toggle{display:inline-block}.grid{grid-template-columns:1fr}h1{font-size:42px}}
        @media(max-width:700px){.container{padding:0 20px}.brand-name{font-size:24px}.lead{font-size:18px}}
    </style>
</head>
<body>
<header class="topbar">
    <div class="container">
        <a class="brand" href="/" aria-label="MirexBroker home">
            <img src="{{ asset('images/logo.svg') }}" alt="" class="site-logo" aria-hidden="true">
            <span class="brand-name">MirexBroker</span>
        </a>
        <nav class="nav" aria-label="Primary">
            <a href="{{ route('page.show','why-mirexridge') }}">Why MirexBroker</a>
            <a href="{{ route('page.show','products') }}">Products</a>
            <a href="{{ route('page.show','platforms') }}">Platforms</a>
            <a href="{{ route('page.show','pricing') }}">Pricing</a>
            <a href="{{ route('page.show','support') }}">Support</a>
        </nav>
        <div class="nav-actions">
            <a class="login" href="{{ route('login') }}">Log In</a>
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <button class="menu-toggle" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false" data-mobile-menu-toggle>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>
    </div>
</header>
<div class="mobile-menu-backdrop" data-mobile-menu-backdrop></div>
<aside class="mobile-menu" id="mobile-menu" aria-hidden="true">
    <div class="mobile-menu-head">
        <a class="brand" href="/" aria-label="MirexBroker home">
            <img src="{{ asset('images/logo.svg') }}" alt="" class="site-logo" aria-hidden="true" style="height:36px">
            <span class="brand-name" style="font-size:24px">MirexBroker</span>
        </a>
        <button class="mobile-menu-close" aria-label="Close menu" data-mobile-menu-close>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"></path></svg>
        </button>
    </div>
    @auth
        <div class="mobile-menu-user">
            <p class="name">{{ auth()->user()->name ?? auth()->user()->username }}</p>
            <p class="meta">{{ '@'.(auth()->user()->username ?? 'user') }} · {{ auth()->user()->email }}</p>
        </div>
    @endauth
    <nav class="mobile-menu-nav" aria-label="Mobile">
        <a href="{{ route('page.show','why-mirexridge') }}">Why MirexBroker</a>
        <a href="{{ route('page.show','products') }}">Products</a>
        <a href="{{ route('page.show','platforms') }}">Platforms</a>
        <a href="{{ route('page.show','pricing') }}">Pricing</a>
        <a href="{{ route('page.show','support') }}">Support</a>
    </nav>
    <div class="mobile-menu-actions">
        @auth
            <a class="btn-solid" href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-outline">Log Out</button>
            </form>
        @else
            <a class="btn-outline" href="{{ route('login') }}">Log In</a>
            <a class="btn-solid" href="{{ route('register') }}">Open Account</a>
            <a href="{{ route('admin.login') }}" style="color:#666;text-align:center;font-size:13px;text-decoration:underline">Admin Log In</a>
        @endauth
    </div>
</aside>
@yield('content')
<footer class="footer">
    <div class="container">
        <div class="row">
            <div>&copy; {{ date('Y') }} MirexBroker. All rights reserved.</div>
            <div style="display:flex;gap:16px;flex-wrap:wrap">
                <a href="{{ route('page.show','about') }}">About</a>
                <a href="{{ route('page.show','support') }}">Support</a>
                <a href="{{ route('login') }}">Log In</a>
                <a href="{{ route('register') }}">Open Account</a>
            </div>
        </div>
    </div>
</footer>
@include('smartsupp')
<script>
(function(){
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const close = document.querySelector('[data-mobile-menu-close]');
    const menu = document.getElementById('mobile-menu');
    const backdrop = document.querySelector('[data-mobile-menu-backdrop]');
    if(!toggle || !menu || !backdrop) return;
    const open = function(){
        menu.classList.add('open');
        backdrop.classList.add('open');
        menu.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    };
    const hide = function(){
        menu.classList.remove('open');
        backdrop.classList.remove('open');
        menu.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    };
    toggle.addEventListener('click', open);
    if(close) close.addEventListener('click', hide);
    backdrop.addEventListener('click', hide);
    menu.querySelectorAll('a').forEach(function(link){ link.addEventListener('click', hide); });
    document.addEventListener('keydown', function(event){ if(event.key === 'Escape') hide(); });
})();
</script>
</body>
</html>
