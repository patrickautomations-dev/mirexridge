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
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-xl border border-white/10 bg-[#232a3d] p-5 shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">{{ $stat['label'] }}</p>
                        <p class="mt-3 text-3xl font-extrabold text-white">${{ number_format((float)$stat['value'], 2) }}</p>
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

    <!-- Account / Activity -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
            <div class="border-b border-white/10 px-5 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">Recent Activity</h2>
                    <p class="text-xs text-slate-400">Your latest account transactions</p>
                </div>
                <a href="{{ route('transactions') }}" class="text-xs font-semibold text-[#ff6b7a] hover:text-white">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-white/5 text-left text-xs uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Type</th>
                            <th class="px-5 py-3">Details</th>
                            <th class="px-5 py-3">Amount</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-slate-300">
                        <tr>
                            <td class="px-5 py-4 font-medium text-white">Deposit</td>
                            <td class="px-5 py-4">Account funding</td>
                            <td class="px-5 py-4 text-emerald-400">+${{ number_format((float)($user->total_deposits ?? 0), 2) }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-400">Completed</span></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4 font-medium text-white">Profit</td>
                            <td class="px-5 py-4">Trading profit</td>
                            <td class="px-5 py-4 text-emerald-400">+${{ number_format((float)($user->total_profit ?? 0), 2) }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-400">Credited</span></td>
                        </tr>
                        <tr>
                            <td class="px-5 py-4 font-medium text-white">Withdrawal</td>
                            <td class="px-5 py-4">No recent withdrawals</td>
                            <td class="px-5 py-4 text-slate-400">${{ number_format((float)($user->total_withdrawals ?? 0), 2) }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-slate-500/15 px-2.5 py-1 text-xs font-semibold text-slate-300">None</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Account Summary</h2>
                <p class="text-xs text-slate-400">Your MirexRidge profile</p>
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
@endsection
