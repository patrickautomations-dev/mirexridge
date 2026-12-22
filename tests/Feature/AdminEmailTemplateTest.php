<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminEmailTemplateTest extends TestCase
{
    public function test_dedicated_email_template_renders_recipient_message_and_escapes_body(): void
    {
        $html = view('emails.admin-message', [
            'subject' => 'Your account update',
            'body' => "Your account is ready.\n<script>alert(1)</script>",
            'recipientName' => 'Ada Lovelace',
            'recipientEmail' => 'ada@example.com',
            'isGeneral' => false,
            'senderName' => 'MirexBroker Admin',
            'signatureName' => 'Grace Morgan',
            'signatureTitle' => 'Client Support Lead',
            'signatureEmail' => 'grace@example.com',
            'actionUrl' => 'https://example.com/account',
            'actionText' => 'Review account',
        ])->render();

        $this->assertStringContainsString('MirexBroker', $html);
        $this->assertStringContainsString('Personal message', $html);
        $this->assertStringContainsString('Hello Ada Lovelace,', $html);
        $this->assertStringContainsString('Your account is ready.', $html);
        $this->assertStringContainsString('Recipient: ada@example.com', $html);
        $this->assertStringContainsString('Grace Morgan', $html);
        $this->assertStringContainsString('Client Support Lead', $html);
        $this->assertStringContainsString('mailto:grace@example.com', $html);
        $this->assertStringContainsString('alt="MirexBroker logo"', $html);
        $this->assertSame(2, substr_count($html, 'images/logo.svg'));
        $this->assertStringContainsString('Review account', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
    }

    public function test_general_email_template_renders_announcement_and_plain_text_version(): void
    {
        $data = [
            'subject' => 'New features are live',
            'body' => 'Explore the latest dashboard tools.',
            'isGeneral' => true,
            'senderName' => 'MirexBroker Team',
            'actionUrl' => 'https://example.com/announcements',
            'actionText' => 'See what is new',
        ];

        $html = view('emails.admin-message', $data)->render();
        $text = view('emails.admin-message-text', $data)->render();

        $this->assertStringContainsString('Announcement', $html);
        $this->assertStringContainsString('Hello MirexBroker community,', $html);
        $this->assertStringNotContainsString('Recipient:', $html);
        $this->assertStringContainsString('This announcement was sent to all MirexBroker users.', $text);
        $this->assertStringContainsString('See what is new: https://example.com/announcements', $text);
        $this->assertStringContainsString('Explore the latest dashboard tools.', $text);
    }
}
