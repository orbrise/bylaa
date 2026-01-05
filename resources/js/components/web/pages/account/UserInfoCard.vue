<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const userName = computed(() => user.value?.name || 'User');
const userEmail = computed(() => user.value?.email || '');
const userInitial = computed(() => userName.value.charAt(0).toUpperCase());
</script>

<template>
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <!-- Upgrade Banner -->
        <div class="h-18 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200">

                <Link href="/premium"
                    class="relative flex items-center justify-center  p-3 text-white  transition-colors">
                    <img :src="asset('assets/web/images/1398.svg')" class="h-8" />
                    <span class="font-medium  pt-1 text-large text-bgc-darkest">Upgrade to Premium Account!</span>
                </Link>


        </div>

        <!-- User Info Section -->
        <div class="p-6 text-center">
            <!-- Avatar -->
            <div class="flex justify-center mb-4">
                <div
                    class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-3xl font-bold text-gray-600 border-4 border-white shadow-md">
                    {{ userInitial }}
                </div>
            </div>

            <!-- Username -->
            <h3 class="text-normal font-semibold text-bgc-darkest mb-1">
                {{ userName }}
            </h3>

            <!-- Email -->
            <p class="text-normal font-medium text-bgc-light mb-6">
                {{ userEmail }}
            </p>

            <!-- View Profile Button -->
            <Link href="/my-profile"
                class="inline-block text-nsmall w-80 py-2 border-2 border-text-light-blue text-light-blue rounded-md font-semibold transition-colors">
                View my profile
            </Link>
        </div>
    </div>
</template>
