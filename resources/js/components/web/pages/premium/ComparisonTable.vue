<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import FloatingActionButtons from '../ad/FloatingActionButtons.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const activeIndex = ref<number | null>(0)
const { isMobile } = useDeviceDetection(768);
const showAllFeatures = ref(true);

const toggleFeatures = () => {
    showAllFeatures.value = !showAllFeatures.value
}

const shouldShowFeatures = computed(() => {
    return !isMobile.value || showAllFeatures.value
})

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
    fav_ico?: string | null;
}

interface Props {
    comparisonFeatures: ComparisonFeature[];
    currentPrice: number;
    defaultCurrency?: string;
    /** Duration value (e.g. 3 for 3 months) – when set, price label shows "per X months" */
    durationValue?: number;
    /** Duration type (e.g. "month") */
    durationType?: string;
    /** Subscription id for add to cart – when set, Get Started posts to cart */
    subscriptionId?: number;
    /** Currency code */
    currency?: string;
}

const props = withDefaults(defineProps<Props>(), {
    defaultCurrency: 'AED',
});

const { route } = useRoute();
const page = usePage();
const { toast } = useSweetAlert();
const currency = computed(() => props.currency || props.defaultCurrency || 'AED');
const addingToCart = ref(false);

const durationLabel = computed(() => {
    if (props.durationValue != null && props.durationType) {
        const type = props.durationType.toLowerCase();
        const plural = props.durationValue !== 1 ? 's' : '';
        return `/ per ${props.durationValue} ${type}${plural}`;
    }
    return '/month';
});

const mobilePricingText = computed(() => {
    const price = `${currency.value} ${props.currentPrice.toFixed(2)}/month`;
    if (props.durationValue != null && props.durationValue > 1) {
        const type = props.durationType?.toLowerCase() || 'month';
        const plural = props.durationValue !== 1 ? 's' : '';
        return `${price} • Billed every ${props.durationValue} ${type}${plural}`;
    }
    return price;
});

const addSubscriptionToCart = () => {
    if (props.subscriptionId == null || props.currentPrice < 0) {
        router.visit(route('cart'));
        return;
    }
    addingToCart.value = true;
    router.post(route('cart.add-subscription'), {
        subscription_id: props.subscriptionId,
        price: props.currentPrice,
        currency: currency.value,
    }, {
        preserveScroll: false,
        onFinish: () => { addingToCart.value = false; },
        onError: (errors) => {
            const msg = (errors as Record<string, string>)?.cart ?? '';
            if (msg && /already.*active.*subscription/i.test(msg)) {
                toast('You already have an active subscription.', 'error');
            }
        },
    });
};

watch(
    () => (page.props as any).errors?.cart,
    (cartError) => {
        if (cartError && /already.*active.*subscription/i.test(String(cartError))) {
            toast('You already have an active subscription.', 'error');
        }
    },
    { immediate: true },
);

</script>

<template>
    <div class="pt-3 pb-10">
        <!-- Main Comparison Table Section -->
        <div class="max-w-5xl mx-auto bg-white rounded-xl overflow-hidden px-1">
            <div v-if="!isMobile" class="grid grid-cols-12">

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
                            {{ currentPrice.toFixed(2) }}</span>
                        <span class=" text-xsmall md:text-small text-gray-light">{{ durationLabel }}</span>
                    </div>
                    <button v-if="subscriptionId != null" type="button" :disabled="addingToCart"
                        @click="addSubscriptionToCart"
                        class="w-full py-2 px-3 bgc-blue text-white rounded-md hover:bg-blue-600 transition-colors text-normal shadow-sm disabled:opacity-70">
                        {{ addingToCart ? 'Adding…' : 'Get Started' }}
                    </button>
                    <Link v-else :href="route('cart')"
                        class="w-full py-2 px-3 bgc-blue text-white rounded-md hover:bg-blue-600 transition-colors text-normal shadow-sm inline-block text-center">
                        Get Started
                    </Link>
                </div>
            </div>

            <!--Features Dropdown-->
            <div v-if="isMobile" class="flex justify-center items-center py-3 md:border-b border-gray-100">
                <button type="button" @click="toggleFeatures"
                    class="flex items-center gap-2 text-black-light text-normal transition-colors">
                    <span>{{ showAllFeatures ? 'Hide All Features' : 'Show All Features' }}</span>
                    <!-- Upward Caret SVG (^) -->
                    <svg v-if="showAllFeatures" width="12" height="7" viewBox="0 0 11 6" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M4.88898 0.238562L1.37389e-08 4.84788L1.22203 6L5.5 1.96675L9.77797 6L11 4.84788L6.11102 0.238562C5.94895 0.0858106 5.72917 -6.28541e-08 5.5 -6.55868e-08C5.27084 -6.83196e-08 5.05105 0.0858106 4.88898 0.238562Z"
                            fill="#445F77" />
                    </svg>

                    <!-- Downward Caret SVG (v) -->
                    <svg v-else width="12" height="7" viewBox="0 0 11 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M6.11102 5.76144L11 1.15212L9.77797 0L5.5 4.03325L1.22203 0L0 1.15212L4.88898 5.76144C5.05105 5.91419 5.27083 6 5.5 6C5.72916 6 5.94895 5.91419 6.11102 5.76144Z"
                            fill="#445F77" />
                    </svg>

                </button>
            </div>

            <!-- Features List -->
            <div v-if="shouldShowFeatures" class="overflow-x-auto md:border border-gray-light">

                <!-- "What you get:" Label Row -->
                <div class="md:col-span-12 grid md:grid-cols-12 md:border-b border-gray-100 p-0">
                    <div class="md:col-span-6  px-6 py-2">
                        <h4 v-if="!isMobile" class="text-black-light  text-nsmall md:text-normal">What you get:</h4>

                    </div>
                    <div v-if="isMobile" class="flex justify-end gap-16 px-8 ">
                        <h4 class="text-black-light  text-nsmall md:text-normal">Free</h4>
                        <h4 class="text-black-light  text-nsmall md:text-normal">Premium</h4>
                    </div>
                    <div class="hidden md:block md:col-span-3"></div>
                    <div class="hidden md:block md:col-span-4 bg-premium-column"></div>
                </div>
                <table class="w-full">
                    <tbody>
                        <tr v-for="(feature, index) in comparisonFeatures" :key="index"
                            class="border-b border-gray-100 last:border-0 transition-colors">
                            <!-- Feature Name + Icon -->
                            <td class="py-3 px-2 lg:px-3  w-5/12 align-middle">
                                <div class="flex items-center gap-2">
                                    <div v-if="feature.fav_ico" class="w-4 h-6 shrink-0 text-black-light"
                                        v-html="feature.fav_ico"></div>
                                    <span class="text-black-light text-xsmall md:text-normal ">{{
                                        feature.name }}</span>
                                </div>
                            </td>

                            <!-- Free Value -->
                            <td v-if="!isMobile"
                                class="py-2 px-6 w-3/12 text-center align-middle border-l border-r border-gray-50">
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
                            <td v-if="isMobile"
                                class="py-2 px-6 w-3/12  text-center align-middle border-l border-r border-gray-50">
                                <svg v-if="feature.free === false" class=" mx-auto flex items-center justify-center"  width="17" height="17" viewBox="0 0 17 17"
                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.5 15.3C4.7515 15.3 1.7 12.2485 1.7 8.5C1.7 4.7515 4.7515 1.7 8.5 1.7C12.2485 1.7 15.3 4.7515 15.3 8.5C15.3 12.2485 12.2485 15.3 8.5 15.3ZM8.5 0C3.7995 0 0 3.7995 0 8.5C0 13.2005 3.7995 17 8.5 17C13.2005 17 17 13.2005 17 8.5C17 3.7995 13.2005 0 8.5 0ZM10.7015 5.1L8.5 7.3015L6.2985 5.1L5.1 6.2985L7.3015 8.5L5.1 10.7015L6.2985 11.9L8.5 9.6985L10.7015 11.9L11.9 10.7015L9.6985 8.5L11.9 6.2985L10.7015 5.1Z"
                                        fill="#89A1B6" />
                                </svg>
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

        <!--Mobile footer-->
        <section v-if="isMobile" class=" pt-6 ">
            <!-- Benefits Card -->
            <div class="bgc-lighter-gray rounded-xl  mb-4 p-5">
                <!-- Benefit 1 -->
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 rounded-full  flex items-center justify-center ">
                        <svg width="20" height="20" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.14233 11.8335L3.86365 8.55407L4.95628 7.46144L7.14233 9.64671L11.5129 5.27539L12.6063 6.3688L7.14233 11.8335Z"
                                fill="#17B782" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0 8.5C0 3.80568 3.80568 0 8.5 0C13.1943 0 17 3.80568 17 8.5C17 13.1943 13.1943 17 8.5 17C3.80568 17 0 13.1943 0 8.5ZM8.5 15.4545C7.58672 15.4545 6.68237 15.2747 5.83861 14.9252C4.99485 14.5757 4.22818 14.0634 3.58239 13.4176C2.9366 12.7718 2.42434 12.0052 2.07484 11.1614C1.72534 10.3176 1.54545 9.41328 1.54545 8.5C1.54545 7.58672 1.72534 6.68237 2.07484 5.83861C2.42434 4.99485 2.9366 4.22818 3.58239 3.58239C4.22818 2.9366 4.99485 2.42434 5.83861 2.07484C6.68237 1.72534 7.58672 1.54545 8.5 1.54545C10.3445 1.54545 12.1134 2.27816 13.4176 3.58239C14.7218 4.88662 15.4545 6.65554 15.4545 8.5C15.4545 10.3445 14.7218 12.1134 13.4176 13.4176C12.1134 14.7218 10.3445 15.4545 8.5 15.4545Z"
                                fill="#17B782" />
                        </svg>

                    </div>
                    <span class="text-xsmall text-black-light leading-relaxed">Cancel anytime, no questions asked</span>
                </div>

                <!-- Benefit 2 -->
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 rounded-full  flex items-center justify-center shrink-0">
                        <svg width="20" height="20" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.14233 11.8335L3.86365 8.55407L4.95628 7.46144L7.14233 9.64671L11.5129 5.27539L12.6063 6.3688L7.14233 11.8335Z"
                                fill="#17B782" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0 8.5C0 3.80568 3.80568 0 8.5 0C13.1943 0 17 3.80568 17 8.5C17 13.1943 13.1943 17 8.5 17C3.80568 17 0 13.1943 0 8.5ZM8.5 15.4545C7.58672 15.4545 6.68237 15.2747 5.83861 14.9252C4.99485 14.5757 4.22818 14.0634 3.58239 13.4176C2.9366 12.7718 2.42434 12.0052 2.07484 11.1614C1.72534 10.3176 1.54545 9.41328 1.54545 8.5C1.54545 7.58672 1.72534 6.68237 2.07484 5.83861C2.42434 4.99485 2.9366 4.22818 3.58239 3.58239C4.22818 2.9366 4.99485 2.42434 5.83861 2.07484C6.68237 1.72534 7.58672 1.54545 8.5 1.54545C10.3445 1.54545 12.1134 2.27816 13.4176 3.58239C14.7218 4.88662 15.4545 6.65554 15.4545 8.5C15.4545 10.3445 14.7218 12.1134 13.4176 13.4176C12.1134 14.7218 10.3445 15.4545 8.5 15.4545Z"
                                fill="#17B782" />
                        </svg>

                    </div>
                    <span class="text-xsmall text-black-light leading-relaxed">Secure payment with bank-level
                        encryption</span>
                </div>

                <!-- Benefit 3 -->
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0">
                        <svg width="20" height="20" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7.14233 11.8335L3.86365 8.55407L4.95628 7.46144L7.14233 9.64671L11.5129 5.27539L12.6063 6.3688L7.14233 11.8335Z"
                                fill="#17B782" />
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M0 8.5C0 3.80568 3.80568 0 8.5 0C13.1943 0 17 3.80568 17 8.5C17 13.1943 13.1943 17 8.5 17C3.80568 17 0 13.1943 0 8.5ZM8.5 15.4545C7.58672 15.4545 6.68237 15.2747 5.83861 14.9252C4.99485 14.5757 4.22818 14.0634 3.58239 13.4176C2.9366 12.7718 2.42434 12.0052 2.07484 11.1614C1.72534 10.3176 1.54545 9.41328 1.54545 8.5C1.54545 7.58672 1.72534 6.68237 2.07484 5.83861C2.42434 4.99485 2.9366 4.22818 3.58239 3.58239C4.22818 2.9366 4.99485 2.42434 5.83861 2.07484C6.68237 1.72534 7.58672 1.54545 8.5 1.54545C10.3445 1.54545 12.1134 2.27816 13.4176 3.58239C14.7218 4.88662 15.4545 6.65554 15.4545 8.5C15.4545 10.3445 14.7218 12.1134 13.4176 13.4176C12.1134 14.7218 10.3445 15.4545 8.5 15.4545Z"
                                fill="#17B782" />
                        </svg>

                    </div>
                    <span class="text-xsmall text-[#4A4A4A] leading-relaxed">Join 50,000+ premium members</span>
                </div>
            </div>

            <!-- Call-to-Action Button -->
            <div class="flex justify-center">
                <button v-if="subscriptionId != null" type="button" :disabled="addingToCart"
                    @click="addSubscriptionToCart"
                    class="w-72  py-2 bgc-dark-green text-white font-medium text-normal rounded-md my-4 disabled:opacity-70">
                    {{ addingToCart ? 'Adding…' : 'Upgrade to Premium' }}
                </button>
                <Link v-else :href="route('cart')"
                    class="w-full py-2 bgc-dark-green text-white font-semibold text-normal rounded-lg mb-4 inline-block text-center">
                    Upgrade to Premium
                </Link>
            </div>



            <!-- Metadata -->
            <p class=" text-center text-xsmall text-black-light mt-4">
                AED 5.55/month • Billed every 3 months <br>
                Mobile Premium Subscription Screen • Classified Marketplace App
            </p>
        </section>

        <section v-if="!isMobile" class="max-w-5xl mx-auto px-4 pt-15 pb-10">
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
