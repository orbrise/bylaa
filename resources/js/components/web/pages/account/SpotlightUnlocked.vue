<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Dialog, DialogContent } from '@/components/ui/dialog';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const { route } = useRoute();

interface SpotlightUnlockedData {
    icon: string;
    title: string;
    subtitle: string;
    description1: string;
    description2: string;
    laptopImage: string;
    buttonText: string;
}

interface Props {
    modelValue: boolean;
    data?: SpotlightUnlockedData;
}

withDefaults(defineProps<Props>(), {
    modelValue: false,
    data: () => ({
        icon: 'assets/web/images/Spot-green.png',
        title: 'Spotlight unlocked!',
        subtitle: 'Enjoy Spotlight without a Tap Ad',
        description1: 'Now your ads are ready for Spotlight. Giving you maximum exposure!',
        description2: 'Put your ad in the highest position possible for up to 24 hours',
        laptopImage: 'assets/web/images/Laptop-img.png',
        buttonText: 'Get Spotlight »',
    })
});

const emit = defineEmits(['update:modelValue', 'getSpotlight']);

const navigating = ref(false);

const handleGetSpotlight = () => {
    if (navigating.value) return;
    navigating.value = true;
    emit('getSpotlight');
    emit('update:modelValue', false);
    router.visit(route('my-account.my-ads'), {
        onFinish: () => {
            navigating.value = false;
        },
    });
};
</script>

<template>
    <Dialog :open="modelValue" @update:open="(val) => emit('update:modelValue', val)">
        <DialogContent class="w-full max-w-sm md:max-w-md lg:w-3xl border-none bg-white rounded-2xl overflow-visible">
            <div class="flex flex-col lg:flex-row justify-center gap-6 ">
                <!-- Left Side - Laptop Image -->
                <div class="flex justify-center lg:justify-start">
                    <img :src="asset(data.laptopImage)" alt="Laptop" class="  " />
                </div>

                <!-- Right Side - Content -->
                <div class=" py-5 flex flex-col px-4 lg:px-0">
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
                    <button
                        type="button"
                        :disabled="navigating"
                        class="w-56 lg:w-64 mx-auto lg:ml-12 flex items-center justify-center gap-2 text-nsmall py-1.5 bgc-light-purple text-white rounded-sm hover:opacity-90 transition-all mt-auto disabled:cursor-not-allowed disabled:opacity-80"
                        @click="handleGetSpotlight"
                    >
                        <ButtonLoader v-if="navigating" class="shrink-0" style="transform: scale(0.65)" />
                        <span>{{ data.buttonText }}</span>
                    </button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>
