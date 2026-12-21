<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MirexRidge' }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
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
        @media(max-width:1000px){.nav{display:none}.grid{grid-template-columns:1fr}h1{font-size:42px}}
        @media(max-width:700px){.container{padding:0 20px}.brand-name{font-size:24px}.lead{font-size:18px}.login{display:none}}
    </style>
</head>
<body>
<header class="topbar">
    <div class="container">
        <a class="brand" href="/" aria-label="MirexRidge home">
            <img src="{{ asset('images/logo.svg') }}" alt="" class="site-logo" aria-hidden="true">
            <span class="brand-name">MirexRidge</span>
        </a>
        <nav class="nav" aria-label="Primary">
            <a href="{{ route('page.show','why-mirexridge') }}">Why MirexRidge</a>
            <a href="{{ route('page.show','products') }}">Products</a>
            <a href="{{ route('page.show','platforms') }}">Platforms</a>
            <a href="{{ route('page.show','pricing') }}">Pricing</a>
            <a href="{{ route('page.show','education') }}">Education</a>
            <a href="{{ route('page.show','support') }}">Support</a>
        </nav>
        <div class="nav-actions">
            <a class="login" href="{{ route('login') }}">Log In</a>
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
        </div>
    </div>
</header>
@yield('content')
<footer class="footer">
    <div class="container">
        <div class="row">
            <div>&copy; {{ date('Y') }} MirexRidge. All rights reserved.</div>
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
</body>
</html>
