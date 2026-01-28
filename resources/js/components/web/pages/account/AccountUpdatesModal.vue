<template>
    <Dialog :open="modelValue" @update:open="$emit('update:modelValue', $event)">
        <DialogContent class="w-sm p-0 bg-white rounded-2xl overflow-visible">


            <div class="px-6 pt-10 pb-8 flex flex-col items-center">
                <!-- Avatar Section -->
                <div class="relative">
                    <div class="w-[92px] h-[92px] rounded-full border-4 border-[#EBF4FF] overflow-hidden bg-gray-100">
                        <img :src="asset('web/images/image 26.png')" :alt="userName" class="w-full h-full object-cover">
                    </div>
                    <div class="absolute bottom-0 right-2 bgc-green  rounded-full  flex items-center justify-center">
                        <svg width="22" height="22" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="14" cy="14" r="14" fill="#0BC47D" />
                            <path
                                d="M18.1351 7.00015C17.9825 6.99766 17.8309 7.02582 17.6893 7.08295C17.5477 7.14009 17.419 7.22505 17.3109 7.33279L16.8037 7.85558L20.1478 11.2149L20.6551 10.6926C20.7644 10.5834 20.8512 10.4537 20.9104 10.3109C20.9695 10.1681 21 10.0151 21 9.86052C21 9.70597 20.9695 9.55294 20.9104 9.41017C20.8512 9.26739 20.7644 9.13767 20.6551 9.02842L18.9751 7.34851C18.7519 7.12645 18.4501 7.00129 18.1351 7.00015ZM16.233 8.31549L15.4402 9.07609L18.9274 12.5622L19.736 11.8173L16.233 8.31549ZM14.9325 9.63082L9.44931 15.0651C9.3871 15.0971 9.33236 15.1419 9.28866 15.1965C9.24495 15.2511 9.21327 15.3143 9.19569 15.382L8.02196 19.3599C7.99545 19.4459 7.99289 19.5374 8.01455 19.6246C8.0362 19.7119 8.08125 19.7916 8.14485 19.8552C8.20845 19.9188 8.28819 19.9638 8.37548 19.9855C8.46278 20.0071 8.55432 20.0045 8.64027 19.9781L12.619 18.8052C12.7092 18.7915 12.7939 18.7531 12.8638 18.6945C12.9336 18.6358 12.986 18.559 13.0151 18.4726L18.4202 13.1164L17.6756 12.372L12.1275 17.9341L9.89263 18.5831L9.41684 18.108L10.0986 15.779L15.599 10.2961L14.9325 9.63082ZM16.1372 10.8508L10.5738 16.4286L11.3819 16.6025L11.4929 17.3479L17.0725 11.7854L16.1372 10.8508Z"
                                fill="white" />
                        </svg>

                    </div>
                </div>

                <div class="text-center mt-3 ">
                    <p class="text-normal font-medium text-black-dark ">Welcome back,</p>
                    <p class="text-xxlarge font-semibold text-blue">{{ userName }}</p>
                </div>

                <!-- Updates Section -->
                <div class="mt-4 flex flex-col items-start w-full">
                    <h3 class="text-small  text-blue mb-1">Bylaa Updates</h3>

                    <!-- Slider Box -->
                    <div
                        class="w-full relative border border-orange rounded-sm bg-white px-2 py-1.5 flex items-center gap-1">
                        <transition name="fade" mode="out-in">
                            <div :key="currentSlideIndex" class="flex items-center gap-2 w-full">
                                <div class="w-9 h-9 rounded-full bgc-orange flex items-center justify-center ">
                                    <svg v-if="currentSlideIndex === 0" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12.5037 14.29C12.5767 13.464 13.0903 12.805 13.9113 12.689C14.6303 12.5875 15.7342 12.5 17.4062 12.5C19.0783 12.5 20.1823 12.5875 20.9013 12.689C21.7223 12.805 22.2363 13.464 22.3083 14.29C22.3729 15.0249 22.4056 15.7623 22.4062 16.5C22.4062 18.757 21.2148 20.869 19.2083 21.902C18.5378 22.247 17.8832 22.5 17.4062 22.5C16.9293 22.5 16.2747 22.247 15.6042 21.902C13.5972 20.869 12.4062 18.757 12.4062 16.5C12.4062 15.646 12.4517 14.8835 12.5037 14.29Z"
                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M15.6545 16.8835L17.3015 18.75L19.6545 15.25M10.878 11.4135C11.7881 10.9552 12.553 10.2532 13.0874 9.38556C13.6218 8.51797 13.9047 7.51897 13.9045 6.5C13.9045 3.4625 11.442 1 8.40447 1C5.36697 1 2.90447 3.4625 2.90447 6.5C2.90427 7.51897 3.18714 8.51797 3.72154 9.38556C4.25594 10.2532 5.02086 10.9552 5.93097 11.4135C3.42247 12.2815 1.52197 14.4325 1.02947 17.073C0.870467 17.926 1.36697 18.623 2.22797 18.7345C3.27547 18.87 5.13297 19 8.40447 19C8.94147 19 9.44147 18.9967 9.90447 18.99"
                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>

                                    <svg v-else width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                    </svg>
                                </div>
                                <div class="leading-0">
                                    <p class="text-xsmall    text-black-light">
                                        {{ slides[currentSlideIndex].title }}
                                    </p>
                                    <button class="text-xsmall text-blue ">
                                        {{ slides[currentSlideIndex].actionText }}
                                    </button>
                                </div>
                            </div>
                        </transition>
                    </div>

                    <!-- Dots -->
                    <div class="flex justify-center gap-2 w-full mt-4">
                        <button v-for="(_, index) in slides" :key="index" @click="currentSlideIndex = index"
                            class="w-[7px] h-[7px] rounded-full transition-all duration-300"
                            :class="currentSlideIndex === index ? 'bg-[#3B82F6] scale-110' : 'bg-[#D1D5DB]'"></button>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="mt-4 flex items-start gap-1 w-full px-1">
                    <div class="text-blue mt-0.5 flex items-center justify-center">
                        <svg width="12" height="12" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.0005 0C8.85715 0 10.6378 0.737551 11.9506 2.0504C13.2634 3.36325 14.001 5.14385 14.001 7.0005C14.001 8.85715 13.2634 10.6378 11.9506 11.9506C10.6378 13.2634 8.85715 14.001 7.0005 14.001C5.14385 14.001 3.36325 13.2634 2.0504 11.9506C0.73755 10.6378 0 8.85715 0 7.0005C0 5.14385 0.73755 3.36325 2.0504 2.0504C3.36325 0.737551 5.14385 0 7.0005 0ZM8.0505 4.298C8.5705 4.298 8.9925 3.937 8.9925 3.402C8.9925 2.867 8.5695 2.506 8.0505 2.506C7.5305 2.506 7.1105 2.867 7.1105 3.402C7.1105 3.937 7.5305 4.298 8.0505 4.298ZM8.2335 9.925C8.2335 9.818 8.2705 9.54 8.2495 9.382L7.4275 10.328C7.2575 10.507 7.0445 10.631 6.9445 10.598C6.89913 10.5813 6.86121 10.549 6.83756 10.5068C6.81391 10.4646 6.80609 10.4154 6.8155 10.368L8.1855 6.04C8.2975 5.491 7.9895 4.99 7.3365 4.926C6.6475 4.926 5.6335 5.625 5.0165 6.512C5.0165 6.618 4.9965 6.882 5.0175 7.04L5.8385 6.093C6.0085 5.916 6.2065 5.791 6.3065 5.825C6.35577 5.84268 6.39614 5.87898 6.41895 5.92609C6.44176 5.97321 6.44519 6.02739 6.4285 6.077L5.0705 10.384C4.9135 10.888 5.2105 11.382 5.9305 11.494C6.9905 11.494 7.6165 10.812 8.2345 9.925H8.2335Z"
                                fill="#237CCA" />
                        </svg>
                    </div>
                    <p class="text-xxsmall text-black-light leading-snug">
                        You can access your updates under "My Bylaa" anytime.
                    </p>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { Dialog, DialogContent } from '@/components/ui/dialog';

interface Props {
    modelValue: boolean;
}

defineProps<Props>();


const emit = defineEmits<{
    'update:modelValue': [value: boolean];
}>();

const page = usePage();
const userName = computed(() => (page.props.auth as any)?.user?.name || 'Omer Khalid');
const userAvatar = computed(() => (page.props.auth as any)?.user?.profile_photo_url || 'https://ui-avatars.com/api/?name=Omer+Khalid&color=7F9CF5&background=EBF4FF');

const currentSlideIndex = ref(0);
const slides = [
    {
        title: 'Make your account even more secure!',
        actionText: 'Set up two-factor authentication now.'
    },
    {
        title: 'Verify your phone number',
        actionText: 'Get a blue checkmark on your ads.'
    },
    {
        title: 'New review posted!',
        actionText: 'Check what users are saying about you.'
    },
    {
        title: 'Boost your visibility',
        actionText: 'Check out our new promotion packages.'
    },
    {
        title: 'Keep your account healthy',
        actionText: 'Update your contact information.'
    }
];

let autoplayInterval: any = null;

const startAutoplay = () => {
    autoplayInterval = setInterval(() => {
        currentSlideIndex.value = (currentSlideIndex.value + 1) % slides.length;
    }, 5000);
};

onMounted(() => {
    startAutoplay();
});

onUnmounted(() => {
    if (autoplayInterval) clearInterval(autoplayInterval);
});

const closeModal = () => {
    emit('update:modelValue', false);
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
