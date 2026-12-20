<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_cloned_stat_cards_and_user_table(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_clone',
            'name' => 'Admin Clone',
            'is_admin' => true,
        ]);
        $member = User::factory()->create([
            'username' => 'clone_member',
            'name' => 'Clone Member',
            'email' => 'member@example.com',
            'country' => 'Nigeria',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Total Invest')
            ->assertSee('Total Interest Amount')
            ->assertSee('Total Active User')
            ->assertSee('Total Pending Invest')
            ->assertSee('Total User')
            ->assertSee('Total Pending Withdraw')
            ->assertSee('Newest registered accounts.')
            ->assertSee('@clone_member')
            ->assertSee('member@example.com')
            ->assertSee('Nigeria');
    }

    public function test_non_admin_cannot_view_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'username' => 'regular_user',
            'is_admin' => false,
        ]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}
