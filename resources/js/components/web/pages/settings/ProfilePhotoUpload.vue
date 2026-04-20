<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import Swal from 'sweetalert2';
import heic2any from 'heic2any';

const { route } = useRoute();
const { toast } = useSweetAlert();
const { isMobile } = useDeviceDetection();
const page = usePage();
interface Props {
    profileImage?: string;
}

const props = withDefaults(defineProps<Props>(), {
    profileImage: '',
});

type MediaLimit = {
    max_size_mb?: number;
    max_width?: number;
    max_height?: number;
    target_max_kb?: number;
    allowed_mimes?: string[];
};

function uploadExtensions(): string[] {
    const currentLimits = profileLimits();
    return (currentLimits.allowed_mimes ?? [])
        .map((x) => String(x).toLowerCase().replace(/^\./, ''))
        .filter(Boolean);
}

const profileInputAccept = computed(() => {
    const exts = uploadExtensions();
    const accepts = new Set<string>();

    for (const ext of exts) {
        accepts.add(`.${ext}`);
    }

    return [...accepts].join(',');
});

// Profile photo
const profilePhoto = ref<File | null>(null);
const isUploadingPhoto = ref(false);
const profileLimits = () => {
    const mediaLimits = ((page.props as any)?.mediaLimits ?? {}) as Record<string, MediaLimit>;
    return (mediaLimits.profiles ?? mediaLimits.general ?? {}) as MediaLimit;
};

// Profile image URL comes from backend (controller) - use as-is
const profilePhotoPreview = ref(props.profileImage || '');

watch(() => props.profileImage, (newImage) => {
    profilePhotoPreview.value = newImage || '';
}, { immediate: true, deep: true });

const validateImage = async (file: File): Promise<string | null> => {
    const exts = uploadExtensions();
    if (exts.length === 0) {
        return 'Allowed file types are not configured in admin image settings.';
    }
    const nameExt = file.name.includes('.')
        ? file.name.slice(file.name.lastIndexOf('.') + 1).toLowerCase()
        : '';
    const extOk = nameExt !== '' && exts.includes(nameExt);
    if (!extOk) {
        return 'Invalid file type. Allowed types are set in admin image settings.';
    }

    const currentLimits = profileLimits();
    const sizeError = validateImageSize(file, currentLimits);
    if (sizeError) {
        return sizeError;
    }

    return null;
};

const validateImageSize = (file: File, limits: MediaLimit): string | null => {
    const maxSizeMb = Number(limits.max_size_mb || 10);
    const maxSize = maxSizeMb * 1024 * 1024;
    if (file.size > maxSize) {
        return `File size exceeds maximum allowed size of ${maxSizeMb}MB.`;
    }

    return null;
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

    try {
        const converted = await heic2any({
            blob: file,
            toType: 'image/jpeg',
            quality: 0.9,
        });
        const convertedBlob = Array.isArray(converted) ? converted[0] : converted;
        const baseName = file.name.replace(/\.[^/.]+$/, '');
        const safeBaseName = baseName.trim() !== '' ? baseName : `profile-${Date.now()}`;

        return new File([convertedBlob], `${safeBaseName}.jpg`, {
            type: 'image/jpeg',
            lastModified: Date.now(),
        });
    } catch (error) {
        console.error('HEIC conversion failed', error);
        throw new Error('Could not process iPhone image. Please try another HEIC file or export as JPG.');
    }
};

const handlePhotoChange = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (!target.files || !target.files[0]) {
        return;
    }

    const selectedFile = target.files[0];

    // Validate file type and size (max 10MB)
    const validationError = await validateImage(selectedFile);
    if (validationError) {
        toast(validationError, 'error');
        target.value = ''; // Reset input
        return;
    }

    // Ask confirmation if file is likely to exceed the target compressed size.
    const currentLimits = profileLimits();
    const targetKb = Number(currentLimits.target_max_kb || 0);
    if (targetKb > 0 && selectedFile.size > targetKb * 1024) {
        const result = await Swal.fire({
            title: 'Large image',
            text: `This image is larger than the target (${targetKb}KB). We will try to compress it, but it may not reach the target. Continue?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Upload anyway',
            cancelButtonText: 'Cancel',
        });
        if (!result.isConfirmed) {
            target.value = '';
            return;
        }
    }

    let uploadFile: File;
    try {
        uploadFile = await maybeConvertHeicToJpeg(selectedFile);
    } catch (error: any) {
        toast(error?.message || 'Could not process iPhone image.', 'error');
        target.value = '';
        return;
    }

    const convertedSizeError = validateImageSize(uploadFile, currentLimits);
    if (convertedSizeError) {
        toast(convertedSizeError, 'error');
        target.value = '';
        return;
    }

    // Set file and preview
    profilePhoto.value = uploadFile;
    const reader = new FileReader();
    reader.onload = (e) => {
        profilePhotoPreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(uploadFile);

    // Auto-upload the image
    uploadProfileImage();
};

const uploadProfileImage = async () => {
    if (!profilePhoto.value || isUploadingPhoto.value) {
        return;
    }

    isUploadingPhoto.value = true;

    try {
        const formData = new FormData();
        formData.append('profile_image', profilePhoto.value);

        const response = await axios.post(route('my-account.settings.profile-image'), formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
                'Accept': 'application/json',
            },
        });

        if (response.data?.success) {
            toast(response.data.message || 'Profile image uploaded successfully', 'success');
            if (response.data?.warning) {
                toast(response.data.warning, 'warning');
            }

            // Update preview with URL from controller (full URL)
            if (response.data?.profile_image) {
                profilePhotoPreview.value = response.data.profile_image;
            }

            router.reload({ only: ['user', 'profileCompletion'] });
        } else {
            toast('Failed to upload profile image', 'error');
        }

        // Reset file input
        profilePhoto.value = null;
        const fileInput = document.getElementById('profilePhoto') as HTMLInputElement;
        if (fileInput) {
            fileInput.value = '';
        }
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to upload profile image';
        toast(errorMessage, 'error');

        // Reset preview on error using the helper function
        profilePhotoPreview.value = props.profileImage || '';
    } finally {
        isUploadingPhoto.value = false;
    }
};
</script>

<template>
    <div class="md:border border-gray-normal rounded-md md:px-4 py-2">
        <h3 v-if="!isMobile" class="text-normal font-medium text-black-light mb-4">Your profile photo</h3>
        <div class="flex flex-col md:flex-row lg:flex-row items-center lg:ps-5 justify-between md:pb-4">
            <div class="relative">
                <div class=" h-30 w-30 md:h-50 md:w-50 rounded-full overflow-hidden bg-white border border-gray-normal">
                    <img v-if="profilePhotoPreview" :src="profilePhotoPreview" alt="Profile"
                        class="h-full w-full object-cover" />
                    <div v-else class="h-full w-full flex items-center justify-center bg-gray-100">
                        <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
            </div>
            <h3 v-if="isMobile" class=" mt-2 text-normal  text-black-light ">Your profile photo</h3>

            <div class=" w-full md:w-auto pt-5 md:pt-0 lg:pt-0">
                <label for="profilePhoto"
                    class="inline-flex items-center justify-center gap-2  w-full md:w-auto  px-4 py-2  border border-gray-normal  rounded-lg md:rounded-md  text-small text-black-light bg-white hover:bg-gray-50 cursor-pointer transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5 18C3.67392 18 2.40215 17.4732 1.46447 16.5355C0.526784 15.5979 0 14.3261 0 13V10C0 9.73478 0.105357 9.48043 0.292893 9.29289C0.48043 9.10536 0.734784 9 1 9C1.26522 9 1.51957 9.10536 1.70711 9.29289C1.89464 9.48043 2 9.73478 2 10V13C2 13.7956 2.31607 14.5587 2.87868 15.1213C3.44129 15.6839 4.20435 16 5 16H15C15.7956 16 16.5587 15.6839 17.1213 15.1213C17.6839 14.5587 18 13.7956 18 13V10C18 9.73478 18.1054 9.48043 18.2929 9.29289C18.4804 9.10536 18.7348 9 19 9C19.2652 9 19.5196 9.10536 19.7071 9.29289C19.8946 9.48043 20 9.73478 20 10V13C20 14.3261 19.4732 15.5979 18.5355 16.5355C17.5979 17.4732 16.3261 18 15 18H5Z"
                            fill="#737373" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M5.28501 6.09988C5.19308 6.00596 5.12056 5.89484 5.0716 5.77287C5.02265 5.6509 4.99821 5.52048 4.9997 5.38906C5.00118 5.25764 5.02856 5.12781 5.08026 5.00698C5.13196 4.88615 5.20698 4.7767 5.30101 4.68488L9.80101 0.284878C9.98785 0.102252 10.2387 0 10.5 0C10.7613 0 11.0122 0.102252 11.199 0.284878L15.699 4.68488C15.7949 4.7762 15.8717 4.88566 15.925 5.00691C15.9783 5.12816 16.0069 5.25878 16.0093 5.39119C16.0117 5.5236 15.9877 5.65516 15.9388 5.77824C15.8899 5.90132 15.8171 6.01346 15.7245 6.10816C15.6319 6.20286 15.5215 6.27822 15.3995 6.32988C15.2776 6.38154 15.1466 6.40846 15.0142 6.40909C14.8817 6.40971 14.7505 6.38403 14.6281 6.33352C14.5057 6.28302 14.3945 6.2087 14.301 6.11488L11.5 3.37588V11.9999C11.5 12.2651 11.3947 12.5194 11.2071 12.707C11.0196 12.8945 10.7652 12.9999 10.5 12.9999C10.2348 12.9999 9.98044 12.8945 9.7929 12.707C9.60537 12.5194 9.50001 12.2651 9.50001 11.9999V3.37588L6.70001 6.11488C6.60609 6.20681 6.49497 6.27933 6.373 6.32829C6.25103 6.37724 6.12061 6.40168 5.98919 6.40019C5.85778 6.39871 5.72794 6.37133 5.60711 6.31963C5.48628 6.26793 5.37683 6.19291 5.28501 6.09888V6.09988Z"
                            fill="#737373" />
                    </svg>

                    {{ isUploadingPhoto ? 'Uploading...' : 'Upload a new photo' }}
                </label>
                <input id="profilePhoto" type="file" :accept="profileInputAccept"
                    @change="handlePhotoChange" :disabled="isUploadingPhoto" class="hidden" />
            </div>
        </div>
    </div>
</template>
