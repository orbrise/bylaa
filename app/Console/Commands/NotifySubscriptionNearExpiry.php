<?php

namespace App\Console\Commands;

use App\Models\UserSubscription;
use App\Services\UserNotificationService;
use Illuminate\Console\Command;

class NotifySubscriptionNearExpiry extends Command
{
    protected $signature = 'notifications:subscription-near-expiry {--days=7 : Days before expiry to notify}';

    protected $description = 'Send notifications to users whose subscription is expiring soon';

    public function handle(UserNotificationService $service): int
    {
        $days = (int) $this->option('days');
        $threshold = now()->addDays($days);

        $subscriptions = UserSubscription::query()
            ->whereNotNull('end_date')
            ->where('end_date', '<=', $threshold)
            ->where('end_date', '>=', now())
            ->where('status', 'active')
            ->with('user')
            ->get();

        $count = 0;
        foreach ($subscriptions as $us) {
            $user = $us->user;
            if (! $user) {
                continue;
            }
            $service->sendAccountUpdate(
                $user,
                'subscription_near_expire',
                'Your subscription is expiring soon',
                'Your ' . ($us->plan_name ?: 'Premium') . ' subscription expires on ' . $us->end_date->format('M j, Y') . '. Renew to keep your benefits.',
                url('/packages')
            );
            $count++;
        }

        $this->info("Sent {$count} subscription near-expiry notifications.");
        return self::SUCCESS;
    }
}
