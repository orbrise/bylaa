<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategorySectionController extends Controller
{
    /**
     * Get category tree for sidebar: parent categories with active children (one level).
     * Used by CategoryList.vue loaded via fetch after page load.
     *
     * @return JsonResponse{ categories: array<int, array{id, name, slug, icon, color, children}> }
     */
    public function tree(): JsonResponse
    {
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order');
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
                    'children' => $category->activeChildren->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                        ];
                    })->values()->all(),
                ];
            })
            ->values()
            ->all();

        return response()->json(['categories' => $categories]);
    }
}
