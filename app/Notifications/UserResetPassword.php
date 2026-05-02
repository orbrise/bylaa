<?php

namespace App\Notifications;

use App\Helpers\SettingsHelper;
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
        $contact = SettingsHelper::mailContactDefaults();
        $supportAddr = $contact['supportEmail'];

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
                'supportPhoneDisplay' => $contact['supportPhone'],
                'supportPhoneTelHref' => $contact['supportPhoneTel'],
                'whatsappHref' => $contact['whatsappSupportUrl'],
                'fbUrl' => config('app.social_facebook_url', '#'),
                'igUrl' => config('app.social_instagram_url', '#'),
                'twUrl' => config('app.social_twitter_url', '#'),
                'copyrightYear' => (int) date('Y'),
            ]);
    }
}
