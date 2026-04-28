<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;

/**
 * Password reset email using the branded HTML template.
 */
class UserResetPassword extends ResetPasswordNotification
{
    /**
     * Build the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        $broker = config('auth.defaults.passwords');
        $expire = (int) config('auth.passwords.'.$broker.'.expire', 60);
        $name = trim((string) ($notifiable->name ?? ''));

        return (new MailMessage)
            ->subject(Lang::get('Reset Password Notification'))
            ->view('emails.notifications.account-reset-password', [
                'greeting' => $name !== '' ? "Hello {$name}," : 'Hello,',
                'userName' => $name !== '' ? $name : null,
                'resetUrl' => $this->resetUrl($notifiable),
                'appName' => config('app.name'),
                'expiresInMinutes' => $expire,
                'supportEmail' => env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com'),
                'socialFacebookUrl' => env('SOCIAL_FACEBOOK_URL') ?: '#',
                'socialInstagramUrl' => env('SOCIAL_INSTAGRAM_URL') ?: '#',
                'socialTwitterUrl' => env('SOCIAL_TWITTER_URL') ?: '#',
            ]);
    }
}
