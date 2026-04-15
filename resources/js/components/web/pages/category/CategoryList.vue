<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { fetchCategoriesTree } from '@/api/categoriesSection';
import type { CategoryTreeItem } from '@/api/categoriesSection';
import PageLoader from '@/components/web/general/PageLoader.vue';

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

/** Slug to use for URL: always appurl/slug (direct slug). */
function slugForUrl(slug: string, slugForUrlVal?: string): string {
    return slugForUrlVal ?? slug;
}

/** Category link: when on a location page, use category+location URL; otherwise appurl/slug. */
function categoryHref(categorySlug: string, slugForUrlVal?: string): string {
    const slug = slugForUrl(categorySlug, slugForUrlVal);
    if (!slug) {
        if (props.currentLocationSlug) return route('listing', { slug: props.currentLocationSlug });
        return route('categoryListing');
    }
    if (props.currentLocationSlug) {
        return route('listing.category-location', {
            categorySlug: slug,
            locationSlug: props.currentLocationSlug,
        });
    }
    return route('listing', { slug });
}

const page = usePage();

const sharedTree = page.props.categoriesTree as CategoryTreeItem[] | undefined;
const hasServerTree = Array.isArray(sharedTree);

const categories = ref<CategoryTreeItem[]>(hasServerTree ? sharedTree : []);
const loading = ref(!hasServerTree);
const error = ref(false);

const expandedCategories = ref<Set<number>>(new Set());
const expandedSubcategories = ref<Set<number>>(new Set());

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

if (!hasServerTree) {
    loadCategories();
}

// Format categories with "All Categories" at top
const formattedCategories = computed(() => {
    const allItem: CategoryTreeItem = {
        id: 0,
        name: 'All Categories',
        slug: '',
        slug_for_url: '',
        icon: null,
        color: null,
        children: [],
    };
    return [allItem, ...categories.value];
});

/** Match current slug: support both full slug (e.g. real-estate-rooms-for-rent) and direct slug (e.g. rooms-for-rent). */
function slugMatches(current: string, fullSlug: string, slugForUrl?: string, parentSlug?: string): boolean {
    if (!current) return false;
    if (fullSlug === current) return true;
    const direct = slugForUrl ?? (parentSlug ? getDirectSlug(fullSlug, parentSlug) : fullSlug);
    return direct === current;
}

/** Expand parent (and sub-parent) when category or subcategory is selected so the active node is visible. */
function expandActiveCategory() {
    const newSlug = (props.currentSlug || '').trim();
    if (!newSlug) return;
    const list = formattedCategories.value;
    list.forEach((category) => {
        if (category.id === 0) return;
        // Parent category selected (e.g. on parent category page)
        if (slugMatches(newSlug, category.slug ?? '', category.slug_for_url)) {
            expandedCategories.value.add(category.id);
        }
        category.children?.forEach((child) => {
            if (slugMatches(newSlug, child.slug, child.slug_for_url, category.slug ?? '')) {
                expandedCategories.value.add(category.id);
                expandedSubcategories.value.add(child.id);
            }
            child.children?.forEach((grandchild) => {
                if (slugMatches(newSlug, grandchild.slug, grandchild.slug_for_url, child.slug)) {
                    expandedCategories.value.add(category.id);
                    expandedSubcategories.value.add(child.id);
                }
            });
        });
    });
    expandedCategories.value = new Set(expandedCategories.value);
    expandedSubcategories.value = new Set(expandedSubcategories.value);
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

const toggleSubcategory = (subcatId: number, e?: Event) => {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    if (expandedSubcategories.value.has(subcatId)) {
        expandedSubcategories.value.delete(subcatId);
    } else {
        expandedSubcategories.value.add(subcatId);
    }
    expandedSubcategories.value = new Set(expandedSubcategories.value);
};

const isCategoryActive = (slug: string, slugForUrlVal?: string) => {
    if (!props.currentSlug) return slug === '';
    const forUrl = slugForUrlVal ?? slug;
    return forUrl === props.currentSlug || slug === props.currentSlug;
};

/** Check if subcategory is active (by slug_for_url or direct slug). */
const isSubcategoryActive = (subcat: { slug: string; slug_for_url?: string }, parentSlug: string) => {
    if (!props.currentSlug) return false;
    const direct = subcat.slug_for_url ?? getDirectSlug(subcat.slug, parentSlug);
    return props.currentSlug === direct || props.currentSlug === subcat.slug;
};

/** Check if grandchild (level 3) is active. */
const isGrandchildActive = (grandchild: { slug: string; slug_for_url?: string }, parentSlug: string) => {
    if (!props.currentSlug) return false;
    const direct = grandchild.slug_for_url ?? getDirectSlug(grandchild.slug, parentSlug);
    return props.currentSlug === direct || props.currentSlug === grandchild.slug;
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
    <div class="bg-white border border-graylightest rounded-[5px]">
        <nav class="divide-y divide-gray-200">
            <!-- Loading -->
            <div v-if="loading" class="flex flex-1 min-h-0 w-full items-center justify-center ">
                            <PageLoader />
                        </div>

            <!-- Error -->
            <div v-else-if="error" class="px-4 py-6 text-center text-small xxl:text-normal text-red-600">
                Failed to load categories.
            </div>

            <template v-else>
                <div v-for="category in formattedCategories" :key="category.id" class="transition-colors">
                    <!-- Parent category with children -->
                    <div
                        v-if="category.children && category.children.length > 0"
                        class="relative border-b border-graylightest last:border-b-0"
                        :class="[
                            { 'border-b-0': !expandedCategories.has(category.id) },
                            isCategoryActive(category.slug, category.slug_for_url) && 'bg-gray-50',
                        ]"
                    >
                        <div
                            class="flex items-center justify-between px-2 py-2 cursor-pointer transition-colors"
                            :class="{ 'border-l-2 border-orange': isCategoryActive(category.slug, category.slug_for_url) }"
                            @click="toggleCategory(category.id, $event)"
                        >
                            <!-- Parent node: not clickable, expand/collapse only -->
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <!-- All Categories: static grid icon -->
                                <div
                                    v-if="category.id === 0"
                                    class="w-7 h-7 shrink-0 rounded-full bgc-blue flex items-center justify-center text-white"
                                >
                                    <svg
                                        class="h-4 w-4 shrink-0"
                                        viewBox="0 0 10 10"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        aria-hidden="true"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            clip-rule="evenodd"
                                            d="M1 1H3.5V3.5H1V1ZM0 4.5V0H4.5V4.5H0ZM1 6.5H3.5V9H1V6.5ZM0 10V5.5H4.5V10H0ZM9 1H6.5V3.5H9V1ZM5.5 0V4.5H10V0H5.5ZM6.5 6.5H9V9H6.5V6.5ZM5.5 10V5.5H10V10H5.5Z"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </div>
                                <!-- Icon: HTML (SVG) or first letter -->
                                <div
                                    v-else-if="getCategoryIcon(category).type === 'html'"
                                    class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 bgc-blue overflow-hidden [&_svg]:w-4 [&_svg]:h-4 "
                                    v-html="getCategoryIcon(category).content"
                                />
                                <div
                                    v-else
                                    class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold text-white shrink-0"
                                    :style="{ backgroundColor: getCategoryIcon(category).color }"
                                >
                                    {{ getCategoryIcon(category).letter }}
                                </div>
                                <span
                                    class="text-nsmall xxl:text-large text-black-light truncate"
                                    :class="{ 'text-orange font-medium': isCategoryActive(category.slug, category.slug_for_url) }"
                                >
                                    {{ category.name }}
                                </span>
                            </div>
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

                        <!-- Subcategories (and grandchildren) -->
                        <div
                            v-if="expandedCategories.has(category.id)"
                            class="bg-white border-t border-graylightest"
                        >
                            <template v-for="subcat in category.children" :key="subcat.id">
                                <!-- Subcategory with children: 2nd level is clickable; chevron only toggles expand -->
                                <template v-if="subcat.children && subcat.children.length > 0">
                                    <div class="flex items-center gap-0 pr-2 py-1.5 min-w-0">
                                        <!-- <button
                                            type="button"
                                            class="shrink-0 p-0.5 text-gray-400 hover:text-gray-600"
                                            :aria-expanded="expandedSubcategories.has(subcat.id)"
                                            @click="toggleSubcategory(subcat.id, $event)"
                                        >
                                            <svg class="h-3.5 w-3.5 transition-transform"
                                                :class="{ 'rotate-90': expandedSubcategories.has(subcat.id) }"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button> -->
                                        <Link
                                            :href="categoryHref(subcat.slug ?? '', subcat.slug_for_url)"
                                            class="flex items-center gap-2 flex-1 min-w-0 py-0.5 transition-colors"
                                            :class="[
                                                isSubcategoryActive(subcat, category.slug)
                                                    ? ' pl-12 border-t border-b border-graylightest text-orange'
                                                    : 'text-black-light pl-12',
                                            ]"
                                        >
                                            <!-- <div v-if="getSubcategoryIcon(subcat).type === 'html'" class="w-5 h-5 rounded flex items-center justify-center shrink-0 [&_svg]:w-3 [&_svg]:h-3"
                                                v-html="getSubcategoryIcon(subcat).content" />
                                            <div v-else class="w-5 h-5 rounded flex items-center justify-center text-xs font-medium text-white shrink-0"
                                                :style="{ backgroundColor: getSubcategoryIcon(subcat).color }">
                                                {{ getSubcategoryIcon(subcat).letter }}
                                            </div> -->

                                    <svg v-if="isSubcategoryActive(subcat, category.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                                        <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                                    </svg>
                                            <span class="text-small xxl:text-normal truncate">{{ subcat.name }}</span>
                                        </Link>
                                    </div>
                                    <!-- Grandchildren: clickable with direct slug -->
                                    <div v-if="expandedSubcategories.has(subcat.id)" class= "">
                                        <Link
                                            v-for="grandchild in subcat.children"
                                            :key="grandchild.id"
                                            :href="categoryHref(grandchild.slug ?? '', grandchild.slug_for_url)"
                                            class="flex items-center gap-2  pr-2 py-1 transition-colors"
                                            :class="[
                                                isGrandchildActive(grandchild, subcat.slug)
                                                    ? ' pl-12 border-t border-b border-graylightest  text-orange'
                                                    : 'text-black-light pl-16',
                                            ]"
                                        >
                                            <!-- <div v-if="getSubcategoryIcon(grandchild).type === 'html'" class="w-4 h-4 rounded flex items-center justify-center shrink-0 [&_svg]:w-2.5 [&_svg]:h-2.5"
                                                v-html="getSubcategoryIcon(grandchild).content" />
                                            <div v-else class="w-4 h-4 rounded flex items-center justify-center text-xs font-medium text-white shrink-0"
                                                :style="{ backgroundColor: getSubcategoryIcon(grandchild).color }">
                                                {{ getSubcategoryIcon(grandchild).letter }}
                                            </div> -->
                                            <svg v-if="isGrandchildActive(grandchild, grandchild.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                                        <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                                    </svg>
                                            <span class="text-xsmall xxl:text-nsmall truncate">{{ grandchild.name }}</span>
                                        </Link>
                                    </div>
                                </template>
                                <!-- Subcategory without children: clickable link with direct slug -->
                                <Link
                                    v-else
                                    :href="categoryHref(subcat.slug ?? '', subcat.slug_for_url)"
                                    class="flex items-center gap-2 pl-12 pr-2 py-1.5 transition-colors"
                                    :class="[
                                        isSubcategoryActive(subcat, category.slug)
                                            ? ' border-t border-b border-graylightest text-orange  '
                                            : 'text-black-light',
                                    ]"
                                >
                                    <svg v-if="isSubcategoryActive(subcat, category.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                                        <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                                    </svg>
                                    <span class="text-small xxl:text-normal truncate">{{ subcat.name }}</span>
                                </Link>
                            </template>
                        </div>
                    </div>

                    <!-- Parent category without children: still not clickable (parent node only) -->
                    <div
                        v-else
                        class="flex items-center gap-3 px-2 py-2 transition-colors"
                        :class="{ 'bg-gray-50 border-l-2 border-orange': isCategoryActive(category.slug, category.slug_for_url) }"
                    >
                        <!-- All Categories (id 0): static grid icon -->
                        <div
                            v-if="category.id === 0"
                            class="w-8 h-8 shrink-0 rounded-full bgc-blue flex items-center justify-center text-white"
                        >
                            <svg
                                class="h-3.5 w-3.5 shrink-0"
                                viewBox="0 0 10 10"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                aria-hidden="true"
                            >
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M1 1H3.5V3.5H1V1ZM0 4.5V0H4.5V4.5H0ZM1 6.5H3.5V9H1V6.5ZM0 10V5.5H4.5V10H0ZM9 1H6.5V3.5H9V1ZM5.5 0V4.5H10V0H5.5ZM6.5 6.5H9V9H6.5V6.5ZM5.5 10V5.5H10V10H5.5Z"
                                    fill="currentColor"
                                />
                            </svg>
                        </div>
                        <div
                            v-else-if="getCategoryIcon(category).type === 'html'"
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
                            class="text-normal xxl:text-large  text-black-light truncate"
                            :class="{ 'text-orange font-medium': isCategoryActive(category.slug, category.slug_for_url) }"
                        >
                            {{ category.name }}
                        </span>
                    </div>
                </div>
            </template>
        </nav>
    </div>
</template>
