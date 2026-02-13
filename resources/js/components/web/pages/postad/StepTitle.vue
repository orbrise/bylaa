<script setup lang="ts">
import { computed } from 'vue';
import AdVisibilityScore from './AdVisibilityScore.vue';
import AdVisibilityScoreMobile from './AdVisibilityScoreMobile.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Props {
    modelValue: string;
    isCompleted?: boolean;
    showVisibilityScore?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
    showVisibilityScore: true,
});

const { isMobile } = useDeviceDetection();

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const value = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
});

const isInputEmpty = computed(() => {
    return !props.modelValue || props.modelValue.trim() === '';
});

// Calculate visibility score based on character length
const calculateScore = computed(() => {
    const length = value.value.trim().length;

    // Score calculation based on character length:
    // 0-10: very low (0-20 points)
    // 10-20: low (20-40 points)
    // 20-40: medium (40-60 points)
    // 40-60: high (60-80 points)
    // 60+: very high (80-100 points)

    if (length >= 60) {
        return 90; // Very high
    } else if (length >= 40) {
        return 70; // High
    } else if (length >= 20) {
        return 50; // Medium
    } else if (length >= 10) {
        return 30; // Low
    } else if (length > 0) {
        return 10; // Very low
    }

    return 0;
});

// Calculate score for mobile visibility score (should result in "Low" when title is filled)
// Low = score < 30, so we'll return a score between 20-29 when title has content
const mobileVisibilityScore = computed(() => {
    const length = value.value.trim().length;

    if (length === 0) {
        return 0;
    } else if (length >= 10) {
        // Return a score that results in "Low" (between 0-29)
        // We'll use 25 to ensure it's in the Low range
        return 25;
    } else {
        // Very short title, still Low but lower score
        return 15;
    }
});
</script>

<template>
    <!-- Ad Visibility Score Mobile -->
        <AdVisibilityScoreMobile  :score="mobileVisibilityScore" />

    <div class="space-y-2 pt-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-1.5">
                <div v-if="!isMobile" class="flex h-7 w-7 items-center justify-center rounded-full"
                    :class="isCompleted ? 'bgc-green text-white' : isInputEmpty ? 'bgc-gray-lighter text-gray-400  ' : 'bgc-blue text-white'">
                    <!-- Empty state SVG -->
                    <svg v-if="isInputEmpty" width="36" height="36" viewBox="0 0 36 36" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.570988" width="35" height="35" rx="17.5" transform="rotate(0.934762 0.570988 0)"
                            fill="#237CCA" />
                        <path
                            d="M24.1739 11.1047L24.5458 11.4889C24.8348 11.7874 24.827 12.2624 24.5286 12.5482L23.6044 13.4457L22.1875 11.9818L23.1116 11.0873C23.4101 10.7984 23.885 10.8062 24.1708 11.1046L24.1739 11.1047ZM16.8493 17.1516L21.111 13.0237L22.5279 14.4876L18.2632 18.6124C18.1711 18.7015 18.0575 18.7653 17.9351 18.7977L16.0987 19.2897L16.6503 17.4703C16.6867 17.349 16.7542 17.2376 16.8462 17.1484L16.8493 17.1516ZM22.0696 10.0108L15.8043 16.0719C15.528 16.3393 15.3257 16.6704 15.2166 17.0343L14.272 20.1443C14.1928 20.4056 14.26 20.688 14.4506 20.8849C14.6412 21.0817 14.9212 21.1582 15.1849 21.0875L18.324 20.2448C18.6945 20.1446 19.032 19.9532 19.3051 19.6889L25.5705 13.6278C26.4628 12.7641 26.486 11.3393 25.6224 10.447L25.2505 10.0627C24.3868 9.17039 22.962 9.14714 22.0696 10.0108ZM13.1416 11.0841C11.623 11.0593 10.3718 12.2703 10.3471 13.7888L10.2084 22.2877C10.1836 23.8063 11.3946 25.0574 12.9132 25.0822L21.412 25.2209C22.9306 25.2456 24.1818 24.0346 24.2065 22.5161L24.2636 19.0166C24.2704 18.601 23.9415 18.2612 23.526 18.2544C23.1104 18.2477 22.7706 18.5765 22.7638 18.9921L22.7067 22.4916C22.6955 23.1822 22.127 23.7323 21.4365 23.7211L12.9376 23.5824C12.2471 23.5711 11.6969 23.0027 11.7082 22.3122L11.8469 13.8133C11.8581 13.1228 12.4266 12.5726 13.1171 12.5839L16.6166 12.641C17.0322 12.6477 17.372 12.3189 17.3788 11.9033C17.3855 11.4877 17.0567 11.1479 16.6411 11.1412L13.1416 11.0841Z"
                            fill="white" />
                    </svg>
                    <!-- Writing state SVG (tick) -->
                    <svg v-else class="h-4 w-4 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-large font-medium text-black-light">
                    Title<span class="text-orange ml-0.5">*</span>
                </h2>
            </div>
            <div class="text-xsmall font-medium text-green">
                Characters: {{ value.length }} / 70
            </div>
        </div>
        <input v-model="value" type="text" maxlength="70" placeholder="Brand New Audi A5"
            class="w-full rounded-sm border border-gray-normal bg-white px-4 py-1 text-normal text-black-dark focus:border-lavender focus:outline-none" />
        <!-- Ad Visibility Score Mobile -->

        <!-- Ad Visibility Score Desktop/Tablet -->
        <AdVisibilityScore v-if="showVisibilityScore && !isMobile" :score="calculateScore" />
    </div>
</template>
