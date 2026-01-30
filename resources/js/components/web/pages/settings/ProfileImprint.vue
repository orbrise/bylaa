<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Props {
    imprint?: string;
    displayEuropeanDispute?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    imprint: '',
    displayEuropeanDispute: false,
});

const imprintName = ref(props.imprint);
const displayEuropeanDispute = ref(props.displayEuropeanDispute);
const isSaving = ref(false);

// Watch for prop changes
watch(() => props.imprint, (newImprint) => {
    if (newImprint !== undefined) {
        imprintName.value = newImprint;
    }
}, { immediate: true });

watch(() => props.displayEuropeanDispute, (newValue) => {
    if (newValue !== undefined) {
        displayEuropeanDispute.value = newValue;
    }
}, { immediate: true });

const saveImprint = async () => {
    if (isSaving.value) return;
    
    isSaving.value = true;
    
    try {
        const response = await axios.post(route('my-account.settings.profile'), {
            imprint: imprintName.value,
            display_european_dispute: displayEuropeanDispute.value,
        });
        
        toast('Imprint section updated successfully', 'success');
        
        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update imprint section';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="border border-gray-normal rounded-md px-4 py-2">
        <h3 class="text-normal font-medium text-black-light mb-3">Imprint</h3>
        <div class="space-y-4">
            <div class="mb-3">
                <textarea id="imprintName" v-model="imprintName" type="text" rows="2"
                    class="w-full px-4 py-2.5 border border-gray-normal text-small text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
            </div>
            <p class="text-xsmall text-gray-lighter">
                Your imprint information is publicly visible on your profile page<br> What should I take note of
                as
                a commercial advertiser?More info
            </p>
            <div class="flex justify-between items-center gap-3 bg-gray-50 py-4 px-6 rounded-md">
                <label for="displayDispute" class="text-small text-gray-normal">
                    Display link to European Online Dispute Resolution platform (ODR) in imprint
                </label>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input v-model="displayEuropeanDispute" type="checkbox" class="peer sr-only" />
                    <div class="peer h-6 w-11 rounded-full transition-colors peer-focus:outline-none"
                        :class="displayEuropeanDispute ? 'bgc-green' : 'bgc-gray-dark'">
                    </div>
                    <div
                        class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                    </div>
                </label>
            </div>
        </div>
        <div class="pt-4">
            <button type="button" @click="saveImprint" :disabled="isSaving"
                class="px-6 py-2 text-gray-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                {{ isSaving ? 'Saving...' : 'Save' }}
            </button>
        </div>
    </div>
</template>

