<?php

namespace Tests\Feature;

use Tests\TestCase;

class PricingPageTest extends TestCase
{
    public function test_pricing_page_renders_plans_rates_and_comparison(): void
    {
        $response = $this->get(route('page.show', 'pricing'));

        $response->assertOk()
            ->assertSee('Keep More of Your Returns')
            ->assertSee('Trade More for Less With Clear, Low Commissions')
            ->assertSee('Choose Your Pricing Plan')
            ->assertSee('MirexRidge LITE')
            ->assertSee('MirexRidge PRO')
            ->assertSee('USD 3.38%')
            ->assertSee('USD 4.38%')
            ->assertSee('USD 2.38%')
            ->assertSee('USD 6.38%')
            ->assertSee('$0.005')
            ->assertSee('Which Plan Is Best for You?')
            ->assertSee('Frequently Asked Questions');
    }
}
