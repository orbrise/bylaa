<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Package;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Log;

class PackageService
{
    /**
     * Get formatted promotion packages for display.
     */
    public function getPromotionPackages(): SupportCollection
    {
        return Package::promotion()
            ->active()
            ->recommended()
            ->with(['simplePackages:id,slug,title,ribbon_color,icon', 'country:id,name'])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($package) {
                // Calculate total price from included simple packages (cut price)
                $totalPrice = 0;
                $currency = default_currency();
                foreach ($package->simplePackages as $sp) {
                    if ($sp->pivot->package_option_id) {
                        $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                        if ($selectedOption) {
                            $totalPrice += $selectedOption->price;
                            $currency = $selectedOption->currency;
                        }
                    }
                }
                
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'country' => $package->country,
                    'price' => $package->price ?? $totalPrice,
                    'currency' => $package->currency ?? $currency,
                    'original_price' => $totalPrice,
                    'cut_price' => $totalPrice,
                    'promotion_price' => $package->price ?? $totalPrice,
                    'has_discount' => $package->price !== null && $package->price < $totalPrice && $totalPrice > 0,
                    'discount_amount' => $package->price !== null && $package->price < $totalPrice ? ($totalPrice - $package->price) : 0,
                    'simple_packages' => $package->simplePackages->map(function ($sp) {
                        $selectedOption = null;
                        if ($sp->pivot->package_option_id) {
                            $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                        }
                        
                        return [
                            'id' => $sp->id,
                            'slug' => $sp->slug,
                            'title' => $sp->title,
                            'icon' => $sp->icon,
                            'ribbon_color' => $sp->ribbon_color,
                            'selected_option' => $selectedOption ? [
                                'id' => $selectedOption->id,
                                'duration_value' => $selectedOption->duration_value,
                                'duration_type' => $selectedOption->duration_type,
                                'duration_in_days' => $selectedOption->duration_in_days,
                                'formatted_duration' => $selectedOption->formatted_duration,
                                'price' => $selectedOption->price,
                                'currency' => $selectedOption->currency,
                                'formatted_price' => $selectedOption->formatted_price,
                            ] : null,
                        ];
                    }),
                ];
            });
    }

    /**
     * Get formatted simple packages for display.
     */
    public function getSimplePackages(): SupportCollection
    {
        return Package::simple()
            ->active()
            ->recommended()
            ->with(['options', 'country:id,name'])
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'country' => $package->country,
                    'options' => $package->options->map(function ($option) {
                        return [
                            'id' => $option->id,
                            'duration_value' => $option->duration_value,
                            'duration_type' => $option->duration_type,
                            'duration_in_days' => $option->duration_in_days,
                            'formatted_duration' => $option->formatted_duration,
                            'price' => $option->price,
                            'currency' => $option->currency,
                            'formatted_price' => $option->formatted_price,
                        ];
                    }),
                ];
            });
    }

    /**
     * Get formatted boost packages for display.
     */
    public function getBoostPackages(): SupportCollection
    {
        return Package::boost()
            ->active()
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'type' => $package->type,
                    'slug' => $package->slug,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'short_description' => $package->short_description,
                    'description' => $package->description,
                    'is_ribbon' => $package->is_ribbon,
                    'ribbon_color' => $package->ribbon_color,
                    'status' => $package->status,
                    'sort_order' => $package->sort_order,
                    'recommended' => $package->recommended,
                    'price' => $package->price,
                    'currency' => $package->currency ?? default_currency(),
                ];
            });
    }

    /**
     * Get all packages for packages page (promotion + simple).
     */
    public function getAllPackagesForPage(): SupportCollection
    {
        $promotionPackages = $this->getPromotionPackages();
        $simplePackages = $this->getSimplePackages();
        
        return $promotionPackages->merge($simplePackages);
    }

    /**
     * Get simple packages for premium features banner.
     */
    public function getSimplePackagesForBanner(int $limit = 4): SupportCollection
    {
        return Package::simple()
            ->active()
            ->with(['options'])
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->limit($limit)
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'slug' => $package->slug,
                    'ribbon_color' => $package->ribbon_color,
                ];
            });
    }

    /**
     * Store selected packages for an ad.
     */
    public function storePackagesForAd(Request $request, Ad $ad): void
    {
        $syncData = [];

        // Get data from request - try multiple methods to ensure we get the data
        $simplePackages = $request->input('simple_packages') ?? $request->get('simple_packages') ?? ($request->has('simple_packages') ? $request->simple_packages : null);
        $promotionPackages = $request->input('promotion_packages') ?? $request->get('promotion_packages') ?? ($request->has('promotion_packages') ? $request->promotion_packages : null);
        $boostPackages = $request->input('boost_packages') ?? $request->get('boost_packages') ?? ($request->has('boost_packages') ? $request->boost_packages : null);

        Log::info('storePackagesForAd called', [
            'ad_id' => $ad->id,
            'request_has_simple_packages' => $request->has('simple_packages'),
            'request_simple_packages_raw' => $request->input('simple_packages'),
            'request_simple_packages_get' => $request->get('simple_packages'),
            'request_simple_packages_property' => $request->simple_packages ?? 'not set',
            'simple_packages_final' => $simplePackages,
            'request_has_promotion_packages' => $request->has('promotion_packages'),
            'request_promotion_packages' => $request->input('promotion_packages'),
            'request_has_boost_packages' => $request->has('boost_packages'),
            'request_boost_packages' => $request->input('boost_packages'),
            'request_all' => $request->all(),
            'request_json' => $request->json()->all() ?? 'not json',
        ]);

        // Handle simple packages (type 0) - need option_id
        if (!empty($simplePackages) && is_array($simplePackages)) {
            Log::info('Processing simple packages', [
                'ad_id' => $ad->id,
                'simple_packages_count' => count($simplePackages),
                'simple_packages' => $simplePackages,
            ]);
            
            foreach ($simplePackages as $index => $simplePackage) {
                Log::info("Processing simple package #{$index}", [
                    'ad_id' => $ad->id,
                    'simple_package_data' => $simplePackage,
                ]);
                
                $package = Package::find($simplePackage['package_id']);
                
                if (!$package) {
                    Log::warning('Simple package not found', [
                        'ad_id' => $ad->id,
                        'package_id' => $simplePackage['package_id'] ?? 'missing',
                    ]);
                    continue;
                }
                
                Log::info('Simple package found', [
                    'ad_id' => $ad->id,
                    'package_id' => $package->id,
                    'package_type' => $package->type,
                    'expected_type' => 0,
                ]);
                
                if ($package->type === 0) {
                    $option = \App\Models\PackageOption::find($simplePackage['option_id']);
                    
                    if (!$option) {
                        Log::warning('Package option not found', [
                            'ad_id' => $ad->id,
                            'package_id' => $package->id,
                            'option_id' => $simplePackage['option_id'] ?? 'missing',
                        ]);
                        continue;
                    }
                    
                    Log::info('Package option found', [
                        'ad_id' => $ad->id,
                        'package_id' => $package->id,
                        'option_id' => $option->id,
                        'option_package_id' => $option->package_id,
                        'matches' => $option->package_id === $package->id,
                    ]);
                    
                    if ($option->package_id === $package->id) {
                        $startsAt = now();
                        $expiresAt = $option->duration_in_days 
                            ? now()->addDays($option->duration_in_days) 
                            : null;
                        
                        $syncData[$package->id] = [
                            'package_option_id' => $option->id,
                            'parent_package_id' => null,
                            'duration_value' => $option->duration_value,
                            'duration_type' => $option->duration_type,
                            'price' => $option->price,
                            'currency' => $option->currency,
                            'starts_at' => $startsAt,
                            'expires_at' => $expiresAt,
                        ];
                        
                        Log::info('Simple package added to sync data', [
                            'ad_id' => $ad->id,
                            'package_id' => $package->id,
                            'sync_data' => $syncData[$package->id],
                        ]);
                    } else {
                        Log::warning('Package option does not belong to package', [
                            'ad_id' => $ad->id,
                            'package_id' => $package->id,
                            'option_id' => $option->id,
                            'option_package_id' => $option->package_id,
                        ]);
                    }
                } else {
                    Log::warning('Package type mismatch', [
                        'ad_id' => $ad->id,
                        'package_id' => $package->id,
                        'package_type' => $package->type,
                        'expected_type' => 0,
                    ]);
                }
            }
        } else {
            Log::warning('Simple packages not found in request', [
                'ad_id' => $ad->id,
                'has_simple_packages' => $request->has('simple_packages'),
                'is_array' => is_array($request->simple_packages),
                'simple_packages_value' => $request->input('simple_packages'),
            ]);
        }

        // Handle promotion packages (type 1) - no option_id needed
        if (!empty($promotionPackages) && is_array($promotionPackages)) {
            Log::info('Processing promotion packages', [
                'ad_id' => $ad->id,
                'promotion_packages_count' => count($promotionPackages),
                'promotion_packages' => $promotionPackages,
            ]);
            
            foreach ($promotionPackages as $packageId) {
                $package = Package::find($packageId);
                if ($package && $package->type === 1) {
                    // Load simple packages included in this promotion package
                    $package->load(['simplePackages' => function ($query) {
                        $query->withPivot('package_option_id');
                    }]);
                    
                    $startsAt = now();
                    
                    // Save the promotion package itself - only price and currency
                    $syncData[$package->id] = [
                        'package_option_id' => null,
                        'parent_package_id' => null,
                        'duration_value' => null,
                        'duration_type' => null,
                        'price' => $package->price,
                        'currency' => $package->currency ?? default_currency(),
                        'starts_at' => $startsAt,
                        'expires_at' => null,
                    ];
                    
                    // Also save all included simple packages with their selected options
                    // Set parent_package_id to the promotion package ID
                    foreach ($package->simplePackages as $sp) {
                        if ($sp->pivot->package_option_id) {
                            $option = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                            if ($option && $option->package_id === $sp->id) {
                                $simplePackageExpiresAt = $option->duration_in_days 
                                    ? now()->addDays($option->duration_in_days) 
                                    : null;
                                
                                $syncData[$sp->id] = [
                                    'package_option_id' => $option->id,
                                    'parent_package_id' => $package->id,
                                    'duration_value' => $option->duration_value,
                                    'duration_type' => $option->duration_type,
                                    'price' => $option->price,
                                    'currency' => $option->currency,
                                    'starts_at' => $startsAt,
                                    'expires_at' => $simplePackageExpiresAt,
                                ];
                            }
                        }
                    }
                }
            }
        }

        // Handle boost packages (type 2) - no option_id, typically shorter duration
        if (!empty($boostPackages) && is_array($boostPackages)) {
            Log::info('Processing boost packages', [
                'ad_id' => $ad->id,
                'boost_packages_count' => count($boostPackages),
                'boost_packages' => $boostPackages,
            ]);
            
            foreach ($boostPackages as $packageId) {
                $package = Package::find($packageId);
                if ($package && $package->type === 2) {
                    $startsAt = now();
                    $expiresAt = now()->addDays(7);
                    
                    $syncData[$package->id] = [
                        'package_option_id' => null,
                        'parent_package_id' => null,
                        'duration_value' => 7,
                        'duration_type' => 'days',
                        'price' => $package->price,
                        'currency' => $package->currency ?? default_currency(),
                        'starts_at' => $startsAt,
                        'expires_at' => $expiresAt,
                    ];
                    
                    Log::info('Boost package added to sync data', [
                        'ad_id' => $ad->id,
                        'package_id' => $package->id,
                        'sync_data' => $syncData[$package->id],
                    ]);
                } else {
                    Log::warning('Boost package not found or wrong type', [
                        'ad_id' => $ad->id,
                        'package_id' => $packageId,
                        'package_found' => $package !== null,
                        'package_type' => $package ? $package->type : 'not found',
                    ]);
                }
            }
        }

        // Log sync data before syncing
        Log::info('Sync data prepared', [
            'ad_id' => $ad->id,
            'sync_data_keys' => array_keys($syncData),
            'sync_data_count' => count($syncData),
            'sync_data' => $syncData,
        ]);

        // Sync all packages to the ad
        $ad->packages()->sync($syncData);
        
        // Log what was actually synced
        $syncedPackages = $ad->fresh()->packages()->get();
        Log::info('Packages synced to ad', [
            'ad_id' => $ad->id,
            'synced_count' => $syncedPackages->count(),
            'synced_packages' => $syncedPackages->map(function ($pkg) {
                return [
                    'id' => $pkg->id,
                    'type' => $pkg->type,
                    'title' => $pkg->title,
                    'pivot' => $pkg->pivot ? [
                        'package_option_id' => $pkg->pivot->package_option_id,
                        'parent_package_id' => $pkg->pivot->parent_package_id,
                    ] : null,
                ];
            })->toArray(),
        ]);
    }
}

