<?php

namespace Tests\Feature;

use Tests\TestCase;

class SupportPageTest extends TestCase
{
    public function test_support_page_renders_cloned_individual_support_content(): void
    {
        $response = $this->get(route('page.show', 'support'));

        $response->assertOk()
            ->assertSee('Support for Individual Accounts')
            ->assertSee('System Status: Normal Operations')
            ->assertSee('Find Answers Fast')
            ->assertSee('Information and Tools')
            ->assertSee('Common Questions')
            ->assertDontSee('Video Tutorials')
            ->assertDontSee('Walkthroughs for Every Step')
            ->assertSee('Contact Support')
            ->assertSee('images/support/support-FAQ.svg', false)
            ->assertSee('images/support/support-icon-message-center.svg', false)
            ->assertSee('images/support/support-icon-phone-support.svg', false)
            ->assertSee('images/support/support-UG.svg', false)
            ->assertSee('images/support/support-RN.svg', false)
            ->assertDontSee('>Education</a>', false);

        foreach (['support-FAQ.svg', 'support-icon-chat-room.svg', 'support-icon-contract-search.svg', 'support-icon-features-poll.svg', 'support-icon-message-center.svg', 'support-icon-phone-support.svg', 'support-icon-report-problem.svg', 'support-icon-send-documents.svg', 'support-RN.svg', 'support-UG.svg'] as $icon) {
            $this->assertFileExists(public_path('images/support/'.$icon));
        }
    }

    public function test_education_link_is_removed_from_primary_navigation(): void
    {
        $this->get('/')->assertOk()->assertDontSee('>Education</a>', false);
        $this->get(route('page.show', 'pricing'))->assertOk()->assertDontSee('>Education</a>', false);
    }
}
