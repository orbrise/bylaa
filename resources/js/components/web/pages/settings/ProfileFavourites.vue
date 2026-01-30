<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    shareFavorites?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    shareFavorites: false,
});

const showFavourites = ref(props.shareFavorites);
const isSaving = ref(false);

// Watch for prop changes
watch(() => props.shareFavorites, (newValue) => {
    if (newValue !== undefined) {
        showFavourites.value = newValue;
    }
}, { immediate: true });

const saveFavourites = async () => {
    if (isSaving.value) return;
    
    isSaving.value = true;
    
    try {
        const response = await axios.post(route('my-account.settings.profile'), {
            share_favorites: showFavourites.value,
        });
        
        toast('Favourites setting updated successfully', 'success');
        
        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update favourites setting';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="border border-gray-normal rounded-md px-4 py-2">
        <h3 class="text-normal font-medium text-black-light mb-3 mt-2">Favourites</h3>
        <div class="flex items-center justify-between py-4 bg-gray-50 px-6 rounded-md">
            <p class="text-small text-gray-normal">My favourites ads are visible to other Bylaa users</p>
            <label class="relative inline-flex cursor-pointer items-center">
                <input v-model="showFavourites" type="checkbox" class="peer sr-only" />
                <div class="peer h-6 w-11 rounded-full transition-colors peer-focus:outline-none"
                    :class="showFavourites ? 'bgc-green' : 'bgc-gray-dark'">
                </div>
                <div
                    class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                </div>
            </label>
        </div>
        <div class="pt-4">
            <button type="button" @click="saveFavourites" :disabled="isSaving"
                class="px-6 py-2 text-gray-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                {{ isSaving ? 'Saving...' : 'Save' }}
            </button>
        </div>
    </div>
</template>

