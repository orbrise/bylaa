<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { ref, computed } from 'vue';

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
    categoryPath: '',
    description: '',
    images: [] as File[],
    imagePreviews: [] as string[],
    price: '',
    phoneNumber: '',
    condition: '',
    canShip: false,
    address: '',
    city: '',
    postalCode: '',
});

// Categories data (example)
const categories = [
    {
        name: 'Multimedia & Electronics',
        subcategories: [
            'Laptops, Notebooks & Accessories',
            'Mobile Phones & Accessories',
            'Audio & Headphones',
            'TV & Video',
        ],
    },
    {
        name: 'Vehicles',
        subcategories: ['Cars', 'Motorcycles', 'Bicycles', 'Auto Rickshaws'],
    },
    {
        name: 'Fashion & Beauty',
        subcategories: ["Men's Clothes", "Women's Clothes", 'Accessories & Jewellery'],
    },
];

const selectedCategory = ref('');
const selectedSubcategory = ref('');

const conditions = ['New', 'Used', 'For parts or not working'];

// Validation
const isStepValid = (step: number): boolean => {
    switch (step) {
        case 1:
            return formData.value.title.trim().length > 0;
        case 2:
            return formData.value.category.length > 0;
        case 3:
            return formData.value.description.trim().length > 0;
        case 4:
            return formData.value.images.length > 0;
        case 5:
            return (
                formData.value.price.length > 0 &&
                formData.value.phoneNumber.length > 0 &&
                formData.value.condition.length > 0
            );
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
                    value = `${formData.value.images.length} image(s)`;
                    break;
                case 'details':
                    value = `Price: ${formData.value.price}, Condition: ${formData.value.condition}`;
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

// Navigation
const nextStep = () => {
    if (isStepValid(currentStep.value) && currentStep.value < steps.length) {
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
const selectCategory = (category: string, subcategory: string) => {
    selectedCategory.value = category;
    selectedSubcategory.value = subcategory;
    formData.value.category = subcategory;
    formData.value.categoryPath = `${category} > ${subcategory}`;
};

// Image handling
const handleImageUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        const files = Array.from(target.files);
        files.forEach((file) => {
            if (file.type.startsWith('image/')) {
                formData.value.images.push(file);
                const reader = new FileReader();
                reader.onload = (e) => {
                    if (e.target?.result) {
                        formData.value.imagePreviews.push(
                            e.target.result as string,
                        );
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }
};

const removeImage = (index: number) => {
    formData.value.images.splice(index, 1);
    formData.value.imagePreviews.splice(index, 1);
};

// Submit form
const submitForm = () => {
    if (isStepValid(currentStep.value)) {
        // Here you would submit the form data
        console.log('Form submitted:', formData.value);
        // You can use Inertia router.post() here
    }
};
</script>

<template>
    <WebLayout>
        <div class="container mx-auto px-4 py-8 max-w-4xl">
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
                    <div class="space-y-4">
                        <div
                            v-for="category in categories"
                            :key="category.name"
                            class="space-y-2"
                        >
                            <h3 class="font-medium text-gray-700">
                                {{ category.name }}
                            </h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    v-for="subcat in category.subcategories"
                                    :key="subcat"
                                    @click="selectCategory(category.name, subcat)"
                                    :class="[
                                        'rounded-md border px-4 py-2 text-left text-sm transition-colors',
                                        formData.category === subcat
                                            ? 'border-blue-600 bg-blue-50 text-blue-700'
                                            : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400',
                                    ]"
                                >
                                    {{ subcat }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        v-if="formData.categoryPath"
                        class="mt-4 flex items-center gap-2 text-sm text-gray-600"
                    >
                        <span>Selected:</span>
                        <span class="font-medium">{{ formData.categoryPath }}</span>
                        <button
                            @click="
                                formData.category = '';
                                formData.categoryPath = '';
                                selectedCategory = '';
                                selectedSubcategory = '';
                            "
                            class="text-blue-600 hover:underline"
                        >
                            Change category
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
                            v-if="formData.imagePreviews.length > 0"
                            class="grid grid-cols-4 gap-4"
                        >
                            <div
                                v-for="(preview, index) in formData.imagePreviews"
                                :key="index"
                                class="relative"
                            >
                                <img
                                    :src="preview"
                                    :alt="`Preview ${index + 1}`"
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
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Price</label
                            >
                            <input
                                v-model="formData.price"
                                type="text"
                                placeholder="e.g., ₹300"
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
                                placeholder="e.g., +92369836589"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700"
                                >Condition</label
                            >
                            <select
                                v-model="formData.condition"
                                class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                            >
                                <option value="">Select condition</option>
                                <option
                                    v-for="condition in conditions"
                                    :key="condition"
                                    :value="condition"
                                >
                                    {{ condition }}
                                </option>
                            </select>
                        </div>
                        <div class="flex items-center gap-2">
                            <input
                                v-model="formData.canShip"
                                type="checkbox"
                                id="canShip"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            />
                            <label for="canShip" class="text-sm text-gray-700"
                                >I can ship this item</label
                            >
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

