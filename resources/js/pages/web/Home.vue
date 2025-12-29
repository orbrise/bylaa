<script setup lang="ts">
import BlogSection from '@/components/web/pages/home/BlogSection.vue';
import RecentAdsSection from '@/components/web/pages/home/RecentAdsSection.vue';
import SellRentHomeSection from '@/components/web/pages/home/SellRentHomeSection.vue';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { asset } from '@/lib/utils'

/* -------------------- STATE -------------------- */
const showAlphabetSection = ref(false);
const selectedLetters = ref<string[]>([]);
const openAccordions = ref<Record<string, boolean>>({});
const showMore = ref(false);

/* -------------------- DATA -------------------- */
const topLocations = [
    'Ahmedabad',
    'Bangalore',
    'Chennai',
    'Coimbatore',
    'Delhi',
    'Gurgaon',
    'Hyderabad',
    'Jaipur',
    'Kolkata',
    'Mumbai',
    'New Delhi',
    'Noida',
    'Pune',
];

const otherPopularLocations = [
    'Agra',
    'Allahabad',
    'Amritsar',
    'Aurangabad',
    'Bhopal',
    'Bhubaneswar',
    'Bilaspur',
    'Chandigarh',
    'Chhindwara',
    'Dehradun',
    'Dhanbad',
    'Dibrugarh',
    'Erode',
    'Faridabad',
    'Ghaziabad',
    'Guwahati',
    'Indore',
    'Jabalpur',
    'Kalyan-Dombivli',
    'Kanpur',
    'Kochi',
    'Kozhikode',
    'Lucknow',
    'Ludhiana',
    'Madurai',
    'Meerut',
    'Nagpur',
    'Nashik',
    'Navi Mumbai',
    'Panaji',
    'Patna',
    'Pimpri-Chinchwad',
    'Raipur',
    'Rajkot',
    'Ranchi',
    'Salem',
    'Solapur',
    'Srinagar',
    'Surat',
    'Thane',
    'Tiruppur',
    'Trichy',
    'Trivandrum',
    'Vadodara',
    'Varanasi',
    'Vasai-Virar',
];
const states = [
    'Andhra Pradesh',
    'Arunachal Pradesh',
    'Assam',
    'Bihar',
    'Chhattisgarh',
    'Goa',
    'Gujarat',
    'Haryana',
    'Himachal Pradesh',
    'Jharkhand',
    'Karnataka',
    'Kerala',
    'Madhya Pradesh',
    'Maharashtra',
    'Manipur',
    'Meghalaya',
    'Mizoram',
    'Nagaland',
    'Odisha',
    'Punjab',
    'Rajasthan',
    'Sikkim',
    'Tamil Nadu',
    'Telangana',
    'Tripura',
    'Uttar Pradesh',
    'Uttarakhand',
    'West Bengal',
];

const alphabetLocations: Record<string, string[]> = {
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
};

const alphabet = [
    'A',
    'B',
    'C',
    'D',
    'E',
    'F',
    'G',
    'H',
    'I',
    'J',
    'K',
    'L',
    'M',
    'N',
    'O',
    'P',
    'Q',
    'R',
    'S',
    'T',
    'U',
    'V',
    'W',
    'X',
    'Y',
    'Z',
];

/* -------------------- COMPUTED -------------------- */
const allLettersWithLocations = computed(() => Object.keys(alphabetLocations));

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

const visibleStates = computed(() =>
    showMore.value ? states : states.slice(0, 16),
);

const infoIntro =
    'Locanto offers free user-to-user classified ads in all major cities in India. You can post an ad at no cost and browse through the huge selection of free classifieds on Locanto!';

const leftSection = {
    title: 'Are You Looking for Something?',
    localTitle: 'Locally?',
    localParagraph1:
        'Many things in life work best locally. For example, if you are searching online for a used car or a part time job, local solutions are often the best solutions. This is why Locanto classifieds offers a local marketplace in your own community. Find a new job in your area through our Jobs pages, buy used cars near you with our Vehicles category, or find new homes in your city in our Real Estate classifieds.',
    localParagraph2:
        'You can also find local offers and opportunities in our classified ads under Personals, Community, Buy & Sell, and Services categories.',
    nationalTitle: 'Nationwide?',
    nationalParagraph:
        'Locanto’s nationwide search allows you to easily and quickly travel throughout the country on your computer to take advantage of the free classifieds opportunities that you want, where you want, in all of our categories.',
};

const rightSection = {
    title: 'Would You Like to Post a Classified Ad?',
    paragraph:
        'Posting a classified ad on Locanto free classifieds is very easy and works just like the classified ads posted in the local newspaper classifieds, except that with Locanto free classifieds your classified ads are featured for as long as you would like and therefore reach a much larger audience! Locanto free classifieds also offer you better classified ads features because you can upload pictures, use HTML codes, and put a link to your website in your ad. To post a free classified ad now and sell online, simply choose your city or click on the link below.',
};
const scrollToTop = () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth',
    });
};
</script>

<template>
    <Head title="bylaa" />
    <WebLayout>
        <!-- Sell/Rent Home Section - Right after search bar -->
        <SellRentHomeSection />

        <div class="container mx-auto px-8 py-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <!-- LEFT PANEL -->
                <div class="lg:col-span-8">
                    <div class="rounded-lg bg-white p-6 shadow-md">
                        <!-- Top Locations -->
                        <h2
                            class="mb-4 flex items-center gap-2 text-lg font-semibold"
                        >
                            <!-- Star Icon -->
                            <!-- <svg
                                xmlns="http://www
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                class="w- h-5 rounded-full border border-teal-600 text-teal-600"
                            >
                                <path
                                    d="M12 2.25l2.91 6.63 7.09.61-5.36 4.73 1.61 6.78L12 17.77l-6.25 3.23 1.61-6.78L2 9.49l7.09-.61L12 2.25z"
                                />
                            </svg> -->
                            <img :src="asset('web/images/Star.png')"></img>

                            Top Locations
                        </h2>

                        <hr class="mb-4 text-gray-200" />
                        <div
                            class="mb-8 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4"
                        >
                            <Link
                                v-for="location in topLocations"
                                :key="location"
                                :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                                class="text-sm font-medium hover:underline"
                            >
                                {{ location }}
                            </Link>
                        </div>

                        <!-- Other Popular Locations -->
                        <h2 class="mb-4 text-lg font-semibold">
                            Other Popular Locations
                        </h2>
                        <hr class="mb-6 text-gray-200" />
                        <div
                            class="grid grid-cols-2 gap-x-6 gap-y-3 sm:grid-cols-3 lg:grid-cols-4"
                        >
                            <Link
                                v-for="location in otherPopularLocations"
                                :key="location"
                                class="text-sm text-gray-700 hover:underline"
                                :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                            >
                                {{ location }}
                            </Link>
                        </div>

                        <!-- TOGGLE -->
                        <div class="mt-6">
                            <button
                                @click="
                                    showAlphabetSection = !showAlphabetSection
                                "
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
                        </div>

                        <!-- ALPHABET SECTION -->
                        <div v-if="showAlphabetSection" class="mt-6">
                            <!-- Alphabet Bar -->
                            <div
                                class="mb-4 flex flex-wrap items-center justify-center rounded-md bg-teal-100 px-4 py-1"
                            >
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

                            <!-- Selected Alphabet Chips -->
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

                            <!-- LETTER ACCORDIONS -->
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
                                    <h3
                                        class="text-md font-medium text-teal-900"
                                    >
                                        {{ letter }}
                                    </h3>

                                    <svg
                                        class="h-4 w-4 transition-transform"
                                        :class="{
                                            'rotate-180':
                                                !openAccordions[letter],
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
                                        v-for="location in alphabetLocations[
                                            letter
                                        ]"
                                        :key="location"
                                        class="text-sm text-gray-700 hover:underline"
                                        :href="`/location/${location.toLowerCase().replace(/\s+/g, '-')}`"
                                    >
                                        {{ location }}
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- CARD 2: STATES -->
                    <div class="mt-5 rounded-lg bg-white p-6 shadow-md">
                        <h2 class="mb-4 text-lg font-semibold">States</h2>
                        <hr class="mb-6 text-gray-200" />

                        <div
                            class="grid grid-cols-2 gap-x-8 gap-y-4 sm:grid-cols-3 lg:grid-cols-4"
                        >
                            <Link
                                v-for="state in visibleStates"
                                :key="state"
                                class="text-sm text-gray-700 hover:underline"
                                :href="`/state/${state
                                    .toLowerCase()
                                    .replace(/\s+/g, '-')}`"
                            >
                                {{ state }}
                            </Link>
                        </div>

                        <div class="mt-6">
                            <button
                                @click="showMore = !showMore"
                                class="flex items-center gap-2 rounded-full bg-teal-50 px-4 py-2 text-sm font-medium text-teal-800"
                            >
                                {{ showMore ? 'Show less' : 'Show more' }}
                                <svg
                                    class="h-4 w-4 transition-transform"
                                    :class="{ 'rotate-180': showMore }"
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
                        </div>
                    </div>
                </div>

                <!-- RIGHT PANEL -->
                <div class="space-y-6 lg:col-span-4">
                    <BlogSection />
                    <RecentAdsSection />
                </div>
            </div>

            <!-- INFO SECTION -->
            <div class="mt-4 rounded-lg bg-white p-8 shadow-md">
                <p class="mb-6 text-sm text-gray-600">
                    {{ infoIntro }}
                </p>

                <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
                    <!-- LEFT COLUMN -->
                    <div>
                        <h3 class="mb-2 text-sm font-medium text-gray-900">
                            {{ leftSection.title }}
                        </h3>

                        <h4 class="mb-3 text-sm text-gray-800">
                            {{ leftSection.localTitle }}
                        </h4>

                        <p class="mb-4 text-sm leading-relaxed text-gray-600">
                            {{ leftSection.localParagraph1 }}
                        </p>

                        <p class="mb-4 text-sm leading-relaxed text-gray-600">
                            {{ leftSection.localParagraph2 }}
                        </p>

                        <h4 class="mb-2 text-sm font-medium text-gray-800">
                            {{ leftSection.nationalTitle }}
                        </h4>

                        <p class="text-sm leading-relaxed text-gray-600">
                            {{ leftSection.nationalParagraph }}
                        </p>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div>
                        <h3 class="mb-2 text-sm font-medium text-gray-900">
                            {{ rightSection.title }}
                        </h3>

                        <p class="text-sm leading-relaxed text-gray-600">
                            {{ rightSection.paragraph }}
                        </p>
                    </div>
                </div>
            </div>
            <!-- SCROLL TO TOP BUTTON -->
            <div class="container mx-auto mt-8 flex w-[90%] justify-center">
                <button
                    @click="scrollToTop"
                    class="flex w-[100%] items-center justify-center gap-2 bg-teal-700 py-2 text-sm font-semibold text-white shadow-md transition hover:rounded-full hover:bg-teal-800"
                >
                    <svg
                        class="h-5 w-5 rotate-270"
                        fill="white"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 5l10 7-10 7V5z"
                        />
                    </svg>
                    Back to Top
                </button>
            </div>
        </div>
    </WebLayout>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    max-height: 0;
}
</style>
