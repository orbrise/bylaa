<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import CategorySidebar from '@/components/web/pages/category/CategorySidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import CategoryFilters from '@/components/web/pages/category/CategoryFilters.vue';
import CategoryFiltersMobileOnly from '@/components/web/pages/category/CategoryFiltersMobileOnly.vue';
import type { ViewType } from '@/components/web/pages/category/CategoryFilters.vue';
import { computed, ref } from 'vue';
import type { Ad, Pagination } from '@/types';
import type { BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import CategoryDescription from '@/components/web/CategoryDescription.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import NotificationAlertModal from '@/components/web/pages/category/NotificationAlertModal.vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    children?: Category[];
}

interface CategoryContent {
    title?: string | null;
    description?: string | null;
    content?: string | null;
}

interface Props {
    locationSlug: string;
    locationTitle: string;
    ads?: Ad[];
    pagination?: Pagination;
    resultsCount?: number;
    categories?: Category[];
    breadcrumbs?: BreadcrumbItem[];
    categoryContent?: CategoryContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
    resultsCount: 0,
    categories: () => [],
    categoryContent: null,
});

const resultsCount = computed(() => props.resultsCount || 0);
const viewType = ref<ViewType>('no-image'); // Match desktop CategoryFilters default

const handleViewChange = (type: ViewType) => {
    viewType.value = type;
};

const showNotificationModal = ref(true);
</script>

<template>
    <WebLayout>
        <div class="flex">
            <aside class="hidden lg:block w-80 shrink-0 bg-white">
                <CategorySidebar :categories="categories" :current-slug="undefined" />
            </aside>

            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto pl-0 md:pl-4 py-4">
                    <div class="mb-2 md:mb-3">
                        <CategoryFiltersMobileOnly :results-count="resultsCount" @view-change="handleViewChange" />
                        <CategoryFilters :results-count="resultsCount" @view-change="handleViewChange" />
                    </div>

                    <AdListing
                        :category-name="locationTitle"
                        :location-slug="locationSlug"
                        :ads="ads"
                        :pagination="pagination"
                        :view-type="viewType"
                        :show-post-ad-cta="true"
                        :infinite-scroll="true"
                    />
                </div>
            </div>
        </div>
        <CategoryDescription
            :title="categoryContent?.title"
            :description="categoryContent?.description"
            :content="categoryContent?.content"
        />
        <FloatingActionButtons />
        <NotificationAlertModal v-model="showNotificationModal" :category-name="locationTitle" />
    </WebLayout>
</template>
