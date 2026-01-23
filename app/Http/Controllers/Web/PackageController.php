<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Package;

class PackageController extends Controller
{
    public function __construct(
        protected PackageService $packageService
    ) {}

    /**
     * Display packages page with ad information.
     */
    public function index(Request $request): Response
    {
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
        ]);
    }

    /**
     * Store selected packages for an ad.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ad_id' => 'required|exists:ads,id',
            'simple_packages' => 'nullable|array',
            'simple_packages.*.package_id' => 'required|exists:packages,id',
            'simple_packages.*.option_id' => 'required|exists:package_options,id',
            'promotion_packages' => 'nullable|array',
            'promotion_packages.*' => 'exists:packages,id',
            'boost_packages' => 'nullable|array',
            'boost_packages.*' => 'exists:packages,id',
        ]);

        $ad = Ad::findOrFail($request->ad_id);

        // Check for duplicate packages
        $existingPackageIds = $ad->packages()->pluck('packages.id')->toArray();
        $duplicatePackages = [];

        // Check simple packages
        if ($request->has('simple_packages') && is_array($request->simple_packages)) {
            foreach ($request->simple_packages as $simplePackage) {
                $package = Package::find($simplePackage['package_id']);
                if ($package && $package->type === 0) {
                    $option = \App\Models\PackageOption::find($simplePackage['option_id']);
                    if ($option && $option->package_id === $package->id) {
                        $startsAt = now();
                        $expiresAt = $option->duration_in_days
                            ? now()->addDays($option->duration_in_days)
                            : null;

                        $syncData[$package->id] = [
                            'package_option_id' => $option->id,
                            'starts_at' => $startsAt,
                            'expires_at' => $expiresAt,
                        ];
                    }
                }
            }
        }

        // Check promotion packages
        if ($request->has('promotion_packages') && is_array($request->promotion_packages)) {
            foreach ($request->promotion_packages as $packageId) {
                if (in_array($packageId, $existingPackageIds)) {
                    $package = \App\Models\Package::find($packageId);
                    if ($package) {
                        $duplicatePackages[] = $package->title;
                    }

                    $startsAt = now();
                    $expiresAt = $maxDays > 0 ? now()->addDays($maxDays) : null;

                    $syncData[$package->id] = [
                        'package_option_id' => null,
                        'starts_at' => $startsAt,
                        'expires_at' => $expiresAt,
                    ];
                }
            }
        }

        // Check boost packages
        if ($request->has('boost_packages') && is_array($request->boost_packages)) {
            foreach ($request->boost_packages as $packageId) {
                $package = Package::find($packageId);
                if ($package && $package->type === 2) {
                    // Boost packages typically have a fixed duration (e.g., 7 days)
                    // You can adjust this based on your business logic
                    $startsAt = now();
                    $expiresAt = now()->addDays(7); // Default 7 days for boost packages

                    $syncData[$package->id] = [
                        'package_option_id' => null,
                        'starts_at' => $startsAt,
                        'expires_at' => $expiresAt,
                    ];
                }
            }
        }

        // If there are duplicates, return validation error
        if (!empty($duplicatePackages)) {
            $packageNames = implode(', ', array_unique($duplicatePackages));
            return back()->withErrors([
                'packages' => "The following packages are already assigned to this ad: {$packageNames}. Please select different packages."
            ]);
        }

        $this->packageService->storePackagesForAd($request, $ad);

        return redirect()->back()->with('success', 'Add promotion packages saved successfully!');
    }
}
