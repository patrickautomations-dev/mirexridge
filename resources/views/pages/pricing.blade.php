@extends('layouts.site', ['title' => 'Pricing | MirexBroker'])

@section('content')
@php
$plans = [
    [
        'minimumFunding' => '$500',
        'name' => 'Basic plan',
        'tagline' => 'Benefit from industry-leading entry prices',
        'minDeposit' => '$500',
        'maxDeposit' => '$999',
        'roi' => '25%',
        'referralBonus' => '5%',
        'duration' => '24 Hours',
    ],
    [
        'minimumFunding' => '$1,000',
        'name' => 'Standard plan',
        'tagline' => 'Receive even tighter spreads and commissions',
        'minDeposit' => '$1,000',
        'maxDeposit' => '$9,999',
        'roi' => '30%',
        'referralBonus' => '5%',
        'duration' => '24 Hours',
    ],
    [
        'minimumFunding' => '$10,000',
        'name' => 'Silver plan',
        'tagline' => 'Benefit from industry-leading entry prices',
        'minDeposit' => '$10,000',
        'maxDeposit' => '$49,999',
        'roi' => '35%',
        'referralBonus' => '5%',
        'duration' => '24 Hours',
    ],
    [
        'minimumFunding' => '$50,000',
        'name' => 'Gold plan',
        'tagline' => 'Receive even tighter spreads and commissions',
        'minDeposit' => '$50,000',
        'maxDeposit' => '$100,000',
        'roi' => '40%',
        'referralBonus' => '5%',
        'duration' => '24 Hours',
    ],
];
@endphp

<style>
    .pricing-hero{position:relative;background:linear-gradient(90deg,rgba(10,14,20,.9) 0%,rgba(10,14,20,.72) 60%,rgba(10,14,20,.44) 100%),url('{{ asset('images/products/hero-products.png') }}') center/cover no-repeat;color:#fff;padding:68px 0;overflow:hidden}
    .pricing-hero .eyebrow{color:#ffb3b6}
    .pricing-hero h1{color:#fff;font-size:56px;line-height:1.06;letter-spacing:-1.5px;margin-bottom:16px;max-width:860px}
    .pricing-hero .lead{color:#d7dfe7;font-size:20px;line-height:1.6;max-width:740px}
    .price-section{padding:72px 0;background:#f7f7f7}
    .price-eyebrow{font-size:13px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;color:var(--red);margin-bottom:12px}
    .price-head{max-width:860px;margin-bottom:36px}
    .price-head h2{font-size:40px;line-height:1.12;letter-spacing:-1px;font-weight:800;color:#111;margin-bottom:12px}
    .price-head p{font-size:19px;line-height:1.7;color:#4d4d4d}
    .plan-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:24px}
    .plan-card{background:#fff;border:1px solid #e5e5e5;border-radius:12px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 10px 30px rgba(0,0,0,.04)}
    .plan-card.featured{border-color:#f1b5b8;box-shadow:0 16px 38px rgba(209,17,28,.08)}
    .plan-top{background:#12161d;color:#fff;padding:24px 28px}
    .funding-label{font-size:12px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#ffb3b6;margin-bottom:6px}
    .funding-amount{font-size:44px;font-weight:800;letter-spacing:-1.3px;color:#fff;line-height:1.05}
    .plan-body{padding:28px;display:flex;flex-direction:column;flex:1}
    .plan-body h3{font-size:28px;color:#111;letter-spacing:-.6px;margin-bottom:8px}
    .plan-tagline{font-size:16px;line-height:1.6;color:#555;margin-bottom:22px}
    .plan-rows{border-top:1px solid #eee;margin-bottom:24px}
    .plan-row{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:13px 0;border-bottom:1px solid #eee;font-size:15px}
    .plan-row span{color:#666}
    .plan-row strong{color:#111;font-weight:800;text-align:right}
    .plan-row.highlight strong{color:var(--red);font-size:18px}
    .instant-line{display:flex;align-items:center;gap:10px;font-size:15px;font-weight:800;color:#1a7f4b;margin-bottom:24px}
    .instant-line:before{content:"✓";display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;background:#e6f6ed;color:#1a7f4b;font-size:13px}
    .plan-card .btn{margin-top:auto;text-align:center}
    @media(max-width:900px){.plan-grid{grid-template-columns:1fr}.pricing-hero h1{font-size:42px}.price-head h2{font-size:34px}}
    @media(max-width:700px){.pricing-hero{padding:48px 0}.pricing-hero h1{font-size:34px}.price-section{padding:48px 0}}
</style>

<section class="pricing-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> Pricing</div>
        <h1>Choose Your Funding Plan</h1>
        <p class="lead">Select the plan that matches your deposit, with instant deposit and withdrawal and clear terms from the start.</p>
    </div>
</section>

<section class="price-section">
    <div class="container">
        <div class="price-head">
            <div class="price-eyebrow">Plans</div>
            <h2>Pricing for Any Trading Style</h2>
            <p>Compare minimum funding, deposit ranges, returns, and bonuses across all four plans.</p>
        </div>
        <div class="plan-grid">
            @foreach ($plans as $plan)
                <article class="plan-card @if ($loop->last) featured @endif">
                    <div class="plan-top">
                        <div class="funding-label">Minimum Funding</div>
                        <div class="funding-amount numeric-font">{{ $plan['minimumFunding'] }}</div>
                    </div>
                    <div class="plan-body">
                        <h3>{{ $plan['name'] }}</h3>
                        <p class="plan-tagline">{{ $plan['tagline'] }}</p>
                        <div class="plan-rows">
                            <div class="plan-row"><span>Min. Possible Deposit</span><strong>{{ $plan['minDeposit'] }}</strong></div>
                            <div class="plan-row"><span>Max. Possible Deposit</span><strong>{{ $plan['maxDeposit'] }}</strong></div>
                            <div class="plan-row highlight"><span>Return of Investment</span><strong>{{ $plan['roi'] }}</strong></div>
                            <div class="plan-row"><span>Referral Bonus</span><strong>{{ $plan['referralBonus'] }}</strong></div>
                            <div class="plan-row"><span>Duration</span><strong>{{ $plan['duration'] }}</strong></div>
                        </div>
                        <div class="instant-line">Instant Deposit and Withdrawal</div>
                        <a class="btn btn-primary" href="{{ route('register') }}">Open an Account</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
