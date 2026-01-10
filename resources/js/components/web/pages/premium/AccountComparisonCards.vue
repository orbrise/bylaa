<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';

interface Props {
    freeAccountFeatures: string[];
    premiumFeatures: string[];
    currentPrice: number;
}

const props = defineProps<Props>();
const { route } = useRoute();
</script>

<template>
    <div class="flex flex-col md:flex-row justify-center gap-12 mb-4">
        <!-- Free Account -->
        <div class="border border-gray-200 rounded-lg px-6 py-3 bg-white w-96 mx-auto ">
            <h3 class="  text-xlarge  md:text-xxlarge font-medium text-black-light mb-1">Free Account</h3>
            <p class=" text-small  md:text-normal text-gray-light mb-2">Explore basic features</p>
            <div class=" text-xxlarge md:text-2xlarge font-semibold text-black-light mb-2">
                AED 0.00 <span class="  text-small md:text-normal  text-gray-light">Forever</span>
            </div>
            <button
                class="w-full  py-1.5 md:py-2.5 px-4 border-2 border-gray-300 rounded-lg  text-large md:text-xlarge text-black-light font-medium hover:bg-gray-50 transition-colors mb-4">
                Get Started
            </button>
            <div class="space-y-2 mb-4">
                <p class=" text-nlarge md:text-xlarge text-black-light mb-2">What you get:</p>
                <div v-for="(feature, index) in freeAccountFeatures" :key="index"
                    class="flex items-center  gap-1 md:gap-2 pb-1 text-nsmall  md:text-normal text-gray-light">
                    <img :src="asset('assets/web/images/tick.png')" class="" />
                    <span>{{ feature }}</span>
                </div>
            </div>
            <button href="#" class=" text-nsmall md:text-normal text-blue hover:underline pt-16 ">View all
                benefit</button>
        </div>

        <!-- Premium Account -->
        <div class="border border-gray-200 rounded-lg px-6 py-3  w-96 mx-auto">
            <h3 class=" text-xlarge  md:text-xxlarge font-medium text-black-light mb-1">Premium</h3>
            <p class="text-small  md:text-normal text-gray-light mb-2">Best for getting noticed</p>
            <div class="text-xxlarge md:text-2xlarge font-semibold text-black-light mb-2">
                AED {{ currentPrice.toFixed(2) }} <span class="text-small md:text-normal text-gray-light">/month</span>
            </div>
            <Link :href="route('cart')"
                class="w-full py-1.5 md:py-2.5 px-4 rounded-lg text-large md:text-xlarge text-white font-medium bgc-blue transition-colors mb-4 inline-block text-center">
                Get Started
            </Link>
            <div class="space-y-2 mb-4">
                <p class="text-nlarge md:text-xlarge text-black-light mb-2">All free benefits, plus:</p>
                <div v-for="(feature, index) in premiumFeatures" :key="index"
                    class="flex items-center gap-1 md:gap-2 pb-1 text-nsmall  md:text-normal text-gray-light">
                    <img :src="asset('assets/web/images/tick.png')" class="" />
                    <span>{{ feature }}</span>
                </div>
            </div>
            <a href="#" class="text-nsmall md:text-normal text-blue hover:underline">View all benefit</a>
        </div>
    </div>
</template>
