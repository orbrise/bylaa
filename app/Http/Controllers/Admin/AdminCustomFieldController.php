<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CustomField;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminCustomFieldController extends Controller
{
    /**
     * Display a listing of all custom fields.
     */
    public function index(Request $request): Response
    {
        $customFields = CustomField::query()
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

        return Inertia::render('admin/CustomFields/Index', [
            'customFields' => $customFields,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category_id']),
        ]);
    }

    /**
     * Display custom fields for a specific category.
     */
    public function categoryCustomFields(Category $category): Response
    {
        $customFields = $category->customFields()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return Inertia::render('admin/CustomFields/Category', [
            'category' => $category,
            'customFields' => $customFields,
        ]);
    }

    /**
     * Show the form for creating a new custom field.
     */
    public function create(Category $category): Response
    {
        return Inertia::render('admin/CustomFields/Create', [
            'category' => $category,
        ]);
    }

    /**
     * Store a newly created custom field.
     */
    public function store(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:custom_fields,slug'],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'select_option_style' => ['nullable', 'string', 'in:list,block'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $customField = $category->customFields()->create($validated);

        return redirect()->route('admin.categories.custom-fields', $category)
            ->with('success', 'Custom field created successfully.');
    }

    /**
     * Show the form for editing the specified custom field.
     */
    public function edit(Category $category, CustomField $customField): Response
    {
        // Ensure custom field belongs to category
        if ($customField->category_id !== $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        return Inertia::render('admin/CustomFields/Edit', [
            'category' => $category,
            'customField' => $customField,
        ]);
    }

    /**
     * Update the specified custom field.
     */
    public function update(Request $request, Category $category, CustomField $customField)
    {
        // Ensure custom field belongs to category
        if ($customField->category_id !== $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:custom_fields,slug,' . $customField->id],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'select_option_style' => ['nullable', 'string', 'in:list,block'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $customField->update($validated);

        return redirect()->route('admin.categories.custom-fields', $category)
            ->with('success', 'Custom field updated successfully.');
    }

    /**
     * Remove the specified custom field.
     */
    public function destroy(Category $category, CustomField $customField)
    {
        // Ensure custom field belongs to category
        if ($customField->category_id !== $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        $customField->delete();

        return redirect()->route('admin.categories.custom-fields', $category)
            ->with('success', 'Custom field deleted successfully.');
    }
}

