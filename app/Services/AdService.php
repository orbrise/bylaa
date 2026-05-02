<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Category;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Package;
use App\Models\State;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdService
{
    /**
     * Write pretty JSON listing logs with daily header into a separate file.
     *
     * @param  array<string, mixed>  $payload
     */
    public function writePackagesListingLog(array $payload): void
    {
        $logPath = storage_path('logs/pacakages_ads_isitin.log');
        $logDir = dirname($logPath);
        $dateHeader = '------------- '.now()->format('d-m-Y').'----------------------';

        if (! File::exists($logDir)) {
            File::makeDirectory($logDir, 0775, true);
        }

        $existing = File::exists($logPath) ? File::get($logPath) : '';

        if (! str_contains($existing, $dateHeader)) {
            File::append($logPath, PHP_EOL.$dateHeader.PHP_EOL);
        }

        $entry = [
            'logged_at' => now()->toDateTimeString(),
            ...$payload,
        ];

        File::append(
            $logPath,
            json_encode($entry, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES).PHP_EOL.PHP_EOL
        );

        if (File::exists($logPath)) {
            @chmod($logPath, 0664);
        }
    }

    /**
     * Format a single ad for frontend display.
     */
    public function formatAd(Ad $ad, bool $includeDetails = false, bool $loadPackages = false): array
    {
        // Get simple packages (type 0) and promotion packages (type 1)
        // Include both even if ad has boost packages (type 2)
        // Only load if $loadPackages is true
        $simplePackages = [];
        $purchasedSimplePackageIds = [];
        $purchasedPackagesList = [];
        if ($loadPackages && $ad->relationLoaded('packages')) {
            $packagesInPurchaseOrder = $ad->packages
                ->sortByDesc(function ($package) {
                    $created = $package->pivot->created_at ?? null;
                    if ($created instanceof \DateTimeInterface) {
                        return $created->getTimestamp();
                    }
                    if (is_string($created) && $created !== '') {
                        $ts = strtotime($created);

                        return is_numeric($ts) ? (int) $ts : 0;
                    }

                    return 0;
                })
                ->values();

            // All non-expired simple (type 0) package ids, including from promotion bundles (pivot has parent),
            // so My Ads can hide "Get more views" when the ad truly has every product.
            $purchasedSimplePackageIds = $packagesInPurchaseOrder
                ->filter(function ($package) {
                    if (! $this->isAdPackagePivotNotExpired($package->pivot)) {
                        return false;
                    }

                    return (int) $package->type === 0;
                })
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $simplePackages = $packagesInPurchaseOrder->filter(function ($package) {
                if (! $this->isAdPackagePivotNotExpired($package->pivot)) {
                    return false;
                }

                // Include simple packages (type 0) where parent_package_id is null
                // OR promotion packages (type 1)
                return
                    ($package->type === 0 && $package->pivot->parent_package_id === null) ||
                    ($package->type === 1);
            })->map(function ($package) {
                $row = [
                    'id' => $package->id,
                    'title' => $package->title,
                    'slug' => $package->slug,
                    'icon' => $package->icon,
                    'ribbon_color' => $package->ribbon_color,
                    'type' => $package->type, // Include type for frontend reference
                ];
                if ($package->type === 0) {
                    $row['is_spotlight'] = (bool) ($package->is_spotlight ?? false);
                }

                return $row;
            })->unique('id')
                ->values()
                ->all();

            $purchasedPackagesList = $packagesInPurchaseOrder
                ->filter(function ($package) {
                    if (! $this->isAdPackagePivotNotExpired($package->pivot)) {
                        return false;
                    }

                    return in_array((int) $package->type, [0, 1, 2], true);
                })
                ->map(function ($package) {
                    $expires = $package->pivot->expires_at ?? null;
                    $expiresIso = null;
                    if ($expires !== null) {
                        $expiresIso = $expires instanceof \DateTimeInterface
                            ? $expires->format('c')
                            : \Illuminate\Support\Carbon::parse($expires)->toIso8601String();
                    }

                    return [
                        'id' => $package->id,
                        'title' => (string) ($package->title ?? 'Package'),
                        'icon' => $package->icon,
                        'ribbon_color' => $package->ribbon_color,
                        'type' => (int) $package->type,
                        'expires_at' => $expiresIso,
                    ];
                })
                ->values()
                ->all();
        }

        // Check if ad is wishlisted by current user
        $isWishlisted = false;
        if (Auth::check()) {
            // Check if wishlist relation is loaded (more efficient)
            if ($ad->relationLoaded('wishlistedBy')) {
                $isWishlisted = $ad->wishlistedBy->isNotEmpty();
            } else {
                // Fallback to method call if relation not loaded
                $isWishlisted = $ad->isWishlistedBy(Auth::id());
            }
        }

        $formatted = [
            'id' => $ad->id,
            'slug' => $ad->slug,
            'title' => $ad->title,
            'description' => $ad->description,
            'price' => $ad->price ? default_currency().' '.number_format((float) $ad->price, 0) : null,
            'city' => $ad->city,
            'address' => $ad->address,
            'status' => $ad->status,
            'views' => $ad->views,
            'featured' => $ad->featured,
            'category' => $ad->category ? [
                'id' => $ad->category->id,
                'name' => $ad->category->name,
                'slug' => $ad->category->slug,
                'icon' => $ad->category->icon,
                'color' => $ad->category->color,
            ] : null,
            'images' => $this->formatImages($ad->images),
            'attributes' => $this->formatAttributes($ad),
            'simple_packages' => $simplePackages,
            'purchased_simple_package_ids' => $purchasedSimplePackageIds,
            'purchased_packages' => $purchasedPackagesList,
            'is_wishlisted' => $isWishlisted,
            'created_at' => $ad->created_at->toISOString(),
            'updated_at' => $ad->updated_at->toISOString(),
        ];

        if ($includeDetails) {
            // Override price with formatted version for details view (already formatted above with default currency)
            $formatted['price'] = $ad->price ? default_currency().' '.number_format((float) $ad->price, 0) : null;

            $formatted = array_merge($formatted, [
                'location' => trim(($ad->address ?? '').', '.($ad->city ?? '')),
                'latitude' => $ad->latitude !== null ? (float) $ad->latitude : null,
                'longitude' => $ad->longitude !== null ? (float) $ad->longitude : null,
                'category' => $ad->category ? $ad->category->name : null,
                'categoryPath' => $this->getCategoryPath($ad->category),
                'condition' => ucfirst($ad->condition ?? ''),
                'adId' => (string) $ad->id,
                'shipping' => $ad->shipping_cost ? '₹'.number_format((float) $ad->shipping_cost, 0) : null,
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
                    'followers' => (int) ($ad->user->followers_count ?? $ad->user->followers()->count()),
                    'is_following' => $ad->user->isFollowedBy(Auth::id()),
                    'profile_image' => $ad->user->profile_image,
                    'profile_image_url' => $ad->user->profile_image_url,
                    'isOnline' => $ad->user->isOnline(),
                    'phone' => $ad->phone_number ? substr($ad->phone_number, 0, 4).'***' : null,
                    'phoneFull' => $ad->phone_number, // Full phone number for display
                ] : null,
            ]);
        }

        return $formatted;
    }

    /**
     * Format a collection of ads for frontend display.
     */
    public function formatAds(EloquentCollection|Collection|LengthAwarePaginator $ads, bool $includeDetails = false, bool $loadPackages = false): array
    {
        return $ads->map(function ($ad) use ($includeDetails, $loadPackages) {
            return $this->formatAd($ad, $includeDetails, $loadPackages);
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
        if (! $images || $images->isEmpty()) {
            return [];
        }

        return $images->map(function ($image) {
            $imageUrl = $this->normalizeStorageUrl(
                $image->image_url ?: ($image->image_path ? Storage::url($image->image_path) : null)
            );
            $mainImageUrl = $this->normalizeStorageUrl(
                $image->main_image_url ?: ($image->main_image_path ? Storage::url($image->main_image_path) : $imageUrl)
            );
            $detailImageUrl = $this->normalizeStorageUrl(
                $image->detail_image_url ?: ($image->detail_image_path ? Storage::url($image->detail_image_path) : $imageUrl)
            );
            $thumbImageUrl = $this->normalizeStorageUrl(
                $image->thumb_image_url ?: ($image->thumb_image_path ? Storage::url($image->thumb_image_path) : $imageUrl)
            );
            $mobileThumbImageUrl = $this->normalizeStorageUrl(
                $image->mobile_thumb_image_url ?: ($image->mobile_thumb_image_path ? Storage::url($image->mobile_thumb_image_path) : $thumbImageUrl)
            );

            return [
                'id' => $image->id,
                'image_url' => $imageUrl,
                'image_path' => $image->image_path,
                'main_image_url' => $mainImageUrl,
                'main_image_path' => $image->main_image_path ?: $image->image_path,
                'detail_image_url' => $detailImageUrl,
                'detail_image_path' => $image->detail_image_path ?: $image->image_path,
                'thumb_image_url' => $thumbImageUrl,
                'thumb_image_path' => $image->thumb_image_path ?: $image->image_path,
                'mobile_thumb_image_url' => $mobileThumbImageUrl,
                'mobile_thumb_image_path' => $image->mobile_thumb_image_path ?: ($image->thumb_image_path ?: $image->image_path),
                'is_primary' => $image->is_primary,
            ];
        })->filter(function ($img) {
            return ! empty($img['image_url']);
        })->values()->toArray();
    }

    private function normalizeStorageUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        $path = str_starts_with($url, '/') ? $url : '/'.$url;

        return url($path);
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
                    'label' => $customField->customField->name,
                    'icon' => $customField->customField->icon,
                    'is_highlighted' => $customField->customField->is_highlighted,
                ];
            }
        }

        return $customFields;
    }

    /**
     * Format ad attributes for frontend (deprecated - use formatCustomFields).
     *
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
        if (! $category) {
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
    public function loadAdsWithRelations(array $filters = [], int $perPage = 20, bool $loadPackages = false, ?int $page = null): LengthAwarePaginator
    {
        $userId = Auth::id();

        $withRelations = [
            'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc');
            },
            'category',
            'user',
            'customFields.customField',
        ];

        // Only load packages if $loadPackages is true
        if ($loadPackages) {
            $withRelations['packages'] = function ($query) {
                $query->select('packages.id', 'packages.type', 'packages.title', 'packages.icon', 'packages.ribbon_color', 'packages.slug', 'packages.is_spotlight')
                    ->withPivot('package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'boost_options', 'items_in_list', 'starts_at', 'expires_at');
            };
        }

        // Eager load wishlist relationship for current user if authenticated
        if ($userId) {
            $withRelations['wishlistedBy'] = function ($query) use ($userId) {
                $query->where('user_id', $userId);
            };
        }

        $query = Ad::with($withRelations);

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

        if (isset($filters['state_id'])) {
            $query->where('state_id', $filters['state_id']);
        }

        if (isset($filters['city_name']) && trim((string) $filters['city_name']) !== '') {
            $query->whereRaw('LOWER(TRIM(ads.city)) = ?', [strtolower(trim($filters['city_name']))]);
        }

        if (isset($filters['slug'])) {
            $query->where('slug', $filters['slug']);
        }

        // Boost city-scoped: ad_package.boost_options contains 'city' (or legacy boost_scope='city'). Only show to visitors in that ad's city.
        // Skip when: loading user's own ads (My Ads), or when skip_city_boost_filter for featured ads (show all ads with packages).
        $isOwnAds = isset($filters['user_id']);
        $skipCityBoost = ! empty($filters['skip_city_boost_filter']);
        if (! $isOwnAds && ! $skipCityBoost) {
            $visitorCity = isset($filters['visitor_city']) ? trim((string) $filters['visitor_city']) : null;
            $visitorCityNorm = $visitorCity !== '' ? strtolower($visitorCity) : null;

            $cityScopedBoost = function ($pq) {
                $pq->where('packages.type', 2)
                    ->whereJsonContains('ad_package.boost_options', 'city')
                    ->where(function ($eq) {
                        $eq->whereNull('ad_package.expires_at')
                            ->orWhere('ad_package.expires_at', '>', now());
                    });
            };

            if ($visitorCityNorm !== null) {
                $query->where(function ($q) use ($visitorCityNorm, $cityScopedBoost) {
                    $q->whereDoesntHave('packages', $cityScopedBoost)
                        ->orWhereHas('packages', function ($pq) use ($visitorCityNorm, $cityScopedBoost) {
                            $cityScopedBoost($pq);
                            $pq->whereRaw('LOWER(TRIM(ads.city)) = ?', [$visitorCityNorm]);
                        });
                });
            } else {
                $query->whereDoesntHave('packages', $cityScopedBoost);
            }
        }

        if (! empty($filters['exclude_ad_ids'] ?? [])) {
            $query->whereNotIn('id', $filters['exclude_ad_ids']);
        }

        if (isset($filters['price_min']) && is_numeric($filters['price_min'])) {
            $query->where('price', '>=', (float) $filters['price_min']);
        }
        if (isset($filters['price_max']) && is_numeric($filters['price_max'])) {
            $query->where('price', '<=', (float) $filters['price_max']);
        }

        if (! empty($filters['with_picture'])) {
            $query->whereHas('images');
        }

        // Only ads that have purchased packages (simple, promotion, or boost) – for featured ads
        if (! empty($filters['has_packages'])) {
            $query->whereHas('packages', function ($pq) {
                $pq->where(function ($q) {
                    $q->whereNull('ad_package.expires_at')
                        ->orWhere('ad_package.expires_at', '>', now());
                });
            });
            // Order by most recently packaged when requested (for featured ads)
            if (! empty($filters['order_by_latest_package'])) {
                $query->orderByDesc(
                    DB::raw('(SELECT MAX(ad_package.created_at) FROM ad_package WHERE ad_package.ad_id = ads.id)')
                );
            }
        }

        // Year range filter (year_from, year_to) – filter by custom field slug 'year'
        $attributes = $filters['attributes'] ?? [];
        if (is_array($attributes)) {
            $yearFrom = isset($attributes['year_from']) && is_numeric($attributes['year_from']) ? (float) $attributes['year_from'] : null;
            $yearTo = isset($attributes['year_to']) && is_numeric($attributes['year_to']) ? (float) $attributes['year_to'] : null;
            if ($yearFrom !== null || $yearTo !== null) {
                $query->whereHas('customFields', function ($q) use ($yearFrom, $yearTo) {
                    $q->whereHas('customField', function ($cq) {
                        $cq->where('slug', 'year');
                    });
                    $q->where(function ($q2) use ($yearFrom, $yearTo) {
                        if ($yearFrom !== null && $yearTo !== null) {
                            $q2->whereBetween('value_number', [$yearFrom, $yearTo]);
                        } elseif ($yearFrom !== null) {
                            $q2->where('value_number', '>=', $yearFrom);
                        } else {
                            $q2->where('value_number', '<=', $yearTo);
                        }
                    });
                });
            }
            // Remove year_from/year_to so they are not processed as exact slug matches
            $attributes = array_diff_key($attributes, array_flip(['year_from', 'year_to']));
        }

        // Mileage range filter (mileage_min, mileage_max) – filter by custom field slug 'mileage'
        if (is_array($attributes)) {
            $mileageMin = isset($attributes['mileage_min']) && is_numeric($attributes['mileage_min']) ? (float) $attributes['mileage_min'] : null;
            $mileageMax = isset($attributes['mileage_max']) && is_numeric($attributes['mileage_max']) ? (float) $attributes['mileage_max'] : null;
            if ($mileageMin !== null || $mileageMax !== null) {
                $query->whereHas('customFields', function ($q) use ($mileageMin, $mileageMax) {
                    $q->whereHas('customField', function ($cq) {
                        $cq->where('slug', 'mileage');
                    });
                    $q->where(function ($q2) use ($mileageMin, $mileageMax) {
                        if ($mileageMin !== null && $mileageMax !== null) {
                            $q2->whereBetween('value_number', [$mileageMin, $mileageMax]);
                        } elseif ($mileageMin !== null) {
                            $q2->where('value_number', '>=', $mileageMin);
                        } else {
                            $q2->where('value_number', '<=', $mileageMax);
                        }
                    });
                });
            }
            $attributes = array_diff_key($attributes, array_flip(['mileage_min', 'mileage_max']));
        }

        // Attribute filters (custom field slug => value), e.g. ['make' => 'Toyota', 'model' => 'Corolla']
        if (! empty($attributes) && is_array($attributes)) {
            foreach ($attributes as $slug => $value) {
                if ($value === null || $value === '' || $value === 'all') {
                    continue;
                }
                $query->whereHas('customFields', function ($q) use ($slug, $value) {
                    $q->whereHas('customField', function ($cq) use ($slug) {
                        $cq->where('slug', $slug);
                    });
                    $q->where(function ($q2) use ($value) {
                        $numericVal = is_numeric($value) ? (float) $value : null;
                        $q2->where('value_text', $value);
                        if ($numericVal !== null) {
                            $q2->orWhere('value_number', $numericVal);
                        }
                    });
                });
            }
        }

        // My Ads: show last created ad first.
        if (isset($filters['user_id'])) {
            $query->orderBy('id', 'desc');
        } elseif (empty($filters['has_packages']) || empty($filters['order_by_latest_package'])) {
            // Default ordering (skip if order_by_latest_package already set)
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * Load a single ad by slug with all relationships.
     */
    public function loadAdBySlug(string $slug): ?Ad
    {
        $userId = Auth::id();

        $withRelations = [
            'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc');
            },
            'category',
            'category.parent',
            'user' => function ($q) {
                $q->withCount('followers');
            },
            'customFields.customField',
            'packages' => function ($query) {
                $query->select('packages.id', 'packages.type', 'packages.title', 'packages.icon', 'packages.ribbon_color', 'packages.slug')
                    ->withPivot('package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'boost_options', 'items_in_list', 'starts_at', 'expires_at');
            },
        ];

        // Eager load wishlist relationship for current user if authenticated
        if ($userId) {
            $withRelations['wishlistedBy'] = function ($query) use ($userId) {
                $query->where('user_id', $userId);
            };
        }

        return Ad::with($withRelations)->where('slug', $slug)->first();
    }

    /**
     * Load ads for a location slug: state, city, or city area (direct name in URL).
     * Resolves in order: state by slug, then city by slug, then city area by slug.
     * Returns [paginator, locationTitle] or [null, null] if slug not found.
     *
     * @return array{0: LengthAwarePaginator|null, 1: string|null}
     */
    public function loadAdsForLocation(string $locationSlug, int $page = 1, int $perPage = 30): array
    {
        $slug = trim($locationSlug);
        if ($slug === '') {
            return [null, null];
        }

        $visitorCity = visitor_location('city');
        $filters = ['status' => 'active'];
        if ($visitorCity !== null && trim($visitorCity) !== '') {
            $filters['visitor_city'] = $visitorCity;
        }

        $state = State::where('slug', $slug)->first();
        if ($state) {
            $filters['state_id'] = $state->id;
            $paginator = $this->loadAdsWithRelations($filters, $perPage, true, $page); // loadPackages = true

            return [$paginator, $state->name];
        }

        $city = City::where('slug', $slug)->first();
        if ($city) {
            $filters['state_id'] = $city->state_id;
            $filters['city_name'] = $city->name;
            $paginator = $this->loadAdsWithRelations($filters, $perPage, true, $page); // loadPackages = true

            return [$paginator, $city->name];
        }

        $area = CityArea::where('slug', $slug)->with('city')->first();
        if ($area && $area->city) {
            $filters['state_id'] = $area->city->state_id;
            $filters['city_name'] = $area->city->name;
            $paginator = $this->loadAdsWithRelations($filters, $perPage, true, $page); // loadPackages = true

            return [$paginator, $area->name];
        }

        return [null, null];
    }

    /**
     * Get location filters and title for a location slug (state, city, or city area).
     * Returns ['state_id' => int, 'city_name' => string|null, 'title' => string] or null.
     *
     * @return array{state_id: int, city_name: string|null, title: string}|null
     */
    public function getLocationFiltersAndTitle(string $locationSlug): ?array
    {
        $slug = trim($locationSlug);
        if ($slug === '') {
            return null;
        }

        $state = State::where('slug', $slug)->first();
        if ($state) {
            return ['state_id' => $state->id, 'city_name' => null, 'title' => $state->name];
        }

        $city = City::where('slug', $slug)->first();
        if ($city) {
            return ['state_id' => $city->state_id, 'city_name' => $city->name, 'title' => $city->name];
        }

        $area = CityArea::where('slug', $slug)->with('city')->first();
        if ($area && $area->city) {
            return [
                'state_id' => $area->city->state_id,
                'city_name' => $area->city->name,
                'title' => $area->name,
            ];
        }

        return null;
    }

    /**
     * Load ads for category + location (both any level). Returns [paginator, locationTitle] or [null, null].
     *
     * @return array{0: LengthAwarePaginator|null, 1: string|null}
     */
    public function loadAdsForCategoryAndLocation(
        string $categorySlug,
        string $locationSlug,
        int $page = 1,
        int $perPage = 30
    ): array {
        $categoryIds = $this->getCategoryIdsForSlug($categorySlug);
        if ($categoryIds->isEmpty()) {
            return [null, null];
        }

        $locationData = $this->getLocationFiltersAndTitle($locationSlug);
        if ($locationData === null) {
            return [null, null];
        }

        $visitorCity = visitor_location('city');
        $filters = [
            'category_ids' => $categoryIds,
            'status' => 'active',
            'state_id' => $locationData['state_id'],
        ];
        if (isset($locationData['city_name']) && $locationData['city_name'] !== null) {
            $filters['city_name'] = $locationData['city_name'];
        }
        if ($visitorCity !== null && trim($visitorCity) !== '') {
            $filters['visitor_city'] = $visitorCity;
        }

        $paginator = $this->loadAdsWithRelations($filters, $perPage, false, $page);

        return [$paginator, $locationData['title']];
    }

    /**
     * Load ads for a category (including subcategories).
     * Optionally filters by visitor city (only ads in current location) when $visitorCity is set.
     * Wishlist status is automatically included via loadAdsWithRelations.
     */
    public function loadAdsForCategory(string $categorySlug, int $perPage = 20, ?string $visitorCity = null): LengthAwarePaginator
    {
        $category = Category::where('slug', $categorySlug)
            ->where('is_active', true)
            ->first();

        if (! $category) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        // Get category and all subcategories
        $categoryIds = Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id');

        $filters = [
            'category_ids' => $categoryIds,
            'status' => 'active',
        ];
        if ($visitorCity !== null && trim($visitorCity) !== '') {
            $filters['visitor_city'] = $visitorCity;
        }

        return $this->loadAdsWithRelations($filters, $perPage);
    }

    /**
     * Load spotlight ads for a category.
     * Uses simple packages marked is_spotlight=true. Limited by package's number_of_item_display.
     */
    public function loadSpotlightAdsForCategory(string $categorySlug, ?string $visitorCity = null): \Illuminate\Support\Collection
    {
        return $this->loadSpotlightAdsForCategoryWithContext($categorySlug, $visitorCity, []);
    }

    /**
     * Load spotlight ads for a category with optional rotation context.
     */
    public function loadSpotlightAdsForCategoryWithContext(
        string $categorySlug,
        ?string $visitorCity = null,
        array $rotationContext = []
    ): \Illuminate\Support\Collection {
        $categoryIds = $this->getCategoryIdsForSlug($categorySlug);
        if ($categoryIds->isEmpty()) {
            return collect([]);
        }

        $spotlightPackages = \App\Models\Package::where('status', 1)
            ->where('type', 0)
            ->where('is_spotlight', true)
            ->where(function ($q) {
                $q->whereNotNull('number_of_item_display')
                    ->where('number_of_item_display', '>', 0);
            })
            ->orderBy('sort_order')
            ->get();

        if ($spotlightPackages->isEmpty()) {
            return collect([]);
        }

        $allAds = collect([]);
        foreach ($spotlightPackages as $package) {
            $limit = (int) $package->number_of_item_display;
            $ads = $this->loadAdsByPackageForCategory($categoryIds, $package->id, $limit, $visitorCity, $rotationContext);
            $allAds = $allAds->merge($ads);
        }

        return $allAds->unique('id')->take(6);
    }

    /**
     * Load package ads for a category, dynamically from simple packages.
     * Gets all packages with type=simple, ordered by sort_order.
     * Each group limited by package's number_of_item_display.
     * Only includes packages that have number_of_item_display > 0.
     */
    public function loadPackageAdsForCategory(string $categorySlug, ?string $visitorCity = null): array
    {
        return $this->loadPackageAdsForCategoryWithContext($categorySlug, $visitorCity, []);
    }

    /**
     * Load package ads for a category with optional rotation context.
     */
    public function loadPackageAdsForCategoryWithContext(
        string $categorySlug,
        ?string $visitorCity = null,
        array $rotationContext = []
    ): array {
        $categoryIds = $this->getCategoryIdsForSlug($categorySlug);
        if ($categoryIds->isEmpty()) {
            return ['groups' => []];
        }

        $packages = \App\Models\Package::where('status', 1)
            ->where('type', 0)
            ->where(function ($q) {
                $q->where('is_spotlight', false)
                    ->orWhereNull('is_spotlight');
            })
            ->where(function ($q) {
                $q->whereNotNull('number_of_item_display')
                    ->where('number_of_item_display', '>', 0);
            })
            ->orderBy('sort_order')
            ->get();

        $groups = [];
        foreach ($packages as $package) {
            $limit = (int) $package->number_of_item_display;
            $ads = $this->loadAdsByPackageForCategory($categoryIds, $package->id, $limit, $visitorCity, $rotationContext);
            $ribbonColor = $package->ribbon_color;
            $groups[] = [
                'key' => $package->slug,
                /** Top-level copy so Inertia/JSON clients always get color without relying on nested `package` */
                'ribbon_color' => $ribbonColor,
                'package' => [
                    'id' => $package->id,
                    'title' => $package->title,
                    'slug' => $package->slug,
                    'ribbon_color' => $ribbonColor,
                    'icon' => $package->icon ?? null,
                ],
                'ads' => $ads,
            ];
        }

        return ['groups' => $groups];
    }

    /**
     * Load ads that have a specific package, for given category IDs.
     */
    protected function loadAdsByPackageForCategory(
        \Illuminate\Support\Collection $categoryIds,
        int $packageId,
        int $limit,
        ?string $visitorCity,
        array $rotationContext = []
    ): \Illuminate\Support\Collection {
        if ($limit <= 0) {
            return collect([]);
        }

        $normalizedCity = $visitorCity !== null && trim($visitorCity) !== '' ? strtolower(trim($visitorCity)) : null;
        $candidateIdsQuery = Ad::query()
            ->join('ad_package', 'ad_package.ad_id', '=', 'ads.id')
            ->whereIn('ads.category_id', $categoryIds)
            ->where('ads.status', 'active')
            ->where('ad_package.package_id', $packageId)
            ->where(function ($eq) {
                $eq->whereNull('ad_package.expires_at')
                    ->orWhere('ad_package.expires_at', '>', now());
            });

        if ($normalizedCity !== null) {
            $candidateIdsQuery->whereRaw('LOWER(TRIM(ads.city)) = ?', [$normalizedCity]);
        }

        $candidateIds = $candidateIdsQuery
            ->select('ads.id')
            ->selectRaw('MIN(ad_package.id) as first_pivot_id')
            ->groupBy('ads.id')
            ->orderBy('first_pivot_id', 'asc')
            ->orderBy('ads.id', 'asc')
            ->pluck('ads.id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->toArray();

        if ($candidateIds === []) {
            return collect([]);
        }

        $sessionKey = $this->buildPackageRotationSessionKey($packageId, $rotationContext);
        $offset = $this->getPackageRotationOffset($sessionKey, count($candidateIds));
        $selectedIds = $this->takeCircularIds($candidateIds, $offset, $limit);
        $this->setPackageRotationOffset($sessionKey, ($offset + $limit) % count($candidateIds));

        $userId = Auth::id();
        $with = [
            'images' => fn ($q) => $q->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc'),
            'category',
            'packages' => fn ($q) => $q->select('packages.id', 'packages.type', 'packages.title', 'packages.icon', 'packages.ribbon_color', 'packages.slug')
                ->withPivot('package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'boost_options', 'items_in_list', 'starts_at', 'expires_at'),
        ];
        if ($userId) {
            $with['wishlistedBy'] = fn ($q) => $q->where('user_id', $userId);
        }

        $ads = Ad::with($with)
            ->whereIn('id', $selectedIds)
            ->get();

        $positionById = array_flip($selectedIds);

        return $ads
            ->sortBy(fn (Ad $ad) => $positionById[$ad->id] ?? PHP_INT_MAX)
            ->values();
    }

    /**
     * Build a deterministic session key for rotating package ads.
     */
    protected function buildPackageRotationSessionKey(int $packageId, array $rotationContext = []): string
    {
        ksort($rotationContext);
        $contextHash = md5(json_encode($rotationContext));

        return sprintf('ad_package_rotation.%d.%s', $packageId, $contextHash);
    }

    /**
     * Get a valid offset from session for a candidate pool size.
     */
    protected function getPackageRotationOffset(string $sessionKey, int $poolSize): int
    {
        if ($poolSize <= 0 || ! request()->hasSession()) {
            return 0;
        }

        $offset = (int) request()->session()->get($sessionKey, 0);

        return $offset % $poolSize;
    }

    /**
     * Persist next offset to session.
     */
    protected function setPackageRotationOffset(string $sessionKey, int $nextOffset): void
    {
        if (! request()->hasSession()) {
            return;
        }

        request()->session()->put($sessionKey, max(0, $nextOffset));
    }

    /**
     * Take a circular window of IDs from an ordered list.
     *
     * @param  array<int, int>  $orderedIds
     * @return array<int, int>
     */
    protected function takeCircularIds(array $orderedIds, int $offset, int $limit): array
    {
        $total = count($orderedIds);
        if ($total === 0 || $limit <= 0) {
            return [];
        }

        $start = $offset % $total;
        $take = min($limit, $total);
        $result = [];

        for ($i = 0; $i < $take; $i++) {
            $index = ($start + $i) % $total;
            $result[] = $orderedIds[$index];
        }

        return $result;
    }

    /**
     * Get category IDs (category + subcategories) for slug.
     */
    protected function getCategoryIdsForSlug(string $categorySlug): \Illuminate\Support\Collection
    {
        $category = Category::where('slug', $categorySlug)->where('is_active', true)->first();
        if (! $category) {
            return collect([]);
        }

        return Category::where('id', $category->id)
            ->orWhere('parent_id', $category->id)
            ->pluck('id');
    }

    /**
     * Load normal ads for category (excluding ad IDs), paginated.
     *
     * @param  array<string, mixed>  $listingFilters  Optional: price_min, price_max, with_picture, attributes (slug => value)
     */
    public function loadNormalAdsForCategory(
        string $categorySlug,
        int $page = 1,
        int $perPage = 30,
        array $excludeAdIds = [],
        ?string $visitorCity = null,
        array $listingFilters = []
    ): LengthAwarePaginator {
        $categoryIds = $this->getCategoryIdsForSlug($categorySlug);
        if ($categoryIds->isEmpty()) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        $filters = [
            'category_ids' => $categoryIds,
            'status' => 'active',
            'exclude_ad_ids' => $excludeAdIds,
        ];
        if ($visitorCity !== null && trim($visitorCity) !== '') {
            $filters['visitor_city'] = $visitorCity;
        }
        if (isset($listingFilters['price_min'])) {
            $filters['price_min'] = $listingFilters['price_min'];
        }
        if (isset($listingFilters['price_max'])) {
            $filters['price_max'] = $listingFilters['price_max'];
        }
        if (! empty($listingFilters['with_picture'])) {
            $filters['with_picture'] = true;
        }
        if (! empty($listingFilters['attributes']) && is_array($listingFilters['attributes'])) {
            $filters['attributes'] = $listingFilters['attributes'];
        }

        return $this->loadAdsWithRelations($filters, $perPage, true, $page);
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
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Map condition from form to database enum.
     */
    public function mapCondition(?string $condition): ?string
    {
        if (! $condition || trim($condition) === '') {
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

    /**
     * Get the previous ad in the same category, or parent category if not found (only id and slug for performance).
     */
    public function getPreviousAd(Ad $currentAd): ?array
    {
        if (! $currentAd->category_id) {
            return null;
        }

        // First, try to find in the same category
        $previousAd = Ad::where('category_id', $currentAd->category_id)
            ->where('status', 'active')
            ->where('id', '<', $currentAd->id)
            ->select('id', 'slug')
            ->orderBy('id', 'desc')
            ->first();

        // If not found in same category, try parent category
        if (! $previousAd) {
            // Load category with parent if not already loaded
            if (! $currentAd->relationLoaded('category')) {
                $currentAd->load('category');
            }

            if ($currentAd->category && $currentAd->category->parent_id) {
                $previousAd = Ad::where('category_id', $currentAd->category->parent_id)
                    ->where('status', 'active')
                    ->where('id', '<', $currentAd->id)
                    ->select('id', 'slug')
                    ->orderBy('id', 'desc')
                    ->first();
            }
        }

        return $previousAd ? [
            'id' => $previousAd->id,
            'slug' => $previousAd->slug,
        ] : null;
    }

    /**
     * Get the next ad in the same category, or parent category if not found (only id and slug for performance).
     */
    public function getNextAd(Ad $currentAd): ?array
    {
        if (! $currentAd->category_id) {
            return null;
        }

        // First, try to find in the same category
        $nextAd = Ad::where('category_id', $currentAd->category_id)
            ->where('status', 'active')
            ->where('id', '>', $currentAd->id)
            ->select('id', 'slug')
            ->orderBy('id', 'asc')
            ->first();

        // If not found in same category, try parent category
        if (! $nextAd) {
            // Load category with parent if not already loaded
            if (! $currentAd->relationLoaded('category')) {
                $currentAd->load('category');
            }

            if ($currentAd->category && $currentAd->category->parent_id) {
                $nextAd = Ad::where('category_id', $currentAd->category->parent_id)
                    ->where('status', 'active')
                    ->where('id', '>', $currentAd->id)
                    ->select('id', 'slug')
                    ->orderBy('id', 'asc')
                    ->first();
            }
        }

        return $nextAd ? [
            'id' => $nextAd->id,
            'slug' => $nextAd->slug,
        ] : null;
    }

    /**
     * Search ads by query (title/description). Optionally filter by city and sort by distance from (lat, lng).
     * Returns array of ads with id, slug, title, location_text, distance_km (when lat/lng provided).
     */
    public function searchAds(string $q, ?float $lat = null, ?float $lng = null, int $limit = 15, ?string $city = null, ?string $visitorCity = null): array
    {
        $term = trim($q);
        if ($term === '') {
            return [];
        }

        $query = Ad::query()
            ->where('status', 'active')
            ->where(function ($builder) use ($term) {
                $like = '%'.$term.'%';
                $builder->where('title', 'like', $like)
                    ->orWhere('description', 'like', $like);
            })
            ->with([
                'category',
                'state',
                'country',
                'images' => fn ($q) => $q->orderBy('is_primary', 'desc')->orderBy('sort_order')->limit(1),
            ]);

        // Boost city-scoped: ad_package.boost_options contains 'city' (or legacy boost_scope='city')
        $visitorCityNorm = $visitorCity !== null && trim($visitorCity) !== '' ? strtolower(trim($visitorCity)) : null;
        $cityScopedBoost = function ($pq) {
            $pq->where('packages.type', 2)
                ->whereJsonContains('ad_package.boost_options', 'city')
                ->where(function ($eq) {
                    $eq->whereNull('ad_package.expires_at')
                        ->orWhere('ad_package.expires_at', '>', now());
                });
        };
        if ($visitorCityNorm !== null) {
            $query->where(function ($q) use ($visitorCityNorm, $cityScopedBoost) {
                $q->whereDoesntHave('packages', $cityScopedBoost)
                    ->orWhereHas('packages', function ($pq) use ($visitorCityNorm, $cityScopedBoost) {
                        $cityScopedBoost($pq);
                        $pq->whereRaw('LOWER(TRIM(ads.city)) = ?', [$visitorCityNorm]);
                    });
            });
        } else {
            $query->whereDoesntHave('packages', $cityScopedBoost);
        }

        if ($city !== null && $city !== '') {
            $query->where(function ($builder) use ($city) {
                $cityLike = '%'.$city.'%';
                $builder->where('city', 'like', $cityLike)
                    ->orWhere('address', 'like', $cityLike);
            });
        }

        if ($lat !== null && $lng !== null) {
            // Haversine distance in km (approximate)
            $query->selectRaw('ads.*, (6371 * acos(least(1, greatest(-1,
                cos(radians(?)) * cos(radians(ads.latitude)) * cos(radians(ads.longitude) - radians(?))
                + sin(radians(?)) * sin(radians(ads.latitude))
            )))) AS distance_km', [$lat, $lng, $lat])
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->orderByRaw('distance_km ASC');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $ads = $query->limit($limit)->get();

        return $ads->map(function (Ad $ad) {
            $locationText = trim(implode(', ', array_filter([$ad->address, $ad->city])));
            if ($locationText === '') {
                $locationText = $ad->state?->name ?? $ad->country?->name ?? '';
            }
            $firstImage = $ad->images->first();
            $imageUrl = null;
            if ($firstImage) {
                $imageUrl = $firstImage->mobile_thumb_image_url
                    ?? $firstImage->thumb_image_url
                    ?? $firstImage->image_url
                    ?? ($firstImage->image_path ? Storage::url($firstImage->image_path) : null);
                $imageUrl = $this->normalizeStorageUrl($imageUrl);
            }
            $item = [
                'id' => $ad->id,
                'slug' => $ad->slug,
                'title' => $ad->title,
                'location_text' => $locationText,
                'category_name' => $ad->category?->name,
                'image_url' => $imageUrl,
            ];
            if (isset($ad->distance_km)) {
                $item['distance_km'] = round((float) $ad->distance_km, 1);
            }

            return $item;
        })->toArray();
    }

    /**
     * Simple packages for ad-activated email upsell: active type-0 only, excludes Spotlight rows
     * (same rule as non-spotlight prerequisites), ordered by sort_order then title.
     *
     * @return array<int, array{slug: string, title: string, short_description: string, icon_svg: string}>
     */
    public function simplePackagesCatalogForAdActivatedMail(): array
    {
        return Package::query()
            ->simple()
            ->active()
            ->where(function ($q) {
                $q->whereNull('is_spotlight')
                    ->orWhere('is_spotlight', false);
            })
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get(['id', 'slug', 'title', 'short_description', 'icon'])
            ->map(function (Package $package) {
                $blurb = (string) ($package->short_description ?? '');
                $blurb = trim(html_entity_decode(strip_tags($blurb), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

                return [
                    'slug' => (string) ($package->slug ?? ''),
                    'title' => (string) ($package->title ?? 'Package'),
                    'short_description' => $blurb,
                    'icon_svg' => $this->packageIconSvgForEmail($package->icon ?? null, (int) $package->id),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Package icon column from DB (SVG markup). Email root &lt;svg&gt;: xmlns, optional viewBox, width/height 100% (size via wrapper in template).
     * Prefixes fragment ids so multiple icons in one message do not collide.
     */
    public function packageIconSvgForEmail(?string $icon, int $idSuffix = 0): string
    {
        $raw = trim((string) $icon);
        if ($raw === '' || ! preg_match('/<\s*svg/i', $raw)) {
            return '<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.5" fill="#94A3B8"/></svg>';
        }

        $raw = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $raw) ?? $raw;
        $raw = preg_replace('/\bon\w+\s*=\s*("|\')[^"\']*\1/i', '', $raw) ?? $raw;

        $firstGt = strpos($raw, '>');
        $lastClose = strripos($raw, '</svg>');
        if ($firstGt === false || $lastClose === false || $lastClose <= $firstGt) {
            return '<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.5" fill="#94A3B8"/></svg>';
        }

        $openTag = substr($raw, 0, $firstGt + 1);
        $inner = substr($raw, $firstGt + 1, $lastClose - $firstGt - 1);

        $viewBox = '0 0 24 24';
        if (preg_match('/\bviewBox\s*=\s*(["\'])(.*?)\1/is', $openTag, $vb)) {
            $candidate = trim(html_entity_decode($vb[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($candidate !== '') {
                $viewBox = $candidate;
            }
        }

        $prefix = 'p'.$idSuffix.'-';
        $inner = preg_replace_callback('/\bid\s*=\s*(["\'])([^"\']+)\1/', function (array $m) use ($prefix) {
            return 'id='.$m[1].$prefix.$m[2].$m[1];
        }, $inner) ?? $inner;
        $inner = preg_replace('/url\(\s*#([a-zA-Z0-9_-]+)\s*\)/', 'url(#'.$prefix.'$1)', $inner) ?? $inner;

        $vbEsc = htmlspecialchars($viewBox, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return '<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="'.$vbEsc.'">'.$inner.'</svg>';
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Relations\Pivot|object  $pivot
     */
    private function isAdPackagePivotNotExpired(object $pivot): bool
    {
        $startsAt = $pivot->starts_at ?? null;
        if ($startsAt !== null) {
            if ($startsAt instanceof \DateTimeInterface) {
                if ($startsAt > now()) {
                    return false;
                }
            } elseif (Carbon::parse((string) $startsAt)->isFuture()) {
                return false;
            }
        }

        $expires = $pivot->expires_at ?? null;
        if ($expires === null) {
            return true;
        }
        if ($expires instanceof \DateTimeInterface) {
            return $expires > now();
        }

        return Carbon::parse((string) $expires)->isFuture();
    }
}
