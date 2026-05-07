<script setup lang="ts">
import { ref, computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import draggable from 'vuedraggable';
import heic2any from 'heic2any';
import AdVisibilityGuide from './AdVisibilityGuide.vue';
import PageLoader from '@/components/web/general/PageLoader.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();
const page = usePage();
const { fireCustom } = useSweetAlert();

interface UploadedImage {
    path: string;
    url: string;
    name: string;
    sort_order?: number;
}



interface Props {
    uploadedImages: UploadedImage[];
    loading?: boolean;
    title?: string;
    description?: string;
    /** Max images per ad from subscription (null = unlimited). */
    maxImages?: number | null;
    /** URL to redirect when user chooses to upgrade. */
    upgradeUrl?: string;
}

const props = withDefaults(defineProps<Props>(), {
    uploadedImages: () => [],
    loading: false,
    title: '',
    description: '',
    maxImages: undefined,
    upgradeUrl: '',
});


const emit = defineEmits<{
    upload: [files: File[]];
    remove: [index: number];
    reorder: [images: UploadedImage[]];
}>();

const fileInput = ref<HTMLInputElement | null>(null);
const isDragging = ref(false);
const adLimits = computed(() => {
    const mediaLimits = ((page.props as any)?.mediaLimits ?? {}) as Record<string, { max_size_mb?: number; max_width?: number; max_height?: number; allowed_mimes?: string[] }>;
    return mediaLimits.ads ?? mediaLimits.general ?? {};
});
const adAllowedExtensions = computed(() => {
    return (adLimits.value.allowed_mimes ?? [])
        .map((x) => String(x).toLowerCase().replace(/^\./, ''))
        .filter(Boolean);
});
const adInputAccept = computed(() => {
    const accepts = new Set<string>();
    for (const ext of adAllowedExtensions.value) {
        accepts.add(`.${ext}`);
    }

    return [...accepts].join(',');
});

// Watch for changes from parent
const internalImages = computed({
    get: () => props.uploadedImages,
    set: (value: UploadedImage[]) => {
        emit('reorder', value);
    }
});

const triggerUpload = () => {
    fileInput.value?.click();
};

const getFileExtension = (filename: string): string => {
    if (!filename.includes('.')) {
        return '';
    }

    return filename.slice(filename.lastIndexOf('.') + 1).toLowerCase();
};

const shouldConvertHeic = (file: File): boolean => {
    const extension = getFileExtension(file.name);
    return extension === 'heic' || extension === 'heif';
};

const maybeConvertHeicToJpeg = async (file: File): Promise<File> => {
    if (!shouldConvertHeic(file)) {
        return file;
    }

    const converted = await heic2any({
        blob: file,
        toType: 'image/jpeg',
        quality: 0.9,
    });
    const convertedBlob = Array.isArray(converted) ? converted[0] : converted;
    const baseName = file.name.replace(/\.[^/.]+$/, '');
    const safeBaseName = baseName.trim() !== '' ? baseName : `image-${Date.now()}`;

    return new File([convertedBlob], `${safeBaseName}.jpg`, {
        type: 'image/jpeg',
        lastModified: Date.now(),
    });
};

const handleFileChange = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length === 0) return;
    const files = Array.from(target.files!);
    const totalImages = props.uploadedImages.length + files.length;
    const limit = props.maxImages != null ? props.maxImages : 20;
    if (totalImages > limit) {
        target.value = '';
        if (props.upgradeUrl) {
            const result = await fireCustom({
                title: 'Image limit reached',
                text: `Your plan allows up to ${limit} image(s) per ad. Upgrade to Premium for more images per ad.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Upgrade plan',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
            });
            if (result.isConfirmed) {
                router.visit(props.upgradeUrl);
            }
        } else {
            void fireCustom({
                title: 'Limit reached',
                text: `You can upload a maximum of ${limit} images per ad. You are trying to upload ${totalImages}.`,
                icon: 'warning',
            });
        }
        return;
    }

    const allowedExtensions = adAllowedExtensions.value;
    if (allowedExtensions.length === 0) {
        target.value = '';
        void fireCustom({
            title: 'Upload settings missing',
            text: 'Allowed file types are not configured in admin image settings.',
            icon: 'warning',
        });
        return;
    }
    const maxFileSizeMb = Number(adLimits.value.max_size_mb || 10);
    const maxFileSize = maxFileSizeMb * 1024 * 1024;

    const validFiles: File[] = [];
    const fileChecks = await Promise.all(files.map(async (file) => {
        let fileToValidate = file;
        let conversionError: string | null = null;
        if (shouldConvertHeic(file)) {
            try {
                fileToValidate = await maybeConvertHeicToJpeg(file);
            } catch (error) {
                console.error('HEIC conversion failed', error);
                conversionError = 'could not process iPhone image';
            }
        }

        const fileName = fileToValidate.name.toLowerCase();
        const fileExtension = fileName.includes('.') ? fileName.substring(fileName.lastIndexOf('.') + 1) : '';
        const isValidExtension = fileExtension !== '' && allowedExtensions.includes(fileExtension);
        const isValidSize = fileToValidate.size <= maxFileSize;
        const isValid = !conversionError && isValidExtension && isValidSize;
        if (isValid) {
            validFiles.push(fileToValidate);
        }
        return { file, isValidExtension, isValidSize, conversionError };
    }));

    if (validFiles.length < files.length) {
        const reasons: string[] = [];
        fileChecks.forEach(({ file, isValidExtension, isValidSize, conversionError }) => {
            if (conversionError) {
                reasons.push(`${file.name} (${conversionError})`);
            } else if (!isValidExtension) {
                reasons.push(`${file.name} (invalid format)`);
            } else if (!isValidSize) {
                reasons.push(`${file.name} (file too large, max ${maxFileSizeMb}MB)`);
            }
        });
        const allowedListText = allowedExtensions.map((ext) => ext.toUpperCase()).join(', ');
        void fireCustom({
            title: 'Some files removed',
            text: `${reasons.join('\n')}\n\nAllowed formats: ${allowedListText}. Max size: ${maxFileSizeMb}MB.`,
            icon: 'warning',
        });
    }

    if (validFiles.length > 0) {
        emit('upload', validFiles);
        target.value = '';
    } else {
        target.value = '';
    }
};

const handleRemove = (index: number) => {
    emit('remove', index);
};

const getImageSrc = (image: UploadedImage): string => {
    if (image.path) {
        return `/storage/${String(image.path).replace(/^\/+/, '')}`;
    }

    return image.url || '';
};

const handleImageError = (event: Event, index: number) => {
    const img = event.target as HTMLImageElement;
    console.error(`Failed to load image at index ${index}:`, props.uploadedImages[index]);
    // Optionally set a placeholder image
    img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2U1ZTdlYiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5Y2EzYWYiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBub3QgZm91bmQ8L3RleHQ+PC9zdmc+';
};

const handleDragEnd = () => {
    isDragging.value = false;
};

const handleDragStart = () => {
    isDragging.value = true;
};

// Calculate image score based on number of images
// 1 image = very low, 2 images = medium, 3 images = high, 4+ images = very high
const imageScore = computed(() => {
    const count = props.uploadedImages.length;
    if (count === 0) return 0;
    if (count >1 && count <= 2) return 10; // very low
    if (count >2 && count <= 5) return 50; // medium
    if (count >5 && count <= 10) return 70; // high
    return 90; // very high (4+)
});
</script>

<template>
    <div class="space-y-3">


        <!-- Header -->
        <div class=" md:flex items-center justify-between">
            <div class="flex items-center gap-1">
                <div class="rounded-full ">
                    <svg v-if="!isMobile" width="30" height="33" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.570312" width="35" height="35" rx="17.5" transform="rotate(0.934762 0.570312 0)"
                            fill="#237CCA" />
                        <path
                            d="M11.2671 25H23.7254C25.2294 25 25.9961 24.2364 25.9961 22.7241V15.0378C25.9961 13.5256 25.2294 12.7694 23.7254 12.7694H22.0335C21.4695 12.7694 21.2961 12.652 20.9706 12.2849L20.3848 11.6239C20.0306 11.2205 19.6619 11 18.9097 11H16.0319C15.2871 11 14.9181 11.2205 14.5568 11.6239L13.971 12.2849C13.6529 12.6444 13.4721 12.7694 12.9081 12.7694H11.2668C9.76276 12.7694 8.99609 13.5256 8.99609 15.0378V22.7241C8.99609 24.2364 9.76307 25 11.2671 25ZM17.4927 22.6508C15.3087 22.6508 13.5517 20.8667 13.5517 18.6352C13.5517 16.4032 15.3087 14.6197 17.4924 14.6197C19.6906 14.6197 21.4405 16.4032 21.4405 18.6352C21.4405 20.8667 19.6835 22.6508 17.4924 22.6508M22.6912 16.8436C22.1995 16.8436 21.7947 16.4401 21.7947 15.9408C21.7947 15.6994 21.8891 15.4679 22.0573 15.2972C22.2254 15.1265 22.4535 15.0306 22.6912 15.0306C22.929 15.0306 23.1571 15.1265 23.3252 15.2972C23.4933 15.4679 23.5878 15.6994 23.5878 15.9408C23.5878 16.4401 23.183 16.8436 22.6912 16.8436ZM17.4927 21.5351C17.8679 21.5355 18.2395 21.4608 18.5863 21.3153C18.933 21.1697 19.2481 20.9561 19.5134 20.6867C19.7787 20.4174 19.9891 20.0975 20.1325 19.7455C20.2758 19.3935 20.3494 19.0162 20.349 18.6352C20.3494 18.2543 20.2758 17.8771 20.1324 17.5251C19.989 17.1731 19.7786 16.8532 19.5133 16.5839C19.248 16.3146 18.9329 16.101 18.5862 15.9555C18.2395 15.8099 17.8679 15.7352 17.4927 15.7357C15.9162 15.7357 14.6438 17.0277 14.6438 18.6352C14.6438 20.243 15.9236 21.5351 17.4927 21.5351Z"
                            fill="white" />
                    </svg>
                </div>
                <h2 class="text-nlarge xxl:text-xlarge font-medium text-black-light">Images<span class="text-red-500">*</span></h2>
            </div>
            <div class="text-xsmall md:text-small xxl:text-nsmall px-1 md:px-0 " :class="uploadedImages.length > 0 ? 'text-green' : 'text-gray-normal'">
                {{ uploadedImages.length }}/20 images uploaded
            </div>
        </div>

        <!-- Upload Area -->
        <div class="relative space-y-4 md:border border-dashed border-gray-normal p-1 md:p-2">
            <!-- Hidden Input -->
            <input ref="fileInput" type="file" multiple
                :accept="adInputAccept" @change="handleFileChange"
                class="hidden  "/>

            <div
                v-if="loading"
                class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 rounded-sm bg-white/85 backdrop-blur-[1px]"
            >
                <p class="text-center text-small xxl:text-nsmall text-black-light">Uploading images...</p>
                <PageLoader />
            </div>

            <!-- One grid: draggable images + Add Image (same layout at upload and edit); drag to reorder anytime -->
            <div v-if="uploadedImages.length > 0" class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-5">
                <draggable
                    v-model="internalImages"
                    item-key="path"
                    tag="div"
                    class="contents"
                    :animation="200"
                    @start="handleDragStart"
                    @end="handleDragEnd"
                    ghost-class="opacity-50"
                >
                    <template #item="{ element: image, index }">
                        <div class="relative aspect-square bg-gray-100  rounded-sm group cursor-move select-none"
                            title="Drag to reorder">
                            <!-- Main Image Badge -->
                            <div v-if="index === 0" class="absolute left-2 top-2 bg-blue-500 text-white text-xs px-2 py-1 rounded z-10">
                                Main Image
                            </div>

                            <img :src="getImageSrc(image)" :alt="image.name || `Image ${index + 1}`"
                                class="h-full w-full rounded-sm  bg-gray-100 pointer-events-none"
                                @error="handleImageError($event, index)" />

                            <button type="button" @click.stop="handleRemove(index)"
                                class="absolute right-1 top-1 rounded-full bg-red-500/80 p-1 text-white hover:bg-red-600 transition-colors z-10"
                                title="Remove image">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </draggable>

                <!-- Add Image cell in same grid (when 1–19 images) -->
                <div v-if="uploadedImages.length < 20 && uploadedImages.length > 0" @click="triggerUpload"
                    class="group relative flex aspect-square cursor-pointer flex-col items-center justify-center rounded-sm bg-gray-100 hover:bg-gray-200 transition-colors border-2 border-dashed border-gray-normal md:border-none hover:border-blue-300">
                <div class="relative mb-2">
                    <svg v-if="!isMobile" width="37" height="31" viewBox="0 0 37 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M27.75 16.4118C27.75 19.5118 25.345 21.8824 22.2 21.8824C19.055 21.8824 16.65 19.5118 16.65 16.4118C16.65 13.3118 19.055 10.9412 22.2 10.9412C25.345 10.9412 27.75 13.3118 27.75 16.4118ZM37 7.29412V27.3529C37 29.3588 35.335 31 33.3 31H3.7C1.665 31 0 29.3588 0 27.3529V7.29412C0 5.28824 1.665 3.64706 3.7 3.64706V1.82353H11.1V3.64706H14.8L16.65 0H27.75L29.6 3.64706H33.3C35.335 3.64706 37 5.28824 37 7.29412ZM10.175 10.9412C10.175 9.48235 8.88 8.20588 7.4 8.20588C5.92 8.20588 4.625 9.48235 4.625 10.9412C4.625 12.4 5.92 13.6765 7.4 13.6765C8.88 13.6765 10.175 12.4 10.175 10.9412ZM31.45 16.4118C31.45 11.3059 27.38 7.29412 22.2 7.29412C17.02 7.29412 12.95 11.3059 12.95 16.4118C12.95 21.5176 17.02 25.5294 22.2 25.5294C27.38 25.5294 31.45 21.5176 31.45 16.4118Z"
                            fill="#B2B9BB" />
                    </svg>

                    <div class="absolute -bottom-4 -right-4 md:-bottom-1 md:-right-1 rounded-full md:bg-green-500 text-white p-0.5">
                        <svg class="h-6 w-6  md:h-3 md:w-3" fill="none" stroke="white"  viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4"
                                d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                </div>
                <span v-if="!isMobile" class="text-xsmall  text-black-light ">Add Image</span>
                </div>
            </div>

            <!-- Show add button when no images -->
            <div v-if="uploadedImages.length === 0" class="  grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-5">
                <div @click="triggerUpload"
                    class="group relative flex aspect-square cursor-pointer flex-col items-center justify-center rounded-sm bg-gray-100 hover:bg-gray-200 transition-colors border-2 border-dashed border-gray-normal md:border-none hover:border-blue-300">
                    <div class="relative mb-2">
                        <svg v-if="!isMobile" width="37" height="31" viewBox="0 0 37 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M27.75 16.4118C27.75 19.5118 25.345 21.8824 22.2 21.8824C19.055 21.8824 16.65 19.5118 16.65 16.4118C16.65 13.3118 19.055 10.9412 22.2 10.9412C25.345 10.9412 27.75 13.3118 27.75 16.4118ZM37 7.29412V27.3529C37 29.3588 35.335 31 33.3 31H3.7C1.665 31 0 29.3588 0 27.3529V7.29412C0 5.28824 1.665 3.64706 3.7 3.64706V1.82353H11.1V3.64706H14.8L16.65 0H27.75L29.6 3.64706H33.3C35.335 3.64706 37 5.28824 37 7.29412ZM10.175 10.9412C10.175 9.48235 8.88 8.20588 7.4 8.20588C5.92 8.20588 4.625 9.48235 4.625 10.9412C4.625 12.4 5.92 13.6765 7.4 13.6765C8.88 13.6765 10.175 12.4 10.175 10.9412ZM31.45 16.4118C31.45 11.3059 27.38 7.29412 22.2 7.29412C17.02 7.29412 12.95 11.3059 12.95 16.4118C12.95 21.5176 17.02 25.5294 22.2 25.5294C27.38 25.5294 31.45 21.5176 31.45 16.4118Z"
                                fill="#B2B9BB" />
                        </svg>

                        <div class="absolute -bottom-4 -right-4 md:-bottom-1 md:-right-1 rounded-full  md:bg-green-500 text-white p-0.5">
                            <svg class="h-6 w-6  md:h-3 md:w-3" fill="none" stroke="white"  viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                    </div>
                    <span v-if="!isMobile" class="text-xsmall text-black-light ">Add Image</span>
                </div>
            </div>

        </div>
        <!--Add Image Button Mobile-->
        <div v-if="isMobile" class="mt-6">
            <button @click="triggerUpload" class=" text-small text-center  w-full rounded-md border border-light-purple text-black-light px-2 py-2.5">Add Image</button>
        </div>

        <div class="mt-8">
            <AdVisibilityGuide :title="title" :description="description" :image-score="imageScore" />
        </div>
    </div>
</template>
