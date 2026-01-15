<script setup lang="ts">
interface UploadedImage {
    path: string;
    url: string;
    name: string;
}

interface Props {
    uploadedImages: UploadedImage[];
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    uploadedImages: () => [],
    loading: false,
});

const emit = defineEmits<{
    upload: [event: Event];
    remove: [index: number];
}>();

const handleFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        const files = Array.from(target.files);
        const allowedExtensions = ['.jpeg', '.jpg', '.png', '.webp'];
        const allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        
        // Filter files to only allow specified extensions
        const validFiles = files.filter(file => {
            const fileName = file.name.toLowerCase();
            const fileExtension = fileName.substring(fileName.lastIndexOf('.'));
            const isValidExtension = allowedExtensions.includes(fileExtension);
            const isValidMimeType = allowedMimeTypes.includes(file.type);
            
            return isValidExtension || isValidMimeType;
        });
        
        // If some files were filtered out, show a warning
        if (validFiles.length < files.length) {
            alert(`Only JPEG, JPG, PNG, and WebP images are allowed. ${files.length - validFiles.length} file(s) were removed.`);
        }
        
        // Create a new FileList with only valid files
        if (validFiles.length > 0) {
            const dataTransfer = new DataTransfer();
            validFiles.forEach(file => dataTransfer.items.add(file));
            target.files = dataTransfer.files;
            emit('upload', event);
        } else {
            // Reset input if no valid files
            target.value = '';
        }
    }
};

const handleRemove = (index: number) => {
    emit('remove', index);
};

const handleImageError = (event: Event, index: number) => {
    const img = event.target as HTMLImageElement;
    console.error(`Failed to load image at index ${index}:`, props.uploadedImages[index]);
    // Optionally set a placeholder image
    img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2U1ZTdlYiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5Y2EzYWYiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBub3QgZm91bmQ8L3RleHQ+PC9zdmc+';
};
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Images</h2>
            <svg
                v-if="uploadedImages.length > 0"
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
        <div class="space-y-4">
            <div
                v-if="uploadedImages.length > 0"
                class="grid grid-cols-4 gap-4"
            >
                <div
                    v-for="(image, index) in uploadedImages"
                    :key="index"
                    class="relative"
                >
                    <img
                        :src="image.url"
                        :alt="image.name || `Image ${index + 1}`"
                        class="h-24 w-full rounded-md object-cover"
                        @error="handleImageError($event, index)"
                    />
                    <button
                        @click="handleRemove(index)"
                        class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                        title="Remove image"
                    >
                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>
            <div v-if="loading" class="text-center text-sm text-gray-500">
                Uploading images...
            </div>
            <label
                class="flex cursor-pointer flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 p-8 hover:border-gray-400"
            >
                <svg
                    class="mb-2 h-8 w-8 text-gray-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>
                <span class="text-sm text-gray-600">Click to upload images</span>
                <input
                    type="file"
                    multiple
                    accept="image/jpeg,image/jpg,image/png,image/webp,.jpeg,.jpg,.png,.webp"
                    @change="handleFileChange"
                    class="hidden"
                />
            </label>
        </div>
    </div>
</template>

