<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import { Dialog, DialogContent } from '@/components/ui/dialog';
import { useRoute } from '@/composables/useRoute';
import { usePage } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';

const { route } = useRoute();
const page = usePage();
const { toast: showToast } = useSweetAlert();

interface Props {
    categoryName?: string;
    /** Location name when on a category+location or location-only page */
    locationName?: string | null;
    /** Category slug for API (optional) */
    categorySlug?: string;
    /** Location slug for API (optional) */
    locationSlug?: string;
    /** User has premium subscription: allow Instant, hide upgrade box */
    isPremium?: boolean;
    modelValue: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    categoryName: 'All Categories',
    locationName: null,
    categorySlug: undefined,
    locationSlug: undefined,
    isPremium: false,
    modelValue: false,
});

/** Headline text: "Do not miss out on any ads for {category} {location}" */
const headlineText = computed(() => {
    const category = props.categoryName || 'All Categories';
    const location = props.locationName || 'United Arab Emirates';
    return `Do not miss out on any ads for ${category} ${location}`;
});

const emit = defineEmits(['update:modelValue', 'save']);

const emailEnabled = ref(true);
const pushEnabled = ref(false);
const frequency = ref('daily');
const showDropdown = ref(false);
const saving = ref(false);
const errorMessage = ref('');

/** Instant is only for premium; non-premium get daily/weekly only */
const frequencies = computed(() => {
    const list = [
        { id: 'instant' as const, label: 'Instant', icon: true, premiumOnly: true },
        { id: 'daily' as const, label: 'Daily', icon: false, premiumOnly: false },
        { id: 'weekly' as const, label: 'Weekly', icon: false, premiumOnly: false },
    ];
    return props.isPremium ? list : list.filter((f) => !f.premiumOnly);
});

/** If user is not premium and had instant selected, reset to daily when modal opens */
watch(() => [props.modelValue, props.isPremium], () => {
    if (props.modelValue) {
        errorMessage.value = '';
        if (!props.isPremium && frequency.value === 'instant') frequency.value = 'daily';
    }
}, { immediate: true });

const handleSave = () => {
    const categorySlug = props.categorySlug || null;
    const locationSlug = props.locationSlug || null;
    if (!categorySlug && !locationSlug) {
        errorMessage.value = 'Select a category or location to create an alert.';
        return;
    }
    errorMessage.value = '';
    saving.value = true;
    router.post(route('search-alerts.store'), {
        category_slug: categorySlug,
        location_slug: locationSlug,
        email_enabled: emailEnabled.value,
        push_enabled: pushEnabled.value,
        frequency: frequency.value,
    }, {
        preserveScroll: true,
        onFinish: () => { saving.value = false; },
        onSuccess: () => {
            emit('update:modelValue', false);
            const flash = (page.props as { flash?: { search_alert_action?: string } }).flash;
            const action = flash?.search_alert_action;
            const message = action === 'updated'
                ? 'Search alert updated successfully.'
                : 'Search alert saved successfully.';
            showToast(message, 'success');
        },
    });
};
</script>

<template>
    <Dialog :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class=" w-sm p-0 border-none bg-white rounded-3xl overflow-visible ">
            <!-- Floating Bell Icon -->
            <div class="absolute -top-12 left-1/2 -translate-x-1/2 z-10">
                <svg width="85" height="85" viewBox="0 0 133 133" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="66.5" cy="66.5" r="66.5" fill="#7B7BFF" />
                    <path
                        d="M61.9772 95.1002C62.4863 95.9819 63.2184 96.714 64.1001 97.223C64.9818 97.732 65.9819 98 67 98C68.0181 98 69.0182 97.732 69.8999 97.223C70.7816 96.714 71.5137 95.9819 72.0228 95.1002M96 57.4001C96 50.73 93.68 44.93 90.2 40L96 57.4001ZM41.6598 78.6456C41.281 79.0608 41.0309 79.5772 40.9402 80.1319C40.8494 80.6866 40.9218 81.2557 41.1485 81.77C41.3753 82.2844 41.7466 82.7217 42.2173 83.0289C42.6881 83.336 43.2379 83.4998 43.8 83.5002H90.2C90.762 83.5004 91.312 83.3373 91.783 83.0307C92.254 82.7241 92.6258 82.2873 92.8532 81.7733C93.0805 81.2593 93.1536 80.6903 93.0636 80.1356C92.9735 79.5808 92.7242 79.0642 92.346 78.6485C88.489 74.6726 84.4 70.4472 84.4 57.4001C84.4 52.7853 82.5668 48.3595 79.3037 45.0964C76.0405 41.8332 71.6148 40 67 40C62.3852 40 57.9595 41.8332 54.6963 45.0964C51.4332 48.3595 49.6 52.7853 49.6 57.4001C49.6 70.4472 45.5081 74.6726 41.6598 78.6456ZM43.8 40C40.32 44.93 38 50.73 38 57.4001L43.8 40Z"
                        fill="#7B7BFF" />
                    <path
                        d="M61.9772 95.1002C62.4863 95.9819 63.2184 96.714 64.1001 97.223C64.9818 97.732 65.9819 98 67 98C68.0181 98 69.0182 97.732 69.8999 97.223C70.7816 96.714 71.5137 95.9819 72.0228 95.1002M96 57.4001C96 50.73 93.68 44.93 90.2 40M43.8 40C40.32 44.93 38 50.73 38 57.4001M41.6598 78.6456C41.281 79.0608 41.0309 79.5772 40.9402 80.1319C40.8494 80.6866 40.9218 81.2557 41.1485 81.77C41.3753 82.2844 41.7466 82.7217 42.2173 83.0289C42.6881 83.336 43.2379 83.4998 43.8 83.5002H90.2C90.762 83.5004 91.312 83.3373 91.783 83.0307C92.254 82.7241 92.6258 82.2873 92.8532 81.7733C93.0805 81.2593 93.1536 80.6903 93.0636 80.1356C92.9735 79.5808 92.7242 79.0642 92.346 78.6485C88.489 74.6726 84.4 70.4472 84.4 57.4001C84.4 52.7853 82.5668 48.3595 79.3037 45.0964C76.0405 41.8332 71.6148 40 67 40C62.3852 40 57.9595 41.8332 54.6963 45.0964C51.4332 48.3595 49.6 52.7853 49.6 57.4001C49.6 70.4472 45.5081 74.6726 41.6598 78.6456Z"
                        stroke="white" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

            </div>

            <div class="px-6 pt-13 pb-8 text-center bg-white rounded-3xl">
                <!-- Header -->
                <h2 class="text-nlarge font-medium text-black-dark mb-4">
                    {{ headlineText }}
                </h2>

                <!-- Description -->
                <p class="text-black-light  text-small  mb-5 px-4">
                    We'll send you a notification via email or push whenever new ads related to your search are posted!
                </p>

                <p v-if="errorMessage" class="text-red-600 text-xsmall mb-3 px-4">{{ errorMessage }}</p>

                <!-- Settings Row -->
                <div class="flex items-center justify-between mb-4 px-2">
                    <div class="flex items-center space-x-6">
                        <!-- Email Toggle -->
                        <div class="flex items-center space-x-1">
                            <span class="text-xsmall  text-black-light">Email</span>
                            <button @click="emailEnabled = !emailEnabled"
                                class="relative inline-flex h-4.5 w-7 items-center rounded-full transition-colors duration-200 shadow-inner"
                                :class="emailEnabled ? 'bgc-green' : 'bg-gray-200'">
                                <span
                                    class="inline-block h-3.5 w-3 transform rounded-full bg-white transition duration-200"
                                    :class="emailEnabled ? 'translate-x-3.5' : 'translate-x-0.5'" />
                            </button>
                        </div>
                        <!-- Push Toggle -->
                        <div class="flex items-center space-x-1">
                            <span class="text-xsmall  text-black-light">Push</span>
                            <button @click="pushEnabled = !pushEnabled"
                                class="relative inline-flex h-4.5 w-7 items-center rounded-full transition-colors duration-200 shadow-inner"
                                :class="pushEnabled ? 'bgc-green' : 'bg-gray-200'">
                                <span
                                    class="inline-block h-3.5 w-3 transform rounded-full bg-white transition duration-200"
                                    :class="pushEnabled ? 'translate-x-3.5' : 'translate-x-0.5'" />
                            </button>
                        </div>
                    </div>

                    <!-- Dropdown -->
                    <div class="relative">
                        <button @click="showDropdown = !showDropdown"
                            class="flex items-center space-x-1 px-1.5 py-0.5 border border-gray-normal rounded-sm text-xsmall text-black-light bg-white hover:bg-gray-50 transition-colors">
                            <div v-if="frequency === 'instant'" class="text-blue-500">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                                </svg>
                            </div>
                            <span>{{ frequencies.find(f => f.id === frequency)?.label ?? 'Daily' }}</span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform"
                                :class="{ 'rotate-180': showDropdown }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div v-if="showDropdown"
                            class="absolute right-0 mt-2 w-24 bg-white border border-gray-100 rounded-xl shadow-2xl z-50 py-2 origin-top-right transition-all">
                            <button v-for="f in frequencies" :key="f.id" @click="frequency = f.id; showDropdown = false"
                                :disabled="f.premiumOnly && !isPremium"
                                class="w-full text-left px-2 py-1.5 text-xsmall  flex items-center space-x-1.5 transition-colors"
                                :class="f.id === frequency ? 'text-blue ' : 'text-black-light'">
                                <div v-if="f.id === 'instant'" class="text-blue-500 shrink-0">
                                    <svg width="14" height="19" viewBox="0 0 16 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.675 11.7L6.55 8.85L4.25 7H7.1L8 4.2L8.9 7H11.75L9.425 8.85L10.3 11.7L8 9.925L5.675 11.7ZM2 21V13.275C1.36667 12.575 0.875 11.775 0.525 10.875C0.175 9.975 0 9.01667 0 8C0 5.76667 0.775 3.875 2.325 2.325C3.875 0.775 5.76667 0 8 0C10.2333 0 12.125 0.775 13.675 2.325C15.225 3.875 16 5.76667 16 8C16 9.01667 15.825 9.975 15.475 10.875C15.125 11.775 14.6333 12.575 14 13.275V21L8 19L2 21ZM8 14C9.66667 14 11.0833 13.4167 12.25 12.25C13.4167 11.0833 14 9.66667 14 8C14 6.33333 13.4167 4.91667 12.25 3.75C11.0833 2.58333 9.66667 2 8 2C6.33333 2 4.91667 2.58333 3.75 3.75C2.58333 4.91667 2 6.33333 2 8C2 9.66667 2.58333 11.0833 3.75 12.25C4.91667 13.4167 6.33333 14 8 14Z"
                                            fill="#237CCA" />
                                    </svg>

                                </div>
                                <div v-else class="w-4 h-4 shrink-0"></div>
                                <span>{{ f.label }}</span>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- Premium Box: hide when user already has premium -->
                <div v-if="!isPremium" class="px-2">
                    <div class=" bg-[#3A70B7]/10 rounded-md border border-blue px-4 py-3 mb-6 text-left relative
                    overflow-hidden group">
                        <div class="relative z-10">
                            <p class="text-black-light text-xsmall  mb-2">Want instant alerts?</p>
                            <Link :href="route('my-account.upgrade')" class="flex items-center space-x-1 text-dark-purple hover:underline">
                                <svg width="16" height="20" viewBox="0 0 22 29" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M7.80313 16.1571L9.00625 12.2214L5.84375 9.66667H9.7625L11 5.8L12.2375 9.66667H16.1562L12.9594 12.2214L14.1625 16.1571L11 13.706L7.80313 16.1571ZM2.75 29V18.3321C1.87917 17.3655 1.20313 16.2607 0.721875 15.0179C0.240625 13.775 0 12.4516 0 11.0476C0 7.96349 1.06562 5.35119 3.19687 3.21071C5.32812 1.07024 7.92917 0 11 0C14.0708 0 16.6719 1.07024 18.8031 3.21071C20.9344 5.35119 22 7.96349 22 11.0476C22 12.4516 21.7594 13.775 21.2781 15.0179C20.7969 16.2607 20.1208 17.3655 19.25 18.3321V29L11 26.2381L2.75 29ZM11 19.3333C13.2917 19.3333 15.2396 18.5278 16.8438 16.9167C18.4479 15.3056 19.25 13.3492 19.25 11.0476C19.25 8.74603 18.4479 6.78968 16.8438 5.17857C15.2396 3.56746 13.2917 2.7619 11 2.7619C8.70833 2.7619 6.76042 3.56746 5.15625 5.17857C3.55208 6.78968 2.75 8.74603 2.75 11.0476C2.75 13.3492 3.55208 15.3056 5.15625 16.9167C6.76042 18.5278 8.70833 19.3333 11 19.3333Z"
                                        fill="#A259FF" />
                                </svg>
                                <span class="text-small  tracking-tight">Upgrade to premium</span>
                            </Link>
                        </div>

                    </div>
                </div>

                <!-- Save Button -->
                <button @click="handleSave"
                    :disabled="saving"
                    class="w-52 text-nsmall  py-1.5 bgc-blue text-white  rounded-sm  transition-all disabled:opacity-70">
                    {{ saving ? 'Saving...' : 'Save' }}
                </button>
            </div>
        </DialogContent>
    </Dialog>
</template>
