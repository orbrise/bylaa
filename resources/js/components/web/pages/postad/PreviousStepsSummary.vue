<script setup lang="ts">
interface StepSummary {
    step: number;
    name: string;
    value: string;
}

interface Props {
    completedSteps: StepSummary[];
    onEditStep?: (step: number) => void;
}

const props = withDefaults(defineProps<Props>(), {
    completedSteps: () => [],
    onEditStep: undefined,
});

const emit = defineEmits<{
    editStep: [step: number];
}>();

const handleEdit = (step: number) => {
    if (props.onEditStep) {
        props.onEditStep(step);
    } else {
        emit('editStep', step);
    }
};
</script>

<template>
    <div v-if="completedSteps.length > 0" class="mb-6 space-y-3 border-b border-gray-200 pb-6">
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">Previous Steps</h3>
        <div class="space-y-2">
            <div
                v-for="item in completedSteps"
                :key="item.step"
                class="flex items-start gap-3 rounded-lg bg-gray-50 p-3"
            >
                <div class="shrink-0">
                    <svg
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
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-medium text-gray-500">{{ item.name }}</div>
                    <div class="mt-1 text-sm text-gray-900 wrap-break-word">{{ item.value }}</div>
                </div>
                <button
                    @click="handleEdit(item.step)"
                    class="shrink-0 text-xs text-blue-600 hover:text-blue-800 hover:underline"
                >
                    Edit
                </button>
            </div>
        </div>
    </div>
</template>

