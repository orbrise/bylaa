<template>
    <Dialog :open="modelValue" @update:open="$emit('update:open', $event)">
        <DialogContent class="w-sm p-0 overflow-hidden bg-white rounded-2xl border-none shadow-2xl">
            <!-- Custom Close Button -->
            <button @click="closeModal"
                class="absolute top-3 right-3 z-50 p-1.5 bg-white rounded-full hover:bg-gray-50 transition-colors shadow-sm">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" fill="#FF7D6B" />
                    <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Header Section with Gradient -->
            <div class="relative px-6 pt-6 pb-4 bg-gradient-to-br from-brand-500 to-brand-600">
                <div class="flex items-center gap-2.5 mb-1.5">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-white/20 backdrop-blur-sm">
                        <svg class="w-5 h-5 text-black-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-black-light">Upload Money</h2>
                </div>
                <p class="text-xs text-black-light">Add funds to your wallet by uploading a payment slip</p>
            </div>

            <!-- Form Content -->
            <div class="px-6 py-4">
                <form @submit.prevent="handleSubmit" class="space-y-4">
                    <!-- Amount Input -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Amount <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm font-medium">{{ currency }}</span>
                            </div>
                            <input v-model="amount" type="number" step="0.01" min="0.01" required placeholder="0.00"
                                class="w-full h-10 pl-16 pr-3 rounded-lg border-2 border-gray-200 bg-gray-50 text-base font-semibold text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-brand-500/10 transition-all" />
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Minimum amount: {{ formatCurrency(0.01, displayCurrency) }}</p>
                    </div>

                    <!-- Slip Image Upload -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Payment Slip Image
                        </label>
                        <label class="block cursor-pointer">
                            <div v-if="!imagePreview"
                                class="relative border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-brand-400 hover:bg-brand-50/50 transition-all group">
                                <input type="file" accept="image/*" @change="handleImageSelect" class="hidden" />
                                <div class="flex flex-col items-center">
                                    <div
                                        class="flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 group-hover:bg-brand-100 mb-2 transition-colors">
                                        <svg class="w-6 h-6 text-gray-400 group-hover:text-brand-500 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-medium text-gray-700 mb-0.5">Click to upload or drag and drop
                                    </p>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                            <div v-else class="relative inline-block">
                                <img :src="imagePreview" alt="Slip preview"
                                    class="w-[100px] h-[100px] object-cover rounded-lg border-2 border-gray-200" />
                                <button type="button" @click.stop="clearImage"
                                    class="absolute top-1 right-1 p-1.5 bg-red-500 text-white rounded-full hover:bg-red-600 transition-colors shadow-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                <div class="mt-1.5 text-center">
                                    <span class="text-xs text-gray-600">{{ imageFile?.name }}</span>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Reference Text -->
                    <div>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 mb-2">
                            <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            Reference <span class="text-xs font-normal text-gray-500">(Optional)</span>
                        </label>
                        <textarea v-model="reference" rows="2"
                            placeholder="Add any reference number or note about this payment..."
                            class="w-full rounded-lg border-2 border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-brand-500/10 transition-all resize-none"></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 pt-1">
                        <button type="button" @click="closeModal"
                            class="flex-1 px-4 py-2 text-sm font-semibold text-gray-700 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-50 hover:border-gray-400 transition-all">
                            Cancel
                        </button>
                        <button type="submit" :disabled="isSubmitting || !amount || parseFloat(amount) <= 0"
                            class="flex-1 px-4 py-2 text-sm font-semibold text-green-400 border-2 border-green-400 bg-gradient-to-r from-brand-500 to-brand-600 rounded-lg hover:from-brand-600 hover:to-brand-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all disabled:shadow-none flex items-center justify-center gap-2">
                            <svg v-if="isSubmitting" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="#FF7262" stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="#FF7262"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span>{{ isSubmitting ? 'Submitting...' : 'Submit Request' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </DialogContent>
    </Dialog>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import { formatCurrency } from '@/utils/currencyFormat';

interface Props {
    modelValue: boolean;
    currency?: string;
    isSubmitting?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    currency: '',
    isSubmitting: false,
});

const page = usePage();
const displayCurrency = computed(() =>
    (page.props as { defaultCurrency?: string }).defaultCurrency || props.currency || 'PKR'
);

const emit = defineEmits<{
    'update:open': [value: boolean];
    'submit': [data: { amount: string; slipImage: File | null; referenceText: string }];
}>();

const amount = ref('');
const imageFile = ref<File | null>(null);
const imagePreview = ref<string | null>(null);
const reference = ref('');

const handleImageSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files && target.files[0]) {
        imageFile.value = target.files[0];
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(target.files[0]);
    }
};

const clearImage = () => {
    imageFile.value = null;
    imagePreview.value = null;
};

const closeModal = () => {
    emit('update:open', false);
    resetForm();
};

const resetForm = () => {
    amount.value = '';
    imageFile.value = null;
    imagePreview.value = null;
    reference.value = '';
};

const handleSubmit = () => {
    if (!amount.value || parseFloat(amount.value) <= 0) {
        return;
    }

    emit('submit', {
        amount: amount.value,
        slipImage: imageFile.value,
        referenceText: reference.value,
    });
};

// Reset form when modal closes
watch(() => props.modelValue, (newValue) => {
    if (!newValue) {
        resetForm();
    }
});
</script>
