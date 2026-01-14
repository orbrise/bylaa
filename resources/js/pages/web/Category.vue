<script setup lang="ts">
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import FloatingActionButtons from '@/components/web/pages/ad/FloatingActionButtons.vue';
import InfoSection from '@/components/web/pages/home/InfoSection.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import PopularLocationList from '@/components/web/general/PopularLocationList.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import SubcategorySection from '@/components/web/pages/subcategory/SubcategorySection.vue';
import SubcategoryCardSection from '@/components/web/pages/subcategory/SubcategoryCardSection.vue';
import SubcategoryItemsListSection from '@/components/web/pages/subcategory/SubcategoryItemsListSection.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';
import LocationList from '@/components/web/general/LocationList.vue';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
    children?: Subcategory[];
}

interface Location {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    category?: {
        id: number;
        name: string;
        slug: string;
        description?: string | null;
        color?: string | null;
    };
    subcategories?: Subcategory[];
    subcategory_style?: 'thumb' | 'card' | 'itemslist';
    popularLocations?: Location[];
}

const props = withDefaults(defineProps<Props>(), {
    category: undefined,
    subcategories: () => [],
    subcategory_style: () => 'thumb',
    popularLocations: () => [],
});

const { route } = useRoute();

const categoryName = computed(() => {
    return props.category?.name || 'Category';
});

const categoryColor = computed(() => {
    return props.category?.color || '#1ABCFE';
});

const layoutMainClass = computed(() => {
    return props.subcategory_style === 'card' ? 'bgc-main' : 'bgc-white';
});

const isRealEstateCategory = computed(() => {
    return props.category?.slug === 'real-estate';
});

const isJobsCategory = computed(() => {
    return props.category?.slug === 'jobs';
});
</script>

<template>
    <Head :title="`${categoryName} - Subcategories`" />
    <WebLayout :mainClass="layoutMainClass">
        <div class="container mx-auto py-2">

            <!-- Page Header -->
            <div class="grid grid-cols-1 lg:grid-cols-1 ">
                <!-- Category Header -->
                <div v-if="subcategory_style === 'itemslist'"  class="mt-2 bg-white border border-gray-normal px-4 py-2">
                    <div class="flex items-center gap-4">

                        <div>
                            <h1 class="text-large font-medium text-black-light">
                                {{ categoryName }}
                            </h1>
                            <p v-if="props.category?.description" class="text-gray-600 mt-2">
                                {{ props.category.description }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Subcategories Section -->
                <SubcategorySection v-if="subcategory_style === 'thumb'"
                    :subcategories="subcategories"
                    :category-name="categoryName"
                />
                <SubcategoryCardSection v-else-if="subcategory_style === 'card'"
                :subcategories="subcategories"
                :category-name="categoryName"
            />
            <SubcategoryItemsListSection v-else-if="subcategory_style === 'itemslist'"
                :subcategories="subcategories"
                :category-name="categoryName"
            />

                <PopularLocationList
                    v-if="isJobsCategory"
                    :locations="popularLocations"
                    :padding="false"
                />
                <LocationsSection v-if="isRealEstateCategory" :padding="true" />
            </div>

            <!-- Floating Action Button -->
            <FloatingActionButtons />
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

