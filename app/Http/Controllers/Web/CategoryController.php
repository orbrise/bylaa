<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Services\ContentService;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function __construct(
        protected ContentService $contentService
    ) {}
    /**
     * Display the subcategory page for a parent category.
     */
    public function index(string $slug): Response
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order')
                      ->withCount('ads')
                      ->with(['activeChildren' => function ($subQuery) {
                          $subQuery->orderBy('sort_order')
                                   ->withCount('ads');
                      }]);
            }])
            ->first();

        // Build breadcrumbscontent
        $breadcrumbs = [
            [
                'title' => 'Home',
                'href' => route('home'),
            ],
        ];

        if (! $category) {
            // Category not found - still render the page with error message; show default content
            $breadcrumbs[] = [
                'title' => 'Category Not Found',
            ];

            $categoryContent = $this->contentService->getResolvedContent([]);

            return Inertia::render('web/Category', [
                'category' => null,
                'subcategories' => [],
                'breadcrumbs' => $breadcrumbs,
                'notFound' => true,
                'slug' => $slug,
                'categoryContent' => $categoryContent,
            ]);
        }

        // Subcategory (has parent): show ads listing (AdsList.vue) instead of subcategory page
        if ($category->parent_id !== null) {
            return app(AdListingController::class)->index($slug);
        }

        $subcategory_style= "itemslist";

        if($category->slug == "real-estate"){
            $subcategory_style= "card";
        }elseif($category->slug == "for-sale"){
            $subcategory_style= "card";
        }elseif($category->slug == "vehicles"){
              $subcategory_style= "thumb";
        }

        // Direct slug for URL: strip parent prefix so appurl/kids-clothes not appurl/for-sale-parent-kids-clothes
        $parentSlug = $category->slug;
        $subcategories = $category->activeChildren->map(function ($subcategory) use ($parentSlug) {
            $subcategoryDirectSlug = str_starts_with($subcategory->slug, $parentSlug . '-')
                ? substr($subcategory->slug, strlen($parentSlug) + 1)
                : $subcategory->slug;
            // Format nested subcategories (subcategories of subcategories)
            $nestedSubcategories = $subcategory->activeChildren->map(function ($nestedSubcategory) use ($subcategory) {
                $nestedDirectSlug = str_starts_with($nestedSubcategory->slug, $subcategory->slug . '-')
                    ? substr($nestedSubcategory->slug, strlen($subcategory->slug) + 1)
                    : $nestedSubcategory->slug;
                return [
                    'id' => $nestedSubcategory->id,
                    'name' => $nestedSubcategory->name,
                    'slug' => $nestedSubcategory->slug,
                    'slug_for_url' => $nestedDirectSlug,
                    'icon' => $nestedSubcategory->icon,
                    'color' => $nestedSubcategory->color,
                    'description' => $nestedSubcategory->description,
                    'thumb_image' => $this->getImageUrl($nestedSubcategory->thumb_image),
                    'ads_count' => $nestedSubcategory->ads_count ?? 0,
                ];
            })->toArray();

            return [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'slug' => $subcategory->slug,
                'slug_for_url' => $subcategoryDirectSlug,
                'icon' => $subcategory->icon,
                'color' => $subcategory->color,
                'description' => $subcategory->description,
                'thumb_image' => $this->getImageUrl($subcategory->thumb_image),
                'ads_count' => $subcategory->ads_count ?? 0,
                'children' => $nestedSubcategories,
            ];
        });

        // Fetch popular locations (cities)
        $popularLocations = City::orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function ($city) {
                return [
                    'id' => $city->id,
                    'name' => $city->name,
                    'slug' => $city->slug,
                ];
            });

        // Resolve category content for this category (no subcategory selected on category page)
        $categoryContent = $this->contentService->getResolvedContent([
            'category_id' => $category->id,
            'subcategory_id' => null,
        ]);

        return Inertia::render('web/Category', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'color' => $category->color,
                'thumb_image' => $this->getImageUrl($category->thumb_image),
            ],
            'subcategories' => $subcategories,
            'subcategory_style' => $subcategory_style,
            'popularLocations' => $popularLocations,
            'categoryContent' => $categoryContent,
        ]);
    }



    /**
     * Get image URL if file exists, otherwise return null.
     *
     * @param string|null $imagePath
     * @return string|null
     */
    private function getImageUrl(?string $imagePath): ?string
    {
        if (empty($imagePath)) {
            return null;
        }

        // Check if file exists in storage
        if (Storage::disk('public')->exists($imagePath)) {
            return asset('storage/' . $imagePath);
        }

        return null;
    }
}

