<script setup lang="ts">
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import PendingReviews from '@/components/web/pages/reviews/PendingReviews.vue';
import ReviewGiven from '@/components/web/pages/reviews/ReviewGiven.vue';
import ReviewReceived from '@/components/web/pages/reviews/ReviewReceived.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const { isMobile } = useDeviceDetection();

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
            <aside
                class="mb-2 hidden w-80 shrink-0 border-gray-200 bg-white lg:block"
            >
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="min-w-0 flex-1 bg-white">
                <div class="container mx-auto rounded-[5px] py-5">
                    <!-- Page Header -->
                    <div
                        class="mb-3 flex items-center gap-2 rounded-md bgc-lighter-gray p-2 md:mb-5"
                    >
                        <div v-if="!isMobile" class=" bgc-blue rounded-full p-2">
                            <!-- Bell Icon -->
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 18C0.89543 18 0 17.1046 0 16V2C0 0.89543 0.895431 0 2 0H16C17.1046 0 18 0.895431 18 2V16C18 17.1046 17.1046 18 16 18H2ZM1.125 14.875C1.125 15.9796 2.02043 16.875 3.125 16.875H14.875C15.9796 16.875 16.875 15.9796 16.875 14.875V5.375C16.875 4.27043 15.9796 3.375 14.875 3.375H3.125C2.02043 3.375 1.125 4.27043 1.125 5.375V14.875ZM9 13.5C7.77975 13.5 6.68025 13.1873 5.7015 12.5618C5.01835 12.1257 4.45176 11.5983 4.00172 10.9795C3.63119 10.4701 3.63119 9.77993 4.00172 9.27048C4.45176 8.65173 5.01835 8.12431 5.7015 7.68825C6.68025 7.06275 7.77975 6.75 9 6.75C10.2203 6.75 11.3197 7.06275 12.2985 7.68825C12.9814 8.12469 13.5479 8.65205 13.9978 9.27033C14.3686 9.77983 14.3687 10.4702 13.9981 10.9798C13.5481 11.5984 12.9815 12.1258 12.2985 12.5618C11.3197 13.1873 10.2203 13.5 9 13.5ZM9 12.5044C9.89175 12.5044 10.722 12.2959 11.4907 11.8789C11.8545 11.6816 12.1915 11.4468 12.5018 11.1745C13.1375 10.6166 13.1372 9.63364 12.5015 9.07582C12.1912 8.8036 11.8543 8.5687 11.4907 8.37113C10.722 7.95337 9.89175 7.74488 9 7.74563C8.10825 7.74638 7.278 7.95487 6.50925 8.37113C6.14509 8.56831 5.80777 8.80327 5.49729 9.07602C4.86254 9.63364 4.86349 10.6156 5.49839 11.1731C5.80897 11.4458 6.1463 11.681 6.51037 11.8789C7.27912 12.2966 8.10938 12.5055 9.00113 12.5055M9.00675 11.3805C9.35625 11.3805 9.65175 11.2579 9.89325 11.0126C10.1355 10.7674 10.2566 10.47 10.2566 10.1205C10.2566 9.77025 10.134 9.474 9.88875 9.23175C9.6435 8.991 9.34612 8.87063 8.99662 8.87063C8.64637 8.87063 8.35012 8.99288 8.10787 9.23738C7.86712 9.48263 7.74675 9.78 7.74675 10.1295C7.74675 10.4797 7.869 10.776 8.1135 11.0182C8.35875 11.2597 8.65725 11.3805 9.00675 11.3805Z" fill="white"/>
                            </svg>

                        </div>

                        <div
                            v-if="isMobile"
                            class="mb-0 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#75C8FF]/15 p-4"
                        >
                            <div
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#75C8FF]"
                            >
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 18C0.89543 18 0 17.1046 0 16V2C0 0.89543 0.895431 0 2 0H16C17.1046 0 18 0.895431 18 2V16C18 17.1046 17.1046 18 16 18H2ZM1.125 14.875C1.125 15.9796 2.02043 16.875 3.125 16.875H14.875C15.9796 16.875 16.875 15.9796 16.875 14.875V5.375C16.875 4.27043 15.9796 3.375 14.875 3.375H3.125C2.02043 3.375 1.125 4.27043 1.125 5.375V14.875ZM9 13.5C7.77975 13.5 6.68025 13.1873 5.7015 12.5618C5.01835 12.1257 4.45176 11.5983 4.00172 10.9795C3.63119 10.4701 3.63119 9.77993 4.00172 9.27048C4.45176 8.65173 5.01835 8.12431 5.7015 7.68825C6.68025 7.06275 7.77975 6.75 9 6.75C10.2203 6.75 11.3197 7.06275 12.2985 7.68825C12.9814 8.12469 13.5479 8.65205 13.9978 9.27033C14.3686 9.77983 14.3687 10.4702 13.9981 10.9798C13.5481 11.5984 12.9815 12.1258 12.2985 12.5618C11.3197 13.1873 10.2203 13.5 9 13.5ZM9 12.5044C9.89175 12.5044 10.722 12.2959 11.4907 11.8789C11.8545 11.6816 12.1915 11.4468 12.5018 11.1745C13.1375 10.6166 13.1372 9.63364 12.5015 9.07582C12.1912 8.8036 11.8543 8.5687 11.4907 8.37113C10.722 7.95337 9.89175 7.74488 9 7.74563C8.10825 7.74638 7.278 7.95487 6.50925 8.37113C6.14509 8.56831 5.80777 8.80327 5.49729 9.07602C4.86254 9.63364 4.86349 10.6156 5.49839 11.1731C5.80897 11.4458 6.1463 11.681 6.51037 11.8789C7.27912 12.2966 8.10938 12.5055 9.00113 12.5055M9.00675 11.3805C9.35625 11.3805 9.65175 11.2579 9.89325 11.0126C10.1355 10.7674 10.2566 10.47 10.2566 10.1205C10.2566 9.77025 10.134 9.474 9.88875 9.23175C9.6435 8.991 9.34612 8.87063 8.99662 8.87063C8.64637 8.87063 8.35012 8.99288 8.10787 9.23738C7.86712 9.48263 7.74675 9.78 7.74675 10.1295C7.74675 10.4797 7.869 10.776 8.1135 11.0182C8.35875 11.2597 8.65725 11.3805 9.00675 11.3805Z" fill="white"/>
                            </svg>

                            </div>
                        </div>

                        <div>
                            <h1 class="text-nlarge xxl:text-large text-black-light">
                            Reviews
                            </h1>

                            <p
                                class="text-xsmall md:text-small xxl:text-nsmall text-gray-normal"
                            >
                            View feedback about you and your ads and share
                            your thoughts on how others are doing by
                            leaving reviews.
                            </p>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-graylightest">
                        <nav class="flex space-x-7">
                            <button
                                v-for="tab in tabs"
                                :key="tab.id"
                                @click="activeTab = tab.id"
                                :class="[
                                    'text-small md:text-normal  border-b-2   py-4 transition-colors',
                                    activeTab === tab.id
                                        ? '  border-orange text-orange'
                                        : 'text-black-light border-transparent',
                                ]"
                            >
                                {{ tab.label }}
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content -->
                    <div class="mt-6">
                        <component
                            :is="
                                tabs.find((t) => t.id === activeTab)?.component
                            "
                        />
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
