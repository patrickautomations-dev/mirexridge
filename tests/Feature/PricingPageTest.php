<?php

namespace Tests\Feature;

use Tests\TestCase;

class PricingPageTest extends TestCase
{
    public function test_pricing_page_renders_funding_plans_without_faq(): void
    {
        $response = $this->get(route('page.show', 'pricing'));

        $response->assertOk()
            ->assertSee('Choose Your Funding Plan')
            ->assertSee('Minimum Funding')
            ->assertSee('Basic plan')
            ->assertSee('Standard plan')
            ->assertSee('Silver plan')
            ->assertSee('Gold plan')
            ->assertSee('Benefit from industry-leading entry prices')
            ->assertSee('Receive even tighter spreads and commissions')
            ->assertSee('Min. Possible Deposit')
            ->assertSee('Max. Possible Deposit')
            ->assertSee('Return of Investment')
            ->assertSee('Referral Bonus')
            ->assertSee('Duration')
            ->assertSee('24 Hours')
            ->assertSee('Instant Deposit and Withdrawal')
            ->assertSee('$500')
            ->assertSee('$999')
            ->assertSee('$1,000')
            ->assertSee('$9,999')
            ->assertSee('$10,000')
            ->assertSee('$49,999')
            ->assertSee('$50,000')
            ->assertSee('$100,000')
            ->assertSee('25%')
            ->assertSee('30%')
            ->assertSee('35%')
            ->assertSee('40%')
            ->assertSee('5%')
            ->assertDontSee('Frequently Asked Questions')
            ->assertDontSee('MirexBroker LITE')
            ->assertDontSee('MirexBroker PRO');
    }
}
