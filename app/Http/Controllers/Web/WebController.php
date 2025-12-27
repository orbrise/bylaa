<?php

namespace App\Http\Controllers\Web;

use Inertia\Inertia;
use Inertia\Response;
use App\Http\Controllers\Controller;

class WebController extends Controller
{
    /**
     * Display the home page.
     */
    public function home(): Response
    {
        return Inertia::render('web/Home');
    }

    /**
     * Display the category page.
     */
    public function category(?string $slug = null): Response
    {
        $category = null;
        $ads = collect([]);
        $resultsCount = 0;

        if ($slug) {
            $category = \App\Models\Category::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($category) {
                // Get all ads for this category and its subcategories
                $categoryIds = \App\Models\Category::where('id', $category->id)
                    ->orWhere('parent_id', $category->id)
                    ->pluck('id');

                $ads = \App\Models\Ad::with(['images' => function ($query) {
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
            $ads = \App\Models\Ad::with(['images' => function ($query) {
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
                    return [
                        'id' => $image->id,
                        'image_url' => $image->image_url,
                        'image_path' => $image->image_path,
                        'is_primary' => $image->is_primary,
                    ];
                })->toArray(),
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

    /**
     * Display the ad details page.
     */
    public function adDetails(int $id): Response
    {
        $ad = \App\Models\Ad::with([
            'images' => function ($query) {
                $query->orderBy('sort_order')->orderBy('is_primary', 'desc');
            },
            'category',
            'category.parent',
            'user',
            'attributes.categoryAttribute',
        ])->findOrFail($id);

        // Increment view count
        $ad->incrementViews();

        // Format ad data for frontend
        $adData = [
            'id' => $ad->id,
            'title' => $ad->title,
            'price' => $ad->price ? '₹' . number_format((float) $ad->price, 0) : null,
            'location' => trim(($ad->address ?? '') . ', ' . ($ad->city ?? '')),
            'description' => $ad->description,
            'images' => $ad->images->map(function ($image) {
                return $image->image_url ?? \Illuminate\Support\Facades\Storage::url($image->image_path);
            })->toArray(),
            'category' => $ad->category->name,
            'categoryPath' => $this->getCategoryPath($ad->category),
            'condition' => ucfirst($ad->condition ?? ''),
            'adId' => (string) $ad->id,
            'shipping' => $ad->shipping_cost ? '₹' . number_format((float) $ad->shipping_cost, 0) : null,
            'canShip' => $ad->can_ship,
            'postedAt' => $ad->created_at->diffForHumans(),
            'phoneNumber' => $ad->phone_number,
            'website' => $ad->website,
            'address' => $ad->address,
            'city' => $ad->city,
            'postalCode' => $ad->postal_code,
            'views' => $ad->views,
            'attributes' => (function () use ($ad) {
                $attributes = [];
                foreach ($ad->attributes as $attr) {
                    if ($attr->categoryAttribute) {
                        $attributes[$attr->categoryAttribute->slug] = $attr->display_value;
                    }
                }
                return $attributes;
            })(),
            'seller' => [
                'id' => (string) $ad->user->id,
                'name' => $ad->user->name,
                'email' => $ad->user->email,
                'registeredDate' => $ad->user->created_at->format('d/m/y'),
                'rating' => 0.0, // TODO: Add rating system
                'followers' => 0, // TODO: Add followers system
                'isOnline' => false, // TODO: Add online status tracking
                'phone' => $ad->phone_number ? substr($ad->phone_number, 0, 4) . '***' : null,
            ],
        ];

        return Inertia::render('web/AdDetails', [
            'ad' => $adData,
        ]);
    }

    /**
     * Get category path (breadcrumb).
     */
    private function getCategoryPath(\App\Models\Category $category): string
    {
        $path = [];
        $current = $category;

        while ($current) {
            array_unshift($path, $current->name);
            $current = $current->parent;
        }

        return implode(' > ', $path);
    }

    /**
     * Display the my profile page.
     */
    public function myProfile(): Response
    {
        return Inertia::render('web/MyProfile');
    }

    /**
     * Display the post ad page.
     */
    public function postAd(): Response
    {
        // Load categories for selection
        $categories = \App\Models\Category::where('level', 1)
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                        ];
                    }),
                ];
            });

        return Inertia::render('web/PostAd', [
            'categories' => $categories,
        ]);
    }
}

