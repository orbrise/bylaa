<script setup lang="ts">
import { ref, watch, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Country {
    id: number;
    name: string;
    iso_code: string;
    slug: string;
}

interface State {
    id: number;
    name: string;
    iso_code: string;
    slug: string;
}

interface Props {
    address?: {
        street?: string;
        postcode?: string;
        city?: string;
        website?: string;
        country_id?: number;
        state_id?: number;
        phone_number?: string;
    };
    countries?: Country[];
    defaultCountryId?: number;
}

const props = withDefaults(defineProps<Props>(), {
    address: () => ({}),
    countries: () => [],
    defaultCountryId: undefined,
});

const street = ref(props.address?.street || '');
const postcode = ref(props.address?.postcode || '');
const city = ref(props.address?.city || '');
const website = ref(props.address?.website || '');
const countryId = ref<number | null>(props.address?.country_id || props.defaultCountryId || null);
const stateId = ref<number | null>(props.address?.state_id || null);
const phoneNumber = ref(props.address?.phone_number || '');
const states = ref<State[]>([]);
const isLoadingStates = ref(false);
const isSaving = ref(false);

// Define loadStates function first before it's used in watch
const loadStates = async (countryIdValue: number) => {
    isLoadingStates.value = true;
    try {
        const response = await axios.get(route('my-account.settings.states'), {
            params: { country_id: countryIdValue },
        });
        states.value = response.data.states || [];
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to load states';
        toast(errorMessage, 'error');
        states.value = [];
    } finally {
        isLoadingStates.value = false;
    }
};

// Watch for prop changes
watch(() => props.address, (newAddress) => {
    if (newAddress) {
        street.value = newAddress.street || '';
        postcode.value = newAddress.postcode || '';
        city.value = newAddress.city || '';
        website.value = newAddress.website || '';
        countryId.value = newAddress.country_id || props.defaultCountryId || null;
        stateId.value = newAddress.state_id || null;
        phoneNumber.value = newAddress.phone_number || '';
    }
}, { immediate: true, deep: true });

// Load states when country changes
watch(countryId, async (newCountryId) => {
    if (newCountryId) {
        await loadStates(newCountryId);
        // Reset state when country changes
        stateId.value = null;
    } else {
        states.value = [];
        stateId.value = null;
    }
}, { immediate: true });

// Load states on mount if country is already selected
onMounted(async () => {
    if (countryId.value) {
        await loadStates(countryId.value);
    }
});

const useCurrentLocation = () => {
    // Implement geolocation logic here
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((position) => {
            // You can use a reverse geocoding API to get the city name
            console.log('Location:', position.coords.latitude, position.coords.longitude);
        });
    }
};

const saveAddress = async () => {
    if (isSaving.value) return;
    
    isSaving.value = true;
    
    try {
        const response = await axios.post(route('my-account.settings.address'), {
            street: street.value,
            postcode: postcode.value,
            city: city.value,
            website: website.value,
            country_id: countryId.value,
            state_id: stateId.value,
            phone_number: phoneNumber.value,
        }, {
            headers: {
                'Accept': 'application/json',
            },
        });
        
        toast('Address saved successfully', 'success');
        
        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['address', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to save address';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="max-w-3xl">
        <form class="space-y-3" @submit.prevent="saveAddress">
            <!-- Street -->
            <div>
                <label for="street" class="block text-nsmall font-medium text-black-light mb-2">Street</label>
                <input id="street" v-model="street" type="text"
                    class="w-full px-2 py-1.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Postcode and City -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="postcode" class="block text-nsmall font-medium text-black-light mb-2">Postcode</label>
                    <input id="postcode" v-model="postcode" type="text"
                        class="w-full px-2 py-1.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
                <div>
                    <label for="city" class="block text-nsmall font-medium text-black-light mb-2">City</label>
                    <div class="relative">
                        <input id="city" v-model="city" type="text"
                            class="w-full px-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                        <button type="button" @click="useCurrentLocation"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-small text-gray-lighter hover:text-black-light flex items-center gap-1.5">
                            Use current location
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.5 7H12.0556M12.0556 7C12.0556 8.34093 11.5233 9.62659 10.5751 10.5748C9.62693 11.5229 8.34093 12.0556 7 12.0556M12.0556 7C12.0556 5.65907 11.5233 4.37272 10.5751 3.42454C9.62693 2.47637 8.34093 1.94437 7 1.94437M7 0.5V1.94437M7 1.94437C5.65916 1.94437 4.37324 2.47633 3.42513 3.42444C2.47701 4.37256 1.94437 5.65848 1.94437 6.99932C1.94437 8.34015 2.47701 9.62607 3.42513 10.5742C4.37324 11.5223 5.65916 12.0556 7 12.0556M0.5 7H1.94437M7 13.5V12.0556"
                                    stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                                <path
                                    d="M6.99811 9.8888C7.76425 9.8888 8.49901 9.58445 9.04076 9.04271C9.5825 8.50097 9.88685 7.76621 9.88685 7.00007C9.88685 6.23392 9.5825 5.49916 9.04076 4.95742C8.49901 4.41568 7.76425 4.11133 6.99811 4.11133C6.23197 4.11133 5.49721 4.41568 4.95547 4.95742C4.41372 5.49916 4.10938 6.23392 4.10938 7.00007C4.10938 7.76621 4.41372 8.50097 4.95547 9.04271C5.49721 9.58445 6.23197 9.8888 6.99811 9.8888Z"
                                    stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Country and State -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="country" class="block text-nsmall font-medium text-black-light mb-2">Country</label>
                    <select id="country" v-model="countryId"
                        class="w-full px-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent">
                        <option :value="null">Select Country</option>
                        <option v-for="country in props.countries" :key="country.id" :value="country.id">
                            {{ country.name }}
                        </option>
                    </select>
                </div>
                <div>
                    <label for="state" class="block text-nsmall font-medium text-black-light mb-2">State</label>
                    <select id="state" v-model="stateId" :disabled="!countryId || isLoadingStates"
                        class="w-full px-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent disabled:opacity-50 disabled:cursor-not-allowed">
                        <option :value="null">Select State</option>
                        <option v-for="state in states" :key="state.id" :value="state.id">
                            {{ state.name }}
                        </option>
                    </select>
                </div>
            </div>

            <!-- Website -->
            <div>
                <label for="website" class="block text-nsmall font-medium text-black-light mb-2">Website</label>
                <input id="website" v-model="website" type="url"
                    class="w-full px-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Contact Number -->
            <div>
                <label for="phone_number" class="block text-nsmall font-medium text-black-light mb-2">Contact Number</label>
                <input id="phone_number" v-model="phoneNumber" type="tel"
                    class="w-full px-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent"
                    placeholder="Enter your contact number" />
            </div>

            <!-- Save Button -->
            <div class="pt-4">
                <button type="submit" :disabled="isSaving"
                    class="px-6 py-2 text-gray-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    {{ isSaving ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </div>
</template>
