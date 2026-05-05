<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Package;
use App\Services\CheckoutService;
use App\Services\PackageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class PackageController extends Controller
{
    public function __construct(
        protected PackageService $packageService,
        protected CheckoutService $checkoutService
    ) {}

    /**
     * Display packages page with ad information.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        try {
            $adId = $request->query('adId');
            $ad = null;
            if ($adId) {
                $ad = Ad::with(['category', 'images' => function ($query) {
                    $query->orderBy('is_primary', 'desc')->orderBy('sort_order');
                }])->find($adId);
            }

            // Get promotion packages (recommended + active) - show on top
            $promotionPackages = Package::promotion()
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
                        'price' => $package->price ?? $totalPrice, // Promotion price (actual/discounted price)
                        'currency' => $package->currency ?? $currency,
                        'original_price' => $totalPrice, // Total of all included simple packages (cut price)
                        'cut_price' => $totalPrice, // Alias for original_price (cut price)
                        'promotion_price' => $package->price ?? $totalPrice, // Actual promotion price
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

            // Get 3 simple packages (active + recommended) - show below
            $simplePackages = Package::simple()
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

            // Get boost packages (type = 2) - active (recommended is optional)
            $boostPackages = Package::boost()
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

            // Combine: promotion packages first, then simple packages
            $packages = $promotionPackages->merge($simplePackages);

            // Get default currency
            $defaultCurrency = default_currency();

            return Inertia::render('web/Packages', [
                'ad' => $ad,
                'packages' => $this->packageService->getAllPackagesForPage(),
                'boostPackages' => $this->packageService->getBoostPackages(),
                'defaultCurrency' => default_currency(),
                'selectedPackageSlug' => $request->query('package'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Packages page failed: '.$e->getMessage());

            return redirect()->to(web_route('home'))->withErrors(['packages' => 'Failed to load packages.']);
        }
    }

    /**
     * Store selected packages for an ad and add batch to cart (legacy flow).
     * When user pays from cart (e.g. wallet), ad packages are persisted to ad_package in
     * CheckoutService::markOrderPaid (processOrderAdPackageSelections uses PackageService::storePackagesForAd);
     * subscriptions are linked in user_subscriptions via processOrderSubscriptions.
     */
    public function store(Request $request)
    {
        // Validate request data
        $validated = $request->validate([
            'ad_id' => 'required|exists:ads,id',
            'simple_packages' => 'nullable|array',
            'simple_packages.*.package_id' => 'required|exists:packages,id',
            'simple_packages.*.option_id' => 'required|exists:package_options,id',
            'promotion_packages' => 'nullable|array',
            'promotion_packages.*' => 'exists:packages,id',
            'boost_packages' => 'nullable|array',
            'boost_packages.*' => 'required_with:boost_packages',
        ]);

        $user = $request->user();
        $ad = Ad::findOrFail($validated['ad_id']);

        // Validate that at least one package is selected
        $hasSimplePackages = ! empty($validated['simple_packages']);
        $hasPromotionPackages = ! empty($validated['promotion_packages']);
        $hasBoostPackages = ! empty($validated['boost_packages']);

        if (! $hasSimplePackages && ! $hasPromotionPackages && ! $hasBoostPackages) {
            return back()->withErrors([
                'packages' => 'Please select at least one package to purchase.',
            ]);
        }

        // Check for duplicate packages first (before any wallet operations)
        $existingPackageIds = $ad->packages()->pluck('packages.id')->toArray();
        $duplicatePackages = [];

        // Check simple packages for duplicates
        if ($hasSimplePackages) {
            foreach ($validated['simple_packages'] as $simplePackage) {
                if (in_array($simplePackage['package_id'], $existingPackageIds)) {
                    $package = Package::find($simplePackage['package_id']);
                    if ($package) {
                        $duplicatePackages[] = $package->title;
                    }
                }
            }
        }

        // Check promotion packages for duplicates
        if ($hasPromotionPackages) {
            foreach ($validated['promotion_packages'] as $packageId) {
                if (in_array($packageId, $existingPackageIds)) {
                    $package = Package::find($packageId);
                    if ($package) {
                        $duplicatePackages[] = $package->title;
                    }
                }
            }
        }

        // Check boost packages for duplicates
        if ($hasBoostPackages) {
            foreach ($validated['boost_packages'] as $packageId) {
                if (in_array($packageId, $existingPackageIds)) {
                    $package = Package::find($packageId);
                    if ($package) {
                        $duplicatePackages[] = $package->title;
                    }
                }
            }
        }

        // If there are duplicates, return validation error
        if (! empty($duplicatePackages)) {
            $packageNames = implode(', ', array_unique($duplicatePackages));

            return back()->withErrors([
                'packages' => "The following packages are already assigned to this ad: {$packageNames}. Please select different packages.",
            ]);
        }

        // Calculate total price (validate all packages exist before proceeding)
        $totalPrice = 0;
        $currency = default_currency();

        // Calculate simple packages total
        if ($hasSimplePackages) {
            foreach ($validated['simple_packages'] as $simplePackage) {
                $option = \App\Models\PackageOption::find($simplePackage['option_id']);
                if (! $option) {
                    return back()->withErrors([
                        'packages' => 'Invalid package option selected.',
                    ]);
                }
                $totalPrice += $option->price;
                $currency = $option->currency ?? $currency;
            }
        }

        // Calculate promotion packages total
        if ($hasPromotionPackages) {
            foreach ($validated['promotion_packages'] as $packageId) {
                $package = Package::find($packageId);
                if (! $package || $package->type !== 1) {
                    return back()->withErrors([
                        'packages' => 'Invalid promotion package selected.',
                    ]);
                }
                $totalPrice += $package->price ?? 0;
                $currency = $package->currency ?? $currency;
            }
        }

        // Calculate boost packages total
        if ($hasBoostPackages) {
            foreach ($validated['boost_packages'] as $packageId) {
                $package = Package::find($packageId);
                if (! $package || $package->type !== 2) {
                    return back()->withErrors([
                        'packages' => 'Invalid boost package selected.',
                    ]);
                }
                $totalPrice += $package->price ?? 0;
                $currency = $package->currency ?? $currency;
            }
        }

        // Validate total price is greater than zero
        if ($totalPrice <= 0) {
            return back()->withErrors([
                'packages' => 'Invalid package selection. Total price must be greater than zero.',
            ]);
        }

        try {
            DB::beginTransaction();

            $request->merge([
                'simple_packages' => $validated['simple_packages'] ?? [],
                'promotion_packages' => $validated['promotion_packages'] ?? [],
                'boost_packages' => $validated['boost_packages'] ?? [],
            ]);

            $batchId = $this->packageService->storePackagesForAd($request, $ad);
            $this->checkoutService->addAdPackageBatchToCart($user->id, $batchId, (float) $totalPrice, $currency);

            DB::commit();

            return redirect()->to(web_route('cart'))->with('success', 'Packages added to cart.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Add packages to cart failed', [
                'user_id' => $user->id,
                'ad_id' => $ad->id,
                'total_price' => $totalPrice,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'packages' => 'Failed to add packages to cart: '.$e->getMessage(),
            ]);
        }
    }
}
