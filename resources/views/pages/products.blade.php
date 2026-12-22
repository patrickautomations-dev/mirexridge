@extends('layouts.site', ['title' => 'Stock Trading | MirexRidge Products'])

@section('content')
<style>
    .product-hero{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.88) 0%,rgba(10,14,20,.62) 60%,rgba(10,14,20,.36) 100%),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;padding:72px 0 0;overflow:hidden}
    .product-hero .eyebrow{color:#ffb3b6}
    .product-hero h1{color:#fff;font-size:58px;line-height:1.05;letter-spacing:-1.6px;margin-bottom:18px;max-width:900px}
    .product-hero .lead{color:#d7dfe7;font-size:21px;line-height:1.6;max-width:780px}
    .product-hero .actions{margin:30px 0 44px;display:flex;gap:14px;flex-wrap:wrap}
    .product-tabs{display:flex;gap:6px;overflow-x:auto;border-top:1px solid rgba(255,255,255,.16);padding-top:18px}
    .product-tab{white-space:nowrap;padding:10px 16px;border-radius:6px;font-size:14px;font-weight:700;color:#d7dfe7;background:rgba(255,255,255,.06)}
    .product-tab.active,.product-tab:hover{background:var(--red);color:#fff}
    .prod-section{padding:72px 0;border-bottom:1px solid #e8e8e8}
    .prod-section.alt{background:#f7f7f7}
    .prod-section.dark{background:linear-gradient(90deg,rgba(10,14,20,.9),rgba(10,14,20,.78)),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;border-bottom:0}
    .prod-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:14px}
    .prod-section.dark .prod-eyebrow{color:#ff6b73}
    .prod-head{max-width:840px;margin-bottom:36px}
    .prod-head.center{text-align:center;margin-left:auto;margin-right:auto}
    .prod-head h2{font-size:44px;line-height:1.1;letter-spacing:-1.2px;font-weight:800;color:#111;margin-bottom:16px}
    .prod-section.dark .prod-head h2{color:#fff}
    .prod-head p{font-size:20px;line-height:1.7;color:#4d4d4d}
    .prod-section.dark .prod-head p{color:#c9d2dc}
    .advantage-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px 40px}
    .advantage-item{display:flex;align-items:flex-start;gap:12px;font-size:17px;line-height:1.65;color:#333}
    .advantage-item:before{content:"";flex:0 0 10px;width:10px;height:10px;margin-top:.5em;background:var(--red);border-radius:2px}
    .plans{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
    .plan-card{background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:32px}
    .plan-card.featured{border-color:#f1b5b8;box-shadow:0 16px 38px rgba(209,17,28,.08)}
    .plan-badge{display:inline-block;padding:6px 12px;border-radius:999px;background:#fdebec;color:var(--red);font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;margin-bottom:14px}
    .plan-card h3{font-size:30px;color:#111;letter-spacing:-.8px;margin-bottom:8px}
    .plan-sub{font-size:15px;color:#666;margin-bottom:24px}
    .plan-row{padding:16px 0;border-top:1px solid #eee}
    .plan-row:first-of-type{border-top:0;padding-top:0}
    .plan-row-label{font-size:13px;font-weight:800;color:#666;text-transform:uppercase;letter-spacing:.6px;margin-bottom:6px}
    .plan-row-value{font-size:21px;font-weight:800;color:#111;letter-spacing:-.4px}
    .plan-row ul{list-style:none;padding:0;display:grid;gap:8px}
    .plan-row li{font-size:15px;line-height:1.6;color:#444;position:relative;padding-left:20px}
    .plan-row li:before{content:"✓";position:absolute;left:0;color:var(--red);font-weight:800}
    .compare-wrap{margin-top:26px}
    .compare-toggle{cursor:pointer;padding:16px 24px;background:#fff;border:1px solid #e5e5e5;border-radius:8px;font-size:17px;font-weight:700;color:#111;list-style:none;display:flex;align-items:center;justify-content:space-between}
    .compare-toggle::-webkit-details-marker{display:none}
    .compare-toggle:after{content:"+";color:var(--red);font-size:24px;line-height:1}
    .compare-wrap[open] .compare-toggle:after{content:"–"}
    .compare-table-wrap{overflow-x:auto;margin-top:14px;background:#fff;border:1px solid #e5e5e5;border-radius:8px}
    .compare-table{width:100%;min-width:720px;border-collapse:collapse;font-size:15px}
    .compare-table th,.compare-table td{padding:14px 20px;text-align:left;border-bottom:1px solid #eee;color:#333}
    .compare-table thead th{background:#12161d;color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.7px}
    .compare-table tbody th{font-weight:700;color:#111;width:34%}
    .split-media{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:44px;align-items:center}
    .split-media.reverse .media{order:2}
    .media{background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:18px;box-shadow:0 14px 36px rgba(0,0,0,.06)}
    .media img{width:100%;height:auto;border-radius:8px}
    .feature-list{list-style:none;padding:0;display:grid;gap:20px}
    .feature-list li{padding-left:20px;position:relative}
    .feature-list li:before{content:"";position:absolute;left:0;top:.55em;width:9px;height:9px;background:var(--red);border-radius:2px}
    .feature-list h3{font-size:21px;color:#111;margin-bottom:6px;letter-spacing:-.3px}
    .feature-list p{font-size:16px;line-height:1.7;color:#555}
    .feature-list a{color:var(--red);font-weight:700;font-size:15px;display:inline-block;margin-top:6px;text-decoration:underline}
    .fraction-table{width:100%;border-collapse:collapse;margin-top:22px;background:#fff;border:1px solid #e5e5e5;border-radius:8px;overflow:hidden;font-size:15px}
    .fraction-table th,.fraction-table td{padding:14px 18px;border-bottom:1px solid #eee;text-align:left}
    .fraction-table thead th{background:#12161d;color:#fff;font-size:12px;text-transform:uppercase;letter-spacing:.7px}
    .fraction-note{margin-top:10px;font-size:13px;color:#777;line-height:1.6}
    .edu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
    .edu-card{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:28px}
    .edu-card h3{font-size:22px;color:#111;margin-bottom:10px}
    .edu-card p{font-size:16px;line-height:1.7;color:#555;margin-bottom:14px}
    .edu-card a{color:var(--red);font-weight:700;text-decoration:underline}
    .final-cta{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.9),rgba(10,14,20,.65)),url('{{ asset('images/products/stocks-team.jpg') }}') center/cover no-repeat;color:#fff;padding:76px 0;text-align:center}
    .final-cta h2{font-size:40px;color:#fff;letter-spacing:-1px;margin-bottom:22px}
    .disclosure{padding:28px 0;background:#f2f2f2;font-size:12px;line-height:1.7;color:#666}
    @media(max-width:1000px){.advantage-grid,.plans,.split-media,.edu-grid{grid-template-columns:1fr}.split-media.reverse .media{order:0}.product-hero h1{font-size:44px}.prod-head h2{font-size:36px}}
    @media(max-width:700px){.product-hero{padding:48px 0 0}.product-hero h1{font-size:36px}.prod-section{padding:52px 0}.final-cta h2{font-size:32px}}
</style>

<section class="product-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> Products</div>
        <h1>Trade Stocks Globally from a Single Screen</h1>
        <p class="lead">Access global stock markets, powerful trading tools, and transparent pricing from one MirexRidge account.</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('page.show', 'pricing') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">View Pricing</a>
        </div>
        <nav class="product-tabs" aria-label="Product categories">
            <a class="product-tab active" href="{{ route('page.show', 'products') }}">Stocks</a>
            <a class="product-tab" href="#" aria-disabled="true">ETFs</a>
            <a class="product-tab" href="#" aria-disabled="true">Options</a>
            <a class="product-tab" href="#" aria-disabled="true">Futures / FOPs</a>
            <a class="product-tab" href="#" aria-disabled="true">Event Contracts</a>
            <a class="product-tab" href="#" aria-disabled="true">Spot Currencies</a>
            <a class="product-tab" href="#" aria-disabled="true">US Spot Gold</a>
            <a class="product-tab" href="#" aria-disabled="true">Bonds</a>
            <a class="product-tab" href="#" aria-disabled="true">Mutual Funds</a>
            <a class="product-tab" href="#" aria-disabled="true">Hedge Funds</a>
        </nav>
    </div>
</section>

<section class="prod-section">
    <div class="container">
        <div class="prod-head">
            <div class="prod-eyebrow">The MirexRidge Advantage</div>
            <h2>Everything You Need to Trade Stocks With Confidence</h2>
            <p>Transparent pricing, broad market access, and professional tools built to help more of your returns stay invested.</p>
        </div>
        <div class="advantage-grid">
            <div class="advantage-item">Low, transparent commissions without unnecessary account or platform fees.</div>
            <div class="advantage-item">Trade stocks across global markets from one unified screen.</div>
            <div class="advantage-item">Competitive financing options for eligible margin accounts.</div>
            <div class="advantage-item">Professional platforms, mobile apps, order types, and research tools.</div>
            <div class="advantage-item">Transparent shortable inventory and availability tools.</div>
            <div class="advantage-item">Fractional shares let you invest regardless of share price.</div>
        </div>
    </div>
</section>

<section class="prod-section alt">
    <div class="container">
        <div class="prod-head center">
            <div class="prod-eyebrow">Choose Your Service Plan</div>
            <h2>Choose the Plan That Fits How You Trade</h2>
            <p>Compare plans and choose the best fit for your trading style. You can switch plans as your needs change.</p>
        </div>
        <div class="plans">
            <article class="plan-card">
                <div class="plan-badge">MirexRidge Core</div>
                <h3>Core</h3>
                <p class="plan-sub">Best for long-term investors and straightforward stock investing.</p>
                <div class="plan-row">
                    <div class="plan-row-label">US Exchange-Listed Stock Commissions</div>
                    <div class="plan-row-value">Commission-free</div>
                </div>
                <div class="plan-row">
                    <div class="plan-row-label">Trading Experience</div>
                    <ul>
                        <li>Simple account setup and funding</li>
                        <li>Access to web and mobile platforms</li>
                        <li>Clear, straightforward pricing</li>
                    </ul>
                </div>
                <div class="plan-row">
                    <div class="plan-row-label">Additional Benefits</div>
                    <ul>
                        <li>No minimums for general investment accounts</li>
                        <li>No inactivity fees</li>
                        <li>No added ticket or platform fees</li>
                    </ul>
                </div>
                <div class="actions" style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                </div>
            </article>
            <article class="plan-card featured">
                <div class="plan-badge">MirexRidge Pro</div>
                <h3>Pro</h3>
                <p class="plan-sub">Best for active and advanced traders who need deeper tools and control.</p>
                <div class="plan-row">
                    <div class="plan-row-label">US Exchange-Listed Stock Commissions</div>
                    <div class="plan-row-value">Low, transparent pricing</div>
                </div>
                <div class="plan-row">
                    <div class="plan-row-label">Trading Experience</div>
                    <ul>
                        <li>Full access to professional trading platforms</li>
                        <li>Advanced order types and execution tools</li>
                        <li>Deeper market research and analytics</li>
                    </ul>
                </div>
                <div class="plan-row">
                    <div class="plan-row-label">Additional Benefits</div>
                    <ul>
                        <li>Competitive financing and cash options</li>
                        <li>No inactivity fees</li>
                        <li>No added ticket or platform fees</li>
                    </ul>
                </div>
                <div class="actions" style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                    <a class="btn btn-outline" href="{{ route('page.show', 'pricing') }}">View Pricing</a>
                </div>
            </article>
        </div>
        <details class="compare-wrap">
            <summary class="compare-toggle">Which Plan is Best for You? Compare Features</summary>
            <div class="compare-table-wrap">
                <table class="compare-table">
                    <thead>
                        <tr><th>Features</th><th>MirexRidge Core</th><th>MirexRidge Pro</th></tr>
                    </thead>
                    <tbody>
                        <tr><th>US Stocks / ETFs</th><td>Commission-free</td><td>Low, transparent pricing</td></tr>
                        <tr><th>Options, Futures, Currencies &amp; Bonds</th><td>Simple pricing</td><td>Flexible pricing options</td></tr>
                        <tr><th>Minimum Balance</th><td>USD 0</td><td>USD 0</td></tr>
                        <tr><th>Maintenance Fee</th><td>USD 0</td><td>USD 0</td></tr>
                        <tr><th>Trading Platforms</th><td>Web &amp; Mobile</td><td>Web, Mobile &amp; Advanced Tools</td></tr>
                        <tr><th>Order Types &amp; Analytics</th><td>Core order tools</td><td>Advanced order types and analytics</td></tr>
                        <tr><th>Research &amp; Reporting</th><td>Standard reporting</td><td>Professional reporting and insights</td></tr>
                    </tbody>
                </table>
            </div>
        </details>
    </div>
</section>

<section class="prod-section">
    <div class="container">
        <div class="split-media">
            <div>
                <div class="prod-eyebrow">Powerful tools</div>
                <h2 style="font-size:42px;line-height:1.12;letter-spacing:-1px;color:#111;margin-bottom:16px">Professional Trading Platforms, Order Types, and Tools</h2>
                <p style="font-size:19px;line-height:1.7;color:#555;margin-bottom:24px">Powerful platforms and tools for managing your portfolio, available on desktop, mobile, and web.</p>
                <ul class="feature-list">
                    <li>
                        <h3>Platforms that scale with you</h3>
                        <p>Trade and monitor your portfolio from clean, responsive web and mobile experiences.</p>
                        <a href="{{ route('page.show', 'platforms') }}">See Our Trading Platforms</a>
                    </li>
                    <li>
                        <h3>Advanced order types</h3>
                        <p>From limit orders to more advanced execution workflows, place orders that match your strategy.</p>
                        <a href="{{ route('page.show', 'education') }}">Explore Order Guides</a>
                    </li>
                    <li>
                        <h3>Research and portfolio insights</h3>
                        <p>Use screeners, fundamentals, and portfolio reporting to stay informed and manage risk.</p>
                        <a href="{{ route('page.show', 'education') }}">Explore Trading Tools</a>
                    </li>
                </ul>
            </div>
            <div class="media"><img src="{{ asset('images/products/desktop-device.png') }}" alt="MirexRidge trading platform on a laptop"></div>
        </div>
    </div>
</section>

<section class="prod-section alt">
    <div class="container">
        <div class="split-media reverse">
            <div>
                <div class="prod-eyebrow">Short selling</div>
                <h2 style="font-size:42px;line-height:1.12;letter-spacing:-1px;color:#111;margin-bottom:16px">Transparent Shortable Inventory and Pricing</h2>
                <p style="font-size:19px;line-height:1.7;color:#555;margin-bottom:20px">Search for shortable securities and review availability and pricing directly from your account before placing an order.</p>
                <a class="btn btn-outline" href="{{ route('page.show', 'support') }}">Learn About Short Selling</a>
            </div>
            <div class="media"><img src="{{ asset('images/products/short-stock-search.png') }}" alt="Shortable stock search interface"></div>
        </div>
    </div>
</section>

<section class="prod-section">
    <div class="container">
        <div class="split-media">
            <div>
                <div class="prod-eyebrow">Fractional investing</div>
                <h2 style="font-size:42px;line-height:1.12;letter-spacing:-1px;color:#111;margin-bottom:16px">Fractional Shares Let You Invest Regardless of Share Price</h2>
                <p style="font-size:19px;line-height:1.7;color:#555">Buy or sell eligible stocks using fractional shares by choosing the amount you want to invest rather than the number of full shares.</p>
                <table class="fraction-table">
                    <thead>
                        <tr><th>Stock</th><th>Share Price</th><th>Amount Invested</th><th>Fractional Share %</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Company A</td><td>$500.00</td><td>$25</td><td>5.00%</td></tr>
                        <tr><td>Company B</td><td>$250.00</td><td>$25</td><td>10.00%</td></tr>
                        <tr><td>Company C</td><td>$1,000.00</td><td>$25</td><td>2.50%</td></tr>
                    </tbody>
                </table>
                <p class="fraction-note">Illustrative example only. Share prices are examples and are not recommendations. Fractional share availability depends on the security and account eligibility.</p>
            </div>
            <div class="media"><img src="{{ asset('images/products/about-stocks.jpg') }}" alt="Stocks market display"></div>
        </div>
    </div>
</section>

<section class="prod-section alt">
    <div class="container">
        <div class="split-media reverse">
            <div>
                <div class="prod-eyebrow">Fully paid shares</div>
                <h2 style="font-size:42px;line-height:1.12;letter-spacing:-1px;color:#111;margin-bottom:16px">Earn Extra Income on Your Fully Paid Shares</h2>
                <p style="font-size:19px;line-height:1.7;color:#555;margin-bottom:20px">Eligible fully paid shares may be lent to traders willing to pay a borrowing fee. You can still trade your shares while they are on loan, subject to program terms.</p>
                <a class="btn btn-outline" href="{{ route('page.show', 'support') }}">Learn More</a>
            </div>
            <div class="media"><img src="{{ asset('images/products/yield-enhancement.jpg') }}" alt="Share lending program overview"></div>
        </div>
    </div>
</section>

<section class="prod-section">
    <div class="container">
        <div class="prod-head">
            <div class="prod-eyebrow">Stock basics</div>
            <h2>What Are Stocks?</h2>
            <p>A stock represents ownership in a company. When you purchase a stock, you become a shareholder and own a small portion of the company issuing it, with a claim on its assets and earnings.</p>
        </div>
        <div class="plans">
            <article class="edu-card">
                <h3>How Do You Buy Stocks?</h3>
                <p>You can buy and sell stocks through an online brokerage account once your account is approved and funded. Orders are routed to stock exchanges and trading venues according to your order instructions.</p>
            </article>
            <article class="edu-card">
                <h3>Risks and Rewards</h3>
                <p>Stock prices can be volatile and may rise or fall significantly. Investing involves risk, including possible loss of principal, while long-term holders may benefit from capital appreciation and dividends.</p>
            </article>
        </div>
    </div>
</section>

<section class="prod-section alt">
    <div class="container">
        <div class="prod-head">
            <div class="prod-eyebrow">Learn more</div>
            <h2>MirexRidge Education and Resources for Stocks</h2>
            <p>Build your understanding of stock markets, order types, and portfolio management.</p>
        </div>
        <div class="edu-grid">
            <article class="edu-card">
                <h3>Trading Courses</h3>
                <p>Step-by-step lessons covering stock fundamentals, market structure, and platform basics.</p>
                <a href="{{ route('page.show', 'education') }}">View Courses</a>
            </article>
            <article class="edu-card">
                <h3>Market Commentary</h3>
                <p>Articles and insights on market trends, sectors, and global equity opportunities.</p>
                <a href="{{ route('page.show', 'education') }}">Explore Insights</a>
            </article>
            <article class="edu-card">
                <h3>Guides &amp; Support</h3>
                <p>Practical guides on funding, placing orders, and managing your account.</p>
                <a href="{{ route('page.show', 'support') }}">Visit Support</a>
            </article>
        </div>
    </div>
</section>

<section class="final-cta">
    <div class="container">
        <h2>Start Trading Stocks Like a Professional Today</h2>
        <div class="actions" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('login') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Log In</a>
        </div>
    </div>
</section>

<section class="disclosure">
    <div class="container">
        Products, pricing, financing rates, margin terms, fractional share availability, and share-lending programs vary by account type, jurisdiction, and eligibility. Stock investing involves risk, including the potential loss of principal. Illustrative examples are for educational purposes only and are not investment recommendations.
    </div>
</section>
@endsection
