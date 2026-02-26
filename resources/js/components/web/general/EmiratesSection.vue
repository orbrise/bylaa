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
}

const props = withDefaults(defineProps<Props>(), {
    initialShowCount: 12,
});

/* -------------------- STATE (loaded from API) -------------------- */
const emirates = ref<LocationItem[]>([]);
const loading = ref(true);
const showMore = ref(false);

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
const visibleEmirates = computed(() =>
    showMore.value ? emirates.value : emirates.value.slice(0, props.initialShowCount),
);
const hasMore = computed(() => emirates.value.length > props.initialShowCount);
</script>

<template>
    <div class=" mt-2 rounded-lg bg-white py-4 px-4 ">
        <h2 class="pb-2 text-normal xxl:text-large  font-medium text-bgc-nav ">Top Areas</h2>
        <hr class="mb-4 text-gray-200" />

        <div v-if="loading" class="text-sm text-gray-500 dark:text-gray-400">Loading...</div>
        <template v-else>
            <div class="grid grid-cols-2  gap-y-3 sm:grid-cols-3 lg:grid-cols-4">
                <Link
                    v-for="emirate in visibleEmirates"
                    :key="emirate.slug || emirate.name"
                    class="text-small xxl:text-normal pb-4  text-pcity hover:underline"
                    :href="emirateHref(emirate)"
                >
                    {{ emirate.name }}
                </Link>
            </div>
            <button
                v-if="hasMore && !showMore"
                type="button"
                class="mt-2 text-small xxl:text-normal font-medium text-brand-500 hover:text-blue-600 hover:underline"
                @click="showMore = true"
            >
                Show more
            </button>
        </template>
    </div>
</template>
