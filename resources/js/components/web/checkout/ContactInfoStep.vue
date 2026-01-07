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
}

const props = withDefaults(defineProps<Props>(), {
    formData: () => ({}),
    emirates: () => [],
    countries: () => [],
    errors: () => ({}),
});

const emit = defineEmits<{
    (e: 'update:formData', value: Record<string, any>): void;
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

const updateField = (field: string, value: string) => {
    form.value[field as keyof typeof form.value] = value;
    emit('update:formData', { ...form.value });
};

const handleNext = () => {
    emit('next');
};

const canProceed = computed(() => {
    return form.value.firstName && form.value.lastName && form.value.street && form.value.postcode && form.value.city;
});
</script>

<template>
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-md border border-gray-200 p-6 md:p-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Contact & Address Information</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Company Name -->
                <div>
                    <Label for="companyName" class="text-sm font-medium text-gray-700 mb-2 block">
                        Company name
                    </Label>
                    <Input
                        id="companyName"
                        v-model="form.companyName"
                        @update:model-value="updateField('companyName', $event)"
                        type="text"
                        class="w-full"
                        placeholder="Enter company name"
                    />
                    <InputError :message="errors?.companyName" />
                </div>

                <!-- Last Name -->
                <div>
                    <Label for="lastName" class="text-sm font-medium text-gray-700 mb-2 block">
                        Last name<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input
                        id="lastName"
                        v-model="form.lastName"
                        @update:model-value="updateField('lastName', $event)"
                        type="text"
                        required
                        class="w-full"
                        placeholder="Enter last name"
                    />
                    <InputError :message="errors?.lastName" />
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

                <!-- Emirate -->
                <div>
                    <Label for="emirate" class="text-sm font-medium text-gray-700 mb-2 block">
                        Emirate
                    </Label>
                    <select
                        id="emirate"
                        v-model="form.emirate"
                        @change="updateField('emirate', ($event.target as HTMLSelectElement).value)"
                        class="w-full h-9 rounded-md border border-gray-300 bg-white px-3 py-1 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-blue-500 focus-visible:ring-blue-500/50 focus-visible:ring-[3px] appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2212%22%20height%3D%2212%22%20viewBox%3D%220%200%2012%2012%22%20fill%3D%22none%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M2%204L6%208L10%204%22%20stroke%3D%22%23374151%22%20stroke-width%3D%221.5%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22/%3E%3C/svg%3E')] bg-[length:12px_12px] bg-[right_12px_center] bg-no-repeat pr-10"
                    >
                        <option value="">Please select</option>
                        <option v-for="emirate in emirates" :key="emirate.id" :value="emirate.name">
                            {{ emirate.name }}
                        </option>
                    </select>
                    <InputError :message="errors?.emirate" />
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- First Name -->
                <div>
                    <Label for="firstName" class="text-sm font-medium text-gray-700 mb-2 block">
                        First name<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input
                        id="firstName"
                        v-model="form.firstName"
                        @update:model-value="updateField('firstName', $event)"
                        type="text"
                        required
                        class="w-full"
                        placeholder="Enter first name"
                    />
                    <InputError :message="errors?.firstName" />
                </div>

                <!-- Street, house number -->
                <div>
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

                <!-- Country -->
                <div>
                    <Label for="country" class="text-sm font-medium text-gray-700 mb-2 block">
                        Country
                    </Label>
                    <select
                        id="country"
                        v-model="form.country"
                        @change="updateField('country', ($event.target as HTMLSelectElement).value)"
                        class="w-full h-9 rounded-md border border-gray-300 bg-white px-3 py-1 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:border-blue-500 focus-visible:ring-blue-500/50 focus-visible:ring-[3px] appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2212%22%20height%3D%2212%22%20viewBox%3D%220%200%2012%2012%22%20fill%3D%22none%22%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%3E%3Cpath%20d%3D%22M2%204L6%208L10%204%22%20stroke%3D%22%23374151%22%20stroke-width%3D%221.5%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22/%3E%3C/svg%3E')] bg-[length:12px_12px] bg-[right_12px_center] bg-no-repeat pr-10"
                    >
                        <option v-for="country in countries" :key="country.id" :value="country.name">
                            {{ country.name }}
                        </option>
                    </select>
                    <InputError :message="errors?.country" />
                </div>
            </div>
        </div>

        <!-- Next Button -->
        <div class="mt-8 flex justify-center">
            <button
                @click="handleNext"
                :disabled="!canProceed"
                class="px-10 py-3.5 bg-green-600 hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
            >
                Select payment method
            </button>
        </div>
    </div>
</template>

