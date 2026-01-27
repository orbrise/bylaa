<script setup lang="ts">
import { ref } from 'vue'
import FloatingActionButtons from '../ad/FloatingActionButtons.vue';

const activeIndex = ref<number | null>(0)

const faqs = ref([
    {
        question: 'Which account type suits me best?',
        answer: `
      <ul class="list-disc pl-5 space-y-2 text-xsmall text-gray-lighter">
        <li>
          Here is a summary of the different types of accounts available to help you pick what’s right for you:
        </li>
        <li>
          Free plan: Great if you’re just getting started. Explore basic features such as posting ads, contacting other users and saving your favourite ads for later.
        </li>
        <li>
          Premium: Ideal if you want to attract attention and make more connections faster. You can:
        </li>
        <li>Turn on instant notifications to be the first to know of new postings in your area that match your search preferences.</li>
        <li>Unlock your followers list so you can see who’s interested in your ads and profile.</li>
        <li>Keep access to all of your chat history in the Messaging Centre.</li>
        <li>All of this and more is available with a Premium Account!</li>
      </ul>
    `
    },
    {
        question: "What's the difference between a premium account and a premium ad?",
        answer: `
      <p class="text-xsmall text-gray-lighter">
        A Premium Account gives you ongoing benefits across the platform,
        while a Premium Ad boosts a single listing for more visibility.
      </p>
    `
    }
])

const toggle = (index: number) => {
    activeIndex.value = activeIndex.value === index ? null : index
}

interface ComparisonFeature {
    name: string;
    free: boolean | string;
    premium: boolean | string;
}

interface Props {
    comparisonFeatures: ComparisonFeature[];
    currentPrice: number;
    defaultCurrency?: string;
}

const props = withDefaults(defineProps<Props>(), {
    defaultCurrency: 'AED',
});

// Helper to get icon path based on feature name
const getFeatureIcon = (featureName: string) => {
    const name = featureName.toLowerCase();
    if (name.includes('notification')) {
        // Bell icon
        return "M10.9216 23.8001C11.1323 24.1649 11.4352 24.4679 11.8001 24.6785C12.1649 24.8891 12.5787 25 13 25C13.4213 25 13.8351 24.8891 14.1999 24.6785C14.5648 24.4679 14.8677 24.1649 15.0784 23.8001M25 8.20003C25 5.44002 24.04 3.04001 22.6 1M3.4 1C1.96 3.04001 1 5.44002 1 8.20003M2.5144 16.9913C2.35764 17.1631 2.25418 17.3768 2.21663 17.6063C2.17907 17.8358 2.20902 18.0713 2.30285 18.2842C2.39667 18.497 2.55032 18.6779 2.74511 18.805C2.93989 18.9322 3.16741 18.9999 3.4 19.0001H22.6C22.8326 19.0002 23.0601 18.9327 23.255 18.8058C23.4499 18.6789 23.6038 18.4982 23.6979 18.2855C23.7919 18.0728 23.8222 17.8374 23.7849 17.6078C23.7477 17.3783 23.6445 17.1645 23.488 16.9925C21.892 15.3473 20.2 13.5989 20.2 8.20003C20.2 6.29046 19.4414 4.45911 18.0912 3.10884C16.7409 1.75857 14.9096 1 13 1C11.0904 1 9.25909 1.75857 7.90883 3.10884C6.55857 4.45911 5.8 6.29046 5.8 8.20003C5.8 13.5989 4.1068 15.3473 2.5144 16.9913Z";
    } else if (name.includes('respond to reviews') || name.includes('new chats')) {
        // Chat bubbles
        return "M9.4 13.6343H13.6M9.4 7.31715H13.6M11.5 5.21143V9.42287M22 15.74C22 16.2985 21.7787 16.8341 21.3849 17.229C20.9911 17.6239 20.457 17.8457 19.9 17.8457H6.0694C5.51249 17.8459 4.97843 18.0678 4.5847 18.4627L2.2726 20.7811C2.16834 20.8856 2.03551 20.9568 1.89091 20.9856C1.74631 21.0145 1.59643 20.9997 1.46022 20.9431C1.32401 20.8865 1.20759 20.7907 1.12567 20.6678C1.04375 20.5449 1.00002 20.4004 1 20.2526V3.10572C1 2.54725 1.22125 2.01165 1.61508 1.61675C2.0089 1.22185 2.54305 1 3.1 1H19.9C20.457 1 20.9911 1.22185 21.3849 1.61675C21.7787 2.01165 22 2.54725 22 3.10572V15.74Z";
    } else if (name.includes('follow you')) {
        // User with check/plus
        return "M8.53846 13.9231H6.38462C4.95653 13.9231 3.58693 14.4904 2.57712 15.5002C1.56731 16.51 1 17.8796 1 19.3077V20.3846H8.59231M15 5.84615C15 7.13143 14.4894 8.36407 13.5806 9.2729C12.6718 10.1817 11.4391 10.6923 10.1538 10.6923C8.86857 10.6923 7.63593 10.1817 6.7271 9.2729C5.81827 8.36407 5.30769 7.13143 5.30769 5.84615C5.30769 4.56087 5.81827 3.32824 6.7271 2.41941C7.63593 1.51058 8.86857 1 10.1538 1C11.4391 1 12.6718 1.51058 13.5806 2.41941C14.4894 3.32824 15 4.56087 15 5.84615Z M20.3855 13.3848H13.924L12.3086 16.6155L17.1547 22.0002L22.0009 16.6155L20.3855 13.3848Z";
    } else if (name.includes('online now')) {
        // User outline or Eye
        return "M1 22.7895V20.3684C1 19.0842 1.52678 17.8526 2.46447 16.9445C3.40215 16.0365 4.67392 15.5263 6 15.5263H7.875M18.75 21.8211L21 24M3.5 5.84211C3.5 7.12631 4.02678 8.35792 4.96447 9.26599C5.90215 10.1741 7.17392 10.6842 8.5 10.6842C9.82608 10.6842 11.0979 10.1741 12.0355 9.26599C12.9732 8.35792 13.5 7.12631 13.5 5.84211C13.5 4.5579 12.9732 3.32629 12.0355 2.41822C11.0979 1.51015 9.82608 1 8.5 1C7.17392 1 5.90215 1.51015 4.96447 2.41822C4.02678 3.32629 3.5 4.5579 3.5 5.84211ZM12.25 19.1579C12.25 20.121 12.6451 21.0448 13.3483 21.7258C14.0516 22.4069 15.0054 22.7895 16 22.7895C16.9946 22.7895 17.9484 22.4069 18.6517 21.7258C19.3549 21.0448 19.75 20.121 19.75 19.1579C19.75 18.1947 19.3549 17.271 18.6517 16.59C17.9484 15.9089 16.9946 15.5263 16 15.5263C15.0054 15.5263 14.0516 15.9089 13.3483 16.59C12.6451 17.271 12.25 18.1947 12.25 19.1579Z";
    } else if (name.includes('verify')) {
        // ID Card / Shield
        return "M20.5 17.4C21.0523 17.4 21.5 16.9523 21.5 16.4V2C21.5 1.44772 21.0523 1 20.5 1H2C1.44772 1 1 1.44772 1 2V16.4C1 16.9523 1.44772 17.4 2 17.4H20.5Z M5.10156 7.15078H7.66406M5.10156 11.2508H7.66406M11.7641 12.7883C11.7641 11.9727 12.088 11.1906 12.6647 10.6139C13.2414 10.0373 14.0235 9.71328 14.8391 9.71328M14.8391 9.71328C15.6546 9.71328 16.4367 10.0373 17.0134 10.6139C17.5901 11.1906 17.9141 11.9727 17.9141 12.7883M14.8391 9.71328C15.3828 9.71328 15.9042 9.4973 16.2886 9.11285C16.6731 8.7284 16.8891 8.20698 16.8891 7.66328C16.8891 7.11959 16.6731 6.59816 16.2886 6.21371C15.9042 5.82926 15.3828 5.61328 14.8391 5.61328C14.2954 5.61328 13.7739 5.82926 13.3895 6.21371C13.005 6.59816 12.7891 7.11959 12.7891 7.66328C12.7891 8.20698 13.005 8.7284 13.3895 9.11285C13.7739 9.4973 14.2954 9.71328 14.8391 9.71328Z"; // Check circle for verification
    } else if (name.includes('premium account label')) {
        // Medal/Badge
        return "M6.38438 13.3714L7.36875 10.1143L4.78125 8H7.9875L9 4.8L10.0125 8H13.2188L10.6031 10.1143L11.5875 13.3714L9 11.3429L6.38438 13.3714ZM2.25 24V15.1714C1.5375 14.3714 0.984375 13.4571 0.590625 12.4286C0.196875 11.4 0 10.3048 0 9.14286C0 6.59048 0.871875 4.42857 2.61562 2.65714C4.35937 0.885714 6.4875 0 9 0C11.5125 0 13.6406 0.885714 15.3844 2.65714C17.1281 4.42857 18 6.59048 18 9.14286C18 10.3048 17.8031 11.4 17.4094 12.4286C17.0156 13.4571 16.4625 14.3714 15.75 15.1714V24L9 21.7143L2.25 24ZM9 16C10.875 16 12.4688 15.3333 13.7812 14C15.0938 12.6667 15.75 11.0476 15.75 9.14286C15.75 7.2381 15.0938 5.61905 13.7812 4.28571C12.4688 2.95238 10.875 2.28571 9 2.28571C7.125 2.28571 5.53125 2.95238 4.21875 4.28571C2.90625 5.61905 2.25 7.2381 2.25 9.14286C2.25 11.0476 2.90625 12.6667 4.21875 14C5.53125 15.3333 7.125 16 9 16ZM4.5 20.6L9 19.4286L13.5 20.6V17.0571C12.8438 17.4381 12.1358 17.7383 11.376 17.9577C10.6163 18.1771 9.82425 18.2865 9 18.2857C8.17575 18.285 7.38338 18.1752 6.62288 17.9566C5.86238 17.7379 5.15475 17.4385 4.5 17.0583V20.6Z";
    } else if (name.includes('disappearing')) {
        // Image/Camera
        return "M11.7143 18.7944H17.9078C17.7788 19.2735 17.5576 19.6604 17.2442 19.9552C16.9309 20.2501 16.5253 20.4343 16.0276 20.508L3.97235 21.9729C3.36405 22.065 2.81548 21.9224 2.32664 21.545C1.83779 21.1677 1.55687 20.6746 1.48387 20.0658L0.0184332 7.98763C-0.0552995 7.37957 0.092166 6.83601 0.46083 6.35693C0.829493 5.87786 1.31797 5.60147 1.92627 5.52777L3.19816 5.36194V7.57304L2.20276 7.71124L3.69585 19.7894L11.7143 18.7944ZM7.62212 16.5833C7.01382 16.5833 6.49327 16.367 6.06046 15.9343C5.62765 15.5017 5.41088 14.981 5.41014 14.3722V2.21111C5.41014 1.60305 5.62691 1.08271 6.06046 0.650066C6.49401 0.217426 7.01456 0.000737036 7.62212 0H19.788C20.3963 0 20.9172 0.216689 21.3508 0.650066C21.7843 1.08344 22.0007 1.60379 22 2.21111V14.3722C22 14.9803 21.7836 15.501 21.3508 15.9343C20.918 16.3677 20.397 16.584 19.788 16.5833H7.62212ZM7.62212 14.3722H19.788V2.21111H7.62212V14.3722ZM13.7327 13.2666C14.9862 13.2666 16.0509 12.8336 16.9268 11.9676C17.8028 11.1016 18.2864 10.0605 18.3779 8.84443C17.1244 8.84443 16.0509 9.27744 15.1572 10.1435C14.2636 11.0095 13.7888 12.0505 13.7327 13.2666ZM13.7327 13.2666C13.6774 12.0505 13.2029 11.0095 12.3093 10.1435C11.4157 9.27744 10.3417 8.84443 9.08756 8.84443C9.17972 10.0605 9.66378 11.1016 10.5397 11.9676C11.4157 12.8336 12.48 13.2666 13.7327 13.2666ZM13.7327 9.94998C14.0461 9.94998 14.3089 9.84385 14.5213 9.63159C14.7336 9.41932 14.8394 9.15693 14.8387 8.84443V8.56804L15.1152 8.6786C15.3917 8.78915 15.673 8.81679 15.9591 8.76151C16.2452 8.70624 16.4616 8.54962 16.6083 8.29165C16.7742 8.01527 16.8295 7.72045 16.7742 7.40721C16.7189 7.09397 16.5346 6.87286 16.2212 6.74388L15.9447 6.63332L16.2212 6.52277C16.5346 6.39379 16.7145 6.16789 16.7609 5.84506C16.8074 5.52224 16.7565 5.23222 16.6083 4.97499C16.4424 4.6986 16.2212 4.53756 15.9447 4.49187C15.6682 4.44617 15.3917 4.47823 15.1152 4.58805L14.8387 4.6986V4.42222C14.8387 4.10898 14.7325 3.84659 14.5202 3.63506C14.3078 3.42353 14.0457 3.3174 13.7338 3.31666C13.4219 3.31592 13.1594 3.42206 12.9464 3.63506C12.7333 3.84806 12.6271 4.11045 12.6278 4.42222V4.6986L12.3513 4.58805C12.0748 4.47749 11.7983 4.44506 11.5218 4.49076C11.2453 4.53646 11.0241 4.69787 10.8582 4.97499C10.7108 5.23295 10.6603 5.52335 10.7067 5.84617C10.7532 6.16899 10.9327 6.39452 11.2453 6.52277L11.5218 6.63332L11.2453 6.74388C10.932 6.87286 10.7476 7.09397 10.6923 7.40721C10.637 7.72045 10.6923 8.01527 10.8582 8.29165C11.0057 8.54962 11.2225 8.70624 11.5086 8.76151C11.7947 8.81679 12.0756 8.78915 12.3513 8.6786L12.6278 8.56804V8.84443C12.6278 9.15767 12.734 9.42042 12.9464 9.63269C13.1587 9.84496 13.4212 9.95072 13.7338 9.94998M13.7338 7.73888C13.4205 7.73888 13.158 7.63274 12.9464 7.42048C12.7347 7.20821 12.6282 6.94583 12.6267 6.63332C12.6253 6.32082 12.7314 6.05844 12.9453 5.84617C13.1591 5.6339 13.4216 5.52777 13.7327 5.52777C14.0439 5.52777 14.3067 5.6339 14.5213 5.84617C14.7359 6.05844 14.8417 6.32082 14.8387 6.63332C14.8358 6.94583 14.7296 7.20858 14.5202 7.42158C14.3108 7.63459 14.0483 7.74035 13.7327 7.73888";
    } else if (name.includes('history')) {
        // Clock/History
        return "M21 11V2.66667C21 2.22464 20.8244 1.80072 20.5118 1.48816C20.1993 1.17559 19.7754 1 19.3333 1H2.66667C2.22464 1 1.80072 1.17559 1.48816 1.48816C1.17559 1.80072 1 2.22464 1 2.66667V19.3333C1 19.7754 1.17559 20.1993 1.48816 20.5118C1.80072 20.8244 2.22464 21 2.66667 21H11 M15.4427 18.778C17.2837 18.778 18.776 17.2856 18.776 15.4447C18.776 13.6037 17.2837 12.1113 15.4427 12.1113C13.6018 12.1113 12.1094 13.6037 12.1094 15.4447C12.1094 17.2856 13.6018 18.778 15.4427 18.778Z M18.2231 17.6668L21.0009 19.889M5.44531 6.55566H16.5564M5.44531 11.0001H9.88976";
    } else if (name.includes('upload')) {
        // Upload
        return "M1.52734 15.2107L6.23261 10.5054C6.40953 10.3285 6.61959 10.1881 6.85077 10.0923C7.08195 9.99656 7.32974 9.94727 7.57998 9.94727C7.83021 9.94727 8.078 9.99656 8.30918 10.0923C8.54037 10.1881 8.75042 10.3285 8.92734 10.5054L13.1063 14.6844M13.1063 14.6844L14.6852 16.2633M13.1063 14.6844L15.18 12.6107C15.3569 12.4337 15.567 12.2934 15.7981 12.1976C16.0293 12.1018 16.2771 12.0525 16.5273 12.0525C16.7776 12.0525 17.0254 12.1018 17.2566 12.1976C17.4877 12.2934 17.6978 12.4337 17.8747 12.6107L20.4747 15.2107 M11 1C6.54737 1 4.32105 1 2.84526 2.26105C2.63474 2.4407 2.44 2.63544 2.26105 2.84526C1 4.32105 1 6.54737 1 11C1 15.4526 1 17.6789 2.26105 19.1547C2.4407 19.3653 2.63544 19.56 2.84526 19.7389C4.32105 21 6.54737 21 11 21C15.4526 21 17.6789 21 19.1547 19.7389C19.3653 19.5593 19.56 19.3646 19.7389 19.1547C21 17.6789 21 15.4526 21 11M14.6842 4.15789C15.3053 3.51895 16.9579 1 17.8421 1C18.7263 1 20.3789 3.51895 21 4.15789M17.8421 1.52632V8.36842";
    }
    // Default check circle
    return '';
}

</script>

<template>
    <div class="pt-3 pb-10">
        <!-- Main Comparison Table Section -->
        <div class="max-w-5xl mx-auto bg-white rounded-xl overflow-hidden px-1">
            <div class="grid grid-cols-12">

                <!-- Blank Top Left Corner for alignment (merged conceptually with features list) -->
                <div class="col-span-12 md:col-span-5 p-6 hidden md:block">
                    <!-- Intentionally empty to match reference layout structure where header label is missing here -->
                </div>

                <!-- Free Account Header -->
                <div class="col-span-6 md:col-span-3 px-8 md:px-0 lg:px-3 py-4 text-center pr-5">
                    <h3 class="font-medium  text-small md:text-normal text-black-light mb-2">Free Account</h3>
                    <div class="flex items-baseline justify-center gap-1 mb-3 md:mb-6">
                        <span class=" text-normal  md:text-xlarge font-semibold text-black-dark">{{ defaultCurrency }}
                            0.00</span>
                        <span class=" text-xsmall md:text-small text-gray-light">Forever</span>
                    </div>
                    <button
                        class="w-full  py-2 px-3 bg-white border border-gray-300 rounded-md text-black-light hover:bg-gray-50 transition-colors text-normal      ">
                        Get Started
                    </button>
                </div>

                <!-- Premium Account Header -->
                <div class="col-span-6 md:col-span-4 px-8 py-4 text-center bg-premium-column">
                    <h3 class="font-medium text-small md:text-normal text-black-light mb-2">Premium</h3>
                    <div class="flex items-baseline justify-center gap-1 mb-3 md:mb-6">
                        <span class=" text-normal  md:text-xlarge font-semibold text-black-dark">{{ defaultCurrency }}
                            {{
                                currentPrice.toFixed(2)
                            }}</span>
                        <span class=" text-xsmall md:text-small text-gray-light">/month</span>
                    </div>
                    <button
                        class="w-full py-2   px-3 bgc-blue text-white rounded-md hover:bg-blue-600 transition-colors text-normal shadow-sm">
                        Get Started
                    </button>
                </div>
            </div>

            <!-- Features List -->
            <div class="overflow-x-auto border border-gray-light">

                <!-- "What you get:" Label Row -->
                <div class="col-span-12 grid grid-cols-12 border-b border-gray-100 p-0">
                    <div class="col-span-6 md:col-span-5 px-6 py-2">
                        <h4 class="text-black-light  text-nsmall md:text-normal">What you get:</h4>
                    </div>
                    <div class="hidden md:block md:col-span-3"></div>
                    <div class="hidden md:block md:col-span-4 bg-premium-column"></div>
                </div>
                <table class="w-full">
                    <tbody>
                        <tr v-for="(feature, index) in comparisonFeatures" :key="index"
                            class="border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors">
                            <!-- Feature Name + Icon -->
                            <td class="py-2 px-2 lg:px-3  w-5/12 align-middle">
                                <div class="flex items-center gap-2">
                                    <div class="text-black-light">
                                        <svg class="w-4 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                :d="getFeatureIcon(feature.name)" />
                                        </svg>
                                    </div>
                                    <span class="text-black-light text-xsmall md:text-normal lg:text-nlarge">{{
                                        feature.name }}</span>
                                </div>
                            </td>

                            <!-- Free Value -->
                            <td class="py-2 px-6 w-3/12 text-center align-middle border-l border-r border-gray-50">
                                <span v-if="feature.free === false" class="text-gray-light text-xl font-light">—</span>
                                <span v-else-if="feature.free === true"
                                    class="text-green-600 inline-flex items-center justify-center">
                                    <!-- Check Circle -->
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span v-else class="text-black-light text-xsmall md:text-small lg:text-nsmall">{{
                                    feature.free }}</span>
                            </td>

                            <!-- Premium Value -->
                            <td class="py-2 px-6 w-4/12 text-center align-middle bg-premium-column">
                                <span v-if="feature.premium === false" class="text-gray-400 text-xl font-light">—</span>
                                <span v-else-if="feature.premium === true"
                                    class="text-green inline-flex items-center justify-center">
                                    <!-- Check Circle -->
                                    <svg width="20" height="20" viewBox="0 0 30 30" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12.6023 20.8828L6.81641 15.0955L8.74459 13.1673L12.6023 17.0237L20.315 9.30957L22.2446 11.2391L12.6023 20.8828Z"
                                            fill="#11A96F" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M0 15C0 6.71591 6.71591 0 15 0C23.2841 0 30 6.71591 30 15C30 23.2841 23.2841 30 15 30C6.71591 30 0 23.2841 0 15ZM15 27.2727C13.3883 27.2727 11.7924 26.9553 10.3034 26.3385C8.81444 25.7218 7.4615 24.8178 6.32187 23.6781C5.18224 22.5385 4.27824 21.1856 3.66148 19.6966C3.04472 18.2076 2.72727 16.6117 2.72727 15C2.72727 13.3883 3.04472 11.7924 3.66148 10.3034C4.27824 8.81444 5.18224 7.4615 6.32187 6.32187C7.4615 5.18224 8.81444 4.27824 10.3034 3.66148C11.7924 3.04472 13.3883 2.72727 15 2.72727C18.2549 2.72727 21.3765 4.02029 23.6781 6.32187C25.9797 8.62345 27.2727 11.7451 27.2727 15C27.2727 18.2549 25.9797 21.3765 23.6781 23.6781C21.3765 25.9797 18.2549 27.2727 15 27.2727Z"
                                            fill="#11A96F" />
                                    </svg>

                                </span>
                                <span v-else class="text-black-light text-xsmall md:text-small lg:text-nsmall">{{
                                    feature.premium
                                    }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>


        <section class="max-w-5xl mx-auto px-4 pt-15 pb-10">
            <!-- Header -->
            <div class="text-center mb-5">
                <h2 class="text-xxlarge font-medium text-black-dark">FAQs</h2>
                <p class="mt-2  text-normal md:text-nlarge font-medium text-black-light">
                    Get answers to your questions about Premium Accounts.
                </p>
            </div>

            <!-- Accordion -->
            <div class="space-y-4">
                <div v-for="(faq, index) in faqs" :key="index" class="rounded-lg border border-gray-lightest bg-white">
                    <!-- Question -->
                    <button @click="toggle(index)" class="flex w-full items-center justify-between px-6 py-4 text-left">
                        <span class="font-medium text-nsmall md:text-normal text-black-light">
                            {{ faq.question }}
                        </span>

                        <!-- Chevron -->
                        <svg class="h-5 w-5 text-gray-400 transition-transform duration-300"
                            :class="{ 'rotate-180': activeIndex === index }" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Answer -->
                    <div v-show="activeIndex === index" class="px-6 pb-6  text-xsmall text-gray-lighter ">
                        <div v-html="faq.answer"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <FloatingActionButtons />
</template>
