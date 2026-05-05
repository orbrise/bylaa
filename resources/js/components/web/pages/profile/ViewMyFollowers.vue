<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

defineProps<{
    followersList: Array<{ id: number; name: string; profile_image_url?: string | null; initial: string }>;
    followersCount: number;
}>();
</script>

<template>
    <div class="bg-white border border-gray-normal rounded-lg p-4 md:p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-normal font-medium text-black-dark">
                View my followers
            </h3>
            <Link
                :href="route('my-account.following')"
                class="text-small text-blue "
            >
                See all
            </Link>
        </div>

        <!-- Followers List -->
        <div class="space-y-3">
            <div
                v-for="follower in followersList.slice(0, 3)"
                :key="follower.id"
                class="flex items-center space-x-2"
            >
                <!-- Avatar -->
                <div
                    class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center text-sm font-semibold text-gray-600 shrink-0 overflow-hidden"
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
                    <p class="text-normal font-medium text-blue truncate">
                        {{ follower.name }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Count -->
        <div class="mt-4 pt-4 border-t border-gray-normal">
            <p class="text-normal text-pcity text-center">
                Total: <span class="font-semibold text-black-dark">{{ followersCount }}</span> followers
            </p>
        </div>
    </div>
</template>

