<template>
    <Dialog :open="modelValue" @update:open="$emit('update:modelValue', $event)">

        <DialogContent class=" w-sm p-0 overflow-visible bg-white rounded-2xl ">
            <!-- Top Blue Info Icon -->
            <div class="absolute -top-12 left-1/2 -translate-x-1/2 z-50">
                <svg width="88" height="88" viewBox="0 0 133 133" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="66.5" cy="66.5" r="66.5" fill="#7B7BFF" />
                    <path
                        d="M67 96.75C59.1098 96.75 51.5428 93.6156 45.9636 88.0364C40.3844 82.4572 37.25 74.8902 37.25 67C37.25 59.1098 40.3844 51.5428 45.9636 45.9636C51.5428 40.3844 59.1098 37.25 67 37.25C74.8902 37.25 82.4572 40.3844 88.0364 45.9636C93.6156 51.5428 96.75 59.1098 96.75 67C96.75 74.8902 93.6156 82.4572 88.0364 88.0364C82.4572 93.6156 74.8902 96.75 67 96.75ZM67 101C76.0174 101 84.6654 97.4179 91.0416 91.0416C97.4179 84.6654 101 76.0174 101 67C101 57.9826 97.4179 49.3346 91.0416 42.9584C84.6654 36.5821 76.0174 33 67 33C57.9826 33 49.3346 36.5821 42.9584 42.9584C36.5821 49.3346 33 57.9826 33 67C33 76.0174 36.5821 84.6654 42.9584 91.0416C49.3346 97.4179 57.9826 101 67 101Z"
                        fill="white" />
                    <path
                        d="M70.9523 60.999L61.2198 62.2188L60.8713 63.8338L62.7838 64.1865C64.0333 64.484 64.2798 64.9345 64.0078 66.1798L60.8713 80.9188C60.0468 84.731 61.3175 86.5245 64.3053 86.5245C66.6215 86.5245 69.3118 85.4535 70.5315 83.983L70.9055 82.215C70.0555 82.963 68.8145 83.2605 67.99 83.2605C66.8213 83.2605 66.3963 82.4403 66.698 80.9953L70.9523 60.999ZM71.2498 52.125C71.2498 53.2522 70.802 54.3332 70.005 55.1302C69.208 55.9272 68.127 56.375 66.9998 56.375C65.8726 56.375 64.7916 55.9272 63.9946 55.1302C63.1976 54.3332 62.7498 53.2522 62.7498 52.125C62.7498 50.9978 63.1976 49.9168 63.9946 49.1198C64.7916 48.3228 65.8726 47.875 66.9998 47.875C68.127 47.875 69.208 48.3228 70.005 49.1198C70.802 49.9168 71.2498 50.9978 71.2498 52.125Z"
                        fill="white" />
                </svg>

            </div>


            <div class="pt-16 pb-6 px-6">
                <!-- Press "enter" to send -->
                <div class="py-5  border-b border-gray-lightest flex items-center ">
                    <div class="flex-1">
                        <h3 class="text-normal font-medium text-black-dark leading-tight">Press "enter" to send
                        </h3>
                        <p class="text-xsmall  w-50 text-black-light mt-1 leading-snug">
                            Click the cogs icon to allow the enter key to send messages
                        </p>
                    </div>
                    <button @click="settings.pressEnterToSend = !settings.pressEnterToSend"
                        class="relative inline-flex h-5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner shrink-0"
                        :class="settings.pressEnterToSend ? 'bgc-green' : 'bgc-gray-dark'">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition duration-200"
                            :class="settings.pressEnterToSend ? 'translate-x-3.5' : 'translate-x-0.5'" />
                    </button>

                </div>

                <!-- Unanswered -->
                <div class="py-5 border-b border-gray-lightest flex items-center ">
                    <div class="flex-1">
                        <h3 class="text-normal font-medium text-black-dark leading-tight">Unanswered</h3>
                        <p class="text-xsmall  text-black-light mt-1 leading-snug">
                            Show all unanswered chats
                        </p>
                    </div>
                    <button @click="settings.unanswered = !settings.unanswered"
                        class="relative inline-flex h-5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner shrink-0"
                        :class="settings.unanswered ? 'bgc-green' : 'bgc-gray-dark'">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition duration-200"
                            :class="settings.unanswered ? 'translate-x-3.5' : 'translate-x-0.5'" />
                    </button>

                </div>

                <!-- Links -->
                <div class="py-5 flex flex-col gap-3">
                    <a href="#" class="text-blue text-small ">Photo stream</a>
                    <a href="#" class="text-blue text-small ">Help Centre</a>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

<script setup lang="ts">
import { reactive } from 'vue';
import { Dialog, DialogContent } from '@/components/ui/dialog';

interface Props {

    modelValue: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
}>();


const settings = reactive({
    pressEnterToSend: true,
    unanswered: false,
});

const closeModal = () => {
    emit('update:modelValue', false);
};

</script>

<style scoped>
/* Any additional specific styles if needed */
</style>
