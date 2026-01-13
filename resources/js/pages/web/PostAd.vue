<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { ref, computed, watch, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

// Props
interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    children?: Category[];
}

interface Props {
    categories?: Category[];
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
});

const reloadPage = () => {
    if (typeof window !== 'undefined') {
        window.location.reload();
    }
};

// Step definitions
const steps = [
    { id: 1, name: 'Title', key: 'title' },
    { id: 2, name: 'Category', key: 'category' },
    { id: 3, name: 'Description', key: 'description' },
    { id: 4, name: 'Images', key: 'images' },
    { id: 5, name: 'Details about my offer', key: 'details' },
    { id: 6, name: 'Address', key: 'address' },
];

// Current step
const currentStep = ref(1);

// Form data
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

// Category custom fields for step 5
const categoryAttributes = ref<Array<{
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[];
    is_required: boolean;
    help_text?: string;
}>>([]);
const customFields = categoryAttributes; // Alias for backward compatibility


const loading = ref(false);
const categoryId = ref<number | null>(null);

// Categories from database
const categories = computed(() => props.categories || []);

const selectedCategory = ref<Category | null>(null);
const selectedSubcategory = ref<Category | null>(null);
const subcategories = computed(() => {
    if (!selectedCategory.value) return [];
    return selectedCategory.value.children || [];
});

const conditions = ['New', 'Used', 'For parts or not working'];

// Validation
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
            // Check required category attributes
            const requiredAttributesValid = categoryAttributes.value
                .filter(attr => attr.is_required)
                .every(attr => {
                    const value = formData.value.attributes[attr.slug];
                    return value !== null && value !== undefined && value !== '';
                });
            return baseValid && requiredAttributesValid;
        case 6:
            return (
                formData.value.address.trim().length > 0 &&
                formData.value.city.trim().length > 0 &&
                formData.value.postalCode.trim().length > 0
            );
        default:
            return false;
    }
};

// Check if step is completed
const isStepCompleted = (step: number): boolean => {
    return isStepValid(step);
};

// Get completed steps summary
const completedStepsSummary = computed(() => {
    const summary: Array<{ step: number; name: string; value: string }> = [];
    steps.forEach((step) => {
        if (isStepCompleted(step.id)) {
            let value = '';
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
                    break;
                case 'details':
                    value = `Price: ${formData.value.price}`;
                    break;
                case 'address':
                    value = `${formData.value.address}, ${formData.value.city}`;
                    break;
            }
            summary.push({ step: step.id, name: step.name, value });
        }
    });
    return summary;
});

// Load draft data from session
const loadDraftData = async () => {
    try {
        const response = await axios.get(route('ads.draft'));
        const draft = response.data;

        if (draft && draft.data && Object.keys(draft.data).length > 0) {
            // Restore step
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
                formData.value.uploadedImages = data.images;
                formData.value.imagePreviews = data.images.map((img: any) => img.url);
            }

            // Restore category selection
            if (data.categoryId && props.categories) {
                // Find the category in the categories tree
                let found = false;
                for (const mainCat of props.categories) {
                    // Check if it's a main category
                    if (mainCat.id === data.categoryId) {
                        selectedCategory.value = mainCat;
                        selectedSubcategory.value = mainCat;
                        found = true;
                        break;
                    }
                    // Check if it's a subcategory
                    if (mainCat.children && mainCat.children.length > 0) {
                        for (const subCat of mainCat.children) {
                            if (subCat.id === data.categoryId) {
                                selectedCategory.value = mainCat;
                                selectedSubcategory.value = subCat;
                                found = true;
                                break;
                            }
                        }
                        if (found) break;
                    }
                }
            }

            // Load category attributes if on step 5
            if (currentStep.value === 5 && formData.value.categoryId) {
                await loadCategoryAttributes();
            }
        } else {
            // No draft data, initialize session
            await initAdSession();
        }
    } catch (error) {
        console.error('Failed to load draft data:', error);
        // Initialize session if loading fails
        await initAdSession();
    }
};

// Initialize ad creation session
const initAdSession = async () => {
    try {
        await axios.post(route('ads.init'));
    } catch (error) {
        console.error('Failed to initialize ad session:', error);
    }
};

// Save step data to session
const saveStepToSession = async () => {
    try {
        const stepData: Record<string, any> = {};
        
        switch (currentStep.value) {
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
        }

        await axios.post(route('ads.save-step'), {
            step: currentStep.value,
            data: stepData,
        });
    } catch (error) {
        console.error('Failed to save step:', error);
    }
};

// Load category attributes when step 5 is reached
const loadCategoryAttributes = async () => {
    if (!formData.value.categoryId) {
        categoryAttributes.value = [];
        return;
    }

    try {
        const response = await axios.get(route('ads.category-attributes'), {
            params: { category_id: formData.value.categoryId },
        });
        categoryAttributes.value = response.data.attributes || response.data.customFields || [];
        
        // If no category attributes exist, default attributes will be shown in template
        // No need to set defaultAttributes here as they're already defined
    } catch (error) {
        console.error('Failed to load category attributes:', error);
        categoryAttributes.value = [];
    }
};

// Watch for step changes
watch(currentStep, async (newStep) => {
    if (newStep === 5) {
        await loadCategoryAttributes();
    }
    await saveStepToSession();
});

// Navigation
const nextStep = async () => {
    if (isStepValid(currentStep.value) && currentStep.value < steps.length) {
        await saveStepToSession();
        currentStep.value++;
    }
};

const previousStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
    }
};

const goToStep = (step: number) => {
    // Allow going to any completed step for editing, or next step if previous is completed
    if (isStepCompleted(step) || step <= currentStep.value || isStepCompleted(step - 1)) {
        currentStep.value = step;
    }
};

// Category selection
const selectMainCategory = async (category: Category) => {
    selectedCategory.value = category;
    selectedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryPath = '';
    formData.value.categoryId = null;
    await saveStepToSession();
};

const selectSubcategory = async (subcategory: Category) => {
    if (!selectedCategory.value) return;
    
    selectedSubcategory.value = subcategory;
    formData.value.category = subcategory.name;
    formData.value.categoryId = subcategory.id;
    formData.value.categoryPath = `${selectedCategory.value.name} > ${subcategory.name}`;
    await saveStepToSession();
};

// Image handling
const handleImageUpload = async (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        const files = Array.from(target.files);
        const formDataUpload = new FormData();
        
        files.forEach((file) => {
            if (file.type.startsWith('image/')) {
                formDataUpload.append('images[]', file);
            }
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
                // Update previews from uploaded images
                formData.value.imagePreviews = formData.value.uploadedImages.map(img => img.url);
            }
        } catch (error) {
            console.error('Failed to upload images:', error);
            alert('Failed to upload images. Please try again.');
        } finally {
            loading.value = false;
            // Reset input
            if (target) {
                target.value = '';
            }
        }
    }
};

const removeImage = async (index: number) => {
    try {
        // If image was uploaded, remove from server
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
        // Still remove from local state
        formData.value.images.splice(index, 1);
        formData.value.imagePreviews.splice(index, 1);
        formData.value.uploadedImages.splice(index, 1);
    }
};

// Submit form
const submitForm = async () => {
    if (!isStepValid(currentStep.value)) {
        return;
    }

    try {
        loading.value = true;
        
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
            // Redirect to ad details page
            router.visit(route('ad.details', { slug: response.data.ad_slug }));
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

// Initialize on mount
onMounted(async () => {
    // Load existing draft data first, then initialize if needed
    await loadDraftData();
});
</script>

<template>
    <WebLayout>
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-900">Post ad</h1>
                <button
                    class="rounded-md p-2 text-gray-600 hover:bg-gray-100"
                    @click="reloadPage"
                >
                    <svg
                        class="h-5 w-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                        />
                    </svg>
                </button>
            </div>

            <!-- Completed Steps Summary -->
            <div
                v-if="completedStepsSummary.length > 0"
                class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm"
            >
                <h2 class="mb-3 text-sm font-semibold text-gray-700">
                    Completed Steps:
                </h2>
                <div class="space-y-2">
                    <button
                        v-for="item in completedStepsSummary"
                        :key="item.step"
                        @click="goToStep(item.step)"
                        class="flex w-full items-center gap-2 rounded-md p-2 text-left text-sm transition-colors hover:bg-gray-50"
                    >
                        <svg
                            class="h-5 w-5 shrink-0 text-green-600"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <span class="font-medium text-gray-900"
                            >{{ item.name }}:</span
                        >
                        <span class="text-gray-600">{{ item.value }}</span>
                    </button>
                </div>
            </div>

            <!-- Step Progress Indicator -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div
                        v-for="(step, index) in steps"
                        :key="step.id"
                        class="flex flex-1 items-center"
                    >
                        <div class="flex flex-col items-center">
                            <button
                                @click="goToStep(step.id)"
                                :disabled="
                                    step.id > currentStep &&
                                    !isStepCompleted(step.id) &&
                                    !isStepCompleted(step.id - 1)
                                "
                                :class="[
                                    'flex h-10 w-10 items-center justify-center rounded-full border-2 transition-colors',
                                    isStepCompleted(step.id)
                                        ? 'border-green-600 bg-green-600 text-white'
                                        : step.id === currentStep
                                          ? 'border-blue-600 bg-blue-600 text-white'
                                          : step.id < currentStep
                                            ? 'border-gray-300 bg-gray-100 text-gray-600'
                                            : 'border-gray-300 bg-white text-gray-400',
                                    step.id > currentStep &&
                                    !isStepCompleted(step.id) &&
                                    !isStepCompleted(step.id - 1)
                                        ? 'cursor-not-allowed opacity-50'
                                        : 'cursor-pointer hover:border-blue-500',
                                ]"
                            >
                                <svg
                                    v-if="isStepCompleted(step.id)"
                                    class="h-6 w-6"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                                <span v-else class="text-sm font-semibold">{{
                                    step.id
                                }}</span>
                            </button>
                            <span
                                :class="[
                                    'mt-2 text-xs font-medium',
                                    step.id === currentStep
                                        ? 'text-blue-600'
                                        : 'text-gray-500',
                                ]"
                            >
                                {{ step.name }}
                            </span>
                        </div>
                        <div
                            v-if="index < steps.length - 1"
                            :class="[
                                'mx-2 h-0.5 flex-1',
                                step.id < currentStep
                                    ? 'bg-green-600'
                                    : 'bg-gray-300',
                            ]"
                        ></div>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                <!-- Step 1: Title -->
                <div v-if="currentStep === 1" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Title
                        </h2>
                        <svg
                            v-if="isStepCompleted(1)"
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
                    <input
                        v-model="formData.title"
                        type="text"
                        placeholder="Enter ad title"
                        class="w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    />
                </div>

                <!-- Step 2: Category -->
                <div v-if="currentStep === 2" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Category
                        </h2>
                        <svg
                            v-if="isStepCompleted(2)"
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
                    
                    <!-- Main Categories -->
                    <div v-if="!selectedCategory" class="space-y-4">
                        <p class="text-sm text-gray-600 mb-4">
                            Select a main category to see subcategories
                        </p>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <button
                                v-for="category in categories"
                                :key="category.id"
                                @click="selectMainCategory(category)"
                                class="flex flex-col items-center gap-2 rounded-lg border-2 border-gray-300 bg-white p-4 transition-colors hover:border-blue-500 hover:bg-blue-50"
                            >
                                
                                <span class="text-3xl font-medium text-gray-900 text-center">
                                    {{ category.name }}
                                </span>

                                <div
                                    v-if="category.icon"
                                    class="text-sm"
                                    v-html="category.icon"
                                ></div>
                            </button>
                        </div>
                    </div>

                    <!-- Subcategories -->
                    <div v-else class="space-y-4">
                        <div class="flex items-center gap-2 mb-4">
                            <button
                                @click="selectedCategory = null; selectedSubcategory = null; formData.category = ''; formData.categoryId = null; formData.categoryPath = '';"
                                class="text-blue-600 hover:underline text-sm"
                            >
                                ← Back to categories
                            </button>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ selectedCategory.name }}
                        </h3>
                        <div v-if="subcategories.length > 0" class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <button
                                v-for="subcat in subcategories"
                                :key="subcat.id"
                                @click="selectSubcategory(subcat)"
                                :class="[
                                    'rounded-lg border-2 px-4 py-3 text-left text-sm transition-colors',
                                    selectedSubcategory?.id === subcat.id
                                        ? 'border-blue-600 bg-blue-50 text-blue-700'
                                        : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400',
                                ]"
                            >
                                {{ subcat.name }}
                            </button>
                        </div>
                        <div v-else class="text-sm text-gray-500">
                            No subcategories available for this category.
                        </div>
                    </div>

                    <!-- Selected Category Display -->
                    <div
                        v-if="formData.categoryPath"
                        class="mt-4 flex items-center gap-2 rounded-lg bg-green-50 border border-green-200 p-3"
                    >
                        <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm text-gray-700">
                            <span class="font-medium">Selected:</span>
                            <span class="font-semibold text-green-700">{{ formData.categoryPath }}</span>
                        </span>
                        <button
                            @click="
                                selectedCategory = null;
                                selectedSubcategory = null;
                                formData.category = '';
                                formData.categoryId = null;
                                formData.categoryPath = '';
                            "
                            class="ml-auto text-sm text-blue-600 hover:underline"
                        >
                            Change
                        </button>
                    </div>
                </div>

                <!-- Step 3: Description -->
                <div v-if="currentStep === 3" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Description
                        </h2>
                        <svg
                            v-if="isStepCompleted(3)"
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
                        v-model="formData.description"
                        rows="6"
                        placeholder="Enter detailed description"
                        class="w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    ></textarea>
                </div>

                <!-- Step 4: Images -->
                <div v-if="currentStep === 4" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Images
                        </h2>
                        <svg
                            v-if="isStepCompleted(4)"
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
                            v-if="formData.uploadedImages.length > 0"
                            class="grid grid-cols-4 gap-4"
                        >
                            <div
                                v-for="(image, index) in formData.uploadedImages"
                                :key="index"
                                class="relative"
                            >
                                <img
                                    :src="image.url"
                                    :alt="image.name || `Image ${index + 1}`"
                                    class="h-24 w-full rounded-md object-cover"
                                />
                                <button
                                    @click="removeImage(index)"
                                    class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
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
                            <span class="text-sm text-gray-600"
                                >Click to upload images</span
                            >
                            <input
                                type="file"
                                multiple
                                accept="image/*"
                                @change="handleImageUpload"
                                class="hidden"
                            />
                        </label>
                    </div>
                </div>

                <!-- Step 5: Details about my offer -->
                <div v-if="currentStep === 5" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Details about my offer
                        </h2>
                        <svg
                            v-if="isStepCompleted(5)"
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
                    
                    <!-- Tip Banner -->
                    <div class="rounded-lg bg-green-50 border border-green-200 p-4 mb-4">
                        <div class="flex items-start gap-2">
                            <svg class="h-5 w-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            <p class="text-sm text-green-800">
                                Adding more info increases your ad's views and interest from others.
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <!-- Common Fields -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Price</label
                            >
                            <input
                                v-model="formData.price"
                                type="text"
                                placeholder="e.g., PKR 300"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Phone number</label
                            >
                            <input
                                v-model="formData.phoneNumber"
                                type="tel"
                                placeholder="Phone number"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                            <p class="mt-1 text-xs text-blue-600 border border-blue-200 bg-blue-50 rounded p-2">
                                This phone number will be shown on your ad.
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Website</label
                            >
                            <input
                                v-model="formData.website"
                                type="url"
                                placeholder="Website"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>

                        <!-- Category-specific Attributes -->
                        <div v-if="categoryAttributes.length > 0" class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                                Additional Details
                            </h3>
                            <div class="space-y-4">
                                <!-- Category-specific attributes -->
                                <div
                                    v-for="attr in categoryAttributes"
                                    :key="attr.id"
                                >
                                    <label class="block text-sm font-medium text-gray-700">
                                        {{ attr.name }}
                                        <span v-if="attr.is_required" class="text-red-500">*</span>
                                    </label>
                                    
                                    <!-- Text Input -->
                                    <input
                                        v-if="attr.type === 'text'"
                                        v-model="formData.attributes[attr.slug]"
                                        type="text"
                                        :placeholder="attr.help_text || attr.name"
                                        :required="attr.is_required"
                                        class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                    />
                                    
                                    <!-- Number Input -->
                                    <input
                                        v-else-if="attr.type === 'number'"
                                        v-model.number="formData.attributes[attr.slug]"
                                        type="number"
                                        :placeholder="attr.help_text || attr.name"
                                        :required="attr.is_required"
                                        class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                    />
                                    
                                    <!-- Date Input -->
                                    <input
                                        v-else-if="attr.type === 'date'"
                                        v-model="formData.attributes[attr.slug]"
                                        type="date"
                                        :required="attr.is_required"
                                        class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                    />
                                    
                                    <!-- Select Dropdown -->
                                    <select
                                        v-else-if="attr.type === 'select' && attr.options"
                                        v-model="formData.attributes[attr.slug]"
                                        :required="attr.is_required"
                                        class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                    >
                                        <option value="">{{ attr.help_text || `Select ${attr.name}` }}</option>
                                        <option
                                            v-for="option in attr.options"
                                            :key="option"
                                            :value="option"
                                        >
                                            {{ option }}
                                        </option>
                                    </select>
                                    
                                    <!-- Boolean/Checkbox -->
                                    <div v-else-if="attr.type === 'boolean' || attr.type === 'checkbox'" class="mt-2">
                                        <input
                                            v-model="formData.attributes[attr.slug]"
                                            type="checkbox"
                                            :id="`attr-${attr.slug}`"
                                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                        />
                                        <label :for="`attr-${attr.slug}`" class="ml-2 text-sm text-gray-700">
                                            {{ attr.help_text || attr.name }}
                                        </label>
                                    </div>
                                    
                                    <!-- Help Text -->
                                    <p v-if="attr.help_text && attr.type !== 'boolean' && attr.type !== 'checkbox'" class="mt-1 text-xs text-gray-500">
                                        {{ attr.help_text }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 6: Address -->
                <div v-if="currentStep === 6" class="space-y-4">
                    <div class="flex items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Address
                        </h2>
                        <svg
                            v-if="isStepCompleted(6)"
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
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Postal address</label
                            >
                            <input
                                v-model="formData.address"
                                type="text"
                                placeholder="e.g., 56989, Boma, street 1"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >City</label
                            >
                            <input
                                v-model="formData.city"
                                type="text"
                                placeholder="Enter city"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Postal Code</label
                            >
                            <input
                                v-model="formData.postalCode"
                                type="text"
                                placeholder="Enter postal code"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>
                        <p class="text-sm text-gray-500">
                            Please ensure the city is correct. You cannot change
                            it later, even with a Premium Feature.
                        </p>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="mt-8 flex justify-between">
                    <button
                        v-if="currentStep > 1"
                        @click="previousStep"
                        class="rounded-md border border-gray-300 bg-white px-6 py-2 text-gray-700 hover:bg-gray-50"
                    >
                        Previous
                    </button>
                    <div v-else></div>
                    <button
                        v-if="currentStep < steps.length"
                        @click="nextStep"
                        :disabled="!isStepValid(currentStep)"
                        :class="[
                            'rounded-md px-6 py-2 font-medium text-white transition-colors',
                            isStepValid(currentStep)
                                ? 'bg-green-600 hover:bg-green-700'
                                : 'cursor-not-allowed bg-gray-400',
                        ]"
                    >
                        Next
                    </button>
                    <button
                        v-else
                        @click="submitForm"
                        :disabled="!isStepValid(currentStep)"
                        :class="[
                            'rounded-md px-6 py-2 font-medium text-white transition-colors',
                            isStepValid(currentStep)
                                ? 'bg-green-600 hover:bg-green-700'
                                : 'cursor-not-allowed bg-gray-400',
                        ]"
                    >
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </WebLayout>
</template>

