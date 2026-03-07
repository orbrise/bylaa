    <script setup lang="ts">
import { computed, watch, onMounted, onUnmounted, ref } from 'vue';
import axios from 'axios';
import PhoneNumberWithCountryCode from '@/components/web/general/PhoneNumberWithCountryCode.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';

const { isMobile } = useDeviceDetection();
const { route } = useRoute();

// Track which dropdown is open (mobile only)
const openDropdownSlug = ref<string | null>(null);

interface CustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[] | Array<{ id: number; name: string }>;
    is_required: boolean;
    help_text?: string;
}

interface DetailsData {
    price: string;
    phoneNumber: string;
    website: string;
    condition: string;
    canShip: boolean;
    shippingCost: string;
    attributes: Record<string, any>;
}

interface Props {
    modelValue: DetailsData;
    customFields?: CustomField[];
    /** Car companies (makes) for vehicle category only - used with CarModel for make/model filters */
    carCompanies?: Array<{ id: number; name: string }>;
    isCompleted?: boolean;
    userPhoneNumber?: string;
}

const props = withDefaults(defineProps<Props>(), {
    customFields: () => [],
    carCompanies: () => [],
    isCompleted: false,
    userPhoneNumber: '',
});

const emit = defineEmits<{
    'update:modelValue': [value: DetailsData];
}>();

const { warning } = useSweetAlert();

// Country codes data
interface CountryCode {
    code: string;
    name: string;
    flag: string;
}

const countryCodes: CountryCode[] = [
    { code: '+971', name: 'United Arab Emirates', flag: '🇦🇪' },
    { code: '+1', name: 'United States', flag: '🇺🇸' },
    { code: '+44', name: 'United Kingdom', flag: '🇬🇧' },
    { code: '+966', name: 'Saudi Arabia', flag: '🇸🇦' },
    { code: '+92', name: 'Pakistan', flag: '🇵🇰' },
    { code: '+91', name: 'India', flag: '🇮🇳' },
    { code: '+20', name: 'Egypt', flag: '🇪🇬' },
    { code: '+974', name: 'Qatar', flag: '🇶🇦' },
    { code: '+965', name: 'Kuwait', flag: '🇰🇼' },
    { code: '+973', name: 'Bahrain', flag: '🇧🇭' },
    { code: '+968', name: 'Oman', flag: '🇴🇲' },
    { code: '+961', name: 'Lebanon', flag: '🇱🇧' },
    { code: '+962', name: 'Jordan', flag: '🇯🇴' },
    { code: '+212', name: 'Morocco', flag: '🇲🇦' },
    { code: '+213', name: 'Algeria', flag: '🇩🇿' },
    { code: '+216', name: 'Tunisia', flag: '🇹🇳' },
    { code: '+218', name: 'Libya', flag: '🇱🇾' },
    { code: '+249', name: 'Sudan', flag: '🇸🇩' },
    { code: '+27', name: 'South Africa', flag: '🇿🇦' },
    { code: '+33', name: 'France', flag: '🇫🇷' },
    { code: '+49', name: 'Germany', flag: '🇩🇪' },
    { code: '+39', name: 'Italy', flag: '🇮🇹' },
    { code: '+34', name: 'Spain', flag: '🇪🇸' },
    { code: '+31', name: 'Netherlands', flag: '🇳🇱' },
    { code: '+32', name: 'Belgium', flag: '🇧🇪' },
    { code: '+41', name: 'Switzerland', flag: '🇨🇭' },
    { code: '+43', name: 'Austria', flag: '🇦🇹' },
    { code: '+46', name: 'Sweden', flag: '🇸🇪' },
    { code: '+47', name: 'Norway', flag: '🇳🇴' },
    { code: '+45', name: 'Denmark', flag: '🇩🇰' },
    { code: '+358', name: 'Finland', flag: '🇫🇮' },
    { code: '+61', name: 'Australia', flag: '🇦🇺' },
    { code: '+64', name: 'New Zealand', flag: '🇳🇿' },
    { code: '+81', name: 'Japan', flag: '🇯🇵' },
    { code: '+82', name: 'South Korea', flag: '🇰🇷' },
    { code: '+86', name: 'China', flag: '🇨🇳' },
    { code: '+65', name: 'Singapore', flag: '🇸🇬' },
    { code: '+60', name: 'Malaysia', flag: '🇲🇾' },
    { code: '+66', name: 'Thailand', flag: '🇹🇭' },
    { code: '+62', name: 'Indonesia', flag: '🇮🇩' },
    { code: '+63', name: 'Philippines', flag: '🇵🇭' },
    { code: '+84', name: 'Vietnam', flag: '🇻🇳' },
    { code: '+90', name: 'Turkey', flag: '🇹🇷' },
    { code: '+7', name: 'Russia', flag: '🇷🇺' },
    { code: '+55', name: 'Brazil', flag: '🇧🇷' },
    { code: '+52', name: 'Mexico', flag: '🇲🇽' },
    { code: '+54', name: 'Argentina', flag: '🇦🇷' },
    { code: '+56', name: 'Chile', flag: '🇨🇱' },
    { code: '+57', name: 'Colombia', flag: '🇨🇴' },
];

// Parse existing phone number to extract country code
const parsePhoneNumber = (phoneNumber: string): { countryCode: string; number: string } => {
    if (!phoneNumber) return { countryCode: '+971', number: '' };

    // Try to find matching country code
    for (const country of countryCodes) {
        if (phoneNumber.startsWith(country.code)) {
            return {
                countryCode: country.code,
                number: phoneNumber.substring(country.code.length).trim()
            };
        }
    }

    // Default to UAE if no match
    return { countryCode: '+971', number: phoneNumber };
};

// Initialize country code and phone number
const selectedCountryCode = ref<string>('+971');
const phoneNumberInput = ref<string>('');
const showCountryDropdown = ref(false);
const countrySearchQuery = ref<string>('');

// Filter countries based on search query
const filteredCountries = computed(() => {
    if (!countrySearchQuery.value.trim()) {
        return countryCodes;
    }
    const query = countrySearchQuery.value.toLowerCase();
    return countryCodes.filter(country =>
        country.name.toLowerCase().includes(query) ||
        country.code.includes(query)
    );
});

// Close dropdown when clicking outside
const countryDropdownRef = ref<HTMLElement | null>(null);

// Initialize from existing phone number
watch(() => props.modelValue.phoneNumber, (newValue) => {
    if (newValue) {
        const parsed = parsePhoneNumber(newValue);
        selectedCountryCode.value = parsed.countryCode;
        phoneNumberInput.value = parsed.number;
    }
}, { immediate: true });

// Watch userPhoneNumber prop
watch(() => props.userPhoneNumber, (newValue) => {
    if (newValue && !phoneNumberInput.value) {
        const parsed = parsePhoneNumber(newValue);
        selectedCountryCode.value = parsed.countryCode;
        phoneNumberInput.value = parsed.number;
    }
}, { immediate: true });

const localData = computed({
    get: () => props.modelValue,
    set: (val) => {
        emit('update:modelValue', val);
    },
});

// Helper functions to update individual fields and emit immediately
// These ensure formData is updated immediately when inputs change
const updatePrice = (value: string) => {
    // Only allow numbers and one decimal point
    let filtered = value.replace(/[^\d.]/g, '');
    const dotIndex = filtered.indexOf('.');
    if (dotIndex !== -1) {
        filtered = filtered.slice(0, dotIndex + 1) + filtered.slice(dotIndex + 1).replace(/\./g, '');
    }
    emit('update:modelValue', {
        ...localData.value,
        price: filtered
    });
};

const updateWebsite = (value: string) => {
    emit('update:modelValue', {
        ...localData.value,
        website: value
    });
};

// Helper function to update a single attribute
const updateAttribute = (slug: string, value: any) => {
    const newAttributes = {
        ...localData.value.attributes,
        [slug]: value
    };
    emit('update:modelValue', {
        ...localData.value,
        attributes: newAttributes
    });
    // Close dropdown after selection and clear search
    openDropdownSlug.value = null;
    makeSearchQuery.value = '';
    modelSearchQuery.value = '';
    if (slug in selectSearchQueries.value) {
        selectSearchQueries.value = { ...selectSearchQueries.value, [slug]: '' };
    }
};

// Toggle dropdown
const toggleDropdown = (slug: string) => {
    if (openDropdownSlug.value === slug) {
        openDropdownSlug.value = null;
        makeSearchQuery.value = '';
        modelSearchQuery.value = '';
        if (slug in selectSearchQueries.value) {
            selectSearchQueries.value = { ...selectSearchQueries.value, [slug]: '' };
        }
    } else {
        openDropdownSlug.value = slug;
        if (slug === 'make') makeSearchQuery.value = '';
        else if (slug === 'model') modelSearchQuery.value = '';
        else selectSearchQueries.value = { ...selectSearchQueries.value, [slug]: '' };
    }
};

// Close dropdown when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    const target = event.target as HTMLElement;
    if (!target.closest('.mobile-dropdown-container')) {
        openDropdownSlug.value = null;
    }
};

// Car model options (for car category only) - loaded when make is selected
const carModels = ref<Array<{ id: number; name: string }>>([]);
const carModelsLoading = ref(false);

// Search queries for dropdowns
const makeSearchQuery = ref('');
const modelSearchQuery = ref('');
const selectSearchQueries = ref<Record<string, string>>({});

// Car make options: from prop or from custom field options (backend sends in field.options for car_make)
const carMakeOptions = computed(() => {
    const makeField = props.customFields?.find(f => f.slug === 'make' && f.type === 'car_make');
    if (makeField?.options && Array.isArray(makeField.options) && makeField.options.length > 0) {
        return makeField.options as Array<{ id: number; name: string }>;
    }
    return props.carCompanies || [];
});

// Filtered options for search
const filteredCarMakeOptions = computed(() => {
    const opts = carMakeOptions.value;
    const q = makeSearchQuery.value.trim().toLowerCase();
    if (!q) return opts;
    return opts.filter((o) => o.name.toLowerCase().includes(q));
});

const filteredCarModels = computed(() => {
    const opts = carModels.value;
    const q = modelSearchQuery.value.trim().toLowerCase();
    if (!q) return opts;
    return opts.filter((o) => o.name.toLowerCase().includes(q));
});

function getFilteredSelectOptions(customField: CustomField): string[] {
    const opts = (customField.options as string[]) || [];
    const q = (selectSearchQueries.value[customField.slug] || '').trim().toLowerCase();
    if (!q) return opts;
    return opts.filter((o) => String(o).toLowerCase().includes(q));
}

function setSelectSearch(slug: string, value: string) {
    selectSearchQueries.value = { ...selectSearchQueries.value, [slug]: value };
}

// When make changes, fetch car models and clear model value
watch(() => localData.value.attributes?.make, async (makeName) => {
    if (!makeName) {
        carModels.value = [];
        if (localData.value.attributes?.model) {
            updateAttribute('model', '');
        }
        return;
    }
    const company = carMakeOptions.value.find(c => c.name === makeName);
    if (!company) {
        carModels.value = [];
        return;
    }
    carModelsLoading.value = true;
    try {
        const res = await axios.get(route('ads.car-models'), {
            params: { car_company_id: company.id },
        });
        carModels.value = res.data.carModels ?? [];
    } catch {
        carModels.value = [];
    } finally {
        carModelsLoading.value = false;
    }
    // Clear model if make changed and current model is not in new list
    const currentModel = localData.value.attributes?.model;
    if (currentModel && !carModels.value.some(m => m.name === currentModel)) {
        updateAttribute('model', '');
    }
}, { immediate: true });

// Validation function to check for missing required fields
const validateRequiredFields = (): boolean => {
    const missingFields: string[] = [];

    // Check price
    const priceStr = String(localData.value.price || '').trim();
    if (priceStr.length === 0) {
        missingFields.push('Price');
    }

    // Check phone number
    const phoneStr = String(localData.value.phoneNumber || '').trim();
    if (phoneStr.length === 0) {
        missingFields.push('Phone number');
    }

    // Check required custom fields: make is required, model is not required
    if (props.customFields && props.customFields.length > 0) {
        const requiredFields = props.customFields.filter(field =>
            field.slug === 'make' || (field.is_required && field.slug !== 'model')
        );

        requiredFields.forEach(customField => {
            const value = localData.value.attributes[customField.slug];
            let isValid = false;

            // For boolean/checkbox fields, check if value is explicitly true
            if (customField.type === 'boolean' || customField.type === 'checkbox') {
                isValid = value === true;
            }
            // For number fields, check if value is not empty (0 is valid)
            else if (customField.type === 'number') {
                isValid = value !== null && value !== undefined && value !== '';
            }
            // For other fields, check if value exists and is not empty
            else {
                isValid = value !== null && value !== undefined && value !== '';
            }

            if (!isValid) {
                missingFields.push(customField.name);
            }
        });
    }

    // Show alert if there are missing fields
    if (missingFields.length > 0) {
        const fieldsList = missingFields.map(field => `• ${field}`).join('<br>');
        warning(
            '', // Empty message since we're using html
            'Missing Required Fields',
            {
                html: `Please fill in the following required fields:<br><br>${fieldsList}`
            }
        );
        return false;
    }

    return true;
};

// Expose validation function to parent component
defineExpose({
    validateRequiredFields
});

const conditions = ['New', 'Used', 'For parts or not working'];

// Initialize phone number from user data if available and field is empty
onMounted(() => {
    // Add click outside listener for mobile dropdowns and country dropdown
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

</script>

<template>
    <div class="space-y-4">
        <!-- Header -->
        <div class="flex items-center gap-2">
            <div v-if="!isMobile" class="rounded-full bgc-blue p-1">
                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                </svg>
            </div>
            <h2 class="text-nlarge xxl:text-xlarge font-medium text-black-light">Details about my offer<span
                    class="text-red-500">*</span></h2>
        </div>

        <!-- Tip Banner -->
        <div v-if="!isMobile" class="rounded-md bg-green-50 p-2">
            <div class="flex items-center gap-1">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M16.9605 0C17.5523 0 18.0326 0.48 18.0326 1.07143V2.47714C18.0326 2.7613 17.9197 3.03383 17.7186 3.23476C17.5175 3.43569 17.2448 3.54857 16.9605 3.54857C16.6761 3.54857 16.4034 3.43569 16.2023 3.23476C16.0013 3.03383 15.8883 2.7613 15.8883 2.47714V1.07143C15.8883 0.48 16.3686 0 16.9605 0ZM6.94235 14.9794C7.49654 14.9907 8.0474 14.8913 8.56268 14.6871C9.07796 14.483 9.5473 14.1781 9.94321 13.7904C10.3391 13.4027 10.6536 12.94 10.8684 12.4293C11.0831 11.9186 11.1937 11.3702 11.1937 10.8163C11.1937 10.2624 11.0831 9.71398 10.8684 9.2033C10.6536 8.69261 10.3391 8.22987 9.94321 7.84217C9.5473 7.45448 9.07796 7.14962 8.56268 6.94545C8.0474 6.74128 7.49654 6.6419 6.94235 6.65314C5.85212 6.67525 4.814 7.12358 4.05079 7.90192C3.28758 8.68025 2.86011 9.72656 2.86011 10.8163C2.86011 11.906 3.28758 12.9523 4.05079 13.7307C4.814 14.509 5.85212 14.9573 6.94235 14.9794ZM0 23.3057C0.0286484 21.4844 0.772763 19.7473 2.07175 18.4695C3.37074 17.1916 5.12043 16.4754 6.94321 16.4754C8.76598 16.4754 10.5157 17.1916 11.8147 18.4695C13.1137 19.7473 13.8578 21.4844 13.8864 23.3057C13.8864 23.4899 13.8132 23.6664 13.6829 23.7966C13.5526 23.9269 13.3759 24 13.1917 24H0.69475C0.51049 24 0.333778 23.9269 0.203487 23.7966C0.0731966 23.6664 0 23.4899 0 23.3057ZM23.5289 4.27371C23.6467 4.19399 23.7475 4.09161 23.8254 3.97255C23.9032 3.85349 23.9566 3.72013 23.9823 3.58025C24.0081 3.44037 24.0057 3.29677 23.9753 3.15781C23.9449 3.01886 23.8872 2.88735 23.8054 2.77093C23.7237 2.65451 23.6195 2.55553 23.4991 2.47975C23.3786 2.40398 23.2443 2.35292 23.1039 2.32956C22.9635 2.30621 22.8199 2.31102 22.6814 2.34371C22.5429 2.37641 22.4123 2.43634 22.2972 2.52L21.1461 3.32743C20.9187 3.49274 20.7654 3.74072 20.7192 4.01792C20.673 4.29513 20.7377 4.57937 20.8992 4.80939C21.0608 5.03941 21.3063 5.1968 21.5829 5.24763C21.8594 5.29846 22.1449 5.23867 22.3778 5.08114L23.5289 4.27371ZM10.1262 2.78229C9.96308 3.01469 9.89893 3.30228 9.94782 3.58191C9.99671 3.86153 10.1546 4.11035 10.3869 4.27371L11.5397 5.08114C11.6548 5.16481 11.7854 5.22473 11.9239 5.25743C12.0624 5.29013 12.2061 5.29494 12.3465 5.27158C12.4868 5.24822 12.6212 5.19717 12.7416 5.12139C12.8621 5.04561 12.9662 4.94663 13.048 4.83021C13.1297 4.7138 13.1875 4.58228 13.2178 4.44333C13.2482 4.30438 13.2506 4.16077 13.2248 4.02089C13.1991 3.88101 13.1457 3.74765 13.0679 3.62859C12.99 3.50953 12.8892 3.40715 12.7714 3.32743L11.6186 2.52C11.3861 2.357 11.0983 2.29289 10.8185 2.34175C10.5386 2.3906 10.2897 2.54843 10.1262 2.78057V2.78229ZM16.8798 4.86857C17.3876 4.8636 17.8913 4.95879 18.3622 5.14868C18.833 5.33858 19.2617 5.61945 19.6238 5.97521C19.9859 6.33097 20.2741 6.75463 20.472 7.2219C20.67 7.68917 20.7737 8.19088 20.7773 8.69829C20.7601 10.104 19.9196 11.4411 18.6605 12.0686V13.9766C18.6569 14.0873 18.6106 14.1923 18.5313 14.2696C18.452 14.3469 18.3458 14.3906 18.235 14.3914H15.6825C15.5717 14.3906 15.4655 14.3469 15.3862 14.2696C15.3069 14.1923 15.2606 14.0873 15.257 13.9766V12.1011C14.6515 11.7929 14.1376 11.331 13.767 10.7618C13.3964 10.1925 13.182 9.53587 13.1453 8.85771C13.1277 8.35056 13.2104 7.8449 13.3887 7.36973C13.5669 6.89456 13.8373 6.45922 14.1842 6.08864C14.5311 5.71806 14.9478 5.41954 15.4104 5.21018C15.8729 5.00082 16.3723 4.88473 16.8798 4.86857Z"
                        fill="#0BC47D" />
                </svg>

                <p class="text-small xxl:text-nsmall text-black-darker">
                    Tip: Adding more info increases your ad's views and interest from others.
                </p>
            </div>
        </div>

        <!-- Form Grid -->
        <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
             <!-- Price Field -->
             <div class="space-y-1">
                <label class="block text-small xxl:text-normal text-gray-dark">Price<span class="text-red-500">*</span></label>
                <div class="relative">
                    <input
                        :value="localData.price"
                        @input="updatePrice(($event.target as HTMLInputElement).value)"
                        type="text"
                        inputmode="decimal"
                        placeholder="Price"
                        required

                        class="w-full rounded-sm border border-gray-normal indent-2 py-1 text-small xxl:text-normal text-black-dark placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />

                    <!-- Clear 'X' button simulation if needed, but not functional logic requested -->
                </div>
            </div>

             <!-- Phone Number Field -->
             <div class="space-y-1">
                <label class="block text-small xxl:text-normal md:flex justify-between text-gray-dark">
                    <span class="block md:inline">Phone number<span class="text-red-500">* </span></span>
                    <span class="block md:inline  text-xxsmall xxl:text-small text-gray-dark mt-1 md:mt-0 md:ml-2">This phone number will be shown on your ad.</span>
                </label>
                <PhoneNumberWithCountryCode
                    :model-value="localData.phoneNumber"
                    @update:model-value="(v) => emit('update:modelValue', { ...localData, phoneNumber: v })"
                    placeholder="Phone number"
                    :user-phone-number="props.userPhoneNumber"
                />

            </div>



            <!-- Custom Fields Loop (First) -->
            <template v-if="customFields && customFields.length > 0">
                <div v-for="customField in customFields" :key="`${customField.slug}-${customField.id}`" class="space-y-1">
                    <label class="block text-small xxl:text-normal text-gray-dark">
                        {{ customField.name }}
                        <span v-if="customField.slug === 'make' || (customField.is_required && customField.slug !== 'model')" class="text-red-500">*</span>
                    </label>

                    <!-- Text Input -->
                    <div v-if="customField.type === 'text'" class="relative">
                        <input :value="localData.attributes[customField.slug] || ''"
                            @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                            type="text" :placeholder="customField.help_text || customField.name"
                            :required="customField.is_required"

                            class="w-full rounded-sm border border-gray-normal indent-2 py-1 text-small xxl:text-normal  text-black-dark placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                        <!-- Chevron for select-like appearance if needed, otherwise plain input -->
                    </div>

                    <!-- Number Input -->
                    <input v-else-if="customField.type === 'number'"
                        :value="localData.attributes[customField.slug] || ''"
                        @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                        type="number" :placeholder="customField.help_text || customField.name"
                        :required="customField.is_required"
                        class="w-full rounded-sm border border-gray-normal indent-2 py-1 text-small xxl:text-normal  text-black-dark placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />

                    <!-- Date Input -->
                    <input v-else-if="customField.type === 'date'" :value="localData.attributes[customField.slug] || ''"
                        @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                        type="date" :required="customField.is_required"

                        class="w-full rounded-sm border border-gray-normal indent-2 py-1 text-small xxl:text-normal  text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />

                    <!-- Car Make (car category only: CarCompany filter) -->
                    <div v-else-if="customField.type === 'car_make'" class="mobile-dropdown-container relative">
                        <div class="relative">
                            <button @click.stop="toggleDropdown(customField.slug)"
                                type="button"
                                class="w-full flex items-center justify-between rounded-sm border border-gray-normal bg-white px-2 py-1 text-small xxl:text-normal text-left text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <span :class="{ 'text-gray-400': !localData.attributes[customField.slug] }">
                                    {{ localData.attributes[customField.slug] || (customField.help_text || `Select ${customField.name}`) }}
                                </span>
                                <svg class="h-4 w-4 text-gray-500 transition-transform shrink-0"
                                    :class="{ 'rotate-180': openDropdownSlug === customField.slug }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <Transition
                                enter-active-class="transition-all duration-200 ease-out"
                                enter-from-class="opacity-0 -translate-y-2"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition-all duration-150 ease-in"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-2">
                                <div v-if="openDropdownSlug === customField.slug"
                                    class="absolute top-full left-0 right-0 mt-1 w-full bg-white border border-gray-normal rounded-sm shadow-lg z-50 max-h-60 overflow-hidden flex flex-col">
                                    <div class="p-2 border-b border-gray-100 shrink-0">
                                        <input
                                            v-model="makeSearchQuery"
                                            type="text"
                                            placeholder="Search make..."
                                            class="w-full px-2 py-1.5 text-small xxl:text-normal border border-gray-300 rounded-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                                            @click.stop
                                        />
                                    </div>
                                    <div class="overflow-y-auto max-h-48">
                                        <button
                                            v-if="customField.help_text || `Select ${customField.name}`"
                                            @click.stop="updateAttribute(customField.slug, '')"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-gray-500 hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50': !localData.attributes[customField.slug] }">
                                            {{ customField.help_text || `Select ${customField.name}` }}
                                        </button>
                                        <button
                                            v-for="opt in filteredCarMakeOptions"
                                            :key="opt.id"
                                            @click.stop="updateAttribute(customField.slug, opt.name)"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50 font-medium': localData.attributes[customField.slug] === opt.name }">
                                            {{ opt.name }}
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </div>

                    <!-- Car Model (car category only: CarModel filter, depends on make) -->
                    <div v-else-if="customField.type === 'car_model'" class="mobile-dropdown-container relative">
                        <div class="relative">
                            <button @click.stop="toggleDropdown(customField.slug)"
                                type="button"
                                :disabled="!localData.attributes?.make || carModelsLoading"
                                class="w-full flex items-center justify-between rounded-sm border border-gray-normal bg-white px-2 py-1 text-small xxl:text-normal text-left text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 disabled:opacity-60 disabled:cursor-not-allowed">
                                <span :class="{ 'text-gray-400': !localData.attributes[customField.slug] }">
                                    {{ carModelsLoading ? 'Loading...' : (localData.attributes[customField.slug] || (localData.attributes?.make ? (customField.help_text || `Select ${customField.name}`) : `Select ${customField.name} first`)) }}
                                </span>
                                <svg class="h-4 w-4 text-gray-500 transition-transform shrink-0"
                                    :class="{ 'rotate-180': openDropdownSlug === customField.slug }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <Transition
                                enter-active-class="transition-all duration-200 ease-out"
                                enter-from-class="opacity-0 -translate-y-2"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition-all duration-150 ease-in"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-2">
                                <div v-if="openDropdownSlug === customField.slug"
                                    class="absolute top-full left-0 right-0 mt-1 w-full bg-white border border-gray-normal rounded-sm shadow-lg z-50 max-h-60 overflow-hidden flex flex-col">
                                    <div class="p-2 border-b border-gray-100 shrink-0">
                                        <input
                                            v-model="modelSearchQuery"
                                            type="text"
                                            placeholder="Search model..."
                                            class="w-full px-2 py-1.5 text-small xxl:text-normal border border-gray-300 rounded-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                                            @click.stop
                                        />
                                    </div>
                                    <div class="overflow-y-auto max-h-48">
                                        <button
                                            v-if="customField.help_text || customField.name"
                                            @click.stop="updateAttribute(customField.slug, '')"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-gray-500 hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50': !localData.attributes[customField.slug] }">
                                            {{ customField.help_text || `Select ${customField.name}` }}
                                        </button>
                                        <button
                                            v-for="opt in filteredCarModels"
                                            :key="opt.id"
                                            @click.stop="updateAttribute(customField.slug, opt.name)"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50 font-medium': localData.attributes[customField.slug] === opt.name }">
                                            {{ opt.name }}
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </div>

                    <!-- Select Dropdown -->
                    <div v-else-if="customField.type === 'select' && customField.options" class="mobile-dropdown-container relative">
                        <!-- Custom Dropdown (All Devices) -->
                        <div class="relative">
                            <button @click.stop="toggleDropdown(customField.slug)"
                                type="button"
                                class="w-full flex items-center justify-between rounded-sm border border-gray-normal bg-white px-2 py-1 text-small xxl:text-normal text-left text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <span :class="{ 'text-gray-400': !localData.attributes[customField.slug] }">
                                    {{ localData.attributes[customField.slug] || (customField.help_text || `Select ${customField.name}`) }}
                                </span>
                                <svg class="h-4 w-4 text-gray-500 transition-transform shrink-0"
                                    :class="{ 'rotate-180': openDropdownSlug === customField.slug }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <Transition
                                enter-active-class="transition-all duration-200 ease-out"
                                enter-from-class="opacity-0 -translate-y-2"
                                enter-to-class="opacity-100 translate-y-0"
                                leave-active-class="transition-all duration-150 ease-in"
                                leave-from-class="opacity-100 translate-y-0"
                                leave-to-class="opacity-0 -translate-y-2"
                            >
                                <div v-if="openDropdownSlug === customField.slug"
                                    class="absolute top-full left-0 right-0 mt-1 w-full bg-white border border-gray-normal rounded-sm shadow-lg z-50 max-h-60 overflow-hidden flex flex-col">
                                    <div class="p-2 border-b border-gray-100 shrink-0">
                                        <input
                                            :value="(selectSearchQueries[customField.slug] ?? '')"
                                            @input="setSelectSearch(customField.slug, ($event.target as HTMLInputElement).value)"
                                            type="text"
                                            :placeholder="`Search ${customField.name}...`"
                                            class="w-full px-2 py-1.5 text-small xxl:text-normal border border-gray-300 rounded-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                                            @click.stop
                                        />
                                    </div>
                                    <div class="overflow-y-auto max-h-48">
                                        <button
                                            v-if="customField.help_text || `Select ${customField.name}`"
                                            @click.stop="updateAttribute(customField.slug, '')"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-gray-500 hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50': !localData.attributes[customField.slug] }">
                                            {{ customField.help_text || `Select ${customField.name}` }}
                                        </button>
                                        <button
                                            v-for="option in getFilteredSelectOptions(customField)"
                                            :key="String(option)"
                                            @click.stop="updateAttribute(customField.slug, option)"
                                            type="button"
                                            class="w-full text-left px-4 py-2 text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                            :class="{ 'bg-gray-50 font-medium': localData.attributes[customField.slug] === option }">
                                            {{ option }}
                                        </button>
                                    </div>
                                </div>
                            </Transition>
                        </div>
                    </div>

                    <!-- Boolean/Checkbox -->
                    <div v-else-if="customField.type === 'boolean' || customField.type === 'checkbox'"
                        class="flex items-center pt-6">
                        <input :checked="localData.attributes[customField.slug] === true"
                            @change="updateAttribute(customField.slug, ($event.target as HTMLInputElement).checked ? true : false)"
                            type="checkbox" :id="`customField-${customField.slug}`"
                            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                        <label :for="`customField-${customField.slug}`" class="ml-2 text-small xxl:text-normal text-gray-700">
                            {{ customField.help_text || customField.name }}
                        </label>
                    </div>
                </div>
            </template>




            <!-- Website Field (Full Width) -->
            <div class="space-y-1 md:col-span-2">
                <label class="block text-small xxl:text-normal text-gray-dark">Website</label>
                <div class="relative">
                    <input
                        :value="localData.website"
                        @input="updateWebsite(($event.target as HTMLInputElement).value)"
                        type="url"
                        placeholder="Website"
                        class="w-full rounded-sm border border-gray-normal indent-2 py-1 text-small xxl:text-normal text-black-dark placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                    <button v-if="localData.website" @click="updateWebsite('')"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>
</template>
