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
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container rounded-[5px] mx-auto px-3 py-5">
                    <!-- Page Header -->
                    <div class="mb-5 flex gap-1  bg-slate-50 p-3 rounded-md items-center ">
                        <div class=" bgc-blue p-2 rounded-full ">
                            <!-- Bell Icon -->
                            <svg width="20" height="20" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M2 16C0.895431 16 0 15.1046 0 14V2C0 0.895431 0.895431 0 2 0H14C15.1046 0 16 0.895431 16 2V14C16 15.1046 15.1046 16 14 16H2ZM1 13C1 14.1046 1.89543 15 3 15H13C14.1046 15 15 14.1046 15 13V5C15 3.89543 14.1046 3 13 3H3C1.89543 3 1 3.89543 1 5V13ZM8 12C6.91533 12 5.938 11.722 5.068 11.166C4.49386 10.7995 4.01233 10.3604 3.62343 9.84879C3.24224 9.34729 3.24224 8.65271 3.62343 8.15121C4.01233 7.63955 4.49386 7.20048 5.068 6.834C5.938 6.278 6.91533 6 8 6C9.08467 6 10.062 6.278 10.932 6.834C11.5059 7.20078 11.9873 7.63979 12.3761 8.15105C12.7576 8.65262 12.7577 9.34744 12.3763 9.84909C11.9875 10.3606 11.506 10.7996 10.932 11.166C10.062 11.722 9.08467 12 8 12ZM8 11.115C8.79267 11.115 9.53067 10.9297 10.214 10.559C10.4912 10.4086 10.751 10.2337 10.9933 10.0343C11.6463 9.49693 11.646 8.50335 10.993 7.96591C10.7508 7.76655 10.4911 7.59158 10.214 7.441C9.53067 7.06967 8.79267 6.88433 8 6.885C7.20733 6.88567 6.46933 7.071 5.786 7.441C5.50834 7.59134 5.24824 7.76639 5.0057 7.96615C4.35352 8.50329 4.3545 9.49588 5.00669 10.033C5.2493 10.2328 5.5094 10.4081 5.787 10.559C6.47033 10.9303 7.20833 11.116 8.001 11.116M8.006 10.116C8.31667 10.116 8.57933 10.007 8.794 9.789C9.00933 9.571 9.117 9.30667 9.117 8.996C9.117 8.68467 9.008 8.42133 8.79 8.206C8.572 7.992 8.30767 7.885 7.997 7.885C7.68567 7.885 7.42233 7.99367 7.207 8.211C6.993 8.429 6.886 8.69333 6.886 9.004C6.886 9.31533 6.99467 9.57867 7.212 9.794C7.43 10.0087 7.69533 10.116 8.006 10.116Z"
                                    fill="white" />
                            </svg>


                        </div>
                        <div>
                            <h1 class="text-large  text-black-light">Notification Centre</h1>
                            <p class="text-sm text-gray-lighter">
                                View feedback about you and your ads and share your thoughts on how others are doing by
                                leaving reviews.
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-8">
                            <button v-for="tab in tabs" :key="tab.id" @click="activeTab = tab.id" :class="[
                                'py-4 px-1 text-md  transition-colors border-b-2',
                                activeTab === tab.id
                                    ? 'border-orange text-orange'
                                    : 'border-transparent text-black-light',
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
