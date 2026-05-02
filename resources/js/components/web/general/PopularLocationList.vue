<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { useRoute } from '@/composables/useRoute'
import { fetchLocationsSection } from '@/api/locationsSection'
import type { LocationItem } from '@/api/locationsSection'
import {useDeviceDetection} from '@/composables/useDeviceDetection'
import PageLoader from '@/components/web/general/PageLoader.vue';

const page = usePage()
const section = page.props.locationsSection ?? {
    topLocations: [],
    otherPopularLocations: [],
    topCityAreas: [],
    allCityAreas: [],
    alphabetLocations: {},
}

function sectionHasListData(s: typeof section): boolean {
    if ((s.topLocations?.length ?? 0) > 0) {
        return true
    }
    return Object.keys(s.alphabetLocations ?? {}).length > 0
}

const { route } = useRoute()
const { isMobile } = useDeviceDetection()

/* -------------------- STATE (Inertia payload or /locations-section) -------------------- */
const topLocations = ref<LocationItem[]>(section.topLocations ?? [])
const alphabetLocations = ref<Record<string, LocationItem[]>>(section.alphabetLocations ?? {})
const loading = ref(!sectionHasListData(section))

onMounted(async () => {
    if (topLocations.value.length > 0 || Object.keys(alphabetLocations.value).length > 0) {
        loading.value = false
        return
    }
    try {
        loading.value = true
        const data = await fetchLocationsSection()
        topLocations.value = data.topLocations ?? []
        alphabetLocations.value = data.alphabetLocations ?? {}
    } catch {
        topLocations.value = []
        alphabetLocations.value = {}
    } finally {
        loading.value = false
    }
})

const locationHref = (item: LocationItem) =>
    route('listing', { slug: item.slug || item.name.toLowerCase().replace(/\s+/g, '-') })

/**
 * Group locations by first letter (from API alphabetLocations)
 */
const groupedLocations = computed(() =>
    Object.keys(alphabetLocations.value)
        .sort()
        .map(letter => ({
            letter,
            items: alphabetLocations.value[letter] ?? [],
        }))
)
</script>

<template>
    <div class="rounded-lg bg-white ">
        <!-- Title -->
        <h2 class="mb-3 border border-gray-200 px-2 py-2 text-large font-medium text-black-light">
            Popular locations
        </h2>

        <div v-if="loading" class="flex flex-1 min-h-0 w-full items-center justify-center ">
            <PageLoader />
        </div>
        <template v-else>
            <!-- Top locations (top states) -->
            <div v-if="topLocations.length > 0" class="border-b border-gray-200 px-2 pt-2 pb-4">
                <h3 class="mb-2 text-small xxl:text-nlarge font-medium text-gray-600">Top locations</h3>
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-for="loc in topLocations"
                        :key="loc.slug || loc.name"
                        :href="locationHref(loc)"
                        class="rounded-full bgc-gray-light px-2 py-1 text-small xxl:text-normal text-black-light transition hover:underline"
                    >
                        {{ loc.name }}
                    </Link>
                </div>
            </div>

            <!-- Alphabet Groups (all cities) -->
            <div class=" border border-gray-normal px-2 pt-8 pb-8 space-y-7  mb-4 md:mb-0    ">
                <div v-for="group in groupedLocations" :key="group.letter" class="">
                    <!-- Row 1: Locations -->
                    <div class="flex flex-wrap gap-3">
                        <Link
                            v-for="location in group.items"
                            :key="location.slug || location.name"
                            :href="locationHref(location)"
                            class="rounded-full bgc-gray-light px-3 py-1 text-small xxl:text-normal text-black-light transition"
                        >
                            {{ location.name }}
                        </Link>
                    </div>

                    <!-- Row 2: Divider + Alphabet -->
                    <div class="relative flex items-center my-4">
                        <div class="flex-1 h-px bg-gray-200"></div>
                        <div
                            class="  flex h-7 w-7 items-center justify-center rounded-full bgc-black-light text-xsmall xxl:text-normal font-semibold text-white"
                        >
                            {{ group.letter }}
                        </div>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Jobs in Job Market Section -->
        <div v-if="!isMobile" class="border border-gray-normal  my-10 p-4">
          <div>
            <h3 class="text-normal xxl:text-large   text-black-dark mb-2">
                Jobs in Job Market United Arab Emirates
            </h3>
            <p class="text-xsmall xxl:text-normal text-pcity leading-relaxed">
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
