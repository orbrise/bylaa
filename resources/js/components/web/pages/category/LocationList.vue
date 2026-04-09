<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { fetchLocationsTree } from '@/api/locationsSection';
import type { LocationTreeState, LocationTreeCity } from '@/api/locationsSection';
import PageLoader from '@/components/web/general/PageLoader.vue';

const { route } = useRoute();

interface Props {
    currentCategorySlug?: string;
    /** When set, this location is selected (e.g. on category+location or location-only page). */
    currentLocationSlug?: string;
}

const props = withDefaults(defineProps<Props>(), {
    currentCategorySlug: undefined,
    currentLocationSlug: undefined,
});

/** Whether this location slug is the currently selected one. */
const isLocationActive = (slug: string): boolean => {
    if (!props.currentLocationSlug) return false;
    return props.currentLocationSlug === slug;
};

/** Location link: when on a category page, use category+location URL; otherwise single slug. */
const locationHref = (locationSlug: string): string => {
    if (props.currentCategorySlug) {
        return route('listing.category-location', { categorySlug: props.currentCategorySlug, locationSlug });
    }
    return route('listing', { slug: locationSlug });
};

interface LocationItem {
    id: number;
    name: string;
    slug: string;
}

const page = usePage();

const sharedLocationTree = page.props.webLocations.locationTree;
const locationTree = ref<LocationTreeState[]>(
    Array.isArray(sharedLocationTree) ? sharedLocationTree : [],
);
const loading = ref(locationTree.value.length === 0);
const error = ref(false);

const expandedStates = ref<Set<number>>(new Set());
const expandedCities = ref<Set<number>>(new Set());

/** How many cities to show per expanded state (increment by paging). */
const CITIES_PAGE_SIZE = 10;
/** stateId → max cities to list (default: first page only). */
const cityListLimitByState = ref<Record<number, number>>({});

function cityLimit(stateId: number): number {
    return cityListLimitByState.value[stateId] ?? CITIES_PAGE_SIZE;
}

function citiesToShow(state: LocationTreeState): LocationTreeCity[] {
    const cities = state.cities ?? [];
    const n = Math.min(cityLimit(state.id), cities.length);
    return cities.slice(0, n);
}

function showMoreCities(stateId: number, totalCities: number) {
    const cur = cityListLimitByState.value[stateId] ?? CITIES_PAGE_SIZE;
    const next = Math.min(cur + CITIES_PAGE_SIZE, totalCities);
    cityListLimitByState.value = { ...cityListLimitByState.value, [stateId]: next };
}

const toggleState = (stateId: number) => {
    if (expandedStates.value.has(stateId)) {
        expandedStates.value.delete(stateId);
        expandedCities.value = new Set([...expandedCities.value].filter((cid) => {
            const state = locationTree.value.find((s) => s.id === stateId);
            return state && !state.cities.some((c) => c.id === cid);
        }));
    } else {
        expandedStates.value.add(stateId);
    }
    expandedStates.value = new Set(expandedStates.value);
    expandedCities.value = new Set(expandedCities.value);
};

const toggleCity = (cityId: number) => {
    if (expandedCities.value.has(cityId)) {
        expandedCities.value.delete(cityId);
    } else {
        expandedCities.value.add(cityId);
    }
    expandedCities.value = new Set(expandedCities.value);
};

onMounted(async () => {
    if (locationTree.value.length > 0) {
        return;
    }
    try {
        loading.value = true;
        error.value = false;
        locationTree.value = await fetchLocationsTree();
    } catch {
        error.value = true;
        locationTree.value = [];
    } finally {
        loading.value = false;
    }
});

/** Expand state/city that contains the current location so the selected node is visible. */
function expandActiveLocation() {
    const slug = props.currentLocationSlug;
    if (!slug || locationTree.value.length === 0) return;
    locationTree.value.forEach((state) => {
        if (state.slug === slug) {
            expandedStates.value.add(state.id);
        }
        state.cities?.forEach((city) => {
            if (city.slug === slug) {
                expandedStates.value.add(state.id);
                expandedCities.value.add(city.id);
            }
            city.areas?.forEach((area) => {
                if (area.slug === slug) {
                    expandedStates.value.add(state.id);
                    expandedCities.value.add(city.id);
                }
            });
        });
    });
    expandedStates.value = new Set(expandedStates.value);
    expandedCities.value = new Set(expandedCities.value);
}

watch(
    () => [locationTree.value.length, loading.value, props.currentLocationSlug] as const,
    ([len, isLoading, slug]) => {
        if (len > 0 && !isLoading && slug) expandActiveLocation();
    },
    { immediate: true }
);

const showTree = () => locationTree.value.length > 0;

const fallbackLocations = () => {
    const web = page.props.webLocations as { topStates?: LocationItem[]; topCities?: LocationItem[] } | undefined;
    const states = web?.topStates ?? [];
    const cities = web?.topCities ?? [];
    if (states.length > 0) return states;
    return cities;
};
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px]">
        <!-- Header -->
        <div class="p-2 border-b border-gray-200">
            <div class="flex items-center space-x-2">
                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12.5" cy="12.5" r="12.5" fill="#237CCA" />
                    <g transform="translate(6.15 5.25)">
                        <path
                            d="M6.35 8.45C7.5098 8.45 8.45 7.5098 8.45 6.35C8.45 5.1902 7.5098 4.25 6.35 4.25C5.1902 4.25 4.25 5.1902 4.25 6.35C4.25 7.5098 5.1902 8.45 6.35 8.45Z"
                            stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M6.35 0.75C4.86479 0.75 3.44041 1.34 2.3902 2.3902C1.34 3.44041 0.75 4.86479 0.75 6.35C0.75 7.6744 1.0314 8.541 1.8 9.5L6.35 14.75L10.9 9.5C11.6686 8.541 11.95 7.6744 11.95 6.35C11.95 4.86479 11.36 3.44041 10.3098 2.3902C9.25959 1.34 7.83521 0.75 6.35 0.75Z"
                            stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                </svg>
                <h2 class="text-normal xxl:text-large text-black-light">Choose Location</h2>
            </div>
        </div>

        <!-- Loading -->
        <div v-if="loading" class="flex flex-1 min-h-0 w-full items-center justify-center ">
            <PageLoader />
        </div>

        <!-- Error -->
        <div v-else-if="error" class="px-4 py-6 text-center text-small xxl:text-normal text-red-600">
            Failed to load locations.
        </div>

        <!-- Location tree: State → City → City areas (loaded via API) -->
        <div v-else-if="showTree()" class="">
            <div v-for="state in locationTree" :key="state.id" class="  border-b border-gray-100 last:border-b-0">
                <!-- State row -->
                <div class="flex items-center">
                    <!-- <button
                        v-if="state.cities && state.cities.length > 0"
                        type="button"
                        class="shrink-0 p-1 text-gray-500 hover:text-gray-700"
                        :aria-expanded="expandedStates.has(state.id)"
                        @click="toggleState(state.id)"
                    >
                        <svg
                            class="h-4 w-4 transition-transform"
                            :class="{ 'rotate-90': expandedStates.has(state.id) }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <span v-else class="w-6 shrink-0" /> -->
                    <Link
                        :href="locationHref(state.slug)"
                        class=" w-full flex items-center gap-2 px-3 py-1.5 pl-12 text-small xxl:text-nlarge  "
                        :class="isLocationActive(state.slug) ? '  border-t border-b border-gray-lightest  text-orange pl-10' : 'text-black-light'"
                    >
                        <svg v-if="isLocationActive(state.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                    <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                    </svg>
                        {{ state.name }}
                    </Link>
                </div>

                <!-- Cities under state: inner scroll, scrollbar hidden (wheel / touch still scroll). -->
                <div v-if="state.cities && state.cities.length > 0 && expandedStates.has(state.id)" class=" border-l border-gray-200 ">
                    <div
                        class="max-h-50 overflow-y-auto overflow-x-hidden overscroll-y-contain  [-webkit-overflow-scrolling:touch]"
                    >
                    <div v-for="city in citiesToShow(state)" :key="city.id" class="py-0.5">
                        <div class="flex items-center">
                            <!-- <button
                                v-if="city.areas && city.areas.length > 0"
                                type="button"
                                class="shrink-0 p-1 text-gray-400 hover:text-gray-600"
                                :aria-expanded="expandedCities.has(city.id)"
                                @click="toggleCity(city.id)"
                            >
                                <svg
                                    class="h-3.5 w-3.5 transition-transform"
                                    :class="{ 'rotate-90': expandedCities.has(city.id) }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <span v-else class="w-5 shrink-0" /> -->
                            <Link
                                :href="locationHref(city.slug)"
                                class=" w-full flex items-center gap-2 px-2 py-1  text-small xxl:text-normal  "
                                :class="isLocationActive(city.slug) ? ' pl-12 border-t border-b border-gray-lightest   text-orange' : '  pl-16 text-black-light'"
                            >
                            <svg v-if="isLocationActive(city.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                    <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                    </svg>
                                {{ city.name }}
                            </Link>
                        </div>
                        <!-- City areas -->
                        <div v-if="city.areas && city.areas.length > 0 && expandedCities.has(city.id)" class="ml-4 border-l border-gray-100 pl-1">
                            <Link
                                v-for="area in city.areas"
                                :key="area.id"
                                :href="locationHref(area.slug)"
                                class=" w-full flex items-center gap-2 px-2 py-1 text-xsmall xxl:text-nsmall hover:text-orange"
                                :class="isLocationActive(area.slug) ? ' pl-12 border-t border-b border-gray-lightest  text-orange' : 'text-black-light pl-16'"
                            >
                            <svg v-if="isLocationActive(area.slug)" width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                    <path d="M0 12L4.10448 6L0 0H2.01119L6.11567 6L2.01119 12H0ZM4.88433 12L8.98881 6L4.88433 0H6.89552L11 6L6.89552 12H4.88433Z" fill="#FF7262"/>
                    </svg>
                                {{ area.name }}
                            </Link>
                        </div>
                    </div>
                    <div
                        v-if="state.cities.length > CITIES_PAGE_SIZE"
                        class=" text-center pb-2  shrink-0"
                    >
                        <button
                            type="button"
                            class="text-xsmall text-black-light hover:text-orange underline-offset-2 hover:underline disabled:opacity-40 disabled:no-underline disabled:cursor-not-allowed disabled:hover:text-gray-500"
                            :disabled="cityLimit(state.id) >= state.cities.length"
                            @click="showMoreCities(state.id, state.cities.length)"
                        >
                            Show more
                        </button>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fallback: flat list from shared props when tree is empty -->
        <div v-else class="py-1">
            <Link
                v-for="loc in fallbackLocations()"
                :key="'loc-' + loc.id"
                :href="locationHref(loc.slug)"
                class="block px-4 py-1 text-small xxl:text-normal "
                :class="isLocationActive(loc.slug) ? 'bg-gray-50 border-l-2 border-orange text-orange ' : 'text-black-light'"
            >
                {{ loc.name }}
            </Link>
            <p v-if="fallbackLocations().length === 0" class="px-4 py-6 text-center text-small xxl:text-normal text-gray-500">
                No locations available.
            </p>
        </div>
    </div>
</template>
