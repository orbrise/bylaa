<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\WalletTransferRequest;
use Illuminate\Support\Facades\DB;

class AdminCustomerServices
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
     * Top up a wallet.
     */
    public function topup(int $walletId, float $amount, string $description = null): WalletTransaction
    {
        return DB::transaction(function () use ($walletId, $amount, $description) {
            $wallet = Wallet::lockForUpdate()->findOrFail($walletId);
            
            // Create transaction
            $transaction = WalletTransaction::create([
                'wallet_id' => $walletId,
                'amount' => $amount,
                'debit' => $amount,
                'credit' => 0,
                'type' => WalletTransaction::TYPE_TOPUP,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            // Update wallet balance
            $wallet->balance += $amount;
            $wallet->save();

            return $transaction;
        });
    }

    /**
     * Transfer from one wallet to another.
     */
    public function transfer(int $fromWalletId, int $toWalletId, float $amount, string $description = null): array
    {
        return DB::transaction(function () use ($fromWalletId, $toWalletId, $amount, $description) {
            $fromWallet = Wallet::lockForUpdate()->findOrFail($fromWalletId);
            $toWallet = Wallet::lockForUpdate()->findOrFail($toWalletId);

            // Check if from wallet has sufficient balance
            if ($fromWallet->balance < $amount) {
                throw new \Exception('Insufficient balance');
            }

            // Create debit transaction for sender
            $creditTransaction = WalletTransaction::create([
                'wallet_id' => $fromWalletId,
                'amount' => $amount,
                'debit' =>  0,
                'credit' =>$amount,
                'type' => WalletTransaction::TYPE_TRANSFER,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            // Create credit transaction for receiver
            $debitTransaction = WalletTransaction::create([
                'wallet_id' => $toWalletId,
                'amount' => $amount,
                'debit' => $amount,
                'credit' => 0,
                'type' => WalletTransaction::TYPE_TRANSFER,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            // Update balances
            $fromWallet->balance -= $amount;
            $fromWallet->save();
            $toWallet->balance += $amount;
            $toWallet->save();

            return [
                'debit_transaction' => $debitTransaction,
                'credit_transaction' => $creditTransaction,
            ];
        });
    }

    /**
     * Get wallet with user information.
     */
    public function getWalletWithUser(int $walletId): Wallet
    {
        return Wallet::with('user')->findOrFail($walletId);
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
     * Accept a transfer request and top up the wallet.
     */
    public function acceptTransferRequest(int $requestId): WalletTransaction
    {
        return DB::transaction(function () use ($requestId) {
            $request = WalletTransferRequest::lockForUpdate()->findOrFail($requestId);
            
            if ($request->status !== WalletTransferRequest::STATUS_PENDING) {
                throw new \Exception('Request is not pending');
            }

            // Top up the wallet
            $transaction = $this->topup($request->wallet_id, $request->amount);

            // Update request status
            $request->update(['status' => WalletTransferRequest::STATUS_ACCEPTED]);

            return $transaction;
        });
    }

    /**
     * Reject a transfer request.
     */
    public function rejectTransferRequest(int $requestId): WalletTransferRequest
    {
        $request = WalletTransferRequest::findOrFail($requestId);
        
        if ($request->status !== WalletTransferRequest::STATUS_PENDING) {
            throw new \Exception('Request is not pending');
        }

        $request->update(['status' => WalletTransferRequest::STATUS_REJECTED]);

        return $request;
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
            $wallet->decrement('balance', $amount);

            return $transaction;
        });
    }
}

