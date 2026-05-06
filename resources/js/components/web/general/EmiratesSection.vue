<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useRoute } from '@/composables/useRoute';
import type { LocationItem } from '@/api/locationsSection';
import PageLoader from '@/components/web/general/PageLoader.vue';
const { route } = useRoute();
const page = usePage();

/* -------------------- PROPS -------------------- */
interface Props {
    initialShowCount?: number;
    padding?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    initialShowCount: 12,
    padding: true,
});

const INCREMENT = 12;

/* -------------------- STATE -------------------- */
// Use Inertia-shared data only to avoid a follow-up XHR on home.
const sharedFromPage = (): LocationItem[] => {
    const pageProps = page.props as Record<string, unknown>;
    const ls = pageProps.locationsSection as { otherPopularLocations?: LocationItem[] } | undefined;
    if (ls?.otherPopularLocations && Array.isArray(ls.otherPopularLocations) && ls.otherPopularLocations.length > 0) {
        return ls.otherPopularLocations;
    }
    const wl = pageProps.webLocations as { topCities?: LocationItem[] } | undefined;
    if (wl?.topCities && Array.isArray(wl.topCities) && wl.topCities.length > 0) {
        return wl.topCities;
    }
    return [];
};

const initialShared = sharedFromPage();
const emirates = ref<LocationItem[]>(initialShared);
const loading = ref(false);
const visibleCount = ref(props.initialShowCount);

const emirateHref = (item: LocationItem) =>
    route('listing', { slug: item.slug || item.name.toLowerCase().replace(/\s+/g, '-') });

/* -------------------- COMPUTED -------------------- */
const visibleEmirates = computed(() => emirates.value.slice(0, visibleCount.value));
const hasMore = computed(() => emirates.value.length > visibleCount.value);

const loadMore = () => {
    visibleCount.value = Math.min(visibleCount.value + INCREMENT, emirates.value.length);
};
</script>

<template>
    <div class=" mt-2 rounded-lg bg-white py-4" :class="{ 'px-4': padding } ">
        <h2 class="pb-2 text-normal xxl:text-large  font-medium text-bgc-nav ">Top Areas</h2>
        <hr class="mb-4 text-gray-200" />

        <div v-if="loading" class="flex flex-1 min-h-0 w-full items-center justify-center ">
            <PageLoader />
        </div>
        <template v-else>
            <div class="px-8 grid grid-cols-2  gap-x-4 gap-y-3 sm:grid-cols-3 lg:grid-cols-4">
                <Link
                    v-for="emirate in visibleEmirates"
                    :key="emirate.slug || emirate.name"
                    class="text-small xxl:text-normal pb-4  text-pcity hover:underline"
                    :href="emirateHref(emirate)"
                >
                    {{ emirate.name }}
                </Link>
            </div>
            <div class="flex justify-center">
            <button
                v-if="hasMore"
                type="button"
                class="mt-4 text-small xxl:text-normal font-semibold text-black-light   hover:text-blue-600 hover:underline"
                @click="loadMore"
            >
                Show more
            </button>
            </div>
        </template>
    </div>
</template>
