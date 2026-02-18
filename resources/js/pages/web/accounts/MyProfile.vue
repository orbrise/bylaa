<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import ProfileSidebar from '@/components/web/pages/profile/ProfileSidebar.vue';
import ProfileContent from '@/components/web/pages/profile/ProfileContent.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const profileData = computed(() => page.props.profile_data ?? null);
const profileDisplay = computed(() => page.props.profile_display ?? null);
const favouriteAds = computed(() => (Array.isArray(page.props.favourite_ads) ? page.props.favourite_ads : []));
const favouriteAdsPagination = computed(() => page.props.favourite_ads_pagination ?? null);
</script>

<template>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-100 mb-2 shrink-0 bg-white border-gray-200">
                <ProfileSidebar :profile-data="(profileData as any)" />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto  py-8">
                    <!-- Page Header -->
                    <div class="mb-6">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            My Profile
                        </h1>
                        <p class="text-gray-600">
                            Manage your profile information and preferences
                        </p>
                    </div>

                    <!-- Profile Content -->
                    <ProfileContent :profile-display="profileDisplay" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>

