<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { asset } from '@/lib/utils';

/* -------------------- PROPS -------------------- */
interface Props {
    topLocations?: string[];
    otherPopularLocations?: string[];
    alphabetLocations?: Record<string, string[]>;
}

const props = withDefaults(defineProps<Props>(), {
    topLocations: () => [
        'Abu Dhabi',
        'Ajman',
        'Dubai',
        'Sharjah',
    ],
    otherPopularLocations: () => [
        'Al Ain',
        'Al Jazirah al Humra',
        'Furairah',
        'Kalba',
        'Khor Fakkan',
        'Madinat Zayid',
        'Ras al-Khaimah',
        'Umm al-Quwain',
        'Zubarah',

    ],
    alphabetLocations: () => ({
        A: ['Abdullapuram', 'Adambakkam', 'Adoni', 'Adugodi', 'Aduturai'],
        B: ['Bangalore', 'Baroda', 'Bhopal', 'Bhubaneswar', 'Bikaner'],
        C: ['Chennai', 'Coimbatore', 'Chandigarh'],
        D: ['Delhi', 'Dehradun', 'Dhanbad'],
        E: ['Erode'],
        F: ['Faridabad'],
        G: ['Gurgaon', 'Ghaziabad'],
        H: ['Hyderabad,', 'Hosur', 'Hubli'],
        I: ['Indore', 'Irinjalakuda'],
        J: ['Jaipur', 'Jabalpur', 'Jalandhar'],
        K: ['Kochi', 'Kolkata', 'Kanpur', 'Kalyan-Dombivli', 'Kozhikode'],
        L: ['Lucknow', 'Ludhiana'],
        M: ['Mumbai', 'Madurai', 'Meerut'],
        N: ['New Delhi', 'Noida', 'Nashik', 'Nagpur', 'Navi Mumbai'],
        O: ['Ongole'],
        P: ['Pune', 'Patna', 'Panaji', 'Pimpri-Chinchwad'],
        Q: ['Quilon'],
        R: ['Raipur', 'Rajkot', 'Ranchi'],
        S: ['Surat', 'Salem', 'Srinagar', 'Solapur'],
        T: ['Thane', 'Trichy', 'Trivandrum', 'Tiruppur'],
        U: ['Udupi', 'Ujjain'],
        V: ['Vadodara', 'Varanasi', 'Vasai-Virar'],
        W: ['Warangal'],
        X: ['Xalxo'],
        Y: ['Yamunanagar', 'Yavatmal'],
        Z: ['Zirakpur', 'Zunheboto'],
    }),
});

/* -------------------- STATE -------------------- */
const showAlphabetSection = ref(false);
const selectedLetters = ref<string[]>([]);
const openAccordions = ref<Record<string, boolean>>({});

/* -------------------- DATA -------------------- */
const alphabet = [
    'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M',
    'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
];

/* -------------------- COMPUTED -------------------- */
const allLettersWithLocations = computed(() => Object.keys(props.alphabetLocations));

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
    <div class="rounded-lg bg-white py-6  ">
        <!-- Top Locations -->
        <h2 class="mb-4 py-3 flex items-center px-4 md:px-10 lg:px-6  gap-2 text-xlarge font-medium text-bgc-nav ">
            <svg width="23" height="23" viewBox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="11.5" cy="11.5" r="11.5" fill="#237CCA"/>
                <path d="M12.5469 9.88965L12.6641 10.1768L12.9727 10.1992L15.7412 10.4043L13.6191 12.1973L13.3818 12.3975L13.4561 12.6992L14.1191 15.3877L11.7637 13.9277L11.5 13.7646L11.2363 13.9277L8.87988 15.3877L9.54395 12.6992L9.61816 12.3975L9.38086 12.1973L7.25781 10.4043L10.0273 10.1992L10.3359 10.1768L10.4531 9.88965L11.5 7.32324L12.5469 9.88965Z" fill="white" stroke="white"/>
                <path d="M11.5 6L9.99007 9.70093L6 9.9965L9.05841 12.5794L8.10105 16.4603L11.5 14.3528M11.5 6L13.0099 9.70093L17 9.9965L13.9416 12.5794L14.8989 16.4603L11.5 14.3528" fill="white"/>
                <path d="M11.5 6L9.99007 9.70093L6 9.9965L9.05841 12.5794L8.10105 16.4603L11.5 14.3528L14.8989 16.4603L13.9416 12.5794L17 9.9965L13.0099 9.70093L11.5 6Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>


            <!-- <img :src="asset('web/images/Star.png')" alt="Star icon" /> -->
            Top Locations
        </h2>

        <hr class="mb-4 text-gray-200" />
        <div class="  mb-8 px-11 md:px-17 lg:px-13 pt-2 grid grid-cols-2 gap-x-24 gap-y-8 md:gap-x-30 md:gap-y-12 lg:gap-x-16 sm:grid-cols-3 lg:grid-cols-4  ">
            <Link
                v-for="location in topLocations"
                :key="location"
                :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                class="text-xlarge text-city font-semibold hover:underline"
            >
                {{ location }}
            </Link>
        </div>

        <!-- Other Popular Locations -->
        <h2 class="  px-11  md:px-17 lg:px-13 mb-4 pt-5 text-xlarge font-medium text-bgc-nav ">
            Other Popular Locations
        </h2>
        <hr class="mb-6 text-gray-200 w-full" />
        <div class=" px-11 md:px-17 lg:px-13 pb-8 grid grid-cols-2 gap-x-24 gap-y-8 md:gap-x-30 lg:gap-x-16 lg:gap-y-10 sm:grid-cols-3 lg:grid-cols-4">
            <Link
                v-for="location in otherPopularLocations"
                :key="location"
                class="text-large text-pcity font-medium  hover:underline"
                :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
            >
                {{ location }}
            </Link>
        </div>


        <!-- <div class="mt-6">
            <button
                @click="showAlphabetSection = !showAlphabetSection"
                class="flex items-center gap-2 rounded-full bg-teal-50 px-3 py-1 text-sm font-medium text-teal-900"
            >
                {{
                    showAlphabetSection
                        ? 'Show fewer locations'
                        : 'Show more locations'
                }}
                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{
                        'rotate-180': showAlphabetSection,
                    }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                    />
                </svg>
            </button>
        </div> -->

<!--
        <div v-if="showAlphabetSection" class="mt-6">

            <div class="mb-4 flex flex-wrap items-center justify-center rounded-md bg-teal-100 px-4 py-1">
                <template
                    v-for="(letter, index) in alphabet"
                    :key="letter"
                >
                    <span
                        @click="toggleLetter(letter)"
                        class="cursor-pointer text-xs font-semibold"
                        :class="
                            selectedLetters.includes(letter)
                                ? 'text-teal-900 underline'
                                : 'text-teal-700 hover:underline'
                        "
                    >
                        {{ letter }}
                    </span>
                    <span
                        v-if="index !== alphabet.length - 1"
                        class="mx-2 text-teal-500"
                        >•</span
                    >
                </template>
            </div>

            <div
                v-if="selectedLetters.length"
                class="mb-6 flex flex-wrap gap-2"
            >
                <div
                    v-for="letter in selectedLetters"
                    :key="letter"
                    class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1 text-sm font-semibold text-teal-700"
                >
                    <span>{{ letter }}</span>
                    <button
                        @click="removeLetter(letter)"
                        class="hover:text-teal-900"
                    >
                        ×
                    </button>
                </div>
            </div>

            <div
                v-for="letter in selectedLetters.length
                    ? selectedLetters
                    : allLettersWithLocations"
                :key="letter"
                class="mb-8"
            >
                <div
                    class="flex cursor-pointer items-center justify-between border-b border-gray-200 px-4 py-3"
                    @click="toggleAccordion(letter)"
                >
                    <h3 class="text-md font-medium text-teal-900">
                        {{ letter }}
                    </h3>

                    <svg
                        class="h-4 w-4 transition-transform"
                        :class="{
                            'rotate-180': !openAccordions[letter],
                        }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        />
                    </svg>
                </div>

                <div
                    v-show="openAccordions[letter]"
                    class="mt-4 grid grid-cols-2 gap-x-6 gap-y-3 sm:grid-cols-3 lg:grid-cols-4"
                >
                    <Link
                        v-for="location in alphabetLocations[letter]"
                        :key="location"
                        class="text-sm text-gray-700 hover:underline"
                        :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                    >
                        {{ location }}
                    </Link>
                </div>
            </div>
        </div> -->
    </div>
</template>
