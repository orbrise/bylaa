<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import { asset } from '@/lib/utils';

const isCountryMenuOpen = ref(false);
const countryMenuRef = ref<HTMLElement | null>(null);
const selectedCountry = ref('Pakistan');

const countries = [
    'Australia',
    'Bangladesh',
    'Canada',
    'Ghana',
    'Hong Kong',
    'Indonesia',
    'Ireland',
    'Japan',
    'Kenya',
    'Malaysia',
    'New Zealand',
    'Nigeria',
    'Pakistan',
    'Philippines',
    'Qatar',
    'Saudi Arabia',
    'Singapore',
    'South Africa',
    'Thailand',
    'United Arab Emirates',
    'United Kingdom',
    'United States',
    'Vietnam',
];

const handleClickOutside = (event: MouseEvent) => {
    if (countryMenuRef.value && !countryMenuRef.value.contains(event.target as Node)) {
        isCountryMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

const selectCountry = (country: string) => {
    selectedCountry.value = country;
    isCountryMenuOpen.value = false;
};
</script>

<template>
    <footer class="bg-gray-50 border-t border-gray-200 mt-auto">
        <!-- Mobile Post Ad Button -->
        <div class="lg:hidden bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 py-4">
                <Link
                    href="/post"
                    class="flex items-center justify-between w-full bg-red-600 text-white px-4 py-3 rounded-md hover:bg-red-700 font-medium transition-colors"
                >
                    <span>Post free ad</span>
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </Link>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Information Section -->
                <div>
                    <div class="text-gray-900 font-semibold mb-4">Information</div>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <a
                                href="https://www.yalwa.info/en/about/"
                                target="_blank"
                                rel="nofollow noopener"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                About Us
                            </a>
                        </li>
                        <li>
                            <Link
                                href="/info/terms"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Terms of Use
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/info/privacy"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Privacy Policy
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/info/safer-trading"
                                rel="noopener"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Safety Tips
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/run/faq"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Help Centre
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/run/faq_contact"
                                rel="nofollow"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Contact
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/info/accessibility"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Simple Language and Accessibility
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Features Section -->
                <div>
                    <div class="text-gray-900 font-semibold mb-4">Features</div>
                    <ul class="space-y-2 text-sm">
                        <li>
                            <Link
                                href="/info/premium"
                                target="_blank"
                                rel="nofollow noopener"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Promote your ad
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/info/account-upgrade"
                                rel="nofollow"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Premium Account
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/info/international"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                International
                            </Link>
                        </li>
                        <li>
                            <Link
                                href="/run/word"
                                target="_blank"
                                class="text-gray-600 hover:text-gray-900 transition-colors"
                            >
                                Promote us on your website!
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Social Media Links -->
            <nav class="mb-8">
                <ul class="flex space-x-4">
                    <li>
                        <a
                            href="https://www.facebook.com/locanto"
                            target="_blank"
                            rel="nofollow noopener"
                            class="text-gray-600 hover:text-gray-900 transition-colors"
                            title="Locanto on Facebook"
                            aria-label="Locanto on Facebook"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a
                            href="https://twitter.com/locanto"
                            target="_blank"
                            rel="nofollow noopener"
                            class="text-gray-600 hover:text-gray-900 transition-colors"
                            title="Locanto on Twitter"
                            aria-label="Locanto on Twitter"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"
                                />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a
                            href="http://www.pinterest.com/locantoad/"
                            target="_blank"
                            rel="nofollow noopener"
                            class="text-gray-600 hover:text-gray-900 transition-colors"
                            title="Locanto on Pinterest"
                            aria-label="Locanto on Pinterest"
                        >
                            <svg
                                class="w-8 h-8"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    d="M12 0C5.373 0 0 5.372 0 12s5.373 12 12 12c5.302 0 9.917-3.158 11.827-7.68-.09-.791-.167-2.003.035-2.868.181-.78 1.172-5.06 1.172-5.06s-.299-.599-.299-1.483c0-1.388.805-2.426 1.808-2.426.853 0 1.264.64 1.264 1.406 0 .857-.546 2.139-.827 3.326-.235.995.499 1.807 1.481 1.807 1.778 0 3.144-1.874 3.144-4.579 0-2.393-1.72-4.068-4.176-4.068-2.845 0-4.515 2.135-4.515 4.34 0 .859.331 1.781.745 2.281a.3.3 0 01.069.288l.278 1.133c.044.183.145.223.334.134 1.249-.581 2.03-2.407 2.03-3.874 0-3.154-2.292-6.052-6.608-6.052-4.51 0-7.152 3.35-7.152 6.816 0 3.754 2.338 6.084 5.705 6.084 1.112 0 2.157-.583 2.514-1.382l.683-2.789c.249-.96 1.507-2.061 2.751-1.672.749.202 1.495.789 1.995 1.435 1.098 1.687 2.576 3.128 4.625 3.128 6.075 0 10.127-5.38 10.127-10.575C23.966 5.523 18.506.477 12 0z"
                                />
                            </svg>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Copyright and Country Selector -->
            <div class="flex flex-col md:flex-row justify-between items-center pt-6 border-t border-gray-200">
                <p id="copyright" class="text-sm text-gray-600 mb-4 md:mb-0">
                    Copyright © 2006-{{ new Date().getFullYear() }} Locanto<sup>™</sup>
                </p>

                <!-- Country Selector -->
                <div class="relative" ref="countryMenuRef">
                    <button
                        @click.stop="isCountryMenuOpen = !isCountryMenuOpen"
                        class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors"
                    >
                        <img
                            :src="asset('web/images/PK.svg')"
                            :alt="selectedCountry"
                            class="w-5 h-5"
                        />
                        <span class="text-sm">{{ selectedCountry }}</span>
                        <svg
                            class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': isCountryMenuOpen }"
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
                    <!-- Country Dropdown Menu -->
                    <div
                        v-if="isCountryMenuOpen"
                        class="absolute bottom-full right-0 mb-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50 overflow-hidden"
                    >
                        <div class="py-1 max-h-64 overflow-y-auto">
                            <button
                                v-for="country in countries"
                                :key="country"
                                @click.stop="selectCountry(country)"
                                class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100 transition-colors"
                                :class="{ 'bg-blue-50 text-blue-600': selectedCountry === country }"
                            >
                                {{ country }}
                            </button>
                            <div class="border-t border-gray-200 my-1"></div>
                            <Link
                                href="/countries"
                                @click.stop="isCountryMenuOpen = false"
                                class="block px-4 py-2 text-sm text-teal-700 hover:bg-gray-100 transition-colors"
                            >
                                show all
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
