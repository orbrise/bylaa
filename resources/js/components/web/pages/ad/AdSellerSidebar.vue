<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import type { AdSeller } from '@/types';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useLoginModal } from '@/composables/useLoginModal';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';
import AedOfferButton from './AedOfferButton.vue';
import ContactSellerButton from './ContactSellerButton.vue';
import ContactSellerModal from './ContactSellerModal.vue';
import QuickQuestions from './QuickQuestions.vue';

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
const followDropdownOpen = ref(false);
const followDropdownRef1 = ref<HTMLElement | null>(null);
const followDropdownRef2 = ref<HTMLElement | null>(null);
watch(() => [props.seller?.is_following, props.seller?.followers], () => {
    isFollowing.value = !!props.seller?.is_following;
    followerCount.value = props.seller?.followers ?? 0;
}, { deep: true });
const isLoggedIn = computed(() => !!page.props.auth?.user);
const isCurrentUser = computed(() => {
    const uid = page.props.auth?.user?.id;
    return uid != null && String(uid) === String(props.seller?.id);
});
const isSellerOnline = computed(() => Boolean(props.seller?.isOnline));
const placeholderAvatar = asset('web/images/no_avatar_mobile.png');
const sellerAvatarUrl = computed(() => {
    const s = props.seller;
    if (!s) return placeholderAvatar;
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    if (s.profile_image_url) {
        const url = s.profile_image_url;
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`;
    }
    if (s.profile_image) {
        const path = String(s.profile_image).replace(/^\//, '');
        return `${origin}/storage/${path}`;
    }
    return placeholderAvatar;
});

// Premium: has active paid subscription (same logic as UserInfoCard)
const activeSubscription = computed(() => (page.props.auth?.user as { active_subscription?: { subscription?: unknown; price?: string | number } } | undefined)?.active_subscription);
const isPremium = computed(() => Boolean(
    activeSubscription.value?.subscription && parseFloat(String(activeSubscription.value?.price ?? 0)) > 0
));

const onImprintClick = () => {
    if (isPremium.value && props.seller?.id) {
        router.visit(route('seller.profile', { id: props.seller.id }));
    } else {
        emits('show-premium');
    }
};

const toggleFollow = async () => {
    if (!props.seller?.id) return;
    if (isCurrentUser.value) return;
    if (!isLoggedIn.value) { openLoginModal(); return; }
    if (followLoading.value) return;
    if (isFollowing.value) return; // "Following" opens dropdown instead; unfollow is in doUnfollow
    followLoading.value = true;
    try {
        const res = await axios.post(route('user.follow', { user: props.seller.id }));
        if (res.data?.success) { isFollowing.value = true; followerCount.value = res.data.followers_count ?? followerCount.value + 1; toast('Following', 'success'); }
        else toast(res.data?.message || 'Could not follow', 'error');
    } catch (err: any) { toast(err.response?.data?.message || 'Something went wrong', 'error'); }
    finally { followLoading.value = false; }
};

const doUnfollow = async () => {
    if (!props.seller?.id || !isFollowing.value) return;
    if (followLoading.value) return;
    followDropdownOpen.value = false;
    followLoading.value = true;
    try {
        const res = await axios.delete(route('user.unfollow', { user: props.seller.id }));
        if (res.data?.success) { isFollowing.value = false; followerCount.value = res.data.followers_count ?? followerCount.value - 1; toast('Unfollowed', 'success'); }
    } catch (err: any) { toast(err.response?.data?.message || 'Something went wrong', 'error'); }
    finally { followLoading.value = false; }
};

function onDocumentClick(e: MouseEvent) {
    const target = e.target as Node;
    const inside = followDropdownRef1.value?.contains(target) || followDropdownRef2.value?.contains(target);
    if (!inside) followDropdownOpen.value = false;
}
onMounted(() => document.addEventListener('click', onDocumentClick));
onUnmounted(() => document.removeEventListener('click', onDocumentClick));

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
const sendContactLoading = ref(false);
const showContactModal = ref(false);
const contactInitialMessage = ref('');

const openContactModal = (initialMessage = '') => {
    contactInitialMessage.value = initialMessage;
    showContactModal.value = true;
};

const handleContactSend = async (message: string, notify: boolean) => {
    if (!isLoggedIn.value) {
        openLoginModal();
        return;
    }
    if (!props.seller?.id || !props.adId) return;
    sendContactLoading.value = true;
    try {
        const res = await axios.post(route('ad.contact-seller', { ad: props.adId }), { message, notify });
        if (res.data?.success) {
            toast('Your message sent to seller!', 'success');
        } else {
            toast(res.data?.message || 'Failed to send message', 'error');
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Failed to send message', 'error');
    } finally {
        sendContactLoading.value = false;
    }
};

const emits = defineEmits<{
    'show-premium': [];
}>();

// Scroll animation for bottom action buttons section
const bottomSectionRef = ref<HTMLElement | null>(null);
const isSectionVisible = ref(false);
const scrollDirection = ref<'up' | 'down'>('down');
let lastScrollY = 0;
let intersectionObserver: IntersectionObserver | null = null;

// Track scroll direction
const handleScroll = () => {
    const currentScrollY = window.scrollY;
    scrollDirection.value = currentScrollY > lastScrollY ? 'down' : 'up';
    lastScrollY = currentScrollY;
};

// Setup Intersection Observer
const setupScrollAnimation = () => {
    if (typeof window === 'undefined' || !bottomSectionRef.value) return;

    // Initialize scroll position
    lastScrollY = window.scrollY;

    // Track scroll direction
    window.addEventListener('scroll', handleScroll, { passive: true });

    // Setup Intersection Observer
    intersectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // Section entering viewport - animate when scrolling down
                    if (scrollDirection.value === 'down') {
                        isSectionVisible.value = true;
                    }
                } else {
                    // Section leaving viewport - reset when scrolling up to allow re-animation
                    if (scrollDirection.value === 'up') {
                        isSectionVisible.value = false;
                    }
                }
            });
        },
        {
            threshold: 0.3,
            rootMargin: '0px',
        }
    );

    intersectionObserver.observe(bottomSectionRef.value);
};

onMounted(() => {
    // Use nextTick to ensure DOM is ready
    setTimeout(() => {
        setupScrollAnimation();
    }, 200);
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('scroll', handleScroll);
    }
    if (intersectionObserver) {
        intersectionObserver.disconnect();
    }
});

// Computed class for animation
const bottomSectionClass = computed(() => {
    const baseClasses = 'relative rounded-xl border border-gray-200 bg-white transition-all duration-[850ms] ease-out';
    if (isSectionVisible.value) {
        return `${baseClasses} opacity-100 translate-y-0`;
    }
    return `${baseClasses} opacity-0 translate-y-[80px]`;
});

</script>

<template>
    <div class="space-y-4 ">


        <!-- Seller Profile Card -->
        <div class="relative mt-10 rounded-xl border border-gray-200 bg-white ">
            <!-- Online status: top right corner of box -->
            <div class="absolute right-3 top-3 z-10 flex items-center gap-2">
                <span :class="isSellerOnline ? 'h-2.5 w-2.5 rounded-full bg-green-500' : 'h-2.5 w-2.5 rounded-full bg-gray-300'" />
                <span class="text-small text-gray-500">
                    {{ isSellerOnline ? 'Online' : 'Offline' }}
                </span>
            </div>
            <!-- Top gradient -->
            <div class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200 rounded-t-xl "></div>

            <div class="-mt-12 px-5 pb-6 text-center">
                <!-- Avatar with online status on the right side of box -->
                <div class="flex items-center justify-between gap-3">
                    <div class="relative inline-block">
                        <img :src="sellerAvatarUrl"
                            :alt="seller?.name || 'Seller'"
                            :class="['h-20 w-20 rounded-full border-1 object-cover shadow-md', isSellerOnline ? 'border-green-300' : 'border-white']"
                            @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />

                    </div>

                </div>

                <!-- Username + Follow -->
                <div class="flex items-center justify-between  pt-2 pb-4 ">
                    <Link :href="seller?.id ? `/seller/${seller.id}` : '#'"
                        class=" text-normal text-blue ml-3 hover:underline">
                        {{ seller?.name || 'Unknown User' }}
                    </Link>

                    <div v-if="!isCurrentUser" ref="followDropdownRef1" class="relative inline-block">
                        <button
                            :disabled="followLoading"
                            @click.stop="isFollowing ? (followDropdownOpen = !followDropdownOpen) : toggleFollow()"
                            :class="isFollowing ? 'rounded-sm border border-blue px-3 py-1 text-small  text-blue ' : 'rounded-sm border border-blue px-4 py-1 text-small text-center  text-blue'">
                            <span>{{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow') }}</span>
                            <svg v-if="isFollowing && !followLoading" class="ml-1 inline h-3.5 w-3.5 text-black-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-if="isFollowing && followDropdownOpen"
                            class="absolute right-0 top-full z-10 mt-1 min-w-[107px] rounded-sm border border-gray-200 bg-white ">
                            <button
                                @click.stop="doUnfollow"
                                class="w-full px-4 py-2 text-left text-small text-black-light">
                                Unfollow
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="mb-4 flex justify-between ">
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
                    class=" mb-2 text-small text-black-light flex w-full items-center justify-center gap-2 rounded-sm border border-blue py-2 ">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M15.0667 16C13.2148 16 11.3852 15.5964 9.57778 14.7893C7.77037 13.9822 6.12593 12.8376 4.64444 11.3556C3.16296 9.87348 2.01867 8.22904 1.21156 6.42222C0.404444 4.61541 0.000592593 2.78578 0 0.933334C0 0.666667 0.0888888 0.444444 0.266667 0.266667C0.444444 0.0888888 0.666667 0 0.933334 0H4.53333C4.74074 0 4.92593 0.0705184 5.08889 0.211555C5.25185 0.352593 5.34815 0.519111 5.37778 0.711111L5.95556 3.82222C5.98519 4.05926 5.97778 4.25926 5.93333 4.42222C5.88889 4.58519 5.80741 4.72593 5.68889 4.84444L3.53333 7.02222C3.82963 7.57037 4.18133 8.09985 4.58844 8.61067C4.99556 9.12148 5.44385 9.61422 5.93333 10.0889C6.39259 10.5481 6.87407 10.9742 7.37778 11.3671C7.88148 11.76 8.41481 12.1191 8.97778 12.4444L11.0667 10.3556C11.2 10.2222 11.3742 10.1224 11.5893 10.056C11.8044 9.98963 12.0154 9.97096 12.2222 10L15.2889 10.6222C15.4963 10.6815 15.6667 10.789 15.8 10.9449C15.9333 11.1007 16 11.2747 16 11.4667V15.0667C16 15.3333 15.9111 15.5556 15.7333 15.7333C15.5556 15.9111 15.3333 16 15.0667 16ZM2.68889 5.33333L4.15556 3.86667L3.77778 1.77778H1.8C1.87407 2.38519 1.97778 2.98519 2.11111 3.57778C2.24444 4.17037 2.43704 4.75556 2.68889 5.33333ZM10.6444 13.2889C11.2222 13.5407 11.8113 13.7407 12.4116 13.8889C13.0119 14.037 13.6154 14.1333 14.2222 14.1778V12.2222L12.1333 11.8L10.6444 13.2889Z"
                            fill="#237CCA" />
                    </svg>
                    {{ maskedPhone }} Click to reveal
                </button>

                <div v-if="fullPhoneNumber && showPhone"
                    class="mb-2 flex w-full items-center justify-center gap-2 rounded-sm border border-gray-300 py-2.5 text-small">
                    <a :href="`tel:${fullPhoneNumber}`" class="text-blue hover:underline">
                        {{ fullPhoneNumber }}
                    </a>
                </div>

                <!-- Online status: green dot + gray text -->


                <!-- Imprint -->
                <button @click="onImprintClick"
                    class="text-small mt-2 flex w-full items-center justify-center gap-2 rounded-sm border border-blue py-2 text-black-light transition-colors">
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
        <div ref="bottomSectionRef" :class="bottomSectionClass">
            <!-- Online status: top right corner of box -->
            <div class="absolute right-3 top-3 z-10 flex items-center gap-2">
                <span :class="isSellerOnline ? 'h-2.5 w-2.5 rounded-full bg-green-500' : 'h-2.5 w-2.5 rounded-full bg-gray-300'" />
                <span class="text-small text-gray-500">
                    {{ isSellerOnline ? 'Online' : 'Offline' }}
                </span>
            </div>
            <!-- Top gradient -->
            <div class="h-25 bg-linear-to-br from-gray-100 via-gray-50 to-gray-200 rounded-t-xl "></div>

            <div class="-mt-12 px-6 pb-3 text-center">
                <!-- Avatar -->
                <div class="flex items-center justify-between gap-3">
                    <div class="relative inline-block">
                        <img :src="sellerAvatarUrl"
                            :alt="seller?.name || 'Seller'"
                            :class="['h-20 w-20 rounded-full border-1 object-cover shadow-md', isSellerOnline ? 'border-green-300' : 'border-white']"
                            @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />

                    </div>

                </div>

                <!-- Username + Follow -->
                <div class="flex items-center justify-between  pt-2 pb-4">
                    <Link v-if="seller?.id" :href="`/seller/${seller.id}`"
                        class="text-normal ml-3 text-blue hover:underline">
                        {{ seller?.name || 'Unknown User' }}
                    </Link>
                    <span v-else class="text-normal text-blue">
                        {{ seller?.name || 'Unknown User' }}
                    </span>

                    <div v-if="!isCurrentUser" ref="followDropdownRef2" class="relative inline-block">
                        <button
                            :disabled="followLoading"
                            @click.stop="isFollowing ? (followDropdownOpen = !followDropdownOpen) : toggleFollow()"
                            :class="isFollowing ? 'rounded-sm border border-blue px-3 py-1 text-small  text-blue ' : 'rounded-sm border border-blue px-4 py-1 text-small text-center  text-blue'">
                            <span>{{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow') }}</span>
                            <svg v-if="isFollowing && !followLoading" class="ml-1 inline h-3.5 w-3.5 text-black-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-if="isFollowing && followDropdownOpen"
                            class="absolute right-0 top-full z-10 mt-1 min-w-[107px] rounded-sm border border-gray-200 bg-white ">
                            <button
                                @click.stop="doUnfollow"
                                class="w-full px-3 py-2 text-left text-small text-black-light">
                                Unfollow
                            </button>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 rounded-lg bg-white py-1">
                    <!-- AED Offer Button -->
                    <AedOfferButton :seller-name="seller?.name"
                        @send="(amount, notify) => console.log('Offer sent:', amount, notify)" />

                    <!-- Contact Button -->
                    <ContactSellerButton :seller-name="seller?.name"
                        @open="openContactModal" />

                    <!-- Quick Questions: open contact modal with question text instead of sending directly -->
                    <QuickQuestions @send="openContactModal" />

                    <!-- Shared contact modal -->
                    <ContactSellerModal v-model:open="showContactModal"
                        :seller-name="seller?.name"
                        :initial-message="contactInitialMessage"
                        @send="handleContactSend" />

                    <!-- Show More Button -->
                    <!-- <button @click="showMoreQuestions = !showMoreQuestions"
                        class="flex mx-auto items-center justify-center gap-2 rounded-4xl border border-gray-300 bg-gray-50 px-2 py-2 mt-3 text-small text-black-light transition-colors hover:bg-gray-100">
                        <span>Show more</span>
                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': showMoreQuestions }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button> -->
                </div>
            </div>
        </div>
    </div>
</template>
