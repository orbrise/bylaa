<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Package;
use App\Services\AdminAdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminPackageController extends Controller
{
    public function __construct(
        protected AdminAdService $adminAdService
    ) {}
    /**
     * Display a listing of packages.
     */
    public function index(Request $request): Response
    {
        $query = Package::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('slug', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', (int)$request->type);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (int)$request->status);
            })
            ->when($request->filled('recommended'), function ($query) use ($request) {
                $query->where('recommended', $request->recommended === '1' || $request->recommended === 1);
            });

        $perPage = $request->query('per_page', 10);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $packages = $query
            ->with('country:id,name')
            ->with('options')
            ->with('simplePackages:id,slug,title,icon,ribbon_color')
            ->orderBy('type')
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->paginate((int)$perPage)
            ->withQueryString();

        // Transform packages for frontend
        $packages->getCollection()->transform(function ($package) {
            return [
                'id' => $package->id,
                'type' => $package->type,
                'slug' => $package->slug,
                'title' => $package->title,
                'icon' => $package->icon,
                'short_description' => $package->short_description,
                'country' => $package->country,
                'is_ribbon' => $package->is_ribbon,
                'ribbon_color' => $package->ribbon_color,
                'status' => $package->status,
                'sort_order' => $package->sort_order,
                'number_of_item_display' => $package->number_of_item_display,
                'is_spotlight' => $package->is_spotlight ?? false,
                'recommended' => $package->recommended,
                'description' => $package->description,
                'options' => ($package->isSimple() || $package->isBoost()) ? $package->options->sortBy('sort_order')->values()->map(function ($option) {
                    return [
                        'duration_value' => $option->duration_value,
                        'duration_type' => $option->duration_type,
                        'formatted_duration' => $option->formatted_duration,
                        'price' => $option->price,
                        'currency' => $option->currency,
                        'formatted_price' => $option->formatted_price,
                    ];
                }) : null,
                'simple_packages' => $package->isPromotion() ? $package->simplePackages->map(function ($sp) {
                    $selectedOption = null;
                    if ($sp->pivot->package_option_id) {
                        $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                    }
                    
                    return [
                        'id' => $sp->id,
                        'title' => $sp->title,
                        'icon' => $sp->icon,
                        'selected_option' => $selectedOption ? [
                            'formatted_duration' => $selectedOption->formatted_duration,
                            'formatted_price' => $selectedOption->formatted_price,
                        ] : null,
                    ];
                }) : null,
                'boost_options' => $package->isBoost() ? ($package->boost_options ?? []) : null,
                'price' => $package->price,
                'currency' => $package->currency,
                'formatted_price' => $package->formatted_price,
                'formatted_duration' => $package->formatted_duration,
                'created_at' => $package->created_at,
                'updated_at' => $package->updated_at,
            ];
        });

        return Inertia::render('admin/Packages/Index', [
            'packages' => $packages,
            'filters' => $request->only(['search', 'per_page', 'type', 'status', 'recommended']),
        ]);
    }

    /**
     * Show the form for creating a new package.
     */
    public function create(): Response
    {
        $countries = Country::orderBy('name')->get(['id', 'name']);
        $simplePackages = Package::simple()->active()->with('options')->orderBy('title')->get(['id', 'slug', 'title', 'icon']);
        $currencies = config('currencies.currencies', []);

        return Inertia::render('admin/Packages/Create', [
            'countries' => $countries,
            'simplePackages' => $simplePackages->map(function ($pkg) {
                return [
                    'id' => $pkg->id,
                    'slug' => $pkg->slug,
                    'title' => $pkg->title,
                    'icon' => $pkg->icon,
                    'options' => $pkg->options->map(function ($opt) {
                        return [
                            'id' => $opt->id,
                            'duration_value' => $opt->duration_value,
                            'duration_type' => $opt->duration_type,
                            'formatted_duration' => $opt->formatted_duration,
                            'price' => $opt->price,
                            'currency' => $opt->currency,
                            'formatted_price' => $opt->formatted_price,
                        ];
                    }),
                ];
            }),
            'currencies' => $currencies,
        ]);
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request)
    {
        $type = (int)$request->input('type', 0);

        try {
            if ($type === 0) {
                // Simple package - requires options
                $validated = $request->validate([
                    'type' => 'required|integer|in:0',
                    'slug' => 'required|string|max:255|unique:packages,slug',
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'options' => 'required|array|min:1',
                    'options.*.id' => 'nullable|exists:package_options,id',
                    'options.*.duration_value' => 'required|integer|min:1',
                    'options.*.duration_type' => 'required|in:day,week,month,year',
                    'options.*.price' => 'required|numeric|min:0',
                    'options.*.currency' => 'required|string|max:3',
                    'country_id' => 'nullable|exists:countries,id',
                    'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
                    'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                    'number_of_item_display' => 'nullable|integer|min:0',
                    'is_spotlight' => 'boolean',
                ]);

                $options = $validated['options'];
                unset($validated['options']);

                $package = Package::create($validated);

                // Create package options
                foreach ($options as $index => $option) {
                    $package->options()->create([
                        'duration_value' => $option['duration_value'],
                        'duration_type' => $option['duration_type'],
                        'price' => $option['price'],
                        'currency' => $option['currency'],
                        'sort_order' => $index,
                    ]);
                }
            } elseif ($type === 2) {
                // Boost package - direct price, boost_options, items_in_list
                $validated = $request->validate([
                    'type' => 'required|integer|in:2',
                    'slug' => 'required|string|max:255|unique:packages,slug',
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'price' => 'required|numeric|min:0',
                    'currency' => 'required|string|max:3',
                    'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
                    'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                    'boost_options' => 'nullable|array',
                    'boost_options.*' => 'string|in:city,nationwide,category',
                    'items_in_list' => 'nullable|integer|min:0',
                    'number_of_item_display' => 'nullable|integer|min:0',
                ]);
                $boostOpts = $validated['boost_options'] ?? [];
                $validated['boost_options'] = ! empty($boostOpts) ? $boostOpts : ['nationwide'];
                $validated['items_in_list'] = $validated['items_in_list'] ?? null;
                $validated['number_of_item_display'] = $validated['number_of_item_display'] ?? null;

                Package::create($validated);
            } else {
                // Promotion package
        $validated = $request->validate([
                    'type' => 'required|integer|in:1',
                    'slug' => 'required|string|max:255|unique:packages,slug',
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'simple_packages' => 'required|array|min:1',
                    'simple_packages.*.id' => 'required|exists:packages,id',
                    'simple_packages.*.package_option_id' => 'required|exists:package_options,id',
                    'price' => 'nullable|numeric|min:0',
                    'currency' => 'nullable|string|max:3',
            'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
            'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                ]);

                $simplePackages = $validated['simple_packages'];
                unset($validated['simple_packages']);

                $package = Package::create($validated);

                // Attach simple packages with selected options
                $syncData = [];
                foreach ($simplePackages as $index => $simplePackage) {
                    $syncData[$simplePackage['id']] = [
                        'package_option_id' => $simplePackage['package_option_id'],
                        'sort_order' => $index,
                    ];
                }

                $package->simplePackages()->sync($syncData);
            }

            // Return JSON response for axios
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Package created successfully.',
                ]);
            }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors as JSON for axios
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }
    }

    /**
     * Display the specified package.
     */
    public function show(Package $package): Response
    {
        $package->loadCount('ads');
        
        if ($package->isPromotion()) {
            $package->load('simplePackages:id,slug,title');
        }

        if ($package->isSimple()) {
            if ($package->country_id) {
                $package->load('country:id,name');
            }
            $package->load('options');
        }

        // Get child packages (packages purchased as part of this promotion package)
        $childPackages = [];
        if ($package->isPromotion()) {
            $childPackages = $this->adminAdService->getChildPackagesForPromotion($package->id);
        }
        
        return Inertia::render('admin/Packages/Show', [
            'package' => [
                'id' => $package->id,
                'type' => $package->type,
                'slug' => $package->slug,
                'title' => $package->title,
                'short_description' => $package->short_description,
                'country' => $package->country,
                'is_ribbon' => $package->is_ribbon,
                'ribbon_color' => $package->ribbon_color,
                'status' => $package->status,
                'sort_order' => $package->sort_order,
                'recommended' => $package->recommended,
                'description' => $package->description,
                'ads_count' => $package->ads_count,
                'price' => $package->price,
                'currency' => $package->currency,
                'options' => $package->isSimple() ? $package->options->map(function ($option) {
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
                }) : null,
                'simple_packages' => $package->isPromotion() ? $package->simplePackages->map(function ($sp) {
                    $selectedOption = null;
                    if ($sp->pivot->package_option_id) {
                        $selectedOption = \App\Models\PackageOption::find($sp->pivot->package_option_id);
                    }
                    
                    return [
                        'id' => $sp->id,
                        'slug' => $sp->slug,
                        'title' => $sp->title,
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
                }) : null,
                'child_packages' => $childPackages, // Packages purchased as part of this promotion
                'created_at' => $package->created_at,
                'updated_at' => $package->updated_at,
            ],
        ]);
    }

    /**
     * Show the form for editing the specified package.
     */
    public function edit(Package $package): Response
    {
        $countries = Country::orderBy('name')->get(['id', 'name']);
        $simplePackages = Package::simple()->active()->with('options')->orderBy('title')->get(['id', 'slug', 'title', 'icon']);

        if ($package->isPromotion()) {
            $package->load('simplePackages:id,slug,title,icon,ribbon_color');
        }

        if ($package->isSimple()) {
            if ($package->country_id) {
                $package->load('country:id,name');
            }
            $package->load('options');
        }

        $currencies = config('currencies.currencies', []);

        return Inertia::render('admin/Packages/Edit', [
            'package' => [
                'id' => $package->id,
                'type' => $package->type,
                'slug' => $package->slug,
                'title' => $package->title,
                'icon' => $package->icon,
                'short_description' => $package->short_description,
                'country_id' => $package->country_id,
                'country' => $package->country,
                'is_ribbon' => $package->is_ribbon,
                'ribbon_color' => $package->ribbon_color,
                'status' => $package->status,
                'sort_order' => $package->sort_order,
                'recommended' => $package->recommended,
                'description' => $package->description,
                'price' => $package->price,
                'currency' => $package->currency,
                'options' => $package->isSimple() ? $package->options->map(function ($option) {
                    return [
                        'id' => $option->id,
                        'duration_value' => $option->duration_value,
                        'duration_type' => $option->duration_type,
                        'price' => $option->price,
                        'currency' => $option->currency,
                    ];
                })->toArray() : [],
                'simple_packages' => $package->isPromotion() ? $package->simplePackages->map(function ($sp) {
                    return [
                        'id' => $sp->id,
                        'package_option_id' => $sp->pivot->package_option_id,
                    ];
                })->toArray() : [],
                'boost_options' => $package->isBoost() ? ($package->boost_options ?? ['nationwide']) : [],
                'items_in_list' => $package->isBoost() ? $package->items_in_list : null,
                'number_of_item_display' => $package->number_of_item_display,
                'is_spotlight' => $package->is_spotlight ?? false,
            ],
            'countries' => $countries,
            'simplePackages' => $simplePackages->map(function ($pkg) {
                return [
                    'id' => $pkg->id,
                    'slug' => $pkg->slug,
                    'title' => $pkg->title,
                    'icon' => $pkg->icon,
                    'options' => $pkg->options->map(function ($opt) {
                        return [
                            'id' => $opt->id,
                            'duration_value' => $opt->duration_value,
                            'duration_type' => $opt->duration_type,
                            'formatted_duration' => $opt->formatted_duration,
                            'price' => $opt->price,
                            'currency' => $opt->currency,
                            'formatted_price' => $opt->formatted_price,
                        ];
                    }),
                ];
            }),
            'currencies' => $currencies,
        ]);
    }

    /**
     * Update the specified package.
     */
    public function update(Request $request, Package $package)
    {
        // Handle status-only update (from toggle)
        if ($request->has('status') && count($request->only(['status', 'slug'])) === 2 && $request->input('status') != $package->status) {
            $package->update(['status' => $request->input('status')]);
            
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Package status updated successfully.',
                ]);
            }
            
            return redirect()->route('admin.packages.index')
                ->with('success', 'Package status updated successfully.');
        }

        $type = (int)$package->type;

        try {
            if ($type === 0) {
                // Simple package - requires options
                $validated = $request->validate([
                    'slug' => 'required|string|max:255|unique:packages,slug,' . $package->id,
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'options' => 'required|array|min:1',
                    'options.*.id' => 'nullable|exists:package_options,id',
                    'options.*.duration_value' => 'required|integer|min:1',
                    'options.*.duration_type' => 'required|in:day,week,month,year',
                    'options.*.price' => 'required|numeric|min:0',
                    'options.*.currency' => 'required|string|max:3',
                    'country_id' => 'nullable|exists:countries,id',
                    'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
                    'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                    'number_of_item_display' => 'nullable|integer|min:0',
                    'is_spotlight' => 'boolean',
                ]);

                $options = $validated['options'];
                unset($validated['options']);

                $package->update($validated);

                // Get existing options
                $existingOptions = $package->options()->get()->keyBy('id');
                $usedOptionIds = [];

                // Update or create options
                foreach ($options as $index => $optionData) {
                    // Check if option has an ID and exists
                    if (isset($optionData['id']) && $existingOptions->has($optionData['id'])) {
                        // Update existing option
                        $existingOptions[$optionData['id']]->update([
                            'duration_value' => $optionData['duration_value'],
                            'duration_type' => $optionData['duration_type'],
                            'price' => $optionData['price'],
                            'currency' => $optionData['currency'],
                            'sort_order' => $index,
                        ]);
                        $usedOptionIds[] = $optionData['id'];
                    } else {
                        // Create new option
                        $newOption = $package->options()->create([
                            'duration_value' => $optionData['duration_value'],
                            'duration_type' => $optionData['duration_type'],
                            'price' => $optionData['price'],
                            'currency' => $optionData['currency'],
                            'sort_order' => $index,
                        ]);
                        $usedOptionIds[] = $newOption->id;
                    }
                }

                // Delete options that are no longer in the request
                $optionsToDelete = $existingOptions->keys()->diff($usedOptionIds);
                if ($optionsToDelete->isNotEmpty()) {
                    // Check if any promotion packages are using these options
                    $promotionPackagesUsingOptions = DB::table('promotion_package')
                        ->where('simple_package_id', $package->id)
                        ->whereIn('package_option_id', $optionsToDelete)
                        ->get();
                    
                    // Get the first remaining option ID to use as replacement
                    $replacementOptionId = !empty($usedOptionIds) ? $usedOptionIds[0] : null;
                    
                    // Update promotion package pivot table if needed
                    if ($promotionPackagesUsingOptions->isNotEmpty() && $replacementOptionId) {
                        foreach ($promotionPackagesUsingOptions as $pivot) {
                            DB::table('promotion_package')
                                ->where('package_id', $pivot->package_id)
                                ->where('simple_package_id', $pivot->simple_package_id)
                                ->where('package_option_id', $pivot->package_option_id)
                                ->update(['package_option_id' => $replacementOptionId]);
                        }
                    }
                    
                    // Now safe to delete the options
                    $package->options()->whereIn('id', $optionsToDelete)->delete();
                }
            } elseif ($type === 2) {
                // Boost package - direct price, boost_options, items_in_list
                $validated = $request->validate([
                    'slug' => 'required|string|max:255|unique:packages,slug,' . $package->id,
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'price' => 'required|numeric|min:0',
                    'currency' => 'required|string|max:3',
                    'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
                    'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                    'boost_options' => 'nullable|array',
                    'boost_options.*' => 'string|in:city,nationwide,category',
                    'items_in_list' => 'nullable|integer|min:0',
                    'number_of_item_display' => 'nullable|integer|min:0',
                ]);
                $boostOpts = $validated['boost_options'] ?? [];
                $validated['boost_options'] = ! empty($boostOpts) ? $boostOpts : ['nationwide'];
                $validated['items_in_list'] = $validated['items_in_list'] ?? null;
                $validated['number_of_item_display'] = $validated['number_of_item_display'] ?? null;

                $package->options()->delete();
                $package->update($validated);
            } else {
                // Promotion package
        $validated = $request->validate([
                    'slug' => 'required|string|max:255|unique:packages,slug,' . $package->id,
                    'title' => 'required|string|max:255',
                    'icon' => 'nullable|string',
                    'short_description' => 'nullable|string|max:500',
                    'simple_packages' => 'nullable|array',
                    'simple_packages.*.id' => 'required_with:simple_packages|exists:packages,id',
                    'simple_packages.*.package_option_id' => 'required_with:simple_packages|exists:package_options,id',
                    'price' => 'nullable|numeric|min:0',
                    'currency' => 'nullable|string|max:3',
            'description' => 'nullable|string',
                    'sort_order' => 'nullable|integer',
            'recommended' => 'boolean',
                    'status' => 'nullable|integer|in:0,1',
                    'is_ribbon' => 'boolean',
                    'ribbon_color' => 'nullable|string|max:255',
                    'number_of_item_display' => 'nullable|integer|min:0',
        ]);

        $package->update($validated);

                // Only sync simple packages if they are provided and not empty
                if ($request->has('simple_packages') && !empty($validated['simple_packages'])) {
                    $simplePackages = $validated['simple_packages'];
                    $syncData = [];
                    foreach ($simplePackages as $index => $simplePackage) {
                        $syncData[$simplePackage['id']] = [
                            'package_option_id' => $simplePackage['package_option_id'],
                            'sort_order' => $index,
                        ];
                    }
                    $package->simplePackages()->sync($syncData);
                }
                // If simple_packages is not provided, preserve existing relationships (don't sync)
            }

            // Return JSON response for axios
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Package updated successfully.',
                ]);
            }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors as JSON for axios
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }
    }

    /**
     * Remove the specified package.
     */
    public function destroy(Request $request, Package $package)
    {
        try {
        // Check if package has associated ads
        if ($package->ads()->count() > 0) {
                $message = 'Cannot delete package with associated ads.';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                    ], 422);
                }
                return redirect()->route('admin.packages.index')
                    ->with('error', $message);
            }

            // If it's a promotion package, detach simple packages first
            if ($package->isPromotion()) {
                $package->simplePackages()->detach();
            }

            // Check if this simple package is used in any promotion packages
            if ($package->isSimple() && $package->promotionPackages()->count() > 0) {
                $message = 'Cannot delete simple package that is used in promotion packages.';
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                    ], 422);
                }
            return redirect()->route('admin.packages.index')
                    ->with('error', $message);
        }

        $package->delete();

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Package deleted successfully.',
                ]);
            }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
        } catch (\Exception $e) {
            $message = 'Failed to delete package: ' . $e->getMessage();
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 500);
            }
            return redirect()->route('admin.packages.index')
                ->with('error', $message);
        }
    }

    /**
     * Bulk update packages (activate, deactivate, delete).
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:packages,id',
            'action' => 'required|in:activate,deactivate,delete',
        ]);

        $ids = $request->input('ids');
        $action = $request->input('action');

        try {
            switch ($action) {
                case 'activate':
                    Package::whereIn('id', $ids)->update(['status' => 1]);
                    $message = count($ids) . ' package(s) activated successfully.';
                    break;

                case 'deactivate':
                    Package::whereIn('id', $ids)->update(['status' => 0]);
                    $message = count($ids) . ' package(s) deactivated successfully.';
                    break;

                case 'delete':
                    // Check if any packages have associated ads
                    $packagesWithAds = Package::whereIn('id', $ids)
                        ->whereHas('ads')
                        ->count();
                    
                    if ($packagesWithAds > 0) {
                        $errorMessage = 'Cannot delete packages with associated ads.';
                        if ($request->expectsJson() || $request->wantsJson()) {
                            return response()->json([
                                'success' => false,
                                'message' => $errorMessage,
                            ], 422);
                        }
                        return redirect()->route('admin.packages.index')
                            ->with('error', $errorMessage);
                    }

                    // Check if any simple packages are used in promotion packages
                    $simplePackagesInPromotions = Package::whereIn('id', $ids)
                        ->simple()
                        ->whereHas('promotionPackages')
                        ->count();
                    
                    if ($simplePackagesInPromotions > 0) {
                        $errorMessage = 'Cannot delete simple packages that are used in promotion packages.';
                        if ($request->expectsJson() || $request->wantsJson()) {
                            return response()->json([
                                'success' => false,
                                'message' => $errorMessage,
                            ], 422);
                        }
                        return redirect()->route('admin.packages.index')
                            ->with('error', $errorMessage);
                    }

                    // Detach promotion packages
                    $promotionPackages = Package::whereIn('id', $ids)->promotion()->get();
                    foreach ($promotionPackages as $promoPackage) {
                        $promoPackage->simplePackages()->detach();
                    }

                    Package::whereIn('id', $ids)->delete();
                    $message = count($ids) . ' package(s) deleted successfully.';
                    break;
            }

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            }

            return redirect()->route('admin.packages.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            $errorMessage = 'Failed to perform bulk action: ' . $e->getMessage();
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 500);
            }
            return redirect()->route('admin.packages.index')
                ->with('error', $errorMessage);
        }
    }
}
