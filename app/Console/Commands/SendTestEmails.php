<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\UserNotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;

class SendTestEmails extends Command
{
    protected $signature = 'notifications:test-emails
        {--user-id= : User ID to receive test emails}
        {--email= : User email to receive test emails}';

    protected $description = 'Send all key user notification emails for manual local testing';

    public function handle(UserNotificationService $service): int
    {
        $user = $this->resolveUser();
        if (! $user) {
            $this->error('User not found. Use --user-id or --email for an existing user.');
            return self::FAILURE;
        }

        // Force immediate delivery in this command run (no queue worker needed).
        config(['queue.default' => 'sync']);

        // Force email-enabled categories in memory so all notification emails are emitted.
        $forcedSettings = $user->getNotificationSettings();
        foreach ($forcedSettings as $category => $channels) {
            $forcedSettings[$category]['email'] = true;
        }
        $user->notification_settings = $forcedSettings;

        $this->info("Sending test emails to: {$user->email} (User #{$user->id})");

        $service->sendRegistrationWelcome($user);
        $this->line('- Sent registration welcome email');

        $accountUpdateTests = [
            [
                'subtype' => 'account_changed',
                'title' => 'Account test update',
                'body' => 'This is a test email for account update notification.',
                'link' => route('my-account.notifications'),
            ],
            [
                'subtype' => 'account_reset_password',
                'title' => 'Reset your password',
                'body' => 'This is a test email for account reset password notification.',
                'link' => route('password.request'),
            ],
            [
                'subtype' => 'subscription_created',
                'title' => 'Subscription activated',
                'body' => 'Your test subscription has been activated successfully.',
                'link' => url('/my-account'),
                'context' => [
                    'activatedOn' => now()->format('M j, Y'),
                    'validUntilDate' => now()->addMonth()->format('M j, Y'),
                    'planName' => 'PRO MEMBER',
                    'planStatusLabel' => 'Active',
                    'amountPaid' => 'AED 99.00',
                    'paymentMethod' => 'Card',
                    'transactionId' => 'TEST-TXN-001',
                    'postAdUrl' => route('post'),
                    'exploreBenefitsUrl' => url('/my-account'),
                ],
            ],
            [
                'subtype' => 'subscription_near_expire',
                'title' => 'Subscription expiring soon',
                'body' => 'Your subscription will expire soon. Renew now to keep premium benefits.',
                'link' => url('/my-account'),
            ],
            [
                'subtype' => 'ad_package_purchased',
                'title' => 'Ad package purchase confirmed',
                'body' => 'Your ad package purchase test notification.',
                'link' => route('my-account.my-purchase'),
            ],
            [
                'subtype' => 'ad_activated',
                'title' => 'Your ad is now active',
                'body' => 'Your test ad is now active and visible.',
                'link' => route('my-account.my-ads'),
            ],
        ];

        foreach ($accountUpdateTests as $test) {
            $service->sendAccountUpdate(
                $user,
                $test['subtype'],
                $test['title'],
                $test['body'],
                $test['link'] ?? null,
                $test['context'] ?? null
            );
            $this->line("- Sent account update subtype email: {$test['subtype']}");
        }

        $service->sendAdPackagePurchased($user, 2);
        $this->line('- Sent ad package purchase email');

        $service->sendAdActivated($user, 'Test Ad Title');
        $this->line('- Sent ad activated email');

        $service->sendNewsletter(
            $user,
            'Newsletter test',
            'This is a test newsletter email.',
            route('my-account.notifications')
        );
        $this->line('- Sent newsletter email');

        // $service->sendUserReview(
        //     $user,
        //     'Test Reviewer',
        //     'Test Ad Title',
        //     route('my-account.my-ads')
        // );
        // $this->line('- Sent user review email');

        $status = Password::broker()->sendResetLink(['email' => $user->email]);
        if ($status === Password::RESET_LINK_SENT) {
            $this->line('- Sent password reset email');
        } else {
            $this->warn("- Password reset email status: {$status}");
        }

        $this->info('Done. Check MailHog inbox for all test emails.');

        return self::SUCCESS;
    }

    private function resolveUser(): ?User
    {
        $userId = $this->option('user-id');
        if ($userId) {
            return User::find((int) $userId);
        }

        $email = $this->option('email');
        if (is_string($email) && $email !== '') {
            return User::where('email', $email)->first();
        }

        return User::query()->orderByDesc('id')->first();
    }
}

