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
    <div v-if="completedSteps.length > 0" class="mb-6 space-y-4">
        <div class="space-y-4">
            <div v-for="item in completedSteps" :key="item.step">
                <!-- Header: Icon + Title + Edit Button -->
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-1">
                        <div class="shrink-0">
                            <svg class="h-6 w-6 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="text-nlarge xxl:text-large font-medium text-black-light">{{ item.name }}</div>
                    </div>
                    <button @click="handleEdit(item.step)" class="text-small font-medium text-blue hover:underline">
                        (Change {{ item.name }})
                    </button>
                </div>

                <!-- Content Box -->
                <div class="rounded-sm border border-gray-light px-4 py-2 bg-white">
                    <!-- Show images if available -->
                    <div v-if="item.images && item.images.length > 0" class="flex flex-wrap gap-2">
                        <div v-for="(image, imgIndex) in item.images" :key="imgIndex"
                            class="relative h-16 w-16 overflow-hidden rounded-md border border-gray-200">
                            <img :src="image.url" :alt="image.name || `Image ${imgIndex + 1}`"
                                class="h-full w-full object-cover" @error="handleImageError" />
                        </div>
                    </div>
                    <!-- Show text value if no images or as fallback -->
                    <div v-if="!item.images || item.images.length === 0"
                        :class="['text-small xxl:text-normal text-black-dark ', item.name === 'Description' ? 'overflow-y-auto h-80' : '']">{{ item.value }}</div>
                    <div v-else class="mt-2 text-small  text-gray-600 ">{{ item.value }}</div>
                </div>
            </div>
        </div>
    </div>
</template>
