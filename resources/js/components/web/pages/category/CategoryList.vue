<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { fetchCategoriesTree } from '@/api/categoriesSection';
import type { CategoryTreeItem } from '@/api/categoriesSection';

const { route } = useRoute();

interface Props {
    currentSlug?: string;
    /** When on a location-only page, category links should go to category+location URL */
    currentLocationSlug?: string;
}

const props = withDefaults(defineProps<Props>(), {
    currentSlug: undefined,
    currentLocationSlug: undefined,
});

/** Category link: when on a location page, use category+location URL; otherwise single slug. */
function categoryHref(categorySlug: string): string {
    if (!categorySlug) {
        if (props.currentLocationSlug) return route('listing', { slug: props.currentLocationSlug });
        return route('categoryListing');
    }
    if (props.currentLocationSlug) {
        return route('listing.category-location', {
            categorySlug,
            locationSlug: props.currentLocationSlug,
        });
    }
    return route('listing', { slug: categorySlug });
}

const categories = ref<CategoryTreeItem[]>([]);
const loading = ref(true);
const error = ref(false);

const expandedCategories = ref<Set<number>>(new Set());

// Load categories via API after mount
const loadCategories = async () => {
    try {
        loading.value = true;
        error.value = false;
        categories.value = await fetchCategoriesTree();
    } catch {
        error.value = true;
        categories.value = [];
    } finally {
        loading.value = false;
    }
};

loadCategories();

// Format categories with "All Categories" at top
const formattedCategories = computed(() => {
    const allItem = {
        id: 0,
        name: 'All Categories',
        slug: '',
        icon: null as string | null,
        color: null as string | null,
        children: [] as CategoryTreeItem['children'],
    };
    return [allItem, ...categories.value];
});

/** Expand the parent category that contains the current slug (so selected node is visible). */
function expandActiveCategory() {
    const newSlug = props.currentSlug;
    if (!newSlug) return;
    const list = formattedCategories.value;
    list.forEach((category) => {
        if (category.id === 0) return;
        if (category.slug === newSlug) {
            expandedCategories.value.add(category.id);
        }
        if (category.children?.some((child) => child.slug === newSlug || getDirectSlug(child.slug, category.slug) === newSlug)) {
            expandedCategories.value.add(category.id);
        }
    });
    expandedCategories.value = new Set(expandedCategories.value);
}

// Auto-expand when currentSlug changes
watch(() => props.currentSlug, expandActiveCategory, { immediate: true });

// Re-run expand when categories finish loading (so selected node is expanded even if load was async)
watch(
    () => [categories.value.length, loading.value] as const,
    ([len, isLoading]) => {
        if (len > 0 && !isLoading && props.currentSlug) expandActiveCategory();
    },
    { immediate: true }
);

const toggleCategory = (categoryId: number, e?: Event) => {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    if (expandedCategories.value.has(categoryId)) {
        expandedCategories.value.delete(categoryId);
    } else {
        expandedCategories.value.add(categoryId);
    }
    expandedCategories.value = new Set(expandedCategories.value);
};

const isCategoryActive = (slug: string) => {
    if (!props.currentSlug) return slug === '';
    return slug === props.currentSlug;
};

/** Check if subcategory is active (by direct slug or full slug). */
const isSubcategoryActive = (subcatSlug: string, parentSlug: string) => {
    if (!props.currentSlug) return false;
    const direct = getDirectSlug(subcatSlug, parentSlug);
    return props.currentSlug === direct || props.currentSlug === subcatSlug;
};

/** Show icon (HTML/SVG string) or first character in a circle. */
const getCategoryIcon = (item: { name: string; icon?: string | null; color?: string | null }) => {
    if (item.icon && item.icon.trim()) {
        return { type: 'html' as const, content: item.icon };
    }
    const first = item.name.trim().charAt(0).toUpperCase() || '?';
    return { type: 'letter' as const, letter: first, color: item.color || '#237CCA' };
};

const getSubcategoryIcon = (item: { name: string; icon?: string | null; color?: string | null }) => {
    if (item.icon && item.icon.trim()) {
        return { type: 'html' as const, content: item.icon };
    }
    const first = item.name.trim().charAt(0).toUpperCase() || '?';
    return { type: 'letter' as const, letter: first, color: item.color || '#6b7280' };
};

/** Direct slug for URL: no parent prefix (app_url/slug). Controller resolves parent. */
const getDirectSlug = (childSlug: string, parentSlug: string): string => {
    if (!parentSlug || !childSlug) return childSlug;
    const prefix = parentSlug + '-';
    return childSlug.startsWith(prefix) ? childSlug.slice(prefix.length) : childSlug;
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px]">
        <nav class="divide-y divide-gray-200">
            <!-- Loading -->
            <div v-if="loading" class="px-4 py-6 text-center text-small text-gray-500">
                Loading categories...
            </div>

            <!-- Error -->
            <div v-else-if="error" class="px-4 py-6 text-center text-small text-red-600">
                Failed to load categories.
            </div>

            <template v-else>
                <div v-for="category in formattedCategories" :key="category.id" class="transition-colors">
                    <!-- Parent category with children -->
                    <div
                        v-if="category.children && category.children.length > 0"
                        class="relative border-b border-gray-200 last:border-b-0"
                        :class="[
                            { 'border-b-0': !expandedCategories.has(category.id) },
                            isCategoryActive(category.slug) && 'bg-gray-50',
                        ]"
                    >
                        <div
                            class="flex items-center justify-between px-2 py-2 cursor-pointer transition-colors"
                            :class="{ 'border-l-2 border-orange': isCategoryActive(category.slug) }"
                            @click="toggleCategory(category.id, $event)"
                        >
                            <Link
                                :href="categoryHref(category.slug ?? '')"
                                class="flex items-center gap-3 flex-1 min-w-0"
                                @click.stop
                            >
                                <!-- Icon: HTML (SVG) or first letter -->
                                <div
                                    v-if="getCategoryIcon(category).type === 'html'"
                                    class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 bg-gray-100 overflow-hidden [&_svg]:w-4 [&_svg]:h-4"
                                    v-html="getCategoryIcon(category).content"
                                />
                                <div
                                    v-else
                                    class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-semibold text-white shrink-0"
                                    :style="{ backgroundColor: getCategoryIcon(category).color }"
                                >
                                    {{ getCategoryIcon(category).letter }}
                                </div>
                                <span
                                    class="text-nsmall text-black-light truncate"
                                    :class="{ 'text-orange font-medium': isCategoryActive(category.slug) }"
                                >
                                    {{ category.name }}
                                </span>
                            </Link>
                            <svg
                                class="w-5 h-5 text-black-light shrink-0 transition-transform"
                                :class="{ 'rotate-180': expandedCategories.has(category.id) }"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <!-- Subcategories -->
                        <div
                            v-if="expandedCategories.has(category.id)"
                            class="bg-white border-t border-gray-100"
                        >
                            <Link
                                v-for="subcat in category.children"
                                :key="subcat.id"
                                :href="categoryHref(getDirectSlug(subcat.slug, category.slug))"
                                class="flex items-center gap-2 pl-4 pr-2 py-1.5 transition-colors"
                                :class="[
                                    isSubcategoryActive(subcat.slug, category.slug)
                                        ? 'bg-gray-50 border-l-2 border-orange text-orange'
                                        : 'text-black-light hover:bg-gray-50',
                                ]"
                            >
                                <!-- Subcategory icon or first letter -->
                                <div
                                    v-if="getSubcategoryIcon(subcat).type === 'html'"
                                    class="w-5 h-5 rounded flex items-center justify-center shrink-0 [&_svg]:w-3 [&_svg]:h-3"
                                    v-html="getSubcategoryIcon(subcat).content"
                                />
                                <div
                                    v-else
                                    class="w-5 h-5 rounded flex items-center justify-center text-xs font-medium text-white shrink-0"
                                    :style="{ backgroundColor: getSubcategoryIcon(subcat).color }"
                                >
                                    {{ getSubcategoryIcon(subcat).letter }}
                                </div>
                                <span class="text-small truncate">{{ subcat.name }}</span>
                            </Link>
                        </div>
                    </div>

                    <!-- Parent category without children -->
                    <Link
                        v-else
                        :href="categoryHref(category.slug ?? '')"
                        class="flex items-center gap-3 px-2 py-2 transition-colors"
                        :class="{ 'bg-gray-50': isCategoryActive(category.slug) }"
                    >
                        <div
                            v-if="getCategoryIcon(category).type === 'html'"
                            class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 bg-gray-100 [&_svg]:w-4 [&_svg]:h-4"
                            v-html="getCategoryIcon(category).content"
                        />
                        <div
                            v-else
                            class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-semibold text-white shrink-0"
                            :style="{ backgroundColor: getCategoryIcon(category).color }"
                        >
                            {{ getCategoryIcon(category).letter }}
                        </div>
                        <span
                            class="text-normal text-black-light truncate"
                            :class="{ 'text-orange font-medium': isCategoryActive(category.slug) }"
                        >
                            {{ category.name }}
                        </span>
                    </Link>
                </div>
            </template>
        </nav>
    </div>
</template>
