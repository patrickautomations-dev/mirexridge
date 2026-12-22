@extends('layouts.dashboard')

@section('content')
<div class="space-y-6">
    <!-- TradingView Ticker Tape -->
    <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
              "symbols": [
                {"proName":"FOREXCOM:SPXUSD","title":"S&P 500"},
                {"proName":"FOREXCOM:NSXUSD","title":"US 100"},
                {"proName":"FX_IDC:EURUSD","title":"EUR/USD"},
                {"proName":"BITSTAMP:BTCUSD","title":"Bitcoin"},
                {"proName":"BITSTAMP:ETHUSD","title":"Ethereum"},
                {"proName":"NASDAQ:AAPL","title":"Apple"},
                {"proName":"NASDAQ:TSLA","title":"Tesla"}
              ],
              "showSymbolLogo": true,
              "isTransparent": true,
              "displayMode": "adaptive",
              "colorTheme": "dark",
              "locale": "en"
            }
            </script>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,2fr)]">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 order-2 xl:order-2">
            @foreach($stats as $stat)
                <div class="rounded-xl border border-white/10 bg-[#232a3d] p-5 shadow-lg">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $stat['label'] }}</p>
                            <p class="numeric-font mt-3 text-3xl font-extrabold text-white">${{ number_format((float) $stat['value'], 2) }}</p>
                            <p class="mt-2 text-xs text-emerald-400">Live account overview</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br {{ $stat['color'] }} text-white shadow">
                            @if($stat['icon'] === 'wallet')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 7h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/><path d="M16 12h4"/></svg>
                            @elseif($stat['icon'] === 'profit')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h6v6"/></svg>
                            @elseif($stat['icon'] === 'deposit')
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M5 21h14"/></svg>
                            @else
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 21V9"/><path d="M7 13l5-5 5 5"/><path d="M5 3h14"/></svg>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-4 order-1 xl:order-1">
            <div class="relative overflow-hidden rounded-xl border border-white/10 bg-[#232a3d] p-5 shadow-lg">
                <div class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-[#d1111c]/20 blur-2xl"></div>
                <div class="relative">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Welcome</p>
                    <h2 class="mt-2 text-2xl font-extrabold text-white">Hello, {{ $user->name ?? $user->username ?? 'there' }} <span class="inline-block">👋</span></h2>
                    <p class="mt-2 text-xs text-slate-400">Here's what's happening with your account today.</p>
                </div>
            </div>

            <div class="rounded-xl border border-white/10 bg-[#1f2638] p-6 shadow-lg">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Assets Balance</p>
                        <p class="mt-2 text-xs font-semibold text-slate-300">Available Deposit Balance</p>
                        <p class="numeric-font mt-2 text-4xl font-bold tracking-tight text-white">${{ number_format((float) ($user->balance ?? 0), 2) }}</p>
                    </div>
                    <span class="rounded-full border border-white/20 px-3 py-1 text-[10px] font-bold text-slate-300">USD</span>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">In</p>
                        <p class="numeric-font mt-1 text-lg font-bold text-white">${{ number_format((float) ($user->total_deposits ?? 0), 2) }}</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Out</p>
                        <p class="numeric-font mt-1 text-lg font-bold text-white">${{ number_format((float) ($user->total_withdrawals ?? 0), 2) }}</p>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-3 gap-2">
                    <a href="{{ route('deposit') }}" class="rounded-lg bg-[#d1111c] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#b50e18]">Deposit</a>
                    <a href="{{ route('invest') }}" class="rounded-lg bg-[#315cf0] px-3 py-2.5 text-center text-xs font-bold text-white transition hover:bg-[#2549c4]">Invest</a>
                    <a href="{{ route('withdraw') }}" class="rounded-lg border border-white/20 px-3 py-2.5 text-center text-xs font-bold text-white transition hover:border-white/40 hover:bg-white/5">Withdraw</a>
                </div>
            </div>
        </div>
    </div>

    <section class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden" aria-labelledby="portfolio-performance-heading">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 px-5 py-4">
            <div>
                <h2 id="portfolio-performance-heading" class="text-base font-bold text-white">Portfolio Performance</h2>
                <p class="text-xs text-slate-400">Cumulative portfolio value from approved account activity</p>
            </div>
            <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-400">All time</span>
        </div>
        <div class="p-5">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Current value</p>
                    <p class="mt-2 text-3xl font-extrabold text-white">${{ number_format((float) $performanceChart['end'], 2) }}</p>
                </div>
                <div class="flex items-center gap-2 rounded-lg px-3 py-2 {{ $performanceChart['isPositive'] ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400' }}">
                    <svg class="h-4 w-4 {{ $performanceChart['isPositive'] ? '' : 'rotate-180' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 15l7-7 7 7"/></svg>
                    <span class="text-sm font-bold">{{ $performanceChart['isPositive'] ? '+' : '-' }}${{ number_format(abs((float) $performanceChart['change']), 2) }}</span>
                    <span class="text-xs font-semibold opacity-80">{{ $performanceChart['changePercent'] >= 0 ? '+' : '' }}{{ number_format((float) $performanceChart['changePercent'], 1) }}%</span>
                </div>
            </div>
            <div class="relative h-[280px] w-full" data-portfolio-chart-wrap>
                <svg id="portfolio-performance-chart" class="h-full w-full" viewBox="0 0 800 260" preserveAspectRatio="none" role="img" aria-label="Portfolio value over time">
                    <defs>
                        <linearGradient id="portfolio-performance-fill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="{{ $performanceChart['gradientTopColor'] }}"></stop>
                            <stop offset="100%" stop-color="rgba(31,38,56,0)"></stop>
                        </linearGradient>
                    </defs>
                    @foreach($performanceChart['gridLines'] as $gridLine)
                        <line x1="52" y1="{{ $gridLine['y'] }}" x2="782" y2="{{ $gridLine['y'] }}" stroke="rgba(148,163,184,.14)" stroke-width="1"></line>
                        <text x="6" y="{{ $gridLine['y'] + 4 }}" fill="#64748b" font-size="11">{{ $gridLine['label'] }}</text>
                    @endforeach
                    <path class="portfolio-wave-area" d="{{ $performanceChart['areaPath'] }}" fill="url(#portfolio-performance-fill)"></path>
                    <path class="portfolio-wave-line" d="{{ $performanceChart['linePath'] }}" pathLength="1" fill="none" stroke="{{ $performanceChart['strokeColor'] }}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"></path>
                    @foreach($performanceChart['points'] as $point)
                        <circle class="portfolio-wave-point cursor-pointer" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="#1f2638" stroke="{{ $performanceChart['strokeColor'] }}" stroke-width="2" vector-effect="non-scaling-stroke" data-date="{{ $point['date'] }}" data-value="{{ $point['label'] }}">
                            <title>{{ $point['date'] }}: {{ $point['label'] }}</title>
                        </circle>
                    @endforeach
                    @foreach($performanceChart['xLabels'] as $xLabel)
                        <text x="{{ $xLabel['x'] }}" y="{{ $xLabel['y'] }}" text-anchor="{{ $xLabel['anchor'] }}" fill="#64748b" font-size="11">{{ $xLabel['label'] }}</text>
                    @endforeach
                </svg>
                <div id="portfolio-performance-tooltip" class="pointer-events-none absolute hidden -translate-x-1/2 -translate-y-[130%] rounded-lg border border-white/10 bg-[#111827] px-3 py-2 text-xs text-white shadow-lg"></div>
            </div>
            @if(! $performanceChart['hasActivity'])
                <p class="mt-3 rounded-lg border border-dashed border-white/20 px-4 py-4 text-center text-xs text-slate-400">No approved account activity yet. Your portfolio value will appear here once activity is recorded.</p>
            @endif
        </div>
    </section>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-white">Market Overview</h2>
                    <p class="text-xs text-slate-400">Live price action and trading chart</p>
                </div>
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-400">Live</span>
            </div>
            <div class="p-2 flex-1 min-h-[460px] h-[460px]">
                <div class="tradingview-widget-container" style="height:100%;width:100%">
                    <div class="tradingview-widget-container__widget" style="height:100%;width:100%"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
                    {
                      "autosize": true,
                      "symbol": "NASDAQ:AAPL",
                      "interval": "D",
                      "timezone": "Etc/UTC",
                      "theme": "dark",
                      "style": "1",
                      "locale": "en",
                      "backgroundColor": "rgba(31,38,56,1)",
                      "allow_symbol_change": true,
                      "calendar": false,
                      "hide_top_toolbar": false,
                      "hide_legend": false,
                      "save_image": false,
                      "support_host": "https://www.tradingview.com"
                    }
                    </script>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden flex flex-col">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Market Watch</h2>
                <p class="text-xs text-slate-400">Top assets and live prices</p>
            </div>
            <div class="p-2 flex-1 min-h-[460px] h-[460px]">
                <div class="tradingview-widget-container" style="height:100%;width:100%">
                    <div class="tradingview-widget-container__widget" style="height:100%;width:100%"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-market-overview.js" async>
                    {
                      "colorTheme": "dark",
                      "dateRange": "12M",
                      "showChart": true,
                      "locale": "en",
                      "isTransparent": true,
                      "showSymbolLogo": true,
                      "width": "100%",
                      "height": "100%",
                      "tabs": [
                        {"title":"Crypto","symbols":[{"s":"BITSTAMP:BTCUSD","d":"Bitcoin"},{"s":"BITSTAMP:ETHUSD","d":"Ethereum"},{"s":"BINANCE:SOLUSDT","d":"Solana"}]},
                        {"title":"Forex","symbols":[{"s":"FX:EURUSD","d":"EUR/USD"},{"s":"FX:GBPUSD","d":"GBP/USD"},{"s":"FX:USDJPY","d":"USD/JPY"}]},
                        {"title":"Stocks","symbols":[{"s":"NASDAQ:AAPL","d":"Apple"},{"s":"NASDAQ:TSLA","d":"Tesla"},{"s":"NASDAQ:NVDA","d":"NVIDIA"}]}
                      ]
                    }
                    </script>
                </div>
            </div>
        </div>
    </div>

    <!-- More Widgets -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Forex Cross Rates</h2>
                <p class="text-xs text-slate-400">Live foreign exchange rates</p>
            </div>
            <div class="p-2">
                <div class="tradingview-widget-container">
                    <div class="tradingview-widget-container__widget"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-forex-cross-rates.js" async>
                    {
                      "width": "100%",
                      "height": 340,
                      "currencies": ["EUR","USD","JPY","GBP","CHF","AUD","CAD","NZD"],
                      "isTransparent": true,
                      "colorTheme": "dark",
                      "locale": "en"
                    }
                    </script>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Crypto Heatmap</h2>
                <p class="text-xs text-slate-400">Crypto market performance</p>
            </div>
            <div class="p-2">
                <div class="tradingview-widget-container">
                    <div class="tradingview-widget-container__widget"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-crypto-coins-heatmap.js" async>
                    {
                      "dataSource": "Crypto",
                      "blockSize": "market_cap_calc",
                      "blockColor": "change",
                      "locale": "en",
                      "symbolUrl": "",
                      "colorTheme": "dark",
                      "hasTopBar": false,
                      "isDataSetEnabled": false,
                      "isZoomEnabled": true,
                      "hasSymbolTooltip": true,
                      "isMonoSize": false,
                      "width": "100%",
                      "height": 340
                    }
                    </script>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1">

        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Account Summary</h2>
                <p class="text-xs text-slate-400">Your MirexBroker profile</p>
            </div>
            <div class="p-5 space-y-4 text-sm">
                <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                    <span class="text-slate-400">Name</span>
                    <span class="font-semibold text-white text-right">{{ $user->name }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                    <span class="text-slate-400">Username</span>
                    <span class="font-semibold text-white">{{ $user->username }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                    <span class="text-slate-400">Account Type</span>
                    <span class="font-semibold text-white">{{ $user->account_type ?? 'Individual' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4 border-b border-white/5 pb-3">
                    <span class="text-slate-400">Country</span>
                    <span class="font-semibold text-white">{{ $user->country ?: '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-slate-400">Status</span>
                    <span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-400">Active</span>
                </div>
                <div class="pt-2 grid grid-cols-2 gap-3">
                    <a href="{{ route('deposit') }}" class="rounded-lg bg-[#d1111c] px-4 py-2.5 text-center font-bold text-white hover:bg-[#b50e18]">Deposit</a>
                    <a href="{{ route('withdraw') }}" class="rounded-lg bg-white/10 px-4 py-2.5 text-center font-bold text-white hover:bg-white/15">Withdraw</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
(function () {
    const chart = document.getElementById('portfolio-performance-chart');
    const tooltip = document.getElementById('portfolio-performance-tooltip');
    const wrapper = document.querySelector('[data-portfolio-chart-wrap]');

    if (!chart || !tooltip || !wrapper) {
        return;
    }

    chart.querySelectorAll('.portfolio-wave-point').forEach(function (point) {
        point.addEventListener('mouseenter', function () {
            const pointRect = point.getBoundingClientRect();
            const wrapperRect = wrapper.getBoundingClientRect();

            tooltip.textContent = point.dataset.date + ' · ' + point.dataset.value;
            tooltip.style.left = (pointRect.left - wrapperRect.left + pointRect.width / 2) + 'px';
            tooltip.style.top = (pointRect.top - wrapperRect.top) + 'px';
            tooltip.classList.remove('hidden');
        });

        point.addEventListener('mouseleave', function () {
            tooltip.classList.add('hidden');
        });
    });
})();
</script>
@endsection
