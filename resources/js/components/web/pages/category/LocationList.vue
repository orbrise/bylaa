<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

interface LocationItem {
    id: number;
    name: string;
    slug: string;
}

const page = usePage();
const webLocations = computed<{ topStates: LocationItem[]; topCities: LocationItem[] }>(
    () => (page.props.webLocations as { topStates: LocationItem[]; topCities: LocationItem[] }) ?? { topStates: [], topCities: [] }
);

// Sidebar: show top states (emirates) first, then top cities if needed
const locations = computed(() => {
    const states = webLocations.value.topStates ?? [];
    const cities = webLocations.value.topCities ?? [];
    if (states.length > 0) return states;
    return cities;
});
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-[5px]">
        <!-- Header -->
        <div class="p-2  border-b border-gray-200">
            <div class="flex items-center space-x-2">
                <!-- Map Pin Icon -->
                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Background circle -->
                    <circle cx="12.5" cy="12.5" r="12.5" fill="#237CCA" />

                    <!-- Centered location pin -->
                    <g transform="translate(6.15 5.25)">
                        <path
                            d="M6.35 8.45C7.5098 8.45 8.45 7.5098 8.45 6.35C8.45 5.1902 7.5098 4.25 6.35 4.25C5.1902 4.25 4.25 5.1902 4.25 6.35C4.25 7.5098 5.1902 8.45 6.35 8.45Z"
                            stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />

                        <path
                            d="M6.35 0.75C4.86479 0.75 3.44041 1.34 2.3902 2.3902C1.34 3.44041 0.75 4.86479 0.75 6.35C0.75 7.6744 1.0314 8.541 1.8 9.5L6.35 14.75L10.9 9.5C11.6686 8.541 11.95 7.6744 11.95 6.35C11.95 4.86479 11.36 3.44041 10.3098 2.3902C9.25959 1.34 7.83521 0.75 6.35 0.75Z"
                            stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                </svg>




                <h2 class="text-normal  text-black-light">Choose Location</h2>
            </div>
        </div>

        <!-- Location List -->
        <div class="">
            <Link v-for="location in locations" :key="location.id"
                :href="`/categoryListing?location=${encodeURIComponent(location.slug)}`"
                class="block px-11 py-1 text-small  text-black-light  transition-colors">
                {{ location.name }}
            </Link>
        </div>
    </div>
</template>
