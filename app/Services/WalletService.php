<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class WalletService
{
    /**
     * Create a wallet for a user.
     */
    public function createWallet(int $userId, string $currency = null): Wallet
    {
        try {
            return Wallet::create([
                'user_id' => $userId,
                'balance' => 0,
                'currency' => $currency ?? default_currency(),
                'status' => 1, // Active by default
            ]);
        } catch (Exception $e) {
            Log::error('Failed to create wallet', [
                'user_id' => $userId,
                'currency' => $currency,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Get transactions for a wallet with pagination.
     */
    public function getTransactions(int $walletId, int $perPage = 15)
    {
        try {
            return WalletTransaction::where('wallet_id', $walletId)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        } catch (Exception $e) {
            Log::error('Failed to get wallet transactions', [
                'wallet_id' => $walletId,
                'per_page' => $perPage,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Credit to wallet (add money to wallet).
     */
    public function credit(int $walletId, float $amount, string $description = null, int $type = WalletTransaction::TYPE_GENERAL): WalletTransaction
    {
        try {
            return DB::transaction(function () use ($walletId, $amount, $description, $type) {
                $wallet = Wallet::lockForUpdate()->findOrFail($walletId);
                
                // Validate amount
                if ($amount <= 0) {
                    throw new Exception('Credit amount must be greater than zero');
                }

                // Create transaction record
                $transaction = WalletTransaction::create([
                    'wallet_id' => $walletId,
                    'amount' => $amount,
                    'debit' => 0,
                    'credit' => $amount,
                    'type' => $type,
                    'status' => WalletTransaction::STATUS_COMPLETED,
                    'description' => $description,
                ]);

                // Update wallet balance (credit = add money)
                $wallet->increment('balance', $amount);

                Log::info('Wallet credited successfully', [
                    'wallet_id' => $walletId,
                    'amount' => $amount,
                    'new_balance' => $wallet->fresh()->balance,
                    'transaction_id' => $transaction->id,
                    'type' => $type,
                ]);

                return $transaction;
            });
        } catch (Exception $e) {
            Log::error('Failed to credit wallet', [
                'wallet_id' => $walletId,
                'amount' => $amount,
                'description' => $description,
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Debit from wallet (subtract money from wallet for purchases).
     */
    public function debit(int $walletId, float $amount, string $description = null, int $type = WalletTransaction::TYPE_GENERAL): WalletTransaction
    {
        try {
            return DB::transaction(function () use ($walletId, $amount, $description, $type) {
                $wallet = Wallet::lockForUpdate()->findOrFail($walletId);
                
                // Validate amount
                if ($amount <= 0) {
                    throw new Exception('Debit amount must be greater than zero');
                }

                // Check if wallet has sufficient balance
                if ($wallet->balance < $amount) {
                    $shortfall = $amount - $wallet->balance;
                    Log::warning('Insufficient wallet balance for debit', [
                        'wallet_id' => $walletId,
                        'requested_amount' => $amount,
                        'current_balance' => $wallet->balance,
                        'shortfall' => $shortfall,
                    ]);
                    throw new Exception("Insufficient wallet balance. Required: {$amount}, Available: {$wallet->balance}");
                }

                // Create transaction record
                $transaction = WalletTransaction::create([
                    'wallet_id' => $walletId,
                    'amount' => $amount,
                    'debit' => $amount,
                    'credit' => 0,
                    'type' => $type,
                    'status' => WalletTransaction::STATUS_COMPLETED,
                    'description' => $description,
                ]);

                // Update wallet balance (debit = subtract money)
                $wallet->decrement('balance', $amount);

                Log::info('Wallet debited successfully', [
                    'wallet_id' => $walletId,
                    'amount' => $amount,
                    'new_balance' => $wallet->fresh()->balance,
                    'transaction_id' => $transaction->id,
                    'type' => $type,
                ]);

                return $transaction;
            });
        } catch (Exception $e) {
            Log::error('Failed to debit wallet', [
                'wallet_id' => $walletId,
                'amount' => $amount,
                'description' => $description,
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}

