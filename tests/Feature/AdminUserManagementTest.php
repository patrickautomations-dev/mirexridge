<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_deactivate_and_activate_a_user(): void
    {
        $admin = User::factory()->create([
            'username' => 'manage_admin',
            'is_admin' => true,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'username' => 'managed_user',
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $user))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $user->fresh()))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
        ]);
    }

    public function test_deactivated_user_cannot_log_in(): void
    {
        User::factory()->create([
            'username' => 'inactive_user',
            'is_admin' => false,
            'is_active' => false,
        ]);

        $response = $this->post(route('login.store'), [
            'username' => 'inactive_user',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_deactivated_authenticated_user_is_logged_out(): void
    {
        $user = User::factory()->create([
            'username' => 'active_then_blocked',
            'is_admin' => false,
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_delete_a_user_account(): void
    {
        $admin = User::factory()->create([
            'username' => 'delete_admin',
            'is_admin' => true,
            'is_active' => true,
        ]);
        $user = User::factory()->create([
            'username' => 'delete_me',
            'is_admin' => false,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_deactivate_or_delete_self(): void
    {
        $admin = User::factory()->create([
            'username' => 'self_admin',
            'is_admin' => true,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.status', $admin))
            ->assertRedirect();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }
}
