<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { fetchLocationsSection } from '@/api/locationsSection';
import type { LocationItem } from '@/api/locationsSection';

const { route } = useRoute();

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

/* -------------------- STATE (loaded from API) -------------------- */
const emirates = ref<LocationItem[]>([]);
const loading = ref(true);
const visibleCount = ref(props.initialShowCount);

/* -------------------- LOAD DATA -------------------- */
onMounted(async () => {
    try {
        const data = await fetchLocationsSection();
        // Prefer all city areas for the grid; fallback to top city areas, then top (state) locations
        emirates.value = (data.allCityAreas?.length ? data.allCityAreas : data.topCityAreas?.length ? data.topCityAreas : data.topLocations) ?? [];
    } catch {
        emirates.value = [];
    } finally {
        loading.value = false;
    }
});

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

        <div v-if="loading" class="text-sm text-gray-500 dark:text-gray-400">Loading...</div>
        <template v-else>
            <div class="px-8 grid grid-cols-2  gap-y-3 sm:grid-cols-3 lg:grid-cols-4">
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
