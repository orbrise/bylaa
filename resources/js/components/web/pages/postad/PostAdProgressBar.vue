<script setup lang="ts">
import { computed } from 'vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    currentStep: number;
    totalSteps: number;
}

const props = defineProps<Props>();
const { isMobile } = useDeviceDetection();

const progressPercentage = computed(() => {
    return (props.currentStep / props.totalSteps) * 100;
});
</script>

<template>
    <div v-if="isMobile" class="mb-4">
        <!-- Step Label -->
        <div class="mb-1 flex items-center justify-between">
            <span class="text-small text-gray-normal">
                Step {{ currentStep }} of {{ totalSteps }}
            </span>
        </div>

        <!-- Progress Bar -->
        <div class="h-0.5 w-full overflow-hidden  bgc-gray-lightest">
            <div
                class="h-full  transition-all duration-300 ease-out"
                :style="{
                    width: `${progressPercentage}%`,
                    backgroundColor: '#ff7262'
                }"
            ></div>
        </div>
    </div>
</template>

