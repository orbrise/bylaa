<script setup lang="ts">
import { computed, ref, watch, onMounted, onUnmounted } from 'vue';

interface CountryCode {
    code: string;
    name: string;
    flag: string;
}

const DEFAULT_COUNTRY_CODE = '+92'; // Pakistan

const countryCodes: CountryCode[] = [
    { code: '+92', name: 'Pakistan', flag: '🇵🇰' },
    { code: '+971', name: 'United Arab Emirates', flag: '🇦🇪' },
    { code: '+1', name: 'United States', flag: '🇺🇸' },
    { code: '+44', name: 'United Kingdom', flag: '🇬🇧' },
    { code: '+966', name: 'Saudi Arabia', flag: '🇸🇦' },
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

interface Props {
    modelValue: string;
    placeholder?: string;
    /** Prefill number for placeholder when field is empty */
    userPhoneNumber?: string;
}

const props = withDefaults(defineProps<Props>(), {
    placeholder: 'Phone number',
    userPhoneNumber: '',
});

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

function parsePhoneNumber(phoneNumber: string): { countryCode: string; number: string } {
    if (!phoneNumber) return { countryCode: DEFAULT_COUNTRY_CODE, number: '' };

    for (const country of countryCodes) {
        if (phoneNumber.startsWith(country.code)) {
            return {
                countryCode: country.code,
                number: phoneNumber.substring(country.code.length).trim(),
            };
        }
    }

    return { countryCode: DEFAULT_COUNTRY_CODE, number: phoneNumber };
}

const selectedCountryCode = ref<string>(DEFAULT_COUNTRY_CODE);
const phoneNumberInput = ref<string>('');
const showCountryDropdown = ref(false);
const countrySearchQuery = ref('');
const countryDropdownRef = ref<HTMLElement | null>(null);

const filteredCountries = computed(() => {
    if (!countrySearchQuery.value.trim()) return countryCodes;
    const query = countrySearchQuery.value.toLowerCase();
    return countryCodes.filter(
        (c) => c.name.toLowerCase().includes(query) || c.code.includes(query)
    );
});

const selectedCountry = computed(
    () => countryCodes.find((c) => c.code === selectedCountryCode.value) || countryCodes[0]
);

watch(
    () => props.modelValue,
    (newValue) => {
        if (newValue) {
            const parsed = parsePhoneNumber(newValue);
            selectedCountryCode.value = parsed.countryCode;
            phoneNumberInput.value = parsed.number;
        }
    },
    { immediate: true }
);

watch(
    () => props.userPhoneNumber,
    (newValue) => {
        if (newValue && !phoneNumberInput.value) {
            const parsed = parsePhoneNumber(newValue);
            selectedCountryCode.value = parsed.countryCode;
            phoneNumberInput.value = parsed.number;
            emit('update:modelValue', newValue.trim());
        }
    },
    { immediate: true }
);

const effectivePlaceholder = computed(() => {
    if (props.userPhoneNumber && !props.modelValue) {
        const parsed = parsePhoneNumber(props.userPhoneNumber);
        return parsed.number || props.placeholder;
    }
    return props.placeholder;
});

function updatePhoneNumber(value: string) {
    phoneNumberInput.value = value;
    const full = selectedCountryCode.value + (value ? ' ' + value : '');
    emit('update:modelValue', full.trim());
}

function selectCountryCode(code: string) {
    selectedCountryCode.value = code;
    showCountryDropdown.value = false;
    const full = code + (phoneNumberInput.value ? ' ' + phoneNumberInput.value : '');
    emit('update:modelValue', full.trim());
}

function handleClickOutside(event: MouseEvent) {
    const target = event.target as HTMLElement;
    if (showCountryDropdown.value && countryDropdownRef.value && !countryDropdownRef.value.contains(target)) {
        showCountryDropdown.value = false;
        countrySearchQuery.value = '';
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<template>
    <div class="relative flex items-center overflow-visible">
        <div ref="countryDropdownRef" class="relative">
            <button
                type="button"
                @click="showCountryDropdown = !showCountryDropdown"
                class="flex items-center gap-1.5 px-2 py-1 md:py-0.5 lg:py-1  border border-gray-normal rounded-l-sm bg-white text-black-dark hover:bg-gray-50 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition-colors"
            >
                <span class="text-md">{{ selectedCountry.flag }}</span>
                <span class="text-xsmall font-medium">{{ selectedCountry.code }}</span>
                <svg class="w-4 h-4 text-gray-normal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div
                v-if="showCountryDropdown"
                class="absolute z-50 mt-1 w-64 md:w-72 max-h-60 overflow-y-auto bg-white border border-gray-normal rounded-sm shadow-lg"
            >
                <div class="p-2">
                    <input
                        v-model="countrySearchQuery"
                        type="text"
                        placeholder="Search country..."
                        class="w-full px-3 py-1  text-small  border border-gray-300 rounded-sm focus:outline-none focus:ring-1 focus:ring-blue-500 mb-2"
                    />
                </div>
                <div class="max-h-48 overflow-y-auto">
                    <button
                        v-for="country in filteredCountries"
                        :key="country.code"
                        type="button"
                        @click="selectCountryCode(country.code)"
                        class="w-full flex items-center gap-2 px-3 py-2  text-small xxl:text-normal text-left hover:bg-gray-50 transition-colors"
                        :class="{ 'bg-blue-50': country.code === selectedCountryCode }"
                    >
                        <span class="text-md">{{ country.flag }}</span>
                        <span class="flex-1 text-small xxl:text-nsmall">{{ country.name }}</span>
                        <span class="text-gray-600 font-medium text-small xxl:text-nsmall">{{ country.code }}</span>
                    </button>
                </div>
            </div>
        </div>

        <input
            :value="phoneNumberInput"
            type="tel"
            :placeholder="effectivePlaceholder"
            required
            class="flex-1 min-w-0 rounded-r-sm border border-gray-normal border-l-0 px-4 py-1.5 md:py-1 text-small xxl:text-normal text-black-dark placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:ring-inset"
            @input="updatePhoneNumber(($event.target as HTMLInputElement).value)"
        />
    </div>
</template>
