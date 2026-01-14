<script setup lang="ts">
interface ImageData {
    path: string;
    url: string;
    name: string;
}

interface StepSummary {
    step: number;
    name: string;
    value: string;
    images?: ImageData[];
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

const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement;
    img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2U1ZTdlYiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5Y2EzYWYiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBub3QgZm91bmQ8L3RleHQ+PC9zdmc+';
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
                    <!-- Show images if available -->
                    <div v-if="item.images && item.images.length > 0" class="mt-2 flex flex-wrap gap-2">
                        <div
                            v-for="(image, imgIndex) in item.images"
                            :key="imgIndex"
                            class="relative h-16 w-16 overflow-hidden rounded-md border border-gray-200"
                        >
                            <img
                                :src="image.url"
                                :alt="image.name || `Image ${imgIndex + 1}`"
                                class="h-full w-full object-cover"
                                @error="handleImageError"
                            />
                        </div>
                    </div>
                    <!-- Show text value if no images or as fallback -->
                    <div v-if="!item.images || item.images.length === 0" class="mt-1 text-sm text-gray-900 wrap-break-word">{{ item.value }}</div>
                    <div v-else class="mt-1 text-xs text-gray-500">{{ item.value }}</div>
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

