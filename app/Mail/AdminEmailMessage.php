<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminEmailMessage extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $subjectLine,
        public string $messageBody,
        public ?string $recipientName = null,
        public bool $isGeneral = false,
        public ?string $signatureName = null,
        public ?string $signatureTitle = null,
        public ?string $signatureEmail = null,
        public ?string $actionUrl = null,
        public ?string $actionText = null,
        public ?string $replyToAddress = null,
    ) {}

    public function envelope(): Envelope
    {
        $envelope = new Envelope(subject: $this->subjectLine);

        if ($this->replyToAddress !== null) {
            $envelope->replyTo($this->replyToAddress);
        }

        return $envelope;
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-message',
            text: 'emails.admin-message-text',
            with: [
                'subject' => $this->subjectLine,
                'body' => $this->messageBody,
                'recipientName' => $this->recipientName,
                'isGeneral' => $this->isGeneral,
                'senderName' => $this->signatureName ?: config('mail.from.name', 'MirexBroker'),
                'signatureName' => $this->signatureName,
                'signatureTitle' => $this->signatureTitle,
                'signatureEmail' => $this->signatureEmail,
                'actionUrl' => $this->actionUrl,
                'actionText' => $this->actionText,
            ],
        );
    }
}
