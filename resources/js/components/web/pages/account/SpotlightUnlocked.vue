<script setup lang="ts">
import { Dialog, DialogContent } from '@/components/ui/dialog';
import { asset } from '@/lib/utils';

interface SpotlightUnlockedData {
    icon: string;
    title: string;
    subtitle: string;
    description1: string;
    description2: string;
    laptopImage: string;
    buttonText: string;
    buttonLink?: string;
}

interface Props {
    modelValue: boolean;
    data?: SpotlightUnlockedData;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    data: () => ({
        icon: 'assets/web/images/Spot-green.png',
        title: 'Spotlight unlocked!',
        subtitle: 'Enjoy Spotlight without a Tap Ad',
        description1: 'Now your ads are ready for Spotlight. Giving you maximum exposure!',
        description2: 'Put your ad in the highest position possible for up to 24 hours',
        laptopImage: 'assets/web/images/Laptop-img.png',
        buttonText: 'Get Spotlight »',
        buttonLink: '#'
    })
});

const emit = defineEmits(['update:modelValue', 'getSpotlight']);

const handleGetSpotlight = () => {
    emit('getSpotlight');
    if (props.data?.buttonLink) {
        window.location.href = props.data.buttonLink;
    }
};

const handleClose = () => {
    emit('update:modelValue', false);
};
</script>

<template>
    <Dialog :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class="w-full max-w-sm md:max-w-md lg:w-3xl border-none bg-white rounded-2xl overflow-visible">
            <div class="flex flex-col lg:flex-row justify-center gap-4 lg:gap-4">
                <!-- Left Side - Laptop Image -->
                <div class="flex justify-center lg:justify-start">
                    <img :src="asset(data.laptopImage)" alt="Laptop" class="h-auto w-full max-w-xs lg:h-100vh" />
                </div>

                <!-- Right Side - Content -->
                <div class=" pt-4 pb-2  flex flex-col px-4 lg:px-0">
                    <!-- Icon and Title -->
                    <div class="flex items-center justify-center gap-2 mb-3">
                        <img :src="asset(data.icon)" alt="Spotlight" class="h-6 w-6 lg:h-7 lg:w-7" />
                        <h2 class="text-2xlarge lg:text-3xlarge text-light-green">
                            {{ data.title }}
                        </h2>
                    </div>

                    <!-- Subtitle -->
                    <p class="text-black-light text-center lg:pl-9 text-normal lg:text-nlarge font-medium mb-4 lg:mb-6">
                        {{ data.subtitle }}
                    </p>

                    <!-- Description 1 -->
                    <p
                        class="text-black-light text-center lg:text-left lg:pl-12 lg:w-80 mx-auto text-small mb-4 lg:mb-4">
                        {{ data.description1 }}
                    </p>

                    <!-- Description 2 -->
                    <p class="text-black-light text-center lg:text-left lg:pl-12 lg:w-80 mx-auto text-small mb-6">
                        {{ data.description2 }}
                    </p>

                    <!-- Get Spotlight Button -->
                    <button @click="handleGetSpotlight"
                        class="w-56 lg:w-64 mx-auto lg:ml-12 text-nsmall py-1.5 bgc-light-purple text-white rounded-sm hover:opacity-90 transition-all mt-auto">
                        {{ data.buttonText }}
                    </button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
