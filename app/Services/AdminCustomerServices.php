<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionFeature;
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

    /**
     * Create a subscription with features.
     */
    public function createSubscription(array $data, array $features = []): Subscription
    {
        return DB::transaction(function () use ($data, $features) {
            $subscription = Subscription::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_type' => $data['duration_type'] ?? 'month',
                'duration_value' => $data['duration_value'] ?? 1,
                'price' => $data['price'] ?? 0,
                'status' => $data['status'] ?? 'active',
            ]);

            if (!empty($features)) {
                $this->syncFeatures($subscription->id, $features);
            }

            return $subscription->load('features');
        });
    }

    /**
     * Update a subscription with features.
     */
    public function updateSubscription(int $subscriptionId, array $data, array $features = []): Subscription
    {
        return DB::transaction(function () use ($subscriptionId, $data, $features) {
            $subscription = Subscription::findOrFail($subscriptionId);

            $subscription->update([
                'title' => $data['title'] ?? $subscription->title,
                'description' => $data['description'] ?? $subscription->description,
                'duration_type' => $data['duration_type'] ?? $subscription->duration_type,
                'duration_value' => $data['duration_value'] ?? $subscription->duration_value,
                'price' => $data['price'] ?? $subscription->price,
                'status' => $data['status'] ?? $subscription->status,
            ]);

            if (isset($data['features']) || !empty($features)) {
                $featuresToSync = $features ?: ($data['features'] ?? []);
                $this->syncFeatures($subscription->id, $featuresToSync);
            }

            return $subscription->fresh('features');
        });
    }

    /**
     * Delete a subscription.
     */
    public function deleteSubscription(int $subscriptionId): bool
    {
        return DB::transaction(function () use ($subscriptionId) {
            $subscription = Subscription::findOrFail($subscriptionId);
            return $subscription->delete();
        });
    }

    /**
     * Get subscription with features.
     */
    public function getSubscriptionWithFeatures(int $subscriptionId): Subscription
    {
        return Subscription::with('features')->findOrFail($subscriptionId);
    }

    /**
     * Get all subscriptions with features.
     */
    public function getAllSubscriptions(array $filters = [], int $perPage = 15)
    {
        $query = Subscription::with('features');

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($filters['duration_type'])) {
            $query->where('duration_type', $filters['duration_type']);
        }

        return $query->orderBy('created_at', 'desc')
                    ->paginate($perPage);
    }

    /**
     * Sync features for a subscription.
     */
    public function syncFeatures(int $subscriptionId, array $features): void
    {
        // Delete existing features
        SubscriptionFeature::where('subscription_id', $subscriptionId)->delete();

        // Create new features
        foreach ($features as $index => $feature) {
            SubscriptionFeature::create([
                'subscription_id' => $subscriptionId,
                'title' => $feature['title'] ?? '',
                'fav_ico' => $feature['fav_ico'] ?? null,
                'sort_order' => $feature['sort_order'] ?? $index,
            ]);
        }
    }

    /**
     * Add a feature to a subscription.
     */
    public function addFeature(int $subscriptionId, array $featureData): SubscriptionFeature
    {
        $maxSortOrder = SubscriptionFeature::where('subscription_id', $subscriptionId)
            ->max('sort_order') ?? -1;

        return SubscriptionFeature::create([
            'subscription_id' => $subscriptionId,
            'title' => $featureData['title'],
            'fav_ico' => $featureData['fav_ico'] ?? null,
            'sort_order' => $featureData['sort_order'] ?? ($maxSortOrder + 1),
        ]);
    }

    /**
     * Update a feature.
     */
    public function updateFeature(int $featureId, array $featureData): SubscriptionFeature
    {
        $feature = SubscriptionFeature::findOrFail($featureId);
        $feature->update($featureData);
        return $feature;
    }

    /**
     * Delete a feature.
     */
    public function deleteFeature(int $featureId): bool
    {
        $feature = SubscriptionFeature::findOrFail($featureId);
        return $feature->delete();
    }

    /**
     * Reorder features.
     */
    public function reorderFeatures(int $subscriptionId, array $featureIds): void
    {
        DB::transaction(function () use ($subscriptionId, $featureIds) {
            foreach ($featureIds as $index => $featureId) {
                SubscriptionFeature::where('id', $featureId)
                    ->where('subscription_id', $subscriptionId)
                    ->update(['sort_order' => $index]);
            }
        });
    }

    /**
     * Toggle subscription status.
     */
    public function toggleStatus(int $subscriptionId): Subscription
    {
        $subscription = Subscription::findOrFail($subscriptionId);
        $subscription->update([
            'status' => $subscription->status === 'active' ? 'inactive' : 'active',
        ]);
        return $subscription;
    }
}

