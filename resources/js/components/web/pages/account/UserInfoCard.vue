<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const userName = computed(() => user.value?.name || 'User');
const userEmail = computed(() => user.value?.email || '');
const userInitial = computed(() => userName.value.charAt(0).toUpperCase());
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <!-- Upgrade Banner -->
        <div class="bgc-dark relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg
                    class="w-full h-full"
                    viewBox="0 0 400 100"
                    preserveAspectRatio="none"
                >
                    <path
                        d="M0,50 Q100,30 200,50 T400,50 L400,0 L0,0 Z"
                        fill="white"
                    />
                </svg>
            </div>
            <Link
                href="/premium"
                class="relative flex items-center justify-center space-x-2 p-3 text-white hover:bgc-darkest transition-colors"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                    />
                </svg>
                <span class="font-semibold">Upgrade to Premium Account!</span>
            </Link>
        </div>

        <!-- User Info Section -->
        <div class="p-6 text-center">
            <!-- Avatar -->
            <div class="flex justify-center mb-4">
                <div
                    class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-3xl font-bold text-gray-600 border-4 border-white shadow-md"
                >
                    {{ userInitial }}
                </div>
            </div>

            <!-- Username -->
            <h3 class="text-lg font-semibold text-gray-900 mb-1">
                {{ userName }}
            </h3>

            <!-- Email -->
            <p class="text-sm text-gray-600 mb-6">
                {{ userEmail }}
            </p>

            <!-- View Profile Button -->
            <Link
                href="/my-profile"
                class="inline-block px-6 py-2 border-2 border-blue-700 text-blue-700 rounded-lg font-medium hover:bg-blue-50 transition-colors"
            >
                View my profile
            </Link>
        </div>
    </div>
</template>

