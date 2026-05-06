<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils'


const { route } = useRoute();

const props = withDefaults(
    defineProps<{
        houseImagePath?: string;
    }>(),
    {
        houseImagePath: 'assets/web/images/House.png',
    }
);
</script>

<template>
    <section class=" mt-6 bgc-main ">
        <div class="container mx-auto  ">
            <div class="bg-linear-to-r from-[#e0eff5] to-[#f3e5e1] rounded-lg px-2">
                <div class="flex flex-col lg:flex-row items-center gap-4  lg:gap-8 lg:pb-0 pb-3">
                    <!-- Left Side - House Image -->
                    <div class=" lg:w-auto flex justify-center lg:justify-start" v-if="props.houseImagePath">
                        <img
                            :src="asset(props.houseImagePath)"
                            alt="Modern house"
                            width="512"
                            height="320"
                            sizes="(min-width: 1024px) 32rem, (min-width: 768px) 28rem, (min-width: 640px) 24rem, 20rem"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            class="w-full max-w-xs sm:max-w-sm md:max-w-md lg:max-w-lg h-auto object-cover rounded-lg"
                        />
                    </div>
                    <div class="w-full lg:w-auto flex justify-center lg:justify-start" v-else>
                        <!-- Placeholder for image - will be replaced when image path is provided -->
                        <div class="w-full max-w-xs sm:max-w-sm md:max-w-md lg:max-w-lg h-48 sm:h-56 md:h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="  text-sm sm:text-base text-gray-400">House image will appear here</span>
                        </div>
                    </div>

                    <!-- Center - Text Content -->
                    <div class="flex-1 flex flex-col justify-center items-center   ">
                        <h2 class=" text-normal lg:text-nlarge  xxl:text-xlarge font-medium  tracking-wider   text-bgc-nav text-center px-2">
                            Looking to sell or rent your home?
                        </h2>
                        <p class=" text-nsmall lg:text-normal xxl:text-large pt-1.5  text-bgc-nav text-center px-2">
                            Reach more buyers or renters
                        </p>
                    </div>

                    <!-- Right Side - Button -->
                    <div class="w-64 md:w-auto lg:w-auto flex  justify-center lg:justify-end">
                        <Link
                            :href="route('post')"
                            class="inline-flex items-center justify-center rounded-md gap-2 w-full lg:w-auto lg:mr-6 sm:w-auto px-4 py-2.5 sm:py-3 bg-white border border-gray-300    font-medium hover:bg-gray-50 transition-colors"
                        >
                            <span class=" text-small xxl:text-normal font-medium text-bgc-nav">Get Started Now</span>
                            <svg
                                class="h-4 w-4 sm:h-5 sm:w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

