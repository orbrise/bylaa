<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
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

        return Inertia::render('web/Category', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
            ],
            'subcategories' => $subcategories,
        ]);
    }
}

