@extends('layouts.site')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="eyebrow"><span class="dot"></span> {{ $page['eyebrow'] }}</div>
        <h1>{{ $page['heading'] }}</h1>
        <p class="lead">{{ $page['lead'] }}</p>
        <div class="cta-row">
            <a class="btn btn-primary" href="{{ route('register') }}">Open Account</a>
            <a class="btn btn-outline" href="{{ route('login') }}">Log In</a>
        </div>
    </div>
</section>
<section class="content">
    <div class="container">
        <div class="grid">
            <div class="card">
                <h3>What you get</h3>
                <ul>
                    @foreach($page['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="card">
                <h3>Get started with MirexBroker</h3>
                <p>Open an account in minutes and access the tools, markets, and pricing built to help you trade and invest with confidence.</p>
                <div class="cta-row">
                    <a class="btn btn-primary" href="{{ route('register') }}">Start Application</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
