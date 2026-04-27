<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Str;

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

                $pkgCurrency = $package->currency ?? $currency;
                $pkgPrice = $package->price ?? $totalPrice;
                $priceInDefault = null;
                if ($pkgCurrency && $pkgCurrency !== default_currency()) {
                    $converted = convert_to_default_currency((float) $pkgPrice, $pkgCurrency);
                    if ($converted !== null) {
                        $priceInDefault = $converted;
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
                    'price' => $pkgPrice,
                    'currency' => $pkgCurrency,
                    'price_in_default_currency' => $priceInDefault,
                    'original_price' => $totalPrice,
                    'cut_price' => $totalPrice,
                    'promotion_price' => $pkgPrice,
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
                    'items_in_list' => $package->items_in_list,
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
            ->with(['options' => fn ($q) => $q->orderBy('sort_order')])
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->limit($limit)
            ->get()
            ->map(function ($package) {
                $firstOption = $package->options->first();

                return [
                    'id' => $package->id,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'slug' => $package->slug,
                    'ribbon_color' => $package->ribbon_color,
                    'is_spotlight' => (bool) ($package->is_spotlight ?? false),
                    'default_option_id' => $firstOption ? $firstOption->id : null,
                ];
            });
    }

    /**
     * Active simple packages that are not Spotlight; the ad must have an active row for each before
     * purchasing a Spotlight simple package.
     *
     * @return list<int>
     */
    public function getPrerequisiteNonSpotlightSimplePackageIds(): array
    {
        return Package::query()
            ->simple()
            ->active()
            ->where(function ($q) {
                $q->whereNull('is_spotlight')
                    ->orWhere('is_spotlight', false);
            })
            ->orderBy('sort_order')
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Store selected packages for an ad. Assigns a batch_id to all pivot rows and returns it for cart.
     *
     * @return string The batch_id (UUID) assigned to this set of ad_package rows
     */
    public function storePackagesForAd(Request $request, Ad $ad): string
    {
        $batchId = (string) Str::uuid();
        $syncData = [];

        // Get data from request - try multiple methods to ensure we get the data
        $simplePackages = $request->input('simple_packages') ?? $request->get('simple_packages') ?? ($request->has('simple_packages') ? $request->simple_packages : null);
        $promotionPackages = $request->input('promotion_packages') ?? $request->get('promotion_packages') ?? ($request->has('promotion_packages') ? $request->promotion_packages : null);
        $boostPackages = $request->input('boost_packages') ?? $request->get('boost_packages') ?? ($request->has('boost_packages') ? $request->boost_packages : null);

        // Handle simple packages (type 0) - need option_id
        if (! empty($simplePackages) && is_array($simplePackages)) {
            foreach ($simplePackages as $simplePackage) {
                $package = Package::find($simplePackage['package_id']);

                if (! $package) {
                    continue;
                }

                if ($package->type == 0) {
                    $option = \App\Models\PackageOption::find($simplePackage['option_id']);

                    if (! $option) {
                        continue;
                    }

                    if ($option->package_id == $package->id) {
                        $startsAt = now();
                        $expiresAt = $option->duration_in_days
                            ? now()->addDays($option->duration_in_days)
                            : null;

                        $syncData[$package->id] = [
                            'batch_id' => $batchId,
                            'package_option_id' => $option->id,
                            'parent_package_id' => null,
                            'duration_value' => $option->duration_value,
                            'duration_type' => $option->duration_type,
                            'price' => $option->price,
                            'currency' => $option->currency,
                            'starts_at' => $startsAt,
                            'expires_at' => $expiresAt,
                        ];
                    }
                }
            }
        }

        // Handle promotion packages (type 1) - no option_id needed
        if (! empty($promotionPackages) && is_array($promotionPackages)) {
            foreach ($promotionPackages as $packageId) {
                $package = Package::find($packageId);
                if ($package && $package->type == 1) {
                    // Load simple packages included in this promotion package
                    $package->load(['simplePackages' => function ($query) {
                        $query->withPivot('package_option_id');
                    }]);

                    $startsAt = now();

                    // Save the promotion package itself - only price and currency
                    $syncData[$package->id] = [
                        'batch_id' => $batchId,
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
                            if ($option && $option->package_id == $sp->id) {
                                $simplePackageExpiresAt = $option->duration_in_days
                                    ? now()->addDays($option->duration_in_days)
                                    : null;

                                $syncData[$sp->id] = [
                                    'batch_id' => $batchId,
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

        // Handle boost packages (type 2) - snapshot package.boost_options and items_in_list at purchase (no user choice)
        if (! empty($boostPackages) && is_array($boostPackages)) {
            foreach ($boostPackages as $item) {
                $packageId = is_array($item) ? ($item['package_id'] ?? $item) : $item;
                $package = Package::find($packageId);
                if ($package && $package->type == 2) {
                    $boostOpts = is_array($package->boost_options) && ! empty($package->boost_options)
                        ? $package->boost_options
                        : ['nationwide'];
                    $startsAt = now();
                    $expiresAt = now()->addDays(7);

                    $syncData[$package->id] = [
                        'batch_id' => $batchId,
                        'package_option_id' => null,
                        'parent_package_id' => null,
                        'duration_value' => 7,
                        'duration_type' => 'days',
                        'price' => $package->price,
                        'currency' => $package->currency ?? default_currency(),
                        'boost_options' => json_encode($boostOpts),
                        'items_in_list' => $package->items_in_list,
                        'starts_at' => $startsAt,
                        'expires_at' => $expiresAt,
                    ];
                }
            }
        }

        // Add new pivot rows for this purchase. Do not use sync(): replacing the whole set
        // would detach every previously purchased package (simple, Spotlight, boost, promos) from the ad.
        foreach ($syncData as $packageId => $pivot) {
            $ad->packages()->attach((int) $packageId, $pivot);
        }

        return $batchId;
    }
}
