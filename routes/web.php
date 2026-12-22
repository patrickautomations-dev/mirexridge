<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmailController;
use App\Http\Controllers\Admin\AdminImpersonationController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::get('/open-account', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/open-account', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/admin/login', [AdminAuthController::class, 'createLogin'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'storeLogin'])->name('admin.login.store');
    Route::get('/admin/register', [AdminAuthController::class, 'createRegister'])->name('admin.register');
    Route::post('/admin/register', [AdminAuthController::class, 'storeRegister'])->name('admin.register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/stock-trading', fn () => view('dashboard.stock-trading'))->name('stocks');
    Route::get('/deposit', fn () => view('dashboard.deposit'))->name('deposit');
    Route::get('/deposit/payment', function (Request $request) {
        $methods = [
            'btc' => ['label' => 'BTC', 'name' => 'Bitcoin (BTC)', 'network' => 'BTC', 'address' => 'bc1qf2m9x7k4m2v6t8r0p3s5w7y2u4c6e8a0b1d3f', 'icon' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/bitcoin.png'],
            'usdt-trc20' => ['label' => 'USDT', 'name' => 'USDT (TRC20)', 'network' => 'TRC20', 'address' => 'TQ9mX2k7P4s8v1b6n3c5r8t2y4u6w8z1a3b5c7d', 'icon' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
            'usdt-erc20' => ['label' => 'USDT', 'name' => 'USDT (ERC20)', 'network' => 'ERC20', 'address' => '0x7A2b9C4d6E8f1A3b5C7d9E1f2A4b6C8d0E2f4A6b', 'icon' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
            'eth' => ['label' => 'ETH', 'name' => 'Ethereum (ETH)', 'network' => 'ERC20', 'address' => '0x9f3C5a7B2d4E6f8A1c3B5d7E9f1A2c4B6d8E0f2A1', 'icon' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/ethereum.png'],
            'usdt-bep20' => ['label' => 'USDT', 'name' => 'USDT (BEP20)', 'network' => 'BEP20', 'address' => '0x4b6D8f1A2c3E5g7H9i1J2k4L6m8N0p2Q4r6S8t0u', 'icon' => 'https://capitalpath-production-purby6.laravel.cloud/images/coins/usdt.png'],
        ];

        $amount = (float) $request->query('amount', 0);
        $methodKey = strtolower((string) $request->query('method', 'btc'));
        if ($amount <= 0 || ! isset($methods[$methodKey])) {
            return redirect()->route('deposit')->with('toast', 'Please select a valid amount and payment method.')->with('toast_type', 'error');
        }

        return view('dashboard.deposit-payment', [
            'amount' => $amount,
            'amountDisplay' => number_format($amount, 2, '.', ''),
            'methodKey' => $methodKey,
            'method' => $methods[$methodKey],
        ]);
    })->name('deposit.payment');

    Route::post('/deposit', function (Request $request) {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', 'string', 'max:50'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $request->file('proof')->store('deposit-proofs', 'public');
        $method = strtoupper((string) $validated['method']);
        Transaction::create([
            'user_id' => $request->user()->id,
            'type' => 'deposit',
            'title' => 'Deposit request',
            'details' => $method.' deposit proof submitted',
            'amount' => $validated['amount'],
            'status' => 'Pending',
            'reference' => 'DEP-'.strtoupper(Str::random(8)),
            'meta' => ['method' => $validated['method'], 'proof' => $path],
        ]);

        return redirect()->route('deposit')->with('toast', 'Deposit proof submitted successfully. Your payment is pending confirmation.')->with('toast_type', 'success');
    })->name('deposit.submit');
    Route::get('/investment/plan', fn () => view('dashboard.invest'))->name('invest');
    Route::post('/invest', function (Request $request) {
        $plans = [
            'beginner' => ['name' => 'Beginner Plan', 'min' => 1000, 'max' => 2500],
            'platinum' => ['name' => 'Platinum Plan', 'min' => 3000, 'max' => 5500],
            'premium' => ['name' => 'Premium Plan', 'min' => 6000, 'max' => 10500],
            'standard-14x' => ['name' => 'Standard 14X', 'min' => 11000, 'max' => 15500],
            'starter-12x' => ['name' => 'Starter 12X', 'min' => 16000, 'max' => 25000],
        ];
        $validated = $request->validate([
            'plan' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:1'],
            'funding' => ['required', 'in:balance'],
        ]);
        $plan = $plans[$validated['plan']] ?? null;
        if (! $plan) {
            return back()->with('toast', 'Selected investment plan was not found.')->with('toast_type', 'error');
        }
        $amount = (float) $validated['amount'];
        if ($amount < $plan['min'] || $amount > $plan['max']) {
            return back()->with('toast', 'Amount must be between $'.number_format($plan['min']).' and $'.number_format($plan['max']).' for '.$plan['name'].'.')->with('toast_type', 'error');
        }
        $user = $request->user();
        if ((float) $user->balance < $amount) {
            return redirect()->route('deposit', ['plan' => $validated['plan'], 'amount' => $amount])->with('toast', 'Insufficient balance. Make a new deposit to continue this investment.')->with('toast_type', 'info');
        }
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'investment',
            'title' => $plan['name'],
            'details' => 'Investment from account balance',
            'amount' => $amount,
            'status' => 'Pending',
            'reference' => 'INV-'.strtoupper(Str::random(8)),
            'meta' => ['plan' => $validated['plan'], 'funding' => 'balance'],
        ]);

        return back()->with('toast', 'Investment request received for '.$plan['name'].' ($'.number_format($amount, 2).').')->with('toast_type', 'success');
    })->name('invest.store');
    Route::get('/withdraw/confirm-password', function () {
        if (session('withdraw_confirmed_until', 0) > time()) {
            return redirect()->route('withdraw');
        }

        return view('dashboard.withdraw-confirm');
    })->name('withdraw.confirm');

    Route::post('/withdraw/confirm-password', function (Request $request) {
        $request->validate(['password' => ['required', 'string']]);
        $user = $request->user();
        if (! Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'The password you entered is incorrect.'])->with('toast', 'Incorrect password. Please try again.')->with('toast_type', 'error');
        }
        session(['withdraw_confirmed_until' => time() + 600]);

        return redirect()->intended(route('withdraw'))->with('toast', 'Password confirmed. You can now make a withdrawal.')->with('toast_type', 'success');
    })->name('withdraw.confirm.store');

    Route::get('/withdraw', function () {
        if (session('withdraw_confirmed_until', 0) <= time()) {
            return redirect()->route('withdraw.confirm')->with('toast', 'Please confirm your password to continue to withdrawals.')->with('toast_type', 'info');
        }

        return view('dashboard.withdraw');
    })->name('withdraw');

    Route::post('/withdraw', function (Request $request) {
        if (session('withdraw_confirmed_until', 0) <= time()) {
            return redirect()->route('withdraw.confirm')->with('toast', 'Please confirm your password to continue.')->with('toast_type', 'error');
        }
        $validated = $request->validate([
            'method' => ['required', 'string', 'in:ethereum,usdt,bitcoin'],
            'amount' => ['required', 'numeric', 'min:1'],
            'wallet_address' => ['required', 'string', 'max:255'],
            'transfer_code' => ['nullable', 'string', 'max:100'],
        ]);
        $user = $request->user();
        if ((float) $validated['amount'] > (float) $user->balance) {
            return back()->withInput()->with('toast', 'Insufficient balance for this withdrawal request.')->with('toast_type', 'error');
        }
        session()->forget('withdraw_confirmed_until');
        $methodLabels = ['ethereum' => 'Ethereum', 'usdt' => 'USDT (TRC20)', 'bitcoin' => 'Bitcoin'];
        $label = $methodLabels[$validated['method']] ?? $validated['method'];
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'withdraw',
            'title' => 'Withdrawal request',
            'details' => $label.' to '.$validated['wallet_address'],
            'amount' => $validated['amount'],
            'status' => 'Pending',
            'reference' => 'WDR-'.strtoupper(Str::random(8)),
            'meta' => ['method' => $validated['method'], 'wallet_address' => $validated['wallet_address']],
        ]);

        return redirect()->route('withdraw.confirm')->with('toast', 'Withdrawal request of $'.number_format((float) $validated['amount'], 2).' via '.$label.' submitted successfully.')->with('toast_type', 'success');
    })->name('withdraw.store');
    Route::get('/logs', function (Request $request) {
        $type = $request->query('type', 'all');
        $allowed = ['all', 'deposit', 'withdraw', 'earnings', 'investment'];
        if (! in_array($type, $allowed, true)) {
            $type = 'all';
        }

        $user = $request->user();
        $base = Transaction::query()->where('user_id', $user->id);
        $totals = [
            'deposit' => (clone $base)->where('type', 'deposit')->sum('amount'),
            'withdraw' => (clone $base)->where('type', 'withdraw')->sum('amount'),
            'earnings' => (clone $base)->where('type', 'earnings')->sum('amount'),
            'investment' => (clone $base)->where('type', 'investment')->sum('amount'),
        ];

        $query = Transaction::query()->where('user_id', $user->id)->latest();
        if ($type !== 'all') {
            $query->where('type', $type);
        }

        $transactions = $query->get();

        if ($transactions->isEmpty() && in_array($type, ['all', 'deposit', 'earnings', 'withdraw'], true)) {
            $fallback = collect();
            if (in_array($type, ['all', 'deposit'], true) && (float) $user->total_deposits > 0) {
                $fallback->push((object) ['type' => 'deposit', 'title' => 'Account deposit', 'details' => 'Total deposits', 'amount' => $user->total_deposits, 'status' => 'Completed', 'created_at' => $user->created_at]);
            }
            if (in_array($type, ['all', 'earnings'], true) && (float) $user->total_profit > 0) {
                $fallback->push((object) ['type' => 'earnings', 'title' => 'Trading profit', 'details' => 'Total earnings', 'amount' => $user->total_profit, 'status' => 'Credited', 'created_at' => $user->created_at]);
            }
            if (in_array($type, ['all', 'withdraw'], true) && (float) $user->total_withdrawals > 0) {
                $fallback->push((object) ['type' => 'withdraw', 'title' => 'Withdrawal', 'details' => 'Total withdrawals', 'amount' => $user->total_withdrawals, 'status' => 'Completed', 'created_at' => $user->created_at]);
            }
            $transactions = $fallback;
        }

        return view('dashboard.transactions', compact('transactions', 'type', 'totals'));
    })->name('transactions');
    Route::get('/reset-password', fn () => view('dashboard.profile'))->name('settings');
    Route::put('/profile', function (Request $request) {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username,'.$user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'country' => ['nullable', 'string', 'max:255'],
        ]);
        $user->fill($validated)->save();

        return back()->with('toast', 'Profile updated successfully.')->with('toast_type', 'success');
    })->name('profile.update');
    Route::put('/profile/password', function (Request $request) {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);
        $request->user()->update(['password' => $validated['password']]);

        return back()->with('toast', 'Password updated successfully.')->with('toast_type', 'success');
    })->name('profile.password');

    Route::post('/admin/impersonation/leave', [AdminImpersonationController::class, 'destroy'])->name('admin.impersonation.leave');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/email', [AdminEmailController::class, 'createUser'])->name('users.email.create');
        Route::post('/users/{user}/email', [AdminEmailController::class, 'sendToUser'])->name('users.email.send');
        Route::get('/emails/compose', [AdminEmailController::class, 'createGeneral'])->name('emails.compose');
        Route::post('/emails/send-all', [AdminEmailController::class, 'sendToAll'])->name('emails.send-all');
        Route::post('/users/{user}/impersonate', [AdminUserController::class, 'impersonate'])->name('users.impersonate');
        Route::patch('/users/{user}/status', [AdminUserController::class, 'toggleStatus'])->name('users.status');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/transactions', [AdminUserController::class, 'storeTransaction'])->name('users.transactions.store');
        Route::get('/requests', [AdminTransactionController::class, 'index'])->name('requests.index');
        Route::get('/withdraw/pending', fn () => redirect()->route('admin.requests.index', ['type' => 'withdraw', 'status' => 'Pending']))->name('withdraw.pending');
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions', [AdminTransactionController::class, 'store'])->name('transactions.store');
        Route::patch('/transactions/{transaction}', [AdminTransactionController::class, 'update'])->name('transactions.update');
        Route::get('/profile', fn () => view('admin.profile'))->name('profile');
    });
});

Route::get('/{slug}', function (string $slug) {
    if ($slug === 'why-mirexridge') {
        return view('pages.why-mirexridge');
    }

    if ($slug === 'products') {
        return view('pages.products');
    }

    if ($slug === 'platforms') {
        return view('pages.platforms');
    }

    if ($slug === 'pricing') {
        return view('pages.pricing');
    }

    if ($slug === 'support') {
        return view('pages.support');
    }

    $pages = [
        'why-mirexridge' => ['title' => 'Why MirexBroker', 'eyebrow' => 'Why MirexBroker', 'heading' => 'Lower Costs. Better Returns.', 'lead' => 'MirexBroker gives traders and investors access to global markets, powerful platforms, and competitive pricing built for performance.', 'items' => ['Global market access across stocks, options, futures, currencies, bonds, and funds', 'Powerful desktop, web, and mobile trading platforms', 'Transparent pricing and margin rates designed for active and long-term investors', 'Security and risk practices built to protect client assets']],
        'products' => ['title' => 'Products', 'eyebrow' => 'Products', 'heading' => 'Access Global Products in One Platform', 'lead' => 'Trade and invest across major asset classes from a single MirexBroker account.', 'items' => ['Stocks & ETFs', 'Options & Futures', 'Currencies & Metals', 'Bonds, Mutual Funds & More']],
        'platforms' => ['title' => 'Platforms', 'eyebrow' => 'Platforms', 'heading' => 'Institutional-Grade Tools. Built for You.', 'lead' => 'Use fast, reliable platforms built for precision and insight on desktop, web, and mobile.', 'items' => ['MirexBroker Desktop', 'Client Portal', 'MirexBroker Mobile', 'Trader Workstation']],
        'pricing' => ['title' => 'Pricing', 'eyebrow' => 'Pricing', 'heading' => 'Pricing for Any Trading Style', 'lead' => 'Simple, competitive pricing with low commissions, margin rates, and strong cash interest.', 'items' => ['Low commissions for active traders', 'Simple pricing for occasional traders', 'Competitive margin rates', 'Interest on eligible uninvested cash']],
        'education' => ['title' => 'Education', 'eyebrow' => 'Education', 'heading' => 'Learn. Practice. Trade.', 'lead' => 'Build confidence with market education, platform guides, and practical trading resources.', 'items' => ['Trading lessons and courses', 'Webinars and market commentary', 'Platform how-to guides', 'Glossary and market concepts']],
        'support' => ['title' => 'Support', 'eyebrow' => 'Support', 'heading' => 'Support When You Need It', 'lead' => 'Get help with accounts, funding, platforms, and trading questions.', 'items' => ['Account opening & funding', 'Platform and trading help', 'Security and account access', 'FAQs and guides']],
        'about' => ['title' => 'About Us', 'eyebrow' => 'About MirexBroker', 'heading' => 'Built for Global Traders', 'lead' => 'MirexBroker combines technology, market access, and strong risk practices to support confident investing.', 'items' => ['Global market access', 'Trusted security practices', 'Innovative trading technology', 'Client-focused service']],
        'awards' => ['title' => 'Awards', 'eyebrow' => 'Recognition', 'heading' => 'Recognized by Industry Leaders', 'lead' => 'MirexBroker is built around the value, tools, and access traders expect.', 'items' => ['Best Online Broker', '#1 Professional Trading', 'Best for Advanced Traders', '#1 Overall Online Broker']],
    ];

    if (isset($pages[$slug])) {
        return view('pages.show', ['page' => $pages[$slug]]);
    }

    $title = Str::of($slug)->replace('-', ' ')->title()->toString();

    return view('pages.show', ['page' => [
        'title' => $title,
        'eyebrow' => 'MirexBroker',
        'heading' => $title,
        'lead' => 'This MirexBroker page is part of the demo experience. Explore our products, platforms, pricing, and account options.',
        'items' => ['Secure account access', 'Global market products', 'Powerful trading platforms', 'Competitive pricing'],
    ]]);
})->where('slug', '[A-Za-z0-9\-]+')->name('page.show');
