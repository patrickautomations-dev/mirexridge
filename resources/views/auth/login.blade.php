<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In | MirexBroker</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--red:#d1111c;--red-dark:#b50e18;--ink:#1a1a1a;--muted:#666;--line:#d9d9d9;--bg:#f3f3f3;}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Source Sans 3',Arial,Helvetica,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;-webkit-font-smoothing:antialiased}
        a{color:var(--red);text-decoration:none} a:hover{text-decoration:underline}
        ::selection{background:rgba(209,17,28,.18);color:#111}
        input,select,button,a,textarea{-webkit-tap-highlight-color:rgba(209,17,28,.15)}
        input[type=checkbox]{accent-color:var(--red)}
        .wrap{min-height:100vh;display:flex;flex-direction:column}
        .top{padding:28px 24px 10px;display:flex;justify-content:center}
        .brand{display:inline-flex;align-items:center;gap:10px;color:#111;text-decoration:none}
        .brand img{height:46px;width:auto;display:block}
        .brand-name{font-size:32px;font-weight:800;letter-spacing:-.8px;color:#1a1a1a}
        .main{flex:1;display:flex;align-items:flex-start;justify-content:center;padding:24px 16px 40px}
        .card{width:100%;max-width:480px;background:#fff;border:1px solid #e1e1e1;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.05);padding:36px 32px 28px}
        h1{font-size:34px;line-height:1.1;font-weight:800;text-align:center;margin-bottom:8px;color:#1a1a1a}
        .sub{font-size:16px;color:#666;text-align:center;margin-bottom:28px;line-height:1.5}
        .field{margin-bottom:18px}
        label{display:block;font-size:14px;font-weight:700;color:#333;margin-bottom:8px}
        input[type=text],input[type=password]{width:100%;height:48px;border:1px solid #cfcfcf;border-radius:3px;padding:0 14px;font:inherit;font-size:16px;color:#1a1a1a;background:#fff}
        input:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 4px rgba(209,17,28,.10)}
        .row{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:-2px 0 22px;flex-wrap:wrap}
        .check{display:flex;align-items:center;gap:8px;font-size:14px;color:#444}
        .check input{width:16px;height:16px}
        .forgot{font-size:14px;font-weight:600}
        .btn{width:100%;height:50px;border:0;border-radius:3px;background:var(--red);color:#fff;font:inherit;font-size:18px;font-weight:700;cursor:pointer}
        .btn:hover{background:var(--red-dark)}
        .divider{margin:24px 0;text-align:center;color:#777;font-size:14px;position:relative}
        .divider::before,.divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:#ddd}
        .divider::before{left:0}.divider::after{right:0}
        .open{display:block;text-align:center;padding:13px 16px;border:1px solid #cfcfcf;border-radius:3px;color:#1a1a1a;font-weight:700;background:#fff}
        .open:hover{background:#fafafa;text-decoration:none}
        .note{margin-top:22px;padding-top:18px;border-top:1px solid #e8e8e8;font-size:13px;color:#666;line-height:1.7;text-align:center}
        .footer{padding:20px 16px 28px;text-align:center;font-size:13px;color:#666}
        .footer .links{display:flex;justify-content:center;gap:18px;flex-wrap:wrap;margin-bottom:10px}
        .footer a{color:#555}
        .errors{background:#fff5f5;border:1px solid #f2caca;color:#b50e18;padding:12px 14px;border-radius:3px;margin-bottom:18px;font-size:14px}
        .errors ul{padding-left:18px}
        @media(max-width:520px){.top{padding:20px 14px 8px}.main{padding:12px 10px 28px}.card{padding:24px 16px 20px;border-radius:8px}.brand-name{font-size:28px}h1{font-size:30px}}
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <a class="brand" href="{{ url('/') }}" aria-label="MirexBroker home">
            <img src="{{ asset('images/logo.svg') }}" alt="">
            <span class="brand-name">MirexBroker</span>
        </a>
    </div>
    <main class="main">
        <div class="card">
            <h1>Log In</h1>
            <p class="sub">Access your MirexBroker account securely.</p>

            @if ($errors->any())
                <div class="errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="field">
                    <label for="username">Username or Email</label>
                    <input id="username" name="username" type="text" autocomplete="username" placeholder="Enter username or email" value="{{ old('username') }}" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter password" required>
                </div>
                <div class="row">
                    <label class="check"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> <span>Remember me</span></label>
                    <a class="forgot" href="{{ route('page.show','support') }}">Need help?</a>
                </div>
                <button class="btn" type="submit">Log In</button>
            </form>
            <div class="divider">or</div>
            <a class="open" href="{{ route('register') }}">Open an Account</a>
            <p class="note">Administrator? Use <a href="{{ route('admin.login') }}">Admin Log In</a>.</p>
            <p class="note">For your security, never share your username or password.</p>
        </div>
    </main>
    <footer class="footer">
        <div class="links">
            <a href="{{ route('page.show','support') }}">Support</a>
            <a href="{{ route('page.show','about') }}">About</a>
            <a href="{{ route('page.show','pricing') }}">Pricing</a>
        </div>
        <div>&copy; {{ date('Y') }} MirexBroker</div>
    </footer>
</div>
@include('smartsupp')
</body>
</html>

