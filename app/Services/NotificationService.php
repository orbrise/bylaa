<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\NotificationEmailLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Get active channels. For now only email is active.
     */
    public function getActiveChannels(): array
    {
        $channels = config('notifications.channels', [
            'email' => true,
            'sms' => false,
            'app' => false,
        ]);

        return array_keys(array_filter($channels));
    }

    /**
     * Check if a channel is active.
     */
    public function isChannelActive(string $channel): bool
    {
        return in_array($channel, $this->getActiveChannels(), true);
    }

    /**
     * Send notification to users via selected channels.
     */
    public function send(
        array $channels,
        array $userIds,
        string $title,
        string $message,
        ?int $notificationId = null
    ): array {
        $results = [
            'email' => ['sent' => 0, 'failed' => 0],
            'sms' => ['sent' => 0, 'failed' => 0],
            'app' => ['sent' => 0, 'failed' => 0],
        ];

        $users = User::whereIn('id', $userIds)->get();

        foreach ($channels as $channel) {
            if (!$this->isChannelActive($channel)) {
                continue;
            }

            match ($channel) {
                'email' => $this->sendEmail($users, $title, $message, $notificationId, $results['email']),
                'sms' => $this->sendSms($users, $title, $message, $notificationId, $results['sms']),
                'app' => $this->sendPush($users, $title, $message, $notificationId, $results['app']),
                default => null,
            };
        }

        return $results;
    }

    /**
     * Send via email channel. Logs to notification_email_logs.
     */
    protected function sendEmail($users, string $title, string $message, ?int $notificationId, array &$result): void
    {
        foreach ($users as $user) {
            if (empty($user->email)) {
                $result['failed']++;
                continue;
            }

            try {
                Mail::send([], [], function ($mail) use ($user, $title, $message) {
                    $mail->to($user->email)
                        ->subject($title)
                        ->html($message);
                });

                NotificationEmailLog::create([
                    'notification_id' => $notificationId,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'channel' => 'email',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

                $result['sent']++;
            } catch (\Throwable $e) {
                Log::error('NotificationService: Failed to send email to ' . $user->email . ': ' . $e->getMessage());

                NotificationEmailLog::create([
                    'notification_id' => $notificationId,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'channel' => 'email',
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);

                $result['failed']++;
            }
        }
    }

    /**
     * Send via SMS channel. Placeholder - not active.
     */
    protected function sendSms($users, string $title, string $message, ?int $notificationId, array &$result): void
    {
        // TODO: Integrate SMS provider when channel is activated
    }

    /**
     * Send via app/push channel. Placeholder - not active.
     */
    protected function sendPush($users, string $title, string $message, ?int $notificationId, array &$result): void
    {
        // TODO: Integrate push notification provider when channel is activated
    }

    /**
     * Resolve user IDs from target_audience and target_user_ids.
     */
    public function resolveRecipientIds(string $targetAudience, ?array $targetUserIds): array
    {
        if ($targetAudience === 'all') {
            return User::pluck('id')->toArray();
        }

        if ($targetAudience === 'custom' && !empty($targetUserIds)) {
            return User::whereIn('id', $targetUserIds)->pluck('id')->toArray();
        }

        return [];
    }
}
