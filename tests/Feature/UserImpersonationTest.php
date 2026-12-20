<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserImpersonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_impersonate_a_user_and_return_to_admin_account(): void
    {
        $admin = User::factory()->create([
            'username' => 'impersonation_admin',
            'is_admin' => true,
        ]);
        $user = User::factory()->create([
            'username' => 'impersonated_user',
        ]);

        $this->actingAs($admin)->post(route('admin.users.impersonate', $user))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('impersonator_id', $admin->id);

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.impersonation.leave'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionMissing('impersonator_id');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_user_details_page_has_impersonate_action(): void
    {
        $admin = User::factory()->create([
            'username' => 'details_admin',
            'is_admin' => true,
        ]);
        $user = User::factory()->create([
            'username' => 'details_user',
        ]);

        $this->actingAs($admin)->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSee(route('admin.users.impersonate', $user), false)
            ->assertSee('Login As User');
    }

    public function test_non_admin_cannot_impersonate_a_user(): void
    {
        $user = User::factory()->create([
            'username' => 'regular_user',
            'is_admin' => false,
        ]);
        $target = User::factory()->create([
            'username' => 'target_user',
        ]);

        $this->actingAs($user)->post(route('admin.users.impersonate', $target))
            ->assertForbidden();

        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cannot_impersonate_a_user(): void
    {
        $target = User::factory()->create([
            'username' => 'target_user',
        ]);

        $this->post(route('admin.users.impersonate', $target))
            ->assertRedirect(route('login'));
    }

    public function test_leaving_without_an_active_impersonation_keeps_current_account(): void
    {
        $user = User::factory()->create([
            'username' => 'current_user',
        ]);

        $this->actingAs($user)->post(route('admin.impersonation.leave'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
