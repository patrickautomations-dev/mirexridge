@extends('layouts.site', ['title' => 'Support for Individuals | MirexBroker'])

@section('content')
@php
$contactCards = [
    ['title' => 'Find Answers Fast', 'text' => 'Browse user guides, platform FAQs, and release notes.', 'icon' => 'support-FAQ.svg', 'href' => '#faqs', 'action' => 'Browse FAQs'],
    ['title' => 'Email', 'text' => 'Send a formal inquiry through your secure Message Center.', 'icon' => 'support-icon-message-center.svg', 'href' => '#contact', 'action' => 'Send a Message'],
    ['title' => 'Phone Support', 'text' => 'Speak with Client Services for account and security issues.', 'icon' => 'support-icon-phone-support.svg', 'href' => '#contact', 'action' => 'Contact Support'],
    ['title' => 'Chat Room', 'text' => 'Chat with a live representative using the site chat widget.', 'icon' => 'support-icon-chat-room.svg', 'href' => '#contact', 'action' => 'Start a Chat'],
    ['title' => 'Send Documents', 'text' => 'Upload or mail documents securely to our support team.', 'icon' => 'support-icon-send-documents.svg', 'href' => '#contact', 'action' => 'Upload Documents'],
    ['title' => 'Report a Problem', 'text' => 'Report a software bug or an issue with your experience.', 'icon' => 'support-icon-report-problem.svg', 'href' => '#contact', 'action' => 'Report an Issue'],
    ['title' => 'Features Poll', 'text' => 'Request or vote for new platform features and tools.', 'icon' => 'support-icon-features-poll.svg', 'href' => '#contact', 'action' => 'Share Feedback'],
    ['title' => 'Contract Search', 'text' => 'Look up available products and trading symbols.', 'icon' => 'support-icon-contract-search.svg', 'href' => route('page.show', 'products'), 'action' => 'Explore Products'],
];
$infoTools = [
    ['title' => 'User Guides', 'text' => 'Step-by-step instructions for accounts, trading, and platforms.', 'icon' => 'support-UG.svg', 'href' => '#faqs'],
    ['title' => 'Platform FAQs', 'text' => 'Answers to common platform, order, and account questions.', 'icon' => 'support-FAQ.svg', 'href' => '#faqs'],
    ['title' => 'Release Notes', 'text' => 'Learn about recent improvements and new capabilities.', 'icon' => 'support-RN.svg', 'href' => '#welcome-center'],
    ['title' => 'Fund Your Account', 'text' => 'Funding methods, bank wire instructions, and deposit help.', 'icon' => 'support-FAQ.svg', 'href' => route('deposit')],
    ['title' => 'Tax Information', 'text' => 'Tax forms, reporting, and account documents.', 'icon' => 'support-UG.svg', 'href' => '#faqs'],
    ['title' => 'Secure Document Upload', 'text' => 'Submit verification documents through your account.', 'icon' => 'support-icon-send-documents.svg', 'href' => '#contact'],
];
$faqs = [
    ['What is T+1 settlement?', 'T+1 settlement means stock trades settle one business day after the trade date, with cash and securities delivered on the next business day.'],
    ['Where can I find my tax forms?', 'Tax forms and account statements are available in your secure account portal once they are issued for the applicable tax year.'],
    ['How do I transfer funds to MirexBroker?', 'Sign in and open the Deposit page to review available funding methods and submit a deposit request.'],
    ['How do I change my password?', 'Sign in and open Settings / Reset Password to update your password using your current password for verification.'],
    ['How do I transfer funds out of MirexBroker?', 'Sign in, confirm your password, and submit a withdrawal request with your preferred payout method and wallet or bank details.'],
    ['Is there a minimum deposit required?', 'MirexBroker LITE and PRO accounts have USD 0 minimum balance and no account maintenance fee. Payment processing minimums may apply per funding method.'],
    ['How do I update my address?', 'Update your contact details from your account profile. Identity verification may be required for certain address changes.'],
    ['How do I convert currency?', 'Eligible accounts can hold and convert between supported currencies from the account portal, subject to available balances and conversion rates.'],
    ['Why am I paying interest?', 'Interest may be charged on margin balances or other borrowed funds. Review your account activity and pricing plan for the applicable rate.'],
    ['What is Pattern Day Trader (PDT)?', 'PDT is a regulatory designation for accounts that execute four or more day trades within five business days, subject to equity requirements.'],
    ['What are my routing details?', 'Deposit and transfer routing details are displayed in the funding section of your account portal after you select a funding method.'],
    ['Does MirexBroker charge an activity fee?', 'MirexBroker LITE and PRO have USD 0 inactivity and maintenance fees. Third-party or product-specific fees may still apply.'],
    ['How can I open an account?', 'Select Open Account and complete the application with your contact details, phone number, and required verification information.'],
    ['How do I subscribe to market data?', 'Complimentary real-time US stock and ETF data is included for eligible accounts. Additional market data bundles can be requested from your account portal.'],
];
@endphp

<style>
    .support-hero{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.9) 0%,rgba(10,14,20,.72) 60%,rgba(10,14,20,.45) 100%),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;padding:68px 0 56px;overflow:hidden}
    .support-hero .eyebrow{color:#ffb3b6}
    .support-hero h1{color:#fff;font-size:54px;line-height:1.06;letter-spacing:-1.5px;margin-bottom:16px;max-width:860px}
    .support-hero .lead{color:#d7dfe7;font-size:20px;line-height:1.6;max-width:760px}
    .support-hero .actions{margin-top:28px;display:flex;gap:14px;flex-wrap:wrap}
    .status-bar{background:#eaf7ef;border-bottom:1px solid #cdebd8;padding:16px 0}
    .status-inner{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:14px;color:#1c5b38}
    .status-left{display:flex;align-items:center;gap:10px;font-weight:800;text-transform:uppercase;letter-spacing:.7px;font-size:12px}
    .status-dot{width:10px;height:10px;border-radius:50%;background:#1a9c56;box-shadow:0 0 0 4px rgba(26,156,86,.15)}
    .status-right{color:#3b6b50}
    .sup-section{padding:64px 0;border-bottom:1px solid #e8e8e8}
    .sup-section.alt{background:#f7f7f7}
    .sup-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:12px}
    .sup-head{max-width:860px;margin-bottom:32px}
    .sup-head.center{text-align:center;margin-left:auto;margin-right:auto}
    .sup-head h2{font-size:40px;line-height:1.12;letter-spacing:-1px;font-weight:800;color:#111;margin-bottom:12px}
    .sup-head p{font-size:19px;line-height:1.7;color:#4d4d4d}
    .welcome-banner{background:#fff;border:1px solid #e5e5e5;border-left:4px solid var(--red);border-radius:10px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap}
    .welcome-banner h3{font-size:23px;color:#111;margin-bottom:8px}
    .welcome-banner p{font-size:16px;line-height:1.7;color:#555;max-width:800px}
    .card-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
    .card-grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}
    .sup-card{background:#fff;border:1px solid #e5e5e5;border-radius:10px;padding:24px;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.03)}
    .sup-card .icon{height:46px;display:flex;align-items:center;margin-bottom:16px}
    .sup-card .icon img{max-height:44px;max-width:80px;object-fit:contain}
    .sup-card h3{font-size:19px;color:#111;margin-bottom:8px;letter-spacing:-.2px}
    .sup-card p{font-size:14px;line-height:1.65;color:#555;margin-bottom:18px}
    .sup-card .card-link{margin-top:auto;color:var(--red);font-weight:800;font-size:14px;text-decoration:underline}
    .faq{background:#fff;border:1px solid #e5e5e5;border-radius:8px;margin-bottom:10px;overflow:hidden}
    .faq summary{cursor:pointer;padding:16px 22px;font-size:16px;font-weight:800;color:#111;list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px}
    .faq summary::-webkit-details-marker{display:none}
    .faq summary:after{content:"+";font-size:22px;color:var(--red);line-height:1}
    .faq[open] summary:after{content:"–"}
    .faq p{padding:0 22px 18px;margin:0;font-size:15px;line-height:1.7;color:#555}
    .contact-panel{background:#fff;border:1px solid #e5e5e5;border-radius:12px;padding:32px;display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:32px}
    .contact-panel h3{font-size:22px;color:#111;margin-bottom:10px}
    .contact-panel p{font-size:15px;line-height:1.7;color:#555;margin-bottom:14px}
    .contact-panel .note{background:#fff6f6;border:1px solid #f3d5d7;border-radius:8px;padding:16px;font-size:14px;color:#7c2026;line-height:1.65}
    .contact-actions{display:flex;flex-direction:column;gap:12px}
    .contact-actions .btn{text-align:center}
    .final-cta{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.92),rgba(10,14,20,.72)),url('{{ asset('images/products/stocks-team.jpg') }}') center/cover no-repeat;color:#fff;padding:70px 0;text-align:center}
    .final-cta h2{font-size:38px;color:#fff;letter-spacing:-1px;margin-bottom:22px}
    .disclosure{padding:26px 0;background:#f2f2f2;font-size:12px;line-height:1.7;color:#666}
    @media(max-width:1000px){.card-grid,.card-grid.three{grid-template-columns:repeat(2,minmax(0,1fr))}.contact-panel{grid-template-columns:1fr}.support-hero h1{font-size:42px}}
    @media(max-width:700px){.card-grid,.card-grid.three{grid-template-columns:1fr}.support-hero{padding:48px 0}.support-hero h1{font-size:34px}.sup-section{padding:48px 0}.final-cta h2{font-size:30px}}
</style>

<section class="support-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> Support</div>
        <h1>Support for Individual Accounts</h1>
        <p class="lead">Welcome to MirexBroker Support. Find answers fast, explore guides, or reach our team through your secure Message Center and live chat.</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('login') }}">Visit Message Center</a>
            <a class="btn btn-outline" href="#faqs" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Browse All FAQs</a>
        </div>
    </div>
</section>

<div class="status-bar">
    <div class="container status-inner">
        <div class="status-left"><span class="status-dot"></span> System Status: Normal Operations</div>
        <div class="status-right">No problems reported at this time · Updated {{ now()->format('Y/m/d') }}</div>
    </div>
</div>

<section class="sup-section" id="welcome-center">
    <div class="container">
        <div class="welcome-banner">
            <div>
                <h3>Getting Started?</h3>
                <p>Visit our Welcome Center for information on trading, managing, funding, and configuring your account, plus other key features.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
        </div>
    </div>
</section>

<section class="sup-section alt">
    <div class="container">
        <div class="sup-head">
            <div class="sup-eyebrow">Find Answers Fast</div>
            <h2>How Can We Help You Today?</h2>
            <p>Choose a topic below to get started with self-service tools, secure messaging, or live support.</p>
        </div>
        <div class="card-grid">
            @foreach ($contactCards as $card)
                <article class="sup-card">
                    <div class="icon"><img src="{{ asset('images/support/'.$card['icon']) }}" alt="" aria-hidden="true"></div>
                    <h3>{{ $card['title'] }}</h3>
                    <p>{{ $card['text'] }}</p>
                    <a class="card-link" href="{{ $card['href'] }}">{{ $card['action'] }} ›</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="sup-section">
    <div class="container">
        <div class="sup-head">
            <div class="sup-eyebrow">Information and Tools</div>
            <h2>Guides, FAQs, and Account Resources</h2>
            <p>Everything you need to manage your account, understand funding, and navigate our platforms.</p>
        </div>
        <div class="card-grid three">
            @foreach ($infoTools as $tool)
                <article class="sup-card">
                    <div class="icon"><img src="{{ asset('images/support/'.$tool['icon']) }}" alt="" aria-hidden="true"></div>
                    <h3>{{ $tool['title'] }}</h3>
                    <p>{{ $tool['text'] }}</p>
                    <a class="card-link" href="{{ $tool['href'] }}">Explore ›</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="sup-section" id="faqs">
    <div class="container">
        <div class="sup-head">
            <div class="sup-eyebrow">Common Questions</div>
            <h2>Answers to Common Questions</h2>
            <p>Quick answers about settlement, funding, account settings, and market data.</p>
        </div>
        @foreach ($faqs as $faq)
            <details class="faq" @if ($loop->first) open @endif>
                <summary>{{ $faq[0] }}</summary>
                <p>{{ $faq[1] }}</p>
            </details>
        @endforeach
    </div>
</section>

<section class="sup-section alt" id="contact">
    <div class="container">
        <div class="contact-panel">
            <div>
                <div class="sup-eyebrow">Contact Support</div>
                <h3>Send a Secure Inquiry or Chat With Us</h3>
                <p>Inbound communications sent via commercial email are not supported due to security and spam concerns. Existing clients and clients in the application phase may submit formal inquiries through the Message Center after logging in, or use the live chat widget available on this site.</p>
                <p>Formal inquiries submitted during standard hours of operation are generally responded to within 24 hours. You can also set communication preferences to receive a response copy via email.</p>
                <div class="note"><strong>Important:</strong> Password, security device, and account login issues can only be addressed by telephoning Client Services after verifying the account holder's identity. Please do not submit security-related requests through email or chat.</div>
            </div>
            <div class="contact-actions">
                <a class="btn btn-primary" href="{{ route('login') }}">Log In to Message Center</a>
                <a class="btn btn-outline" href="{{ route('register') }}">Open an Account</a>
                <a class="btn btn-outline" href="#faqs">Browse FAQs</a>
            </div>
        </div>
    </div>
</section>

<section class="final-cta">
    <div class="container">
        <h2>Ready to Get Started?</h2>
        <div class="actions" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('login') }}" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.45)">Log In</a>
        </div>
    </div>
</section>

<section class="disclosure">
    <div class="container">
        Support options, product availability, and service hours vary by account type and jurisdiction. Information provided here is for general guidance and is not investment advice. Trading involves risk, including possible loss of principal.
    </div>
</section>
@endsection
