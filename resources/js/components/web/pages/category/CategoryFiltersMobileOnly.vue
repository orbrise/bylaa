<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import SearchFilters from './SearchFilters.vue';
import NotificationAlertModal from './NotificationAlertModal.vue'

interface CustomFieldOption { id?: number; name: string; }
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
    /** Category for filters (when viewing a category listing) */
    category?: Category | null;
    /** Custom fields for category filters */
    customFields?: CategoryCustomField[];
    /** Car companies for vehicle category filters */
    carCompanies?: CustomFieldOption[];
    /** Initial filter values from current URL */
    initialFilters?: Record<string, unknown>;
}

const { route } = useRoute();
/** 768px: mobile = navigate to filters page, tablet/desktop = modal */
const { isMobile } = useDeviceDetection(768);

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
const viewType = ref<ViewType>('no-image'); // Match desktop default
// Removed dropdownRef as it's no longer needed for click outside detection

const viewOptions = [
    { value: 'with-image', label: 'Image', icon: 'image' }, // Maps to desktop "No images"
    { value: 'no-image', label: 'No Images', icon: 'no image' }, // Maps to desktop "With images"
    { value: 'details', label: 'Simple', icon: 'grid' }, // Maps to desktop "Details"

    // { value: 'no-image', label: 'Simple', icon: 'grid' }, // Maps to desktop "No images"
    // { value: 'with-image', label: 'With Images', icon: 'image' }, // Maps to desktop "With images"
    // { value: 'details', label: 'Detail', icon: 'list' }, // Maps to desktop "Details"
];



const emit = defineEmits<{
    'view-change': [viewType: ViewType];
}>();

const selectView = (type: ViewType) => {
    viewType.value = type;
    showDropdown.value = false;
    emit('view-change', type);
};

function buildFiltersPageUrl(): string {
    const params = new URLSearchParams();
    if (props.categorySlug) params.set('category', props.categorySlug);
    if (props.locationSlug) params.set('location', props.locationSlug);
    const filters = props.initialFilters ?? {};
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
    return query ? `${route('listing.filters')}?${query}` : route('listing.filters');
}

const openFilters = () => {
    if (isMobile.value) {
        router.visit(buildFiltersPageUrl(), { preserveState: false });
    } else {
        showFiltersModal.value = true;
    }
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

/** Build listing URL with filters (for modal apply on tablet/desktop) */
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

// Feature filter buttons state
type FeatureFilter = 'all-uae' | 'price-range' | 'years' | 'make-model';
const activeFeatureFilter = ref<FeatureFilter>('all-uae');

const featureFilterOptions: { value: FeatureFilter; label: string; hasPlus: boolean }[] = [
    { value: 'all-uae', label: 'All UAE', hasPlus: false },
    { value: 'price-range', label: 'Price Range', hasPlus: true },
    { value: 'years', label: 'Years', hasPlus: true },
    { value: 'make-model', label: 'Make/Model', hasPlus: true },
];

const selectFeatureFilter = (value: FeatureFilter) => {
    activeFeatureFilter.value = value;
    // TODO: Emit or integrate with search filters when ready
};

// Emit initial viewType on mount to sync with parent
onMounted(() => {
    emit('view-change', viewType.value);
});

// No need for click outside handler since dropdown is now a row, not floating
</script>

<template>

    <div v-if="isMobile" class=" mb-4 border border-graylightest"> </div>
    <!-- Mobile Only Component - Hidden on md and above -->
    <div class="flex flex-col md:hidden gap-2   ">
        <!-- Top Row: Three Action Buttons -->
        <div class="flex flex-row items-center justify-between gap-2">
            <!-- Set Search Alert Button - Left Side -->
            <button
                @click="openAlertModal"
                class="flex items-center gap-1 px-2 text-xsmall text-pcity bg-white border border-gray-darker rounded-sm hover:bg-gray-50 transition-colors relative justify-center py-2">
                <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.53746 10.95C4.63498 11.1173 4.77525 11.2561 4.94415 11.3526C5.11306 11.4492 5.30466 11.5 5.4997 11.5C5.69473 11.5 5.88633 11.4492 6.05524 11.3526C6.22415 11.2561 6.36441 11.1173 6.46194 10.95M0.645153 7.82933C0.572576 7.90808 0.52468 8.00602 0.507292 8.11122C0.489903 8.21642 0.503772 8.32436 0.54721 8.4219C0.590648 8.51945 0.661784 8.60239 0.751964 8.66065C0.842143 8.7189 0.94748 8.74996 1.05516 8.75004H9.94423C10.0519 8.75007 10.1573 8.71914 10.2475 8.66099C10.3377 8.60285 10.409 8.52 10.4525 8.42252C10.4961 8.32504 10.5101 8.21713 10.4928 8.11192C10.4756 8.0067 10.4278 7.90872 10.3554 7.82988C9.61645 7.07583 8.8331 6.27448 8.8331 3.80001C8.8331 2.9248 8.4819 2.08542 7.85677 1.46655C7.23163 0.847679 6.38377 0.5 5.4997 0.5C4.61562 0.5 3.76776 0.847679 3.14263 1.46655C2.51749 2.08542 2.1663 2.9248 2.1663 3.80001C2.1663 6.27448 1.38239 7.07583 0.645153 7.82933Z" stroke="#737373" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-xsmall">Set search alert</span>
                <span v-if="hasNewAlert"
                    class="absolute -top-1.5 -right-1.5 w-3 h-3 bgc-orange rounded-full border-2 border-white"></span>
            </button>

            <!-- Right Side: Filters and Dropdown Buttons -->
            <div class="flex items-center gap-2">
                <!-- Filters Button -->
                <button @click="openFilters"
                    class="flex items-center gap-2 px-2 text-xsmall text-pcity bg-white border border-gray-darker rounded-sm hover:bg-gray-50 transition-colors justify-center py-2">
                    <svg width="13" height="13" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M19.25 9.537H6.895M2.534 9.537H0.75M2.534 9.537C2.534 8.95883 2.76368 8.40434 3.17251 7.99551C3.58134 7.58668 4.13583 7.357 4.714 7.357C5.29217 7.357 5.84666 7.58668 6.25549 7.99551C6.66432 8.40434 6.894 8.95883 6.894 9.537C6.894 10.1152 6.66432 10.6697 6.25549 11.0785C5.84666 11.4873 5.29217 11.717 4.714 11.717C4.13583 11.717 3.58134 11.4873 3.17251 11.0785C2.76368 10.6697 2.534 10.1152 2.534 9.537ZM19.25 16.144H13.502M13.502 16.144C13.502 16.7223 13.2718 17.2774 12.8628 17.6863C12.4539 18.0953 11.8993 18.325 11.321 18.325C10.7428 18.325 10.1883 18.0943 9.77951 17.6855C9.37068 17.2767 9.141 16.7222 9.141 16.144M13.502 16.144C13.502 15.5657 13.2718 15.0116 12.8628 14.6027C12.4539 14.1937 11.8993 13.964 11.321 13.964C10.7428 13.964 10.1883 14.1937 9.77951 14.6025C9.37068 15.0113 9.141 15.5658 9.141 16.144M9.141 16.144H0.75M19.25 2.93H16.145M11.784 2.93H0.75M11.784 2.93C11.784 2.35183 12.0137 1.79734 12.4225 1.38851C12.8313 0.979678 13.3858 0.75 13.964 0.75C14.2503 0.75 14.5338 0.806387 14.7983 0.915943C15.0627 1.0255 15.3031 1.18608 15.5055 1.38851C15.7079 1.59094 15.8685 1.83126 15.9781 2.09575C16.0876 2.36024 16.144 2.64372 16.144 2.93C16.144 3.21628 16.0876 3.49976 15.9781 3.76425C15.8685 4.02874 15.7079 4.26906 15.5055 4.47149C15.3031 4.67392 15.0627 4.8345 14.7983 4.94406C14.5338 5.05361 14.2503 5.11 13.964 5.11C13.3858 5.11 12.8313 4.88032 12.4225 4.47149C12.0137 4.06266 11.784 3.50817 11.784 2.93Z"
                            stroke="#737373" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" />
                    </svg>
                    <span>Filters</span>
                </button>

                <!-- View Type Button - Purple Background -->
                <button @click.stop="showDropdown = !showDropdown"
                    class="flex items-center cursor-pointer gap-2 px-2 text-xsmall text-white bgc-light-purple border border-transparent rounded-sm hover:opacity-90 transition-colors justify-center py-2">
                    <svg width="16" height="16" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10.75 1.75H18.75M10.75 5.75H15.75M10.75 11.75H18.75M10.75 15.75H15.75M0.75 1.75C0.75 1.48478 0.855357 1.23043 1.04289 1.04289C1.23043 0.855357 1.48478 0.75 1.75 0.75H5.75C6.01522 0.75 6.26957 0.855357 6.45711 1.04289C6.64464 1.23043 6.75 1.48478 6.75 1.75V5.75C6.75 6.01522 6.64464 6.26957 6.45711 6.45711C6.26957 6.64464 6.01522 6.75 5.75 6.75H1.75C1.48478 6.75 1.23043 6.64464 1.04289 6.45711C0.855357 6.26957 0.75 6.01522 0.75 5.75V1.75ZM0.75 11.75C0.75 11.4848 0.855357 11.2304 1.04289 11.0429C1.23043 10.8554 1.48478 10.75 1.75 10.75H5.75C6.01522 10.75 6.26957 10.8554 6.45711 11.0429C6.64464 11.2304 6.75 11.4848 6.75 11.75V15.75C6.75 16.0152 6.64464 16.2696 6.45711 16.4571C6.26957 16.6446 6.01522 16.75 5.75 16.75H1.75C1.48478 16.75 1.23043 16.6446 1.04289 16.4571C0.855357 16.2696 0.75 16.0152 0.75 15.75V11.75Z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="truncate">{{viewOptions.find(opt => opt.value === viewType)?.label || 'Simple'}}</span>
                    <svg class="w-3 h-3 transition-transform shrink-0"
                        :class="{ 'rotate-180': showDropdown }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Bottom Row: View Options (shown when dropdown is open) -->
        <Transition name="dropdown">
            <div v-if="showDropdown" class="flex items-center justify-between gap-2 mt-1">
            <span class="text-xsmall text-pcity">View:</span>
            <div class="flex items-center gap-1">
                <button v-for="option in viewOptions" :key="option.value"
                    @click="selectView(option.value as ViewType)"
                    class="flex items-center gap-2 px-4 py-1 text-xsmall rounded-full transition-colors"
                    :class="viewType === option.value
                        ? 'bgc-light-purple text-white'
                        : 'border border-gray-darker text-pcity bg-white'">
                    <!-- Image Icon -->
                    <svg v-if="option.icon === 'image'" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <!-- Grid Icon (No image) -->
                    <svg v-else-if="option.icon === 'grid'" width="13" height="13" viewBox="0 0 12 11" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 1.1C0 0.808262 0.118526 0.528473 0.329505 0.322183C0.540483 0.115893 0.826631 0 1.125 0L2.625 0C2.92337 0 3.20952 0.115893 3.4205 0.322183C3.63147 0.528473 3.75 0.808262 3.75 1.1V2.56667C3.75 2.8584 3.63147 3.13819 3.4205 3.34448C3.20952 3.55077 2.92337 3.66667 2.625 3.66667H1.125C0.826631 3.66667 0.540483 3.55077 0.329505 3.34448C0.118526 3.13819 0 2.8584 0 2.56667L0 1.1ZM1.125 0.733333C1.02554 0.733333 0.930161 0.771964 0.859835 0.840728C0.789509 0.909491 0.75 1.00275 0.75 1.1V2.56667C0.75 2.66391 0.789509 2.75718 0.859835 2.82594C0.930161 2.8947 1.02554 2.93333 1.125 2.93333H2.625C2.72446 2.93333 2.81984 2.8947 2.89016 2.82594C2.96049 2.75718 3 2.66391 3 2.56667V1.1C3 1.00275 2.96049 0.909491 2.89016 0.840728C2.81984 0.771964 2.72446 0.733333 2.625 0.733333H1.125ZM0 5.86667C0 5.47768 0.158035 5.10463 0.43934 4.82958C0.720644 4.55452 1.10218 4.4 1.5 4.4H10.5C10.8978 4.4 11.2794 4.55452 11.5607 4.82958C11.842 5.10463 12 5.47768 12 5.86667V9.53333C12 9.92232 11.842 10.2954 11.5607 10.5704C11.2794 10.8455 10.8978 11 10.5 11H1.5C1.10218 11 0.720644 10.8455 0.43934 10.5704C0.158035 10.2954 0 9.92232 0 9.53333V5.86667ZM0.75 8.06667V9.53333C0.75 9.72783 0.829018 9.91435 0.96967 10.0519C1.11032 10.1894 1.30109 10.2667 1.5 10.2667H10.5C10.6989 10.2667 10.8897 10.1894 11.0303 10.0519C11.171 9.91435 11.25 9.72783 11.25 9.53333V8.06667H0.75ZM11.25 7.33333V5.86667C11.25 5.67217 11.171 5.48565 11.0303 5.34812C10.8897 5.2106 10.6989 5.13333 10.5 5.13333H1.5C1.30109 5.13333 1.11032 5.2106 0.96967 5.34812C0.829018 5.48565 0.75 5.67217 0.75 5.86667V7.33333H11.25ZM1.5 6.23333C1.5 6.13609 1.53951 6.04282 1.60984 5.97406C1.68016 5.9053 1.77554 5.86667 1.875 5.86667H8.625C8.72446 5.86667 8.81984 5.9053 8.89017 5.97406C8.96049 6.04282 9 6.13609 9 6.23333C9 6.33058 8.96049 6.42384 8.89017 6.49261C8.81984 6.56137 8.72446 6.6 8.625 6.6H1.875C1.77554 6.6 1.68016 6.56137 1.60984 6.49261C1.53951 6.42384 1.5 6.33058 1.5 6.23333ZM1.5 9.16667C1.5 9.06942 1.53951 8.97616 1.60984 8.90739C1.68016 8.83863 1.77554 8.8 1.875 8.8H6.375C6.47446 8.8 6.56984 8.83863 6.64017 8.90739C6.71049 8.97616 6.75 9.06942 6.75 9.16667C6.75 9.26391 6.71049 9.35718 6.64017 9.42594C6.56984 9.4947 6.47446 9.53333 6.375 9.53333H1.875C1.77554 9.53333 1.68016 9.4947 1.60984 9.42594C1.53951 9.35718 1.5 9.26391 1.5 9.16667Z"
                            fill="currentColor" />
                    </svg>
                    <!-- List Icon (Simple) -->
                    <svg v-else width="11" height="11" viewBox="0 0 11 11" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 11V10.3125H7.12662V11H0ZM0 8.6735V7.986H11V8.6735H0ZM1.111 6.34631C0.794292 6.34631 0.530062 6.24021 0.318312 6.028C0.106562 5.81579 0.000458333 5.55179 0 5.236V1.111C0 0.794292 0.106104 0.530062 0.318312 0.318312C0.530521 0.106562 0.79475 0.000458333 1.111 0H9.88969C10.2059 0 10.4702 0.106104 10.6824 0.318312C10.8946 0.530521 11.0005 0.79475 11 1.111V5.236C11 5.55225 10.8941 5.81625 10.6824 6.028C10.4706 6.23975 10.2064 6.34585 9.88969 6.34631H1.111ZM1.111 5.65881H9.88969C10.013 5.65881 10.1143 5.61917 10.1936 5.53987C10.2729 5.46058 10.3125 5.35929 10.3125 5.236V1.111C10.3125 0.98725 10.2729 0.885729 10.1936 0.806437C10.1143 0.727146 10.0127 0.6875 9.889 0.6875H1.111C0.98725 0.6875 0.885729 0.727146 0.806437 0.806437C0.727146 0.885729 0.6875 0.98725 0.6875 1.111V5.236C0.6875 5.35929 0.727146 5.46058 0.806437 5.53987C0.885729 5.61917 0.98725 5.65881 1.111 5.65881Z"
                            fill="currentColor" />
                    </svg>
                    <span>{{ option.label }}</span>
                </button>
            </div>
            </div>
        </Transition>

        <!-- Filter Buttons -->
        <div v-if="isMobile" class=" mt-2 mb-2 flex  items-center justify-between ">
            <button
                v-for="opt in featureFilterOptions"
                :key="opt.value"
                @click="selectFeatureFilter(opt.value)"
                class="flex items-center  gap-1 px-2 py-2 text-xsmall  rounded-full border transition-colors"
                :class="activeFeatureFilter === opt.value
                    ? 'bg-blue-50 text-blue border-none'
                    : 'bg-blue-50 text-blue border-none hover:bg-gray-50'"
            >
                <!-- Plus icon for unselected filter options -->
                <svg
                    v-if="opt.hasPlus"
                    width="10"
                    height="10"
                    viewBox="0 0 12 12"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    class="shrink-0"
                >
                    <path d="M6 3v6M3 6h6" />
                </svg>
                <span>{{ opt.label }}</span>
            </button>
        </div>
    </div>

    <!-- Separator -->
    <div v-if="isMobile" class=" my-3 border border-graylightest"> </div>

    <!-- Search Filters Modal (tablet/desktop only; mobile navigates to full page) -->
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

<style scoped>
.dropdown-enter-active,
.dropdown-leave-active {
    transition: opacity 0.3s ease, transform 0.3s ease, max-height 0.3s ease-in-out;
    overflow: hidden;
}
.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-8px);
    max-height: 0;
}
.dropdown-enter-to,
.dropdown-leave-from {
    opacity: 1;
    transform: translateY(0);
    max-height: 80px;
}
</style>

