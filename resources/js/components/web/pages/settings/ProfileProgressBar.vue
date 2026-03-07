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
    { key: 'userInfo', label: 'User Info', completed: props.profileCompletion.steps.userInfo.completed, icon: 'user' },
    { key: 'profileImage', label: 'Profile Image', completed: props.profileCompletion.steps.profileImage.completed, icon: 'image' },
    { key: 'profileInfo', label: 'Profile Info', completed: props.profileCompletion.steps.profileInfo.completed, icon: 'document' },
    { key: 'contactInfo', label: 'Contact Info', completed: props.profileCompletion.steps.contactInfo.completed, icon: 'contact' },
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
    <div class="mb-3 md:mb-5 bg-white rounded-lg border border-gray-200 p-2">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm xxl:text-nsmall font-semibold text-gray-800">Profile Completion</h3>
            <span class="text-sm font-medium text-gray-600">{{ profileCompletion.percentage }}%</span>
        </div>

        <!-- Progress Bar -->
        <!-- <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
            <div
                class="bg-gradient-to-r from-orange-500 to-orange-600 h-2.5 rounded-full transition-all duration-300"
                :style="{ width: `${profileCompletion.percentage}%` }"
            ></div>
        </div> -->

        <!-- Steps: green = complete, gray = incomplete (no per-step percentage) -->
        <div class="grid grid-cols-4 gap-2">
            <button v-for="step in progressSteps" :key="step.key" @click="goToStep(step.key)" :class="[
                'flex flex-col items-center p-2 rounded-md transition-colors text-xs',
                step.completed
                    ? 'bg-green-50 text-green-700 hover:bg-green-100'
                    : 'bg-gray-50 text-gray-500 hover:bg-gray-100'
            ]" :title="step.label">
                <div class="mb-1" :class="step.completed ? 'text-green-600' : 'text-gray-400'">
                    <!-- User Info: person -->
                    <svg v-if="step.icon === 'user'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <!-- Profile Image: camera/image -->
                    <svg v-else-if="step.icon === 'image'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <!-- Profile Info: document -->
                    <svg v-else-if="step.icon === 'document'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <!-- Contact Info: phone/mail -->
                    <svg v-else-if="step.icon === 'contact'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-[10px] xxl:text-xsmall mt-0.5 text-center font-medium">{{ step.label }}</span>
            </button>
        </div>
    </div>
</template>
