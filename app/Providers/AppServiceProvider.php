<?php

namespace App\Providers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ViewFacade::composer('layouts.admin', function (View $view): void {
            $counts = Transaction::query()
                ->selectRaw('type, COUNT(*) as aggregate')
                ->where('status', 'Pending')
                ->whereIn('type', ['deposit', 'withdraw', 'investment'])
                ->groupBy('type')
                ->pluck('aggregate', 'type');

            $view->with([
                'adminNotificationCounts' => [
                    'deposit' => (int) ($counts['deposit'] ?? 0),
                    'withdraw' => (int) ($counts['withdraw'] ?? 0),
                    'investment' => (int) ($counts['investment'] ?? 0),
                ],
                'adminDeactivatedUsersCount' => User::query()->where('is_active', false)->count(),
            ]);
        });
    }
}
