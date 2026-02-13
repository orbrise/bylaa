<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategorySectionController extends Controller
{
    /**
     * Get category tree for sidebar: 3 levels (parent, child, child's child).
     * Each item includes slug_for_url (direct slug for appurl/slug). Used by CategoryList.vue.
     *
     * @return JsonResponse{ categories: array }
     */
    public function tree(): JsonResponse
    {
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order')->with(['activeChildren' => function ($q) {
                    $q->orderBy('sort_order');
                }]);
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'slug_for_url' => $category->slug,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'children' => $category->activeChildren->map(function ($child) use ($category) {
                        $childDirectSlug = str_starts_with($child->slug, $category->slug . '-')
                            ? substr($child->slug, strlen($category->slug) + 1)
                            : $child->slug;
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'slug_for_url' => $childDirectSlug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                            'children' => $child->activeChildren->map(function ($grandchild) use ($child) {
                                $grandchildDirectSlug = str_starts_with($grandchild->slug, $child->slug . '-')
                                    ? substr($grandchild->slug, strlen($child->slug) + 1)
                                    : $grandchild->slug;
                                return [
                                    'id' => $grandchild->id,
                                    'name' => $grandchild->name,
                                    'slug' => $grandchild->slug,
                                    'slug_for_url' => $grandchildDirectSlug,
                                    'icon' => $grandchild->icon,
                                    'color' => $grandchild->color,
                                    'children' => [],
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ];
            })
            ->values()
            ->all();

        return response()->json(['categories' => $categories]);
    }
}
