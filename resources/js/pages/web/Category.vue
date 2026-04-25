<script setup lang="ts">
import CategoryDescription from '@/components/web/CategoryDescription.vue';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import PopularLocationList from '@/components/web/general/PopularLocationList.vue';
import SubcategorySection from '@/components/web/pages/subcategory/SubcategorySection.vue';
import SubcategoryCardSection from '@/components/web/pages/subcategory/SubcategoryCardSection.vue';
import SubcategoryItemsListSection from '@/components/web/pages/subcategory/SubcategoryItemsListSection.vue';
import SubcategoryMobileNavbar from '@/components/web/pages/subcategory/SubcategoryMobileNavbar.vue';
import CategoryMobileHeader from '@/components/web/general/CategoryMobileHeader.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
    children?: Subcategory[];
}

interface CategoryContent {
    title?: string | null;
    description?: string | null;
    content?: string | null;
}

interface Props {
    category?: {
        id: number;
        name: string;
        slug: string;
        description?: string | null;
        color?: string | null;
        thumb_image?: string | null;
    };
    subcategories?: Subcategory[];
    subcategory_style?: 'thumb' | 'card' | 'itemslist';
    categoryContent?: CategoryContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    category: undefined,
    subcategories: () => [],
    subcategory_style: () => 'thumb',
    categoryContent: null,
});

const { route } = useRoute();
const { isMobile } = useDeviceDetection();
const categoryName = computed(() => {
    return props.category?.name || 'Category';
});

const categoryColor = computed(() => {
    return props.category?.color || '#1ABCFE';
});

// s

const isRealEstateCategory = computed(() => {
    return props.category?.slug === 'real-estate';
});

const isJobsCategory = computed(() => {
    return props.category?.slug === 'jobs';
});

const hideFloatingBackButtonBg = computed(() => {
    const slug = props.category?.slug;
    return slug === 'real-estate' || slug === 'for-sale';
});

/** Offset for fixed CategoryMobileHeader on mobile */
const layoutMainClass = 'pt-12 md:pt-0 bgc-white';

// Page title from database content when available
const pageTitle = computed(() =>
    (props.categoryContent?.title?.trim()) || `${categoryName.value} - Subcategories`
);
</script>

<template>

    <Head :title="pageTitle" />
    <WebLayout
        :mainClass="layoutMainClass"
        :hide-mobile-header="false"
        :hide-search-on-mobile="true"
    >
        <!-- Mobile Category Header - Replaces default header above search bar -->
        <CategoryMobileHeader :category-name="categoryName" :back-href="route('home')" />



        <!-- Mobile Category Navbar - Full width with white bg (breaks out of main padding) -->
        <div class="md:hidden -mx-4 px-4 bg-white">
            <SubcategoryMobileNavbar :current-category-slug="props.category?.slug || ''" />
        </div>

        <div class="container mx-auto md:pt-2">

            <!-- Page Header -->
            <div class="grid grid-cols-1 lg:grid-cols-1 ">
                <!-- Subcategories Section -->
                <SubcategorySection v-if="subcategory_style === 'thumb'" :subcategories="subcategories"
                    :category-name="categoryName"
                    :parent-thumb-image="props.category?.thumb_image ?? null" />
                <SubcategoryCardSection v-else-if="subcategory_style === 'card'" :subcategories="subcategories"
                    :category-name="categoryName" />
                <SubcategoryItemsListSection v-else-if="subcategory_style === 'itemslist'"
                    :subcategories="subcategories" :category-name="categoryName" />

                <PopularLocationList v-if="isJobsCategory" />

                <LocationsSection v-if="isRealEstateCategory " class=" mb-4 md:mb-0 border border-gray-lightest" :padding="true"   />

                <!-- Category content (title + description from content table; default when none) -->
                 <div v-if="!isMobile">
                <CategoryDescription class="lg:mt-6" :title="props.categoryContent?.title"
                    :description="props.categoryContent?.description" :content="props.categoryContent?.content"
                    />
                </div>
                </div>

            <!-- Floating Action Button -->
            <FloatingActionButtons :hide-background="hideFloatingBackButtonBg" />
        </div>

    </WebLayout>
</template>
<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    max-height: 0;
}
</style>
