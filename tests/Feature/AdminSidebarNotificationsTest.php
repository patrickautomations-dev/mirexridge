<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSidebarNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_deposits_withdrawals_and_investments_show_sidebar_bells(): void
    {
        $admin = User::factory()->create([
            'username' => 'notify_admin',
            'is_admin' => true,
        ]);
        $member = User::factory()->create([
            'username' => 'notify_member',
        ]);

        foreach (['deposit', 'deposit'] as $index => $type) {
            Transaction::create([
                'user_id' => $member->id,
                'type' => $type,
                'title' => 'Deposit '.$index,
                'amount' => 100,
                'status' => 'Pending',
                'reference' => 'DEP-NOTIFY-'.$index,
            ]);
        }
        Transaction::create([
            'user_id' => $member->id,
            'type' => 'withdraw',
            'title' => 'Withdrawal request',
            'amount' => 50,
            'status' => 'Pending',
            'reference' => 'WDR-NOTIFY-1',
        ]);
        foreach (['investment', 'investment', 'investment'] as $index => $type) {
            Transaction::create([
                'user_id' => $member->id,
                'type' => $type,
                'title' => 'Investment '.$index,
                'amount' => 200,
                'status' => 'Pending',
                'reference' => 'INV-NOTIFY-'.$index,
            ]);
        }
        Transaction::create([
            'user_id' => $member->id,
            'type' => 'deposit',
            'title' => 'Approved deposit',
            'amount' => 300,
            'status' => 'Approved',
            'reference' => 'DEP-NOTIFY-APPROVED',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-notification="deposit" data-notification-count="2"', false)
            ->assertSee('data-notification="withdraw" data-notification-count="1"', false)
            ->assertSee('data-notification="investment" data-notification-count="3"', false);
    }

    public function test_processed_requests_do_not_show_sidebar_bells(): void
    {
        $admin = User::factory()->create([
            'username' => 'notify_admin',
            'is_admin' => true,
        ]);
        $member = User::factory()->create([
            'username' => 'notify_member',
        ]);
        Transaction::create([
            'user_id' => $member->id,
            'type' => 'deposit',
            'title' => 'Processed deposit',
            'amount' => 100,
            'status' => 'Approved',
            'reference' => 'DEP-NOTIFY-OK',
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('data-notification="deposit"', false)
            ->assertDontSee('data-notification="withdraw"', false)
            ->assertDontSee('data-notification="investment"', false);
    }

    public function test_deactivated_accounts_count_shows_on_admin_sidebar(): void
    {
        $admin = User::factory()->create([
            'username' => 'sidebar_admin',
            'is_admin' => true,
        ]);
        User::factory()->count(2)->sequence(
            ['username' => 'deactivated_one'],
            ['username' => 'deactivated_two'],
        )->create(['is_active' => false]);
        User::factory()->count(3)->sequence(
            ['username' => 'active_one'],
            ['username' => 'active_two'],
            ['username' => 'active_three'],
        )->create(['is_active' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-deactivated-count="2"', false);
    }
}
