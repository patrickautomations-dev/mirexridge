<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPerformanceChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_portfolio_performance_chart_from_approved_activity(): void
    {
        $user = User::factory()->create([
            'username' => 'portfolio_trader',
            'name' => 'Portfolio Trader',
        ]);

        $this->createApprovedTransaction($user, 'deposit', 1000, now()->subDays(3));
        $this->createApprovedTransaction($user, 'investment', 200, now()->subDays(2));
        $this->createApprovedTransaction($user, 'earnings', 80, now()->subDay());
        $this->createApprovedTransaction($user, 'withdraw', 50, now());

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Portfolio Performance')
            ->assertSee('id="portfolio-performance-chart"', false)
            ->assertSee('$1,030.00')
            ->assertViewHas('performanceChart', function (array $chart): bool {
                return $chart['end'] === 1030.0
                    && $chart['change'] === 30.0
                    && $chart['isPositive'] === true
                    && $chart['hasActivity'] === true
                    && count($chart['points']) === 3
                    && str_contains($chart['linePath'], ' C');
            });
    }

    public function test_dashboard_shows_empty_state_when_there_is_no_approved_activity(): void
    {
        $user = User::factory()->create([
            'username' => 'new_trader',
            'name' => 'New Trader',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Portfolio Performance')
            ->assertSee('No approved account activity yet.')
            ->assertViewHas('performanceChart', function (array $chart): bool {
                return $chart['end'] === 0.0
                    && $chart['hasActivity'] === false
                    && count($chart['points']) === 1;
            });
    }

    private function createApprovedTransaction(User $user, string $type, float $amount, Carbon $occurredAt): void
    {
        $transaction = $user->transactions()->create([
            'type' => $type,
            'title' => ucfirst($type),
            'amount' => $amount,
            'status' => 'Approved',
        ]);

        $transaction->forceFill([
            'created_at' => $occurredAt,
            'updated_at' => $occurredAt,
        ])->save();
    }
}
