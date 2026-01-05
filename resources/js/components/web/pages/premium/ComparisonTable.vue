<script setup lang="ts">
import { asset } from '@/lib/utils';

interface ComparisonFeature {
    name: string;
    free: boolean | string;
    premium: boolean | string;
}

interface Props {
    comparisonFeatures: ComparisonFeature[];
    currentPrice: number;
}

const props = defineProps<Props>();
</script>

<template>
    <div class="pt-5 py-10">
        <div class="text-center mb-8">
            <h3 class="font-semibold text-[40px] text-neutral-700 text-center mb-2">Compare Premium Benefits</h3>
            <p class="text-2xlarge font-semibold text-slate-600 text-center">Pick the account that's right for you!</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-300">
                        <th class="text-left py-4 px-6 font-medium text-2xlarge text-slate-600 bg-gray-50">What you get:</th>
                        <th class="text-start py-4 px-6 font-bold text-lg text-gray-900 bg-gray-50">
                            <div class="text-2xlarge font-semibold text-slate-600 mb-1">Free Account</div>
                            <div class="text-xlarge font-medium text-slate-400 mb-2">Explore basic features</div>
                            <div class="text-4xlarge font-bold text-slate-600 mb-2">
                                AED 0.00 <span class="text-normal font-medium text-slate-400">Forever</span>
                            </div>
                            <button
                                class="w-full py-2.5 px-4 border-2 border-gray-300 rounded-lg text-2xlarge text-slate-600 font-semibold hover:bg-gray-50 transition-colors">
                                Get Started
                            </button>
                        </th>
                        <th class="text-center py-4 px-6 font-bold text-lg text-gray-900 bg-blue-50">
                            <div class="text-2xlarge font-semibold text-slate-600 mb-1">Premium</div>
                            <div class="text-xlarge font-medium text-slate-400 mb-2">Best for getting noticed</div>
                            <div class="text-4xlarge font-bold text-slate-600 mb-2">
                                AED {{ currentPrice.toFixed(2) }} <span class="text-normal font-medium text-slate-400">/month</span>
                            </div>
                            <button
                                class="w-full py-2.5 px-4 rounded-lg text-2xlarge text-white font-semibold bgc-aed-btn transition-colors">
                                Get Started
                            </button>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="(feature, index) in comparisonFeatures"
                        :key="index"
                        class="border-b border-gray-200 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 text-xlarge font-medium text-slate-600">{{ feature.name }}</td>
                        <td class="py-4 px-6 text-center">
                            <span v-if="feature.free === false" class="text-gray-400 text-xl">—</span>
                            <span
                                v-else-if="feature.free === true"
                                class="text-green-600 inline-flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span v-else class="text-xlarge text-slate-600 font-medium">{{ feature.free }}</span>
                        </td>
                        <td class="py-4 px-6 text-center bg-blue-50/30">
                            <img
                                v-if="feature.premium === false"
                                class="text-gray-400 text-xl"
                                :src="asset('assets/web/images/dash.png')"
                                alt="" />
                            <span
                                v-else-if="feature.premium === true"
                                class="text-green-600 inline-flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2.5"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <span v-else class="text-xlarge text-slate-600 font-medium">{{ feature.premium }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

