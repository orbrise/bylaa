<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Location {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    locations?: Location[];
    padding?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    locations: () => [],
    padding: true,
});

// Group locations by first letter
const groupedLocations = computed(() => {
    const groups: Record<string, Location[]> = {};
    
    props.locations.forEach((location) => {
        const firstLetter = location.name.charAt(0).toUpperCase();
        if (!groups[firstLetter]) {
            groups[firstLetter] = [];
        }
        groups[firstLetter].push(location);
    });
    
    // Sort locations within each group
    Object.keys(groups).forEach((letter) => {
        groups[letter].sort((a, b) => a.name.localeCompare(b.name));
    });
    
    return groups;
});

// Get sorted letters that have locations
const sortedLetters = computed(() => {
    return Object.keys(groupedLocations.value).sort();
});
</script>

<template>
    <div class="rounded-lg bg-white py-4" :class="{ 'px-4': padding }">
        <!-- Title -->
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Popular locations
        </h2>

        <hr class="mb-4 border-gray-200" />

        <!-- Locations grouped by alphabet -->
        <div v-if="sortedLetters.length > 0" class="space-y-6">
            <div
                v-for="letter in sortedLetters"
                :key="letter"
                class="flex items-start gap-4"
            >
                <!-- Location Tags -->
                <div class="flex-1 flex flex-wrap gap-2">
                    <Link
                        v-for="location in groupedLocations[letter]"
                        :key="location.id"
                        :href="`/location/${location.slug || location.name.toLowerCase().replace(/\s+/g, '-')}`"
                        class="rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 hover:text-gray-900"
                    >
                        {{ location.name }}
                    </Link>
                </div>

                <!-- Alphabet Marker -->
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-700 text-white">
                    <span class="text-lg font-semibold">{{ letter }}</span>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="py-8 text-center">
            <p class="text-gray-500">No locations available.</p>
        </div>
    </div>
</template>

