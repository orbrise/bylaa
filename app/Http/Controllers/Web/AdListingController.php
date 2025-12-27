<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;

class AdListingController extends Controller
{
    /**
     * Display the category/ads listing page.
     */
    public function index(?string $slug = null): Response
    {
        $category = null;
        $ads = collect([]);
        $resultsCount = 0;

        if ($slug) {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($category) {
                // Get all ads for this category and its subcategories
                $categoryIds = Category::where('id', $category->id)
                    ->orWhere('parent_id', $category->id)
                    ->pluck('id');

                $ads = Ad::with(['images' => function ($query) {
                    $query->orderBy('is_primary', 'desc')->orderBy('sort_order');
                }, 'category', 'user'])
                    ->whereIn('category_id', $categoryIds)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);

                $resultsCount = $ads->total();
            }
        } else {
            // Load all active ads if no category specified
            $ads = Ad::with(['images' => function ($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('sort_order');
            }, 'category', 'user'])
                ->where('status', 'active')
                ->orderBy('created_at', 'desc')
                ->paginate(20);

            $resultsCount = $ads->total();
        }

        // Format ads for frontend
        $formattedAds = $ads->map(function ($ad) {
            return [
                'id' => $ad->id,
                'slug' => $ad->slug,
                'title' => $ad->title,
                'description' => $ad->description,
                'price' => $ad->price,
                'city' => $ad->city,
                'address' => $ad->address,
                'category' => $ad->category ? [
                    'id' => $ad->category->id,
                    'name' => $ad->category->name,
                    'slug' => $ad->category->slug,
                ] : null,
                'images' => $ad->images->map(function ($image) {
                    // Ensure image_url is generated properly
                    $imageUrl = $image->image_url;
                    if (!$imageUrl && $image->image_path) {
                        $imageUrl = \Illuminate\Support\Facades\Storage::url($image->image_path);
                    }
                    return [
                        'id' => $image->id,
                        'image_url' => $imageUrl,
                        'image_path' => $image->image_path,
                        'is_primary' => $image->is_primary,
                    ];
                })->filter(function ($img) {
                    return !empty($img['image_url']); // Filter out images without URLs
                })->values()->toArray(),
                'created_at' => $ad->created_at->toISOString(),
            ];
        });

        return Inertia::render('web/Category', [
            'slug' => $slug,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ] : null,
            'ads' => $formattedAds->toArray(),
            'pagination' => [
                'current_page' => $ads->currentPage(),
                'last_page' => $ads->lastPage(),
                'per_page' => $ads->perPage(),
                'total' => $ads->total(),
            ],
            'resultsCount' => $resultsCount,
        ]);
    }
}

