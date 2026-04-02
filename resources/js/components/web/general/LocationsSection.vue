<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref, watch, onMounted } from 'vue';
import { useRoute } from '@/composables/useRoute';
import { fetchLocationsSection } from '@/api/locationsSection';
import type { LocationItem } from '@/api/locationsSection';

const { route } = useRoute();

/* -------------------- PROPS -------------------- */
interface Props {
    padding?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    padding: true,
});

/* -------------------- STATE (loaded from API) -------------------- */
const topLocations = ref<LocationItem[]>([]);
const otherPopularLocations = ref<LocationItem[]>([]);
const alphabetLocations = ref<Record<string, LocationItem[]>>({});
const loading = ref(true);

const showAlphabetSection = ref(false);
const selectedLetters = ref<string[]>([]);
const openAccordions = ref<Record<string, boolean>>({});

/* -------------------- DATA -------------------- */
const alphabet = [
    'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
    'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
];

/* -------------------- COMPUTED -------------------- */
const allLettersWithLocations = computed(() => Object.keys(alphabetLocations.value));

/* -------------------- LOAD DATA -------------------- */
onMounted(async () => {
    try {
        const data = await fetchLocationsSection();
        topLocations.value = data.topLocations;
        otherPopularLocations.value = data.otherPopularLocations;
        alphabetLocations.value = data.alphabetLocations;
        Object.keys(data.alphabetLocations).forEach((letter) => {
            openAccordions.value[letter] = true;
        });
    } catch {
        topLocations.value = [];
        otherPopularLocations.value = [];
        alphabetLocations.value = {};
    } finally {
        loading.value = false;
    }
});

const locationHref = (item: LocationItem) =>
    route('listing', { slug: item.slug || item.name.toLowerCase().replace(/\s+/g, '-') });

/* -------------------- WATCHERS -------------------- */
// When section opens → open ALL accordions
watch(showAlphabetSection, (val) => {
    if (val) {
        allLettersWithLocations.value.forEach((letter) => {
            openAccordions.value[letter] = true;
        });
    }
});

// When alphabet selection changes
watch(selectedLetters, (letters) => {
    if (letters.length === 0) {
        // No selection → open all
        allLettersWithLocations.value.forEach((l) => {
            openAccordions.value[l] = true;
        });
    } else {
        // Only selected letters open
        allLettersWithLocations.value.forEach((l) => {
            openAccordions.value[l] = letters.includes(l);
        });
    }
});

/* -------------------- METHODS -------------------- */
const toggleLetter = (letter: string) => {
    if (selectedLetters.value.includes(letter)) {
        selectedLetters.value = selectedLetters.value.filter(
            (l) => l !== letter,
        );
    } else {
        selectedLetters.value.push(letter);
    }
};

const removeLetter = (letter: string) => {
    selectedLetters.value = selectedLetters.value.filter((l) => l !== letter);
};

const toggleAccordion = (letter: string) => {
    openAccordions.value[letter] = !openAccordions.value[letter];
};



</script>

<template>
    <div class="rounded-lg bg-white py-4" :class="{ 'px-4': padding   } ">
        <!-- Top Locations -->
        <h2 class="mb-4  flex items-center   gap-2 text-normal xxl:text-large font-medium text-bgc-nav ">
            <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="11.5" cy="11.5" r="11.5" fill="#237CCA"/>
                <path d="M12.5469 9.88965L12.6641 10.1768L12.9727 10.1992L15.7412 10.4043L13.6191 12.1973L13.3818 12.3975L13.4561 12.6992L14.1191 15.3877L11.7637 13.9277L11.5 13.7646L11.2363 13.9277L8.87988 15.3877L9.54395 12.6992L9.61816 12.3975L9.38086 12.1973L7.25781 10.4043L10.0273 10.1992L10.3359 10.1768L10.4531 9.88965L11.5 7.32324L12.5469 9.88965Z" fill="white" stroke="white"/>
                <path d="M11.5 6L9.99007 9.70093L6 9.9965L9.05841 12.5794L8.10105 16.4603L11.5 14.3528M11.5 6L13.0099 9.70093L17 9.9965L13.9416 12.5794L14.8989 16.4603L11.5 14.3528" fill="white"/>
                <path d="M11.5 6L9.99007 9.70093L6 9.9965L9.05841 12.5794L8.10105 16.4603L11.5 14.3528L14.8989 16.4603L13.9416 12.5794L17 9.9965L13.0099 9.70093L11.5 6Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            Top Locations
        </h2>

        <hr class="mb-4 text-gray-200" />
        <div v-if="loading" class="mb-8 text-sm text-gray-500 dark:text-gray-400">Loading locations...</div>
        <div
            v-else
            class=" px-8 mb-8 grid grid-cols-2 gap-x-5 gap-y-5 md:gap-x-5 md:gap-y-5 lg:gap-x-5 sm:grid-cols-3 lg:grid-cols-4  "
        >
            <Link
                v-for="location in topLocations"
                :key="location.slug || location.name"
                :href="locationHref(location)"
                class="text-small xxl:text-normal text-pcity   hover:underline"
            >
                {{ location.name }}
            </Link>
        </div>

        <!-- Other Popular Locations -->
        <h2 class="  mb-2 pt-2 text-normal xxl:text-large font-medium text-bgc-nav ">
            Popular Locations
        </h2>
        <hr class="mb-4 text-gray-200 w-full" />
        <div class=" px-8  pb-2 grid grid-cols-2 gap-x-5 gap-y-5 md:gap-x-5 lg:gap-x-16 lg:gap-y-5 sm:grid-cols-3 lg:grid-cols-4">
            <Link
                v-for="location in otherPopularLocations"
                :key="location.slug || location.name"
                class="text-small xxl:text-normal text-pcity   hover:underline"
                :href="locationHref(location)"
            >
                {{ location.name }}
            </Link>
        </div>

        <!-- Alphabet Locations (all cities by letter) -->
        <!-- <template v-if="allLettersWithLocations.length > 0">
            <h2 class="mb-2 pt-6 text-normal font-medium text-bgc-nav">
                All Locations (A–Z)
            </h2>
            <hr class="mb-4 text-gray-200 w-full" />
            <div class="space-y-3">
                <div
                    v-for="letter in allLettersWithLocations"
                    :key="letter"
                    class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden"
                >
                    <button
                        type="button"
                        class="flex w-full items-center justify-between px-4 py-2 text-left text-sm font-medium text-bgc-nav hover:bg-gray-50 dark:hover:bg-gray-800/50"
                        @click="toggleAccordion(letter)"
                    >
                        <span>{{ letter }}</span>
                        <svg
                            class="h-4 w-4 transition-transform"
                            :class="{ 'rotate-180': openAccordions[letter] }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div v-show="openAccordions[letter]" class="border-t border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30">
                        <div class="flex flex-wrap gap-x-4 gap-y-2 p-3">
                            <Link
                                v-for="item in alphabetLocations[letter]"
                                :key="item.slug || item.name"
                                :href="locationHref(item)"
                                class="text-small text-pcity hover:underline"
                            >
                                {{ item.name }}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </template> -->

    </div>
</template>
