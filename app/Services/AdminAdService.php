<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Category;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminAdService
{
    /**
     * Load ads with relationships for admin listing.
     */
    public function loadAdsForListing(Request $request): LengthAwarePaginator
    {
        return Ad::query()
            ->with(['user', 'category', 'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order')->limit(1);
            }])
            ->withCount('images')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Load ad with all relationships for show page.
     */
    public function loadAdForShow(Ad $ad): Ad
    {
        $ad->load([
            'user',
            'category',
            'images',
            'customFields.customField',
            'packages' => function ($query) {
                $query->withPivot('package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'starts_at', 'expires_at');
            }
        ]);

        // Load package options for packages that have package_option_id in pivot
        $ad->packages->each(function ($package) {
            if ($package->pivot->package_option_id) {
                $package->selected_option = \App\Models\PackageOption::find($package->pivot->package_option_id);
            }
        });

        return $ad;
    }

    /**
     * Load ad with relationships for edit page.
     */
    public function loadAdForEdit(Ad $ad): Ad
    {
        $ad->load(['images', 'customFields.customField']);
        return $ad;
    }

    /**
     * Get categories for ad forms (with children).
     */
    public function getCategoriesForForm(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);
    }

    /**
     * Get categories for filters (parent categories only).
     */
    public function getCategoriesForFilters(): \Illuminate\Database\Eloquent\Collection
    {
        return Category::whereNull('parent_id')->orderBy('name')->get(['id', 'name']);
    }

    /**
     * Get users for ad forms.
     */
    public function getUsersForForm(): \Illuminate\Database\Eloquent\Collection
    {
        return User::orderBy('name')->get(['id', 'name', 'email']);
    }

    /**
     * Generate unique slug for ad.
     */
    public function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        $query = Ad::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
            $query = Ad::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    /**
     * Validate and prepare ad data for creation/update.
     */
    public function prepareAdData(Request $request, ?Ad $ad = null): array
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:ads,slug' . ($ad ? ',' . $ad->id : '')],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['nullable', 'in:new,used,for_parts'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'can_ship' => ['boolean'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,sold,expired,deleted'],
            'featured' => ['boolean'],
            'expires_at' => ['nullable', 'date'],
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = $this->generateUniqueSlug($validated['title'], $ad?->id);
        }

        return $validated;
    }

    /**
     * Create a new ad.
     */
    public function createAd(array $data): Ad
    {
        return Ad::create($data);
    }

    /**
     * Update an existing ad.
     */
    public function updateAd(Ad $ad, array $data): bool
    {
        return $ad->update($data);
    }

    /**
     * Delete an ad and its associated images.
     */
    public function deleteAd(Ad $ad): bool
    {
        // Delete associated images
        foreach ($ad->images as $image) {
            if ($image->path) {
                Storage::disk('public')->delete($image->path);
            }
            $image->delete();
        }

        return $ad->delete();
    }

    /**
     * Sync custom fields for an ad.
     */
    public function syncCustomFields(Ad $ad, array $customFieldsData): void
    {
        $syncData = [];
        
        foreach ($customFieldsData as $fieldData) {
            if (isset($fieldData['custom_field_id']) && isset($fieldData['value'])) {
                $syncData[$fieldData['custom_field_id']] = [
                    'value' => $fieldData['value'],
                ];
            }
        }

        $ad->customFields()->sync($syncData);
    }

    /**
     * Get child packages for a promotion package (from ad_package table).
     */
    public function getChildPackagesForPromotion(int $packageId): array
    {
        $childPackageIds = DB::table('ad_package')
            ->where('parent_package_id', $packageId)
            ->distinct()
            ->pluck('package_id');

        if ($childPackageIds->isEmpty()) {
            return [];
        }

        $childPackagesData = DB::table('ad_package')
            ->where('parent_package_id', $packageId)
            ->get()
            ->groupBy('package_id');

        $packages = \App\Models\Package::whereIn('id', $childPackageIds)
            ->with(['options'])
            ->get();

        return $packages->map(function ($childPackage) use ($childPackagesData) {
            $pivotData = $childPackagesData->get($childPackage->id)->first();
            $option = null;
            if ($pivotData && $pivotData->package_option_id) {
                $option = \App\Models\PackageOption::find($pivotData->package_option_id);
            }

            return [
                'id' => $childPackage->id,
                'slug' => $childPackage->slug,
                'title' => $childPackage->title,
                'icon' => $childPackage->icon,
                'ribbon_color' => $childPackage->ribbon_color,
                'package_option_id' => $pivotData->package_option_id ?? null,
                'duration_value' => $pivotData->duration_value ?? null,
                'duration_type' => $pivotData->duration_type ?? null,
                'price' => $pivotData->price ?? null,
                'currency' => $pivotData->currency ?? null,
                'starts_at' => $pivotData->starts_at ?? null,
                'expires_at' => $pivotData->expires_at ?? null,
                'selected_option' => $option ? [
                    'id' => $option->id,
                    'duration_value' => $option->duration_value,
                    'duration_type' => $option->duration_type,
                    'duration_in_days' => $option->duration_in_days,
                    'formatted_duration' => $option->formatted_duration,
                    'price' => $option->price,
                    'currency' => $option->currency,
                    'formatted_price' => $option->formatted_price,
                ] : null,
                'ads_count' => DB::table('ad_package')
                    ->where('package_id', $childPackage->id)
                    ->where('parent_package_id', $packageId)
                    ->distinct()
                    ->count('ad_id'),
            ];
        })->toArray();
    }
}

