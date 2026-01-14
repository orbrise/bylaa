<script setup lang="ts">
import { computed } from 'vue';

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    children?: Category[];
}

interface Props {
    categories: Category[];
    selectedCategory: Category | null;
    selectedSubcategory: Category | null;
    selectedNestedSubcategory: Category | null;
    categoryPath: string;
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
});

const emit = defineEmits<{
    'select-main-category': [category: Category];
    'select-subcategory': [subcategory: Category];
    'select-nested-subcategory': [nestedSubcategory: Category];
    'back-to-categories': [];
    'back-to-subcategories': [];
    'change-selection': [];
}>();

const subcategories = computed(() => {
    if (!props.selectedCategory) return [];
    return props.selectedCategory.children || [];
});

const nestedSubcategories = computed(() => {
    if (!props.selectedSubcategory) return [];
    return props.selectedSubcategory.children || [];
});
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Category</h2>
            <svg
                v-if="isCompleted"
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
                    @click="emit('select-main-category', category)"
                    class="flex flex-col items-center gap-3 rounded-lg border-2 border-gray-300 bg-white p-4 transition-colors hover:border-blue-500 hover:bg-blue-50"
                >
                    <div
                        v-if="category.icon"
                        class="flex items-center justify-center rounded-lg p-3"
                        :style="{ backgroundColor: category.color || '#f3f4f6' }"
                    >
                        <div
                            class="flex items-center justify-center [&>svg]:h-8 [&>svg]:w-8 [&>svg]:fill-white [&>svg]:text-white"
                            v-html="category.icon"
                        ></div>
                    </div>
                    <span class="text-lg font-medium text-gray-900 text-center">
                        {{ category.name }}
                    </span>
                </button>
            </div>
        </div>

        <!-- Subcategories -->
        <div v-else class="space-y-4">
            <div class="flex items-center gap-2 mb-4">
                <button
                    v-if="selectedSubcategory && nestedSubcategories.length > 0"
                    @click="emit('back-to-subcategories')"
                    class="text-blue-600 hover:underline text-sm"
                >
                    ← Back to subcategories
                </button>
                <button
                    v-else
                    @click="emit('back-to-categories')"
                    class="text-blue-600 hover:underline text-sm"
                >
                    ← Back to categories
                </button>
            </div>
            
            <!-- Show nested subcategories if a subcategory with children is selected -->
            <div v-if="selectedSubcategory && nestedSubcategories.length > 0" class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ selectedSubcategory.name }}
                </h3>
                <p class="text-sm text-gray-600 mb-4">
                    Select a subcategory option
                </p>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <button
                        v-for="nestedSubcat in nestedSubcategories"
                        :key="nestedSubcat.id"
                        @click="emit('select-nested-subcategory', nestedSubcat)"
                        :class="[
                            'flex items-center gap-3 rounded-lg border-2 px-4 py-3 text-left text-sm transition-colors',
                            selectedNestedSubcategory?.id === nestedSubcat.id
                                ? 'border-blue-600 bg-blue-50 text-blue-700'
                                : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400',
                        ]"
                    >
                        <div
                            v-if="nestedSubcat.icon"
                            class="flex items-center justify-center rounded p-2 shrink-0"
                            :style="{ backgroundColor: nestedSubcat.color || '#f3f4f6' }"
                        >
                            <div
                                class="flex items-center justify-center [&>svg]:h-5 [&>svg]:w-5 [&>svg]:fill-white [&>svg]:text-white"
                                v-html="nestedSubcat.icon"
                            ></div>
                        </div>
                        <span>{{ nestedSubcat.name }}</span>
                    </button>
                </div>
            </div>
            
            <!-- Show regular subcategories -->
            <div v-else class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">
                    {{ selectedCategory.name }}
                </h3>
                <div v-if="subcategories.length > 0" class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <button
                        v-for="subcat in subcategories"
                        :key="subcat.id"
                        @click="emit('select-subcategory', subcat)"
                        :class="[
                            'flex items-center gap-3 rounded-lg border-2 px-4 py-3 text-left text-sm transition-colors',
                            selectedSubcategory?.id === subcat.id
                                ? 'border-blue-600 bg-blue-50 text-blue-700'
                                : 'border-gray-300 bg-white text-gray-700 hover:border-gray-400',
                        ]"
                    >
                        <div
                            v-if="subcat.icon"
                            class="flex items-center justify-center rounded p-2 shrink-0"
                            :style="{ backgroundColor: subcat.color || '#f3f4f6' }"
                        >
                            <div
                                class="flex items-center justify-center [&>svg]:h-5 [&>svg]:w-5 [&>svg]:fill-white [&>svg]:text-white"
                                v-html="subcat.icon"
                            ></div>
                        </div>
                        <span class="flex-1">
                            {{ subcat.name }}
                            <span v-if="subcat.children && subcat.children.length > 0" class="ml-2 text-xs text-gray-500">
                                ({{ subcat.children.length }})
                            </span>
                        </span>
                    </button>
                </div>
                <div v-else class="text-sm text-gray-500">
                    No subcategories available for this category.
                </div>
            </div>
        </div>

        <!-- Selected Category Display -->
        <div
            v-if="categoryPath"
            class="mt-4 flex items-center gap-2 rounded-lg bg-green-50 border border-green-200 p-3"
        >
            <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
            <span class="text-sm text-gray-700">
                <span class="font-medium">Selected:</span>
                <span class="font-semibold text-green-700">{{ categoryPath }}</span>
            </span>
            <button
                @click="emit('change-selection')"
                class="ml-auto text-sm text-blue-600 hover:underline"
            >
                Change
            </button>
        </div>
    </div>
</template>

