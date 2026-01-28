<script setup lang="ts">
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface ProfileCompletion {
    percentage: number;
    steps: {
        userInfo: { completed: boolean; percentage: number };
        profileImage: { completed: boolean; percentage: number };
        profileInfo: { completed: boolean; percentage: number };
        contactInfo: { completed: boolean; percentage: number };
    };
    nextStep: string | null;
}

interface Props {
    profileCompletion: ProfileCompletion;
}

const props = defineProps<Props>();
const { route } = useRoute();

const emit = defineEmits<{
    navigate: [tab: string];
}>();

const showBanner = computed(() => props.profileCompletion.percentage < 100);

const goToNextStep = () => {
    if (props.profileCompletion.nextStep) {
        emit('navigate', props.profileCompletion.nextStep);
    }
};
</script>

<template>
    <div v-if="showBanner" class="mb-4 bg-gradient-to-r from-orange-50 to-orange-100 border-l-4 border-orange-500 rounded-lg p-4">
        <div class="flex items-start justify-between">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-sm font-semibold text-orange-800">Complete Your Profile</h3>
                </div>
                <p class="text-sm text-orange-700 mb-3">
                    Your profile is {{ profileCompletion.percentage }}% complete. Complete your profile to get the most out of Bylaa!
                </p>
                <button
                    @click="goToNextStep"
                    class="px-4 py-2 bg-orange-500 text-white text-sm font-medium rounded-md hover:bg-orange-600 transition-colors"
                >
                    Complete Profile
                </button>
            </div>
            <button
                @click="$emit('close')"
                class="ml-4 text-orange-600 hover:text-orange-800"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</template>

