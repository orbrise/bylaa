<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    about?: string;
    maxChars?: number;
}

const props = withDefaults(defineProps<Props>(), {
    about: '',
    maxChars: 250,
});

const aboutText = ref(props.about);
const charCount = computed(() => aboutText.value.length);
const isSaving = ref(false);

// Watch for prop changes
watch(() => props.about, (newAbout) => {
    if (newAbout !== undefined) {
        aboutText.value = newAbout;
    }
}, { immediate: true });

const saveAbout = async () => {
    if (isSaving.value) return;
    
    isSaving.value = true;
    
    try {
        const response = await axios.post(route('my-account.settings.profile'), {
            about: aboutText.value,
        });
        
        toast('About section updated successfully', 'success');
        
        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update about section';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="border border-gray-normal rounded-md px-4 py-2">
        <div class="flex items-center justify-between my-2">
            <h3 class="text-normal font-medium text-black-light">About</h3>
        </div>
        <div class="flex flex-col md:flex-row lg:flex-row items-center justify-between my-3">
            <p class="text-small text-black-light">Tell us something about yourself</p>
            <span class="text-xsmall ps-20 mt-2 md:ps-0 md:mt-0 lg:ps-0 lg:mt-0 text-gray-light">
                Characters: {{ charCount }}/{{ maxChars }}
            </span>
        </div>
        <textarea v-model="aboutText" :maxlength="maxChars" rows="3"
            class="w-full px-4 py-2.5 border border-gray-normal text-small text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent resize-none"></textarea>
        <p class="text-xsmall text-gray-lighter mt-2">
            This info is shown on your public profile "About Omerkhalid"
        </p>
        <div class="pt-4">
            <button type="button" @click="saveAbout" :disabled="isSaving"
                class="px-6 py-2 text-gray-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                {{ isSaving ? 'Saving...' : 'Save' }}
            </button>
        </div>
    </div>
</template>

