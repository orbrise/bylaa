<script setup lang="ts">
import { computed } from 'vue';
import StepTitle from './StepTitle.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    children?: Category[];
}

const { isMobile } = useDeviceDetection();
interface Props {
    categories: Category[];
    selectedCategory: Category | null;
    selectedSubcategory: Category | null;
    selectedNestedSubcategory: Category | null;
    categoryPath: string;
    isCompleted?: boolean;
    title?: string;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
    title: '',
});

const emit = defineEmits<{
    'select-main-category': [category: Category];
    'select-subcategory': [subcategory: Category];
    'select-nested-subcategory': [nestedSubcategory: Category];
    'back-to-categories': [];
    'back-to-subcategories': [];
    'change-selection': [];
    'update:title': [value: string];
}>();

const subcategories = computed(() => {
    if (!props.selectedCategory) return [];
    return props.selectedCategory.children || [];
});

const nestedSubcategories = computed(() => {
    if (!props.selectedSubcategory) return [];
    return props.selectedSubcategory.children || [];
});

const title = computed({
    get: () => props.title,
    set: (value: string) => emit('update:title', value),
});

// Helper function to check if icon is valid HTML (SVG or image) vs plain text/slug
const hasValidIcon = (icon: string | undefined | null): boolean => {
    if (!icon || !icon.trim()) return false;
    // Check if it contains HTML tags (SVG or img)
    const trimmedIcon = icon.trim();
    return trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG') || trimmedIcon.includes('<img') || trimmedIcon.includes('<IMG');
};

// Helper to convert color to rgba with opacity for light background variant
const colorToRgba = (color: string, opacity: number = 0.12): string => {
    if (!color) return `rgba(100, 100, 100, ${opacity})`;

    // Handle hex colors (with or without #)
    const hexMatch = color.match(/^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i);
    if (hexMatch) {
        const r = parseInt(hexMatch[1], 16);
        const g = parseInt(hexMatch[2], 16);
        const b = parseInt(hexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle short hex colors (#abc -> #aabbcc)
    const shortHexMatch = color.match(/^#?([a-f\d])([a-f\d])([a-f\d])$/i);
    if (shortHexMatch) {
        const r = parseInt(shortHexMatch[1] + shortHexMatch[1], 16);
        const g = parseInt(shortHexMatch[2] + shortHexMatch[2], 16);
        const b = parseInt(shortHexMatch[3] + shortHexMatch[3], 16);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Handle rgb/rgba colors - extract rgb values
    const rgbMatch = color.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)(?:,\s*[\d.]+)?\)/i);
    if (rgbMatch) {
        const r = parseInt(rgbMatch[1]);
        const g = parseInt(rgbMatch[2]);
        const b = parseInt(rgbMatch[3]);
        return `rgba(${r}, ${g}, ${b}, ${opacity})`;
    }

    // Fallback: if color format is not recognized
    return `rgba(100, 100, 100, ${opacity})`;
};

// Helper for soft background colors - creates a very light variant
const getSoftColor = (color: string) => {
    return colorToRgba(color, 0.12);
};
</script>

<template>
    <div class="space-y-5 ">

        <!-- Custom Category Header Area -->
        <div class="mt-6">
            <div class="flex items-center gap-1 mb-1">
                <!-- Hardcoded Edit Icon -->
                <div v-if="!isMobile" class="flex h-7 w-7 items-center justify-center rounded-full bg-blue text-white">
                    <svg  width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="0.570988" width="35" height="35" rx="17.5" transform="rotate(0.934762 0.570988 0)"
                            fill="#237CCA" />
                        <path
                            d="M24.1739 11.1047L24.5458 11.4889C24.8348 11.7874 24.827 12.2624 24.5286 12.5482L23.6044 13.4457L22.1875 11.9818L23.1116 11.0873C23.4101 10.7984 23.885 10.8062 24.1708 11.1046L24.1739 11.1047ZM16.8493 17.1516L21.111 13.0237L22.5279 14.4876L18.2632 18.6124C18.1711 18.7015 18.0575 18.7653 17.9351 18.7977L16.0987 19.2897L16.6503 17.4703C16.6867 17.349 16.7542 17.2376 16.8462 17.1484L16.8493 17.1516ZM22.0696 10.0108L15.8043 16.0719C15.528 16.3393 15.3257 16.6704 15.2166 17.0343L14.272 20.1443C14.1928 20.4056 14.26 20.688 14.4506 20.8849C14.6412 21.0817 14.9212 21.1582 15.1849 21.0875L18.324 20.2448C18.6945 20.1446 19.032 19.9532 19.3051 19.6889L25.5705 13.6278C26.4628 12.7641 26.486 11.3393 25.6224 10.447L25.2505 10.0627C24.3868 9.17039 22.962 9.14714 22.0696 10.0108ZM13.1416 11.0841C11.623 11.0593 10.3718 12.2703 10.3471 13.7888L10.2084 22.2877C10.1836 23.8063 11.3946 25.0574 12.9132 25.0822L21.412 25.2209C22.9306 25.2456 24.1818 24.0346 24.2065 22.5161L24.2636 19.0166C24.2704 18.601 23.9415 18.2612 23.526 18.2544C23.1104 18.2477 22.7706 18.5765 22.7638 18.9921L22.7067 22.4916C22.6955 23.1822 22.127 23.7323 21.4365 23.7211L12.9376 23.5824C12.2471 23.5711 11.6969 23.0027 11.7082 22.3122L11.8469 13.8133C11.8581 13.1228 12.4266 12.5726 13.1171 12.5839L16.6166 12.641C17.0322 12.6477 17.372 12.3189 17.3788 11.9033C17.3855 11.4877 17.0567 11.1479 16.6411 11.1412L13.1416 11.0841Z"
                            fill="white" />
                    </svg>

                </div>
                <h2 v-if="!isMobile" class="text-normal xxl:text-large font-medium text-black-light">
                    Category<span class="text-orange">*</span>
                </h2>
                <h2  v-if="isMobile" class="text-normal font-medium text-black-light">
                    Select Category<span class="text-orange">*</span>
                </h2>
            </div>

            <div class="mb-6">
                <p class="text-gray-normal text-small xxl:text-nsmall ">Recommended categories:</p>
                <div  v-if="!isMobile" class="flex flex-wrap gap-3">
                    <button type="button"
                        class="px-2 py-1 bg-white border border-grey-lightest rounded-sm text-blue text-small xxl:text-nsmall hover:bg-gray-50 transition-colors">
                        Education & Training
                    </button>
                    <button type="button"
                        class="px-2 py-1 bg-white border border-grey-lightest rounded-sm text-blue text-small xxl:text-nsmall hover:bg-gray-50 transition-colors">
                        Transportation & Logistics
                    </button>
                </div>
            </div>
        </div>

        <!-- Main Categories -->
        <div v-if="!selectedCategory" class="space-y-4">
            <!-- Mobile: Card-style grid layout (like MobileCategory) -->
            <div class="grid grid-cols-2 md:hidden gap-y-2 gap-x-2  ">
                <button v-for="category in categories" :key="category.id"
                    @click="emit('select-main-category', category)"
                    class="flex flex-col items-center group  rounded-lg p-4 border border-grey-lightest hover:border-light-purple transition-transform group-active:scale-95">
                    <!-- Icon Container with layered backgrounds -->
                    <div class="w-[68px] h-[68px] rounded-2xl flex items-center justify-center mb-2 relative"
                        :style="{ backgroundColor: getSoftColor(category.color || '#f3f4f6') }">
                        <!-- Inner vibrant color background -->
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center [&>svg]:w-5 [&>svg]:h-5 relative "
                            :style="{ backgroundColor: category.color || '#f3f4f6' }">
                            <div v-if="hasValidIcon(category.icon)"
                                class="w-9 h-9 flex items-center justify-center [&>svg]:w-5 [&>svg]:h-5"
                                v-html="category.icon" :style="{ color: '#ffffff' }"></div>
                            <div v-else class="w-9 h-9 flex items-center justify-center">
                                <span class="text-xs font-semibold text-white">{{ category.name ?
                                    category.name.charAt(0).toUpperCase() : '' }}</span>
                            </div>
                        </div>
                    </div>
                    <!-- Label -->
                    <span class="text-xsmall font-medium text-black-dark text-center leading-tight mt-1">
                        {{ category.name }}
                    </span>
                </button>
            </div>

            <!-- Desktop/Tablet: Original horizontal layout -->
            <div class="hidden md:grid md:grid-cols-3 gap-3">
                <button v-for="category in categories" :key="category.id"
                    @click="emit('select-main-category', category)"
                    class="flex items-center gap-2 rounded-sm border border-grey-lightest bg-white px-2 py-1 transition-colors">
                    <div v-if="hasValidIcon(category.icon)" class="flex items-center justify-center rounded-full p-1.5"
                        :style="{ backgroundColor: category.color || '#f3f4f6' }">
                        <div class="flex items-center justify-center [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-none [&>svg]:text-white"
                            v-html="category.icon"></div>
                    </div>
                    <div v-else class="flex items-center justify-center rounded-full p-1.5 h-6 w-6"
                        :style="{ backgroundColor: category.color || '#f3f4f6' }">
                        <span class="text-xs font-semibold text-white">{{ category.name ?
                            category.name.charAt(0).toUpperCase() : '' }}</span>
                    </div>
                    <span class="text-nsmall xxl:text-nlarge font-medium text-black-light text-center">
                        {{ category.name }}
                    </span>
                </button>
            </div>
        </div>

        <!-- Subcategories -->
        <div v-else class="space-y-4">
            <div   class="  flex items-center gap-2 mb-4">
                <button v-if="selectedSubcategory && nestedSubcategories.length > 0"
                    @click="emit('back-to-subcategories')" class="text-blue hover:underline text-small">
                    ← Back to subcategories
                </button>
                <button v-else @click="emit('back-to-categories')" class="text-blue hover:underline text-small xxl:text-nsmall">
                    ← Back to categories
                </button>
            </div>

            <!-- Show nested subcategories if a subcategory with children is selected -->
            <div v-if="selectedSubcategory && nestedSubcategories.length > 0" class="space-y-4">
                <div class="flex items-center gap-2 mb-4">
                    <div v-if="hasValidIcon(selectedSubcategory.icon)"
                        class="flex items-center justify-center rounded-full p-1.5 h-8 w-8"
                        :style="{ backgroundColor: selectedSubcategory.color || '#f3f4f6' }">
                        <div class="flex items-center justify-center [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-white [&>svg]:text-white"
                            v-html="selectedSubcategory.icon"></div>
                    </div>
                    <div v-else class="flex items-center justify-center rounded-full p-1.5 h-8 w-8"
                        :style="{ backgroundColor: selectedSubcategory.color || '#f3f4f6' }">
                        <span class="text-small  font-semibold text-white">{{ selectedSubcategory.name ?
                            selectedSubcategory.name.charAt(0).toUpperCase() : '' }}</span>
                    </div>
                    <div class="flex gap-2 items-center">
                        <span class="text-normal font-medium text-black-light">
                            {{ selectedSubcategory.name }}
                        </span>
                        <span>
                            <svg width="6" height="11" viewBox="0 0 6 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.201463 9.47055L0.518683 9.78777C0.782803 10.0519 1.20576 10.0519 1.46519 9.78777L5.53982 5.71783C5.67188 5.58577 5.73523 5.41492 5.73523 5.24407C5.73523 5.07322 5.67188 4.90237 5.53982 4.77031L1.46519 0.700371C1.20107 0.436251 0.778103 0.436251 0.518683 0.700371L0.201463 1.01759C-0.0579564 1.28171 -0.0579564 1.70937 0.201463 1.96879L3.47306 5.24407L0.201463 8.51935C-0.0532565 8.78347 -0.0579564 9.20643 0.201463 9.47055Z"
                                    fill="#445F77" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button v-for="nestedSubcat in nestedSubcategories" :key="nestedSubcat.id"
                        @click="emit('select-nested-subcategory', nestedSubcat)" :class="[
                            'flex items-center rounded-sm border px-4 py-2 text-center text-small transition-colors',
                            selectedNestedSubcategory?.id === nestedSubcat.id
                                ? 'border-light-blue bg-blue-50 text-blue font-medium'
                                : 'border-grey-lightest bg-white text-black-light hover:bg-gray-50',
                        ]">
                        <!-- <div v-if="nestedSubcat.icon" class="mr-2 flex items-center justify-center rounded p-1 shrink-0"
                            :style="{ backgroundColor: nestedSubcat.color || '#f3f4f6' }">
                            <div class="flex items-center justify-center [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-white [&>svg]:text-white"
                                v-html="nestedSubcat.icon"></div>
                        </div> -->
                        <span>{{ nestedSubcat.name }}</span>
                    </button>
                </div>
            </div>

            <!-- Show regular subcategories -->
            <div v-else class="space-y-4 md:border rounded-md border-gray-light">
                <!-- <h3 class="text-lg font-semibold text-gray-900">
                    {{ selectedCategory.name }}
                </h3> -->
                <div class="flex items-center gap-2 md:bg-blue-50  md:px-2 py-2">
                    <div v-if="hasValidIcon(selectedCategory.icon)"
                     class=" hidden md:flex items-center justify-center rounded-full p-1.5 h-8 w-8"
                        :style="{ backgroundColor: selectedCategory.color || '#f3f4f6' }">
                        <div class="flex items-center justify-center [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-none [&>svg]:text-white"
                            v-html="selectedCategory.icon"></div>
                    </div>
                    <div v-else class="flex items-center justify-center rounded-full p-1.5 h-8 w-8"
                        :style="{ backgroundColor: selectedCategory.color || '#f3f4f6' }">
                        <span class="text-small font-semibold text-white">{{ selectedCategory.name ?
                            selectedCategory.name.charAt(0).toUpperCase() : '' }}</span>
                    </div>
                    <div class="flex gap-2 items-center flex-wrap">
                        <span class="text-nlarge text-black-light">
                            {{ selectedCategory.name }}
                        </span>
                        <span>
                            <svg width="6" height="11" viewBox="0 0 6 11" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.201463 9.47055L0.518683 9.78777C0.782803 10.0519 1.20576 10.0519 1.46519 9.78777L5.53982 5.71783C5.67188 5.58577 5.73523 5.41492 5.73523 5.24407C5.73523 5.07322 5.67188 4.90237 5.53982 4.77031L1.46519 0.700371C1.20107 0.436251 0.778103 0.436251 0.518683 0.700371L0.201463 1.01759C-0.0579564 1.28171 -0.0579564 1.70937 0.201463 1.96879L3.47306 5.24407L0.201463 8.51935C-0.0532565 8.78347 -0.0579564 9.20643 0.201463 9.47055Z"
                                    fill="#445F77" />
                            </svg>
                        </span>

                        <!-- Selected Subcategory Name (Mobile Only) -->
                        <span v-if="selectedSubcategory && isMobile" class="text-small text-black-light">
                            {{ selectedSubcategory.name }}
                        </span>
                    </div>

                </div>

                <div v-if="subcategories.length > 0" class=" md:flex md:flex-wrap space-y-2 md:space-y-0 gap-3  md:px-2 pb-4">
                    <button v-for="subcat in subcategories" :key="subcat.id" @click="emit('select-subcategory', subcat)"
                        :class="[
                            'flex items-center rounded-lg md:rounded-sm border  px-2 py-2 text-center text-small transition-colors',
                            selectedSubcategory?.id === subcat.id
                                ? 'border-[#7B7BFF] md:border-[#DBE6F0] md:bg-blue-50  text-black-light md:text-blue   w-full md:w-auto '
                                : 'border-grey-lightest bg-white text-black-light hover:bg-gray-50 w-full md:w-auto ',
                        ]">
                        <!-- <div v-if="subcat.icon" class="mr-2 flex items-center justify-center rounded p-1 shrink-0"
                            :style="{ backgroundColor: subcat.color || '#f3f4f6' }">
                            <div class="flex items-center justify-center [&>svg]:h-4 [&>svg]:w-4 [&>svg]:fill-white [&>svg]:text-white"
                                v-html="subcat.icon"></div>
                        </div> -->
                        <span>
                            {{ subcat.name }}
                        </span>
                    </button>
                </div>
                <div v-else class="text-small xxl:text-nsmall text-gray-500">
                    No subcategories available for this category.
                </div>
            </div>
        </div>

        <!-- Selected Category Display -->
        <div v-if="categoryPath && !isMobile"
            class="mt-4 flex items-center gap-2 rounded-md bg-green-50 border border-green-200 px-2 py-2">
            <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            <span class="text-small xxl:text-nsmall text-black-dark">
                <span class="">Selected:</span>
                <span class=" text-small xxl:text-nsmall text-green">{{ categoryPath }}</span>
            </span>
            <button @click="emit('change-selection')" class="ml-auto text-small xxl:text-nsmall text-blue ">
                Change
            </button>
        </div>
    </div>
</template>
