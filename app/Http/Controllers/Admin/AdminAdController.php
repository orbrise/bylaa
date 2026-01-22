<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AdminAdController extends Controller
{
    /**
     * Display a listing of ads.
     */
    public function index(Request $request): Response
    {
        $ads = Ad::query()
            ->with(['user', 'category', 'images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order')->limit(1);
            }])
            ->withCount('images')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::whereNull('parent_id')->orderBy('name')->get(['id', 'name']);

        return Inertia::render('admin/Ads/Index', [
            'ads' => $ads,
            'categories' => $categories,
            'filters' => $request->only(['search', 'status', 'category_id']),
        ]);
    }

    /**
     * Show the form for creating a new ad.
     */
    public function create(): Response
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);

        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return Inertia::render('admin/Ads/Create', [
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created ad.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:ads,slug'],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['nullable', 'in:new,used,for_parts'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'can_ship' => ['boolean'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,sold,expired,deleted'],
            'featured' => ['boolean'],
            'expires_at' => ['nullable', 'date'],
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
            // Ensure uniqueness
            $count = Ad::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }
        }

        $ad = Ad::create($validated);

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Ad created successfully.');
    }

    /**
     * Display the specified ad.
     */
    public function show(Ad $ad): Response
    {
        $ad->load([
            'user',
            'category',
            'images',
            'customFields.customField',
            'packages' => function ($query) {
                $query->withPivot('package_option_id', 'starts_at', 'expires_at')
                    ->with(['options' => function ($query) {
                        $query->orderBy('sort_order');
                    }]);
            }
        ]);

        // Load package options for packages that have package_option_id in pivot
        $ad->packages->each(function ($package) {
            if ($package->pivot->package_option_id) {
                $package->selected_option = \App\Models\PackageOption::find($package->pivot->package_option_id);
            }
        });

        return Inertia::render('admin/Ads/Show', [
            'ad' => $ad,
        ]);
    }

    /**
     * Show the form for editing the specified ad.
     */
    public function edit(Ad $ad): Response
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug']);

        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        $ad->load(['images', 'customFields.customField']);

        return Inertia::render('admin/Ads/Edit', [
            'ad' => $ad,
            'categories' => $categories,
            'users' => $users,
        ]);
    }

    /**
     * Update the specified ad.
     */
    public function update(Request $request, Ad $ad)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:ads,slug,' . $ad->id],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['nullable', 'in:new,used,for_parts'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'can_ship' => ['boolean'],
            'shipping_cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,active,sold,expired,deleted'],
            'featured' => ['boolean'],
            'expires_at' => ['nullable', 'date'],
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
            // Ensure uniqueness
            $count = Ad::where('slug', $validated['slug'])->where('id', '!=', $ad->id)->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . ($count + 1);
            }
        }

        $ad->update($validated);

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Ad updated successfully.');
    }

    /**
     * Remove the specified ad.
     */
    public function destroy(Ad $ad)
    {
        // Delete associated images
        foreach ($ad->images as $image) {
            if ($image->path) {
                Storage::disk('public')->delete($image->path);
            }
            $image->delete();
        }

        $ad->delete();

        return redirect()->route('admin.ads.index')
            ->with('success', 'Ad deleted successfully.');
    }
}

