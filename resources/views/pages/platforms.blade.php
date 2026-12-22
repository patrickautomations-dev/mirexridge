@extends('layouts.site', ['title' => 'Trading Platforms | MirexBroker'])

@section('content')
@php
$platformShort = ['Pro Terminal', 'Desktop', 'Mobile', 'Global', 'Web Portal', 'APIs', 'Event Markets', 'Impact'];
$corePlatforms = [
    [
        'name' => 'MirexBroker Desktop',
        'levels' => ['Beginner', 'Intermediate', 'Advanced'],
        'kind' => 'Desktop',
        'description' => 'Built for speed and simplicity, MirexBroker Desktop is a fully featured platform for trading stocks, options, forex, and crypto.',
        'bestFor' => ['Active traders', 'Options traders', 'Crypto & Forex traders', 'Global investors'],
        'image' => 'desktop.png',
        'action' => 'Get MirexBroker Desktop',
        'href' => route('register'),
    ],
    [
        'name' => 'Client Portal',
        'levels' => ['Beginner', 'Intermediate'],
        'kind' => 'Web',
        'description' => 'A simple web platform to place trades, track performance, and manage your account from any browser.',
        'bestFor' => ['Everyday investing', 'Account management', 'Simple trade execution'],
        'image' => 'client-portal.png',
        'action' => 'Log In to Trade',
        'href' => route('login'),
    ],
    [
        'name' => 'MirexBroker Mobile',
        'levels' => ['Intermediate', 'Advanced'],
        'kind' => 'Mobile',
        'description' => 'Trade global markets, manage options, monitor forex pairs, and track crypto with real-time data wherever you are.',
        'bestFor' => ['Intermediate investors', 'Advanced investors', 'Crypto & Forex on the go'],
        'image' => 'mobile.png',
        'action' => 'Get MirexBroker Mobile',
        'href' => route('register'),
    ],
];
$specializedPlatforms = [
    [
        'name' => 'MirexBroker Pro Terminal',
        'levels' => ['Intermediate', 'Advanced'],
        'kind' => 'Desktop',
        'description' => 'Our most advanced desktop platform. Configure your workspace, build complex options strategies, run deep analytics, and access global market data in one place.',
        'bestFor' => ['High-volume traders', 'Multi-asset strategies', 'Professional users'],
        'image' => 'workstation.png',
        'action' => 'Get Pro Terminal',
        'href' => route('register'),
    ],
    [
        'name' => 'MirexBroker Global',
        'levels' => ['Beginner', 'Intermediate'],
        'kind' => 'Mobile',
        'description' => 'A mobile-first app for new and global investors who want simplicity without limits. Trade stocks and ETFs across global markets with straightforward controls.',
        'bestFor' => ['New investors', 'Global stock traders'],
        'image' => 'global.png',
        'action' => 'Get MirexBroker Global',
        'href' => route('register'),
    ],
    [
        'name' => 'MirexBroker APIs',
        'levels' => ['Advanced'],
        'kind' => 'Desktop',
        'description' => 'Automate equity, forex, and digital asset strategies through REST, Python, FIX, or our native API. Integrate custom models, connect trading systems, and build proprietary workflows.',
        'bestFor' => ['Quant developers', 'Systematic traders', 'Crypto & Forex API users', 'Technical users'],
        'image' => 'apis.png',
        'action' => 'Explore APIs',
        'href' => route('page.show', 'support'),
    ],
    [
        'name' => 'MirexBroker Event Markets',
        'levels' => ['Beginner', 'Intermediate', 'Advanced'],
        'kind' => 'Web',
        'description' => 'Trade event contracts tied to economic indicators, technology trends, and market milestones.',
        'bestFor' => ['Event-driven traders', 'Traders exploring new market signals'],
        'image' => 'event-markets.png',
        'action' => 'Explore Event Markets',
        'href' => route('page.show', 'products'),
    ],
    [
        'name' => 'MirexBroker Impact',
        'levels' => ['Beginner', 'Intermediate'],
        'kind' => 'Mobile',
        'description' => 'Align investing with your values. Screen companies by environmental and social factors and adjust your portfolio based on what matters to you.',
        'bestFor' => ['Investors focused on sustainability', 'Value-based investing'],
        'image' => 'impact.png',
        'action' => 'Get Impact',
        'href' => route('register'),
    ],
];
$markets = [
    ['name' => 'Cryptocurrencies', 'tag' => 'Digital Assets', 'text' => 'Trade Bitcoin, Ethereum, Tether, and other supported digital assets with transparent spreads, instant deposit and withdrawal, and account-level risk controls.', 'assets' => ['BTC', 'ETH', 'USDT', 'More']],
    ['name' => 'Forex', 'tag' => 'Spot Currencies', 'text' => 'Trade major, minor, and emerging-market currency pairs with tight spreads, deep liquidity, and advanced order types across web, desktop, and mobile.', 'assets' => ['EUR/USD', 'GBP/USD', 'USD/JPY', 'AUD/USD']],
    ['name' => 'Stocks & ETFs', 'tag' => 'Global Equities', 'text' => 'Invest in US and international equities and exchange-traded funds, including fractional shares on eligible securities.', 'assets' => ['US Stocks', 'Global ETFs', 'Fractional']],
    ['name' => 'Options & Futures', 'tag' => 'Derivatives', 'text' => 'Build multi-leg options strategies, manage futures positions, and use advanced analytics across derivatives markets.', 'assets' => ['Options', 'Futures', 'FOPs']],
    ['name' => 'Metals & Commodities', 'tag' => 'Hard Assets', 'text' => 'Access gold, silver, and other commodities to diversify your portfolio and manage exposure across market cycles.', 'assets' => ['Gold', 'Silver', 'Commodities']],
    ['name' => 'Bonds & Funds', 'tag' => 'Fixed Income', 'text' => 'Add government and corporate bonds, mutual funds, and structured products to a single unified portfolio.', 'assets' => ['Bonds', 'Mutual Funds', 'Structured']],
];
$matrix = [
    ['title' => 'Supported Investment Products', 'rows' => [
        ['Stocks/ETFs', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Options', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Mutual Funds', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Cryptocurrencies (BTC, ETH, USDT & More)', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Futures (Incl. Futures Options)', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Forex / Spot Currencies', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Combinations', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Warrants', 'Y', 'N', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Bonds', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['US Spot Gold', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Hedge Funds', 'Y', 'N', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Structured Products', 'Y', 'N', 'Y', 'N', 'N', 'Y', 'N', 'N'],
        ['Inter-Commodity Spreads', 'Y', 'N', 'Y', 'N', 'N', 'Y', 'N', 'N'],
        ['Forecast and Event Contracts', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N'],
    ]],
    ['title' => 'AI and Decision Support', 'rows' => [
        ['Connections', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Investment Themes', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['AI News Summaries', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Ask MirexBroker', 'N', 'Y', 'N', 'N', 'Y', 'N', 'N', 'N'],
        ['Configure Screener with AI', 'N', 'Y', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Fundamentals Explorer', 'Y', 'Y', 'Y', 'N', 'Y', 'N', 'N', 'N'],
        ['Market Scanners', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Advanced Fixed Income Scanner', 'Y', 'Y', 'N', 'N', 'Y', 'Y', 'N', 'N'],
        ['Impact Dashboard (Sustainable Investing)', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'Y'],
    ]],
    ['title' => 'Options Tools', 'rows' => [
        ['Option Chain & Combo Builder', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Strategy Builder', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Option Exercise/Roll', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Mobile Options Trading', 'N', 'Y', 'Y', 'Y', 'N', 'N', 'N', 'Y'],
        ['Options Wizard', 'N', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Write Options Tool', 'Y', 'Y', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['OptionTrader', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Options Portfolio', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Option Analytics', 'Y', 'Y', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Option Strategy Lab', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Volatility Lab', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Options Lattice', 'N', 'Y', 'N', 'N', 'N', 'N', 'N', 'N'],
    ]],
    ['title' => 'Portfolio Management Tools', 'rows' => [
        ['Model Portfolios', 'Y', 'N', 'N', 'N', 'Y', 'Y', 'N', 'N'],
        ['Rebalance Your Portfolio', 'Y', 'N', 'N', 'N', 'Y', 'Y', 'N', 'N'],
        ['Risk Navigator', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Mutual Fund/ETF Replicator', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Stock/ETF Benchmarker', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
    ]],
    ['title' => 'Trading', 'rows' => [
        ['Block Trading Desks', 'Y', 'N', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Advanced Algos', 'Y', 'N', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Smart Routing', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Bracket Orders', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Short Securities Availability', 'Y', 'Y', 'N', 'N', 'Y', 'N', 'N', 'N'],
        ['BookTrader', 'Y', 'N', 'Y', 'N', 'N', 'N', 'N', 'N'],
        ['Allocation Order Tool', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['FXTrader', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['Split the Spread', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['ComboTrader', 'Y', 'N', 'N', 'N', 'N', 'N', 'N', 'N'],
        ['SpreadTrader', 'Y', 'N', 'Y', 'N', 'N', 'N', 'N', 'N'],
        ['Mobile Trading Assistant', 'N', 'N', 'Y', 'N', 'Y', 'N', 'N', 'N'],
    ]],
    ['title' => 'Advanced Analysis', 'rows' => [
        ['Market Data (L1 & L2)*', 'Y', 'Simple', 'Y', 'Y', 'Y', 'Y', 'N', 'Y'],
        ['Third-party News/Research', 'Y', 'Y', 'Y', 'N', 'Y', 'Y', 'N', 'N'],
        ['Advanced Charts and Chart Indicators', 'Y', 'Y', 'Y', 'N', 'Y', 'N', 'N', 'N'],
        ['Streaming Video', 'Y', 'N', 'Y', 'N', 'Y', 'N', 'N', 'N'],
        ['Technical Analysis', 'Y', 'Y', 'Y', 'N', 'N', 'N', 'N', 'N'],
        ['Dividend Schedules', 'Y', 'N', 'N', 'N', 'Y', 'N', 'N', 'N'],
    ]],
    ['title' => 'Languages', 'rows' => [
        ['English', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y', 'Y'],
        ['Arabic', 'N', 'N', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Chinese Simplified', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Chinese Traditional', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Dutch', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['French', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['German', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Hebrew', 'N', 'N', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Hungarian', 'N', 'N', 'N', 'N', 'Y', 'N', 'N', 'N'],
        ['Italian', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Japanese', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Portuguese', 'Y', 'Y', 'Y', 'N', 'Y', 'N', 'N', 'N'],
        ['Russian', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
        ['Spanish', 'Y', 'Y', 'Y', 'Y', 'Y', 'N', 'N', 'Y'],
    ]],
];
@endphp

<style>
    .platform-hero{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.9) 0%,rgba(10,14,20,.7) 60%,rgba(10,14,20,.44) 100%),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;padding:72px 0 56px;overflow:hidden}
    .platform-hero .eyebrow{color:#ffb3b6}
    .platform-hero h1{color:#fff;font-size:58px;line-height:1.05;letter-spacing:-1.6px;margin-bottom:18px;max-width:900px}
    .platform-hero .lead{color:#d7dfe7;font-size:21px;line-height:1.6;max-width:760px}
    .platform-hero .actions{margin-top:30px;display:flex;gap:14px;flex-wrap:wrap}
    .plat-section{padding:72px 0;border-bottom:1px solid #e8e8e8}
    .plat-section.alt{background:#f7f7f7}
    .plat-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:14px}
    .plat-head{max-width:860px;margin-bottom:36px}
    .plat-head.center{text-align:center;margin-left:auto;margin-right:auto}
    .plat-head h2{font-size:44px;line-height:1.1;letter-spacing:-1.2px;font-weight:800;color:#111;margin-bottom:16px}
    .plat-head p{font-size:20px;line-height:1.7;color:#4d4d4d}
    .platform-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
    .platform-grid.specialized{grid-template-columns:repeat(2,minmax(0,1fr))}
    .platform-grid.specialized .platform-card:last-child:nth-child(odd){grid-column:span 2}
    .platform-card{background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 10px 30px rgba(0,0,0,.04)}
    .platform-image{background:linear-gradient(135deg,#f2f4f7,#e7ebf0);padding:22px 22px 0;height:250px;display:flex;align-items:flex-end;justify-content:center;overflow:hidden}
    .platform-image img{max-width:100%;max-height:100%;object-fit:contain;object-position:bottom}
    .platform-body{padding:26px;display:flex;flex-direction:column;flex:1}
    .level-row{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px}
    .level-badge{padding:5px 10px;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;background:#fdebec;color:var(--red)}
    .platform-kind{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:#777;margin-bottom:6px}
    .platform-card h3{font-size:26px;color:#111;letter-spacing:-.6px;margin-bottom:10px}
    .platform-card p{font-size:15px;line-height:1.7;color:#555;margin-bottom:18px}
    .best-for{border-top:1px solid #eee;padding-top:16px;margin-top:auto}
    .best-for strong{display:block;font-size:13px;text-transform:uppercase;letter-spacing:.7px;color:#666;margin-bottom:8px}
    .best-for ul{list-style:none;padding:0;display:grid;gap:6px}
    .best-for li{font-size:14px;color:#333;position:relative;padding-left:16px}
    .best-for li:before{content:"";position:absolute;left:0;top:.5em;width:7px;height:7px;background:var(--red);border-radius:2px}
    .platform-actions{margin-top:22px;display:flex;gap:10px;flex-wrap:wrap}
    .platform-actions .btn{padding:10px 16px;font-size:14px}
    .highlight-strip{background:#12161d;color:#fff;padding:26px 0}
    .highlight-strip .inner{display:flex;flex-wrap:wrap;justify-content:space-around;gap:20px;align-items:center}
    .highlight-item{text-align:center;font-size:16px;font-weight:800;letter-spacing:.3px}
    .highlight-item span{display:block;font-size:12px;font-weight:600;color:#aab4c0;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px}
    .market-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
    .market-card{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:26px;box-shadow:0 8px 22px rgba(0,0,0,.03)}
    .market-tag{display:inline-block;padding:5px 10px;border-radius:999px;background:#fdebec;color:var(--red);font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;margin-bottom:14px}
    .market-card h3{font-size:23px;color:#111;letter-spacing:-.4px;margin-bottom:10px}
    .market-card p{font-size:15px;line-height:1.7;color:#555;margin-bottom:18px}
    .asset-chips{display:flex;flex-wrap:wrap;gap:8px}
    .asset-chip{padding:6px 10px;border-radius:6px;background:#f4f5f7;color:#333;font-size:12px;font-weight:800;letter-spacing:.3px}
    .feature-accordion{background:#fff;border:1px solid #e5e5e5;border-radius:8px;margin-bottom:12px;overflow:hidden}
    .feature-accordion summary{cursor:pointer;padding:18px 24px;font-size:18px;font-weight:800;color:#111;list-style:none;display:flex;align-items:center;justify-content:space-between}
    .feature-accordion summary::-webkit-details-marker{display:none}
    .feature-accordion summary:after{content:"+";font-size:24px;color:var(--red);line-height:1}
    .feature-accordion[open] summary:after{content:"–"}
    .feature-table-wrap{overflow-x:auto;border-top:1px solid #eee}
    .feature-table{width:100%;min-width:960px;border-collapse:collapse;font-size:14px}
    .feature-table th,.feature-table td{padding:12px 14px;border-bottom:1px solid #eee;text-align:center;color:#333;white-space:nowrap}
    .feature-table th:first-child,.feature-table td:first-child{text-align:left;white-space:normal;min-width:220px;position:sticky;left:0;background:#fff;z-index:1}
    .feature-table thead th{background:#12161d;color:#fff;font-size:11px;text-transform:uppercase;letter-spacing:.5px;white-space:normal}
    .feature-table thead th:first-child{background:#12161d}
    .feature-table tbody th{font-weight:700;color:#111}
    .support-yes{color:#1a7f4b;font-weight:800;font-size:18px}
    .support-no{color:#c4c9d0}
    .support-text{font-weight:700;color:#666}
    .final-cta{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.92),rgba(10,14,20,.72)),url('{{ asset('images/products/stocks-team.jpg') }}') center/cover no-repeat;color:#fff;padding:76px 0;text-align:center}
    .final-cta h2{font-size:40px;color:#fff;letter-spacing:-1px;margin-bottom:22px}
    .disclosure{padding:28px 0;background:#f2f2f2;font-size:12px;line-height:1.7;color:#666}
    @media(max-width:1000px){.platform-grid,.platform-grid.specialized,.market-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.platform-grid.specialized .platform-card:last-child:nth-child(odd){grid-column:auto}.platform-hero h1{font-size:44px}.plat-head h2{font-size:36px}}
    @media(max-width:700px){.platform-grid,.platform-grid.specialized,.market-grid{grid-template-columns:1fr}.platform-hero{padding:48px 0}.platform-hero h1{font-size:36px}.plat-section{padding:52px 0}.final-cta h2{font-size:32px}}
</style>

<section class="platform-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> Trading Platforms</div>
        <h1>Trade Global Markets with Professional Tools</h1>
        <p class="lead">Gain clarity and control as you pursue your strategy. Start with the platform that matches your approach and build capability as your skills grow.</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('page.show', 'pricing') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Compare Plans</a>
        </div>
    </div>
</section>

<section class="plat-section">
    <div class="container">
        <div class="plat-head center">
            <div class="plat-eyebrow">All Devices</div>
            <h2>Trade Seamlessly Across All Devices</h2>
            <p>One account. A suite of desktop, web, and mobile platforms built to fit how you trade. For specialized workflows, explore the platforms below.</p>
        </div>
        <div class="platform-grid">
            @foreach ($corePlatforms as $platform)
                <article class="platform-card">
                    <div class="platform-image"><img src="{{ asset('images/platforms/'.$platform['image']) }}" alt="{{ $platform['name'] }} interface"></div>
                    <div class="platform-body">
                        <div class="level-row">
                            @foreach ($platform['levels'] as $level)
                                <span class="level-badge">{{ $level }}</span>
                            @endforeach
                        </div>
                        <div class="platform-kind">{{ $platform['kind'] }}</div>
                        <h3>{{ $platform['name'] }}</h3>
                        <p>{{ $platform['description'] }}</p>
                        <div class="best-for">
                            <strong>Best for</strong>
                            <ul>
                                @foreach ($platform['bestFor'] as $bestFor)
                                    <li>{{ $bestFor }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="platform-actions">
                            <a class="btn btn-primary" href="{{ $platform['href'] }}">{{ $platform['action'] }}</a>
                            <a class="btn btn-outline" href="#compare-platforms">Explore Features</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<div class="highlight-strip">
    <div class="container">
        <div class="inner">
            <div class="highlight-item"><span>Access</span>Desktop, Web &amp; Mobile</div>
            <div class="highlight-item"><span>Coverage</span>Stocks, Crypto, Forex &amp; More</div>
            <div class="highlight-item"><span>Tools</span>Research, Analytics &amp; APIs</div>
            <div class="highlight-item"><span>Design</span>Scalable From Beginner to Pro</div>
        </div>
    </div>
</div>

<section class="plat-section alt">
    <div class="container">
        <div class="plat-head">
            <div class="plat-eyebrow">Specialized Platforms</div>
            <h2>From Advanced Algorithms to Global Investing</h2>
            <p>Find the platform built for your specific needs, whether you automate strategies, trade globally, or invest with a values-based lens.</p>
        </div>
        <div class="platform-grid specialized">
            @foreach ($specializedPlatforms as $platform)
                <article class="platform-card">
                    <div class="platform-image"><img src="{{ asset('images/platforms/'.$platform['image']) }}" alt="{{ $platform['name'] }} interface"></div>
                    <div class="platform-body">
                        <div class="level-row">
                            @foreach ($platform['levels'] as $level)
                                <span class="level-badge">{{ $level }}</span>
                            @endforeach
                        </div>
                        <div class="platform-kind">{{ $platform['kind'] }}</div>
                        <h3>{{ $platform['name'] }}</h3>
                        <p>{{ $platform['description'] }}</p>
                        <div class="best-for">
                            <strong>Best for</strong>
                            <ul>
                                @foreach ($platform['bestFor'] as $bestFor)
                                    <li>{{ $bestFor }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="platform-actions">
                            <a class="btn btn-primary" href="{{ $platform['href'] }}">{{ $platform['action'] }}</a>
                            <a class="btn btn-outline" href="#compare-platforms">Explore Features</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="plat-section">
    <div class="container">
        <div class="plat-head">
            <div class="plat-eyebrow">Markets &amp; Instruments</div>
            <h2>Crypto, Forex, and Every Major Market in One Place</h2>
            <p>Trade digital assets, currencies, equities, derivatives, commodities, and fixed income from a single MirexBroker account.</p>
        </div>
        <div class="market-grid">
            @foreach ($markets as $market)
                <article class="market-card">
                    <span class="market-tag">{{ $market['tag'] }}</span>
                    <h3>{{ $market['name'] }}</h3>
                    <p>{{ $market['text'] }}</p>
                    <div class="asset-chips">
                        @foreach ($market['assets'] as $asset)
                            <span class="asset-chip">{{ $asset }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="plat-section" id="compare-platforms">
    <div class="container">
        <div class="plat-head">
            <div class="plat-eyebrow">Compare Platforms</div>
            <h2>Still Deciding? Explore All Features</h2>
            <p>Compare supported products, tools, and capabilities across the MirexBroker platform suite.</p>
        </div>
        @foreach ($matrix as $section)
            <details class="feature-accordion" @if ($loop->first) open @endif>
                <summary>{{ $section['title'] }}</summary>
                <div class="feature-table-wrap">
                    <table class="feature-table">
                        <thead>
                            <tr>
                                <th>{{ $section['title'] }}</th>
                                @foreach ($platformShort as $shortName)
                                    <th>{{ $shortName }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($section['rows'] as $row)
                                <tr>
                                    <th>{{ $row[0] }}</th>
                                    @foreach (array_slice($row, 1) as $value)
                                        <td class="{{ $value === 'Y' ? 'support-yes' : ($value === 'N' ? 'support-no' : 'support-text') }}">{{ $value === 'Y' ? '✓' : ($value === 'N' ? '—' : $value) }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        @endforeach
        <p style="font-size:12px;color:#777;margin-top:14px;line-height:1.6">*Availability of live, delayed, historical, and Level II market data varies by platform, account type, and jurisdiction. Feature availability is subject to product and regional eligibility.</p>
    </div>
</section>

<section class="final-cta">
    <div class="container">
        <h2>Find the Platform That Matches Your Strategy</h2>
        <div class="actions" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('login') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Log In</a>
        </div>
    </div>
</section>

<section class="disclosure">
    <div class="container">
        Platform features, supported products, market data, and language availability vary by account type, jurisdiction, and eligibility. Examples and interface illustrations are for informational purposes only and are not investment recommendations. Trading involves risk, including possible loss of principal.
    </div>
</section>
@endsection
