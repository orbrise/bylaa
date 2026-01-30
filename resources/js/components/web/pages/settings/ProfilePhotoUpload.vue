<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    profileImage?: string;
}

const props = withDefaults(defineProps<Props>(), {
    profileImage: '',
});

// Profile photo
const profilePhoto = ref<File | null>(null);
const isUploadingPhoto = ref(false);

// Helper function to get image URL
const getImageUrl = (imagePath: string | null | undefined): string => {
    if (!imagePath) {
        return '';
    }
    // If it's already a full URL (starts with http:// or https://), use it directly
    if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
        return imagePath;
    }
    // If it starts with /storage/, use it as is
    if (imagePath.startsWith('/storage/')) {
        return imagePath;
    }
    // Otherwise, prepend /storage/
    return `/storage/${imagePath}`;
};

const profilePhotoPreview = ref(getImageUrl(props.profileImage));

// Load initial profile image and watch for changes
watch(() => props.profileImage, (newImage) => {
    profilePhotoPreview.value = getImageUrl(newImage);
}, { immediate: true, deep: true });

const validateImage = (file: File): string | null => {
    // Validate file type
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/svg', 'image/svg+xml'];
    if (!allowedTypes.includes(file.type)) {
        return 'Invalid file type. Only JPG, PNG, WebP, and SVG are allowed.';
    }
    
    // Validate file size (max 1MB)
    const maxSize = 1 * 1024 * 1024; // 1MB
    if (file.size > maxSize) {
        return 'File size exceeds maximum allowed size of 1MB.';
    }
    
    return null;
};

const validateImageDimensions = (file: File): Promise<string | null> => {
    return new Promise((resolve) => {
        // Skip dimension validation for SVG files
        if (file.type === 'image/svg+xml' || file.type === 'image/svg') {
            resolve(null);
            return;
        }
        
        const img = new Image();
        const objectUrl = URL.createObjectURL(file);
        
        img.onload = () => {
            URL.revokeObjectURL(objectUrl);
            
            // Validate dimensions (max 500x500)
            if (img.width > 500 || img.height > 500) {
                resolve('Image dimensions must not exceed 500x500 pixels.');
            } else {
                resolve(null);
            }
        };
        
        img.onerror = () => {
            URL.revokeObjectURL(objectUrl);
            resolve('Failed to load image. Please try another file.');
        };
        
        img.src = objectUrl;
    });
};

const handlePhotoChange = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (!target.files || !target.files[0]) {
        return;
    }
    
    const file = target.files[0];
    
    // Validate file type and size
    const validationError = validateImage(file);
    if (validationError) {
        toast(validationError, 'error');
        target.value = ''; // Reset input
        return;
    }
    
    // Validate dimensions (skip for SVG)
    if (file.type !== 'image/svg+xml') {
        const dimensionError = await validateImageDimensions(file);
        if (dimensionError) {
            toast(dimensionError, 'error');
            target.value = ''; // Reset input
            return;
        }
    }
    
    // Set file and preview
    profilePhoto.value = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        profilePhotoPreview.value = e.target?.result as string;
    };
    reader.readAsDataURL(file);
    
    // Auto-upload the image
    await uploadProfileImage();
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
            
            // Update preview with the new image URL from response
            if (response.data?.profile_image) {
                profilePhotoPreview.value = response.data.profile_image;
            } else if (response.data?.image_url) {
                profilePhotoPreview.value = response.data.image_url;
            }
            
            // Small delay to ensure database update is complete, then reload (including profile completion)
            setTimeout(() => {
                router.reload({ 
                    only: ['user', 'profileCompletion'],
                });
            }, 100);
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
        profilePhotoPreview.value = getImageUrl(props.profileImage);
    } finally {
        isUploadingPhoto.value = false;
    }
};
</script>

<template>
    <div class="border border-gray-normal rounded-md px-4 py-2">
        <h3 class="text-normal font-medium text-black-light mb-4">Your profile photo</h3>
        <div class="flex flex-col md:flex-row lg:flex-row items-center lg:ps-5 justify-between pb-4">
            <div class="relative">
                <div class="h-50 w-50 rounded-full overflow-hidden bg-white border border-gray-normal">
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
            <div class="flex pt-5 md:pt-0 lg:pt-0">
                <label for="profilePhoto"
                    class="inline-flex items-center gap-2 px-4 py-2 border border-gray-normal rounded-md text-small text-black-light bg-white hover:bg-gray-50 cursor-pointer transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-upload" viewBox="0 0 16 16">
                        <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5"/>
                        <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708z"/>
                    </svg>
                    {{ isUploadingPhoto ? 'Uploading...' : 'Upload a new photo' }}
                </label>
                <input id="profilePhoto" type="file" accept="image/jpeg,image/jpg,image/png,image/webp,image/svg+xml" @change="handlePhotoChange"
                    :disabled="isUploadingPhoto" class="hidden" />
            </div>
        </div>
    </div>
</template>

