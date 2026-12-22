<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MetaBrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_includes_brand_favicon_and_link_preview_meta(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('rel="icon" href="'.asset('favicon.ico').'"', false)
            ->assertSee('type="image/svg+xml" href="'.asset('favicon.svg').'"', false)
            ->assertSee('rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'"', false)
            ->assertSee('property="og:site_name" content="MirexBroker"', false)
            ->assertSee('property="og:title" content="MirexBroker"', false)
            ->assertSee('property="og:image" content="'.asset('images/og-image.png').'"', false)
            ->assertSee('name="twitter:image" content="'.asset('images/og-image.png').'"', false);

        foreach (['favicon.ico', 'favicon.svg', 'favicon.png', 'apple-touch-icon.png', 'images/og-image.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }

        $ico = unpack('vreserved/vtype/vcount', substr(file_get_contents(public_path('favicon.ico')), 0, 6));
        $this->assertSame(0, $ico['reserved']);
        $this->assertSame(1, $ico['type']);
        $this->assertGreaterThan(0, $ico['count']);
    }

    public function test_public_pages_include_brand_preview_meta(): void
    {
        $response = $this->get(route('page.show', 'products'));

        $response->assertOk()
            ->assertSee('property="og:image" content="'.asset('images/og-image.png').'"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('MirexBroker');
    }

    public function test_dashboard_and_admin_login_include_brand_favicon_and_preview_meta(): void
    {
        $user = User::factory()->create([
            'name' => 'Meta User',
            'username' => 'meta_user',
            'email' => 'meta-user@example.com',
        ]);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('rel="icon" href="'.asset('favicon.ico').'"', false)
            ->assertSee('property="og:image" content="'.asset('images/og-image.png').'"', false)
            ->assertSee('Dashboard | MirexBroker');
    }

    public function test_admin_login_page_includes_brand_favicon_and_preview_meta(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('rel="icon" href="'.asset('favicon.ico').'"', false)
            ->assertSee('property="og:image" content="'.asset('images/og-image.png').'"', false)
            ->assertSee('Admin Log In | MirexBroker');
    }
}
