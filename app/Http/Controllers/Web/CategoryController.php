<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    /**
     * Display the subcategory page for a parent category.
     */
    public function index(string $slug): Response
    {

        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order');
            }])
            ->first();

        if (!$category) {
            abort(404);
        }

        $subcategory_style= "thumb";

        if($category->slug == "real-estate"){
            $subcategory_style= "card";
        }elseif($category->slug == "for-sale"){
            $subcategory_style= "card";
        }elseif($category->slug == "jobs"){
              $subcategory_style= "itemslist";

        }

        // Format subcategories for frontend
        $subcategories = $category->activeChildren->map(function ($subcategory) {
            return [
                'id' => $subcategory->id,
                'name' => $subcategory->name,
                'slug' => $subcategory->slug,
                'icon' => $subcategory->icon,
                'color' => $subcategory->color,
                'description' => $subcategory->description,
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

        return Inertia::render('web/Category', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
            ],
            'subcategories' => $subcategories,
            'subcategory_style' => $subcategory_style,
            'popularLocations' => $popularLocations,
        ]);
    }
}

