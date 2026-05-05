<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import SearchFilters from '@/components/web/pages/category/SearchFilters.vue';
import { router } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface CustomFieldOption {
    id?: number;
    name: string;
}
interface CategoryCustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    select_option_style?: 'list' | 'block' | null;
    options?: string[] | CustomFieldOption[];
    is_required?: boolean;
    help_text?: string;
}
interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    category?: Category | null;
    categorySlugForUrl?: string | null;
    locationSlugForUrl?: string | null;
    categoryCustomFields?: CategoryCustomField[];
    carCompanies?: CustomFieldOption[];
    initialFilters?: Record<string, unknown>;
}

const props = withDefaults(defineProps<Props>(), {
    category: null,
    categorySlugForUrl: null,
    locationSlugForUrl: null,
    categoryCustomFields: () => [],
    carCompanies: () => [],
    initialFilters: () => ({}),
});

const { route } = useRoute();

function listingBasePath(catSlug: string, locSlug: string): string {
    if (catSlug && locSlug) {
        return route('listing.category-location', { categorySlug: catSlug, locationSlug: locSlug });
    }
    if (catSlug || locSlug) {
        return route('listing', { slug: catSlug || locSlug });
    }
    return route('categoryListing');
}

function buildListingUrl(filters: Record<string, unknown>): string {
    const catSlug = props.categorySlugForUrl ?? '';
    const locSlug = props.locationSlugForUrl ?? '';
    const path = listingBasePath(catSlug, locSlug);
    const params = new URLSearchParams();
    if (filters.price_min !== undefined && filters.price_min !== '' && filters.price_min !== null) {
        params.set('price_min', String(filters.price_min));
    }
    if (filters.price_max !== undefined && filters.price_max !== '' && filters.price_max !== null) {
        params.set('price_max', String(filters.price_max));
    }
    if (filters.with_picture === true) {
        params.set('with_picture', '1');
    }
    for (const [key, value] of Object.entries(filters)) {
        if (key === 'price_min' || key === 'price_max' || key === 'with_picture') continue;
        if (value !== undefined && value !== '' && value !== null && value !== 'all') {
            params.set(key, String(value));
        }
    }
    const query = params.toString();
    return query ? `${path}?${query}` : path;
}

function handleApplyFilters(filters: Record<string, unknown>) {
    const url = buildListingUrl(filters);
    router.visit(url, { preserveState: false });
}
</script>

<template>
    <Head title="Filters - Bylaa" />
    <WebLayout :show-search="false">
        <SearchFilters
            standalone
            :category="category"
            :custom-fields="categoryCustomFields"
            :car-companies="carCompanies"
            :initial-filters="initialFilters"
            @apply="handleApplyFilters"
        />
    </WebLayout>
</template>
