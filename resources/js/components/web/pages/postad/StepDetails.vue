<script setup lang="ts">
import { computed, watch } from 'vue';

interface CustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[];
    is_required: boolean;
    help_text?: string;
}

interface DetailsData {
    price: string;
    phoneNumber: string;
    website: string;
    condition: string;
    canShip: boolean;
    shippingCost: string;
    attributes: Record<string, any>;
}

interface Props {
    modelValue: DetailsData;
    customFields?: CustomField[];
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    customFields: () => [],
    isCompleted: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: DetailsData];
}>();

const localData = computed({
    get: () => props.modelValue,
    set: (val) => {
        emit('update:modelValue', val);
    },
});

// Helper function to update a single attribute
const updateAttribute = (slug: string, value: any) => {
    const newAttributes = {
        ...localData.value.attributes,
        [slug]: value
    };
    emit('update:modelValue', {
        ...localData.value,
        attributes: newAttributes
    });
};

const conditions = ['New', 'Used', 'For parts or not working'];
</script>

<template>
    <div class="space-y-4">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Details about my offer</h2>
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
        
        <!-- Tip Banner -->
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 mb-4">
            <div class="flex items-start gap-2">
                <svg class="h-5 w-5 text-green-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <p class="text-sm text-green-800">
                    Adding more info increases your ad's views and interest from others.
                </p>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Common Fields -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Price</label>
                <input
                    v-model="localData.price"
                    type="text"
                    placeholder="e.g., PKR 300"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone number</label>
                <input
                    v-model="localData.phoneNumber"
                    type="tel"
                    placeholder="Phone number"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
                <p class="mt-1 text-xs text-blue-600 border border-blue-200 bg-blue-50 rounded p-2">
                    This phone number will be shown on your ad.
                </p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Website</label>
                <input
                    v-model="localData.website"
                    type="url"
                    placeholder="Website"
                    class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                />
            </div>

            <!-- Category-specific Custom Fields -->
            <div v-if="customFields && customFields.length > 0" class="mt-6 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    Additional Details
                </h3>
                <div class="space-y-4">
                    <!-- Category-specific custom fields -->
                    <div
                        v-for="customField in customFields"
                        :key="customField.id"
                    >
                        <label class="block text-sm font-medium text-gray-700">
                            {{ customField.name }}
                            <span v-if="customField.is_required" class="text-red-500">*</span>
                        </label>
                        
                        <!-- Text Input -->
                        <input
                            v-if="customField.type === 'text'"
                            :value="localData.attributes[customField.slug] || ''"
                            @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                            type="text"
                            :placeholder="customField.help_text || customField.name"
                            :required="customField.is_required"
                            class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        />
                        
                        <!-- Number Input -->
                        <input
                            v-else-if="customField.type === 'number'"
                            :value="localData.attributes[customField.slug] || ''"
                            @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                            type="number"
                            :placeholder="customField.help_text || customField.name"
                            :required="customField.is_required"
                            class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        />
                        
                        <!-- Date Input -->
                        <input
                            v-else-if="customField.type === 'date'"
                            :value="localData.attributes[customField.slug] || ''"
                            @input="updateAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                            type="date"
                            :required="customField.is_required"
                            class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        />
                        
                        <!-- Select Dropdown -->
                        <select
                            v-else-if="customField.type === 'select' && customField.options"
                            :value="localData.attributes[customField.slug] || ''"
                            @change="updateAttribute(customField.slug, ($event.target as HTMLSelectElement).value)"
                            :required="customField.is_required"
                            class="mt-1 w-full rounded-md border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        >
                            <option value="">{{ customField.help_text || `Select ${customField.name}` }}</option>
                            <option
                                v-for="option in customField.options"
                                :key="option"
                                :value="option"
                            >
                                {{ option }}
                            </option>
                        </select>
                        
                        <!-- Boolean/Checkbox -->
                        <div v-else-if="customField.type === 'boolean' || customField.type === 'checkbox'" class="mt-2">
                            <input
                                :checked="localData.attributes[customField.slug] === true"
                                @change="updateAttribute(customField.slug, ($event.target as HTMLInputElement).checked ? true : false)"
                                type="checkbox"
                                :id="`customField-${customField.slug}`"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            />
                            <label :for="`customField-${customField.slug}`" class="ml-2 text-sm text-gray-700">
                                {{ customField.help_text || customField.name }}
                            </label>
                        </div>
                        
                        <!-- Help Text -->
                        <p v-if="customField.help_text && customField.type !== 'boolean' && customField.type !== 'checkbox'" class="mt-1 text-xs text-gray-500">
                            {{ customField.help_text }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

