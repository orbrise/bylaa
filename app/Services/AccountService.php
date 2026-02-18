<?php

namespace App\Services;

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
}
