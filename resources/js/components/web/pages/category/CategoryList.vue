<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import { useRoute } from '@/composables/useRoute';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    children?: Category[];
}

interface Props {
    categories?: Category[];
    currentSlug?: string;
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
    currentSlug: undefined,
});

const { route } = useRoute();

// Expanded categories state
const expandedCategories = ref<Set<number>>(new Set());
const expandedSubcategories = ref<Set<number>>(new Set());

// Auto-expand category if current slug matches
watch(() => props.currentSlug, (newSlug) => {
    if (!newSlug) return;
    
    props.categories.forEach((category) => {
        // Check if current slug matches category or any child
        if (category.slug === newSlug) {
            expandedCategories.value.add(category.id);
        }
        if (category.children) {
            const hasMatchingChild = category.children.some(
                (child) => child.slug === newSlug
            );
            if (hasMatchingChild) {
                expandedCategories.value.add(category.id);
            }
        }
    });
}, { immediate: true });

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
};

const toggleSubcategory = (subcategoryId: number) => {
    if (expandedSubcategories.value.has(subcategoryId)) {
        expandedSubcategories.value.delete(subcategoryId);
    } else {
        expandedSubcategories.value.add(subcategoryId);
    }
};

// Format categories with "All Categories" option
const formattedCategories = computed(() => {
    const allCategories = [
        {
            id: 0,
            name: 'All Categories',
            slug: '',
            icon: '☰',
            children: [],
        },
        ...props.categories,
    ];
    return allCategories;
});

// Check if category is active
const isCategoryActive = (slug: string) => {
    if (!props.currentSlug) return slug === '';
    return slug === props.currentSlug;
};

// Check if subcategory is active
const isSubcategoryActive = (slug: string) => {
    return props.currentSlug === slug;
};

// Get category color for faded text effect
const getCategoryColor = (category: Category) => {
    if (category.color) {
        return category.color;
    }
    // Default colors based on category name
    const name = category.name.toLowerCase();
    if (name.includes('class')) return '#ec4899'; // pink
    if (name.includes('communit')) return '#10b981'; // green
    if (name.includes('event')) return '#ec4899'; // pink
    return '#1ABCFE'; // default blue
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px]">
        <div class="p-4">
            <h2 class="text-lg font-bold text-gray-900">Categories</h2>
        </div>
        <nav class="divide-y divide-gray-200">
            <div
                v-for="category in formattedCategories"
                :key="category.id"
                class="transition-colors"
            >
                <!-- Main Category with Children -->
                <div
                    v-if="category.children && category.children.length > 0"
                    class="relative"
                >
                    <div
                        class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50 transition-colors"
                        @click="toggleCategory(category.id, $event)"
                    >
                        <Link
                            :href="category.slug ? route('categoryListing', { slug: category.slug }) : '/categoryListing'"
                            class="flex items-center space-x-3 flex-1"
                            @click.stop
                        >
                            <!-- Icon -->
                            <div
                                v-if="category.icon"
                                class="w-8 h-8 rounded-full flex items-center justify-center text-lg shrink-0 bg-gray-100"
                            >
                                <!-- {{ category.icon }} -->
                            </div>
                            <div
                                v-else
                                class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 shrink-0"
                            >
                                <svg
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16"
                                    />
                                </svg>
                            </div>
                            
                            <!-- Category Name with Faded Overlay Effect -->
                            <div class="relative flex-1">
                                <span class="font-medium text-gray-900 relative z-10">
                                    {{ category.name }}
                                </span>
                                <!-- Faded overlapping text effect -->
                                <span
                                    v-if="category.id !== 0"
                                    class="absolute left-0 top-0 font-medium opacity-30 z-0"
                                    :style="{
                                        color: getCategoryColor(category),
                                    }"
                                >
                                    {{ category.name.toLowerCase() }}
                                </span>
                            </div>
                        </Link>
                        
                        <!-- Chevron Icon -->
                        <svg
                            class="w-5 h-5 text-gray-500 transition-transform shrink-0"
                            :class="{
                                'rotate-180': expandedCategories.has(category.id),
                            }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7"
                            />
                        </svg>
                    </div>
                </div>
                
                <!-- Main Category without Children -->
                <Link
                    v-else
                    :href="category.slug ? route('categoryListing', { slug: category.slug }) : '/categoryListing'"
                    class="flex items-center space-x-3 p-4 hover:bg-gray-50 transition-colors"
                >
                    <!-- Icon -->
                    <div
                        v-if="category.icon"
                        class="w-8 h-8 rounded-full flex items-center justify-center text-lg shrink-0 bg-gray-100"
                    >
                        {{ category.icon }}
                    </div>
                    <div
                        v-else
                        class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 shrink-0"
                    >
                        <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                    </div>
                    
                    <!-- Category Name -->
                    <span class="font-medium text-gray-900">
                        {{ category.name }}
                    </span>
                </Link>

                <!-- Subcategories -->
                <div
                    v-if="
                        category.children &&
                        category.children.length > 0 &&
                        expandedCategories.has(category.id)
                    "
                    class="bg-white"
                >
                    <div
                        v-for="(subcat, subIndex) in category.children"
                        :key="subcat.id"
                        class="pl-12 py-2"
                        :class="subIndex % 2 === 0 ? 'bg-white' : 'bg-gray-50'"
                    >
                        <!-- Active subcategory indicator -->
                        <Link
                            v-if="isSubcategoryActive(subcat.slug)"
                            :href="route('categoryListing', { slug: subcat.slug })"
                            class="block px-4 py-1 text-sm text-[#FF7262] hover:text-red-700 hover:bg-red-50 transition-colors font-medium"
                        >
                            >> {{ subcat.name }}
                        </Link>
                        <!-- Regular subcategory -->
                        <Link
                            v-else
                            :href="route('categoryListing', { slug: subcat.slug })"
                            class="block px-4 py-1 text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-100 transition-colors"
                        >
                            {{ subcat.name }}
                        </Link>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</template>
