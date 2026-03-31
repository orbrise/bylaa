<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/default/InputError.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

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

interface ExistingAddress {
    id: number;
    company?: string;
    firstName: string;
    lastName: string;
    street: string;
    postcode: string;
    city: string;
    emirate?: string;
    country: string;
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
        selectedAddressId?: number | null;
        /** Persisted with checkout draft so "New address" is restored instead of forcing first saved row */
        billingAddressTab?: 'existing' | 'new';
    };
    /** Session contact names — shown on New address tab; billing lines stay blank. */
    contactFormData?: {
        companyName?: string;
        firstName?: string;
        lastName?: string;
    };
    existingAddresses?: ExistingAddress[];
    emirates?: Emirate[];
    countries?: Country[];
    errors?: Record<string, string>;
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    contactFormData: () => ({}),
    existingAddresses: () => [],
    emirates: () => [],
    countries: () => [],
    errors: () => ({}),
    loading: false,
});

const emit = defineEmits<{
    (e: 'update:form-data', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'deleteAddress', addressId: number): void;
    (e: 'save-new-address', form: Record<string, string>): void;
}>();

const activeTab = ref<'existing' | 'new'>('existing');
const { isMobile } = useDeviceDetection(768);
const selectedAddressId = ref<number | null>(props.formData?.selectedAddressId ?? null);
const showNewAddressForm = ref(false);
const didInitAddressTab = ref(false);

const form = ref({
    companyName: '',
    firstName: '',
    lastName: '',
    street: '',
    postcode: '',
    city: '',
    emirate: '',
    country: 'United Arab Emirates',
});
const isSyncingFromProps = ref(false);

function emitAddressPayload() {
    emit('update:form-data', {
        ...form.value,
        selectedAddressId: selectedAddressId.value,
        billingAddressTab: activeTab.value,
    });
}

function selectExistingAddress(address: ExistingAddress) {
    selectedAddressId.value = address.id;
    form.value = {
        companyName: address.company || '',
        firstName: address.firstName,
        lastName: address.lastName,
        street: address.street,
        postcode: address.postcode,
        city: address.city,
        emirate: address.emirate || '',
        country: address.country,
    };
    emit('update:form-data', { ...form.value, selectedAddressId: address.id, billingAddressTab: 'existing' });
}

function applyFormDataToLocalForm() {
    const d = props.formData ?? {};
    form.value = {
        companyName: d.companyName || '',
        firstName: d.firstName || '',
        lastName: d.lastName || '',
        street: d.street || '',
        postcode: d.postcode || '',
        city: d.city || '',
        emirate: d.emirate || '',
        country: d.country || 'United Arab Emirates',
    };
}

/** New address: line fields stay empty; company / names come from session (contact). */
function applyNewAddressTabIdentityFromContact() {
    const c = props.contactFormData ?? {};
    form.value = {
        companyName: c.companyName || '',
        firstName: c.firstName || '',
        lastName: c.lastName || '',
        street: '',
        postcode: '',
        city: '',
        emirate: '',
        country: 'United Arab Emirates',
    };
}

// Select first row when available; open "New" when there is nothing to select (no saved + no virtual billing row)
watch(
    () => props.existingAddresses ?? [],
    (list, prevList) => {
        const len = list.length;
        const prevLen = prevList?.length ?? 0;
        if (!didInitAddressTab.value) {
            didInitAddressTab.value = true;
            if (len === 0) {
                activeTab.value = 'new';
                applyNewAddressTabIdentityFromContact();
                selectedAddressId.value = null;
                void nextTick(() => {
                    emit('update:form-data', { ...form.value, selectedAddressId: null, billingAddressTab: 'new' });
                });
            }
        }
        if (len > 0 && selectedAddressId.value == null) {
            if (props.formData?.billingAddressTab === 'new') {
                activeTab.value = 'new';
                applyFormDataToLocalForm();
            } else {
                selectExistingAddress(list[0]);
            }
        }
        if (len > 0 && prevLen === 0 && props.formData?.billingAddressTab !== 'new') {
            activeTab.value = 'existing';
        }
    },
    { deep: true, immediate: true }
);

watch(
    () => props.formData,
    (data) => {
        if (!data) return;
        isSyncingFromProps.value = true;
        if (data.selectedAddressId === null) {
            selectedAddressId.value = null;
        } else if (typeof data.selectedAddressId === 'number') {
            selectedAddressId.value = data.selectedAddressId;
        }
        if (data.billingAddressTab === 'new' || data.billingAddressTab === 'existing') {
            activeTab.value = data.billingAddressTab;
        }
        // Existing tab + session mirror, or explicit "new address" draft — only then copy parent fields into local form.
        const useParentFields =
            activeTab.value === 'existing' || data.billingAddressTab === 'new';
        if (useParentFields) {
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
        }
        // Allow the `form` deep watcher to run while still "syncing" so we don't emit → parent loop → stuck "Saving draft..."
        void nextTick(() => {
            isSyncingFromProps.value = false;
        });
    },
    { deep: true, immediate: true }
);

watch(
    form,
    () => {
        if (isSyncingFromProps.value) return;
        emitAddressPayload();
    },
    { deep: true }
);

const defaultCountry = computed(() => {
    return props.countries.find(c => c.name === 'United Arab Emirates')?.id || '';
});

const updateField = (field: string, value: string) => {
    form.value[field as keyof typeof form.value] = value;
    emitAddressPayload();
};

const handleDeleteAddress = (addressId: number) => {
    emit('deleteAddress', addressId);
};

const handleNext = () => {
    if (activeTab.value === 'existing' && selectedAddressId.value != null) {
        emit('next');
    } else if (
        activeTab.value === 'new' &&
        form.value.street &&
        form.value.city &&
        form.value.postcode?.trim()
    ) {
        emit('save-new-address', { ...form.value });
    }
};

const handleBack = () => {
    emit('back');
};

const handleAddNewAddress = () => {
    showNewAddressForm.value = true;
};

watch(activeTab, (newTab, oldTab) => {
    showNewAddressForm.value = false;

    if (newTab === 'new') {
        applyNewAddressTabIdentityFromContact();
        selectedAddressId.value = null;
        emit('update:form-data', { ...form.value, selectedAddressId: null, billingAddressTab: 'new' });
    } else if (newTab === 'existing' && oldTab === 'new') {
        const list = props.existingAddresses ?? [];
        if (list.length > 0) {
            selectExistingAddress(list[0]);
        }
    }
});

const canProceed = computed(() => {
    if (activeTab.value === 'existing') {
        return selectedAddressId.value !== null;
    }
    return Boolean(
        form.value.street &&
            form.value.city &&
            String(form.value.postcode ?? '').trim() !== ''
    );
});

// Custom dropdown state
const emirateDropdownOpen = ref(false);
const countryDropdownOpen = ref(false);
const emirateDropdownRef = ref<HTMLElement | null>(null);
const countryDropdownRef = ref<HTMLElement | null>(null);

const toggleEmirateDropdown = () => {
    emirateDropdownOpen.value = !emirateDropdownOpen.value;
    if (emirateDropdownOpen.value) {
        countryDropdownOpen.value = false;
    }
};

const countryDropdownOpenAbove = ref(false);

const toggleCountryDropdown = () => {
    countryDropdownOpen.value = !countryDropdownOpen.value;
    if (countryDropdownOpen.value) {
        emirateDropdownOpen.value = false;
        void nextTick(() => updateCountryDropdownPosition());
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
    const target = event.target as Node;
    if (emirateDropdownRef.value && emirateDropdownOpen.value && !emirateDropdownRef.value.contains(target)) {
        emirateDropdownOpen.value = false;
    }
    if (countryDropdownRef.value && countryDropdownOpen.value && !countryDropdownRef.value.contains(target)) {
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
    <div class="billing-address-step w-full max-w-4xl mx-auto">
        <!-- Mobile tabs -->
        <div v-if="isMobile" class="mb-8 flex items-center rounded-lg bg-gray-100 p-1">
            <button
                type="button"
                class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium transition-all"
                :class="
                    activeTab === 'existing'
                        ? 'bg-white text-[#FF7262] shadow-sm'
                        : 'bg-transparent text-gray-600'
                "
                @click="activeTab = 'existing'"
            >
                Existing address
            </button>
            <button
                type="button"
                class="flex-1 rounded-lg px-3 py-2 text-center text-sm font-medium transition-all"
                :class="
                    activeTab === 'new'
                        ? 'bg-white text-[#FF7262] shadow-sm'
                        : 'bg-transparent text-gray-600'
                "
                @click="activeTab = 'new'"
            >
                New address
            </button>
        </div>

        <!-- Desktop tabs: full-width gray baseline, salmon active segment, subtle vertical separator (reference) -->
        <div v-else class="mb-8 border-b border-gray-200">
            <div class="flex items-end">
                <button
                    type="button"
                    class="min-w-0 flex-1 -mb-px pb-3 text-center text-sm font-medium transition-colors md:text-base"
                    :class="
                        activeTab === 'existing'
                            ? 'border-b-[3px] border-[#FF7F66] text-[#FF7F66]'
                            : 'border-b-[3px] border-transparent text-slate-600 hover:text-slate-800'
                    "
                    @click="activeTab = 'existing'"
                >
                    Existing Address
                </button>
                <div
                    class="flex shrink-0 items-center justify-center self-stretch px-2 pb-3 md:px-2.5"
                    aria-hidden="true"
                >
                    <span class="block h-4 w-px bg-gray-200 md:h-[1.375rem]" />
                </div>
                <button
                    type="button"
                    class="min-w-0 flex-1 -mb-px pb-3 text-center text-sm font-medium transition-colors md:text-base"
                    :class="
                        activeTab === 'new'
                            ? 'border-b-[3px] border-[#FF7F66] text-[#FF7F66]'
                            : 'border-b-[3px] border-transparent text-slate-600 hover:text-slate-800'
                    "
                    @click="activeTab = 'new'"
                >
                    New Address
                </button>
            </div>
        </div>

        <div>
            <!-- Existing Address Tab -->
            <div v-if="activeTab === 'existing'">
                <div class=" max-w-xl pb-10  md:max-w-md md:pb-0 lg:max-w-lg xl:max-w-xl">
                    <h3 class="mb-6 text-nlarge font-semibold text-slate-700">Select billing address</h3>

                    <div v-if="existingAddresses.length > 0" class="space-y-4 mb-12">
                        <div
                            v-for="address in existingAddresses"
                            :key="address.id"
                            class="relative cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-white transition-all"
                            :class="[
                                selectedAddressId === address.id
                                    ? 'ring-2 ring-blue-500 border-2 border-transparent'
                                    : 'border-2 border-gray-200'
                            ]">
                            <div class="bg-premium-column mb-3 px-2 py-3 flex justify-between items-center">
                                <h4 class="font-semibold text-black-light text-nlarge ">
                                    {{ address.id < 0 ? 'Address from contact details' : 'Billing address' }}
                                </h4>
                                <button
                                    v-if="address.id > 0"
                                    @click.stop="handleDeleteAddress(address.id)"
                                    class="  bgc-orange text-white text-xsmall font-bold px-3 py-1  rounded-full hover:opacity-90 transition-opacity z-10"
                                    aria-label="Delete address">
                                    Delete
                                </button>
                            </div>

                            <div class="px-3 py-3 text-left text-small text-gray-700">
                                    <p v-if="address.company">{{ address.company }}</p>
                                    <p>{{ address.firstName }} {{ address.lastName }}</p>
                                    <p>{{ address.street }}</p>
                                    <p>{{ address.postcode }} {{ address.city }}</p>
                                    <p v-if="address.emirate">{{ address.emirate }}</p>
                            </div>
                        </div>
                    </div>

                    <div v-else class="space-y-6 py-8 text-center">
                        <p class="text-sm text-gray-500">
                            No saved addresses yet. If you already entered street and city in contact details, they will
                            appear here as &quot;Address from contact details&quot;. Otherwise add a billing address on
                            the <span class="font-medium text-gray-700">New Address</span> tab.
                        </p>
                        <button
                            type="button"
                            class="rounded-lg border border-[#FF7F66] bg-white px-5 py-2.5 text-sm font-medium text-[#FF7F66] transition-colors hover:bg-[#FF7F66]/5"
                            @click="activeTab = 'new'"
                        >
                            Go to New Address
                        </button>
                    </div>

                </div>
                <div class="mx-auto mt-10 flex justify-center pb-4 md:mt-12">
                    <button
                        type="button"
                        :disabled="!canProceed || loading"
                        class="flex w-full max-w-md items-center justify-center gap-2 rounded-lg px-8 py-3.5 text-center text-sm font-medium shadow-sm transition-all focus:outline-none focus-visible:ring-2 md:w-auto md:min-w-[17rem]"
                        :class="[
                            canProceed || loading
                                ? 'bg-[#FF7262] md:bg-[#0BC47D] text-white focus-visible:ring-[#FF7262]/40 md:focus-visible:ring-[#00C896]/40'
                                : 'cursor-not-allowed bg-gray-200 text-gray-500 focus-visible:ring-gray-300/40',
                        ]"
                        @click="handleNext"
                    >
                        <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                        <span>Select this address</span>
                    </button>
                </div>
            </div>

            <!-- New Address Tab -->
            <div v-if="activeTab === 'new'">
                <!-- Mobile: Show card/button UI first -->
                <div v-if="isMobile && !showNewAddressForm" class="mb-8">
                    <div class="border border-gray-normal rounded-lg  p-4 text-center">
                        <p class="text-small text-gray-500 mb-3">Click below to add a new billing address</p>
                        <button
                            @click="handleAddNewAddress"
                            type="button"
                            class=" w-full  mx-auto bg-white border border-gray-normal rounded-md  py-1.5 flex items-center justify-center gap-1 text-nsmall text-pcity  transition-colors focus:outline-none">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 3V13M3 8H13" stroke="#737373" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Add New Address</span>
                        </button>
                    </div>
                </div>

                <!-- Form: Show on desktop/tablet always, or on mobile after button click -->
                <template v-if="!isMobile || showNewAddressForm">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">
                    <!-- Left Column -->
                    <div class="space-y-5">
                        <!-- Company Name -->
                        <div>
                            <Label for="companyName" class="mb-1.5 block text-sm text-gray-600">
                                Company name
                            </Label>
                            <Input id="companyName" v-model="form.companyName"
                                @update:model-value="updateField('companyName', $event)" type="text"
                                class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30" placeholder="" />
                            <InputError :message="errors?.companyName" />
                        </div>

                        <!-- Last Name -->
                        <div>
                            <Label for="lastName" class="mb-1.5 block text-sm text-gray-600">
                                Last name<span class="ml-0.5 text-red-500">*</span>
                            </Label>
                            <Input id="lastName" v-model="form.lastName"
                                @update:model-value="updateField('lastName', $event)" type="text" required
                                class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30" placeholder="" />
                            <InputError :message="errors?.lastName" />
                        </div>

                        <!-- Postcode -->
                        <div>
                            <Label for="postcode" class="mb-1.5 block text-sm text-gray-600">
                                Postcode<span class="ml-0.5 text-red-500">*</span>
                            </Label>
                            <Input id="postcode" v-model="form.postcode"
                                @update:model-value="updateField('postcode', $event)" type="text" required
                                class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30" placeholder="" />
                            <InputError :message="errors?.postcode" />
                        </div>

                        <!-- Emirate -->
                        <div class="relative" ref="emirateDropdownRef">
                            <Label for="emirate" class="mb-1.5 block text-sm text-gray-600">
                                Emirate
                            </Label>
                            <button
                                type="button"
                                @click="toggleEmirateDropdown"
                                class="flex h-10 w-full items-center justify-between rounded-md border border-gray-300 bg-white px-3 text-left text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30"
                                :class="{ 'ring-1 ring-[#FF7F66]/40': emirateDropdownOpen }">
                                <span :class="{ 'text-gray-400': !form.emirate }">{{ getEmirateDisplayText }}</span>
                                <svg class="w-4 h-4 text-gray-600 shrink-0 ml-2 transition-transform"
                                    :class="{ 'rotate-180': emirateDropdownOpen }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <!-- Dropdown Options -->
                            <div v-if="emirateDropdownOpen"
                                class="absolute z-50 mt-1 max-h-60 w-full overflow-y-auto rounded-md border border-gray-200 bg-white shadow-lg">
                                <button
                                    type="button"
                                    @click="selectEmirate('')"
                                    class="w-full px-3 py-2 text-left text-small xxl:text-normal text-gray-400 hover:bg-gray-50 transition-colors"
                                    :class="{ 'bg-gray-50': !form.emirate }">
                                    Please select
                                </button>
                                <button
                                    v-for="emirate in props.emirates"
                                    :key="emirate.id"
                                    type="button"
                                    @click="selectEmirate(emirate.name)"
                                    class="w-full px-3 py-2 text-left text-small xxl:text-normal text-black-dark hover:bg-gray-50 transition-colors"
                                    :class="{ 'bg-gray-50': form.emirate === emirate.name }">
                                    {{ emirate.name }}
                                </button>
                            </div>
                            <InputError :message="errors?.emirate" />
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-5">
                        <!-- First Name -->
                        <div>
                            <Label for="firstName" class="mb-1.5 block text-sm text-gray-600">
                                First name<span class="ml-0.5 text-red-500">*</span>
                            </Label>
                            <Input id="firstName" v-model="form.firstName"
                                @update:model-value="updateField('firstName', $event)" type="text" required
                                class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30" placeholder="" />
                            <InputError :message="errors?.firstName" />
                        </div>

                        <!-- Street, house number -->
                        <div>
                            <Label for="street" class="mb-1.5 block text-sm text-gray-600">
                                Street, house number<span class="ml-0.5 text-red-500">*</span>
                            </Label>
                            <Input id="street" v-model="form.street" @update:model-value="updateField('street', $event)"
                                type="text" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30"
                                placeholder="" />
                            <InputError :message="errors?.street" />
                        </div>

                        <!-- City -->
                        <div>
                            <Label for="city" class="mb-1.5 block text-sm text-gray-600">
                                City<span class="ml-0.5 text-red-500">*</span>
                            </Label>
                            <Input id="city" v-model="form.city" @update:model-value="updateField('city', $event)"
                                type="text" required class="h-10 w-full rounded-md border border-gray-300 bg-white px-3 text-sm text-gray-800 outline-none transition-colors focus-visible:border-[#FF7F66] focus-visible:ring-1 focus-visible:ring-[#FF7F66]/30"
                                placeholder="" />
                            <InputError :message="errors?.city" />
                        </div>

                        <!-- Country -->
                        <div ref="countryDropdownRef">
                            <Label for="country" class="text-sm  text-black-dark mb-1 block">
                                Country
                            </Label>
                            <div class="relative">
                                <button
                                    type="button"
                                    @click="toggleCountryDropdown"
                                    class="w-full h-10 text-small xxl:text-normal rounded-sm text-black-dark border border-gray-normal bg-white px-2 py-1  shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-blue-500/50 focus-visible:ring-1 flex items-center justify-between text-left"
                                    :class="{ 'ring-1 ring-blue-500/50': countryDropdownOpen }">
                                    <span>{{ getCountryDisplayText }}</span>
                                    <svg class="w-4 h-4 text-gray-600 shrink-0 ml-2 transition-transform"
                                        :class="{ 'rotate-180': countryDropdownOpen }" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div v-if="countryDropdownOpen"
                                    class="absolute left-0 right-0 z-50 bg-white border border-gray-normal rounded-sm shadow-lg max-h-60 overflow-y-auto"
                                    :class="countryDropdownOpenAbove ? 'bottom-full mb-0.5' : 'top-full mt-1'">
                                    <button
                                        v-for="country in props.countries"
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

                    <div class="mt-10 flex justify-center pb-4">
                        <button
                            type="button"
                            :disabled="!canProceed || loading"
                            class="flex w-full max-w-md items-center justify-center gap-2 rounded-lg px-8 py-3.5 text-center text-sm font-medium shadow-sm transition-all focus:outline-none focus-visible:ring-2 md:w-auto md:min-w-[17rem]"
                            :class="[
                                canProceed || loading
                                    ? 'bg-[#FF7262] md:bg-[#0BC47D] text-white  focus-visible:ring-[#FF7262]/40 md:focus-visible:ring-[#00C896]/40'
                                    : 'cursor-not-allowed bg-gray-200 text-gray-500 focus-visible:ring-gray-300/40',
                            ]"
                            @click="handleNext"
                        >
                            <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                            <span>Save</span>
                        </button>
                    </div>
                </template>
            </div>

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
