<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import CategorySidebar from '@/components/web/pages/category/CategorySidebar.vue';
import AdListing from '@/components/web/pages/category/AdListing.vue';
import PackageAdsSection from '@/components/web/pages/category/PackageAdsSection.vue';
import PostAdCtaSection from '@/components/web/pages/category/PostAdCtaSection.vue';
import CategoryFilters from '@/components/web/pages/category/CategoryFilters.vue';
import CategoryFiltersMobileOnly from '@/components/web/pages/category/CategoryFiltersMobileOnly.vue';
import CategoryMobileHeader from '@/components/web/general/CategoryMobileHeader.vue';
import WebBreadcrumb, { type BreadcrumbItem } from '@/components/web/general/WebBreadcrumb.vue';
import type { ViewType } from '@/components/web/pages/category/CategoryFilters.vue';
import { computed, ref } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import type { Ad, AdCategory, Pagination } from '@/types';
import CategoryDescription from '@/components/web/CategoryDescription.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import SpotlightSpace from '@/components/web/pages/account/SpotlightSpace.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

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
    package: { id: number; title: string; slug: string; ribbon_color?: string | null } | null;
    ribbon_color?: string | null;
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

interface CustomFieldOption {
    id?: number;
    name: string;
}
interface CategoryCustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[] | CustomFieldOption[];
    is_required?: boolean;
    help_text?: string;
}
interface Props {
    slug?: string;
    category?: AdCategory;
    locationTitle?: string | null;
    locationSlug?: string | null;
    categorySlugForUrl?: string | null;
    locationSlugForUrl?: string | null;
    ads?: Ad[];
    spotlightAds?: SpotlightItem[];
    packageAds?: PackageAds;
    pagination?: Pagination;
    resultsCount?: number;
    categories?: Category[];
    breadcrumbs?: BreadcrumbItem[];
    categoryContent?: CategoryContent | null;
    walletBalance?: number;
    walletCurrency?: string;
    defaultCurrency?: string;
    spotlightPackagePrice?: number;
    spotlightPriceFormatted?: string;
    categoryCustomFields?: CategoryCustomField[];
    carCompanies?: CustomFieldOption[];
    initialFilters?: Record<string, unknown>;
}

const props = withDefaults(defineProps<Props>(), {
    slug: undefined,
    category: undefined,
    locationTitle: null,
    locationSlug: null,
    categorySlugForUrl: null,
    locationSlugForUrl: null,
    ads: () => [],
    spotlightAds: () => [],
    packageAds: () => ({ groups: [] }),
    pagination: undefined,
    resultsCount: 0,
    categories: () => [],
    categoryContent: null,
    walletBalance: 0,
    walletCurrency: undefined,
    defaultCurrency: undefined,
    spotlightPackagePrice: 0,
    spotlightPriceFormatted: undefined,
    categoryCustomFields: () => [],
    carCompanies: () => [],
    initialFilters: () => ({}),
});

const categoryName = computed(() => {
    if (props.category) return props.category.name;
    if (props.locationTitle) return props.locationTitle;
    if (!props.slug) return 'All Categories';
    return props.slug
        .split('-')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
});

/** Mobile header: on category page show only category name; on subcategory page show only subcategory name */
const categoryPathTitle = computed(() => {
    const crumbs = props.breadcrumbs;
    if (!crumbs || crumbs.length < 2) return categoryName.value;
    return crumbs[crumbs.length - 1]?.title ?? categoryName.value;
});

/** Back button: navigate to parent category when available */
const categoryBackHref = computed(() => {
    const crumbs = props.breadcrumbs;
    if (!crumbs || crumbs.length < 2) return undefined;
    const parentCrumb = crumbs[crumbs.length - 2];
    return parentCrumb?.href;
});

const resultsCount = computed(() => props.resultsCount || 0);
const viewType = ref<ViewType>('no-image'); // Match desktop CategoryFilters default

const handleViewChange = (type: ViewType) => {
    viewType.value = type;
};



const isCarsSubcategory = computed(() => {
    return props.slug === 'cars' || props.category?.slug === 'cars';
});

const hasPackageAds = computed(() => {
    const groups = props.packageAds?.groups ?? [];
    return groups.some(g => (g.ads?.length ?? 0) > 0);
});

const page = usePage();
const isPremium = computed(() => (page.props.auth as { isPremium?: boolean })?.isPremium ?? false);

const showNotificationModal = ref(true);

// Device detection for mobile UI
const { isMobile } = useDeviceDetection(768);

// Currency from settings: use walletCurrency when set, else defaultCurrency from controller (default_currency())
const displayCurrency = computed(() => props.walletCurrency ?? props.defaultCurrency ?? '');
const displaySpotlightPriceFormatted = computed(() =>
    props.spotlightPriceFormatted ?? (props.defaultCurrency ? `${props.defaultCurrency} 0.00` : '')
);

// Page head: title and meta from categoryContent (content module), fallback to category/location name
const pageTitle = computed(() => {
    const t = props.categoryContent?.title?.trim();
    if (t) return t;
    return categoryName.value ? `${categoryName.value} - Bylaa` : 'Ads - Bylaa';
});
const pageDescription = computed(() => props.categoryContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.categoryContent?.keywords?.trim() || undefined);
</script>


<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-search="!isMobile" :hide-mobile-header="true">
        <!-- Mobile Header - Only visible on mobile -->
        <CategoryMobileHeader v-if="isMobile" :category-name="categoryPathTitle" :back-href="categoryBackHref" />

        <div class="flex ">
            <!-- Sidebar - Full Left Side -->
            <aside class="hidden lg:block w-80 shrink-0  bg-white">
                <CategorySidebar
                    :current-slug="category?.slug ?? undefined"
                    :category-slug-for-url="categorySlugForUrl ?? undefined"
                    :location-slug-for-url="locationSlugForUrl ?? undefined"
                />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto pl-0 lg:pl-4 md:py-4 py-2" >

                    <!-- Breadcrumb -->
                    <!-- <WebBreadcrumb v-if="props.breadcrumbs && props.breadcrumbs.length > 0"
                        :items="props.breadcrumbs" /> -->

                    <!-- Page Header -->
                    <div class="mb-2 md:mb-3">
                        <!-- <h1 class=" text-large md:text-xxlarge font-medium text-black-dark my-2">
                            {{ categoryName }} United Arab Emirates
                        </h1> -->
                        <!-- Spotlight (category pages only, with real spotlight ads) -->
                        <SpotlightSpace
                            v-if="category"
                            class="mb-6"
                            :items="spotlightAds"
                            :wallet-balance="walletBalance"
                            :spotlight-package-price="spotlightPackagePrice"
                            :spotlight-price-formatted="displaySpotlightPriceFormatted"
                        />

                        <CategoryFiltersMobileOnly
                            :results-count="resultsCount"
                            :category-name="categoryName"
                            :location-name="locationTitle"
                            :category-slug="categorySlugForUrl ?? undefined"
                            :location-slug="locationSlugForUrl ?? undefined"
                            :is-premium="isPremium"
                            :category="category"
                            :custom-fields="categoryCustomFields"
                            :car-companies="carCompanies"
                            :initial-filters="initialFilters"
                            @view-change="handleViewChange"
                        />
                        <CategoryFilters
                            :results-count="resultsCount"
                            :category-name="categoryName"
                            :location-name="locationTitle"
                            :category-slug="categorySlugForUrl ?? undefined"
                            :location-slug="locationSlugForUrl ?? undefined"
                            :is-premium="isPremium"
                            :category="category"
                            :custom-fields="categoryCustomFields"
                            :car-companies="carCompanies"
                            :initial-filters="initialFilters"
                            @view-change="handleViewChange"
                        />
                    </div>

                    <!-- Package ads (Top, Premium, Gallery) - category pages only -->
                    <PackageAdsSection v-if="category && hasPackageAds" :package-ads="packageAds" :view-type="viewType" class="mb-6" />

                    <!-- Post Ad CTA (between package ads and normal ads) - Desktop only -->
                    <PostAdCtaSection v-if="category && !isMobile" :category="category" :category-name="categoryName" :categories="categories" class="mb-6" />

                    <!-- Normal ads with pagination -->
                    <AdListing
                        :category-slug="category?.slug ?? undefined"
                        :category-name="categoryName"
                        :location-slug="locationSlug ?? undefined"
                        :category-slug-for-url="categorySlugForUrl ?? undefined"
                        :location-slug-for-url="locationSlugForUrl ?? undefined"
                        :ads="ads"
                        :pagination="pagination"
                        :view-type="viewType"
                        :show-post-ad-cta="!category"
                        :is-mobile="isMobile"
                        :infinite-scroll="true"
                    />
                </div>
            </div>
        </div>
        <div v-if="!isMobile">
        <CategoryDescription
            :title="categoryContent?.title"
                :description="categoryContent?.description"
                :content="categoryContent?.content"
            />
        </div>
        <FloatingActionButtons />
    </WebLayout>
</template>
