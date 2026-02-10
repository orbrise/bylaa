<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed, watch } from 'vue';
import type { AdSeller } from '@/types';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useLoginModal } from '@/composables/useLoginModal';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';
import MakeOfferModal from './MakeOfferModal.vue';
import ContactSellerModal from './ContactSellerModal.vue';

const { route } = useRoute();
const { openLoginModal } = useLoginModal();
const { toast } = useSweetAlert();
const page = usePage();

interface Props {
    seller: AdSeller;
    adId: number;
    phoneNumber?: string | null;
}

const props = defineProps<Props>();

const showPhone = ref(false);
const isFollowing = ref(!!props.seller?.is_following);
const followerCount = ref(props.seller?.followers ?? 0);
const followLoading = ref(false);
watch(() => [props.seller?.is_following, props.seller?.followers], () => {
    isFollowing.value = !!props.seller?.is_following;
    followerCount.value = props.seller?.followers ?? 0;
}, { deep: true });
const isLoggedIn = computed(() => !!page.props.auth?.user);
const isCurrentUser = computed(() => {
    const uid = page.props.auth?.user?.id;
    return uid != null && String(uid) === String(props.seller?.id);
});
const placeholderAvatar = asset('web/images/no_avatar_mobile.png');
const sellerAvatarUrl = computed(() => props.seller?.profile_image_url || placeholderAvatar);

const toggleFollow = async () => {
    if (!props.seller?.id) return;
    if (isCurrentUser.value) return;
    if (!isLoggedIn.value) { openLoginModal(); return; }
    if (followLoading.value) return;
    followLoading.value = true;
    try {
        if (isFollowing.value) {
            const res = await axios.delete(route('user.unfollow', { user: props.seller.id }));
            if (res.data?.success) { isFollowing.value = false; followerCount.value = res.data.followers_count ?? followerCount.value - 1; toast('Unfollowed', 'success'); }
        } else {
            const res = await axios.post(route('user.follow', { user: props.seller.id }));
            if (res.data?.success) { isFollowing.value = true; followerCount.value = res.data.followers_count ?? followerCount.value + 1; toast('Following', 'success'); }
            else toast(res.data?.message || 'Could not follow', 'error');
        }
    } catch (err: any) { toast(err.response?.data?.message || 'Something went wrong', 'error'); }
    finally { followLoading.value = false; }
};

// Get phone number from ad or seller
const fullPhoneNumber = computed(() => {
    return props.phoneNumber || props.seller?.phone || null;
});

// Format phone number for display (masked)
const maskedPhone = computed(() => {
    if (!fullPhoneNumber.value) return null;
    const phone = fullPhoneNumber.value.toString();
    if (phone.length > 4) {
        return phone.substring(0, 4) + '***';
    }
    return phone;
});

const safetyTips = [
    'Avoid communicating via email; use the Locanto messaging centre.',
    'Meet the seller in a public place.',
    'Never pay in advance.',
    'Inspect the item carefully before buying.',
    'Avoid sharing personal information.',
    'Use secure payment methods.',
    'Trust your instincts.',
    'Avoid deals that seem too good to be true.',
    'Report suspicious users.',
];

const currentIndex = ref(0);

const nextTip = () => {
    currentIndex.value = (currentIndex.value + 1) % safetyTips.length;
};

const prevTip = () => {
    currentIndex.value =
        (currentIndex.value - 1 + safetyTips.length) % safetyTips.length;
};

const revealPhone = () => {
    showPhone.value = true;
};

const showMoreQuestions = ref(false);

const emits = defineEmits<{
    'show-premium': [];
}>();

const quickQuestions = [
    'Is this still available?',
    'What condition is it in?',
];

const sendQuestion = (question: string) => {
    // Handle sending question
    console.log('Sending question:', question);
};

const showOfferModal = ref(false);
const showContactModal = ref(false);
</script>

<template>
    <div class="space-y-4 ">
        <!-- Action Buttons -->
        <div class="space-y-2 rounded-lg border border-gray-300 bg-white px-5 py-3">
            <!-- AED Offer Button -->
            <button @click="showOfferModal = true"
                class="flex w-full items-center justify-center rounded-lg bgc-aed-btn px-2 py-3 text-small font-medium text-white transition-colors hover:bgc-aed-btn">
                AED Offer
            </button>

            <!-- Contact Button -->
            <button @click="showContactModal = true"
                class="flex w-full items-center justify-center gap-2 rounded-lg bgc-aed-btn px-2 py-3 text-small font-medium text-white transition-colors hover:bgc-aed-btn">
                <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M5.19444 5.16176H12.3056M5.19444 8.69118H10.5278M14.0833 0.75C14.7906 0.75 15.4689 1.02889 15.969 1.52531C16.469 2.02173 16.75 2.69502 16.75 3.39706V10.4559C16.75 11.1579 16.469 11.8312 15.969 12.3276C15.4689 12.8241 14.7906 13.1029 14.0833 13.1029H9.63889L5.19444 15.75V13.1029H3.41667C2.70942 13.1029 2.03115 12.8241 1.53105 12.3276C1.03095 11.8312 0.75 11.1579 0.75 10.4559V3.39706C0.75 2.69502 1.03095 2.02173 1.53105 1.52531C2.03115 1.02889 2.70942 0.75 3.41667 0.75H14.0833Z"
                        stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Contact
            </button>

            <!-- Quick Questions -->
            <div class="space-y-1 pt-1">
                <div v-for="(question, index) in quickQuestions" :key="index"
                    class="flex w-full items-center justify-between rounded-lg border border-blue-400 bg-white px-4 py-3">
                    <span class="text-small font-medium text-blue">{{ question }}</span>
                    <button @click="sendQuestion(question)">
                        <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.46673 11.5321C9.28519 11.3509 9.06884 11.2083 8.83071 11.113L1.29808 8.09236C1.20814 8.05627 1.1314 7.99353 1.07814 7.91257C1.02489 7.8316 0.997674 7.73629 1.00016 7.63941C1.00264 7.54253 1.03469 7.44873 1.09202 7.3706C1.14935 7.29247 1.22921 7.23375 1.32088 7.20231L19.3688 1.02802C19.453 0.997619 19.5441 0.991818 19.6314 1.01129C19.7187 1.03077 19.7987 1.07472 19.862 1.138C19.9253 1.20127 19.9692 1.28126 19.9887 1.36861C20.0082 1.45595 20.0024 1.54703 19.972 1.6312L13.7977 19.6791C13.7663 19.7708 13.7075 19.8506 13.6294 19.908C13.5513 19.9653 13.4575 19.9974 13.3606 19.9998C13.2637 20.0023 13.1684 19.9751 13.0874 19.9219C13.0065 19.8686 12.9437 19.7919 12.9076 19.7019L9.88699 12.1674C9.79123 11.9294 9.64826 11.7133 9.46673 11.5321ZM9.46673 11.5321L19.8589 1.14201"
                                stroke="#237CCA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </button>
                </div>
            </div>

            <!-- Show More Button -->
            <button @click="showMoreQuestions = !showMoreQuestions"
                class="flex mx-auto items-center justify-center gap-2 rounded-4xl border border-gray-300 bg-gray-50 px-3 py-2 mt-3 text-small text-black-dark transition-colors hover:bg-gray-100">
                <span>Show more</span>
                <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': showMoreQuestions }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        </div>

        <!-- Seller Profile Card -->
        <div class=" rounded-xl border border-gray-200 bg-white ">
            <!-- Top gradient -->
            <div class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200 rounded-t-xl "></div>

            <div class="-mt-12 px-6 pb-6 text-center">
                <!-- Avatar -->
                <div>
                    <img :src="sellerAvatarUrl"
                        :alt="seller?.name || 'Seller'"
                        class="h-20 w-20 rounded-full border-4 border-white object-cover shadow-md"
                        @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                </div>

                <!-- Username + Follow -->
                <div class="flex items-center justify-between px-1 py-4">
                    <Link :href="seller?.id ? `/seller/${seller.id}` : '#'"
                        class="font-medium text-normal text-blue hover:underline">
                        {{ seller?.name || 'Unknown User' }}
                    </Link>

                    <button
                        v-if="!isCurrentUser"
                        :disabled="followLoading"
                        @click="toggleFollow"
                        :class="isFollowing ? 'rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-small font-medium text-gray-700 hover:bg-gray-200' : 'rounded-md border border-blue-700 px-3 py-1 text-small font-medium text-blue hover:bg-blue-50'">
                        {{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow') }}
                    </button>
                </div>

                <!-- Stats -->
                <div class="mb-4 flex justify-between">
                    <div class="text-center">
                        <div class="py-1 text-small text-black-light">
                            {{ seller?.registeredDate || 'N/A' }}
                        </div>
                        <div class="text-small text-gray-light">Registered</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 text-black-light text-small ">
                            {{ seller?.rating?.toFixed(1) || '0.0' }}
                        </div>
                        <div class="text-small text-gray-light">Rating</div>
                    </div>

                    <div class="text-center">
                        <div class="py-1 text-black-light text-small">{{ followerCount }}</div>
                        <div class="text-small text-gray-light">Followers</div>
                    </div>
                </div>

                <!-- Phone reveal -->
                <button v-if="fullPhoneNumber && !showPhone" @click="showPhone = true"
                    class=" mb-2 text-small text-black-light flex w-full items-center justify-center gap-2 rounded-lg border border-blue py-2 ">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15.0667 16C13.2148 16 11.3852 15.5964 9.57778 14.7893C7.77037 13.9822 6.12593 12.8376 4.64444 11.3556C3.16296 9.87348 2.01867 8.22904 1.21156 6.42222C0.404444 4.61541 0.000592593 2.78578 0 0.933334C0 0.666667 0.0888888 0.444444 0.266667 0.266667C0.444444 0.0888888 0.666667 0 0.933334 0H4.53333C4.74074 0 4.92593 0.0705184 5.08889 0.211555C5.25185 0.352593 5.34815 0.519111 5.37778 0.711111L5.95556 3.82222C5.98519 4.05926 5.97778 4.25926 5.93333 4.42222C5.88889 4.58519 5.80741 4.72593 5.68889 4.84444L3.53333 7.02222C3.82963 7.57037 4.18133 8.09985 4.58844 8.61067C4.99556 9.12148 5.44385 9.61422 5.93333 10.0889C6.39259 10.5481 6.87407 10.9742 7.37778 11.3671C7.88148 11.76 8.41481 12.1191 8.97778 12.4444L11.0667 10.3556C11.2 10.2222 11.3742 10.1224 11.5893 10.056C11.8044 9.98963 12.0154 9.97096 12.2222 10L15.2889 10.6222C15.4963 10.6815 15.6667 10.789 15.8 10.9449C15.9333 11.1007 16 11.2747 16 11.4667V15.0667C16 15.3333 15.9111 15.5556 15.7333 15.7333C15.5556 15.9111 15.3333 16 15.0667 16ZM2.68889 5.33333L4.15556 3.86667L3.77778 1.77778H1.8C1.87407 2.38519 1.97778 2.98519 2.11111 3.57778C2.24444 4.17037 2.43704 4.75556 2.68889 5.33333ZM10.6444 13.2889C11.2222 13.5407 11.8113 13.7407 12.4116 13.8889C13.0119 14.037 13.6154 14.1333 14.2222 14.1778V12.2222L12.1333 11.8L10.6444 13.2889Z"
                            fill="#237CCA" />
                    </svg>
                    {{ maskedPhone }} Click to reveal
                </button>

                <div v-if="fullPhoneNumber && showPhone"
                    class="mb-2 flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 py-2.5 text-small">
                    <a :href="`tel:${fullPhoneNumber}`" class="text-blue-600 hover:underline">
                        {{ fullPhoneNumber }}
                    </a>
                </div>

                <!-- Online status -->
                <div class="flex w-full items-center justify-center gap-2 rounded-lg border border-gray-300 py-2">
                    <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.94737 14.3158H0V11.6316C0 9.21579 4.74211 8.05263 7.15789 8.05263C8.5 8.05263 10.6474 8.41053 12.2579 9.21579C11.5421 9.48421 11.0053 9.8421 10.4684 10.2895C9.48421 9.93158 8.32105 9.75263 7.15789 9.75263C4.47368 9.75263 1.7 11.0947 1.7 11.6316V12.6158H9.12632C9.03684 12.9737 8.94737 13.4211 8.94737 13.8684V14.3158ZM17 13.8684C17 15.5684 15.5684 17 13.8684 17C12.1684 17 10.7368 15.5684 10.7368 13.8684C10.7368 12.1684 12.1684 10.7368 13.8684 10.7368C15.5684 10.7368 17 12.1684 17 13.8684ZM7.15789 1.78947C8.14211 1.78947 8.94737 2.59474 8.94737 3.57895C8.94737 4.56316 8.14211 5.36842 7.15789 5.36842C6.17368 5.36842 5.36842 4.56316 5.36842 3.57895C5.36842 2.59474 6.17368 1.78947 7.15789 1.78947ZM7.15789 0C5.18947 0 3.57895 1.61053 3.57895 3.57895C3.57895 5.54737 5.18947 7.15789 7.15789 7.15789C9.12632 7.15789 10.7368 5.54737 10.7368 3.57895C10.7368 1.61053 9.12632 0 7.15789 0Z"
                            fill="#237CCA" />
                    </svg>
                    <span class="text-small text-black-light">
                        show online status
                    </span>
                </div>

                <!-- Imprint -->
                <button @click="emits('show-premium')"
                    class="text-small mt-2 flex w-full items-center justify-center gap-2 rounded-lg border border-blue py-2 text-black-light hover:bg-blue-50 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                    </svg>
                    Imprint
                </button>
            </div>
        </div>

        <!-- Safety Tips -->
        <div class=" rounded-lg border border-gray-200 bg-white ">
            <!-- Header -->
            <div class="flex items-center gap-2 bgc-safety-btn hover:bgc-safety-btn rounded-t-lg px-5 py-3">
                <svg width="18" height="22" viewBox="0 0 18 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M9.59122 21.1898L9.58022 21.1918L9.50922 21.2268L9.48922 21.2308L9.47522 21.2268L9.40422 21.1918C9.39355 21.1885 9.38555 21.1902 9.38022 21.1968L9.37622 21.2068L9.35922 21.6348L9.36422 21.6548L9.37422 21.6678L9.47822 21.7418L9.49322 21.7458L9.50522 21.7418L9.60922 21.6678L9.62122 21.6518L9.62522 21.6348L9.60822 21.2078C9.60555 21.1972 9.59989 21.1912 9.59122 21.1898ZM9.85622 21.0768L9.84322 21.0788L9.65822 21.1718L9.64822 21.1818L9.64522 21.1928L9.66322 21.6228L9.66822 21.6348L9.67622 21.6418L9.87722 21.7348C9.88988 21.7382 9.89955 21.7355 9.90622 21.7268L9.91022 21.7128L9.87622 21.0988C9.87289 21.0868 9.86622 21.0795 9.85622 21.0768ZM9.14122 21.0788C9.13681 21.0762 9.13154 21.0753 9.12651 21.0764C9.12148 21.0775 9.11708 21.0805 9.11422 21.0848L9.10822 21.0988L9.07422 21.7128C9.07489 21.7248 9.08055 21.7328 9.09122 21.7368L9.10622 21.7348L9.30722 21.6418L9.31722 21.6338L9.32122 21.6228L9.33822 21.1928L9.33522 21.1808L9.32522 21.1708L9.14122 21.0788Z"
                        fill="white" />
                    <path
                        d="M8.298 0.126819C8.69262 -0.0208285 9.12379 -0.040077 9.53 0.0718194L9.702 0.126819L16.702 2.75182C17.0569 2.88491 17.3667 3.11612 17.5953 3.41852C17.8239 3.72092 17.9618 4.08205 17.993 4.45982L18 4.62482V9.98782C18 11.6082 17.5624 13.1986 16.7336 14.591C15.9048 15.9834 14.7154 17.1262 13.291 17.8988L13.025 18.0378L9.671 19.7148C9.48632 19.807 9.28461 19.8601 9.07847 19.8708C8.87233 19.8815 8.66621 19.8495 8.473 19.7768L8.329 19.7148L4.975 18.0378C3.52561 17.3131 2.29878 16.2105 1.424 14.8464C0.549233 13.4824 0.0589805 11.9074 0.00500011 10.2878L0 9.98782V4.62482C5.81505e-06 4.24595 0.107627 3.87487 0.310334 3.55479C0.513041 3.23471 0.802495 2.97879 1.145 2.81682L1.298 2.75182L8.298 0.126819ZM9 1.99982L2 4.62482V9.98782C2.00003 11.2428 2.33745 12.4747 2.97696 13.5546C3.61646 14.6345 4.53451 15.5225 5.635 16.1258L5.87 16.2488L9 17.8138L12.13 16.2488C13.2527 15.6876 14.2039 14.8347 14.8839 13.7797C15.5638 12.7246 15.9476 11.5061 15.995 10.2518L16 9.98782V4.62482L9 1.99982ZM12.433 6.56082C12.613 6.38147 12.8544 6.27735 13.1084 6.26959C13.3623 6.26184 13.6097 6.35103 13.8003 6.51907C13.9908 6.6871 14.1103 6.92137 14.1344 7.17429C14.1585 7.42722 14.0854 7.67983 13.93 7.88082L13.847 7.97482L8.613 13.2098C8.42235 13.4004 8.16832 13.5144 7.89917 13.5301C7.63002 13.5458 7.36449 13.462 7.153 13.2948L7.057 13.2098L4.653 10.8058C4.47175 10.6263 4.36597 10.3842 4.35732 10.1293C4.34867 9.87429 4.4378 9.62565 4.60647 9.43424C4.77513 9.24282 5.01058 9.12312 5.26462 9.09962C5.51866 9.07611 5.77208 9.1506 5.973 9.30782L6.067 9.39082L7.835 11.1588L12.433 6.56082Z"
                        fill="white" />
                </svg>
                <span class="font-medium text-normal text-white">Safety Tips</span>
            </div>

            <!-- Content -->
            <div class=" ">
                <p class="mb-1 px-3 py-2 text-small text-black-light">
                    {{ safetyTips[currentIndex] }}
                </p>

                <!-- Controls -->
                <div class="flex items-center justify-center gap-1 border-t border-gray-200 pt-2 pb-2 pr-5">
                    <button @click="prevTip"
                        class="flex h-6 w-6 items-center justify-center rounded bg-gray-100 hover:bg-gray-200">
                        <svg class="h-4 w-4 text-gray-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <span class="text-small text-black-light">
                        {{ currentIndex + 1 }} / {{ safetyTips.length }}
                    </span>

                    <button @click="nextTip"
                        class="flex h-6 w-6 items-center justify-center rounded bg-gray-100 hover:bg-gray-200">
                        <svg class="h-4 w-4 text-gray-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Bottom Action Buttons (Duplicate) -->
        <div class=" rounded-xl border border-gray-200 bg-white ">
            <!-- Top gradient -->
            <div class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200 rounded-t-xl "></div>

            <div class="-mt-12 px-6 pb-3 text-center">
                <!-- Avatar -->
                <div>
                    <img :src="sellerAvatarUrl"
                        :alt="seller?.name || 'Seller'"
                        class="h-20 w-20 rounded-full border-4 border-white object-cover shadow-md"
                        @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                </div>

                <!-- Username + Follow -->
                <div class="flex items-center justify-between px-1 py-4">
                    <Link v-if="seller?.id" :href="`/seller/${seller.id}`"
                        class="font-medium text-normal text-blue hover:underline">
                        {{ seller?.name || 'Unknown User' }}
                    </Link>
                    <span v-else class="font-medium text-normal text-blue">
                        {{ seller?.name || 'Unknown User' }}
                    </span>

                    <button
                        v-if="!isCurrentUser"
                        :disabled="followLoading"
                        @click="toggleFollow"
                        :class="isFollowing ? 'rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-small font-medium text-gray-700 hover:bg-gray-200' : 'rounded-md border border-blue px-3 py-1 text-small text-blue hover:bg-blue-50'">
                        {{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow') }}
                    </button>
                </div>

                <div class="space-y-3 rounded-lg bg-white px-4 py-1">
                    <!-- AED Offer Button -->
                    <button @click="showOfferModal = true"
                        class="flex w-full items-center justify-center rounded-lg bgc-aed-btn px-4 py-3 text-small text-white transition-colors hover:bgc-aed-btn">
                        AED Offer
                    </button>

                    <!-- Contact Button -->
                    <button @click="showContactModal = true"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bgc-aed-btn px-4 py-3 text-small text-white transition-colors hover:bgc-aed-btn">
                        <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5.19444 5.16176H12.3056M5.19444 8.69118H10.5278M14.0833 0.75C14.7906 0.75 15.4689 1.02889 15.969 1.52531C16.469 2.02173 16.75 2.69502 16.75 3.39706V10.4559C16.75 11.1579 16.469 11.8312 15.969 12.3276C15.4689 12.8241 14.7906 13.1029 14.0833 13.1029H9.63889L5.19444 15.75V13.1029H3.41667C2.70942 13.1029 2.03115 12.8241 1.53105 12.3276C1.03095 11.8312 0.75 11.1579 0.75 10.4559V3.39706C0.75 2.69502 1.03095 2.02173 1.53105 1.52531C2.03115 1.02889 2.70942 0.75 3.41667 0.75H14.0833Z"
                                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Contact
                    </button>

                    <!-- Quick Questions -->
                    <div class="space-y-2">
                        <div v-for="(question, index) in quickQuestions" :key="index"
                            class="flex w-full items-center justify-between rounded-lg border border-blue bg-white px-4 py-2">
                            <span class="text-small text-blue">{{ question }}</span>
                            <button @click="sendQuestion(question)" class="text-gray-light hover:text-gray-700">
                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.46673 11.5321C9.28519 11.3509 9.06884 11.2083 8.83071 11.113L1.29808 8.09236C1.20814 8.05627 1.1314 7.99353 1.07814 7.91257C1.02489 7.8316 0.997674 7.73629 1.00016 7.63941C1.00264 7.54253 1.03469 7.44873 1.09202 7.3706C1.14935 7.29247 1.22921 7.23375 1.32088 7.20231L19.3688 1.02802C19.453 0.997619 19.5441 0.991818 19.6314 1.01129C19.7187 1.03077 19.7987 1.07472 19.862 1.138C19.9253 1.20127 19.9692 1.28126 19.9887 1.36861C20.0082 1.45595 20.0024 1.54703 19.972 1.6312L13.7977 19.6791C13.7663 19.7708 13.7075 19.8506 13.6294 19.908C13.5513 19.9653 13.4575 19.9974 13.3606 19.9998C13.2637 20.0023 13.1684 19.9751 13.0874 19.9219C13.0065 19.8686 12.9437 19.7919 12.9076 19.7019L9.88699 12.1674C9.79123 11.9294 9.64826 11.7133 9.46673 11.5321ZM9.46673 11.5321L19.8589 1.14201"
                                        stroke="#237CCA" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Show More Button -->
                    <button @click="showMoreQuestions = !showMoreQuestions"
                        class="flex mx-auto items-center justify-center gap-2 rounded-4xl border border-gray-300 bg-gray-50 px-2 py-2 mt-3 text-small text-black-light transition-colors hover:bg-gray-100">
                        <span>Show more</span>
                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': showMoreQuestions }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <MakeOfferModal v-model:open="showOfferModal" :seller-name="seller?.name"
        @send="(amount, notify) => console.log('Offer sent:', amount, notify)" />
    <ContactSellerModal v-model:open="showContactModal" :seller-name="seller?.name"
        @send="(message, notify) => console.log('Message sent:', message, notify)" />
</template>
