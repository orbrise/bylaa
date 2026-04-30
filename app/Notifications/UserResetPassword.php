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
        $appName = (string) config('app.name');
        $brandWord = explode(' ', trim($appName))[0] ?: 'bylaa';
        $supportAddr = (string) config('mail.support_email', 'support@bylaa.com');

        return (new MailMessage)
            ->subject(Lang::get('Reset Password Notification'))
            ->view('emails.notifications.account-reset-password', [
                'appName' => $appName,
                'brandDisplay' => strtolower($brandWord),
                'brandShortUpper' => strtoupper($brandWord),
                'salutationName' => $name !== '' ? $name : 'there',
                'resetUrl' => $this->resetUrl($notifiable),
                'expiresInMinutes' => $expire,
                'supportAddr' => $supportAddr,
                'supportMailto' => 'mailto:'.$supportAddr,
                'supportPhoneDisplay' => config('app.support_phone', '+971 50 000 0000'),
                'supportPhoneTelHref' => config('app.support_phone_tel', 'tel:+971500000000'),
                'whatsappHref' => config('app.whatsapp_support_url', 'https://wa.me/971500000000'),
                'fbUrl' => config('app.social_facebook_url', '#'),
                'igUrl' => config('app.social_instagram_url', '#'),
                'twUrl' => config('app.social_twitter_url', '#'),
                'copyrightYear' => (int) date('Y'),
            ]);
    }
}
