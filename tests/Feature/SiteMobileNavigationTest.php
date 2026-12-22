<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteMobileNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_replace_mobile_open_account_button_with_hamburger_menu(): void
    {
        foreach (['why-mirexridge', 'products', 'platforms', 'pricing', 'support'] as $slug) {
            $response = $this->get(route('page.show', $slug));

            $response->assertOk()
                ->assertSee('data-mobile-menu-toggle', false)
                ->assertSee('id="mobile-menu"', false)
                ->assertSee('.nav-actions .login,.nav-actions .btn-primary{display:none}.menu-toggle{display:inline-block}', false)
                ->assertSee('class="mobile-menu-actions"', false)
                ->assertSee('Open Account');
        }
    }

    public function test_products_fraction_table_is_horizontally_scrollable(): void
    {
        $response = $this->get(route('page.show', 'products'));

        $response->assertOk()
            ->assertSee('class="fraction-table-wrap"', false)
            ->assertSee('class="fraction-table"', false)
            ->assertSee('.fraction-table-wrap{overflow-x:auto;max-width:100%;-webkit-overflow-scrolling:touch', false)
            ->assertSee('.fraction-table{width:100%;min-width:520px', false)
            ->assertSee('Fractional Share %');
    }
}
