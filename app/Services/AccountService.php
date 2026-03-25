<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;

class AccountService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    /**
     * Get sidebar counts and wallet data for the account sidebar (AccountSidebar / AccountNavigation).
     * Used on all my-account pages so the sidebar shows: wallet balance, total ads, messages, followers, favorites.
     *
     * @return array{ads_count: int, wallet_balance: float, wallet_currency: string, messages_count: int, followers_count: int, favorites_count: int}
     */
    public function getSidebarCounts(?User $user): array
    {
        $defaults = [
            'ads_count' => 0,
            'wallet_balance' => 0.0,
            'wallet_currency' => \App\Helpers\SettingsHelper::getDefaultCurrency(),
            'messages_count' => 0,
            'followers_count' => 0,
            'favorites_count' => 0,
        ];

        if (! $user || ! $user instanceof User) {
            return $defaults;
        }

        $ads_count = (int) $user->ads()->count();
        $messages_count = (int) \App\Models\AdContactMessage::where('seller_id', $user->id)->count();
        $followers_count = (int) $user->followers()->count();
        $favorites_count = (int) $user->wishlists()->count();

        $wallet = $user->wallet;
        if (! $wallet) {
            $wallet = $this->walletService->createWallet($user->id);
        }
        $wallet_balance = $wallet ? (float) $wallet->balance : 0.0;
        // Use default currency from settings so sidebar shows the admin-configured currency (e.g. PKR)
        $wallet_currency = \App\Helpers\SettingsHelper::getDefaultCurrency();

        return [
            'ads_count' => $ads_count,
            'wallet_balance' => $wallet_balance,
            'wallet_currency' => $wallet_currency,
            'messages_count' => $messages_count,
            'followers_count' => $followers_count,
            'favorites_count' => $favorites_count,
        ];
    }

    /**
     * Get the current user's purchase orders.
     *
     * @return array{
     *     data: array<int, array{
     *         id: int,
     *         type: string,
     *         total: float,
     *         currency: string,
     *         order_status: int,
     *         payment_status: int,
     *         payment_method: string|null,
     *         created_at: string|null
     *     }>,
     *     links: array<int, array{url: string|null, label: string, active: bool}>,
     *     current_page: int,
     *     last_page: int,
     *     from: int|null,
     *     to: int|null,
     *     total: int,
     *     per_page: int
     * }
     */
    public function getMyPurchases(?User $user): array
    {
        if (! $user || ! $user instanceof User) {
            return [
                'data' => [],
                'links' => [],
                'current_page' => 1,
                'last_page' => 1,
                'from' => null,
                'to' => null,
                'total' => 0,
                'per_page' => 10,
            ];
        }

        $defaultCurrency = \App\Helpers\SettingsHelper::getDefaultCurrency();

        return Order::query()
            ->with('orderItems:id,order_id,type')
            ->where('user_id', $user->id)
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(function (Order $order) use ($defaultCurrency): array {
                $firstItem = $order->orderItems->first();
                $itemType = $firstItem?->type;
                $typeLabel = $itemType === 'subscription' ? 'Subscription' : 'Ad package';

                return [
                    'id' => (int) $order->id,
                    'type' => $typeLabel,
                    'total' => (float) $order->total,
                    'currency' => $order->currency ?: $defaultCurrency,
                    'order_status' => (int) $order->order_status,
                    'payment_status' => (int) $order->payment_status,
                    'payment_method' => $order->payment_method,
                    'created_at' => $order->created_at?->toDateString(),
                ];
            })
            ->toArray();
    }

    public function getMyPurchasesCount(?User $user): int
    {
        if (! $user || ! $user instanceof User) {
            return 0;
        }

        return (int) Order::query()
            ->where('user_id', $user->id)
            ->count();
    }
}
