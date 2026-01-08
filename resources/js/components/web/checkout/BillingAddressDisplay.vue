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
    <div class="bg-white rounded border border-gray-lightest overflow-hidden">
        <!-- Header -->
        <div class="bg-premium-column px-4 py-3 flex items-center justify-between border-b border-gray-lightest">
            <h3 class="text-nlarge font-semibold text-black-light">Billing address</h3>
            <button @click="handleChange" class="text-nsmall text-blue-darker hover:underline font-medium">
                Change
            </button>
        </div>

        <!-- Content -->
        <div class="p-4">
            <div v-if="address" class="text-nsmall text-black-light space-y-1">
                <p v-if="address.company" class="font-semibold">{{ address.company }}</p>
                <p v-if="address.firstName || address.lastName" class="font-semibold">
                    {{ address.firstName }} {{ address.lastName }}
                </p>
                <p v-if="address.street">{{ address.street }}</p>
                <p v-if="address.postcode || address.city">
                    {{ address.postcode }} {{ address.city }}
                </p>
                <p v-if="address.emirate">{{ address.emirate }}</p>
            </div>

            <div v-else class="text-nsmall text-gray-500 italic">
                No billing address selected
            </div>
        </div>
    </div>
</template>
