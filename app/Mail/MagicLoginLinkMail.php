<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MagicLoginLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public int $expiresInMinutes;

    public function __construct(
        public string $actionUrl,
    ) {
        $this->expiresInMinutes = (int) config('app.magic_link.expires', 1);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: sprintf('Your %s sign-in link', (string) config('app.name')),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.magic-login',
        );
    }

    /**
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
