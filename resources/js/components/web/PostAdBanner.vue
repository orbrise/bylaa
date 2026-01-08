<template>
    <div class="bg-linear-to-r from-[#1ABCFE1A] to-[#F24E1E1A] rounded-xl p-6 md:p-8 lg:p-10 shadow-sm">
        <!-- Main Content -->
        <div class="flex flex-col text-start items-start gap-6 lg:gap-3 w-full">
            <!-- Left Section - Text Content -->
            <div class="flex gap-2 text-start items-center">
                <img class="text-white" :src="asset('web/images/Car.logo.png')">
                <h2 class="text-xxlarge font-medium text-black-light">
                    Have a car to sell?
                </h2>
            </div>

            <!-- Right Section - Input and Button -->
            <div class="flex flex-col sm:flex-row gap-3 w-full">
                <!-- Input Field -->
                <div class="flex-1 lg:flex-initial w-full">
                    <input type="text" placeholder="Enter your title and post your ad"
                        class="w-full px-4 py-3 bg-white rounded-md border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none text-normal placeholder-slate-600/50" />
                </div>

                <!-- Post Free Ad Button -->
                <div class="shrink-0">
                    <Link :href="route('post')"
                        class="bgc-header-btn border rounded-md border-gray-600/50 font-medium text-white text-normal items-center gap-2 px-6 flex justify-center py-3 whitespace-nowrap">
                        <img class="text-white" :src="asset('web/images/postad-white.png')">
                        Post Free Ad
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
// Component logic here if needed
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
const { route } = useRoute();
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
