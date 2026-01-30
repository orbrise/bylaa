<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    categories?: Category[];
    selectedCategories?: number[];
}

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
    selectedCategories: () => [],
});

const selectedCategories = ref<number[]>(props.selectedCategories || []);
const isSaving = ref(false);

// Watch for prop changes
watch(() => props.selectedCategories, (newCategories) => {
    if (newCategories && Array.isArray(newCategories)) {
        selectedCategories.value = [...newCategories];
    }
}, { immediate: true, deep: true });

// Watch for categories prop changes
watch(() => props.categories, () => {
    // Categories are passed as props, no need to load
}, { immediate: true });

const toggleCategory = (categoryId: number) => {
    const index = selectedCategories.value.indexOf(categoryId);
    if (index > -1) {
        selectedCategories.value.splice(index, 1);
    } else {
        selectedCategories.value.push(categoryId);
    }
};

const saveCategories = async () => {
    if (isSaving.value) return;
    
    isSaving.value = true;
    
    try {
        const response = await axios.post(route('my-account.settings.categories'), {
            category_ids: selectedCategories.value,
        });
        
        toast('Profile categories updated successfully', 'success');
        
        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'categories', 'selectedCategories', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update profile categories';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};

// Categories are passed as props, no need to load on mount
</script>

<template>
    <div class="border border-gray-normal rounded-md px-4 py-2">
        <h3 class="text-normal font-medium text-black-light my-2">Ads on your profile</h3>
        <p class="text-xsmall text-gray-normal mb-4">Display your ads from these categories on your profile</p>

        <div v-if="!props.categories || props.categories.length === 0" class="py-8 text-center">
            <p class="text-small text-gray-light">No categories available</p>
        </div>

        <div v-else class="space-y-3 mb-3">
            <div v-for="category in props.categories" :key="category.id"
                class="flex items-center justify-between py-4 px-2 bg-gray-50 rounded-md">
                <span class="text-small text-gray-normal">{{ category.name }}</span>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input 
                        :checked="selectedCategories.includes(category.id)"
                        @change="toggleCategory(category.id)"
                        type="checkbox" 
                        class="peer sr-only" />
                    <div class="peer h-6 w-11 rounded-full transition-colors peer-focus:outline-none"
                        :class="selectedCategories.includes(category.id) ? 'bgc-green' : 'bgc-gray-dark'">
                    </div>
                    <div
                        class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                    </div>
                </label>
            </div>
        </div>

        <div class="pt-4">
            <button type="button" @click="saveCategories" :disabled="isSaving"
                class="px-2 py-2 text-gray-normal text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                {{ isSaving ? 'Saving...' : 'Save' }}
            </button>
        </div>
    </div>
</template>

