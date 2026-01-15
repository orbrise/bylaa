<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminPackageController extends Controller
{
    /**
     * Display a listing of packages.
     */
    public function index(Request $request): Response
    {
        $query = Package::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('short_name', 'like', "%{$search}%");
            })
            ->when($request->has('status') && $request->status !== '', function ($query) use ($request) {
                $query->where('active', $request->status === '1');
            })
            ->when($request->has('recommended') && $request->recommended !== '', function ($query) use ($request) {
                $query->where('recommended', $request->recommended === '1');
            });

        $perPage = $request->query('per_page', 10);
        $allowedPerPage = [10, 20, 50, 100];
        if (!in_array((int)$perPage, $allowedPerPage)) {
            $perPage = 10;
        }

        $packages = $query
            ->orderBy('position', 'desc')
            ->orderBy('name')
            ->paginate((int)$perPage)
            ->withQueryString();

        return Inertia::render('admin/Packages/Index', [
            'packages' => $packages,
            'filters' => $request->only(['search', 'per_page', 'status', 'recommended']),
        ]);
    }

    /**
     * Show the form for creating a new package.
     */
    public function create(): Response
    {
        return Inertia::render('admin/Packages/Create');
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:255',
            'ribbon' => 'nullable|string|max:255',
            'show_badge' => 'boolean',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'promotion_time' => 'required|integer|min:0',
            'pictures_limit' => 'required|integer|min:1',
            'publication_duration' => 'required|integer|min:1',
            'facebook_ads_duration' => 'nullable|integer|min:0',
            'google_ads_duration' => 'nullable|integer|min:0',
            'twitter_ads_duration' => 'nullable|integer|min:0',
            'linkedin_ads_duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'position' => 'nullable|integer',
            'recommended' => 'boolean',
            'active' => 'boolean',
        ]);

        Package::create($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    /**
     * Display the specified package.
     */
    public function show(Package $package): Response
    {
        $package->loadCount('ads');
        
        return Inertia::render('admin/Packages/Show', [
            'package' => $package,
        ]);
    }

    /**
     * Show the form for editing the specified package.
     */
    public function edit(Package $package): Response
    {
        return Inertia::render('admin/Packages/Edit', [
            'package' => $package,
        ]);
    }

    /**
     * Update the specified package.
     */
    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:255',
            'ribbon' => 'nullable|string|max:255',
            'show_badge' => 'boolean',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'promotion_time' => 'required|integer|min:0',
            'pictures_limit' => 'required|integer|min:1',
            'publication_duration' => 'required|integer|min:1',
            'facebook_ads_duration' => 'nullable|integer|min:0',
            'google_ads_duration' => 'nullable|integer|min:0',
            'twitter_ads_duration' => 'nullable|integer|min:0',
            'linkedin_ads_duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'position' => 'nullable|integer',
            'recommended' => 'boolean',
            'active' => 'boolean',
        ]);

        $package->update($validated);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    /**
     * Remove the specified package.
     */
    public function destroy(Package $package): RedirectResponse
    {
        // Check if package has associated ads
        if ($package->ads()->count() > 0) {
            return redirect()->route('admin.packages.index')
                ->with('error', 'Cannot delete package with associated ads.');
        }

        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }

    /**
     * Bulk update packages (activate, deactivate, delete).
     */
    public function bulkUpdate(Request $request): RedirectResponse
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
                    Package::whereIn('id', $ids)->update(['active' => true]);
                    $message = count($ids) . ' package(s) activated successfully.';
                    break;

                case 'deactivate':
                    Package::whereIn('id', $ids)->update(['active' => false]);
                    $message = count($ids) . ' package(s) deactivated successfully.';
                    break;

                case 'delete':
                    // Check if any packages have associated ads
                    $packagesWithAds = Package::whereIn('id', $ids)
                        ->whereHas('ads')
                        ->count();
                    
                    if ($packagesWithAds > 0) {
                        return redirect()->route('admin.packages.index')
                            ->with('error', 'Cannot delete packages with associated ads.');
                    }

                    Package::whereIn('id', $ids)->delete();
                    $message = count($ids) . ' package(s) deleted successfully.';
                    break;
            }

            return redirect()->route('admin.packages.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.packages.index')
                ->with('error', 'Failed to perform bulk action: ' . $e->getMessage());
        }
    }
}
