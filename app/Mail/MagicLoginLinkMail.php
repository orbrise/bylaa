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

    public string $supportEmail;

    public string $socialFacebookUrl;

    public string $socialInstagramUrl;

    public string $socialTwitterUrl;

    public function __construct(
        public string $actionUrl,
        public ?string $userName = null,
    ) {
        $this->expiresInMinutes = (int) config('app.magic_link.expires', 1);
        $this->supportEmail = env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com');
        $this->socialFacebookUrl = env('SOCIAL_FACEBOOK_URL') ?: '#';
        $this->socialInstagramUrl = env('SOCIAL_INSTAGRAM_URL') ?: '#';
        $this->socialTwitterUrl = env('SOCIAL_TWITTER_URL') ?: '#';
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
            html: 'emails.magic-login',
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
