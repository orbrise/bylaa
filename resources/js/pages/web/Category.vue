<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import CategorySidebar from '@/components/web/pages/category/CategorySidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import CategoryFilters from '@/components/web/pages/category/CategoryFilters.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Ad {
    id: number;
    title: string;
    description: string;
    price?: number;
    city?: string;
    address?: string;
    category?: {
        id: number;
        name: string;
        slug: string;
    };
    images?: Array<{
        id: number;
        image_url: string;
        image_path: string;
        is_primary: boolean;
    }>;
    created_at: string;
}

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    slug?: string;
    category?: Category;
    ads?: Ad[];
    pagination?: {
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    resultsCount?: number;
}

const props = withDefaults(defineProps<Props>(), {
    slug: undefined,
    category: undefined,
    ads: () => [],
    pagination: undefined,
    resultsCount: 0,
});

const categoryName = computed(() => {
    if (props.category) {
        return props.category.name;
    }
    if (!props.slug) return 'All Categories';
    return props.slug
        .split('-')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
});

const resultsCount = computed(() => props.resultsCount || 0);
</script>

<template>
    <WebLayout>
        <div class="flex min-h-screen">
            <!-- Sidebar - Full Left Side -->
            <aside class="hidden lg:block w-100 shrink-0  bg-white">
                    <CategorySidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto px-4 py-8">
                    <!-- Breadcrumb -->
                    <nav class="mb-4 flex items-center space-x-2 text-sm">
                        <Link href="/" class="text-gray-600 hover:text-gray-900">
                            <svg
                                class="w-5 h-5 text-teal-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </Link>
                        <span class="text-gray-400">></span>
                        <span class="text-gray-900 font-bold  ">{{ categoryName }}</span>
                    </nav>

                    <!-- Page Header -->
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            {{ categoryName }} India
                        </h1>
                        <div class="flex items-center justify-between">
                            <p class="text-gray-600">
                                <span class="font-semibold">{{ resultsCount }}</span> Results
                            </p>
                            <CategoryFilters />
                        </div>
                    </div>

                    <!-- Ad Listing Content -->
                    <AdListing 
                        :category-slug="slug" 
                        :ads="ads"
                        :pagination="pagination"
                    />
                </div>
            </div>
        </div>
    </WebLayout>
</template>

