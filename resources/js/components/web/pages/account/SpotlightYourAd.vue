<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Dialog, DialogContent } from '@/components/ui/dialog';
import { asset } from '@/lib/utils';

interface SpotlightModalData {
    icon: string;
    title: string;
    description: string;
    price: string;
    buttonText: string;
    cancelText: string;
    buttonLink?: string;
}

interface Props {
    modelValue: boolean;
    data?: SpotlightModalData;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    data: () => ({
        icon: 'assets/web/images/Spot-green.png',
        title: 'Spotlight your ad',
        description: 'Spotlight is an exclusive feature for wallet users. If you would like your ad to appear in the Spotlight Space, please activate your wallet',
        price: 'AED 39.00',
        buttonText: 'Top up Wallet',
        cancelText: 'Cancel',
        buttonLink: '#'
    })
});

const emit = defineEmits(['update:modelValue', 'topup', 'cancel']);

const handleTopUp = () => {
    emit('topup');
    emit('update:modelValue', false);
    const link = props.data?.buttonLink;
    if (link && link !== '#') {
        router.visit(link);
    }
};

const handleCancel = () => {
    emit('cancel');
    emit('update:modelValue', false);
};
</script>

<template>
    <Dialog :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class="w-sm  border-none bg-white rounded-2xl overflow-visible">
            <!-- Floating Megaphone Icon -->
            <img :src="asset(data.icon)" alt="Spotlight" class=" h-12 w-12 mx-auto" />

            <div class="px-6  text-center bg-white ">
                <!-- Title -->
                <h2 class="text-2xlarge font-medium text-light-green mb-3">
                    {{ data.title }}
                </h2>

                <!-- Description -->
                <p class="text-black-light text-small mb-6 text-center px-1">
                    {{ data.description }}
                </p>

                <!-- Price -->
                <p class="text-blue text-large font-medium mb-6">
                    {{ data.price }}
                </p>

                <div class="flex flex-col gap-2">
                    <!-- Top up Wallet Button -->
                    <button @click="handleTopUp"
                        class="w-56 mx-auto text-nsmall py-1.5 bgc-light-purple text-white rounded-sm hover:opacity-90 transition-all mb-3">
                        {{ data.buttonText }}
                    </button>

                    <!-- Cancel Button -->
                    <button @click="handleCancel" class="text-small text-black-light transition-colors">
                        {{ data.cancelText }}
                    </button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
