<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MediaSettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AdminCategoryController extends Controller
{
    /**
     * Display a listing of categories (main categories or children of a parent).
     */
    public function index(Request $request): Response|RedirectResponse
    {
        try {
            $parentId = $request->query('parent');
            $parent = null;
            $breadcrumbs = [];

            $query = Category::query()
                ->withCount('children') // Count subcategories
                ->withCount('customFields') // Count custom fields
                ->when($request->search, function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                })
                ->when($request->has('status') && $request->status !== '', function ($query) use ($request) {
                    $query->where('is_active', $request->status === '1');
                });

            // If parent_id is provided, show its children; otherwise show main categories
            if ($parentId) {
                $parent = Category::find($parentId);
                if ($parent) {
                    $query->where('parent_id', $parent->id);
                    $breadcrumbs = $parent->path; // Get full path for breadcrumbs
                } else {
                    // Invalid parent_id, redirect to main categories
                    return redirect()->route('admin.categories.index')
                        ->with('error', 'Invalid parent category.');
                }
            } else {
                $query->whereNull('parent_id');
            }

            $perPage = $request->query('per_page', 10);
            // Validate per_page value to prevent abuse
            $allowedPerPage = [10, 20, 50, 100];
            if (! in_array((int) $perPage, $allowedPerPage)) {
                $perPage = 10;
            }

            $categories = $query
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate((int) $perPage)
                ->withQueryString();

            return Inertia::render('admin/Categories/Index', [
                'categories' => $categories,
                'parent' => $parent ? [
                    'id' => $parent->id,
                    'name' => $parent->name,
                    'slug' => $parent->slug,
                    'parent_id' => $parent->parent_id,
                ] : null,
                'breadcrumbs' => collect($breadcrumbs)->map(function ($crumb) {
                    return [
                        'id' => $crumb->id,
                        'name' => $crumb->name,
                        'slug' => $crumb->slug,
                    ];
                })->toArray(),
                'filters' => $request->only(['search', 'parent', 'per_page', 'status']),
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin categories index failed: '.$e->getMessage());

            return redirect()->route('admin.dashboard')->withErrors(['categories' => 'Failed to load categories.']);
        }
    }

    /**
     * Display the category order page (main categories only, no parent).
     */
    public function order(): Response
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'sort_order', 'is_active', 'thumb_image', 'icon']);

        return Inertia::render('admin/Categories/Order', [
            'categories' => $categories,
        ]);
    }

    /**
     * Update the sort order of main categories.
     */
    public function updateOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'integer', 'exists:categories,id'],
        ]);

        $order = $validated['order'];

        DB::transaction(function () use ($order): void {
            foreach ($order as $position => $categoryId) {
                Category::where('id', $categoryId)->whereNull('parent_id')->update(['sort_order' => (int) $position]);
            }
        });

        Category::forgetPublicListCaches();

        return redirect()->route('admin.categories.order')->with('success', 'Category order updated successfully.');
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        $parentId = $request->query('parent');
        $parent = null;

        if ($parentId) {
            $parent = Category::find($parentId);
            if (! $parent) {
                return redirect()->route('admin.categories.index')
                    ->with('error', 'Invalid parent category.');
            }
        }

        // Get all categories for parent dropdown (excluding none, as we want to allow creating main categories)
        $availableParents = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'parent_id', 'level']);

        return Inertia::render('admin/Categories/Create', [
            'parent' => $parent ? [
                'id' => $parent->id,
                'name' => $parent->name,
                'slug' => $parent->slug,
            ] : null,
            'availableParents' => $availableParents,
        ]);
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
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => $this->categoryThumbImageRules(),
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        $parent = $parentId ? Category::find($parentId) : null;
        $level = $parent ? ($parent->level + 1) : 1;

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'parent_id' => $parentId,
            'level' => $level,
            'color' => $validated['color'] ?? null,
        ];

        // Handle icon - always save SVG XML code
        if ($request->hasFile('icon_file')) {
            // Read SVG file content and save as XML code
            $svgContent = file_get_contents($request->file('icon_file')->getRealPath());
            $data['icon'] = $svgContent;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            $targetBytes = MediaSettingsHelper::getTargetMaxBytes('categories');
            $data['thumb_image'] = app(\App\Services\ImageUploadService::class)->upload($request->file('thumb_image'), 'categories', 'public', null, true, $targetBytes, MediaSettingsHelper::getMaxWidth('categories'), MediaSettingsHelper::getMaxHeight('categories'), 'webp');
        }

        $category = Category::create($data);

        // If it's a subcategory, redirect to parent's subcategories list
        if ($parentId) {
            return redirect()->route('admin.categories.index', ['parent' => $parentId])
                ->with('success', 'Subcategory created successfully.');
        }

        return redirect()->route('admin.categories.index', ['parent' => $parentId])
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

        // Get all categories for parent dropdown, excluding:
        // 1. The current category itself
        // 2. All descendants of the current category (to prevent circular references)
        $excludeIds = [$category->id];

        // Get all descendant IDs recursively
        $getDescendantIds = function ($categoryId) use (&$getDescendantIds) {
            $children = Category::where('parent_id', $categoryId)->pluck('id')->toArray();
            $allDescendants = $children;
            foreach ($children as $childId) {
                $allDescendants = array_merge($allDescendants, $getDescendantIds($childId));
            }

            return $allDescendants;
        };

        $excludeIds = array_merge($excludeIds, $getDescendantIds($category->id));

        $availableParents = Category::query()
            ->whereNotIn('id', $excludeIds)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'parent_id', 'level']);

        return Inertia::render('admin/Categories/Edit', [
            'category' => $category,
            'availableParents' => $availableParents,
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
            'thumb_image' => $this->categoryThumbImageRules(),
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'level' => ($category->level ?? 0) + 1,
            'color' => $validated['color'] ?? null,
        ];

        // Handle icon - always save SVG XML code
        if ($request->hasFile('icon_file')) {
            // Read SVG file content and save as XML code
            $svgContent = file_get_contents($request->file('icon_file')->getRealPath());
            $data['icon'] = $svgContent;
        } elseif ($request->filled('icon')) {
            $data['icon'] = $request->input('icon');
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            $targetBytes = MediaSettingsHelper::getTargetMaxBytes('categories');
            $data['thumb_image'] = app(\App\Services\ImageUploadService::class)->upload($request->file('thumb_image'), 'categories', 'public', null, true, $targetBytes, MediaSettingsHelper::getMaxWidth('categories'), MediaSettingsHelper::getMaxHeight('categories'), 'webp');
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
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,'.$subcategory->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'icon' => ['nullable'],
            'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
            'thumb_image' => $this->categoryThumbImageRules(),
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'color' => $validated['color'] ?? null,
        ];

        // Handle icon: new file, request value, or clear when empty
        if ($request->hasFile('icon_file')) {
            $data['icon'] = file_get_contents($request->file('icon_file')->getRealPath());
        } else {
            $data['icon'] = $request->input('icon') ?: null;
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            // Delete old image if exists
            if ($subcategory->thumb_image) {
                Storage::disk('public')->delete($subcategory->thumb_image);
            }
            $targetBytes = MediaSettingsHelper::getTargetMaxBytes('categories');
            $data['thumb_image'] = app(\App\Services\ImageUploadService::class)->upload($request->file('thumb_image'), 'categories', 'public', null, true, $targetBytes, MediaSettingsHelper::getMaxWidth('categories'), MediaSettingsHelper::getMaxHeight('categories'), 'webp');
        }

        $subcategory->update($data);

        return redirect()->route('admin.categories.index', ['parent' => $category->parent_id])
            ->with('success', 'Subcategory updated successfully.');
    }

    /**
     * Update the specified category.
     */
    public function update(Request $request, Category $category)
    {
        $onlyIsActive = $request->has('is_active') &&
                       ! $request->has('name') &&
                       ! $request->has('slug') &&
                       ! $request->has('description') &&
                       ! $request->has('sort_order') &&
                       ! $request->hasFile('icon_file') &&
                       ! $request->hasFile('thumb_image');

        if ($onlyIsActive) {
            $category->update(['is_active' => $request->boolean('is_active')]);

            return redirect()->back()
                ->with('success', 'Category status updated successfully.');
        }

        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['required', 'string', 'max:255', 'unique:categories,slug,'.$category->id],
                'description' => ['nullable', 'string', 'max:1000'],
                'sort_order' => ['nullable', 'integer', 'min:0'],
                'is_active' => ['boolean'],
                'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
                'icon' => ['nullable'],
                'icon_file' => ['nullable', 'file', 'mimes:svg', 'max:512'],
                'thumb_image' => $this->categoryThumbImageRules(),
                'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation errors as JSON for axios
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $e->errors(),
            ], 422);
        }

        // Prevent setting parent to self or any descendant
        $parentId = $validated['parent_id'] ?? null;
        if ($parentId) {
            // Check if parent is the category itself
            if ($parentId == $category->id) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => ['parent_id' => ['A category cannot be its own parent.']],
                ], 422);
            }

            // Check if parent is a descendant
            $getDescendantIds = function ($categoryId) use (&$getDescendantIds) {
                $children = Category::where('parent_id', $categoryId)->pluck('id')->toArray();
                $allDescendants = $children;
                foreach ($children as $childId) {
                    $allDescendants = array_merge($allDescendants, $getDescendantIds($childId));
                }

                return $allDescendants;
            };

            $descendantIds = $getDescendantIds($category->id);
            if (in_array($parentId, $descendantIds)) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => ['parent_id' => ['Cannot set a descendant category as parent.']],
                ], 422);
            }

            $parent = Category::find($parentId);
            $level = $parent ? ($parent->level + 1) : 1;
        } else {
            $level = 1;
        }

        $data = [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $validated['is_active'] ?? true,
            'parent_id' => $parentId,
            'level' => $level,
            'color' => $validated['color'] ?? null,
        ];

        // Handle icon: new file, request value, or clear when empty
        if ($request->hasFile('icon_file')) {
            $data['icon'] = file_get_contents($request->file('icon_file')->getRealPath());
        } else {
            // Always set from request so clearing the field persists (empty = null)
            $data['icon'] = $request->input('icon') ?: null;
        }

        // Handle thumb_image upload
        if ($request->hasFile('thumb_image')) {
            // Delete old image if exists
            if ($category->thumb_image) {
                Storage::disk('public')->delete($category->thumb_image);
            }
            $targetBytes = MediaSettingsHelper::getTargetMaxBytes('categories');
            $data['thumb_image'] = app(\App\Services\ImageUploadService::class)->upload($request->file('thumb_image'), 'categories', 'public', null, true, $targetBytes, MediaSettingsHelper::getMaxWidth('categories'), MediaSettingsHelper::getMaxHeight('categories'), 'webp');
        }

        try {
            $category->update($data);

            // Return JSON response for axios
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update category: '.$e->getMessage(),
                'errors' => ['error' => ['Failed to update category: '.$e->getMessage()]],
            ], 500);
        }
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
    public function destroy(Request $request, Category $category)
    {
        // Check if category has children
        if ($category->children()->count() > 0) {
            $redirectParams = [];
            if ($request->query('parent')) {
                $redirectParams['parent'] = $request->query('parent');
            }

            return redirect()->route('admin.categories.index', $redirectParams)
                ->with('error', 'Cannot delete category with subcategories. Please delete subcategories first.');
        }

        // Check if category has ads
        if ($category->ads()->count() > 0) {
            $redirectParams = [];
            if ($request->query('parent')) {
                $redirectParams['parent'] = $request->query('parent');
            }

            return redirect()->route('admin.categories.index', $redirectParams)
                ->with('error', 'Cannot delete category with ads. Please reassign or delete ads first.');
        }

        // Store parent_id before deletion for redirect
        $parentId = $category->parent_id;

        // Delete thumb_image if exists
        if ($category->thumb_image) {
            Storage::disk('public')->delete($category->thumb_image);
        }

        // Icon is stored as SVG XML code, no file to delete

        $category->delete();

        // Redirect back to parent's subcategories if it was a subcategory
        $redirectParams = [];
        if ($parentId) {
            $redirectParams['parent'] = $parentId;
        } elseif ($request->query('parent')) {
            $redirectParams['parent'] = $request->query('parent');
        }

        return redirect()->route('admin.categories.index', $redirectParams)
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Bulk update categories (activate/deactivate/delete).
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['required', 'integer', 'exists:categories,id'],
            'action' => ['required', 'in:activate,deactivate,delete'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        // Get categories - respect parent context if provided
        $query = Category::whereIn('id', $validated['ids']);

        // If parent_id is provided, filter by it; otherwise only main categories
        if (! empty($validated['parent_id'])) {
            $query->where('parent_id', $validated['parent_id']);
        } else {
            $query->whereNull('parent_id');
        }

        $categories = $query->get();

        $action = $validated['action'];
        $count = 0;
        $errors = [];

        foreach ($categories as $category) {
            try {
                if ($action === 'delete') {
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

                    // Icon is stored as SVG XML code, no file to delete

                    $category->delete();
                } elseif ($action === 'activate') {
                    $category->update(['is_active' => true]);
                } elseif ($action === 'deactivate') {
                    $category->update(['is_active' => false]);
                }
                $count++;
            } catch (\Exception $e) {
                $errors[] = "Error processing '{$category->name}': ".$e->getMessage();
            }
        }

        $message = ucfirst($action).'d '.$count.' categor'.($count === 1 ? 'y' : 'ies').' successfully.';

        $redirectParams = [];
        if (! empty($validated['parent_id'])) {
            $redirectParams['parent'] = $validated['parent_id'];
        }

        if (! empty($errors)) {
            return redirect()->route('admin.categories.index', $redirectParams)
                ->with('success', $message)
                ->with('bulk_errors', $errors);
        }

        return redirect()->route('admin.categories.index', $redirectParams)
            ->with('success', $message);
    }

    private function categoryThumbImageRules(): array
    {
        return [
            'nullable',
            'image',
            'mimes:'.MediaSettingsHelper::getAllowedMimesRule('categories'),
            'max:'.MediaSettingsHelper::getMaxSizeKb('categories'),
        ];
    }
}
