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
     * Default icon (info circle) when no icon is set. Matches AdCardMobile.vue / card default.
     */
    public const DEFAULT_ICON = '<svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';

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
            'defaultIcon' => self::DEFAULT_ICON,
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
            'icon' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'select_option_style' => ['nullable', 'string', 'in:list,block'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'is_highlighted' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        if (empty($validated['icon'])) {
            $validated['icon'] = self::DEFAULT_ICON;
        }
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
        if ($customField->category_id != $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        return Inertia::render('admin/CustomFields/Edit', [
            'category' => $category,
            'customField' => $customField,
            'defaultIcon' => self::DEFAULT_ICON,
        ]);
    }

    /**
     * Update the specified custom field.
     */
    public function update(Request $request, Category $category, CustomField $customField)
    {
        // Ensure custom field belongs to category
        if ($customField->category_id != $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:custom_fields,slug,' . $customField->id],
            'icon' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', 'string', 'in:text,textarea,number,select,checkbox,radio,date'],
            'select_option_style' => ['nullable', 'string', 'in:list,block'],
            'options' => ['nullable', 'array'],
            'validation_rules' => ['nullable', 'array'],
            'help_text' => ['nullable', 'string', 'max:500'],
            'is_required' => ['boolean'],
            'is_searchable' => ['boolean'],
            'is_filterable' => ['boolean'],
            'is_highlighted' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        if (empty($validated['icon'])) {
            $validated['icon'] = self::DEFAULT_ICON;
        }
        $customField->update($validated);

        return redirect()->route('admin.categories.custom-fields', $category)
            ->with('success', 'Custom field updated successfully.');
    }

    /**
     * Toggle is_highlighted for the custom field (from list view).
     */
    public function toggleHighlighted(Category $category, CustomField $customField): \Illuminate\Http\JsonResponse
    {
        if ($customField->category_id != $category->id) {
            return response()->json(['success' => false, 'message' => 'Custom field does not belong to this category.'], 404);
        }

        $customField->update(['is_highlighted' => !$customField->is_highlighted]);

        return response()->json([
            'success' => true,
            'is_highlighted' => (bool) $customField->fresh()->is_highlighted,
        ]);
    }

    /**
     * Remove the specified custom field.
     */
    public function destroy(Category $category, CustomField $customField)
    {
        // Ensure custom field belongs to category
        if ($customField->category_id != $category->id) {
            abort(404, 'Custom field does not belong to this category.');
        }

        $customField->delete();

        return redirect()->route('admin.categories.custom-fields', $category)
            ->with('success', 'Custom field deleted successfully.');
    }
}

