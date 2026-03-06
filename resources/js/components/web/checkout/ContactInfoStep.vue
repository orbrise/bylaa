<script setup lang="ts">
import { ref, computed } from 'vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/default/InputError.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import CustomSelect from '@/components/web/general/CustomSelect.vue';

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
    return form.value.firstName && form.value.lastName && form.value.street && form.value.city;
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
    <div class="md:max-w-[65%] mx-auto bg-white mt-3">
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
                        class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark" placeholder="" />
                    <InputError :message="errors?.companyName" />
                </div>

                <!-- Last Name -->
                <div>
                    <Label for="lastName" class="text-sm  text-black-dark mb-1 block">
                        Last name<span class="text-red-500 ml-1">*</span>
                    </Label>
                    <Input id="lastName" v-model="form.lastName" @update:model-value="updateField('lastName', $event)"
                        type="text" required class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark"
                        placeholder="" />
                    <InputError :message="errors?.lastName" />
                </div>

                <!-- Postcode -->
                <div>
                    <Label for="postcode" class="text-sm  text-black-dark mb-1 block">
                        Postcode
                    </Label>
                    <Input id="postcode" v-model="form.postcode" @update:model-value="updateField('postcode', $event)"
                        type="text" class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark "
                        placeholder="" />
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
                    <Input id="city" v-model="form.city" @update:model-value="updateField('city', $event)" type="text"
                        required class="w-full indent-1 rounded-sm  border-gray-normal text-black-dark " placeholder="" />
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
        <div class="mt-9 flex justify-center pb-10 md:pb-0 ">
            <button @click="handleNext" :disabled="!canProceed || loading"
                class="px-10 py-2 text-white rounded-md transition-all focus:outline-none focus:ring-1 focus:ring-green-500 focus:ring-offset-2 flex items-center justify-center min-w-[200px] gap-2"
                :class="[
                    (canProceed || loading) ? ' w-full md:w-auto  bg-[#FF7262] md:bg-[#0BC47D]' : 'bg-gray-300',
                    { 'cursor-not-allowed opacity-80': !canProceed || loading }
                ]">
                <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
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
