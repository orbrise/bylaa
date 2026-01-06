<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import ReviewReceived from '@/components/web/pages/reviews/ReviewReceived.vue';
import ReviewGiven from '@/components/web/pages/reviews/ReviewGiven.vue';
import PendingReviews from '@/components/web/pages/reviews/PendingReviews.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { asset } from '@/lib/utils';

const activeTab = ref('received');

const tabs = [
    { id: 'received', label: 'Reviews Received', component: ReviewReceived },
    { id: 'given', label: 'Reviews Given', component: ReviewGiven },
    { id: 'pending', label: 'Pending Reviews', component: PendingReviews },
];
</script>

<template>
    <Head title="My Reviews" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-100 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto px-3 py-5">
                    <!-- Page Header -->
                    <div class="mb-6 flex bg-gray-50 py-3 px-1 rounded-md items-center space-x-3">
                        <div class="bgc-aed-btn p-2 rounded-full">
                            <img :src="asset('assets/web/images/reviews.png')" class="h-5" alt="Reviews" />
                        </div>
                        <div>
                            <h1 class="text-large font-semibold text-bgc-light">My Reviews</h1>
                            <p class="font-medium text-normal text-bgc-darker">
                                Manage and view all your reviews
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-8">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                @click="activeTab = tab.id"
                                :class="[
                                    'py-4 px-1 text-sm font-medium transition-colors border-b-2',
                                    activeTab === tab.id
                                        ? 'border-red-600 text-red-600'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                ]">
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="mt-6">
                        <component :is="tabs.find(t => t.id === activeTab)?.component" />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

