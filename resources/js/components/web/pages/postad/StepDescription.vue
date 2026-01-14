<script setup lang="ts">
import { computed } from 'vue';
import AdVisibilityScore from './AdVisibilityScore.vue';

interface Props {
    modelValue: string;
    title?: string;
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    title: '',
    isCompleted: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const value = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
});
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Description</h2>
            <svg
                v-if="isCompleted"
                class="h-5 w-5 text-green-600"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path
                    fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"
                />
            </svg>
        </div>
        <textarea
            v-model="value"
            rows="6"
            placeholder="Enter detailed description"
            class="w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        ></textarea>
        <!-- Ad Visibility Score -->
        <AdVisibilityScore :title="title" :description="value" />
    </div>
</template>

