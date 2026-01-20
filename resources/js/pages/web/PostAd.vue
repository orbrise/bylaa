<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { ref, computed, watch, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';
import PreviousStepsSummary from '@/components/web/pages/postad/PreviousStepsSummary.vue';
import StepTitle from '@/components/web/pages/postad/StepTitle.vue';
import StepCategory from '@/components/web/pages/postad/StepCategory.vue';
import StepDescription from '@/components/web/pages/postad/StepDescription.vue';
import StepImages from '@/components/web/pages/postad/StepImages.vue';
import StepDetails from '@/components/web/pages/postad/StepDetails.vue';
import StepAddress from '@/components/web/pages/postad/StepAddress.vue';
import StepReview from '@/components/web/pages/postad/StepReview.vue';
import StepNavigation from '@/components/web/pages/postad/StepNavigation.vue';

const { route } = useRoute();

// ============================================
// TYPES & INTERFACES
// ============================================

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    children?: Category[];
}

interface CustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[];
    is_required: boolean;
    help_text?: string;
}

interface Props {
    categories?: Category[];
}

// ============================================
// PROPS & CONSTANTS
// ============================================

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
});

const steps = [
    { id: 1, name: 'Title', key: 'title' },
    { id: 2, name: 'Category', key: 'category' },
    { id: 3, name: 'Description', key: 'description' },
    { id: 4, name: 'Images', key: 'images' },
    { id: 5, name: 'Details about my offer', key: 'details' },
    { id: 6, name: 'Address', key: 'address' },
    { id: 7, name: 'Review', key: 'review' },
];

// ============================================
// STATE MANAGEMENT
// ============================================

const currentStep = ref(1);
const loading = ref(false);
const categoryId = ref<number | null>(null);

const selectedCategory = ref<Category | null>(null);
const selectedSubcategory = ref<Category | null>(null);
const selectedNestedSubcategory = ref<Category | null>(null);

const formData = ref({
    title: '',
    category: '',
    categoryId: null as number | null,
    categoryPath: '',
    description: '',
    images: [] as File[],
    imagePreviews: [] as string[],
    uploadedImages: [] as Array<{ path: string; url: string; name: string }>,
    price: '',
    phoneNumber: '',
    website: '',
    condition: '',
    canShip: false,
    shippingCost: '',
    address: '',
    city: '',
    postalCode: '',
    attributes: {} as Record<string, any>,
});

const categoryCustomFields = ref<CustomField[]>([]);
const categoryAttributes = categoryCustomFields; // Alias for backward compatibility

// ============================================
// COMPUTED PROPERTIES
// ============================================

const categories = computed(() => props.categories || []);

const subcategories = computed(() => {
    if (!selectedCategory.value) return [];
    return selectedCategory.value.children || [];
});

const nestedSubcategories = computed(() => {
    if (!selectedSubcategory.value) return [];
    return selectedSubcategory.value.children || [];
});

const completedStepsSummary = computed(() => {
    const summary: Array<{ step: number; name: string; value: string; images?: Array<{ path: string; url: string; name: string }> }> = [];
    steps.forEach((step) => {
        if (isStepCompleted(step.id) && step.id < currentStep.value) {
            let value = '';
            let images: Array<{ path: string; url: string; name: string }> | undefined = undefined;

            switch (step.key) {
                case 'title':
                    value = formData.value.title;
                    break;
                case 'category':
                    value = formData.value.categoryPath || formData.value.category;
                    break;
                case 'description':
                    value =
                        formData.value.description.length > 50
                            ? formData.value.description.substring(0, 50) + '...'
                            : formData.value.description;
                    break;
                case 'images':
                    value = `${formData.value.uploadedImages.length} image(s)`;
                    // Include image data for display
                    images = formData.value.uploadedImages.map(img => ({
                        path: img.path,
                        url: img.url,
                        name: img.name,
                    }));
                    break;
                case 'details':
                    const detailsParts = [];
                    if (formData.value.price) detailsParts.push(`Price: ${formData.value.price}`);
                    if (formData.value.phoneNumber) detailsParts.push(`Phone: ${formData.value.phoneNumber}`);
                    if (formData.value.website) detailsParts.push(`Website: ${formData.value.website}`);
                    value = detailsParts.length > 0 ? detailsParts.join(', ') : 'Details entered';
                    break;
                case 'address':
                    const addressParts = [];
                    if (formData.value.address) addressParts.push(formData.value.address);
                    if (formData.value.city) addressParts.push(formData.value.city);
                    if (formData.value.postalCode) addressParts.push(formData.value.postalCode);
                    value = addressParts.length > 0 ? addressParts.join(', ') : 'Address entered';
                    break;
            }
            summary.push({ step: step.id, name: step.name, value, images });
        }
    });
    return summary;
});

const detailsData = computed({
    get: () => ({
        price: formData.value.price,
        phoneNumber: formData.value.phoneNumber,
        website: formData.value.website,
        condition: formData.value.condition,
        canShip: formData.value.canShip,
        shippingCost: formData.value.shippingCost,
        attributes: formData.value.attributes,
    }),
    set: (val) => {
        formData.value.price = val.price;
        formData.value.phoneNumber = val.phoneNumber;
        formData.value.website = val.website;
        formData.value.condition = val.condition;
        formData.value.canShip = val.canShip;
        formData.value.shippingCost = val.shippingCost;
        // Ensure attributes object is properly updated for reactivity
        formData.value.attributes = { ...val.attributes };
    },
});

const addressData = computed({
    get: () => ({
        address: formData.value.address,
        city: formData.value.city,
        postalCode: formData.value.postalCode,
    }),
    set: (val) => {
        // Update each field individually to ensure reactivity
        formData.value.address = val.address || '';
        formData.value.city = val.city || '';
        formData.value.postalCode = val.postalCode || '';
    },
});

// ============================================
// VALIDATION & STEP MANAGEMENT
// ============================================

const isStepValid = (step: number): boolean => {
    switch (step) {
        case 1:
            return formData.value.title.trim().length > 0;
        case 2:
            return formData.value.categoryId !== null && formData.value.category.length > 0;
        case 3:
            return formData.value.description.trim().length > 0;
        case 4:
            return formData.value.uploadedImages.length > 0;
        case 5:
            const baseValid = (
                formData.value.price.length > 0 &&
                formData.value.phoneNumber.length > 0
            );
            // Check required custom fields
            const requiredFields = categoryCustomFields.value.filter(customField => customField.is_required);
            const requiredCustomFieldsValid = requiredFields.length === 0 || requiredFields
                .every(customField => {
                    const value = formData.value.attributes[customField.slug];
                    // For boolean/checkbox fields, check if value is explicitly set (true or false)
                    // Note: unchecked checkboxes should be false, not undefined
                    if (customField.type === 'boolean' || customField.type === 'checkbox') {
                        // If required checkbox, it must be checked (true)
                        return value === true;
                    }
                    // For number fields, check if value is not empty (0 is valid)
                    if (customField.type === 'number') {
                        return value !== null && value !== undefined && value !== '';
                    }
                    // For other fields, check if value exists and is not empty
                    return value !== null && value !== undefined && value !== '';
                });
            return baseValid && requiredCustomFieldsValid;
        case 6:
            const addressValid = (
                formData.value.address.trim().length > 0 &&
                formData.value.city.trim().length > 0 &&
                formData.value.postalCode.trim().length > 0
            );
            console.log('Step 6 Validation:', {
                addressValid,
                address: formData.value.address,
                city: formData.value.city,
                postalCode: formData.value.postalCode
            });
            return addressValid;
        case 7:
            // Review step is always valid if all previous steps are completed
            return true;
        default:
            return false;
    }
};

const isStepCompleted = (step: number): boolean => {
    return isStepValid(step);
};

// Computed property for current step validity (reactive)
const currentStepValid = computed(() => {
    return isStepValid(currentStep.value);
});

// ============================================
// SESSION MANAGEMENT
// ============================================

const initAdSession = async () => {
    try {
        await axios.post(route('ads.init'));
    } catch (error) {
        console.error('Failed to initialize ad session:', error);
    }
};

const saveStepToSession = async (step?: number) => {
    try {
        // Use provided step or current step
        const stepToSave = step !== undefined ? step : currentStep.value;
        const stepData: Record<string, any> = {};

        switch (stepToSave) {
            case 1:
                stepData.title = formData.value.title;
                break;
            case 2:
                stepData.category = formData.value.category;
                stepData.categoryId = formData.value.categoryId;
                stepData.categoryPath = formData.value.categoryPath;
                break;
            case 3:
                stepData.description = formData.value.description;
                break;
            case 4:
                stepData.images = formData.value.uploadedImages;
                break;
            case 5:
                stepData.price = formData.value.price;
                stepData.phoneNumber = formData.value.phoneNumber;
                stepData.website = formData.value.website;
                stepData.condition = formData.value.condition;
                stepData.canShip = formData.value.canShip;
                stepData.shippingCost = formData.value.shippingCost;
                stepData.attributes = formData.value.attributes;
                break;
            case 6:
                stepData.address = formData.value.address;
                stepData.city = formData.value.city;
                stepData.postalCode = formData.value.postalCode;
                break;
            case 7:
                // Review step - save all data
                stepData.title = formData.value.title;
                stepData.category = formData.value.category;
                stepData.categoryId = formData.value.categoryId;
                stepData.categoryPath = formData.value.categoryPath;
                stepData.description = formData.value.description;
                stepData.images = formData.value.uploadedImages;
                stepData.price = formData.value.price;
                stepData.phoneNumber = formData.value.phoneNumber;
                stepData.website = formData.value.website;
                stepData.condition = formData.value.condition;
                stepData.canShip = formData.value.canShip;
                stepData.shippingCost = formData.value.shippingCost;
                stepData.attributes = formData.value.attributes;
                stepData.address = formData.value.address;
                stepData.city = formData.value.city;
                stepData.postalCode = formData.value.postalCode;
                break;
        }

        await axios.post(route('ads.save-step'), {
            step: stepToSave,
            data: stepData,
        });
        console.log(`Step ${stepToSave} data saved successfully`);
    } catch (error) {
        console.error('Failed to save step:', error);
    }
};

const loadDraftData = async () => {
    try {
        const response = await axios.get(route('ads.draft'));
        const draft = response.data;

        if (draft && draft.data && Object.keys(draft.data).length > 0) {
            if (draft.step) {
                currentStep.value = draft.step;
            }

            const data = draft.data;

            // Restore form data
            if (data.title) formData.value.title = data.title;
            if (data.category) formData.value.category = data.category;
            if (data.categoryId) formData.value.categoryId = data.categoryId;
            if (data.categoryPath) formData.value.categoryPath = data.categoryPath;
            if (data.description) formData.value.description = data.description;
            if (data.price) formData.value.price = data.price;
            if (data.phoneNumber) formData.value.phoneNumber = data.phoneNumber;
            if (data.website) formData.value.website = data.website;
            if (data.condition) formData.value.condition = data.condition;
            if (data.canShip !== undefined) formData.value.canShip = data.canShip;
            if (data.shippingCost) formData.value.shippingCost = data.shippingCost;
            if (data.address) formData.value.address = data.address;
            if (data.city) formData.value.city = data.city;
            if (data.postalCode) formData.value.postalCode = data.postalCode;
            if (data.attributes) formData.value.attributes = data.attributes;

            // Restore images
            if (data.images && Array.isArray(data.images) && data.images.length > 0) {
                // Ensure images have the correct structure
                // Backend provides: path, url, name, size, mime_type
                formData.value.uploadedImages = data.images.map((img: any, index: number) => ({
                    path: img.path || '',
                    url: img.url || '', // Backend already provides full URL via Storage::url()
                    name: img.name || `Image ${index + 1}`,
                    size: img.size || null,
                    mime_type: img.mime_type || null,
                }));
                formData.value.imagePreviews = formData.value.uploadedImages.map((img: any) => img.url);
                console.log('Restored images from draft:', formData.value.uploadedImages);
            }

            // Restore category selection
            if (data.categoryId && props.categories) {
                let found = false;
                for (const mainCat of props.categories) {
                    if (mainCat.id === data.categoryId) {
                        selectedCategory.value = mainCat;
                        selectedSubcategory.value = mainCat;
                        selectedNestedSubcategory.value = null;
                        found = true;
                        break;
                    }
                    if (mainCat.children && mainCat.children.length > 0) {
                        for (const subCat of mainCat.children) {
                            if (subCat.id === data.categoryId) {
                                selectedCategory.value = mainCat;
                                selectedSubcategory.value = subCat;
                                selectedNestedSubcategory.value = null;
                                found = true;
                                break;
                            }
                            if (subCat.children && subCat.children.length > 0) {
                                for (const nestedSubCat of subCat.children) {
                                    if (nestedSubCat.id === data.categoryId) {
                                        selectedCategory.value = mainCat;
                                        selectedSubcategory.value = subCat;
                                        selectedNestedSubcategory.value = nestedSubCat;
                                        found = true;
                                        break;
                                    }
                                }
                                if (found) break;
                            }
                        }
                        if (found) break;
                    }
                }
            }

            // Load category custom fields if on step 5
            if (currentStep.value === 5 && formData.value.categoryId) {
                await loadCategoryCustomFields();
            }
        } else {
            await initAdSession();
        }
    } catch (error) {
        console.error('Failed to load draft data:', error);
        await initAdSession();
    }
};

// ============================================
// CATEGORY MANAGEMENT
// ============================================

const loadCategoryCustomFields = async () => {
    if (!formData.value.categoryId) {
        categoryCustomFields.value = [];
        return;
    }

    try {
        const response = await axios.get(route('ads.category-custom-fields'), {
            params: { category_id: formData.value.categoryId },
        });
        const fields = response.data.customFields || response.data.attributes || [];
        categoryCustomFields.value = fields;
        console.log('Loaded custom fields for category', formData.value.categoryId, ':', fields);
    } catch (error) {
        console.error('Failed to load category custom fields:', error);
        categoryCustomFields.value = [];
    }
};

const selectMainCategory = async (category: Category) => {
    selectedCategory.value = category;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryPath = '';
    formData.value.categoryId = null;
    await saveStepToSession();
};

const selectSubcategory = async (subcategory: Category) => {
    if (!selectedCategory.value) return;

    if (subcategory.children && subcategory.children.length > 0) {
        selectedSubcategory.value = subcategory;
        selectedNestedSubcategory.value = null;
        formData.value.category = '';
        formData.value.categoryId = null;
        formData.value.categoryPath = '';
    } else {
        selectedSubcategory.value = subcategory;
        selectedNestedSubcategory.value = null;
        formData.value.category = subcategory.name;
        formData.value.categoryId = subcategory.id;
        formData.value.categoryPath = `${selectedCategory.value.name} > ${subcategory.name}`;
        await saveStepToSession();
        // Load custom fields when category is selected
        if (currentStep.value >= 2) {
            await loadCategoryCustomFields();
        }
    }
};

const selectNestedSubcategory = async (nestedSubcategory: Category) => {
    if (!selectedSubcategory.value || !selectedCategory.value) return;

    selectedNestedSubcategory.value = nestedSubcategory;
    formData.value.category = nestedSubcategory.name;
    formData.value.categoryId = nestedSubcategory.id;
    formData.value.categoryPath = `${selectedCategory.value.name} > ${selectedSubcategory.value.name} > ${nestedSubcategory.name}`;
    await saveStepToSession();
    // Load custom fields when nested subcategory is selected
    if (currentStep.value >= 2) {
        await loadCategoryCustomFields();
    }
};

const handleBackToCategories = () => {
    selectedCategory.value = null;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

const handleBackToSubcategories = () => {
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

const handleChangeSelection = () => {
    selectedCategory.value = null;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

// ============================================
// IMAGE MANAGEMENT
// ============================================

const handleImageUpload = async (files: File[]) => {
    if (!files || files.length === 0) {
        return;
    }

    const formDataUpload = new FormData();

    // Append all files - they've already been validated in StepImages component
    files.forEach((file) => {
        formDataUpload.append('images[]', file);
    });

    try {
        loading.value = true;
        const response = await axios.post(route('ads.upload-images'), formDataUpload, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        if (response.data.success) {
            formData.value.uploadedImages = response.data.images || [];
            formData.value.imagePreviews = formData.value.uploadedImages.map(img => img.url);
        }
    } catch (error: any) {
        console.error('Failed to upload images:', error);
        let errorMessage = 'Failed to upload images. Please try again.';
        
        if (error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.images) {
                errorMessage = Array.isArray(errors.images) 
                    ? errors.images.join('\n') 
                    : errors.images;
            } else if (error.response.data.message) {
                errorMessage = error.response.data.message;
            }
        } else if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        }
        
        alert(errorMessage);
    } finally {
        loading.value = false;
    }
};

const removeImage = async (index: number) => {
    try {
        if (formData.value.uploadedImages[index]) {
            await axios.post(route('ads.remove-image'), {
                index,
            });
        }

        formData.value.images.splice(index, 1);
        formData.value.imagePreviews.splice(index, 1);
        formData.value.uploadedImages.splice(index, 1);
    } catch (error) {
        console.error('Failed to remove image:', error);
        formData.value.images.splice(index, 1);
        formData.value.imagePreviews.splice(index, 1);
        formData.value.uploadedImages.splice(index, 1);
    }
};

// ============================================
// NAVIGATION
// ============================================

const nextStep = async () => {
    if (isStepValid(currentStep.value) && currentStep.value < steps.length) {
        // Save current step data before moving forward
        await saveStepToSession(currentStep.value);
        currentStep.value++;
    }
};

const previousStep = async () => {
    if (currentStep.value > 1) {
        // Save current step data before going back (in case user made changes)
        await saveStepToSession(currentStep.value);
        currentStep.value--;
    }
};

const goToStep = async (step: number) => {
    // Allow going to any completed step for editing, or next step if previous is completed
    if (isStepCompleted(step) || step <= currentStep.value || isStepCompleted(step - 1)) {
        // Save current step data BEFORE navigating to another step
        // This ensures any edits made to the current step are saved
        await saveStepToSession(currentStep.value);
        currentStep.value = step;
    }
};

// ============================================
// FORM SUBMISSION
// ============================================

const submitForm = async () => {
    if (!isStepValid(currentStep.value)) {
        return;
    }

    try {
        loading.value = true;

        // Save all data to session before submitting (especially important for step 7)
        await saveStepToSession(currentStep.value);

        const response = await axios.post(route('ads.store'), {
            category_id: formData.value.categoryId,
            title: formData.value.title,
            description: formData.value.description,
            price: formData.value.price ? parseFloat(formData.value.price.replace(/[^\d.]/g, '')) : null,
            phone_number: formData.value.phoneNumber,
            website: formData.value.website,
            condition: formData.value.condition,
            address: formData.value.address,
            city: formData.value.city,
            postal_code: formData.value.postalCode,
            can_ship: formData.value.canShip,
            shipping_cost: formData.value.shippingCost ? parseFloat(formData.value.shippingCost.replace(/[^\d.]/g, '')) : null,
            attributes: formData.value.attributes,
        });

        if (response.data.success) {
            router.visit(`${route('packages')}?adId=${response.data.ad_id}`);
        }
    } catch (error: any) {
        console.error('Failed to submit ad:', error);
        if (error.response?.data?.message) {
            alert(error.response.data.message);
        } else {
            alert('Failed to create ad. Please try again.');
        }
    } finally {
        loading.value = false;
    }
};

// ============================================
// LIFECYCLE HOOKS
// ============================================

watch(currentStep, async (newStep, oldStep) => {
    // Load category custom fields when entering step 5
    if (newStep === 5 && formData.value.categoryId) {
        await loadCategoryCustomFields();
    }
    // Note: We don't save here because saveStepToSession is called explicitly
    // in nextStep, previousStep, and goToStep before changing the step
});

// Watch for category changes to load custom fields
watch(() => formData.value.categoryId, async (newCategoryId) => {
    if (newCategoryId && currentStep.value >= 2) {
        await loadCategoryCustomFields();
    } else if (!newCategoryId) {
        categoryCustomFields.value = [];
    }
});

// Watch formData changes to ensure validation updates reactively
watch(() => [
    formData.value.address,
    formData.value.city,
    formData.value.postalCode,
    formData.value.price,
    formData.value.phoneNumber,
    formData.value.attributes
], () => {
    // Force reactivity update by accessing currentStepValid
    // This ensures the Next button state updates when form data changes
}, { deep: true });

onMounted(async () => {
    await loadDraftData();
});

const reloadPage = () => {
    if (typeof window !== 'undefined') {
        window.location.reload();
    }
};

// Discard ad draft
const discardAd = async () => {
    if (!confirm('Are you sure you want to discard this ad? All your progress will be lost.')) {
        return;
    }

    try {
        await axios.post(route('ads.discard'));
        // Reset form data
        currentStep.value = 1;
        formData.value = {
            title: '',
            category: '',
            categoryId: null,
            categoryPath: '',
            description: '',
            images: [],
            imagePreviews: [],
            uploadedImages: [],
            price: '',
            phoneNumber: '',
            website: '',
            condition: '',
            canShip: false,
            shippingCost: '',
            address: '',
            city: '',
            postalCode: '',
            attributes: {},
        };
        selectedCategory.value = null;
        selectedSubcategory.value = null;
        selectedNestedSubcategory.value = null;
        categoryCustomFields.value = [];
        // Initialize new session
        await initAdSession();
        // Reload page to start fresh
        reloadPage();
    } catch (error) {
        console.error('Failed to discard ad:', error);
        alert('Failed to discard ad. Please try again.');
    }
};
</script>

<template>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="container mx-auto px-4 pb-8 pt-5">
            <!-- Header -->
            <div class="mb-1 grid grid-cols-3 items-center px-6">
                <div></div>
                <h1 class="justify-self-center text-xxlarge font-medium text-black-light">Post ad</h1>
                <div class="flex items-center justify-end gap-3">
                    <!-- Discard Button -->
                    <button @click="discardAd"
                        class="flex items-center gap-2 rounded-md border border-red-300 bg-white px-4 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
                        title="Discard this ad and start over">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Discard
                    </button>
                    <!-- Reload Button -->
                    <button class="rounded-md   text-gray-600 hover:bg-gray-100 " @click="reloadPage"
                        title="Reload page">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Form Content -->
            <div class="  bg-white px-6 ">
                <!-- Previous Steps Summary -->
                <PreviousStepsSummary v-if="currentStep > 1" :completed-steps="completedStepsSummary"
                    @edit-step="goToStep" />

                <!-- Step Components -->
                <StepTitle v-if="currentStep === 1" v-model="formData.title" :is-completed="isStepCompleted(1)" />

                <StepCategory v-if="currentStep === 2" :categories="categories" :selected-category="selectedCategory"
                    :selected-subcategory="selectedSubcategory" :selected-nested-subcategory="selectedNestedSubcategory"
                    :category-path="formData.categoryPath" :is-completed="isStepCompleted(2)"
                    @select-main-category="selectMainCategory" @select-subcategory="selectSubcategory"
                    @select-nested-subcategory="selectNestedSubcategory" @back-to-categories="handleBackToCategories"
                    @back-to-subcategories="handleBackToSubcategories" @change-selection="handleChangeSelection" />

                <StepDescription v-if="currentStep === 3" v-model="formData.description" :title="formData.title"
                    :is-completed="isStepCompleted(3)" />

                <StepImages v-if="currentStep === 4" :uploaded-images="formData.uploadedImages" :loading="loading"
                    :title="formData.title" :description="formData.description" @upload="handleImageUpload"
                    @remove="removeImage" />

                <StepDetails v-if="currentStep === 5" v-model="detailsData" :custom-fields="categoryCustomFields"
                    :is-completed="isStepCompleted(5)" />

                <StepAddress v-if="currentStep === 6" v-model="addressData" :is-completed="isStepCompleted(6)" />

                <!-- <StepReview v-if="currentStep === 7" :review-data="{
                    title: formData.title,
                    categoryPath: formData.categoryPath,
                    description: formData.description,
                    uploadedImages: formData.uploadedImages,
                    price: formData.price,
                    phoneNumber: formData.phoneNumber,
                    website: formData.website,
                    condition: formData.condition,
                    canShip: formData.canShip,
                    shippingCost: formData.shippingCost,
                    address: formData.address,
                    city: formData.city,
                    postalCode: formData.postalCode,
                    attributes: formData.attributes,
                    customFields: categoryCustomFields,
                }" :is-completed="isStepCompleted(7)" /> -->

                <!-- Navigation -->
                <StepNavigation :current-step="currentStep" :total-steps="steps.length" :is-valid="currentStepValid"
                    @previous="previousStep" @next="nextStep" @submit="submitForm" />
            </div>
        </div>
    </WebLayout>
</template>
