<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
</script>

<template>
    <div class=" border border-gray-200 rounded-lg p-4 space-y-3">
        <!-- Post a free ad Button -->
        <Link :href="route('post')"
            class=" border  border-gray-lighter  flex items-center justify-between px-4 py-2 rounded-md transition-all hover:shadow-md group">
            <div class="flex items-center  mx-auto ">
                <div class="w-8 h-8  flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M0 3.27273C0 2.40475 0.344804 1.57231 0.95856 0.95856C1.57231 0.344804 2.40475 0 3.27273 0H15.6364C16.5043 0 17.3368 0.344804 17.9505 0.95856C18.5643 1.57231 18.9091 2.40475 18.9091 3.27273V9.66691C18.3709 9.18469 17.7565 8.79494 17.0909 8.51346V3.27273C17.0909 2.88696 16.9377 2.51699 16.6649 2.24421C16.3921 1.97143 16.0221 1.81818 15.6364 1.81818H3.27273C2.88696 1.81818 2.51699 1.97143 2.24421 2.24421C1.97143 2.51699 1.81818 2.88696 1.81818 3.27273V15.6364C1.81818 16.0221 1.97143 16.3921 2.24421 16.6649C2.51699 16.9377 2.88696 17.0909 3.27273 17.0909H8.51346C8.79494 17.7565 9.18469 18.3709 9.66691 18.9091H3.27273C2.40475 18.9091 1.57231 18.5643 0.95856 17.9505C0.344804 17.3368 0 16.5043 0 15.6364V3.27273ZM14.5455 20C15.9921 20 17.3795 19.4253 18.4024 18.4024C19.4253 17.3795 20 15.9921 20 14.5455C20 13.0988 19.4253 11.7114 18.4024 10.6885C17.3795 9.66558 15.9921 9.09091 14.5455 9.09091C13.0988 9.09091 11.7114 9.66558 10.6885 10.6885C9.66558 11.7114 9.09091 13.0988 9.09091 14.5455C9.09091 15.9921 9.66558 17.3795 10.6885 18.4024C11.7114 19.4253 13.0988 20 14.5455 20ZM15.2727 11.0909V13.8182H18C18.1447 13.8182 18.2834 13.8756 18.3857 13.9779C18.488 14.0802 18.5455 14.219 18.5455 14.3636C18.5455 14.5083 18.488 14.647 18.3857 14.7493C18.2834 14.8516 18.1447 14.9091 18 14.9091H15.2727V17.6364C15.2727 17.781 15.2153 17.9198 15.113 18.0221C15.0107 18.1244 14.8719 18.1818 14.7273 18.1818C14.5826 18.1818 14.4439 18.1244 14.3416 18.0221C14.2393 17.9198 14.1818 17.781 14.1818 17.6364V14.9091H11.4545C11.3099 14.9091 11.1711 14.8516 11.0689 14.7493C10.9666 14.647 10.9091 14.5083 10.9091 14.3636C10.9091 14.219 10.9666 14.0802 11.0689 13.9779C11.1711 13.8756 11.3099 13.8182 11.4545 13.8182H14.1818V11.0909C14.1818 10.9462 14.2393 10.8075 14.3416 10.7052C14.4439 10.6029 14.5826 10.5455 14.7273 10.5455C14.8719 10.5455 15.0107 10.6029 15.113 10.7052C15.2153 10.8075 15.2727 10.9462 15.2727 11.0909Z"
                            fill="#445F77" />
                    </svg>

                </div>
                <span class="text-small text-bgc-light ">Post a free ad</span>
            </div>
            <svg width="7" height="11" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M-4.37825e-08 11.0023C-2.61613e-08 11.4054 0.24375 11.771 0.61875 11.9273C0.99375 12.0835 1.42188 11.996 1.70625 11.7085L6.70625 6.70853C7.09687 6.3179 7.09687 5.68353 6.70625 5.2929L1.70625 0.292904C1.41875 0.00540346 0.990625 -0.078971 0.615625 0.0772791C0.240625 0.233529 -4.98518e-07 0.599154 -4.80896e-07 1.00228L-4.37825e-08 11.0023Z"
                    fill="#445F77" />
            </svg>

        </Link>

        <!-- Dating Button -->
        <!-- <Link
            :href="route('listing', { slug: 'dating' })"
            class="flex items-center justify-between px-4 py-3 rounded-lg text-white font-medium transition-all hover:shadow-md group"
            style="background: linear-gradient(to right, #ec4899, #f97316);"
        >
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                    <svg
                        class="w-5 h-5 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"
                        />
                    </svg>
                </div>
                <span>Dating</span>
            </div>
            <svg
                class="w-5 h-5 transition-transform group-hover:translate-x-1"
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
        </Link> -->
    </div>
</template>
