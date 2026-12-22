<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductsPageTest extends TestCase
{
    public function test_products_page_renders_cloned_stock_trading_content(): void
    {
        $response = $this->get(route('page.show', 'products'));

        $response->assertOk()
            ->assertSee('Trade Stocks Globally from a Single Screen')
            ->assertSee('>Crypto</a>', false)
            ->assertSee('>Forex</a>', false)
            ->assertSee('Trade BTC, ETH, USDT, and other supported crypto assets')
            ->assertSee('Access major, minor, and emerging-market forex pairs')
            ->assertSee('The MirexBroker Advantage', false)
            ->assertSee('Choose the Plan That Fits Your Deposit')
            ->assertSee('Basic plan')
            ->assertSee('Standard plan')
            ->assertSee('Silver plan')
            ->assertSee('Gold plan')
            ->assertSee('Fractional Shares Let You Invest Regardless of Share Price')
            ->assertSee('images/products/hero-products.png', false)
            ->assertSee('images/products/desktop-device.png', false)
            ->assertSee('images/products/short-stock-search.png', false)
            ->assertSee('images/products/yield-enhancement.jpg', false)
            ->assertSee('images/products/about-stocks.jpg', false)
            ->assertSee('images/products/stocks-team.jpg', false);

        foreach (['hero-products.png', 'desktop-device.png', 'short-stock-search.png', 'yield-enhancement.jpg', 'about-stocks.jpg', 'stocks-team.jpg'] as $image) {
            $this->assertFileExists(public_path('images/products/'.$image));
        }
    }
}
