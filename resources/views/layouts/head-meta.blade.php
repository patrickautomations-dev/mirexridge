@php
    $metaTitle = $metaTitle ?? ($title ?? 'MirexBroker');
    $metaDescription = $metaDescription ?? 'MirexBroker gives traders and investors access to global markets, powerful platforms, and transparent pricing.';
    $metaImage = asset('images/og-image.png');
@endphp
<meta name="description" content="{{ $metaDescription }}">
<meta name="theme-color" content="#d1111c">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="MirexBroker">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ $metaImage }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="MirexBroker logo">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $metaImage }}">
<meta name="twitter:image:alt" content="MirexBroker logo">
