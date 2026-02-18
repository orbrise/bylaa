<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

defineProps<{
    followersList: Array<{ id: number; name: string; profile_image_url?: string | null; initial: string }>;
    followersCount: number;
}>();
</script>

<template>
    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">
                View my followers
            </h3>
            <Link
                href="/my-profile/followers"
                class="text-sm text-blue-600 hover:text-blue-700 font-medium"
            >
                See all
            </Link>
        </div>

        <!-- Followers List -->
        <div class="space-y-3">
            <div
                v-for="follower in followersList.slice(0, 3)"
                :key="follower.id"
                class="flex items-center space-x-3"
            >
                <!-- Avatar -->
                <div
                    class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-sm font-semibold text-gray-600 shrink-0 overflow-hidden"
                >
                    <img
                        v-if="follower.profile_image_url"
                        :src="follower.profile_image_url"
                        :alt="follower.name"
                        class="w-full h-full object-cover"
                    />
                    <span v-else>{{ follower.initial }}</span>
                </div>

                <!-- Name -->
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">
                        {{ follower.name }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Count -->
        <div class="mt-4 pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600 text-center">
                Total: <span class="font-semibold text-gray-900">{{ followersCount }}</span> followers
            </p>
        </div>
    </div>
</template>

