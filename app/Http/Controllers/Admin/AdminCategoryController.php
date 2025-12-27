<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of main categories (categories with no parent).
     */
    public function index(Request $request): Response
    {
        $categories = Category::query()
            ->whereNull('parent_id') // Only show main categories
            ->withCount('children') // Count subcategories
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Categories/Index', [
            'categories' => $categories,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display the specified category with its subcategories.
     */
    public function show(Request $request, Category $category): Response
    {
        // Load category with its subcategories
        $category->load(['children' => function ($query) {
            $query->orderBy('sort_order')->orderBy('name');
        }]);

        return Inertia::render('admin/Categories/Show', [
            'category' => $category,
            'subcategories' => $category->children,
        ]);
    }

    /**
     * Store a newly created subcategory.
     */
    public function storeSubcategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $category->children()->create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'level' => ($category->level ?? 0) + 1,
        ]);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory created successfully.');
    }

    /**
     * Update the specified subcategory.
     */
    public function updateSubcategory(Request $request, Category $category, Category $subcategory)
    {
        // Ensure subcategory belongs to category
        if ($subcategory->parent_id !== $category->id) {
            abort(404, 'Subcategory does not belong to this category.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,' . $subcategory->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $subcategory->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory updated successfully.');
    }

    /**
     * Remove the specified subcategory.
     */
    public function destroySubcategory(Request $request, Category $category, Category $subcategory)
    {
        // Ensure subcategory belongs to category
        if ($subcategory->parent_id !== $category->id) {
            abort(404, 'Subcategory does not belong to this category.');
        }

        $subcategory->delete();

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory deleted successfully.');
    }
}

