<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomeMobileMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_menu_shows_navigation_and_authenticated_user_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Menu User',
            'username' => 'menu_user',
            'email' => 'menu-user@example.com',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertOk()
            ->assertSee('data-mobile-menu-toggle', false)
            ->assertSee('id="mobile-menu"', false)
            ->assertSee('Why MirexBroker')
            ->assertSee('Products')
            ->assertSee('Menu User')
            ->assertSee('@menu_user')
            ->assertSee('menu-user@example.com')
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('logout'), false);
    }

    public function test_mobile_menu_shows_guest_and_admin_login_actions(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('data-mobile-menu-toggle', false)
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertSee(route('admin.login'), false)
            ->assertDontSee('@menu_user');
    }
}
