<script setup lang="ts">
import UserProfileSection from '@/components/web/pages/account/UserProfileSection.vue';
import AccountNavigation from '@/components/web/pages/account/AccountNavigation.vue';
import { usePage, router } from '@inertiajs/vue3';
import { computed, defineAsyncComponent, onMounted } from 'vue';

/** Async avoids a circular import: WebLayout lazy-loads this page for the mobile panel. */
const WebLayout = defineAsyncComponent(() => import('@/layouts/WebLayout.vue'));
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { useRoute } from '@/composables/useRoute';

const props = withDefaults(defineProps<{ asPanel?: boolean }>(), { asPanel: false });
const emit = defineEmits<{ close: [] }>();

const page = usePage();
const { route } = useRoute();
const { isMobile } = useDeviceDetection();
const user = computed(() => page.props.auth?.user);

// Redirect to my-account if not on mobile (only when used as full page)
onMounted(() => {
    if (!props.asPanel && !isMobile.value) {
        router.visit(route('my-account'), { replace: true });
    }
});

const userName = computed(() => user.value?.name || 'User');
const userEmail = computed(() => user.value?.email || '');

// Profile image: use profile_image_url from backend, or build from profile_image path
const profileImageUrl = computed(() => {
    const u = user.value as { profile_image_url?: string; profile_image?: string } | undefined;
    if (!u) return null;
    if (u.profile_image_url) return u.profile_image_url;
    if (u.profile_image) {
        const path = u.profile_image.replace(/^\//, '');
        const origin = typeof window !== 'undefined' ? window.location.origin : '';
        return `${origin}/storage/${path}`;
    }
    return null;
});

// Subscription data (for Premium display in UserProfileSection)
const activeSubscription = computed(() => user.value?.active_subscription);
const subscription = computed(() => activeSubscription.value?.subscription);
const isPremium = computed(() => {
    return activeSubscription.value &&
        subscription.value &&
        parseFloat(activeSubscription.value.price || 0) > 0;
});
const formattedEndDate = computed(() => {
    if (!activeSubscription.value?.end_date) return '—';
    const endDate = new Date(activeSubscription.value.end_date);
    const day = endDate.getDate().toString().padStart(2, '0');
    const monthNames = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];
    const month = monthNames[endDate.getMonth()];
    const year = endDate.getFullYear();
    let hours = endDate.getHours();
    const minutes = endDate.getMinutes().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12;
    const time = `${hours.toString().padStart(2, '0')}:${minutes} ${ampm}`;
    return `${day} ${month} ${year} ${time}`;
});

// Handle back navigation
const handleBack = () => {
    if (props.asPanel) {
        emit('close');
    } else if (window.history.length > 1) {
        window.history.back();
    } else {
        router.visit(route('my-account'));
    }
};
</script>

<template>
    <!-- Panel mode: render content only, full height, no WebLayout -->
    <div v-if="asPanel" class="flex flex-col w-full h-full bg-white px-4">
        <!-- Back Button - Top Left -->
        <div class="shrink-0 pt-3 ">
            <button
                @click="handleBack"
                class="text-black-dark transition-colors"
                aria-label="Go back">
                <svg width="16" height="16" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.318083 6.22234L6.46383 -1.34296e-07L8 1.55531L2.62233 7L8 12.4447L6.46383 14L0.318082 7.77766C0.114414 7.57139 -3.67213e-07 7.29166 -3.41715e-07 7C-3.16217e-07 6.70834 0.114414 6.42861 0.318083 6.22234Z"
                        fill="currentColor" />
                </svg>
            </button>
        </div>

        <div class="flex-1 container mx-auto pb-10  px-0">
            <div class="grid grid-cols-1">
                <div>
                    <div class="bg-white ">
                        <UserProfileSection
                            :user-name="userName"
                            :user-email="userEmail"
                            :profile-image-url="profileImageUrl"
                            :is-premium="isPremium"
                            :formatted-end-date="formattedEndDate"
                        />
                    </div>
                </div>
                <div>
                    <AccountNavigation :show-logout="true" />
                </div>
            </div>
        </div>
    </div>

    <!-- Full page mode: use WebLayout -->
    <WebLayout v-else :show-navbar="false" :show-search="false" :hide-mobile-header="true">
        <!-- Back Button - Top Left (Mobile Only) -->
        <div v-if="isMobile" class="fixed top-0 left-0 z-50 px-2 pt-3 pb-4 md:hidden">
            <button
                @click="handleBack"
                class="flex items-center justify-center h-8 w-8 text-black-light transition-color rounded-full "
                aria-label="Go back">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
        </div>

        <!-- Only show content on mobile devices -->
        <div v-if="isMobile" class="container mx-auto  pb-20 md:pb-6 pt-6">
            <div class="grid grid-cols-1 lg:grid-cols-3">
                <!-- Left Column: User Profile Section -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden">
                        <UserProfileSection
                            :user-name="userName"
                            :user-email="userEmail"
                            :profile-image-url="profileImageUrl"
                            :is-premium="isPremium"
                            :formatted-end-date="formattedEndDate"
                        />
                    </div>
                </div>

                <!-- Right Column: Account Navigation -->
                <div class="lg:col-span-2">
                    <AccountNavigation :show-logout="true" />
                </div>
            </div>
        </div>

        <!-- Desktop: Show loading or redirect message -->
        <div v-else class="container mx-auto px-4 py-6">
            <div class="text-center py-12">
                <p class="text-gray-600">Redirecting...</p>
            </div>
        </div>
    </WebLayout>
</template>

