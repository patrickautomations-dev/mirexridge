@extends('layouts.site', ['title' => 'Why MirexBroker | MirexBroker'])

@section('content')
<style>
    .why-hero{background:linear-gradient(90deg,rgba(255,255,255,.82) 0%,rgba(255,255,255,.52) 58%,rgba(255,255,255,.16) 100%),url('{{ asset('images/why-mirexridge/bg-globe.jpg') }}') center/cover no-repeat;border-bottom:1px solid #e6e6e6;padding:72px 0 56px}
    .why-hero-grid{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:40px;align-items:end}
    .why-kicker{display:flex;align-items:center;gap:10px;font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:#666;margin-bottom:16px}
    .why-kicker .dot{width:10px;height:10px;background:var(--red);border-radius:2px;display:inline-block}
    .why-hero h1{font-size:60px;line-height:1.02;letter-spacing:-1.8px;font-weight:800;margin-bottom:20px;color:#111;max-width:860px}
    .why-hero .lead{font-size:22px;color:#444;max-width:760px;line-height:1.65}
    .why-hero .actions{margin-top:32px;display:flex;gap:14px;align-items:center;flex-wrap:wrap}
    .why-note{margin-top:18px;font-size:13px;color:#777;max-width:720px;line-height:1.7}
    .why-metrics{background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.04)}
    .why-metrics h3{font-size:14px;text-transform:uppercase;letter-spacing:1px;color:#666;margin-bottom:18px}
    .metric{padding:18px 0;border-top:1px solid #ececec}
    .metric:first-of-type{border-top:0;padding-top:0}
    .metric-value{font-size:34px;line-height:1.1;font-weight:800;color:#111;letter-spacing:-1px}
    .metric-value span{color:var(--red)}
    .metric-label{margin-top:6px;font-size:15px;color:#555;line-height:1.6}
    .why-section{padding:72px 0;border-bottom:1px solid #e8e8e8}
    .why-section.alt{background:#f7f7f7}
    .why-section.bg-globe{background:linear-gradient(180deg,rgba(247,247,247,.35),rgba(247,247,247,.25)),url('{{ asset('images/why-mirexridge/bg-globe.jpg') }}') center/cover no-repeat}
    .why-section.bg-education{background:linear-gradient(180deg,rgba(247,247,247,.35),rgba(247,247,247,.25)),url('{{ asset('images/why-mirexridge/bg-education.jpg') }}') center/cover no-repeat}
    .why-section.dark{background:linear-gradient(90deg,rgba(10,14,20,.72) 0%,rgba(10,14,20,.38) 100%),url('{{ asset('images/why-mirexridge/bg-execution.jpg') }}') center/cover no-repeat;color:#fff;border-bottom:0}
    .section-head{max-width:820px;margin-bottom:36px}
    .why-section.bg-globe .section-head,.why-section.bg-education .section-head{background:rgba(255,255,255,.88);border:1px solid rgba(255,255,255,.7);border-radius:12px;padding:28px 32px;backdrop-filter:blur(6px)}
    .section-head.center{text-align:center;margin-left:auto;margin-right:auto}
    .section-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:14px}
    .why-section.dark .section-eyebrow{color:#ff6b73}
    .section-head h2{font-size:44px;line-height:1.1;letter-spacing:-1.2px;font-weight:800;color:#111;margin-bottom:16px}
    .why-section.dark .section-head h2{color:#fff}
    .section-head p{font-size:20px;line-height:1.7;color:#4d4d4d}
    .why-section.dark .section-head p{color:#c9d2dc}
    .cards-3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
    .cards-2{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
    .feature-card{background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:28px}
    .why-section.dark .feature-card{background:rgba(10,14,20,.7);border-color:rgba(255,255,255,.18);backdrop-filter:blur(4px)}
    .feature-card h3{font-size:24px;line-height:1.2;color:#111;margin-bottom:12px;letter-spacing:-.4px}
    .why-section.dark .feature-card h3{color:#fff}
    .feature-card p,.feature-card li{font-size:16px;line-height:1.75;color:#4f4f4f}
    .why-section.dark .feature-card p,.why-section.dark .feature-card li{color:#c9d2dc}
    .feature-card ul{padding-left:20px;margin-top:8px}
    .feature-icon{width:44px;height:44px;border-radius:10px;background:#fdebec;color:var(--red);display:flex;align-items:center;justify-content:center;margin-bottom:18px;font-weight:800;font-size:18px}
    .split{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:40px;align-items:start}
    .check-list{list-style:none;padding:0;display:grid;gap:14px}
    .check-list li{position:relative;padding-left:28px;font-size:17px;line-height:1.7;color:#444}
    .check-list li:before{content:"";position:absolute;left:0;top:.55em;width:10px;height:10px;border-radius:2px;background:var(--red)}
    .why-section.dark .check-list li{color:#d7dfe7}
    .stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:28px}
    .stat{padding:22px 0;border-top:1px solid rgba(255,255,255,.16)}
    .stat-num{font-size:34px;font-weight:800;letter-spacing:-1px;color:#fff}
    .stat-label{margin-top:8px;font-size:15px;line-height:1.65;color:#c9d2dc}
    .price-card{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:32px}
    .price-card.featured{border-color:#f1b5b8;box-shadow:0 14px 34px rgba(209,17,28,.08)}
    .price-tag{display:inline-block;padding:6px 10px;border-radius:999px;background:#fdebec;color:var(--red);font-size:12px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;margin-bottom:16px}
    .price-card h3{font-size:30px;color:#111;margin-bottom:10px;letter-spacing:-.8px}
    .price-card p{font-size:17px;color:#555;line-height:1.75;margin-bottom:18px}
    .market-chips{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
    .market-chip{padding:12px 18px;border-radius:999px;background:#fff;border:1px solid #ddd;font-size:15px;font-weight:700;color:#333}
    .platform-columns{display:grid;grid-template-columns:repeat(2,1fr);gap:24px}
    .platform-box{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:30px}
    .platform-box h3{font-size:26px;color:#111;margin-bottom:10px;letter-spacing:-.5px}
    .platform-box p{font-size:16px;color:#555;line-height:1.75;margin-bottom:18px}
    .platform-list{list-style:none;padding:0;display:grid;gap:10px}
    .platform-list li{font-size:16px;color:#222;font-weight:600;padding-left:18px;position:relative}
    .platform-list li:before{content:"›";position:absolute;left:0;color:var(--red);font-size:20px;line-height:1}
    .faq-list{display:grid;gap:14px;max-width:980px}
    .faq-item{background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:0}
    .faq-item summary{padding:20px 24px;font-size:18px;font-weight:700;color:#111;cursor:pointer;list-style:none;position:relative;padding-right:48px}
    .faq-item summary::-webkit-details-marker{display:none}
    .faq-item summary:after{content:"+";position:absolute;right:22px;top:18px;font-size:24px;color:var(--red);line-height:1}
    .faq-item[open] summary:after{content:"–"}
    .faq-item p{padding:0 24px 22px;font-size:16px;line-height:1.75;color:#555}
    .cta-band{padding:72px 0;background:#fff}
    .cta-band.bg-execution{background:linear-gradient(180deg,rgba(255,255,255,.42),rgba(255,255,255,.32)),url('{{ asset('images/why-mirexridge/bg-execution.jpg') }}') center/cover no-repeat;border-top:1px solid #e5e5e5}
    .cta-band-inner{display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;background:rgba(255,255,255,.86);border:1px solid rgba(255,255,255,.75);border-radius:12px;padding:28px 32px;backdrop-filter:blur(6px)}
    .cta-band h2{font-size:40px;line-height:1.1;letter-spacing:-1px;color:#111;margin-bottom:10px}
    .cta-band p{font-size:19px;color:#555;max-width:700px;line-height:1.7}
    @media(max-width:1000px){.why-hero-grid,.split,.platform-columns,.cards-2{grid-template-columns:1fr}.cards-3{grid-template-columns:1fr}.stat-grid{grid-template-columns:repeat(2,1fr)}.why-hero h1{font-size:46px}.section-head h2{font-size:36px}}
    @media(max-width:700px){.why-hero{padding:48px 0 40px}.why-section{padding:52px 0}.why-hero h1{font-size:40px}.why-hero .lead,.section-head p{font-size:18px}.stat-grid{grid-template-columns:1fr}.cta-band h2{font-size:32px}}
</style>

<section class="why-hero">
    <div class="container">
        <div class="why-hero-grid">
            <div>
                <div class="why-kicker"><span class="dot"></span> Why MirexBroker</div>
                <h1>Smarter Execution. Lower Costs. Returns That Compound.</h1>
                <p class="lead">Lower trading costs, powerful tools, advanced execution, and global market access, designed to help more of your returns stay invested and grow over time.</p>
                <div class="actions">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                    <a class="btn btn-outline" href="{{ route('page.show', 'pricing') }}">View Pricing</a>
                </div>
                <p class="why-note">Products, pricing, and market access may vary by account type, location, and eligibility.</p>
            </div>
            <aside class="why-metrics" aria-label="MirexBroker highlights">
                <h3>Built for long-term performance</h3>
                <div class="metric">
                    <div class="metric-value">Low <span>costs</span></div>
                    <div class="metric-label">Transparent pricing designed to keep more of your returns working for you.</div>
                </div>
                <div class="metric">
                    <div class="metric-value">Global <span>access</span></div>
                    <div class="metric-label">Trade and invest across major markets and asset classes from one account.</div>
                </div>
                <div class="metric">
                    <div class="metric-value">Pro <span>tools</span></div>
                    <div class="metric-label">Powerful platforms and insights that scale from first trade to advanced strategies.</div>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Smarter tools</div>
            <h2>AI-Powered Tools. Better Decisions.</h2>
            <p>Use modern research and portfolio tools to find opportunities faster, understand risk, and act with confidence across global markets.</p>
        </div>
        <div class="cards-3">
            <div class="feature-card">
                <div class="feature-icon">AI</div>
                <h3>AI Integration</h3>
                <p>Connect supported AI workflows to help research investments, summarize market information, and prepare trade ideas you can review before taking action.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">S</div>
                <h3>Smart Screeners</h3>
                <p>Describe what you want to find, from growth stocks to income opportunities, and surface ideas that match your strategy and risk profile.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">?</div>
                <h3>Ask MirexBroker</h3>
                <p>Get clear answers about your account, portfolio activity, and platform tools so you can spend less time searching and more time making informed decisions.</p>
            </div>
        </div>
    </div>
</section>

<section class="why-section alt">
    <div class="container">
        <div class="split">
            <div>
                <div class="section-head">
                    <div class="section-eyebrow">True value</div>
                    <h2>The Real Cost of Trading Is Not Just Commissions</h2>
                    <p>Many brokers promote “free trades” while recovering costs elsewhere. MirexBroker focuses on the full economics of trading, not just the headline price.</p>
                </div>
            </div>
            <div class="feature-card">
                <ul class="check-list">
                    <li>Low commissions on trades, with simple pricing options.</li>
                    <li>Competitive financing and margin options for eligible clients.</li>
                    <li>Opportunities to earn on eligible uninvested cash.</li>
                    <li>Quality execution designed to help protect your returns.</li>
                    <li>Transparent currency conversion and funding workflows.</li>
                    <li>No unnecessary platform complexity or hidden surprises.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Built for serious investors</div>
            <h2>Why Investors Move Their Assets to MirexBroker</h2>
            <p>Investors switch platforms to improve outcomes, not because of marketing claims.</p>
        </div>
        <div class="cards-2">
            <div class="feature-card">
                <h3>Why clients choose MirexBroker</h3>
                <ul class="check-list">
                    <li>Lower trading and financing costs that can compound over time.</li>
                    <li>Direct access to global markets from one platform.</li>
                    <li>Professional execution with transparent pricing.</li>
                    <li>Tools that scale as strategies become more complex.</li>
                </ul>
            </div>
            <div class="feature-card">
                <h3>Switch without disruption</h3>
                <ul class="check-list">
                    <li>Open and fund your account with a guided digital process.</li>
                    <li>Manage cash, positions, and activity in one place.</li>
                    <li>Use familiar workflows across web and mobile experiences.</li>
                    <li>Get support when you need help with accounts, funding, or trading.</li>
                </ul>
                <div class="actions" style="margin-top:24px;display:flex;gap:14px;flex-wrap:wrap;">
                    <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                    <a class="btn btn-outline" href="{{ route('page.show', 'support') }}">Get Support</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="why-section dark">
    <div class="container">
        <div class="split">
            <div>
                <div class="section-head" style="margin-bottom:0;">
                    <div class="section-eyebrow">Execution quality</div>
                    <h2>Keep More in Your Portfolio with Smarter Execution</h2>
                    <p>Execution quality directly impacts what you keep after every trade. MirexBroker is built to help you access efficient pricing and transparent order handling across markets.</p>
                </div>
            </div>
            <div>
                <ul class="check-list">
                    <li>Built for speed, clarity, and control across market conditions.</li>
                    <li>Designed to support both active traders and long-term investors.</li>
                    <li>Clear reporting so you can understand performance and activity.</li>
                    <li>One platform for funding, trading, monitoring, and management.</li>
                </ul>
            </div>
        </div>
        <div class="stat-grid">
            <div class="stat">
                <div class="stat-num">Global</div>
                <div class="stat-label">Market access across major asset classes.</div>
            </div>
            <div class="stat">
                <div class="stat-num">Secure</div>
                <div class="stat-label">Account protections and controls built into the platform.</div>
            </div>
            <div class="stat">
                <div class="stat-num">Transparent</div>
                <div class="stat-label">Pricing and reporting designed for confidence.</div>
            </div>
            <div class="stat">
                <div class="stat-num">Powerful</div>
                <div class="stat-label">Tools for simple investing and advanced trading.</div>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Pricing</div>
            <h2>Choose the Pricing That Fits How You Trade</h2>
            <p>Clear pricing with no hidden costs. Pick the approach that matches your style.</p>
        </div>
        <div class="cards-2">
            <div class="price-card">
                <div class="price-tag">For occasional investors</div>
                <h3>MirexBroker Core</h3>
                <p>Simple, streamlined pricing for investors who want straightforward access to markets and long-term portfolio growth.</p>
                <ul class="check-list">
                    <li>Easy account setup and funding.</li>
                    <li>Simple tools for everyday investing.</li>
                    <li>Clear pricing for straightforward strategies.</li>
                </ul>
            </div>
            <div class="price-card featured">
                <div class="price-tag">For active traders</div>
                <h3>MirexBroker Pro</h3>
                <p>Built for active and advanced traders who need deeper tools, tighter control, and professional-grade workflows.</p>
                <ul class="check-list">
                    <li>Advanced trading tools and order workflows.</li>
                    <li>Professional reporting and portfolio visibility.</li>
                    <li>Designed for active, multi-asset strategies.</li>
                </ul>
            </div>
        </div>
        <div class="actions" style="margin-top:28px;display:flex;gap:14px;flex-wrap:wrap;">
            <a class="btn btn-primary" href="{{ route('page.show', 'pricing') }}">See Pricing Details</a>
            <a class="btn btn-outline" href="{{ route('register') }}">Open Account</a>
        </div>
    </div>
</section>

<section class="why-section alt bg-globe">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Global markets</div>
            <h2>Invest Worldwide With One Platform</h2>
            <p>Access opportunities beyond a single market. MirexBroker brings global products, funding, and portfolio management into one experience.</p>
        </div>
        <div class="market-chips" aria-label="Available products">
            <span class="market-chip">Stocks</span>
            <span class="market-chip">ETFs</span>
            <span class="market-chip">Options</span>
            <span class="market-chip">Futures</span>
            <span class="market-chip">Bonds</span>
            <span class="market-chip">Currencies</span>
            <span class="market-chip">Mutual Funds</span>
            <span class="market-chip">Metals</span>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Platforms</div>
            <h2>Platforms That Scale With Your Strategy</h2>
            <p>Start simple. Move to advanced strategies as your needs grow.</p>
        </div>
        <div class="platform-columns">
            <div class="platform-box">
                <h3>For new and occasional investors</h3>
                <p>Simple portfolio tools and a clean experience across web and mobile.</p>
                <ul class="platform-list">
                    <li>Client Portal</li>
                    <li>MirexBroker Mobile</li>
                    <li>Simple account management</li>
                </ul>
            </div>
            <div class="platform-box">
                <h3>For experienced and advanced traders</h3>
                <p>Advanced workflows, deeper market insight, and tools built for active strategies.</p>
                <ul class="platform-list">
                    <li>Advanced charting and screeners</li>
                    <li>Options and multi-asset tools</li>
                    <li>Professional trading workflows</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="why-section alt bg-education">
    <div class="container">
        <div class="split">
            <div>
                <div class="section-head" style="margin-bottom:0;">
                    <div class="section-eyebrow">Education</div>
                    <h2>Level Up With MirexBroker Education</h2>
                    <p>Education designed for real-world investing, from first steps to advanced market concepts.</p>
                </div>
            </div>
            <div class="feature-card">
                <ul class="check-list">
                    <li>Courses for beginner, intermediate, and advanced levels.</li>
                    <li>Platform guides and practical walkthroughs.</li>
                    <li>Market commentary and trading concepts.</li>
                    <li>Resources that help you trade with confidence.</li>
                </ul>
                <div style="margin-top:24px;">
                    <a class="btn btn-outline" href="{{ route('page.show', 'education') }}">Explore Education</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">Trust and security</div>
            <h2>Security You Can Trust</h2>
            <p>Built for scale, transparency, and long-term stability.</p>
        </div>
        <div class="cards-3">
            <div class="feature-card">
                <h3>Account protection</h3>
                <p>Security practices and account controls are designed to help protect your information and activity.</p>
            </div>
            <div class="feature-card">
                <h3>Transparent operations</h3>
                <p>Clear reporting, activity history, and account visibility help you stay informed at every step.</p>
            </div>
            <div class="feature-card">
                <h3>Reliable support</h3>
                <p>Get help with funding, platform questions, and account access when you need it.</p>
            </div>
        </div>
    </div>
</section>

<section class="why-section alt">
    <div class="container">
        <div class="section-head">
            <div class="section-eyebrow">FAQ</div>
            <h2>Frequently Asked Questions</h2>
            <p>Common questions about trading and investing with MirexBroker.</p>
        </div>
        <div class="faq-list">
            <details class="faq-item">
                <summary>Why choose MirexBroker over other brokers?</summary>
                <p>MirexBroker combines transparent pricing, global market access, and powerful trading technology in one platform. It is built for both long-term investors and active traders who want efficiency and control.</p>
            </details>
            <details class="faq-item">
                <summary>Is MirexBroker suitable for beginners and experienced investors?</summary>
                <p>Yes. MirexBroker supports simple investing workflows for beginners while also offering advanced tools, reporting, and multi-asset capabilities for experienced traders.</p>
            </details>
            <details class="faq-item">
                <summary>Can I manage my investments in one place?</summary>
                <p>Yes. MirexBroker brings account funding, trading, portfolio monitoring, and transaction history into one integrated experience.</p>
            </details>
            <details class="faq-item">
                <summary>What products can I trade with MirexBroker?</summary>
                <p>MirexBroker provides access to major asset classes including stocks, ETFs, options, futures, bonds, currencies, mutual funds, and metals, subject to eligibility and market availability.</p>
            </details>
            <details class="faq-item">
                <summary>How do I get started?</summary>
                <p>Create an account, complete your profile, fund your wallet, and start exploring markets and tools from your MirexBroker dashboard.</p>
            </details>
        </div>
    </div>
</section>

<section class="cta-band bg-execution">
    <div class="container">
        <div class="cta-band-inner">
            <div>
                <h2>Get Started</h2>
                <p>Trade with a platform built for investors who look beyond headlines and focus on long-term value.</p>
            </div>
            <div class="actions" style="display:flex;gap:14px;flex-wrap:wrap;">
                <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
                <a class="btn btn-outline" href="{{ route('login') }}">Log In</a>
            </div>
        </div>
    </div>
</section>
@endsection
