<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            ->withCount('customFields') // Count custom fields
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
     * Show the form for creating a new category.
     */
    public function create(): Response
    {
        return Inertia::render('admin/Categories/Create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'level' => 1,
        ];

        // Handle icon - can be SVG code string or SVG file
        if ($request->hasFile('icon_file')) {
            $iconPath = $request->file('icon_file')->store('categories/icons', 'public');
            $data['icon'] = '/storage/' . $iconPath;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('categories', 'public');
        }

        $category = Category::create($data);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Category created successfully.');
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
     * Show the form for editing the specified category.
     */
    public function edit(Category $category): Response
    {
        return Inertia::render('admin/Categories/Edit', [
            'category' => $category,
        ]);
    }

    /**
     * Show the form for creating a new subcategory.
     */
    public function createSubcategory(Category $category): Response
    {
        return Inertia::render('admin/Categories/Subcategories/Create', [
            'category' => $category,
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
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'level' => ($category->level ?? 0) + 1,
        ];

        // Handle icon - can be SVG code string or SVG file
        if ($request->hasFile('icon_file')) {
            $iconPath = $request->file('icon_file')->store('categories/icons', 'public');
            $data['icon'] = '/storage/' . $iconPath;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            $data['thumb_image'] = $request->file('thumb_image')->store('categories', 'public');
        }

        $category->children()->create($data);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory created successfully.');
    }

    /**
     * Show the form for editing the specified subcategory.
     */
    public function editSubcategory(Category $category, Category $subcategory): Response
    {
        // Ensure subcategory belongs to category
        if ($subcategory->parent_id !== $category->id) {
            abort(404, 'Subcategory does not belong to this category.');
        }

        return Inertia::render('admin/Categories/Subcategories/Edit', [
            'category' => $category,
            'subcategory' => $subcategory,
        ]);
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
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ];

        // Handle icon - can be SVG code string or SVG file
        if ($request->hasFile('icon_file')) {
            // Delete old icon file if exists
            if ($subcategory->icon && str_starts_with($subcategory->icon, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $subcategory->icon));
            }
            $iconPath = $request->file('icon_file')->store('categories/icons', 'public');
            $data['icon'] = '/storage/' . $iconPath;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            // Delete old image if exists
            if ($subcategory->thumb_image) {
                Storage::disk('public')->delete($subcategory->thumb_image);
            }
            $data['thumb_image'] = $request->file('thumb_image')->store('categories', 'public');
        }

        $subcategory->update($data);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory updated successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category)
    {
        // Handle partial update (e.g., just is_active toggle)
        // Check if only is_active is being updated (for toggle from index page)
        $onlyIsActive = $request->has('is_active') && 
                       !$request->has('name') && 
                       !$request->has('slug') && 
                       !$request->has('description') &&
                       !$request->has('sort_order') &&
                       !$request->hasFile('icon_file') &&
                       !$request->hasFile('thumb_image');
        
        if ($onlyIsActive) {
            $category->update(['is_active' => $request->boolean('is_active')]);
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category status updated successfully.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,' . $category->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
        ];

        // Handle icon - can be SVG code string or SVG file
        if ($request->hasFile('icon_file')) {
            // Delete old icon file if exists
            if ($category->icon && str_starts_with($category->icon, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $category->icon));
            }
            $iconPath = $request->file('icon_file')->store('categories/icons', 'public');
            $data['icon'] = '/storage/' . $iconPath;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            // Delete old image if exists
            if ($category->thumb_image) {
                Storage::disk('public')->delete($category->thumb_image);
            }
            $data['thumb_image'] = $request->file('thumb_image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Category updated successfully.');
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

        // Delete thumb_image if exists
        if ($subcategory->thumb_image) {
            Storage::disk('public')->delete($subcategory->thumb_image);
        }

        $subcategory->delete();

        return redirect()->route('admin.categories.show', $category)
            ->with('success', 'Subcategory deleted successfully.');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category)
    {
        // Check if category has children
        if ($category->children()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with subcategories. Please delete subcategories first.');
        }

        // Check if category has ads
        if ($category->ads()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category with ads. Please reassign or delete ads first.');
        }

        // Delete thumb_image if exists
        if ($category->thumb_image) {
            Storage::disk('public')->delete($category->thumb_image);
        }

        // Delete icon file if exists
        if ($category->icon && str_starts_with($category->icon, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $category->icon));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Bulk update categories (activate/deactivate/delete).
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'exists:categories,id'],
            'action' => ['required', 'in:activate,deactivate,delete'],
        ]);

        $categories = Category::whereIn('id', $request->ids)
            ->whereNull('parent_id') // Only allow bulk operations on main categories
            ->get();

        $count = 0;
        $errors = [];

        foreach ($categories as $category) {
            try {
                if ($request->action === 'delete') {
                    // Check if category has children
                    if ($category->children()->count() > 0) {
                        $errors[] = "Cannot delete '{$category->name}' - it has subcategories.";
                        continue;
                    }

                    // Check if category has ads
                    if ($category->ads()->count() > 0) {
                        $errors[] = "Cannot delete '{$category->name}' - it has ads.";
                        continue;
                    }

                    // Delete thumb_image if exists
                    if ($category->thumb_image) {
                        Storage::disk('public')->delete($category->thumb_image);
                    }

                    // Delete icon file if exists
                    if ($category->icon && str_starts_with($category->icon, '/storage/')) {
                        Storage::disk('public')->delete(str_replace('/storage/', '', $category->icon));
                    }

                    $category->delete();
                } elseif ($request->action === 'activate') {
                    $category->update(['is_active' => true]);
                } elseif ($request->action === 'deactivate') {
                    $category->update(['is_active' => false]);
                }
                $count++;
            } catch (\Exception $e) {
                $errors[] = "Error processing '{$category->name}': " . $e->getMessage();
            }
        }

        $message = ucfirst($request->action) . 'd ' . $count . ' categor' . ($count === 1 ? 'y' : 'ies') . ' successfully.';
        
        if (!empty($errors)) {
            return redirect()->route('admin.categories.index')
                ->with('success', $message)
                ->with('errors', $errors);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', $message);
    }
}

