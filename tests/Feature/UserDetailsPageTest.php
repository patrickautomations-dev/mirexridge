<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserDetailsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_details_page_matches_cloned_layout(): void
    {
        $admin = User::factory()->create([
            'username' => 'details_admin',
            'is_admin' => true,
        ]);
        $managedUser = User::factory()->create([
            'username' => 'zebra_trader',
            'name' => 'Zebra Trader',
            'email' => 'zebra@example.com',
            'country' => 'Nigeria',
            'account_type' => 'Standard',
            'balance' => 1430,
            'total_deposits' => 2000,
            'total_withdrawals' => 50,
            'total_profit' => 170,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.show', $managedUser));

        $response->assertOk()
            ->assertSee('Detail User')
            ->assertSee('Zebra Trader')
            ->assertSee(route('admin.users.email.create', $managedUser), false)
            ->assertSee('@zebra_trader')
            ->assertSee('data-user-tabs', false)
            ->assertSee('data-user-tab="overview"', false)
            ->assertSee('data-user-tab="settings"', false)
            ->assertSee('data-user-tab="balance"', false)
            ->assertSee('data-user-tab="referral"', false)
            ->assertSee('data-user-tab="currency"', false)
            ->assertSee('Choosen Account Type')
            ->assertSee('1,430.00$')
            ->assertSee('170.00$')
            ->assertSee('50.00$')
            ->assertSee('Manage User')
            ->assertSee('Manage funds')
            ->assertSee('Deactivate Account')
            ->assertSee('Delete Account')
            ->assertSee('Save profile details')
            ->assertSee('Recent Transactions');
    }

    public function test_user_details_log_links_filter_requests_to_that_user(): void
    {
        $admin = User::factory()->create([
            'username' => 'logs_admin',
            'is_admin' => true,
        ]);
        $managedUser = User::factory()->create([
            'username' => 'managed_trader',
            'name' => 'Managed Trader',
        ]);
        $otherUser = User::factory()->create([
            'username' => 'other_trader',
            'name' => 'Other Trader',
        ]);

        foreach ([
            ['deposit', 'Managed deposit'],
            ['earnings', 'Managed commission'],
            ['investment', 'Managed investment'],
        ] as [$type, $title]) {
            Transaction::create([
                'user_id' => $managedUser->id,
                'type' => $type,
                'title' => $title,
                'amount' => 100,
                'status' => 'Approved',
                'reference' => strtoupper($type).'-MANAGED-'.$title,
            ]);
        }
        Transaction::create([
            'user_id' => $otherUser->id,
            'type' => 'deposit',
            'title' => 'Other deposit',
            'amount' => 250,
            'status' => 'Approved',
            'reference' => 'DEP-OTHER',
        ]);

        $this->actingAs($admin)->get(route('admin.users.show', $managedUser))
            ->assertOk()
            ->assertSee(e(route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'deposit'])), false)
            ->assertSee(e(route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'earnings'])), false)
            ->assertSee(e(route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'investment'])), false);

        $this->actingAs($admin)->get(route('admin.requests.index', ['user_id' => $managedUser->id, 'type' => 'deposit']))
            ->assertOk()
            ->assertSee('Managed Trader')
            ->assertSee('Managed deposit')
            ->assertDontSee('Other deposit')
            ->assertDontSee('Managed commission')
            ->assertDontSee('Managed investment');
    }
}
