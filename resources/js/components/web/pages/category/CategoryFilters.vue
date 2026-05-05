<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import SearchFilters from './SearchFilters.vue';
import NotificationAlertModal from './NotificationAlertModal.vue';

const { route } = useRoute();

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
interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    resultsCount?: number;
    /** Category name for the alert modal (from AdsList page) */
    categoryName?: string;
    /** Location name for the alert modal when on category+location or location page */
    locationName?: string | null;
    /** Category slug for saving alert (optional when on category or category+location page) */
    categorySlug?: string;
    /** Location slug for saving alert (optional when on location or category+location page) */
    locationSlug?: string;
    /** User has active premium subscription (instant alerts + hide upgrade box) */
    isPremium?: boolean;
    /** Category (for filter modal: custom fields + URL) */
    category?: Category | null;
    /** Custom fields for the category (for filter modal) */
    customFields?: CategoryCustomField[];
    /** Car companies for vehicle category make dropdown */
    carCompanies?: CustomFieldOption[];
    /** Current filter values from URL (for pre-filling filter modal) */
    initialFilters?: Record<string, unknown>;
}

const props = withDefaults(defineProps<Props>(), {
    resultsCount: 0,
    categoryName: 'All Categories',
    locationName: null,
    categorySlug: undefined,
    locationSlug: undefined,
    isPremium: false,
    category: null,
    customFields: () => [],
    carCompanies: () => [],
    initialFilters: () => ({}),
});

const showAlertModal = ref(false);

const openAlertModal = () => {
    showAlertModal.value = true;
};

export type ViewType = 'no-image' | 'with-image' | 'details';

const showFiltersModal = ref(false);
const hasNewAlert = ref(true);
const showDropdown = ref(false);
const viewType = ref<ViewType>('no-image');
const dropdownRef = ref<HTMLElement | null>(null);

const viewOptions = [
    { value: 'no-image', label: 'No images' },
    { value: 'with-image', label: 'With images' },
    { value: 'details', label: 'Details' },
];

const emit = defineEmits<{
    'view-change': [viewType: ViewType];
}>();

const selectView = (type: ViewType) => {
    viewType.value = type;
    showDropdown.value = false;
    emit('view-change', type);
};

// Emit initial viewType on mount to sync with parent (same as mobile)
onMounted(() => {
    emit('view-change', viewType.value);
});

const openFilters = () => {
    showFiltersModal.value = true;
};

function listingBasePath(catSlug: string, locSlug: string): string {
    if (catSlug && locSlug) {
        return route('listing.category-location', { categorySlug: catSlug, locationSlug: locSlug });
    }
    if (catSlug || locSlug) {
        return route('listing', { slug: catSlug || locSlug });
    }
    return route('categoryListing');
}

/** Build listing URL with optional query params. Uses category slug and/or location slug from page. */
function buildListingUrl(filters: Record<string, unknown>): string {
    const catSlug = props.categorySlug ?? '';
    const locSlug = props.locationSlug ?? '';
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
    showFiltersModal.value = false;
    const url = buildListingUrl(filters);
    router.visit(url, { preserveState: false });
}

const handleClickOutside = (event: MouseEvent) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target as Node)) {
        showDropdown.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div class="hidden md:flex flex-col md:flex-row justify-evenly items-center gap-y-2">
        <!-- Left Side: Alert Button and Results -->
        <div
            class="flex flex-row-reverse md:flex-row lg:flex-row   items-center w-full justify-between md:justify-start lg:justify-start gap-1">
            <!-- Set Search Alert Button -->
            <button
                @click="openAlertModal"
                class="flex items-center gap-1 px-3 text-small text-blue bg-white border border-primary-blue rounded-lg md:rounded-md transition-colors relative  justify-center md:justify-start py-2">
                <svg width="15" height="17" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6.22222 17.1905H9.77778C9.77778 18.1857 8.97778 19 8 19C7.02222 19 6.22222 18.1857 6.22222 17.1905ZM16 15.381V16.2857H0V15.381L1.77778 13.5714V8.14286C1.77778 5.3381 3.55556 2.89524 6.22222 2.08095V1.80952C6.22222 0.814286 7.02222 0 8 0C8.97778 0 9.77778 0.814286 9.77778 1.80952V2.08095C12.4444 2.89524 14.2222 5.3381 14.2222 8.14286V13.5714L16 15.381ZM12.4444 8.14286C12.4444 5.60952 10.4889 3.61905 8 3.61905C5.51111 3.61905 3.55556 5.60952 3.55556 8.14286V14.4762H12.4444V8.14286Z"
                        fill="#237CCA" />
                </svg>

                <span class="text-small xxl:text-normal lg:hidden xl:inline ">Set search alert</span>
                <span class=" md:hidden lg:inline xl:hidden">Alert</span>
                <span v-if="hasNewAlert"
                    class="absolute -top-2 -right-2 w-4 h-4 bgc-orange rounded-full border-2 border-white"></span>
            </button>

            <!-- Results Count -->
            <div
                class="text-gray-dark px-3 sm:px-4 py-2 gap-1 text-center md:text-left flex items-center justify-center md:justify-start ">
                <span class=" text-gray-dark  text-small xxl:text-normal">{{ props.resultsCount }}</span> Results
            </div>
        </div>

        <!-- Right Side: Filters and Detailed Buttons -->
        <div class="flex flex-row items-center w-full justify-between md:justify-end lg:justify-end gap-3 ">
            <!-- Filters Button -->
            <button @click="openFilters"
                class="flex items-center gap-2 px-3 text-small xxl:text-normal text-blue bg-white border border-primary-blue rounded-lg md:rounded-md  transition-colors justify-center md:justify-start py-2">
                <svg width="15" height="15" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M19.25 9.537H6.895M2.534 9.537H0.75M2.534 9.537C2.534 8.95883 2.76368 8.40434 3.17251 7.99551C3.58134 7.58668 4.13583 7.357 4.714 7.357C5.29217 7.357 5.84666 7.58668 6.25549 7.99551C6.66432 8.40434 6.894 8.95883 6.894 9.537C6.894 10.1152 6.66432 10.6697 6.25549 11.0785C5.84666 11.4873 5.29217 11.717 4.714 11.717C4.13583 11.717 3.58134 11.4873 3.17251 11.0785C2.76368 10.6697 2.534 10.1152 2.534 9.537ZM19.25 16.144H13.502M13.502 16.144C13.502 16.7223 13.2718 17.2774 12.8628 17.6863C12.4539 18.0953 11.8993 18.325 11.321 18.325C10.7428 18.325 10.1883 18.0943 9.77951 17.6855C9.37068 17.2767 9.141 16.7222 9.141 16.144M13.502 16.144C13.502 15.5657 13.2718 15.0116 12.8628 14.6027C12.4539 14.1937 11.8993 13.964 11.321 13.964C10.7428 13.964 10.1883 14.1937 9.77951 14.6025C9.37068 15.0113 9.141 15.5658 9.141 16.144M9.141 16.144H0.75M19.25 2.93H16.145M11.784 2.93H0.75M11.784 2.93C11.784 2.35183 12.0137 1.79734 12.4225 1.38851C12.8313 0.979678 13.3858 0.75 13.964 0.75C14.2503 0.75 14.5338 0.806387 14.7983 0.915943C15.0627 1.0255 15.3031 1.18608 15.5055 1.38851C15.7079 1.59094 15.8685 1.83126 15.9781 2.09575C16.0876 2.36024 16.144 2.64372 16.144 2.93C16.144 3.21628 16.0876 3.49976 15.9781 3.76425C15.8685 4.02874 15.7079 4.26906 15.5055 4.47149C15.3031 4.67392 15.0627 4.8345 14.7983 4.94406C14.5338 5.05361 14.2503 5.11 13.964 5.11C13.3858 5.11 12.8313 4.88032 12.4225 4.47149C12.0137 4.06266 11.784 3.50817 11.784 2.93Z"
                        stroke="#237CCA" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" />
                </svg>

                <span class=" xl:inline">Filters</span>
            </button>

            <!-- View Type Dropdown -->
            <div ref="dropdownRef" class="relative  md:w-auto">
                <button @click.stop="showDropdown = !showDropdown"
                    class="flex items-center cursor-pointer gap-2 px-3   text-small xxl:text-normal text-blue bg-white border border-primary-blue rounded-lg md:rounded-md  transition-colors justify-center md:justify-start py-2">
                    <svg width="18" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10.75 1.75H18.75M10.75 5.75H15.75M10.75 11.75H18.75M10.75 15.75H15.75M0.75 1.75C0.75 1.48478 0.855357 1.23043 1.04289 1.04289C1.23043 0.855357 1.48478 0.75 1.75 0.75H5.75C6.01522 0.75 6.26957 0.855357 6.45711 1.04289C6.64464 1.23043 6.75 1.48478 6.75 1.75V5.75C6.75 6.01522 6.64464 6.26957 6.45711 6.45711C6.26957 6.64464 6.01522 6.75 5.75 6.75H1.75C1.48478 6.75 1.23043 6.64464 1.04289 6.45711C0.855357 6.26957 0.75 6.01522 0.75 5.75V1.75ZM0.75 11.75C0.75 11.4848 0.855357 11.2304 1.04289 11.0429C1.23043 10.8554 1.48478 10.75 1.75 10.75H5.75C6.01522 10.75 6.26957 10.8554 6.45711 11.0429C6.64464 11.2304 6.75 11.4848 6.75 11.75V15.75C6.75 16.0152 6.64464 16.2696 6.45711 16.4571C6.26957 16.6446 6.01522 16.75 5.75 16.75H1.75C1.48478 16.75 1.23043 16.6446 1.04289 16.4571C0.855357 16.2696 0.75 16.0152 0.75 15.75V11.75Z"
                            stroke="#237CCA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <span class="truncate lg:hidden xl:inline">{{viewOptions.find(opt => opt.value === viewType)?.label
                        || 'With images'}}</span>
                    <svg class="w-3 sm:w-4 h-3 sm:h-4 transition-transform flex-shrink-0"
                        :class="{ 'rotate-180': showDropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div v-if="showDropdown"
                    class="absolute right-0 sm:right-0 left-0 sm:left-auto mt-2 w-full sm:w-48 bg-white border border-gray-300 rounded-lg shadow-lg z-10"
                    @click.stop>
                    <div class="py-1">
                        <button v-for="option in viewOptions" :key="option.value"
                            @click="selectView(option.value as ViewType)"
                            class="cursor-pointer w-full text-left px-4 py-2 text-xsmall sm:text-small xxl:text-normal text-gray-light hover:bg-gray-100 transition-colors flex items-center gap-2"
                            :class="{ 'bg-gray-100 font-medium': viewType === option.value }">
                            <svg v-if="viewType === option.value" class="w-3 sm:w-4 h-3 sm:h-4 text-blue flex-shrink-0"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            <span :class="{ 'ml-6': viewType !== option.value }" class="truncate">{{ option.label
                            }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Filters Modal -->
    <SearchFilters
        v-model="showFiltersModal"
        :category="category"
        :custom-fields="customFields"
        :car-companies="carCompanies"
        :initial-filters="initialFilters"
        @apply="handleApplyFilters"
    />

    <!-- Set search alert modal -->
    <NotificationAlertModal
        v-model="showAlertModal"
        :category-name="categoryName"
        :location-name="locationName"
        :category-slug="categorySlug"
        :location-slug="locationSlug"
        :is-premium="isPremium"
    />
</template>
