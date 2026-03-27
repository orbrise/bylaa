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
    <div v-if="showBanner" class=" bg-linear-to-r from-orange-50 to-orange-100  border-orange-500 rounded-sm px-4 relative left-1/2 -translate-x-1/2 w-screen max-w-[100vw] shrink-0 ">
        <div class="flex justify-center items-start gap-2 ">
            <div class="flex items-center gap-2  mb-2">
                <div class="flex items-center gap-1">
                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class=" text-xsmall lg:text-small xxl:text-normal font-medium text-orange-700">Complete Your Profile</h3>
                </div>

                <div class="flex items-center gap-2">
                    <p class="  text-xsmall lg:text-small xxl:text-normal text-orange-600 ">
                        Your profile is {{ profileCompletion.percentage }}% complete. Complete your profile to get
                        the
                        most
                        out of Bylaa!
                    </p>
                    <button @click="goToNextStep"
                        class=" text-orange-700 underline hover:opacity-80 text-xsmall lg:text-small xxl:text-normal font-medium rounded-sm  transition-colors">
                        Complete Profile
                    </button>
                </div>
            </div>
            <!-- <button @click="$emit('close')" class="  bgc-orange text-white rounded-full">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button> -->
        </div>
    </div>
</template>
