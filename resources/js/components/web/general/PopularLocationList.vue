<script setup lang="ts">
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

interface Location {
    id: number
    name: string
    slug: string
}

/**
 * Locations data
 */
const locations: Location[] = [
    { id: 1, name: 'Abu Dhabi', slug: 'abu-dhabi' },
    { id: 2, name: 'Ajman', slug: 'ajman' },
    { id: 3, name: 'Al Ain', slug: 'al-ain' },
    { id: 4, name: 'Al Jazirah al Hamra', slug: 'al-jazirah-al-hamra' },
    { id: 5, name: 'Dubai', slug: 'dubai' },
    { id: 6, name: 'Fujairah', slug: 'fujairah' },
    { id: 7, name: 'Kalba', slug: 'kalba' },
    { id: 8, name: 'Khor Fakkan', slug: 'khor-fakkan' },
    { id: 9, name: 'Madinat Zayed', slug: 'madinat-zayed' },
    { id: 10, name: 'Ras al-Khaimah', slug: 'ras-al-khaimah' },
    { id: 11, name: 'Sharjah', slug: 'sharjah' },
    { id: 12, name: 'Umm al-Quwain', slug: 'umm-al-quwain' },
    { id: 13, name: 'Zubarah', slug: 'zubarah' },
]

/**
 * Group locations by first letter
 */
const groupedLocations = computed(() => {
    const groups: Record<string, Location[]> = {}

    locations.forEach(location => {
        const letter = location.name.charAt(0).toUpperCase()
        if (!groups[letter]) groups[letter] = []
        groups[letter].push(location)
    })

    return Object.keys(groups)
        .sort()
        .map(letter => ({
            letter,
            items: groups[letter],
        }))
})
</script>

<template>
    <div class="rounded-lg bg-white ">
        <!-- Title -->
        <h2 class="mb-3 border border-gray-200 px-4 py-2 text-large font-medium text-black-light">
            Popular locations
        </h2>

        <!-- Alphabet Groups -->
        <div class=" border border-gray-normal px-3 pt-8 pb-8 space-y-7     ">
            <div v-for="group in groupedLocations" :key="group.letter" class="">
                <!-- Row 1: Locations -->
                <div class="flex flex-wrap gap-3">
                    <Link v-for="location in group.items" :key="location.id" :href="`/location/${location.slug}`"
                        class="rounded-full bgc-gray-light px-3 py-1 text-small text-black-light transition">
                        {{ location.name }}
                    </Link>
                </div>

                <!-- Row 2: Divider + Alphabet -->
                <div class="relative flex items-center">
                    <div class="flex-1 h-px bg-gray-200"></div>

                    <div
                        class=" flex h-7 w-7 items-center justify-center rounded-full bgc-black-light text-xsmall font-semibold text-white">
                        {{ group.letter }}
                    </div>

                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>
            </div>
        </div>

        <!-- Jobs in Job Market Section -->
        <div class="border border-gray-normal  my-10 p-4">
          <div>
            <h3 class="text-normal  text-black-dark mb-2">
                Jobs in Job Market United Arab Emirates
            </h3>
            <p class="text-xsmall text-pcity leading-relaxed">
                The "United Arab Emirates Jobs" category offers a comprehensive platform for job seekers looking for
                employment opportunities in the UAE. By utilizing the search bar, candidates can efficiently find
                relevant positions that match their skills and preferences. Additionally, job seekers can post wanted
                ads to attract potential employers and seek assistance from HR professionals for guidance and support.
                It is essential for applicants to dress appropriately for interviews to make a positive impression.
                Employers can also post job vacancies for free on "Bylaa!" to reach a wide audience of qualified
                candidates.
            </p>
            </div>
        </div>
    </div>
</template>
