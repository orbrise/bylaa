<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const props = withDefaults(
    defineProps<{
        profileData?: {
            profile_image_url?: string | null;
            registered_at?: string | null;
            followers_count: number;
            rating: number;
        } | null;
    }>(),
    { profileData: null }
);

const userName = computed(() => user.value?.name || 'User');
const userInitial = computed(() => userName.value.charAt(0).toUpperCase());

const displayName = computed(() => user.value?.name || user.value?.username || 'User');
const registeredDate = computed(() => props.profileData?.registered_at ?? '—');
const rating = computed(() => props.profileData?.rating ?? 0);
const followers = computed(() => props.profileData?.followers_count ?? 0);
const profileImageUrl = computed(() => props.profileData?.profile_image_url ?? null);
const isOnline = computed(() => true);
</script>

<template>
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 relative overflow-hidden">
        <!-- Gradient Background Pattern -->
        <div
            class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-br from-blue-50 via-white to-blue-50 opacity-50"
        ></div>

        <div class="text-center relative z-10">
            <!-- Avatar -->
            <div
                class="w-24 h-24 rounded-full mx-auto mb-4 flex items-center justify-center relative overflow-hidden bg-yellow-200 shrink-0"
            >
                <img
                    v-if="profileImageUrl"
                    :src="profileImageUrl"
                    :alt="userName"
                    class="w-full h-full object-cover"
                />
                <div v-else class="text-4xl font-bold text-gray-600">
                    {{ userInitial }}
                </div>
            </div>

            <!-- User name -->
            <div
                class="text-2xl font-bold text-blue-900 mb-6 underline decoration-2 underline-offset-2"
            >
                {{ displayName }}
            </div>

            <!-- Info Row -->
            <div class="flex items-center justify-center space-x-6 mb-6">
                <!-- Registration Date -->
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-800 mb-1">
                        {{ registeredDate }}
                    </div>
                    <div class="text-xs text-gray-500">Registered</div>
                </div>

                <!-- Rating -->
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-800 mb-1">
                        {{ rating.toFixed(1) }}
                    </div>
                    <div class="text-xs text-gray-500">Rating</div>
                </div>

                <!-- Followers -->
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-800 mb-1">
                        {{ followers }}
                    </div>
                    <div class="text-xs text-gray-500">Followers</div>
                </div>
            </div>

            <!-- Online Status -->
            <div
                class="w-full flex items-center justify-center space-x-2 px-4 py-2 border border-gray-300 bg-white rounded-lg"
            >
                <div
                    class="w-2 h-2 rounded-full bg-green-500"
                ></div>
                <span class="text-sm text-gray-800 font-medium">
                    Online
                </span>
            </div>
        </div>
    </div>
</template>

