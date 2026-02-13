/**
 * Categories tree API – parent categories with children for sidebar (CategoryList.vue).
 */

/** Level 3: child of child (leaf in 3-level tree). */
export interface CategoryTreeGrandchild {
    id: number;
    name: string;
    slug: string;
    slug_for_url?: string;
    icon?: string | null;
    color?: string | null;
    children: never[];
}

/** Level 2: child of root; may have children (level 3). */
export interface CategoryTreeChild {
    id: number;
    name: string;
    slug: string;
    slug_for_url?: string;
    icon?: string | null;
    color?: string | null;
    children?: CategoryTreeGrandchild[];
}

export interface CategoryTreeItem {
    id: number;
    name: string;
    slug: string;
    slug_for_url?: string;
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
