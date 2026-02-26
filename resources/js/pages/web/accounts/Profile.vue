<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import UserProfileSection from '@/components/web/pages/account/UserProfileSection.vue';
import AccountNavigation from '@/components/web/pages/account/AccountNavigation.vue';
import { usePage, router } from '@inertiajs/vue3';
import { computed, onMounted } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { useRoute } from '@/composables/useRoute';

const page = usePage();
const { route } = useRoute();
const { isMobile } = useDeviceDetection();
const user = computed(() => page.props.auth?.user);

// Redirect to my-account if not on mobile
onMounted(() => {
    if (!isMobile.value) {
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

// Handle back navigation
const handleBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        // If no history, go to my-account
        router.visit(route('my-account'));
    }
};
</script>

<template>
    <WebLayout :show-navbar="false" :show-search="false" :hide-mobile-header="true">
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
                        />
                    </div>
                </div>

                <!-- Right Column: Account Navigation -->
                <div class="lg:col-span-2">
                    <AccountNavigation />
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

