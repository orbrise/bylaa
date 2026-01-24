<template>
    <Dialog :open="modelValue" @update:open="$emit('update:open', $event)">
        <DialogContent class="w-full max-w-2xl p-0 overflow-hidden bg-white rounded-2xl border-none shadow-2xl">
            <!-- Custom Close Button -->
            <button @click="closeModal"
                class="absolute top-3 right-3 z-50 p-2 bg-white rounded-full hover:bg-gray-50 transition-colors shadow-lg">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="12" cy="12" r="11" fill="#FF7D6B" />
                    <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>

            <!-- Image Container -->
            <div class="p-4">
                <div class="relative w-full flex items-center justify-center bg-gray-100 rounded-lg overflow-hidden">
                    <img 
                        v-if="imageUrl" 
                        :src="imageUrl" 
                        alt="Payment slip" 
                        class="max-w-full max-h-[70vh] object-contain"
                    />
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

<script setup lang="ts">
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';

interface Props {
    modelValue: boolean;
    imageUrl: string | null;
}

defineProps<Props>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const closeModal = () => {
    emit('update:open', false);
};
</script>

