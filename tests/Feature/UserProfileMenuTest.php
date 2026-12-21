<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_profile_icon_and_username_dropdown(): void
    {
        $user = User::factory()->create([
            'username' => 'zebra_trader',
            'name' => 'Alice Example',
            'email' => 'alice@example.com',
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('id="user-profile-toggle"', false)
            ->assertSee('id="user-profile-dropdown"', false)
            ->assertSee('aria-label="Open profile menu"', false)
            ->assertSee('data-profile-icon', false)
            ->assertSee('data-profile-initial="Z"', false)
            ->assertSee('numeric-font', false)
            ->assertSee('@zebra_trader')
            ->assertSee('alice@example.com');
    }

    public function test_admin_user_sees_admin_panel_link_in_profile_dropdown(): void
    {
        $admin = User::factory()->create([
            'username' => 'zebra_admin',
            'name' => 'Alice Example',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'))
            ->assertSee('Admin Panel');
    }
}
