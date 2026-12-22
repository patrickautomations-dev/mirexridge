<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign Up | MirexBroker</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--red:#d1111c;--red-dark:#b50e18;--ink:#1a1a1a;--muted:#5f6368;--line:#e3e3e3;--bg:#f7f7f8;}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif;background:var(--bg);color:var(--ink);line-height:1.45;-webkit-font-smoothing:antialiased}
        a{color:var(--red);text-decoration:none}
        ::selection{background:rgba(209,17,28,.18);color:#111}
        input,select,button,a,textarea{-webkit-tap-highlight-color:rgba(209,17,28,.15)}
        .topbar{background:#fff;border-bottom:1px solid #e8e8e8;padding:16px 24px}
        .topbar-inner{max-width:1180px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .brand{display:inline-flex;align-items:center;gap:10px;color:#111;text-decoration:none}
        .brand img{height:42px;width:auto;display:block}
        .brand-name{font-size:30px;font-weight:800;letter-spacing:-.8px;color:#1a1a1a}
        .top-links{display:flex;gap:18px;align-items:center;font-size:15px;font-weight:600}
        .top-links a{color:#333}.top-links a:hover{color:var(--red)}
        .hero{background:linear-gradient(180deg,#fff 0%,#fcfcfc 100%);border-bottom:1px solid #ececec;padding:42px 24px 34px}
        .hero-inner{max-width:1180px;margin:0 auto}
        .eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:13px;font-weight:800;letter-spacing:1.4px;text-transform:uppercase;color:#666;margin-bottom:14px}
        .dot{width:10px;height:10px;background:var(--red);border-radius:2px;display:inline-block}
        h1{font-size:48px;line-height:1.06;font-weight:800;letter-spacing:-1.3px;margin-bottom:14px;color:#111;max-width:760px}
        .lead{font-size:19px;color:#4f4f4f;max-width:760px;line-height:1.7}
        .main{max-width:1180px;margin:0 auto;padding:32px 24px 56px;display:grid;grid-template-columns:minmax(0,1.65fr) minmax(290px,.85fr);gap:28px;align-items:start}
        .panel{background:#fff;border:1px solid #e5e5e5;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.04)}
        .panel-head{padding:28px 32px 0}
        .panel-head h2{font-size:28px;font-weight:800;color:#1a1a1a;margin-bottom:6px;letter-spacing:-.4px}
        .panel-head p{color:#666;font-size:16px;line-height:1.7}
        .panel-body{padding:24px 32px 32px}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px 20px}
        .field{min-width:0}
        .field.full{grid-column:1/-1}
        label{display:block;font-size:14px;font-weight:700;color:#2f2f2f;margin-bottom:8px}
        input,select{width:100%;min-width:0;height:50px;border:1px solid #cdcdcd;border-radius:6px;padding:0 14px;font:inherit;font-size:16px;color:#1a1a1a;background:#fff;transition:border-color .15s ease, box-shadow .15s ease}
        input:hover,select:hover{border-color:#a8a8a8}
        input:focus,select:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 4px rgba(209,17,28,.10)}
        .hint{font-size:13px;color:#666;margin-top:8px;line-height:1.6}
        .actions{margin-top:28px;display:flex;align-items:center;gap:18px;flex-wrap:wrap}
        .btn{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:14px 28px;border-radius:6px;font-weight:700;font-size:17px;border:0;cursor:pointer;font:inherit;transition:background-color .15s ease, box-shadow .15s ease}
        .btn-primary{background:var(--red);color:#fff;box-shadow:0 6px 16px rgba(209,17,28,.16)}
        .btn-primary:hover{background:var(--red-dark)}
        .btn-ghost{color:#333;font-weight:600}
        .panel.side{background:linear-gradient(180deg,rgba(17,17,20,.68),rgba(17,17,20,.82)),url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;border-color:#2f2f2f;color:#fff}
        .side{padding:28px}
        .side h3{font-size:22px;font-weight:800;margin-bottom:14px;color:#fff}
        .side ul{list-style:none}
        .side li{padding:12px 0;border-top:1px solid rgba(255,255,255,.18);font-size:15px;color:#f2f2f2;line-height:1.7;padding-left:22px;position:relative}
        .side li::before{content:"✓";position:absolute;left:0;top:12px;color:#7ee0a0;font-weight:800}
        .side .box{margin-top:22px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.22);border-radius:8px;padding:18px;font-size:14px;color:#f3f3f3;line-height:1.7;backdrop-filter:blur(2px)}
        .side .box a{color:#fff;text-decoration:underline}
        .notice{margin-top:22px;background:#fafafa;border:1px solid #e8e8e8;border-radius:8px;padding:18px;font-size:14px;color:#555;line-height:1.7}
        .notice{margin-top:0;margin-bottom:22px}
        .footer{padding:24px;text-align:center;font-size:13px;color:#666}
        .footer a{color:#555;margin:0 10px}
        .errors{background:#fff5f5;border:1px solid #f2caca;color:#b50e18;padding:14px 16px;border-radius:8px;margin-bottom:20px;font-size:14px}
        .errors ul{padding-left:18px}
        @media(max-width:980px){.main{grid-template-columns:1fr}}
        @media(max-width:700px){
            .topbar{padding:14px 16px}.top-links span{display:none}.brand img{height:36px}.brand-name{font-size:24px}
            .hero{padding:28px 16px 24px}h1{font-size:36px;letter-spacing:-.8px}.lead{font-size:17px;line-height:1.65}
            .main{padding:20px 14px 40px;gap:18px}.panel-head{padding:22px 18px 0}.panel-head h2{font-size:24px}
            .panel-body{padding:18px 18px 22px}.form-grid{grid-template-columns:1fr;gap:16px}
            .actions{flex-direction:column;align-items:stretch}.btn{width:100%}.btn-ghost{text-align:center}.side{padding:22px 18px}
        }
    </style>
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ url('/') }}" aria-label="MirexBroker home">
            <img src="{{ asset('images/logo.svg') }}" alt="">
            <span class="brand-name">MirexBroker</span>
        </a>
        <div class="top-links">
            <span style="color:#666;font-weight:400">Already an admin?</span>
            <a href="{{ route('admin.login') }}">Admin Log In</a>
        </div>
    </div>
</header>

<section class="hero">
    <div class="hero-inner">
        <div class="eyebrow"><span class="dot"></span> Admin Access</div>
        <h1>Create the Admin Account</h1>
        <p class="lead">Use this page for administrator access. In production, the first account created here becomes the MirexBroker admin.</p>
    </div>
</section>

<main class="main">
    <div class="panel">
        <div class="panel-head">
            <h2>Administrator Sign Up</h2>
            <p>@if($adminExists) An admin account already exists. Please use admin login. @else The first admin account has not been created yet. @endif</p>
        </div>
        <div class="panel-body">
            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="notice">
                @if($adminExists)
                    <strong>Admin already exists.</strong><br>
                    This page is only for creating the first administrator account. Please <a href="{{ route('admin.login') }}">log in as admin</a>.
                @else
                    <strong>First admin only.</strong><br>
                    The first user who signs up here becomes the admin automatically, even if other users already signed up through the normal page.
                @endif
            </div>

            <form method="POST" action="{{ route('admin.register.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label for="first_name">First Name</label>
                        <input id="first_name" name="first_name" type="text" placeholder="First name" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="field">
                        <label for="last_name">Last Name</label>
                        <input id="last_name" name="last_name" type="text" placeholder="Last name" value="{{ old('last_name') }}" required>
                    </div>
                    <div class="field">
                        <label for="email">Email Address</label>
                        <input id="email" name="email" type="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone Number</label>
                        <input id="phone" name="phone" type="tel" placeholder="Enter phone number" value="{{ old('phone') }}" required>
                    </div>
                    <div class="field">
                        <label for="country">Country / Region</label>
                        <select id="country" name="country">
                            <option value="">Select country/region</option>
                            @foreach (['United States','United Kingdom','Canada','Australia','Germany','United Arab Emirates','Nigeria','Other'] as $country)
                                <option value="{{ $country }}" {{ old('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="account_type">Account Type</label>
                        <input id="account_type" name="account_type_display" type="text" value="Administrator" readonly>
                    </div>
                    <div class="field">
                        <label for="username">Preferred Username</label>
                        <input id="username" name="username" type="text" placeholder="Choose a username" value="{{ old('username') }}" required>
                    </div>
                    <div class="field full">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="Create a password" required>
                        <div class="hint">Use at least 8 characters.</div>
                    </div>
                </div>
                <div class="actions">
                    <button class="btn btn-primary" type="submit" @if($adminExists) disabled style="opacity:.55;cursor:not-allowed" @endif>Create Admin Account</button>
                    <a class="btn-ghost" href="{{ route('admin.login') }}">Already an admin? Log In</a>
                </div>
            </form>
        </div>
    </div>

    <aside class="panel side">
        <h3>Admin Access</h3>
        <ul>
            <li>Manage users and account balances.</li>
            <li>Review deposit, withdrawal, and investment requests.</li>
            <li>Access the admin dashboard and request logs.</li>
            <li>Use the normal sign-in page for regular user accounts.</li>
        </ul>
        <div class="box">
            <strong>Important</strong><br>
            This page is reserved for the first administrator signup. Normal users should use <a href="{{ route('register') }}">Open an Account</a>.
        </div>
    </aside>
</main>

<footer class="footer">
    <a href="{{ route('page.show','about') }}">About</a>
    <a href="{{ route('page.show','support') }}">Support</a>
    <a href="{{ route('page.show','pricing') }}">Pricing</a>
    <span>&copy; {{ date('Y') }} MirexBroker</span>
</footer>
@include('smartsupp')
</body>
</html>
