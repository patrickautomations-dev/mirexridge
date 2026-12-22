<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAssetsBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_welcome_and_assets_balance_on_the_left(): void
    {
        $user = User::factory()->create([
            'username' => 'assets_user',
            'name' => 'Assets User',
            'balance' => 1430,
            'total_deposits' => 1480,
            'total_withdrawals' => 50,
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Hello, Assets User')
            ->assertSee('👋')
            ->assertSee('Assets Balance')
            ->assertSee('Available Deposit Balance')
            ->assertSee('$1,430.00')
            ->assertSee('$1,480.00')
            ->assertSee('$50.00')
            ->assertSee(route('deposit'))
            ->assertSee(route('invest'))
            ->assertSee(route('withdraw'))
            ->assertSee('xl:grid-cols-[minmax(0,0.9fr)_minmax(0,2fr)]', false)
            ->assertSee('space-y-4 order-1 xl:order-1', false)
            ->assertSee('sm:grid-cols-2 order-2 xl:order-2', false);
    }
}
