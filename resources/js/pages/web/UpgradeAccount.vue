<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import DurationSelector from '@/components/web/pages/premium/DurationSelector.vue';
import AccountComparisonCards from '@/components/web/pages/premium/AccountComparisonCards.vue';
import ComparisonTable from '@/components/web/pages/premium/ComparisonTable.vue';
import { usePremiumAccount } from '@/composables/usePremiumAccount';
import { Head } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

const { selectedDuration, currentPrice, freeAccountFeatures, premiumFeatures, comparisonFeatures, durationPrices } =
    usePremiumAccount();
</script>

<template>
    <Head title="Upgrade Your Account" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
          

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto px-3 py-5">
                    <!-- Page Header -->
                    <div class="mb-6 flex bg-gray-50 py-3 px-1 rounded-md items-center space-x-3">
                        <div class="bgc-aed-btn p-2 rounded-full">
                            <img :src="asset('assets/web/images/world.png')" class="h-5" alt="World" />
                        </div>
                        <div>
                            <h1 class="text-large font-semibold text-bgc-light">Upgrade Your Account</h1>
                            <p class="font-medium text-normal text-bgc-darker">
                                More trust & visibility with a Premium Account
                            </p>
                        </div>
                    </div>

                    <!-- Premium Account Content -->
                    <div class="bg-white">
                        <!-- Header Section -->
                        <div class="text-center mb-8">
                            <h2 class="font-semibold text-[40px] text-neutral-700 mb-2">
                                More trust & visibility with a Premium Account
                            </h2>
                            <p class="text-2xlarge font-semibold text-slate-600">
                                Everything you need to meet people and stay connected!
                            </p>
                        </div>

                        <!-- Duration Selection -->
                        <DurationSelector
                            v-model="selectedDuration"
                            :duration-prices="durationPrices" />

                        <!-- Account Comparison Cards -->
                        <AccountComparisonCards
                            :free-account-features="freeAccountFeatures"
                            :premium-features="premiumFeatures"
                            :current-price="currentPrice" />

                        <!-- Detailed Comparison Table -->
                        <ComparisonTable
                            :comparison-features="comparisonFeatures"
                            :current-price="currentPrice" />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

