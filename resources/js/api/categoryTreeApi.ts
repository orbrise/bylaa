/**
 * Client types for the category tree web service.
 *
 * GET /categories-tree (route name: categories.tree)
 */

/** One node at any depth (max depth 3). Leaves use children: []. */
export interface CategoryTreeNode {
    id: number;
    name: string;
    /** Full slug as stored in DB */
    slug: string;
    /** URL segment after parent-prefix rules */
    slug_for_url: string;
    icon: string | null;
    color: string | null;
    children: CategoryTreeNode[];
}

/** Root row: same shape as other nodes; children are level-2 nodes. */
export type CategoryTreeItem = CategoryTreeNode;

/** Top-level JSON body from GET /categories-tree */
export interface CategoriesTreeResponse {
    categories: CategoryTreeItem[];
}

const CATEGORIES_TREE_URL = '/categories-tree';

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
