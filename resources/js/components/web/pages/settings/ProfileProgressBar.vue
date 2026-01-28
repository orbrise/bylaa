<script setup lang="ts">
import { computed } from 'vue';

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

const emit = defineEmits<{
    navigate: [tab: string];
}>();

const progressSteps = computed(() => [
    { key: 'userInfo', label: 'User Info', percentage: 10, completed: props.profileCompletion.steps.userInfo.completed },
    { key: 'profileImage', label: 'Profile Image', percentage: 30, completed: props.profileCompletion.steps.profileImage.completed },
    { key: 'profileInfo', label: 'Profile Info', percentage: 60, completed: props.profileCompletion.steps.profileInfo.completed },
    { key: 'contactInfo', label: 'Contact Info', percentage: 100, completed: props.profileCompletion.steps.contactInfo.completed },
]);

const goToStep = (stepKey: string) => {
    const stepMap: Record<string, string> = {
        'userInfo': 'account',
        'profileImage': 'profile',
        'profileInfo': 'profile',
        'contactInfo': 'contact',
    };
    
    const tab = stepMap[stepKey];
    if (tab) {
        emit('navigate', tab);
    }
};
</script>

<template>
    <div class="mb-6 bg-white rounded-lg border border-gray-200 p-4">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold text-gray-800">Profile Completion</h3>
            <span class="text-sm font-medium text-gray-600">{{ profileCompletion.percentage }}%</span>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
            <div
                class="bg-gradient-to-r from-orange-500 to-orange-600 h-2.5 rounded-full transition-all duration-300"
                :style="{ width: `${profileCompletion.percentage}%` }"
            ></div>
        </div>
        
        <!-- Steps -->
        <div class="grid grid-cols-4 gap-2">
            <button
                v-for="step in progressSteps"
                :key="step.key"
                @click="goToStep(step.key)"
                :class="[
                    'flex flex-col items-center p-2 rounded-md transition-colors text-xs',
                    step.completed
                        ? 'bg-green-50 text-green-700 hover:bg-green-100'
                        : 'bg-gray-50 text-gray-500 hover:bg-gray-100'
                ]"
                :title="step.label"
            >
                <div class="mb-1">
                    <svg
                        v-if="step.completed"
                        class="w-5 h-5 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <svg
                        v-else
                        class="w-5 h-5 text-gray-400"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="font-medium">{{ step.percentage }}%</span>
                <span class="text-[10px] mt-0.5 text-center">{{ step.label }}</span>
            </button>
        </div>
    </div>
</template>

