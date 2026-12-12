@extends('layouts.dashboard', ['title' => 'Stock Trading'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">Markets</p>
            <h1 class="mt-2 text-[30px] font-semibold leading-[1.2] text-white sm:text-[36px]">Stock Trading</h1>
            <p class="mt-2 text-sm text-slate-400">Track live stock prices, analyze charts, and monitor market movers.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('deposit') }}" class="rounded-lg bg-[#d1111c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#b50e18]">Fund Account</a>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
        <div class="tradingview-widget-container">
            <div class="tradingview-widget-container__widget"></div>
            <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js" async>
            {
              "symbols": [
                {"proName":"NASDAQ:AAPL","title":"Apple"},
                {"proName":"NASDAQ:MSFT","title":"Microsoft"},
                {"proName":"NASDAQ:NVDA","title":"NVIDIA"},
                {"proName":"NASDAQ:TSLA","title":"Tesla"},
                {"proName":"NASDAQ:AMZN","title":"Amazon"},
                {"proName":"NASDAQ:META","title":"Meta"},
                {"proName":"NYSE:JPM","title":"JPMorgan"}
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

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-white">Live Stock Chart</h2>
                    <p class="text-xs text-slate-400">Advanced chart with symbol search and indicators</p>
                </div>
                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-xs font-semibold text-emerald-400">Live</span>
            </div>
            <div class="p-2 flex-1 min-h-[560px] h-[560px]">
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
                      "details": true,
                      "calendar": false,
                      "support_host": "https://www.tradingview.com"
                    }
                    </script>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden flex flex-col">
            <div class="border-b border-white/10 px-5 py-4">
                <h2 class="text-base font-bold text-white">Symbol Info</h2>
                <p class="text-xs text-slate-400">Key price data</p>
            </div>
            <div class="p-2">
                <div class="tradingview-widget-container">
                    <div class="tradingview-widget-container__widget"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-symbol-info.js" async>
                    {
                      "symbol": "NASDAQ:AAPL",
                      "width": "100%",
                      "locale": "en",
                      "colorTheme": "dark",
                      "isTransparent": true
                    }
                    </script>
                </div>
            </div>
            <div class="border-t border-white/10 px-5 py-4">
                <h3 class="text-sm font-bold text-white">Quick Trade</h3>
                <p class="mt-1 text-xs text-slate-400">Fund your account to start trading stocks.</p>
            </div>
            <div class="px-5 pb-5 space-y-3 mt-auto">
                <a href="{{ route('deposit') }}" class="block w-full rounded-lg bg-[#d1111c] px-4 py-3 text-center text-sm font-bold text-white transition hover:bg-[#b50e18]">Deposit</a>
                <a href="{{ route('invest') }}" class="block w-full rounded-lg bg-white/10 px-4 py-3 text-center text-sm font-bold text-white transition hover:bg-white/15">View Investment Plans</a>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-white/10 bg-[#1f2638] overflow-hidden">
        <div class="border-b border-white/10 px-5 py-4">
            <h2 class="text-base font-bold text-white">Stock Market Screener</h2>
            <p class="text-xs text-slate-400">Scan and filter stocks by performance and fundamentals</p>
        </div>
        <div class="p-2 min-h-[520px]">
            <div class="tradingview-widget-container">
                <div class="tradingview-widget-container__widget"></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-screener.js" async>
                {
                  "width": "100%",
                  "height": 520,
                  "defaultColumn": "overview",
                  "defaultScreen": "most_capitalized",
                  "market": "america",
                  "showToolbar": true,
                  "colorTheme": "dark",
                  "locale": "en",
                  "isTransparent": true
                }
                </script>
            </div>
        </div>
    </div>
</div>
@endsection
