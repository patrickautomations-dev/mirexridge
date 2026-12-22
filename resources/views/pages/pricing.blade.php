@extends('layouts.site', ['title' => 'Pricing | MirexRidge'])

@section('content')
@php
$commissions = [
    ['name' => 'Stocks / ETFs — LITE', 'value' => '$0', 'note' => 'per share on US listed stocks and ETFs'],
    ['name' => 'Stocks / ETFs — PRO', 'value' => '$0.005', 'note' => 'per share Fixed, or Tiered from $0.0005 to $0.0035'],
    ['name' => 'Options', 'value' => '$0.15 – $0.65', 'note' => 'per contract Tiered; $0.65 Fixed'],
    ['name' => 'Futures', 'value' => '$0.25 – $0.85', 'note' => 'per contract Tiered; $0.85 Fixed'],
    ['name' => 'Spot Currencies', 'value' => '0.08 – 0.20 bps', 'note' => 'of trade value'],
    ['name' => 'Bonds', 'value' => '10 bps', 'note' => 'of face value'],
    ['name' => 'Mutual Funds', 'value' => '3% (max $14.95)', 'note' => 'of trade value; No Fee Funds $0'],
    ['name' => 'Event Contracts', 'value' => 'From $0.01', 'note' => 'per contract'],
];
$planComparison = [
    ['section' => 'Commissions', 'rows' => [
        ['US Exchange-Listed Stocks / ETFs', '$0', '$0.005 per share Fixed, or Tiered pricing'],
        ['Other Stocks / ETFs', 'Fixed pricing', 'Fixed or Tiered pricing'],
        ['Options', 'Fixed pricing', 'Fixed or Tiered pricing'],
        ['Futures', 'Fixed pricing', 'Fixed or Tiered pricing'],
        ['Spot Currencies', 'Tiered pricing', 'Tiered pricing'],
        ['Bonds', 'Tiered pricing', 'Tiered pricing'],
        ['Mutual Funds', 'Fixed pricing', 'Fixed or Tiered pricing'],
    ]],
    ['section' => 'Account Fees', 'rows' => [
        ['Minimum Balance', 'USD 0', 'USD 0'],
        ['Maintenance Fee', 'USD 0', 'USD 0'],
        ['Inactivity Fee', 'USD 0', 'USD 0'],
        ['Added Spreads or Platform Fees', 'None', 'None'],
    ]],
    ['section' => 'Cash & Margin', 'rows' => [
        ['Interest on Uninvested Cash', 'Up to USD 2.38%', 'Up to USD 3.38%'],
        ['Margin Rates', 'As low as USD 6.38%', 'As low as USD 4.38%'],
        ['Uninvested Cash Protection', 'Standard', 'Enhanced protection'],
    ]],
    ['section' => 'Account Features', 'rows' => [
        ['Trading Platforms', 'Web & Mobile', 'Desktop, Web, Mobile & Pro Terminal'],
        ['Order Types & Execution', 'Core order tools', 'Smart Routing and advanced order types'],
        ['US Stock Market Data', 'Complimentary real-time*', 'Complimentary real-time*'],
        ['Market Data for Other Products', 'Low-cost bundles', 'Low-cost bundles'],
        ['Extended Hours', 'Available', 'Available'],
        ['Research & Analytics', 'Standard tools', 'Advanced analytics and reporting'],
    ]],
];
$faqs = [
    ['What is the MirexRidge Pricing page used for?', 'It is the central overview of published commission schedules, interest rates, margin rates, and pricing plans so you can compare costs before choosing an account.'],
    ['Does MirexRidge offer $0 commissions?', 'Yes. MirexRidge LITE offers $0 commissions on US exchange-listed stocks and ETFs for eligible accounts, subject to program rules and exclusions.'],
    ['What is the difference between MirexRidge LITE and PRO?', 'LITE is designed for occasional traders and retail investors who want simple, commission-free US stock and ETF investing. PRO is built for active traders with lower margin rates, higher cash interest, and advanced execution tools.'],
    ['What are Fixed and Tiered commissions?', 'Fixed pricing uses one published rate per share or contract with stated minimums and maximums for predictable costs. Tiered pricing offers lower base rates that can decline as monthly volume rises, with exchange, regulatory, and clearing costs passed through.'],
    ['How much interest can I earn on uninvested cash?', 'Eligible accounts can earn up to USD 2.38% with LITE and up to USD 3.38% with PRO on instantly available uninvested cash balances. Rates may change and vary by currency and eligibility.'],
    ['How low are margin rates?', 'Margin rates start as low as USD 6.38% with LITE and USD 4.38% with PRO for eligible balances. Actual rates depend on loan size, currency, and account eligibility.'],
    ['Are there account minimums, platform fees, or hidden fees?', 'MirexRidge LITE and PRO have USD 0 minimum balance, USD 0 maintenance fee, USD 0 inactivity fee, and no added spreads or platform fees. Product-specific exchange, clearing, regulatory, and third-party fees may still apply.'],
    ['Can I change my pricing plan later?', 'Eligible clients can request a plan change after account setup, subject to account review and applicable program rules.'],
];
@endphp

<style>
    .pricing-hero{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.9) 0%,rgba(10,14,20,.7) 60%,rgba(10,14,20,.44) 100%),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;padding:72px 0;overflow:hidden}
    .pricing-hero .eyebrow{color:#ffb3b6}
    .pricing-hero h1{color:#fff;font-size:58px;line-height:1.05;letter-spacing:-1.6px;margin-bottom:18px;max-width:900px}
    .pricing-hero .lead{color:#d7dfe7;font-size:21px;line-height:1.6;max-width:760px}
    .pricing-hero .actions{margin-top:30px;display:flex;gap:14px;flex-wrap:wrap}
    .hero-figures{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:40px;max-width:880px}
    .hero-figure{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);border-radius:10px;padding:20px;backdrop-filter:blur(3px)}
    .hero-figure .value{font-size:34px;font-weight:800;letter-spacing:-1px;color:#fff;line-height:1.1}
    .hero-figure .label{margin-top:8px;font-size:14px;color:#d7dfe7;line-height:1.5}
    .price-section{padding:72px 0;border-bottom:1px solid #e8e8e8}
    .price-section.alt{background:#f7f7f7}
    .price-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:14px}
    .price-head{max-width:860px;margin-bottom:36px}
    .price-head.center{text-align:center;margin-left:auto;margin-right:auto}
    .price-head h2{font-size:44px;line-height:1.1;letter-spacing:-1.2px;font-weight:800;color:#111;margin-bottom:16px}
    .price-head p{font-size:20px;line-height:1.7;color:#4d4d4d}
    .commission-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
    .commission-card{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:24px;box-shadow:0 8px 24px rgba(0,0,0,.03)}
    .commission-card .name{font-size:13px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:#666;margin-bottom:12px}
    .commission-card .value{font-size:27px;font-weight:800;color:var(--red);letter-spacing:-.7px;line-height:1.15;margin-bottom:10px}
    .commission-card .note{font-size:14px;line-height:1.6;color:#555}
    .plan-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
    .plan-card{background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:32px;display:flex;flex-direction:column}
    .plan-card.featured{border-color:#f1b5b8;box-shadow:0 16px 38px rgba(209,17,28,.08)}
    .plan-badge{display:inline-block;align-self:flex-start;padding:6px 12px;border-radius:999px;background:#fdebec;color:var(--red);font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;margin-bottom:14px}
    .plan-card h3{font-size:32px;color:#111;letter-spacing:-.8px;margin-bottom:8px}
    .plan-sub{font-size:15px;color:#666;margin-bottom:24px}
    .plan-rate{font-size:40px;font-weight:800;color:var(--red);letter-spacing:-1.2px;line-height:1;margin-bottom:8px}
    .plan-rate-label{font-size:15px;color:#555;margin-bottom:22px}
    .plan-metrics{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:22px}
    .metric-box{background:#f7f7f7;border:1px solid #ececec;border-radius:8px;padding:16px}
    .metric-box .k{font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;color:#666;margin-bottom:6px}
    .metric-box .v{font-size:22px;font-weight:800;color:#111;letter-spacing:-.5px}
    .plan-list{list-style:none;padding:0;display:grid;gap:10px;margin-bottom:26px}
    .plan-list li{font-size:15px;line-height:1.6;color:#444;position:relative;padding-left:22px}
    .plan-list li:before{content:"✓";position:absolute;left:0;color:var(--red);font-weight:800}
    .plan-card .actions{margin-top:auto;display:flex;gap:12px;flex-wrap:wrap}
    .value-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
    .value-card{background:#fff;border:1px solid #e5e5e5;border-left:4px solid var(--red);border-radius:8px;padding:28px}
    .value-card h3{font-size:23px;color:#111;margin-bottom:10px}
    .value-card p{font-size:16px;line-height:1.7;color:#555;margin-bottom:12px}
    .value-card a{color:var(--red);font-weight:700;font-size:15px;text-decoration:underline}
    .compare-table-wrap{overflow-x:auto;background:#fff;border:1px solid #e5e5e5;border-radius:8px}
    .compare-table{width:100%;min-width:700px;border-collapse:collapse;font-size:15px}
    .compare-table th,.compare-table td{padding:13px 18px;border-bottom:1px solid #eee;text-align:left;color:#333}
    .compare-table thead th{background:#12161d;color:#fff;font-size:12px;text-transform:uppercase;letter-spacing:.7px}
    .compare-table .group-row th{background:#f3f4f6;color:#111;font-size:13px;text-transform:uppercase;letter-spacing:.7px;padding:10px 18px}
    .compare-table tbody th{font-weight:700;color:#111;width:40%}
    .faq{background:#fff;border:1px solid #e5e5e5;border-radius:8px;margin-bottom:12px;overflow:hidden}
    .faq summary{cursor:pointer;padding:18px 24px;font-size:17px;font-weight:800;color:#111;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px}
    .faq summary::-webkit-details-marker{display:none}
    .faq summary:after{content:"+";font-size:24px;color:var(--red);line-height:1}
    .faq[open] summary:after{content:"–"}
    .faq p{padding:0 24px 20px;margin:0;font-size:16px;line-height:1.7;color:#555}
    .final-cta{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.92),rgba(10,14,20,.72)),url('{{ asset('images/products/stocks-team.jpg') }}') center/cover no-repeat;color:#fff;padding:76px 0;text-align:center}
    .final-cta h2{font-size:40px;color:#fff;letter-spacing:-1px;margin-bottom:22px}
    .disclosure{padding:28px 0;background:#f2f2f2;font-size:12px;line-height:1.7;color:#666}
    @media(max-width:1000px){.commission-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.hero-figures{grid-template-columns:1fr}}
    @media(max-width:700px){.commission-grid,.plan-cards,.value-grid{grid-template-columns:1fr}.pricing-hero{padding:48px 0}.pricing-hero h1{font-size:36px}.price-head h2{font-size:36px}.final-cta h2{font-size:32px}}
</style>

<section class="pricing-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> Pricing</div>
        <h1>Keep More of Your Returns</h1>
        <p class="lead">Earn more on cash. Pay less to borrow. Trade for as low as $0 with transparent pricing and no hidden costs.</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="#compare-plans" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Compare Plans</a>
        </div>
        <div class="hero-figures">
            <div class="hero-figure"><div class="value numeric-font">USD 3.38%</div><div class="label">Interest on uninvested cash, up to</div></div>
            <div class="hero-figure"><div class="value numeric-font">USD 4.38%</div><div class="label">Margin rates, as low as</div></div>
            <div class="hero-figure"><div class="value numeric-font">$0</div><div class="label">US stocks &amp; ETFs commissions on LITE</div></div>
        </div>
    </div>
</section>

<section class="price-section">
    <div class="container">
        <div class="price-head">
            <div class="price-eyebrow">Commissions</div>
            <h2>Trade More for Less With Clear, Low Commissions</h2>
            <p>MirexRidge charges commissions to deliver professional execution, not hidden costs. Trade global markets with low, published rates that help you keep more of your performance.</p>
        </div>
        <div class="commission-grid">
            @foreach ($commissions as $commission)
                <article class="commission-card">
                    <div class="name">{{ $commission['name'] }}</div>
                    <div class="value numeric-font">{{ $commission['value'] }}</div>
                    <div class="note">{{ $commission['note'] }}</div>
                </article>
            @endforeach
        </div>
        <p style="font-size:13px;color:#777;margin-top:18px;line-height:1.6">Exchange, clearing, and regulatory fees may apply. Minimum order fees apply to certain plans and products. Rates vary by market, currency, and eligibility.</p>
    </div>
</section>

<section class="price-section alt">
    <div class="container">
        <div class="price-head center">
            <div class="price-eyebrow">Choose Your Pricing Plan</div>
            <h2>Pricing for Any Trading Style</h2>
            <p>Choose your plan during account setup. Flexible pricing tailored to your trading style, volume, and frequency.</p>
        </div>
        <div class="plan-cards">
            <article class="plan-card">
                <span class="plan-badge">MirexRidge LITE</span>
                <h3>LITE</h3>
                <p class="plan-sub">Designed for occasional traders and retail investors.</p>
                <div class="plan-rate numeric-font">$0.00</div>
                <div class="plan-rate-label">US listed stocks and ETFs</div>
                <div class="plan-metrics">
                    <div class="metric-box"><div class="k">Cash Interest</div><div class="v numeric-font">Up to 2.38%</div></div>
                    <div class="metric-box"><div class="k">Margin Rates</div><div class="v numeric-font">From 6.38%</div></div>
                </div>
                <ul class="plan-list">
                    <li>No minimums per order</li>
                    <li>No inactivity fees or account minimums</li>
                    <li>Simplified trading experience</li>
                    <li>Complimentary US stock market data</li>
                    <li>Fixed income and mutual funds at low, transparent rates</li>
                </ul>
                <div class="actions">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                </div>
            </article>
            <article class="plan-card featured">
                <span class="plan-badge">MirexRidge PRO</span>
                <h3>PRO</h3>
                <p class="plan-sub">Designed for active traders who want advanced execution and better cash and margin rates.</p>
                <div class="plan-rate numeric-font">$0.005</div>
                <div class="plan-rate-label">per share on US stocks and ETFs</div>
                <div class="plan-metrics">
                    <div class="metric-box"><div class="k">Cash Interest</div><div class="v numeric-font">Up to 3.38%</div></div>
                    <div class="metric-box"><div class="k">Margin Rates</div><div class="v numeric-font">From 4.38%</div></div>
                </div>
                <ul class="plan-list">
                    <li>Fixed or Tiered commission structures</li>
                    <li>Enhanced price execution with smart routing</li>
                    <li>Extra protection on uninvested cash</li>
                    <li>Access to Pro Terminal and advanced tools</li>
                    <li>No inactivity fees or account minimums</li>
                </ul>
                <div class="actions">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                    <a class="btn btn-outline" href="{{ route('page.show', 'platforms') }}">Explore Platforms</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="price-section">
    <div class="container">
        <div class="price-head">
            <div class="price-eyebrow">More Than Low Commissions</div>
            <h2>Value Built Into Every Trade</h2>
            <p>Transparent pricing is only part of the picture. Execution quality, cash yield, and borrowing costs all contribute to stronger long-term performance.</p>
        </div>
        <div class="value-grid">
            <article class="value-card">
                <h3>Smart Order Routing</h3>
                <p>Our routing technology searches for available prices across venues at the time of execution, helping you pursue better fills beyond the headline commission.</p>
                <a href="{{ route('page.show', 'products') }}">Explore Order Tools</a>
            </article>
            <article class="value-card">
                <h3>Interest on Uninvested Cash</h3>
                <p>Put idle cash to work automatically with interest up to USD 2.38% on LITE and up to USD 3.38% on PRO.</p>
                <a href="#compare-plans">Compare Cash Rates</a>
            </article>
            <article class="value-card">
                <h3>Lower Margin Rates</h3>
                <p>Borrow efficiently with margin rates as low as USD 6.38% on LITE and USD 4.38% on PRO for eligible balances.</p>
                <a href="#compare-plans">Compare Margin Rates</a>
            </article>
            <article class="value-card">
                <h3>Security and Risk Controls</h3>
                <p>Trade with confidence knowing your account is supported by automated risk controls and strong client asset protections.</p>
                <a href="{{ route('page.show', 'why-mirexridge') }}">Learn About Our Safeguards</a>
            </article>
        </div>
    </div>
</section>

<section class="price-section alt" id="compare-plans">
    <div class="container">
        <div class="price-head">
            <div class="price-eyebrow">Plan Comparison</div>
            <h2>Which Plan Is Best for You?</h2>
            <p>Compare commissions, account fees, cash and margin rates, and platform features side by side.</p>
        </div>
        <div class="compare-table-wrap">
            <table class="compare-table">
                <thead>
                    <tr><th>Features</th><th>MirexRidge LITE</th><th>MirexRidge PRO</th></tr>
                </thead>
                @foreach ($planComparison as $group)
                    <tbody>
                        <tr class="group-row"><th colspan="3">{{ $group['section'] }}</th></tr>
                        @foreach ($group['rows'] as $row)
                            <tr><th>{{ $row[0] }}</th><td>{{ $row[1] }}</td><td>{{ $row[2] }}</td></tr>
                        @endforeach
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>
</section>

<section class="price-section">
    <div class="container">
        <div class="price-head">
            <div class="price-eyebrow">Frequently Asked Questions</div>
            <h2>Pricing Questions, Answered</h2>
        </div>
        @foreach ($faqs as $faq)
            <details class="faq" @if ($loop->first) open @endif>
                <summary>{{ $faq[0] }}</summary>
                <p>{{ $faq[1] }}</p>
            </details>
        @endforeach
    </div>
</section>

<section class="final-cta">
    <div class="container">
        <h2>Start Trading With Transparent Pricing</h2>
        <div class="actions" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('login') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Log In</a>
        </div>
    </div>
</section>

<section class="disclosure">
    <div class="container">
        *Complimentary real-time US stock and ETF market data is non-consolidated and subject to exchange and program rules. Rates are illustrative and may change based on account type, jurisdiction, currency, volume, or eligibility. Low commissions do not eliminate the risks of trading; all investments involve risk, including possible loss of principal. Margin trading is only for experienced investors with high risk tolerance and may result in losses exceeding your initial investment. Exchange, clearing, regulatory, and third-party fees may apply.
    </div>
</section>
@endsection
