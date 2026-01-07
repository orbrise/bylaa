<script setup lang="ts">
import { ref, computed } from 'vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/default/InputError.vue';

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
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    existingAddresses: () => [],
    emirates: () => [],
    countries: () => [],
    errors: () => ({}),
});

const emit = defineEmits<{
    (e: 'update:formData', value: Record<string, any>): void;
    (e: 'next'): void;
    (e: 'back'): void;
    (e: 'deleteAddress', addressId: number): void;
}>();

const activeTab = ref<'existing' | 'new'>('existing');
const selectedAddressId = ref<number | null>(props.formData?.selectedAddressId || null);

const form = ref({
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
    } else if (activeTab.value === 'new' && form.value.street && form.value.postcode && form.value.city) {
        emit('next');
    }
};

const handleBack = () => {
    emit('back');
};

const canProceed = computed(() => {
    if (activeTab.value === 'existing') {
        return selectedAddressId.value !== null;
    } else {
        return form.value.street && form.value.postcode && form.value.city;
    }
});
</script>

<template>
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md border border-gray-200 overflow-hidden">
        <!-- Tabs -->
        <div class="border-b border-gray-200">
            <div class="flex">
                <button
                    @click="activeTab = 'existing'"
                    :class="[
                        'flex-1 px-6 py-4 text-sm font-medium transition-colors border-b-2',
                        activeTab === 'existing'
                            ? 'border-orange-500 text-orange-600 bg-orange-50'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    ]"
                >
                    Existing Address
                </button>
                <button
                    @click="activeTab = 'new'"
                    :class="[
                        'flex-1 px-6 py-4 text-sm font-medium transition-colors border-b-2',
                        activeTab === 'new'
                            ? 'border-orange-500 text-orange-600 bg-orange-50'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                    ]"
                >
                    New Address
                </button>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <!-- Existing Address Tab -->
            <div v-if="activeTab === 'existing'">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Select billing address</h3>
                
                <div v-if="existingAddresses.length > 0" class="space-y-4 mb-6">
                    <div
                        v-for="address in existingAddresses"
                        :key="address.id"
                        @click="selectExistingAddress(address)"
                        :class="[
                            'relative border rounded-lg p-4 transition-all cursor-pointer',
                            selectedAddressId === address.id
                                ? 'border-green-500 bg-green-50'
                                : 'border-gray-200 hover:border-gray-300 hover:bg-gray-50'
                        ]"
                    >
                        <button
                            @click.stop="handleDeleteAddress(address.id)"
                            class="absolute top-3 right-3 text-red-500 hover:text-red-700 transition-colors z-10"
                            aria-label="Delete address"
                        >
                            <span class="text-sm font-medium">Delete</span>
                        </button>
                        
                        <div class="pr-16">
                            <h4 class="font-semibold text-gray-900 mb-2">
                                <span class="inline-block px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-semibold mr-2">Billing</span>
                                <span class="text-gray-900">address</span>
                            </h4>
                            <div class="text-sm text-gray-600 space-y-1 mt-2">
                                <p v-if="address.company" class="font-medium text-gray-900">{{ address.company }}</p>
                                <p>{{ address.firstName }} {{ address.lastName }}</p>
                                <p>{{ address.street }}</p>
                                <p>{{ address.postcode }} {{ address.city }}</p>
                                <p v-if="address.emirate">{{ address.emirate }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-8 text-gray-500">
                    <p>No saved addresses found.</p>
                </div>
            </div>

            <!-- New Address Tab -->
            <div v-if="activeTab === 'new'">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Enter new billing address</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Street, house number -->
                    <div class="md:col-span-2">
                        <Label for="street" class="text-sm font-medium text-gray-700 mb-2 block">
                            Street, house number<span class="text-red-500 ml-1">*</span>
                        </Label>
                        <Input
                            id="street"
                            v-model="form.street"
                            @update:model-value="updateField('street', $event)"
                            type="text"
                            required
                            class="w-full"
                            placeholder="Enter street and house number"
                        />
                        <InputError :message="errors?.street" />
                    </div>

                    <!-- Postcode -->
                    <div>
                        <Label for="postcode" class="text-sm font-medium text-gray-700 mb-2 block">
                            Postcode<span class="text-red-500 ml-1">*</span>
                        </Label>
                        <Input
                            id="postcode"
                            v-model="form.postcode"
                            @update:model-value="updateField('postcode', $event)"
                            type="text"
                            required
                            class="w-full"
                            placeholder="Enter postcode"
                        />
                        <InputError :message="errors?.postcode" />
                    </div>

                    <!-- City -->
                    <div>
                        <Label for="city" class="text-sm font-medium text-gray-700 mb-2 block">
                            City<span class="text-red-500 ml-1">*</span>
                        </Label>
                        <Input
                            id="city"
                            v-model="form.city"
                            @update:model-value="updateField('city', $event)"
                            type="text"
                            required
                            class="w-full"
                            placeholder="Enter city"
                        />
                        <InputError :message="errors?.city" />
                    </div>

                    <!-- Emirate -->
                    <div>
                        <Label for="emirate" class="text-sm font-medium text-gray-700 mb-2 block">
                            Emirate
                        </Label>
                        <select
                            id="emirate"
                            v-model="form.emirate"
                            @change="updateField('emirate', ($event.target as HTMLSelectElement).value)"
                            class="w-full h-9 rounded-md border border-gray-300 bg-transparent px-3 py-1 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]"
                        >
                            <option value="">Please select</option>
                            <option v-for="emirate in emirates" :key="emirate.id" :value="emirate.name">
                                {{ emirate.name }}
                            </option>
                        </select>
                        <InputError :message="errors?.emirate" />
                    </div>

                    <!-- Country -->
                    <div>
                        <Label for="country" class="text-sm font-medium text-gray-700 mb-2 block">
                            Country
                        </Label>
                        <select
                            id="country"
                            v-model="form.country"
                            @change="updateField('country', ($event.target as HTMLSelectElement).value)"
                            class="w-full h-9 rounded-md border border-gray-300 bg-transparent px-3 py-1 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]"
                        >
                            <option v-for="country in countries" :key="country.id" :value="country.name">
                                {{ country.name }}
                            </option>
                        </select>
                        <InputError :message="errors?.country" />
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="mt-8 flex justify-between">
                <button
                    @click="handleBack"
                    class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                >
                    Back
                </button>
                <button
                    v-if="activeTab === 'existing'"
                    @click="handleNext"
                    :disabled="!canProceed"
                    class="px-6 py-3 bg-gray-200 hover:bg-gray-300 disabled:bg-gray-100 disabled:cursor-not-allowed text-gray-700 font-medium rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                >
                    Select this address
                </button>
                <button
                    v-else
                    @click="handleNext"
                    :disabled="!canProceed"
                    class="px-10 py-3.5 bg-green-600 hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                >
                    Continue to Payment
                </button>
            </div>
        </div>
    </div>
</template>

