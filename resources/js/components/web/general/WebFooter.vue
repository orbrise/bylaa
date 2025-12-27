<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';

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
    const target = event.target as HTMLElement;
    
    // Don't interfere with Inertia Link clicks - check if clicked element is a link or inside a link
    if (target.closest('a[href]')) {
        return;
    }
    
    if (
        countryMenuRef.value &&
        !countryMenuRef.value.contains(event.target as Node)
    ) {
        isCountryMenuOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});


</script>

<template>
    <footer class="mt-auto border-t border-gray-200 bg-gray-50">
        <!-- Mobile Post Ad Button -->
        <div class="bgc-dark hover:bgc-darkest">
            <div class="container mx-auto px-8">
                <Link
                    href="/post"
                    class="flex w-full items-center justify-between rounded-md bg-inherit px-4 py-3 font-medium text-white transition-colors "
                >
                    <span>Post free ad</span>
                    <svg
                        class="h-5 w-5"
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
                </Link>
            </div>
        </div>
        <div className=" bg-neutral-600 ">
            <div class="container mx-auto lg:pl-13 px-6 sm:px-6 lg:px-8">
                <nav class="mb-8 grid grid-cols-2 justify-between ">
                    <!-- Information Section -->
                    <div>
                        <div class="py-3 font-semibold text-white">
                            Information
                        </div>
                        <ul class="space-y-2 text-sm pb-4">
                            <li>
                                <a
                                    href="https://www.yalwa.info/en/about/"
                                    target="_blank"
                                    rel="nofollow noopener"
                                    class="text-white hover:underline"
                                >
                                    About Us
                                </a>
                            </li>
                            <li>
                                <Link
                                    href="/info/terms"
                                    class="text-white transition-colors hover:underline"
                                >
                                    Terms of Use
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/info/privacy"
                                    class="text-white hover:underline"
                                >
                                    Privacy Policy
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/info/safer-trading"
                                    rel="noopener"
                                    class="text-white hover:underline"
                                >
                                    Safety Tips
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/run/faq"
                                    class="text-white hover:underline"
                                >
                                    Help Centre
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/run/faq_contact"
                                    rel="nofollow"
                                    class="text-white hover:underline"
                                >
                                    Contact
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/info/accessibility"
                                    class="text-white hover:underline "
                                >
                                    Simple Language and Accessibility
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Features Section -->
                    <div>
                        <div class="py-3 font-semibold text-white">
                            Features
                        </div>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <Link
                                    href="/info/premium"
                                    target="_blank"
                                    rel="nofollow noopener"
                                    class="text-white hover:underline"
                                >
                                    Promote your ad
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/info/account-upgrade"
                                    rel="nofollow"
                                    class="text-white hover:underline"
                                >
                                    Premium Account
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/info/international"
                                    class="text-white hover:underline"
                                >
                                    International
                                </Link>
                            </li>
                            <li>
                                <Link
                                    href="/run/word"
                                    target="_blank"
                                    class="text-white hover:underline "
                                >
                                    Promote us on your website!
                                </Link>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Social Media Links -->
        <nav class="mb-8">
            <ul class="flex justify-center gap-1">
                <li>
                    <a
                        href="https://www.facebook.com/locanto"
                        target="_blank"
                        rel="nofollow noopener"
                        class="text-blue-900"
                        title="Locanto on Facebook"
                        aria-label="Locanto on Facebook"
                    >
                        <svg
                            class="h-8 w-8"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                fill-rule="evenodd"
                                clip-rule="evenodd"
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                            />
                        </svg>
                    </a>
                </li>
                <li>
                    <a
                        href="https://twitter.com/locanto"
                        target="_blank"
                        rel="nofollow noopener"
                        class="text-blue-400"
                        title="Locanto on Twitter"
                        aria-label="Locanto on Twitter"
                    >
                        <svg
                            class="h-8 w-8"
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
                        class="text-red-600"
                        title="Locanto on Pinterest"
                        aria-label="Locanto on Pinterest"
                    >
                        <svg
                            class="h-9 w-9"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                d="M5.69373 17.3488C5.58145 16.327 5.66114 15.3484 5.8857 14.4022L6.7912 10.5237C6.6427 10.0524 6.53042 9.51268 6.53042 8.97302C6.53042 7.71376 7.14253 6.81431 8.10236 6.81431C8.76878 6.81431 9.25776 7.27483 9.25776 8.16349C9.25776 8.44414 9.1998 8.76074 9.08752 9.12053L8.69274 10.4121C8.61305 10.6604 8.58046 10.8943 8.58046 11.0993C8.58046 11.9988 9.27225 12.5061 10.1524 12.5061C11.7243 12.5061 12.8471 10.8871 12.8471 8.78593C12.8471 6.44733 11.3078 4.95063 9.0332 4.95063C6.49781 4.95063 4.88966 6.59124 4.88966 8.87587C4.88966 9.79693 5.17218 10.6532 5.72635 11.236C5.54524 11.5383 5.35327 11.5958 5.0599 11.5958C4.15441 11.5958 3.29237 10.3258 3.29237 8.59525C3.29237 5.60545 5.7046 3.22007 9.08752 3.22007C12.6407 3.22007 14.8718 5.681 14.8718 8.71758C14.8718 11.7757 12.6986 14.0712 10.3552 14.0712C9.42799 14.0712 8.61305 13.679 8.0444 12.9702L7.58079 14.8375C7.33088 15.8053 6.9578 16.7156 6.35656 17.5934C7.20411 17.8525 8.0444 18 9.05131 18C14.0532 18 18.1062 13.974 18.1062 9.0054C18.1062 4.03677 14.0569 0 9.05493 0C4.05299 0 0 4.02599 0 8.9946C0 12.7616 2.33256 16.0104 5.69373 17.3488Z"
                            />
                        </svg>
                    </a>
                </li>
            </ul>
            <p className="text-center text-[8px] text-gray-600 pt-5 ">Copyright © 2006-2025 bylaa</p>
        </nav>
    </footer>
</template>
