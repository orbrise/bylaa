/**
 * Categories tree API – parent categories with children for sidebar (CategoryList.vue).
 */

export interface CategoryTreeChild {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
}

export interface CategoryTreeItem {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    children: CategoryTreeChild[];
}

export interface CategoriesTreeResponse {
    categories: CategoryTreeItem[];
}

const CATEGORIES_TREE_URL = '/api/categories-tree';

/**
 * Fetch category tree (parent categories with subcategories) for sidebar.
 */
export async function fetchCategoriesTree(): Promise<CategoryTreeItem[]> {
    const response = await fetch(CATEGORIES_TREE_URL, {
        method: 'GET',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error(`Categories tree failed: ${response.status}`);
    }

    const data = (await response.json()) as CategoriesTreeResponse;
    return data.categories ?? [];
}
