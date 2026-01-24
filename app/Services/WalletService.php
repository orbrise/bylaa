<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Create a wallet for a user.
     */
    public function createWallet(int $userId, string $currency = null): Wallet
    {
        return Wallet::create([
            'user_id' => $userId,
            'balance' => 0,
            'currency' => $currency ?? default_currency(),
            'status' => 1, // Active by default
        ]);
    }

    /**
     * Get transactions for a wallet with pagination.
     */
    public function getTransactions(int $walletId, int $perPage = 15)
    {
        return WalletTransaction::where('wallet_id', $walletId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Credit to wallet (for purchases).
     */
    public function credit(int $walletId, float $amount, string $description = null, int $type = WalletTransaction::TYPE_GENERAL): WalletTransaction
    {
        return DB::transaction(function () use ($walletId, $amount, $description, $type) {
            $wallet = Wallet::lockForUpdate()->findOrFail($walletId);
             // Check if wallet has sufficient balance
             if ($wallet->balance < $amount) {
                return back()->withErrors([
                    'wallet_balance' => "Insufficient wallet balance. You need {$currency} " . number_format($shortfall, 2) . " more. Your current balance is {$currency} " . number_format($wallet->balance, 2) . "."
                ]);
            }

            $wallet->balance -= $amount;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'wallet_id' => $walletId,
                'amount' => $amount,
                'debit' => 0,
                'credit' => $amount,
                'type' => $type,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            return $transaction;
        });
    }

    /**
     * Debit from wallet (for purchases).
     */
    public function debit(int $walletId, float $amount, string $description = null, int $type = WalletTransaction::TYPE_GENERAL): WalletTransaction
    {
        return DB::transaction(function () use ($walletId, $amount, $description, $type) {
            $wallet = Wallet::lockForUpdate()->findOrFail($walletId);
            
            // Check if wallet has sufficient balance
            if ($wallet->balance < $amount) {
                throw new \Exception('Insufficient wallet balance');
            }

            // Create transaction
            $transaction = WalletTransaction::create([
                'wallet_id' => $walletId,
                'amount' => $amount,
                'debit' => $amount,
                'credit' => 0,
                'type' => $type,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            // Update wallet balance
            $wallet->balance += $amount;
            $wallet->save();

            return $transaction;
        });
    }
}

