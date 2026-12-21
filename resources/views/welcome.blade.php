<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MirexRidge</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --red:#d1111c;--red-dark:#b50e18;--ink:#1a1a1a;--muted:#4d4d4d;--line:#e5e5e5;--bg:#fff;--bg-alt:#f7f7f7;
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif;color:var(--ink);background:var(--bg);line-height:1.4;-webkit-font-smoothing:antialiased;overflow-x:hidden}
        a{color:inherit;text-decoration:none}
        img{max-width:100%;display:block}
        .container{max-width:1280px;margin:0 auto;padding:0 32px}

        /* Header */
        .topbar{background:#fff;border-bottom:1px solid var(--line);position:relative;z-index:50}
        .topbar .container{display:flex;align-items:center;justify-content:space-between;height:72px}
        .brand{display:inline-flex;align-items:center;gap:10px;text-decoration:none;color:#111}
        .brand img{height:44px;width:auto;display:block}
        .site-logo{height:44px;width:auto;display:block}
        .brand-name{font-size:30px;font-weight:800;letter-spacing:-.8px;line-height:1;color:#1a1a1a;white-space:nowrap}
        .nav{display:flex;align-items:center;gap:28px;color:#2b2b2b;font-weight:600;font-size:15px}
        .nav a:hover{color:var(--red)}
        .nav-actions{display:flex;align-items:center;gap:18px}
        .nav-actions .login{font-weight:600;color:#333;font-size:15px}
        .nav-actions .open{background:var(--red);color:#fff;padding:10px 22px;border-radius:3px;font-weight:700;font-size:14px}
        .nav-actions .open:hover{background:var(--red-dark)}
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
        .mobile-menu-actions button.btn-outline{width:100%;font:inherit;cursor:pointer}

        /* Promo strip */
        .promo{background:#f3f3f3;border-bottom:1px solid #e3e3e3;text-align:center;padding:10px 16px;font-size:14px;color:#333}
        .promo a{color:var(--red);font-weight:700;text-decoration:underline;text-underline-offset:2px}
        .promo .badge{display:inline-block;background:var(--red);color:#fff;font-size:11px;font-weight:800;padding:3px 9px;border-radius:12px;margin-right:8px;vertical-align:middle;text-transform:capitalize;letter-spacing:.2px}

        /* HERO */
        .hero{position:relative;background:#3f3f3f;overflow:hidden;color:#fff}
        .hero-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center top;z-index:0;filter:brightness(.55) saturate(.75)}
        .hero::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.45) 0%,rgba(0,0,0,.25) 45%,rgba(0,0,0,.10) 100%);z-index:1;pointer-events:none}
        .hero-inner{position:relative;z-index:2;padding:46px 20px 0;text-align:center}
        .hero-top{max-width:1120px;margin:0 auto}
        .hero-badge{
            display:inline-flex;align-items:center;gap:10px;
            background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.55);border-radius:28px;
            padding:8px 18px;font-size:16px;line-height:1.3;color:#fff;
            box-shadow:0 1px 2px rgba(0,0,0,.12);margin-bottom:26px;
            flex-wrap:wrap;justify-content:center;backdrop-filter:blur(2px);
        }
        .hero-badge .pill{background:var(--red);color:#fff;font-size:12px;font-weight:800;padding:4px 12px;border-radius:14px;line-height:1.2}
        .hero-badge .cta{color:#fff;font-weight:400}
        .hero-badge .cta strong{font-weight:700;color:#fff}
        .hero-badge .arrow{color:#fff;font-size:18px;line-height:1;margin-left:2px}
        .hero-badge:hover{border-color:#fff;background:rgba(255,255,255,.18)}
        .hero h1{
            font-size:84px;line-height:0.98;font-weight:800;letter-spacing:-2.5px;
            color:#fff;margin:0 0 28px;text-shadow:0 2px 10px rgba(0,0,0,.25);
        }
        .hero-sub{
            font-size:24px;line-height:1.55;color:#f2f2f2;max-width:1060px;margin:0 auto 28px;
            font-weight:400;text-shadow:0 1px 6px rgba(0,0,0,.25);
        }
        .hero-sub strong{color:#fff;font-weight:700}
        .disc{
            display:inline-flex;align-items:center;justify-content:center;
            width:16px;height:16px;border-radius:50%;border:1px solid rgba(255,255,255,.85);
            color:#fff;font-size:10px;font-weight:700;line-height:1;
            vertical-align:super;margin-left:3px;position:relative;top:-2px;
        }
        .hero-cta{margin:10px 0 18px}
        .btn-primary{
            display:inline-block;background:var(--red);color:#fff;
            padding:16px 38px;border-radius:4px;font-weight:700;font-size:20px;
            border:0;cursor:pointer;transition:background .2s;min-width:210px;
        }
        .btn-primary:hover{background:var(--red-dark)}
        .hero-disclosure{
            display:inline-flex;align-items:center;gap:8px;
            font-size:15px;color:#f0f0f0;margin:6px 0 10px;
        }
        .hero-disclosure .info{
            width:20px;height:20px;border-radius:50%;border:1.5px solid rgba(255,255,255,.9);
            display:inline-flex;align-items:center;justify-content:center;
            font-size:12px;font-weight:700;color:#fff;font-style:italic;font-family:Georgia,serif;
        }
        .hero-disclosure:hover{color:#fff}

        /* Hero art */
        .hero-art-wrap{position:relative;z-index:2;max-width:760px;margin:0 auto;padding:0 24px}
        .hero-art-wrap picture,.hero-art-wrap img{display:block;width:100%;height:auto;margin:0 auto}
        .hero-art-wrap img{max-width:620px;filter:drop-shadow(0 12px 20px rgba(0,0,0,.28));}
        .hero-fade{position:absolute;left:0;right:0;bottom:0;height:70px;background:linear-gradient(to bottom,rgba(0,0,0,0),rgba(0,0,0,.10));z-index:3;pointer-events:none}

        /* Awards */
        .awards{background:#fff;color:#1a1a1a;padding:72px 0;border-top:1px solid #ececec;border-bottom:1px solid #ececec}
        .awards-head{max-width:760px;margin:0 auto 38px;text-align:center}
        .awards .eyebrow{justify-content:center;margin-bottom:16px}
        .awards h2{font-size:42px;line-height:1.1;font-weight:800;letter-spacing:-1px;color:#111;margin-bottom:12px}
        .awards-lead{font-size:18px;color:#5f5f5f;line-height:1.7}
        .awards-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;align-items:stretch}
        .award{background:#fbfbfb;border:1px solid #e7e7e7;border-radius:10px;padding:28px 22px;text-align:left;box-shadow:0 6px 18px rgba(0,0,0,.03);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
        .award:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(0,0,0,.06);border-color:#eadada}
        .award-logo{min-height:126px;display:flex;align-items:center;margin-bottom:22px}
        .award img{max-height:42px;max-width:170px;width:auto;height:auto;display:block}
        .award img.award-badge{max-height:126px;max-width:132px}
        .award img[alt="Kiplinger"]{filter:brightness(0) saturate(100%)}
        .award-kicker{display:inline-block;margin-bottom:10px;font-size:11px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase;color:var(--red)}
        .award h3{font-size:22px;line-height:1.3;font-weight:800;margin-bottom:8px;color:#161616}
        .award p{font-size:15px;color:#666;line-height:1.7}
        .awards .link-row{text-align:center;margin-top:34px}
        .awards .link-row a{display:inline-flex;align-items:center;gap:8px;color:#1a1a1a;font-weight:700;text-decoration:none;border-bottom:2px solid var(--red);padding-bottom:3px}
        .awards .link-row a:hover{color:var(--red)}

        /* Sections below hero (kept clean/faithful) */
        .eyebrow{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#555;margin-bottom:14px}
        .eyebrow .dot{width:10px;height:10px;background:var(--red);border-radius:2px;display:inline-block}
        .section-title{font-size:48px;line-height:1.1;font-weight:800;letter-spacing:-1px;color:#111;margin-bottom:18px}
        .section-lead{font-size:20px;color:#444;max-width:720px;line-height:1.6}
        .products{
            position:relative;padding:90px 0;background-color:#dfe3e6;
            background-image:url('https://www.interactivebrokers.com/images/dam/home/bg-global-markets.jpg');
            background-size:cover;background-position:center right;background-repeat:no-repeat;
            overflow:hidden;
        }
        .products::before{
            content:'';position:absolute;inset:0;
            background:linear-gradient(90deg, rgba(255,255,255,.96) 0%, rgba(255,255,255,.90) 34%, rgba(255,255,255,.45) 58%, rgba(255,255,255,.10) 100%);
        }
        .products .container{position:relative;z-index:2}
        .products-layout{display:block;max-width:760px}
        .product-tabs{display:flex;flex-wrap:wrap;gap:14px 30px;margin:28px 0 36px;max-width:680px}
        .product-tabs a{font-size:18px;font-weight:700;color:#222;padding-bottom:6px;border-bottom:3px solid transparent}
        .product-tabs a.active,.product-tabs a:hover{color:var(--red);border-bottom-color:var(--red)}
        .explore-link{display:inline-flex;align-items:center;gap:8px;font-weight:700;color:var(--red);font-size:17px}
        .explore-link:hover{text-decoration:underline}
        .value{padding:80px 0;background:var(--bg-alt)}
        .value h2{text-align:center;font-size:48px;font-weight:800;letter-spacing:-1px;margin-bottom:40px}
        .value-cards{display:grid;grid-template-columns:1fr 1fr;gap:28px;max-width:1100px;margin:0 auto}
        .value-card{background:#fff;border:1px solid #e6e6e6;border-radius:4px;padding:40px 36px;display:block;transition:.2s;min-height:260px}
        .value-card:hover{box-shadow:0 8px 28px rgba(0,0,0,.08);transform:translateY(-2px)}
        .value-card .label{font-size:18px;color:#333;margin-bottom:10px}
        .value-card .big{font-size:64px;font-weight:800;color:var(--red);line-height:1;margin:10px 0 16px;letter-spacing:-1px}
        .value-card .desc{font-size:20px;color:#333;line-height:1.5;margin-bottom:28px}
        .value-card .card-link{color:var(--red);font-weight:700;font-size:16px}
        .pricing{padding:80px 0;background:#fff}
        .pricing h2{text-align:center;font-size:44px;font-weight:800;margin-bottom:36px}
        .pricing-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;max-width:1100px;margin:0 auto}
        .plan{border:1px solid #ddd;border-radius:4px;overflow:hidden;background:#fff}
        .plan-head{padding:28px 32px 10px}
        .plan-head .for{font-size:15px;color:#555;margin-bottom:6px}
        .plan-head h3{font-size:40px;font-weight:800;letter-spacing:.5px}
        .plan-head h3 span{color:var(--red)}
        .plan-body{padding:10px 32px 32px}
        .plan-body ul{list-style:none}
        .plan-body li{padding:14px 0;border-top:1px solid #eee;font-size:18px;color:#222;line-height:1.5}
        .plan.featured{border:2px solid #1a1a1a;box-shadow:0 6px 24px rgba(0,0,0,.06)}
        .pricing-cta{text-align:center;margin-top:32px}
        .pricing-cta a{color:var(--red);font-weight:700;font-size:17px;text-decoration:underline}
        .platforms{padding:80px 0;background:#f5f5f5;overflow:hidden}
        .platforms-layout{display:grid;grid-template-columns:1fr 1.2fr;gap:40px;align-items:center}
        .platform-links{margin-top:28px;display:flex;flex-direction:column;gap:14px}
        .platform-links a{font-size:20px;font-weight:700;color:#1a1a1a;display:inline-flex;align-items:center;gap:10px}
        .platform-links a:hover{color:var(--red)}
        .platform-links a::after{content:'›';font-size:24px;line-height:1;color:var(--red)}
        .platform-art img{width:100%;max-width:860px;margin-left:auto}
        .security{padding:80px 0;background:var(--bg-alt)}
        .security-layout{display:grid;grid-template-columns:1fr 1.2fr;gap:48px;align-items:start}
        .stats{display:grid;grid-template-columns:1fr 1fr;gap:28px 40px}
        .stat .k{font-size:15px;color:#555;margin-bottom:6px}
        .stat .v{font-size:40px;font-weight:800;color:#111;line-height:1.1}
        .stat .v.red{color:var(--red)}
        .cta-band{position:relative;padding:90px 0;color:#fff;background:#1a2430;overflow:hidden}
        .cta-band .bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.35}
        .cta-band .container{position:relative;z-index:2}
        .cta-band h2{font-size:52px;font-weight:800;line-height:1.1;margin-bottom:16px;letter-spacing:-1px}
        .cta-band p{font-size:22px;color:#e6e6e6;max-width:640px}
        .cta-band .actions{margin-top:28px}
        .account-links{margin-top:28px;display:flex;gap:18px 28px;flex-wrap:wrap}
        .account-links a{color:#fff;text-decoration:underline;text-underline-offset:4px;font-weight:600}
        .footer{background:#f2f2f2;padding:56px 0 24px;color:#333;font-size:14px}
        .footer-cols{display:grid;grid-template-columns:repeat(5,1fr);gap:32px;margin-bottom:36px}
        .footer-col h4{font-size:15px;font-weight:800;color:#111;margin-bottom:14px}
        .footer-col a{display:block;padding:5px 0;color:#444}
        .footer-col a:hover{color:var(--red)}
        .footer-legal{border-top:1px solid #d8d8d8;padding-top:24px;color:#555;line-height:1.7;font-size:12px}
        .footer-legal p{margin-bottom:12px}
        .footer-bottom{border-top:1px solid #d8d8d8;margin-top:20px;padding-top:20px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:12px;color:#666}
        .footer-bottom .links{display:flex;gap:16px;flex-wrap:wrap}

        @media (max-width:1200px){
            .hero h1{font-size:68px}
            .hero-sub{font-size:21px}
        }
        @media (max-width:1000px){
            .nav{display:none}
            .menu-toggle{display:inline-block}
            .nav-actions .login,.nav-actions .open,.nav-actions form{display:none}
            .hero h1{font-size:56px;letter-spacing:-1.5px}
            .hero-sub{font-size:19px;max-width:760px}
            .awards-grid{grid-template-columns:repeat(2,1fr)}
            .products-layout,.platforms-layout,.security-layout{grid-template-columns:1fr}
            .footer-cols{grid-template-columns:repeat(2,1fr)}
        }
        @media (max-width:700px){
            .container{padding:0 20px}
            .hero-inner{padding:28px 16px 0}
            .hero-badge{font-size:14px;padding:8px 14px;gap:8px;border-radius:22px}
            .hero h1{font-size:44px;line-height:1.02;letter-spacing:-1px;margin-bottom:22px}
            .hero-sub{font-size:17px;line-height:1.6}
            .btn-primary{font-size:18px;padding:14px 30px;min-width:180px}
            .hero-art-wrap{padding:0 10px;margin-top:10px}
            .awards{padding:56px 0}
            .awards h2{font-size:34px}
            .value-cards,.pricing-grid,.stats{grid-template-columns:1fr}
            .awards-grid{grid-template-columns:1fr}
            .award{padding:24px 20px;text-align:center}
            .award-logo{justify-content:center}
            .section-title,.value h2,.pricing h2,.cta-band h2{font-size:34px}
            .footer-cols{grid-template-columns:1fr 1fr}
            .nav-actions .login{display:none}
        }
        @media (max-width:420px){
            .hero h1{font-size:40px}
            .footer-cols{grid-template-columns:1fr}
        }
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
                <a href="/why-mirexridge">Why MirexRidge</a>
                <a href="/products">Products</a>
                <a href="/platforms">Platforms</a>
                <a href="/pricing">Pricing</a>
                <a href="/education">Education</a>
                <a href="/support">Support</a>
            </nav>
                    <div class="nav-actions">
            @auth
                <a class="login" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="login" style="background:none;border:0;font:inherit;cursor:pointer">Log Out</button>
                </form>
            @else
                <a class="login" href="{{ route('login') }}">Log In</a>
                <a class="open" href="{{ route('register') }}">Open Account</a>
            @endauth
            <button class="menu-toggle" aria-label="Open menu" aria-controls="mobile-menu" aria-expanded="false" data-mobile-menu-toggle>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>
        </div>
    </header>
    <div class="mobile-menu-backdrop" data-mobile-menu-backdrop></div>
    <aside class="mobile-menu" id="mobile-menu" aria-hidden="true">
        <div class="mobile-menu-head">
            <a class="brand" href="/" aria-label="MirexRidge home">
                <img src="{{ asset('images/logo.svg') }}" alt="" class="site-logo" aria-hidden="true" style="height:36px">
                <span class="brand-name" style="font-size:24px">MirexRidge</span>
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
            <a href="/why-mirexridge">Why MirexRidge</a>
            <a href="/products">Products</a>
            <a href="/platforms">Platforms</a>
            <a href="/pricing">Pricing</a>
            <a href="/education">Education</a>
            <a href="/support">Support</a>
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


    <!-- HERO (faithful clone) -->
    <section class="hero" aria-label="Hero">
        <img class="hero-bg"
             src="https://www.interactivebrokers.com/images/dam/home/hero-bg-ibkr-home-xl.jpg"
             srcset="https://www.interactivebrokers.com/images/dam/home/hero-bg-ibkr-home-xl.jpg 1200w, https://www.interactivebrokers.com/images/dam/home/hero-bg-ibkr-home-lg.jpg 1199w, https://www.interactivebrokers.com/images/dam/home/hero-bg-ibkr-home-md.jpg 991w, https://www.interactivebrokers.com/images/dam/home/hero-bg-ibkr-home-sm.jpg 767w"
             sizes="100vw" alt="" aria-hidden="true">

        <div class="hero-inner">
            <div class="hero-top">
                <h1>Lower Costs.<br>Better Returns.</h1>

                <p class="hero-sub">
                    Earn <strong>up to USD 3.38%</strong><span class="disc" aria-label="disclosure">1</span>
                    on uninvested cash,
                    <strong>pay up to 54% less</strong><span class="disc" aria-label="disclosure">2</span>
                    on margin, and<br>
                    trade with <strong>commissions starting at $0</strong><span class="disc" aria-label="disclosure">3</span>
                    across <strong>175+ markets worldwide</strong>.
                </p>

                <div class="hero-cta">
                    <a class="btn-primary" href="{{ route('register') }}">Get Started</a>
                </div>

                <a class="hero-disclosure" href="/why-mirexridge">
                    <span class="info" aria-hidden="true">i</span>
                    <span>Lower Cost Disclosure</span>
                </a>
            </div>
        </div>

        <div class="hero-art-wrap">
            <picture>
                <source media="(min-width:1200px)" srcset="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-xl.png 1200w, https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-xl.webp 1200w">
                <source media="(min-width:992px)" srcset="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-lg.png 1199w, https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-lg.webp 1199w">
                <source media="(min-width:768px)" srcset="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-md.png 991w, https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-md.webp 991w">
                <source media="(min-width:576px)" srcset="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-sm.png 767w, https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-sm.webp 767w">
                <source srcset="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-xs.png 575w, https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home-xs.webp 575w">
                <img src="https://www.interactivebrokers.com/images/dam/home/hero-ibkr-home.png" width="1761" height="1015" alt="MirexRidge trading platforms on desktop, laptop, tablet and mobile" fetchpriority="high">
            </picture>
        </div>
        <div class="hero-fade" aria-hidden="true"></div>
    </section>
    <section class="awards">
        <div class="container">
            <div class="awards-head">
                <div class="eyebrow"><span class="dot"></span> Recognition</div>
                <h2>Awarded by Industry Leaders</h2>
                <p class="awards-lead">Trusted by traders worldwide and recognized year after year for platform quality, market access, and competitive pricing.</p>
            </div>
            <div class="awards-grid">
                <div class="award">
                    <div class="award-logo"><img class="award-badge" src="{{ asset('images/advanced trader.svg') }}" alt="NerdWallet Best Online Broker Advanced Traders 2026" loading="lazy"></div>
                    <span class="award-kicker">NerdWallet</span>
                    <h3>Best Online Broker</h3>
                    <p>Best Broker for Margin Trading</p>
                </div>
                <div class="award">
                    <div class="award-logo"><img class="award-badge" src="{{ asset('images/professional trader.svg') }}" alt="StockBrokers.com Professional Trading 2026" loading="lazy"></div>
                    <span class="award-kicker">StockBrokers.com</span>
                    <h3>#1 Professional Trading</h3>
                    <p>#1 International Trading</p>
                </div>
                <div class="award">
                    <div class="award-logo"><img class="award-badge" src="{{ asset('images/best advanced trader.png') }}" alt="Investopedia Best Broker Awards Best for Advanced Traders" loading="lazy"></div>
                    <span class="award-kicker">Investopedia</span>
                    <h3>Best for Advanced Traders</h3>
                    <p>Best for International Trading</p>
                </div>
                <div class="award">
                    <div class="award-logo"><img src="https://www.interactivebrokers.com/images/dam/logos/awards/logo-kiplinger-wht.svg" alt="Kiplinger"></div>
                    <span class="award-kicker">Kiplinger</span>
                    <h3>#1 Overall Online Broker</h3>
                    <p>#1 in Investment Choices</p>
                </div>
            </div>
            <div class="link-row"><a href="/awards">View Awards &rarr;</a></div>
        </div>
    </section>

    <section class="products" id="products">
        <div class="container">
            <div class="products-layout">
                <div class="eyebrow"><span class="dot"></span> Products</div>
                <h2 class="section-title">Access 175+ Markets<br>in One Platform</h2>
                <div class="product-tabs">
                    <a class="active" href="/products">Stocks</a>
                    <a href="/products">ETFs</a>
                    <a href="/products">Options</a>
                    <a href="/products">Futures</a>
                    <a href="/products">Bonds</a>
                    <a href="/products">Prediction Markets</a>
                    <a href="/products">Currencies</a>
                    <a href="/products">Mutual Funds</a>
                    <a href="/products">US Spot Gold</a>
                </div>
                <a class="explore-link" href="/products">Explore Products <span aria-hidden="true">›</span></a>
            </div>
        </div>
    </section>

    <section class="value">
        <div class="container">
            <h2>Your Money Works Harder Here</h2>
            <div class="value-cards">
                <a class="value-card" href="/pricing">
                    <div class="label">Earn interest up to</div>
                    <div class="big">USD 3.38%</div>
                    <div class="desc">on uninvested cash.<br>Automatically.</div>
                    <span class="card-link">Compare Interest Rates ›</span>
                </a>
                <a class="value-card" href="/pricing">
                    <div class="label">Borrow for as low as</div>
                    <div class="big">USD 4.38%</div>
                    <div class="desc">Among the lowest<br>margin rates globally.</div>
                    <span class="card-link">Compare Margin Rates ›</span>
                </a>
            </div>
        </div>
    </section>

    <section class="pricing" id="pricing">
        <div class="container">
            <h2>Pricing for Any Trading Style</h2>
            <div class="pricing-grid">
                <div class="plan">
                    <div class="plan-head">
                        <div class="for">Occasional Traders</div>
                        <h3>MirexRidge <span>LITE</span></h3>
                    </div>
                    <div class="plan-body">
                        <ul>
                            <li><strong>$0</strong> Commissions on US stocks and ETFs</li>
                            <li>Margin as low as <strong>USD 6.38%</strong></li>
                            <li>Interest up to <strong>USD 2.38%</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="plan featured">
                    <div class="plan-head">
                        <div class="for">Active Traders</div>
                        <h3>MirexRidge <span>PRO</span></h3>
                    </div>
                    <div class="plan-body">
                        <ul>
                            <li><strong>$0.005</strong> per share on US Stocks and ETFs</li>
                            <li>Margin as low as <strong>USD 4.38%</strong></li>
                            <li>Interest up to <strong>USD 3.38%</strong></li>
                            <li>Enhanced price execution</li>
                            <li>Extra protection on uninvested cash</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="pricing-cta"><a href="/pricing">See Pricing Details</a></div>
        </div>
    </section>

    <section class="platforms" id="platforms">
        <div class="container">
            <div class="platforms-layout">
                <div>
                    <div class="eyebrow"><span class="dot"></span> MirexRidge Platforms</div>
                    <h2 class="section-title">Institutional-Grade Tools.<br>Built for You.</h2>
                    <p class="section-lead">Lightning-fast, advanced trading platforms for precision and insight &mdash; on any device.</p>
                    <div class="platform-links">
                        <a href="/platforms">MirexRidge Desktop</a>
                        <a href="/platforms">Client Portal</a>
                        <a href="/platforms">MirexRidge Mobile</a>
                        <a href="/platforms">Trader Workstation</a>
                    </div>
                </div>
                <div class="platform-art">
                    <img src="https://www.interactivebrokers.com/images/dam/home/professional-trading-tools.png" alt="MirexRidge trading platforms on desktop, tablet, and mobile devices">
                </div>
            </div>
        </div>
    </section>

    <section class="security">
        <div class="container">
            <div class="security-layout">
                <div>
                    <div class="eyebrow"><span class="dot"></span> Financial Strength</div>
                    <h2 class="section-title">Security You Can Trust</h2>
                    <p class="section-lead">Your assets are backed by strong capital, automated risk controls, and a commitment to transparency.</p>
                    <a class="explore-link" href="/why-mirexridge" style="margin-top:28px">MirexRidge Strength and Security <span aria-hidden="true">›</span></a>
                </div>
                <div class="stats">
                    <div class="stat"><div class="k">Trusted by over</div><div class="v">5 Million</div><div class="k">clients worldwide</div></div>
                    <div class="stat"><div class="k">Executing more than</div><div class="v">4 Million</div><div class="k">trades daily</div></div>
                    <div class="stat"><div class="k">Client assets over</div><div class="v">$964 Billion</div></div>
                    <div class="stat"><div class="k">Total equity exceeding</div><div class="v">$23 Billion</div></div>
                    <div class="stat"><div class="k">Nasdaq-listed member of the</div><div class="v red">S&amp;P 500</div></div>
                    <div class="stat"><div class="k">Over</div><div class="v">50 Years</div><div class="k">of innovation</div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <img class="bg" src="https://www.interactivebrokers.com/images/dam/home/bg-page-cta.jpg" alt="">
        <div class="container">
            <h2>Join 5 Million Clients Worldwide</h2>
            <p>Apply in minutes and experience the global advantage of MirexRidge.</p>
            <div class="actions">
                <a class="btn-primary" href="{{ route('register') }}">Start Trading</a>
            </div>
            <div class="account-links">
                <a href="/open-account">Individual Account</a>
                <a href="/open-account">Joint or Trust Account</a>
                <a href="/open-account">Retirement Account</a>
                <a href="/open-account">Institutional Accounts</a>
            </div>
        </div>
    </section>

    <footer class="footer" id="support">
        <div class="container">
            <div class="footer-cols">
                <div class="footer-col">
                    <h4>Account</h4>
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Open Account</a>
                    <a href="/open-account">Account Types</a>
                    <a href="/open-account">Free Trial</a>
                </div>
                <div class="footer-col">
                    <h4>Software &amp; Downloads</h4>
                    <a href="/platforms">Trader Workstation</a>
                    <a href="/platforms">MirexRidge Desktop</a>
                    <a href="/platforms">MirexRidge Mobile</a>
                    <a href="/platforms">APIs</a>
                </div>
                <div class="footer-col">
                    <h4>Support</h4>
                    <a href="/support">Fund Your Account</a>
                    <a href="/support">For Individuals</a>
                    <a href="/support">For Institutions</a>
                    <a href="/support">Browse our FAQs</a>
                </div>
                <div class="footer-col">
                    <h4>Education</h4>
                    <a href="/education">MirexRidge Campus</a>
                    <a href="/education">Traders' Academy</a>
                    <a href="/education">Traders' Insight</a>
                    <a href="/education">Webinars</a>
                </div>
                <div class="footer-col">
                    <h4>About Us</h4>
                    <a href="/awards">Awards</a>
                    <a href="/about">Careers</a>
                    <a href="/about">Investor Relations</a>
                    <a href="/about">Press and Media</a>
                </div>
            </div>
            <div class="footer-legal">
                <p><strong>MirexRidge</strong> is a member NYSE - FINRA - SIPC and regulated by the US Securities and Exchange Commission and the Commodity Futures Trading Commission. Headquarters: One Pickwick Plaza, Greenwich, CT 06830 USA.</p>
                <p>This is a demo landing page for MirexRidge. Market/product imagery is for demonstration purposes.</p>
            </div>
            <div class="footer-bottom">
                <div>&copy; {{ date('Y') }} Demo clone. MirexRidge.</div>
                <div class="links">
                    <a href="/support">Privacy</a>
                    <a href="/support">Disclosures</a>
                    <a href="/support">Site Map</a>
                </div>
            </div>
        </div>
    </footer>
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
    @include('smartsupp')
</body>
</html>










