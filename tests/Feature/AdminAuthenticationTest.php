<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_admin_signup_becomes_admin_even_when_normal_users_exist(): void
    {
        User::factory()->create([
            'username' => 'normal_user',
            'is_admin' => false,
        ]);

        $response = $this->post(route('admin.register.store'), [
            'first_name' => 'First',
            'last_name' => 'Admin',
            'email' => 'first-admin@example.com',
            'phone' => '+2348000000001',
            'country' => 'Nigeria',
            'username' => 'first_admin',
            'password' => 'adminpass123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'username' => 'first_admin',
            'email' => 'first-admin@example.com',
            'is_admin' => true,
        ]);
    }

    public function test_second_admin_signup_is_rejected(): void
    {
        User::factory()->create([
            'username' => 'existing_admin',
            'is_admin' => true,
        ]);

        $this->post(route('admin.register.store'), [
            'first_name' => 'Second',
            'last_name' => 'Admin',
            'email' => 'second-admin@example.com',
            'phone' => '+2348000000002',
            'username' => 'second_admin',
            'password' => 'adminpass123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['username' => 'second_admin']);
    }

    public function test_admin_login_accepts_admin_and_rejects_normal_user(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_login',
            'is_admin' => true,
        ]);
        $normalUser = User::factory()->create([
            'username' => 'normal_login',
            'is_admin' => false,
        ]);

        $this->post(route('admin.login.store'), [
            'username' => 'admin_login',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'));
        $this->assertGuest();

        $this->post(route('admin.login.store'), [
            'username' => 'normal_login',
            'password' => 'password',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_normal_signup_does_not_grant_admin_access(): void
    {
        $this->post(route('register.store'), [
            'first_name' => 'Normal',
            'last_name' => 'User',
            'email' => 'normal-signup@example.com',
            'phone' => '+2348000000003',
            'country' => 'Nigeria',
            'account_type' => 'Individual',
            'username' => 'normal_signup',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'username' => 'normal_signup',
            'is_admin' => false,
        ]);
    }
}
