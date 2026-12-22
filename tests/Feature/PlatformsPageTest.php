<?php

namespace Tests\Feature;

use Tests\TestCase;

class PlatformsPageTest extends TestCase
{
    public function test_platforms_page_renders_cloned_platform_suite_and_comparison(): void
    {
        $response = $this->get(route('page.show', 'platforms'));

        $response->assertOk()
            ->assertSee('Trade Global Markets with Professional Tools')
            ->assertSee('Trade Seamlessly Across All Devices')
            ->assertSee('MirexBroker Desktop')
            ->assertSee('Client Portal')
            ->assertSee('MirexBroker Mobile')
            ->assertSee('MirexBroker Pro Terminal')
            ->assertSee('MirexBroker Global')
            ->assertSee('MirexBroker APIs')
            ->assertSee('MirexBroker Event Markets')
            ->assertSee('MirexBroker Impact')
            ->assertSee('Crypto, Forex, and Every Major Market in One Place')
            ->assertSee('Cryptocurrencies')
            ->assertSee('Forex / Spot Currencies')
            ->assertSee('Cryptocurrencies (BTC, ETH, USDT & More)')
            ->assertSee('EUR/USD')
            ->assertSee('Supported Investment Products')
            ->assertSee('AI and Decision Support')
            ->assertSee('Options Tools')
            ->assertSee('Portfolio Management Tools')
            ->assertSee('images/platforms/desktop.png', false)
            ->assertSee('images/platforms/client-portal.png', false)
            ->assertSee('images/platforms/mobile.png', false)
            ->assertSee('images/platforms/workstation.png', false)
            ->assertSee('images/platforms/global.png', false)
            ->assertSee('images/platforms/apis.png', false)
            ->assertSee('images/platforms/event-markets.png', false)
            ->assertSee('images/platforms/impact.png', false);

        foreach (['desktop.png', 'client-portal.png', 'mobile.png', 'workstation.png', 'global.png', 'apis.png', 'event-markets.png', 'impact.png'] as $image) {
            $this->assertFileExists(public_path('images/platforms/'.$image));
        }
    }
}
