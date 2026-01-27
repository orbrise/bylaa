<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionFeature;
use Illuminate\Support\Facades\DB;

class AdminSubscriptionService
{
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

