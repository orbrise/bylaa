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
    <div class="flex flex-col md:flex-row justify-center gap-12 mb-8">
        <!-- Free Account -->
        <div class="border border-gray-200 rounded-lg p-6 bg-white w-96">
            <h3 class="text-2xlarge font-semibold text-slate-600 mb-1">Free Account</h3>
            <p class="text-xlarge font-medium text-slate-400 mb-4">Explore basic features</p>
            <div class="text-4xlarge font-bold text-slate-600 mb-4">
                AED 0.00 <span class="text-normal font-medium text-slate-400">Forever</span>
            </div>
            <button
                class="w-full py-2.5 px-4 border-2 border-gray-300 rounded-lg text-2xlarge text-slate-600 font-semibold hover:bg-gray-50 transition-colors mb-4">
                Get Started
            </button>
            <div class="space-y-2 mb-4">
                <p class="text-2xlarge font-medium text-slate-600 mb-2">What you get:</p>
                <div v-for="(feature, index) in freeAccountFeatures" :key="index"
                    class="flex items-center gap-2 pb-2 text-xlarge font-medium text-gray-light">
                    <img :src="asset('assets/web/images/tick.png')" class="" />
                    <span>{{ feature }}</span>
                </div>
            </div>
            <button href="#" class="text-large font-medium text-sky-400 hover:underline pt-21 ">View all
                benefit</button>
        </div>

        <!-- Premium Account -->
        <div class="border border-gray-200 rounded-lg p-6  w-96">
            <h3 class="text-2xlarge font-semibold text-slate-600 mb-1">Premium</h3>
            <p class="text-xlarge font-medium text-slate-400 mb-4">Best for getting noticed</p>
            <div class="text-4xlarge font-bold text-slate-600 mb-4">
                AED {{ currentPrice.toFixed(2) }} <span class="text-normal font-medium text-slate-400">/month</span>
            </div>
            <Link
                :href="route('cart')"
                class="w-full py-2.5 px-4 rounded-lg text-2xlarge text-white font-semibold bgc-aed-btn transition-colors mb-4 inline-block text-center">
                Get Started
            </Link>
            <div class="space-y-2 mb-4">
                <p class="text-2xlarge font-medium text-slate-600 mb-2">All free benefits, plus:</p>
                <div v-for="(feature, index) in premiumFeatures" :key="index"
                    class="flex items-center gap-2 pb-2 text-xlarge font-medium text-gray-light">
                    <img :src="asset('assets/web/images/tick.png')" class="" />
                    <span>{{ feature }}</span>
                </div>
            </div>
            <a href="#" class="text-large font-medium text-sky-400 hover:underline">View all benefit</a>
        </div>
    </div>
</template>
