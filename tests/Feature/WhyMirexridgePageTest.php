<?php

namespace Tests\Feature;

use Tests\TestCase;

class WhyMirexridgePageTest extends TestCase
{
    public function test_why_mirexridge_page_renders_with_background_images(): void
    {
        $response = $this->get(route('page.show', 'why-mirexridge'));

        $response->assertOk()
            ->assertSee('Smarter Execution. Lower Costs. Returns That Compound.')
            ->assertSee('images/why-mirexridge/bg-globe.jpg', false)
            ->assertSee('images/why-mirexridge/bg-execution.jpg', false)
            ->assertSee('images/why-mirexridge/bg-education.jpg', false);

        foreach (['bg-globe.jpg', 'bg-execution.jpg', 'bg-education.jpg'] as $image) {
            $this->assertFileExists(public_path('images/why-mirexridge/'.$image));
        }
    }
}
