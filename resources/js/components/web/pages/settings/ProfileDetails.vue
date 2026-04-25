<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute();
const { toast } = useSweetAlert();
const { isMobile } = useDeviceDetection();
interface Props {
    about?: string;
    imprint?: string;
    displayEuropeanDispute?: boolean;
    shareFavorites?: boolean;
    maxChars?: number;
}

const props = withDefaults(defineProps<Props>(), {
    about: '',
    imprint: '',
    displayEuropeanDispute: false,
    shareFavorites: false,
    maxChars: 250,
});

// About section
const aboutText = ref(props.about || '');
const charCount = computed(() => (aboutText.value || '').length);

// Imprint section
const imprintName = ref(props.imprint);
const displayEuropeanDispute = ref(props.displayEuropeanDispute);

// Favourites section
const showFavourites = ref(props.shareFavorites);

// Watch for prop changes
watch(() => props.about, (newAbout) => {
    if (newAbout !== undefined) {
        aboutText.value = newAbout || '';
    }
}, { immediate: true });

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

watch(() => props.shareFavorites, (newValue) => {
    if (newValue !== undefined) {
        showFavourites.value = newValue;
    }
}, { immediate: true });

// Save all profile details
const isSaving = ref(false);

const saveProfileDetails = async () => {
    if (isSaving.value) return;

    isSaving.value = true;

    try {
        const response = await axios.post(route('my-account.settings.profile'), {
            about: aboutText.value,
            imprint: imprintName.value,
            display_european_dispute: displayEuropeanDispute.value,
            share_favorites: showFavourites.value,
        });

        toast('Profile details updated successfully', 'success');

        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['user', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to update profile details';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="space-y-4">
        <!-- About Section -->
        <div class=" md:border border-gray-normal rounded-md md:px-4 py-2">
            <div class="flex items-center justify-between md:my-2">
                <h3 class="text-normal font-medium text-black-light">About</h3>
            </div>
            <div class="flex  md:flex-row lg:flex-row items-center justify-between my-3">
                <p class="  text-xsmall md:text-small text-pcity">Tell us something about yourself</p>
                <span v-if="!isMobile" class="text-xsmall ps-20 mt-2  lg:ps-0 lg:mt-0 text-gray-light">
                    Characters: {{ charCount }}/{{ maxChars }}
                </span>
            </div>
            <textarea v-model="aboutText" :maxlength="maxChars" rows="3"
                class="w-full px-2 py-1.5 border border-graylightest text-small text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent resize-none"></textarea>
            <p class=" text-xxsmall md:text-xsmall text-gray-lighter mt-2">
                This info is shown on your public profile "About Omerkhalid"
            </p>
        </div>

        <!-- Imprint Section -->
        <div class=" md:border border-graylightest rounded-md md:px-4 pt-2 md:py-2">
            <h3 class="text-normal font-medium text-black-light mb-3">Imprint</h3>
            <div class="space-y-4">
                <div class="mb-3">
                    <textarea id="imprintName" v-model="imprintName" type="text" rows="3"
                        class="w-full px-2 py-1.5 border border-graylightest text-small text-black-light rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
                <p class=" text-xxsmall md:text-xsmall text-gray-lighter">
                    Your imprint information is publicly visible on your profile page<br> What should I take note of
                    as
                    a commercial advertiser?More info
                </p>
                <div class="flex justify-between items-center gap-3 border border-graylightest md:border-none md:bg-gray-50 py-4 px-2 rounded-md">
                    <label for="displayDispute" class=" text-xsmall md:text-small text-gray-normal w-md">
                        Display link to European Online Dispute Resolution platform (ODR) in imprint
                    </label>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input v-model="displayEuropeanDispute" type="checkbox" class="peer sr-only" />
                        <div class="peer h-5 w-8.5 rounded-full transition-colors peer-focus:outline-none"
                            :class="displayEuropeanDispute ? 'bgc-green' : 'bg-gray-200'">
                        </div>
                        <div
                            class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-3.5">
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Favourites Section -->
        <div class="md:border border-gray-normal rounded-md md:px-4 py-2">
            <h3 class="text-normal font-medium text-black-light mb-3 md:mt-2">Favourites</h3>
            <div class="flex items-center justify-between py-4 border border-graylightest md:border-none md:bg-gray-50 px-2 rounded-md">
                <p class=" text-xsmall md:text-small text-gray-normal">My favourites ads are visible to other Bylaa users</p>
                <label class="relative inline-flex cursor-pointer items-center">
                    <input v-model="showFavourites" type="checkbox" class="peer sr-only" />
                    <div class="peer h-5 w-8.5 rounded-full transition-colors peer-focus:outline-none"
                        :class="showFavourites ? 'bgc-green' : 'bg-gray-200'">
                    </div>
                    <div
                        class="absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-3.5">
                    </div>
                </label>
            </div>
        </div>

        <!-- Single Save Button -->
        <div class="pt-4">
            <button type="button" @click="saveProfileDetails" :disabled="isSaving"
                class="px-6 py-2 text-gray-normal text-small rounded-lg border border-graylightest font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                {{ isSaving ? 'Saving...' : 'Save Changes' }}
            </button>
        </div>
    </div>
</template>
