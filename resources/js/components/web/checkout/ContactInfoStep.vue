<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, nextTick, watch } from 'vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/default/InputError.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';

interface Emirate {
    id: number;
    name: string;
    iso_code: string;
}

interface Country {
    id: number;
    name: string;
    iso_code: string;
}

interface Props {
    formData?: {
        companyName?: string;
        firstName?: string;
        lastName?: string;
        street?: string;
        postcode?: string;
        city?: string;
        emirate?: string;
        country?: string;
    };
    emirates?: Emirate[];
    countries?: Country[];
    errors?: Record<string, string>;
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    emirates: () => [],
    countries: () => [],
    errors: () => ({}),
    loading: false,
});

const emit = defineEmits<{
    (e: 'update:form-data', value: Record<string, any>): void;
    (e: 'next'): void;
}>();

const form = ref({
    companyName: props.formData?.companyName || '',
    firstName: props.formData?.firstName || '',
    lastName: props.formData?.lastName || '',
    street: props.formData?.street || '',
    postcode: props.formData?.postcode || '',
    city: props.formData?.city || '',
    emirate: props.formData?.emirate || '',
    country: props.formData?.country || 'United Arab Emirates',
});
const isSyncingFromProps = ref(false);

watch(
    () => props.formData,
    (data) => {
        if (!data) return;
        isSyncingFromProps.value = true;
        form.value = {
            companyName: data.companyName || '',
            firstName: data.firstName || '',
            lastName: data.lastName || '',
            street: data.street || '',
            postcode: data.postcode || '',
            city: data.city || '',
            emirate: data.emirate || '',
            country: data.country || 'United Arab Emirates',
        };
        void nextTick(() => {
            isSyncingFromProps.value = false;
        });
    },
    { deep: true, immediate: true }
);

watch(
    form,
    (value) => {
        if (isSyncingFromProps.value) return;
        emit('update:form-data', { ...value });
    },
    { deep: true }
);

const updateField = (field: string, value: string) => {
    form.value[field as keyof typeof form.value] = value;
    emit('update:form-data', { ...form.value });
};

const handleNext = () => {
    emit('next');
};

const canProceed = computed(() => {
    return form.value.firstName && form.value.lastName && form.value.street && form.value.city;
});

// Custom dropdown state
const emirateDropdownOpen = ref(false);
const countryDropdownOpen = ref(false);
const emirateDropdownRef = ref<HTMLElement | null>(null);
const countryDropdownRef = ref<HTMLElement | null>(null);

const emirateDropdownOpenAbove = ref(false);

const toggleEmirateDropdown = () => {
    emirateDropdownOpen.value = !emirateDropdownOpen.value;
    if (emirateDropdownOpen.value) {
        countryDropdownOpen.value = false;
        void nextTick(() => updateEmirateDropdownPosition());
    }
};

const updateEmirateDropdownPosition = () => {
    const trigger = emirateDropdownRef.value?.querySelector('button');
    if (!trigger) return;
    const triggerRect = trigger.getBoundingClientRect();
    const spaceBelow = window.innerHeight - triggerRect.bottom;
    const maxDropdownHeight = 200; // max-h-60
    emirateDropdownOpenAbove.value = spaceBelow < maxDropdownHeight;
};

const countryDropdownOpenAbove = ref(false);

const toggleCountryDropdown = () => {
    countryDropdownOpen.value = !countryDropdownOpen.value;
    if (countryDropdownOpen.value) {
        emirateDropdownOpen.value = false;
        nextTick(() => updateCountryDropdownPosition());
    }
};

const updateCountryDropdownPosition = () => {
    const trigger = countryDropdownRef.value?.querySelector('button');
    if (!trigger) return;
    const triggerRect = trigger.getBoundingClientRect();
    const spaceBelow = window.innerHeight - triggerRect.bottom;
    const maxDropdownHeight = 240; // max-h-60
    countryDropdownOpenAbove.value = spaceBelow < maxDropdownHeight;
};

const selectEmirate = (emirateName: string) => {
    updateField('emirate', emirateName);
    emirateDropdownOpen.value = false;
};

const selectCountry = (countryName: string) => {
    updateField('country', countryName);
    countryDropdownOpen.value = false;
};

// Close dropdowns when clicking outside
const handleClickOutside = (event: MouseEvent) => {
    if (emirateDropdownRef.value && !emirateDropdownRef.value.contains(event.target as Node)) {
        emirateDropdownOpen.value = false;
    }
    if (countryDropdownRef.value && !countryDropdownRef.value.contains(event.target as Node)) {
        countryDropdownOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});

// Get display text for selected values
const getEmirateDisplayText = computed(() => {
    return form.value.emirate || 'Please select';
});

const getCountryDisplayText = computed(() => {
    return form.value.country || 'Please select';
});
</script>

<template>
    <div class="lg:max-w-[85%] xl:max-w-[65%]    mx-auto bg-white mt-3">
        <!-- <h2 class="text-2xl font-semibold text-gray-900 mb-6">Contact & Address Information</h2> -->

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:pb-0 ">
            <!-- Left Column -->
            <div class="space-y-4">
                <!-- Company Name -->
                <div>
                    <Label for="companyName" class="text-sm  text-black-dark mb-1 block ">
                        Company name
                    </Label>
                    <Input id="companyName" v-model="form.companyName"
                        @update:model-value="updateField('companyName', $event)" type="text"
                        class="w-full indent-1 text-small xxl:text-normal rounded-sm  border-gray-normal text-black-dark" placeholder="" />
                    <InputError :message="errors?.companyName" />
                </div>

                <!-- Last Name -->
                <div>
                    <Label for="lastName" class="text-sm  text-black-dark mb-1 block">
                        Last name<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input id="lastName" v-model="form.lastName" @update:model-value="updateField('lastName', $event)"
                        type="text" required class="w-full indent-1 text-small xxl:text-normal rounded-sm  border-gray-normal text-black-dark"
                        placeholder="" />
                    <InputError :message="errors?.lastName" />
                </div>

                <!-- Postcode -->
                <div>
                    <Label for="postcode" class="text-sm  text-black-dark mb-1 block">
                        Postcode
                    </Label>
                    <Input id="postcode" v-model="form.postcode" @update:model-value="updateField('postcode', $event)"
                        type="text" class="w-full indent-1 text-small xxl:text-normal rounded-sm  border-gray-normal text-black-dark "
                        placeholder="" />
                    <InputError :message="errors?.postcode" />
                </div>

                <!-- Emirate -->
                <div ref="emirateDropdownRef">
                    <Label for="emirate" class="text-sm  text-black-dark mb-1 block">
                        Emirate
                    </Label>
                    <div class="relative">
                        <button
                            type="button"
                            @click="toggleEmirateDropdown"
                            class="w-full h-10 text-small xxl:text-normal rounded-sm text-black-dark border border-gray-normal bg-white px-2 py-1  shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-black-500/50 focus-visible:ring-1 flex items-center justify-between text-left"
                            :class="{ 'ring-1 ring-black-500/50': emirateDropdownOpen }">
                            <span :class="{ 'text-gray-400': !form.emirate }">{{ getEmirateDisplayText }}</span>
                            <svg class="w-4 h-4 text-gray-600 shrink-0 ml-2 transition-transform"
                                :class="{ 'rotate-180': emirateDropdownOpen }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-if="emirateDropdownOpen"
                            class="absolute left-0 right-0 z-50 bg-white border border-gray-normal rounded-sm shadow-lg max-h-60 overflow-y-auto"
                            :class="emirateDropdownOpenAbove ? 'bottom-full mb-0.5' : 'top-full mt-1'">
                            <button
                                type="button"
                                @click="selectEmirate('')"
                                class="w-full px-3 py-2 text-left text-small xxl:text-normal text-gray-400 hover:bg-gray-50 transition-colors"
                                :class="{ 'bg-gray-50': !form.emirate }">
                                Please select
                            </button>
                            <button
                                v-for="emirate in emirates"
                                :key="emirate.id"
                                type="button"
                                @click="selectEmirate(emirate.name)"
                                class="w-full px-3 py-2 text-left text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                :class="{ 'bg-gray-50': form.emirate === emirate.name }">
                                {{ emirate.name }}
                            </button>
                        </div>
                    </div>
                    <InputError :message="errors?.emirate" />
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <!-- First Name -->
                <div>
                    <Label for="firstName" class="text-sm  text-black-dark mb-1 block">
                        First name<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input id="firstName" v-model="form.firstName"
                        @update:model-value="updateField('firstName', $event)" type="text" required
                        class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark" placeholder="" />
                    <InputError :message="errors?.firstName" />
                </div>

                <!-- Street, house number -->
                <div>
                    <Label for="street" class="text-sm text-black-dark mb-1 block">
                        Street, house number<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input id="street" v-model="form.street" @update:model-value="updateField('street', $event)"
                        type="text" required class="w-full indent-1 text-small xxl:text-normal rounded-sm  border-gray-normal text-black-dark "
                        placeholder="" />
                    <InputError :message="errors?.street" />
                </div>

                <!-- City -->
                <div>
                    <Label for="city" class="text-sm text-black-dark mb-1 block">
                        City<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input id="city" v-model="form.city" @update:model-value="updateField('city', $event)" type="text"
                        required class="w-full indent-1 text-small xxl:text-normal rounded-sm  border-gray-normal text-black-dark " placeholder="" />
                    <InputError :message="errors?.city" />
                </div>

                <!-- Country -->
                <div ref="countryDropdownRef">
                    <Label for="country" class="text-sm text-black-dark mb-1 block">
                        Country
                    </Label>
                    <div class="relative">
                        <button
                            type="button"
                            @click="toggleCountryDropdown"
                            class="w-full h-10 text-small xxl:text-normal rounded-sm text-black-dark border border-gray-normal bg-white px-2 py-1  shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-black-500/50 focus-visible:ring-1 flex items-center justify-between text-left"
                            :class="{ 'ring-1 ring-black-500/50': countryDropdownOpen }">
                            <span>{{ getCountryDisplayText }}</span>
                            <svg class="w-4 h-4 text-gray-600 shrink-0 ml-2 transition-transform"
                                :class="{ 'rotate-180': countryDropdownOpen }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Dropdown Options (opens above when no space below, positioned just above input) -->
                        <div v-if="countryDropdownOpen"
                            data-country-dropdown
                            class="absolute left-0 right-0 z-50 bg-white border border-gray-normal rounded-sm shadow-lg max-h-60 overflow-y-auto"
                            :class="countryDropdownOpenAbove ? 'bottom-full mb-0.5' : 'top-full mt-1'">
                            <button
                                v-for="country in countries"
                                :key="country.id"
                                type="button"
                                @click="selectCountry(country.name)"
                                class="w-full px-3 py-2 text-left text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                :class="{ 'bg-gray-50': form.country === country.name }">
                                {{ country.name }}
                            </button>
                        </div>
                    </div>
                    <InputError :message="errors?.country" />
                </div>
            </div>
        </div>

        <!-- Next Button: keep pb on md+ so content clears checkout footer / safe area -->
        <div class="mt-9 flex justify-center pb-4 md:pb-18 md:pt-14">
            <button
                type="button"
                :disabled="!canProceed || loading"
                class="px-10 py-2 text-white rounded-md transition-all focus:outline-none focus:ring-1 focus:ring-green-500 focus:ring-offset-2 flex items-center justify-center min-w-[200px] gap-2"
                :class="[
                    canProceed || loading
                        ? 'w-full bg-[#FF7262] md:bg-[#0BC47D] text-white focus-visible:ring-[#FF7262]/40 md:focus-visible:ring-[#00C896]/40  md:w-auto'
                        : 'w-full cursor-not-allowed bg-gray-200 text-gray-500 focus-visible:ring-gray-300/40 md:w-auto',
                ]"
                @click="handleNext"
            >
                <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6)" />
                <span>Next</span>
            </button>
        </div>
    </div>
</template>

<style scoped>
/* Remove autofill/suggestion background from input fields */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px white inset !important;
    box-shadow: 0 0 0 30px white inset !important;
    transition: background-color 5000s ease-in-out 0s;
}
</style>
