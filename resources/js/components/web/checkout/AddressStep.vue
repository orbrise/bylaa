<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/default/InputError.vue';
import CustomSelect from '@/components/web/general/CustomSelect.vue';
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
        selectedAddressId?: number;
    };
    existingAddresses?: ExistingAddress[];
    emirates?: Emirate[];
    countries?: Country[];
    errors?: Record<string, string>;
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    existingAddresses: () => [],
    emirates: () => [],
    countries: () => [],
    errors: () => ({}),
    loading: false,
});

const emit = defineEmits<{
    (e: 'update:formData', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'deleteAddress', addressId: number): void;
    (e: 'save-new-address', form: Record<string, string>): void;
}>();

const activeTab = ref<'existing' | 'new'>('existing');
const { isMobile } = useDeviceDetection(768);
const selectedAddressId = ref<number | null>(props.formData?.selectedAddressId ?? null);
const showNewAddressForm = ref(false);

// Default-select first existing address when list has items and nothing is selected
watch(
    () => props.existingAddresses?.length ?? 0,
    (len) => {
        if (len > 0 && selectedAddressId.value == null) {
            const first = props.existingAddresses![0];
            selectExistingAddress(first);
        }
    },
    { immediate: true }
);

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

const defaultCountry = computed(() => {
    return props.countries.find(c => c.name === 'United Arab Emirates')?.id || '';
});

const updateField = (field: string, value: string) => {
    form.value[field as keyof typeof form.value] = value;
    emit('update:formData', { ...form.value, selectedAddressId: selectedAddressId.value });
};

const selectExistingAddress = (address: ExistingAddress) => {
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
    emit('update:formData', { ...form.value, selectedAddressId: address.id });
};

const handleDeleteAddress = (addressId: number) => {
    emit('deleteAddress', addressId);
};

const handleNext = () => {
    if (activeTab.value === 'existing' && selectedAddressId.value) {
        emit('next');
    } else if (activeTab.value === 'new' && form.value.street && form.value.city) {
        emit('save-new-address', { ...form.value });
    }
};

const handleBack = () => {
    emit('back');
};

const handleAddNewAddress = () => {
    showNewAddressForm.value = true;
};

// Reset form visibility when switching tabs
watch(activeTab, (newTab) => {
    showNewAddressForm.value = false;

    // Reset form to empty state when switching to 'new' tab
    if (newTab === 'new') {
        form.value = {
            companyName: '',
            firstName: '',
            lastName: '',
            street: '',
            postcode: '',
            city: '',
            emirate: '',
            country: 'United Arab Emirates',
        };
        selectedAddressId.value = null;
        emit('update:formData', { ...form.value, selectedAddressId: null });
    }
});

const canProceed = computed(() => {
    if (activeTab.value === 'existing') {
        return selectedAddressId.value !== null;
    } else {
        return form.value.street && form.value.city;
    }
});

// Options for CustomSelect (id + name)
const emirateOptions = computed(() =>
    (props.emirates ?? []).map((e) => ({ id: e.id, name: e.name }))
);
const countryOptions = computed(() =>
    (props.countries ?? []).map((c) => ({ id: c.id, name: c.name }))
);

// Two-way binding: CustomSelect uses id, form stores name
const emirateModelValue = computed({
    get: () => {
        const name = form.value.emirate;
        if (!name) return null;
        const opt = props.emirates?.find((e) => e.name === name);
        return opt?.id ?? null;
    },
    set: (id: number | null) => {
        const name = id == null ? '' : props.emirates?.find((e) => e.id === id)?.name ?? '';
        updateField('emirate', name);
    },
});

const countryModelValue = computed({
    get: () => {
        const name = form.value.country;
        if (!name) return null;
        const opt = props.countries?.find((c) => c.name === name);
        return opt?.id ?? null;
    },
    set: (id: number | null) => {
        const name = id == null ? '' : props.countries?.find((c) => c.id === id)?.name ?? '';
        updateField('country', name);
    },
});
</script>

<template>
    <div class="max-w-4xl mx-auto bg-white  py-3 md:p-3 ">
        <!-- Tabs -->
        <!-- Mobile Design -->
        <div v-if="isMobile" class="bg-gray-100 rounded-lg p-1 mb-8 flex items-center">
            <button
                @click="activeTab = 'existing'"
                :class="[
                    'flex-1 py-2 px-3 rounded-lg text-center font-medium text-normal transition-all',
                    activeTab === 'existing'
                        ? 'bg-white text-black-dark shadow-sm'
                        : 'bg-transparent text-gray-normal'
                ]">
                Existing address
            </button>
            <button
                @click="activeTab = 'new'"
                :class="[
                    'flex-1 py-2 px-3 rounded-lg text-center font-medium text-normal transition-all',
                    activeTab === 'new'
                        ? 'bg-white text-black-dark shadow-sm'
                        : 'bg-transparent text-gray-normal'
                ]">
                New address
            </button>
        </div>

        <!-- Desktop/Tablet Design -->
        <div v-else class="border-b border-gray-200 mb-8">
            <div class="flex w-full">
                <button @click="activeTab = 'existing'" :class="[
                    'flex-1 pb-4 text-center font-medium transition-colors border-b-2 text-normal',
                    activeTab === 'existing'
                        ? 'border-orange text-orange'
                        : 'border-transparent text-gray-light hover:text-gray-dark'
                ]">
                    Existing Address
                </button>
                <div class="w-px bg-gray-200 my-2"></div>
                <button @click="activeTab = 'new'" :class="[
                    'flex-1 pb-4 text-center font-medium transition-colors border-b-2 text-normal',
                    activeTab === 'new'
                        ? 'border-orange text-orange'
                        : 'border-transparent text-gray-light hover:text-gray-dark'
                ]">
                    New Address
                </button>
            </div>
        </div>

        <div class="">
            <!-- Existing Address Tab -->
            <div v-if="activeTab === 'existing'">
                <div class="max-w-xl pb-10 md:pb-0">
                    <h3 class="text-nlarge font-semibold text-black-light mb-6 ">Select billing address</h3>

                    <div v-if="existingAddresses.length > 0" class="space-y-4 mb-12">
                        <div v-for="address in existingAddresses" :key="address.id"
                            @click="selectExistingAddress(address)" :class="[
                                'relative rounded-lg transition-all cursor-pointer bg-light-blue/20',
                                selectedAddressId === address.id
                                    ? 'ring-2 ring-blue-500 border-2 border-transparent'
                                    : 'border-2 border-gray-200'
                            ]">
                            <!-- Note: bg-light-blue/20 is a guess, if not present I might need to check app.css or use a known one. Reference image background looks very light gray/blue/white.
                              Actually reference shows bg-[#F9FBFC] or similar. Let's stick to border and standard bg for now unless specified.
                              Wait, reference image card background is very light, almost white.
                         -->
                            <div class="bg-premium-column mb-3 px-2 py-3 flex justify-between items-center">
                                <h4 class="font-semibold text-black-light text-nlarge ">
                                    Billing address
                                </h4>
                                <button @click.stop="handleDeleteAddress(address.id)"
                                    class="  bgc-orange text-white text-xsmall font-bold px-3 py-1  rounded-full hover:opacity-90 transition-opacity z-10"
                                    aria-label="Delete address">
                                    Delete
                                </button>
                            </div>

                            <div>
                                <div class="text-small text-black-light  pb-3 px-2">
                                    <p v-if="address.company" class="">{{ address.company }}</p>
                                    <p>{{ address.firstName }} {{ address.lastName }}</p>
                                    <p>{{ address.street }}</p>
                                    <p>{{ address.postcode }} {{ address.city }}</p>
                                    <p v-if="address.emirate">{{ address.emirate }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="text-center py-8 text-gray-light">
                        <p>No saved addresses found.</p>
                    </div>

                </div>
                <div class="flex justify-center mt-10 mx-auto pb-4 md:pb-0">
                    <button @click="handleNext" :disabled="!canProceed || loading"
                        class="px-8 py-3 text-white font-medium rounded-md transition-all focus:outline-none focus:ring-1 focus:ring-gray-300 focus:ring-offset-2 w-64 text-center flex items-center justify-center gap-2"
                        :class="[
                            (canProceed || loading) ? ' w-full md:w-auto bg-[#FF7262] md:bg-[#0BC47D]' : 'bg-gray-200',
                            { 'cursor-not-allowed opacity-80': !canProceed || loading }
                        ]">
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <!-- Company Name -->
                        <div>
                            <Label for="companyName" class="text-sm  text-black-dark mb-1 block">
                                Company name
                            </Label>
                            <Input id="companyName" v-model="form.companyName"
                                @update:model-value="updateField('companyName', $event)" type="text"
                                class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark" placeholder="" />
                            <InputError :message="errors?.companyName" />
                        </div>

                        <!-- Last Name -->
                        <div>
                            <Label for="lastName" class="text-sm  text-black-dark mb-1 block">
                                Last name<span class="text-red-500 ml-1">*</span>
                            </Label>
                            <Input id="lastName" v-model="form.lastName"
                                @update:model-value="updateField('lastName', $event)" type="text" required
                                class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark" placeholder="" />
                            <InputError :message="errors?.lastName" />
                        </div>

                        <!-- Postcode -->
                        <div>
                            <Label for="postcode" class="text-sm  text-black-dark mb-1 block">
                                Postcode
                            </Label>
                            <Input id="postcode" v-model="form.postcode"
                                @update:model-value="updateField('postcode', $event)" type="text"
                                class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark " placeholder="" />
                            <InputError :message="errors?.postcode" />
                        </div>

                        <!-- Emirate -->
                        <div>
                            <Label for="emirate" class="text-sm text-black-dark mb-1 block">
                                Emirate
                            </Label>
                            <CustomSelect
                                :model-value="emirateModelValue"
                                @update:model-value="emirateModelValue = $event"
                                :options="emirateOptions"
                                placeholder="Please select"
                                searchable
                                orange-focus
                            />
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
                                type="text" required class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark "
                                placeholder="" />
                            <InputError :message="errors?.street" />
                        </div>

                        <!-- City -->
                        <div>
                            <Label for="city" class="text-sm text-black-dark mb-1 block">
                                City<span class="text-red-500 ml-1">*</span>
                            </Label>
                            <Input id="city" v-model="form.city" @update:model-value="updateField('city', $event)"
                                type="text" required class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark "
                                placeholder="" />
                            <InputError :message="errors?.city" />
                        </div>

                        <!-- Country -->
                        <div>
                            <Label for="country" class="text-sm text-black-dark mb-1 block">
                                Country
                            </Label>
                            <CustomSelect
                                :model-value="countryModelValue"
                                @update:model-value="countryModelValue = $event"
                                :options="countryOptions"
                                placeholder="Please select"
                                searchable
                                orange-focus
                            />
                            <InputError :message="errors?.country" />
                        </div>
                    </div>
                </div>

                    <!-- Next Button -->
                    <div class="mt-9 flex justify-center pb-4 md:pb-0">
                        <button @click="handleNext" :disabled="!canProceed || loading"
                            class="px-10 py-2.5 text-white rounded-md transition-all focus:outline-none focus:ring-1 focus:ring-green-500 focus:ring-offset-2 flex items-center justify-center gap-2 min-w-[200px]"
                            :class="[
                                (canProceed || loading) ? ' w-full md:w-auto bg-[#FF7262] md:bg-[#0BC47D]' : 'bg-gray-300',
                                { 'cursor-not-allowed opacity-80': !canProceed || loading }
                            ]">
                            <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                            <span>Select payment method</span>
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
