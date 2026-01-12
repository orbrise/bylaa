<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminAttributeController extends Controller
{
    /**
     * Display a listing of all category attributes.
     */
    public function index(Request $request): Response
    {
        $attributes = CategoryAttribute::query()
            ->with('category')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('admin/Attributes/Index', [
            'attributes' => $attributes,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category_id']),
        ]);
    }

    /**
     * Display attributes for a specific category.
     */
    public function categoryAttributes(Category $category): Response
    {
        $attributes = $category->attributes()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return Inertia::render('admin/Attributes/Category', [
            'category' => $category,
            'attributes' => $attributes,
        ]);
    }

    /**
     * Show the form for creating a new attribute.
     */
    public function create(Category $category): Response
    {
        return Inertia::render('admin/Attributes/Create', [
            'category' => $category,
        ]);
    }

    /**
     * Store a newly created attribute.
     */
    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:category_attributes,slug'],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $attribute = $category->attributes()->create($validated);

        return redirect()->route('admin.categories.attributes', $category)
            ->with('success', 'Attribute created successfully.');
    }

    /**
     * Show the form for editing the specified attribute.
     */
    public function edit(Category $category, CategoryAttribute $attribute): Response
    {
        // Ensure attribute belongs to category
        if ($attribute->category_id !== $category->id) {
            abort(404, 'Attribute does not belong to this category.');
        }

        return Inertia::render('admin/Attributes/Edit', [
            'category' => $category,
            'attribute' => $attribute,
        ]);
    }

    /**
     * Update the specified attribute.
     */
    public function update(Request $request, Category $category, CategoryAttribute $attribute)
    {
        // Ensure attribute belongs to category
        if ($attribute->category_id !== $category->id) {
            abort(404, 'Attribute does not belong to this category.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:category_attributes,slug,' . $attribute->id],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $attribute->update($validated);

        return redirect()->route('admin.categories.attributes', $category)
            ->with('success', 'Attribute updated successfully.');
    }

    /**
     * Remove the specified attribute.
     */
    public function destroy(Category $category, CategoryAttribute $attribute)
    {
        // Ensure attribute belongs to category
        if ($attribute->category_id !== $category->id) {
            abort(404, 'Attribute does not belong to this category.');
        }

        $attribute->delete();

        return redirect()->route('admin.categories.attributes', $category)
            ->with('success', 'Attribute deleted successfully.');
    }
}

