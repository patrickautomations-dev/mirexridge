<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartsuppWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_appears_on_public_auth_and_user_pages(): void
    {
        $user = User::factory()->create([
            'username' => 'smartsupp_user',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('76fa7c0e016a0408fe4a7fc8713ea1dd60ee6cd2', false)
            ->assertSee('https://www.smartsuppchat.com/loader.js?', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('_smartsupp', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('_smartsupp', false);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('_smartsupp', false);

        $this->get(route('admin.register'))
            ->assertOk()
            ->assertSee('_smartsupp', false);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('_smartsupp', false);
    }

    public function test_widget_does_not_appear_on_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'username' => 'smartsupp_admin',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('_smartsupp', false)
            ->assertDontSee('smartsuppchat.com', false);
    }
}
