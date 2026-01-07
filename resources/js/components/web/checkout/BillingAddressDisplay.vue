<script setup lang="ts">
interface AddressInfo {
    company?: string;
    firstName?: string;
    lastName?: string;
    street?: string;
    postcode?: string;
    city?: string;
    emirate?: string;
    country?: string;
}

interface Props {
    address?: AddressInfo;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    (e: 'change'): void;
}>();

const handleChange = () => {
    emit('change');
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Billing address</h3>
            <button
                @click="handleChange"
                class="text-sm text-blue-600 hover:text-blue-700 font-medium"
            >
                Change
            </button>
        </div>

        <div v-if="address" class="text-sm text-gray-700 space-y-1">
            <p v-if="address.company" class="font-medium">{{ address.company }}</p>
            <p v-if="address.firstName || address.lastName">
                {{ address.firstName }} {{ address.lastName }}
            </p>
            <p v-if="address.street">{{ address.street }}</p>
            <p v-if="address.postcode || address.city">
                {{ address.postcode }} {{ address.city }}
            </p>
            <p v-if="address.emirate">{{ address.emirate }}</p>
        </div>

        <div v-else class="text-sm text-gray-500">
            No billing address selected
        </div>
    </div>
</template>

