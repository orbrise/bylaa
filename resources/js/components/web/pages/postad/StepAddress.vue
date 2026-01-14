<script setup lang="ts">
import { computed } from 'vue';

interface AddressData {
    address: string;
    city: string;
    postalCode: string;
}

interface Props {
    modelValue: AddressData;
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: AddressData];
}>();

// Helper functions to update individual fields
const updateField = (field: keyof AddressData, value: string) => {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value
    });
};

const localData = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
});
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Address</h2>
            <svg
                v-if="isCompleted"
                class="h-5 w-5 text-green-600"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path
                    fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"
                />
            </svg>
        </div>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Postal address</label>
                <input
                    :value="localData.address"
                    @input="updateField('address', ($event.target as HTMLInputElement).value)"
                    type="text"
                    placeholder="e.g., 56989, Boma, street 1"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">City</label>
                <input
                    :value="localData.city"
                    @input="updateField('city', ($event.target as HTMLInputElement).value)"
                    type="text"
                    placeholder="Enter city"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Postal Code</label>
                <input
                    :value="localData.postalCode"
                    @input="updateField('postalCode', ($event.target as HTMLInputElement).value)"
                    type="text"
                    placeholder="Enter postal code"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
            </div>
            <p class="text-sm text-gray-500">
                Please ensure the city is correct. You cannot change it later, even with a Premium Feature.
            </p>
        </div>
    </div>
</template>

