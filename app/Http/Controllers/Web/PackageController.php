<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\PackageService;
use App\Services\WalletService;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PackageController extends Controller
{
    public function __construct(
        protected PackageService $packageService,
        protected WalletService $walletService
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
        // Validate request data
        $validated = $request->validate([
            'ad_id' => 'required|exists:ads,id',
            'simple_packages' => 'nullable|array',
            'simple_packages.*.package_id' => 'required|exists:packages,id',
            'simple_packages.*.option_id' => 'required|exists:package_options,id',
            'promotion_packages' => 'nullable|array',
            'promotion_packages.*' => 'exists:packages,id',
            'boost_packages' => 'nullable|array',
            'boost_packages.*' => 'exists:packages,id',
        ]);

        $user = $request->user();
        $ad = Ad::findOrFail($validated['ad_id']);

        // Validate that at least one package is selected
        $hasSimplePackages = !empty($validated['simple_packages']);
        $hasPromotionPackages = !empty($validated['promotion_packages']);
        $hasBoostPackages = !empty($validated['boost_packages']);

        if (!$hasSimplePackages && !$hasPromotionPackages && !$hasBoostPackages) {
            return back()->withErrors([
                'packages' => 'Please select at least one package to purchase.'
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
        if (!empty($duplicatePackages)) {
            $packageNames = implode(', ', array_unique($duplicatePackages));
            return back()->withErrors([
                'packages' => "The following packages are already assigned to this ad: {$packageNames}. Please select different packages."
            ]);
        }

        // Calculate total price (validate all packages exist before proceeding)
        $totalPrice = 0;
        $currency = default_currency();

        // Calculate simple packages total
        if ($hasSimplePackages) {
            foreach ($validated['simple_packages'] as $simplePackage) {
                $option = \App\Models\PackageOption::find($simplePackage['option_id']);
                if (!$option) {
                    return back()->withErrors([
                        'packages' => "Invalid package option selected."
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
                if (!$package || $package->type !== 1) {
                    return back()->withErrors([
                        'packages' => "Invalid promotion package selected."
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
                if (!$package || $package->type !== 2) {
                    return back()->withErrors([
                        'packages' => "Invalid boost package selected."
                    ]);
                }
                $totalPrice += $package->price ?? 0;
                $currency = $package->currency ?? $currency;
            }
        }

        // Validate total price is greater than zero
        if ($totalPrice <= 0) {
            return back()->withErrors([
                'packages' => "Invalid package selection. Total price must be greater than zero."
            ]);
        }

        // Get or create wallet for user
        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = $this->walletService->createWallet($user->id, $currency);
        }

        // Check wallet balance BEFORE any database writes
        // Refresh wallet to get latest balance
        $wallet->refresh();
        
        if ($wallet->balance < $totalPrice) {
            $shortfall = $totalPrice - $wallet->balance;
            return back()->withErrors([
                'wallet_balance' => "Insufficient wallet balance. You need {$currency} " . number_format($shortfall, 2) . " more. Your current balance is {$currency} " . number_format($wallet->balance, 2) . "."
            ]);
        }

        // Log request data before processing
        Log::info('Package purchase request received', [
            'user_id' => $user->id,
            'ad_id' => $ad->id,
            'request_data' => [
                'simple_packages' => $validated['simple_packages'] ?? null,
                'promotion_packages' => $validated['promotion_packages'] ?? null,
                'boost_packages' => $validated['boost_packages'] ?? null,
            ],
            'total_price' => $totalPrice,
            'wallet_balance' => $wallet->balance,
        ]);

        // Process payment and store packages in a transaction
        // This ensures atomicity: either both succeed or both fail
        try {
            DB::beginTransaction();

            // Debit wallet (this method uses lockForUpdate internally to prevent race conditions)
            if ($totalPrice > 0) {
                $this->walletService->credit(
                    $wallet->id,
                    $totalPrice,
                    "Package purchase for ad #{$ad->id}",
                    WalletTransaction::TYPE_PURCHASE
                );
                
                Log::info('Wallet debited successfully', [
                    'wallet_id' => $wallet->id,
                    'new_balance' => $wallet->fresh()->balance,
                ]);
            }

            // Store packages (only after successful wallet debit)
            // Merge validated data into request to ensure service receives it
            $request->merge([
                'simple_packages' => $validated['simple_packages'] ?? [],
                'promotion_packages' => $validated['promotion_packages'] ?? [],
                'boost_packages' => $validated['boost_packages'] ?? [],
            ]);
            
            Log::info('Storing packages for ad', [
                'ad_id' => $ad->id,
                'simple_packages' => $validated['simple_packages'] ?? null,
                'promotion_packages' => $validated['promotion_packages'] ?? null,
                'boost_packages' => $validated['boost_packages'] ?? null,
                'request_after_merge' => [
                    'simple_packages' => $request->input('simple_packages'),
                    'promotion_packages' => $request->input('promotion_packages'),
                    'boost_packages' => $request->input('boost_packages'),
                ],
            ]);
            
            $this->packageService->storePackagesForAd($request, $ad);
            
            // Log what was actually saved
            $savedPackages = $ad->fresh()->packages()->pluck('packages.id', 'packages.type')->toArray();
            Log::info('Packages stored successfully', [
                'ad_id' => $ad->id,
                'saved_packages' => $savedPackages,
                'package_count' => $ad->fresh()->packages()->count(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Packages purchased successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log the error for debugging
            Log::error('Package purchase failed', [
                'user_id' => $user->id,
                'ad_id' => $ad->id,
                'total_price' => $totalPrice,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'request_data' => [
                    'simple_packages' => $validated['simple_packages'] ?? null,
                    'promotion_packages' => $validated['promotion_packages'] ?? null,
                    'boost_packages' => $validated['boost_packages'] ?? null,
                ],
            ]);
            
            return back()->withErrors([
                'payment' => 'Failed to process payment: ' . $e->getMessage()
            ]);
        }
    }
}
