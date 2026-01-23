<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\PackageService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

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
                if (in_array($simplePackage['package_id'], $existingPackageIds)) {
                    $package = \App\Models\Package::find($simplePackage['package_id']);
                    if ($package) {
                        $duplicatePackages[] = $package->title;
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
                }
            }
        }
        
        // Check boost packages
        if ($request->has('boost_packages') && is_array($request->boost_packages)) {
            foreach ($request->boost_packages as $packageId) {
                if (in_array($packageId, $existingPackageIds)) {
                    $package = \App\Models\Package::find($packageId);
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
        
        $this->packageService->storePackagesForAd($request, $ad);

        return redirect()->back()->with('success', 'Add promotion packages saved successfully!');
    }
}
