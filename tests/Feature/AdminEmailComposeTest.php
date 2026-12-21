<?php

namespace Tests\Feature;

use App\Mail\AdminEmailMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminEmailComposeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_dedicated_email_compose_page(): void
    {
        $admin = User::factory()->create([
            'username' => 'email_admin',
            'name' => 'Email Admin',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);
        $recipient = User::factory()->create([
            'username' => 'ada_trader',
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
        ]);

        $this->actingAs($admin)->get(route('admin.users.email.create', $recipient))
            ->assertOk()
            ->assertSee('Send email to Ada Lovelace')
            ->assertSee('ada@example.com')
            ->assertSee(route('admin.users.email.send', $recipient), false)
            ->assertSee('Email signature')
            ->assertSee('Live preview');
    }

    public function test_admin_can_open_general_email_compose_page(): void
    {
        $admin = User::factory()->create([
            'username' => 'broadcast_admin',
            'is_admin' => true,
        ]);
        User::factory()->count(2)->sequence(
            ['username' => 'member_one'],
            ['username' => 'member_two'],
        )->create();

        $this->actingAs($admin)->get(route('admin.emails.compose'))
            ->assertOk()
            ->assertSee('Send a general email')
            ->assertSee('3 users')
            ->assertSee(route('admin.emails.send-all'), false)
            ->assertSee('Send to all users');
    }

    public function test_admin_can_send_dedicated_email_to_one_user(): void
    {
        Mail::fake();
        $admin = User::factory()->create([
            'username' => 'sender_admin',
            'is_admin' => true,
        ]);
        $recipient = User::factory()->create([
            'username' => 'recipient_trader',
            'name' => 'Recipient Trader',
            'email' => 'recipient@example.com',
        ]);
        $payload = $this->validPayload();

        $this->actingAs($admin)->post(route('admin.users.email.send', $recipient), $payload)
            ->assertRedirect();

        Mail::assertSentCount(1);
        Mail::assertSent(AdminEmailMessage::class, function (AdminEmailMessage $mail) use ($recipient, $payload): bool {
            return $mail->hasTo($recipient->email)
                && $mail->subjectLine === $payload['subject']
                && $mail->recipientName === $recipient->name
                && $mail->isGeneral === false
                && $mail->signatureName === $payload['signature_name']
                && $mail->replyToAddress === $payload['signature_email'];
        });
    }

    public function test_admin_can_send_general_email_to_all_users(): void
    {
        Mail::fake();
        $admin = User::factory()->create([
            'username' => 'broadcast_sender',
            'is_admin' => true,
        ]);
        User::factory()->count(2)->sequence(
            ['username' => 'broadcast_one'],
            ['username' => 'broadcast_two'],
        )->create();

        $this->actingAs($admin)->post(route('admin.emails.send-all'), $this->validPayload())
            ->assertRedirect();

        Mail::assertSentCount(3);
        Mail::assertSent(AdminEmailMessage::class, function (AdminEmailMessage $mail): bool {
            return $mail->isGeneral && $mail->recipientName === null;
        });
    }

    public function test_email_compose_requires_subject_body_and_signature(): void
    {
        Mail::fake();
        $admin = User::factory()->create([
            'username' => 'validation_admin',
            'is_admin' => true,
        ]);
        $recipient = User::factory()->create([
            'username' => 'validation_recipient',
        ]);

        $this->actingAs($admin)->post(route('admin.users.email.send', $recipient), [])
            ->assertSessionHasErrors(['subject', 'body', 'signature_name']);

        Mail::assertNothingSent();
    }

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'subject' => 'Important account update',
            'body' => "Hello,\n\nYour account has been updated.",
            'signature_name' => 'Grace Morgan',
            'signature_title' => 'Client Support Lead',
            'signature_email' => 'grace@example.com',
            'action_url' => 'https://example.com/account',
            'action_text' => 'Open your account',
        ];
    }
}
