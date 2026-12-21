<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUsersIndexPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_users_index_matches_cloned_layout(): void
    {
        $admin = User::factory()->create([
            'username' => 'users_admin',
            'is_admin' => true,
        ]);
        $member = User::factory()->create([
            'username' => 'listed_user',
            'name' => 'Listed User',
            'email' => 'listed@example.com',
            'country' => 'Nigeria',
        ]);

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('All Users')
            ->assertSee('Send Email TO All Users')
            ->assertSee('Search emails username')
            ->assertSee('All users')
            ->assertSee('Active')
            ->assertSee('Deactivated')
            ->assertSee('Username')
            ->assertSee('Full Name')
            ->assertSee('Phone')
            ->assertSee('Email')
            ->assertSee('Country')
            ->assertSee('Status')
            ->assertSee('Action')
            ->assertSee('@listed_user')
            ->assertSee('Listed User')
            ->assertSee('listed@example.com')
            ->assertSee('Nigeria')
            ->assertSee('Details');
    }

    public function test_admin_can_search_users_by_username(): void
    {
        $admin = User::factory()->create([
            'username' => 'users_admin',
            'is_admin' => true,
        ]);
        $member = User::factory()->create([
            'username' => 'listed_user',
        ]);

        $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'listed']))
            ->assertOk()
            ->assertSee('@listed_user')
            ->assertDontSee('@users_admin');
    }

    public function test_deactivated_filter_shows_only_deactivated_users(): void
    {
        $admin = User::factory()->create([
            'username' => 'users_admin',
            'is_admin' => true,
            'is_active' => true,
        ]);
        User::factory()->create([
            'username' => 'listed_user',
            'is_active' => true,
        ]);
        User::factory()->create([
            'username' => 'blocked_user',
            'is_active' => false,
        ]);

        $this->actingAs($admin)->get(route('admin.users.index', ['status' => 'suspended']))
            ->assertOk()
            ->assertSee('@blocked_user')
            ->assertDontSee('@listed_user');
    }
}
