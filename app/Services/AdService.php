<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdService
{
    /**
     * Format a single ad for frontend display.
     */
    public function formatAd(Ad $ad, bool $includeDetails = false): array
    {
        // Get simple packages (type 0) and promotion packages (type 1)
        // Include both even if ad has boost packages (type 2)
        $simplePackages = [];
        if ($ad->relationLoaded('packages')) {
            $simplePackages = $ad->packages->filter(function ($package) {
                // Include simple packages (type 0) where parent_package_id is null
                // OR promotion packages (type 1)
                return (
                    ($package->type === 0 && $package->pivot->parent_package_id === null) ||
                    ($package->type === 1)
                );
            })->map(function ($package) {
                return [
                    'id' => $package->id,
                    'title' => $package->title,
                    'slug' => $package->slug,
                    'icon' => $package->icon,
                    'ribbon_color' => $package->ribbon_color,
                    'type' => $package->type, // Include type for frontend reference
                ];
            })->values()->toArray();
        }

        $formatted = [
            'id' => $ad->id,
            'slug' => $ad->slug,
            'title' => $ad->title,
            'description' => $ad->description,
            'price' => $ad->price,
            'city' => $ad->city,
            'address' => $ad->address,
            'status' => $ad->status,
            'views' => $ad->views,
            'featured' => $ad->featured,
            'category' => $ad->category ? [
                'id' => $ad->category->id,
                'name' => $ad->category->name,
                'slug' => $ad->category->slug,
            ] : null,
            'images' => $this->formatImages($ad->images),
            'attributes' => $this->formatAttributes($ad),
            'simple_packages' => $simplePackages,
            'created_at' => $ad->created_at->toISOString(),
            'updated_at' => $ad->updated_at->toISOString(),
        ];

        if ($includeDetails) {
            // Override price with formatted version for details view
            $formatted['price'] = $ad->price ? 'PKR ' . number_format((float) $ad->price, 0) : null;
            
            $formatted = array_merge($formatted, [
                'location' => trim(($ad->address ?? '') . ', ' . ($ad->city ?? '')),
                'category' => $ad->category ? $ad->category->name : null,
                'categoryPath' => $this->getCategoryPath($ad->category),
                'condition' => ucfirst($ad->condition ?? ''),
                'adId' => (string) $ad->id,
                'shipping' => $ad->shipping_cost ? '₹' . number_format((float) $ad->shipping_cost, 0) : null,
                'canShip' => $ad->can_ship,
                'postedAt' => $ad->created_at->diffForHumans(),
                'phoneNumber' => $ad->phone_number,
                'website' => $ad->website,
                'postalCode' => $ad->postal_code,
                'views' => $ad->views,
                'customFields' => $this->formatCustomFields($ad),
                'attributes' => $this->formatCustomFields($ad), // Backward compatibility
                'seller' => $ad->user ? [
                    'id' => (string) $ad->user->id,
                    'name' => $ad->user->name,
                    'email' => $ad->user->email,
                    'registeredDate' => $ad->user->created_at->format('d/m/y'),
                    'rating' => 0.0, // TODO: Add rating system
                    'followers' => 0, // TODO: Add followers system
                    'isOnline' => false, // TODO: Add online status tracking
                    'phone' => $ad->phone_number ? substr($ad->phone_number, 0, 4) . '***' : null,
                    'phoneFull' => $ad->phone_number, // Full phone number for display
                ] : null,
            ]);
        }

        return $formatted;
    }

    /**
     * Format a collection of ads for frontend display.
     */
    public function formatAds(Collection|LengthAwarePaginator $ads, bool $includeDetails = false): array
    {
        return $ads->map(function ($ad) use ($includeDetails) {
            return $this->formatAd($ad, $includeDetails);
        })->toArray();
    }

    /**
     * Format pagination data for frontend.
     */
    public function formatPagination(LengthAwarePaginator $paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }

    /**
     * Format ad images for frontend.
     */
    public function formatImages($images): array
    {
        if (!$images || $images->isEmpty()) {
            return [];
        }

        return $images->map(function ($image) {
            $imageUrl = $image->image_url;
            if (!$imageUrl && $image->image_path) {
                $imageUrl = Storage::url($image->image_path);
            }
            // Ensure URL starts with / for proper routing
            if ($imageUrl && !str_starts_with($imageUrl, '/')) {
                $imageUrl = '/' . $imageUrl;
            }
            return [
                'id' => $image->id,
                'image_url' => $imageUrl,
                'image_path' => $image->image_path,
                'is_primary' => $image->is_primary,
            ];
        })->filter(function ($img) {
            return !empty($img['image_url']);
        })->values()->toArray();
    }

    /**
     * Format ad custom fields for frontend.
     */
    public function formatCustomFields(Ad $ad): array
    {
        $customFields = [];
        foreach ($ad->customFields as $customField) {
            if ($customField->customField) {
                $customFields[$customField->customField->slug] = [
                    'value' => $customField->display_value,
                    'type' => $customField->customField->type,
                ];
            }
        }
        return $customFields;
    }

    /**
     * Format ad attributes for frontend (deprecated - use formatCustomFields).
     * @deprecated Use formatCustomFields() instead
     */
    public function formatAttributes(Ad $ad): array
    {
        return $this->formatCustomFields($ad);
    }

    /**
     * Get category path (breadcrumb).
     */
    public function getCategoryPath(?Category $category): string
    {
        if (!$category) {
            return '';
        }

        $path = [];
        $current = $category;

        while ($current) {
            array_unshift($path, $current->name);
            $current = $current->parent;
        }

        return implode(' > ', $path);
    }

    /**
     * Load ads with relationships.
     */
    public function loadAdsWithRelations(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Ad::with([
            'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc');
            },
            'category',
            'user',
            'packages' => function ($query) {
                $query->select('packages.id', 'packages.type', 'packages.title', 'packages.icon', 'packages.ribbon_color', 'packages.slug')
                    ->withPivot('package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'starts_at', 'expires_at');
            },
            'customFields.customField',
        ]);

        // Apply filters
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['category_ids'])) {
            $query->whereIn('category_id', $filters['category_ids']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['slug'])) {
            $query->where('slug', $filters['slug']);
        }

        // Default ordering
        $query->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Load a single ad by slug with all relationships.
     */
    public function loadAdBySlug(string $slug): ?Ad
    {
        return Ad::with([
            'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc');
            },
            'category',
            'category.parent',
            'user',
            'customFields.customField',
        ])->where('slug', $slug)->first();
    }

    /**
     * Load ads for a category (including subcategories).
     */
    public function loadAdsForCategory(string $categorySlug, int $perPage = 20): LengthAwarePaginator
    {
        $category = Category::where('slug', $categorySlug)
            ->where('is_active', true)
            ->first();

        if (!$category) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        // Get category and all subcategories
        $categoryIds = Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id');

        return $this->loadAdsWithRelations([
            'category_ids' => $categoryIds,
            'status' => 'active',
        ], $perPage);
    }

    /**
     * Generate unique slug for ad.
     */
    public function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (Ad::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Map condition from form to database enum.
     */
    public function mapCondition(?string $condition): ?string
    {
        if (!$condition || trim($condition) === '') {
            return null;
        }

        $conditionLower = strtolower(trim($condition));

        // Handle exact matches
        if ($conditionLower === 'new') {
            return 'new';
        }
        
        if ($conditionLower === 'used') {
            return 'used';
        }
        
        // Handle "for parts" variations
        if (str_contains($conditionLower, 'for parts') || 
            str_contains($conditionLower, 'not working') || 
            $conditionLower === 'for_parts') {
            return 'for_parts';
        }

        return null; // Return null for invalid values, validation will handle it
    }
}

