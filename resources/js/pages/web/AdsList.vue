<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import CategorySidebar from '@/components/web/pages/category/CategorySidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import PackageAdsSection from '@/components/web/pages/category/PackageAdsSection.vue';
import PostAdCtaSection from '@/components/web/pages/category/PostAdCtaSection.vue';
import CategoryFilters from '@/components/web/pages/category/CategoryFilters.vue';
import WebBreadcrumb, { type BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import type { ViewType } from '@/components/web/pages/category/CategoryFilters.vue';
import { computed, ref } from 'vue';
import type { Ad, AdCategory, Pagination } from '@/types';
import CategoryDescription from '@/components/web/CategoryDescription.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import NotificationAlertModal from '@/components/web/pages/category/NotificationAlertModal.vue';
import SpotlightSpace from '@/components/web/pages/account/SpotlightSpace.vue';

interface SpotlightItem {
    id: number;
    title: string;
    image: string;
    link?: string;
}

interface PackageAd {
    id: number;
    slug: string;
    title: string;
    description?: string;
    city?: string | null;
    address?: string | null;
    images?: Array<{ image_url?: string; image_path?: string; is_primary?: boolean }>;
    is_wishlisted?: boolean;
    category?: { name?: string } | string;
    created_at?: string;
    price?: number | string | null;
}

interface PackageGroup {
    key: string;
    package: { id: number; title: string; slug: string } | null;
    ads: PackageAd[];
}

interface PackageAds {
    groups: PackageGroup[];
}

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
    keywords?: string | null;
    content?: string | null;
    tags?: string | null;
}

interface Props {
    slug?: string;
    category?: AdCategory;
    ads?: Ad[];
    spotlightAds?: SpotlightItem[];
    packageAds?: PackageAds;
    pagination?: Pagination;
    resultsCount?: number;
    categories?: Category[];
    breadcrumbs?: BreadcrumbItem[];
    categoryContent?: CategoryContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    slug: undefined,
    category: undefined,
    ads: () => [],
    spotlightAds: () => [],
    packageAds: () => ({ groups: [] }),
    pagination: undefined,
    resultsCount: 0,
    categories: () => [],
    categoryContent: null,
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
const viewType = ref<ViewType>('no-image');

const handleViewChange = (type: ViewType) => {
    viewType.value = type;
};

const buttons = [
    { text: 'SUVs' },
    { text: 'AWD/4WD' },
    { text: 'Premium Cars' }
];

const isCarsSubcategory = computed(() => {
    return props.slug === 'cars' || props.category?.slug === 'cars';
});

const hasPackageAds = computed(() => {
    const groups = props.packageAds?.groups ?? [];
    return groups.some(g => (g.ads?.length ?? 0) > 0);
});

const showNotificationModal = ref(true);
</script>


<template>
    <WebLayout>
        <div class="flex ">
            <!-- Sidebar - Full Left Side -->
            <aside class="hidden lg:block w-80 shrink-0  bg-white">
                <CategorySidebar :categories="categories" :current-slug="slug" />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto pl-0 md:pl-4 py-8">
                    <!-- Breadcrumb -->
                    <WebBreadcrumb v-if="props.breadcrumbs && props.breadcrumbs.length > 0"
                        :items="props.breadcrumbs" />

                    <!-- Page Header -->
                    <div class="mb-2 md:mb-3">
                        <h1 class=" text-large md:text-xxlarge font-medium text-black-dark my-2">
                            {{ categoryName }} United Arab Emirates
                        </h1>
                        <div class="flex gap-2 mb-4   md:mt-3">
                            <button v-for="button in buttons" :key="button.text"
                                class="text-xsmall text-black-light bg-gray-50 px-3 py-1 text-center rounded-3xl hover:bg-gray-200 transition-colors">
                                {{ button.text }}
                            </button>
                        </div>
                        <!-- Spotlight (category pages only, with real spotlight ads) -->
                        <SpotlightSpace v-if="category" class="mb-6" :items="spotlightAds" />

                        <CategoryFilters :results-count="resultsCount" @view-change="handleViewChange" />
                    </div>

                    <!-- Package ads (Top, Premium, Gallery) - category pages only -->
                    <PackageAdsSection v-if="category && hasPackageAds" :package-ads="packageAds" :view-type="viewType" class="mb-6" />

                    <!-- Post Ad CTA (between package ads and normal ads) -->
                    <PostAdCtaSection v-if="category" :category-name="categoryName" class="mb-6" />

                    <!-- Normal ads with pagination -->
                    <AdListing
                        :category-slug="slug"
                        :category-name="categoryName"
                        :ads="ads"
                        :pagination="pagination"
                        :view-type="viewType"
                        :show-post-ad-cta="!category"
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
        <NotificationAlertModal v-model="showNotificationModal" :category-name="categoryName" />

    </WebLayout>
</template>
