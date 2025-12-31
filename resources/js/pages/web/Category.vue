<script setup lang="ts">
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import EmiratesSection from '@/components/web/general/EmiratesSection.vue';
import InfoSection from '@/components/web/pages/home/InfoSection.vue';
import LocationsSection from '@/components/web/general/LocationsSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import SubcategorySection from '@/components/web/pages/subcategory/SubcategorySection.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
}

interface Props {
    category?: {
        id: number;
        name: string;
        slug: string;
        description?: string | null;
    };
    subcategories?: Subcategory[];
}

const props = withDefaults(defineProps<Props>(), {
    category: undefined,
    subcategories: () => [],
});

const { route } = useRoute();

const categoryName = computed(() => {
    return props.category?.name || 'Category';
});
</script>

<template>
    <Head :title="`${categoryName} - Subcategories`" />
    <WebLayout>
        <!-- Sell/Rent Home Section - Right after search bar -->

        <div class="container mx-auto px-8 py-8">
           
            <!-- Page Header -->
          
            <div class="grid grid-cols-12 lg:grid-cols-1 gap-8">
                <!-- LEFT PANEL -->
                    <!-- Subcategories Section -->
                    <SubcategorySection
                        :subcategories="subcategories"
                        :category-name="categoryName"
                    />
                    <LocationsSection />

              
            </div>

            <!-- INFO SECTION -->
            <InfoSection />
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

