<script setup lang="ts">
import { useLoginModal } from '@/composables/useLoginModal';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { asset } from '@/lib/utils';
import type { AdSeller } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import ContactSellerModal from './ContactSellerModal.vue';

const { openLoginModal } = useLoginModal();
const { route } = useRoute();
const { toast } = useSweetAlert();
const page = usePage();

interface Props {
    seller: AdSeller;
    adId: number;
    phoneNumber?: string | null;
}

const props = defineProps<Props>();

const emits = defineEmits<{
    'show-premium': [];
}>();

const showPhone = ref(false);
const isFollowing = ref(!!props.seller?.is_following);
const followerCount = ref(props.seller?.followers ?? 0);
const followLoading = ref(false);
const followDropdownOpen = ref(false);
const followDropdownRef = ref<HTMLElement | null>(null);
const showContactModal = ref(false);
const contactInitialMessage = ref('');
const sendContactLoading = ref(false);

watch(
    () => [props.seller?.is_following, props.seller?.followers],
    () => {
        isFollowing.value = !!props.seller?.is_following;
        followerCount.value = props.seller?.followers ?? 0;
    },
    { deep: true },
);

const isLoggedIn = computed(() => !!page.props.auth?.user);
const isCurrentUser = computed(() => {
    const uid = page.props.auth?.user?.id;
    return uid != null && String(uid) === String(props.seller?.id);
});

/** Ensure numeric ids for ContactSellerModal (chat API expects integers). */
const sellerIdNumber = computed(() => {
    const id = props.seller?.id;
    const n = id != null ? Number(id) : NaN;
    return Number.isInteger(n) && n > 0 ? n : 0;
});
const adIdNumber = computed(() => {
    const id = props.adId;
    const n = id != null ? Number(id) : NaN;
    return Number.isInteger(n) && n > 0 ? n : 0;
});

const isSellerOnline = computed(() => Boolean(props.seller?.isOnline));
const placeholderAvatar = asset('web/images/no_avatar_mobile.png');

const sellerAvatarUrl = computed(() => {
    const s = props.seller;
    if (!s) return placeholderAvatar;
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    if (s.profile_image_url) {
        const url = s.profile_image_url;
        return url.startsWith('http')
            ? url
            : `${origin}${url.startsWith('/') ? '' : '/'}${url}`;
    }
    if (s.profile_image) {
        const path = String(s.profile_image).replace(/^\//, '');
        return `${origin}/storage/${path}`;
    }
    return placeholderAvatar;
});

// Optional: backend may add is_verified later
const isVerified = computed(() =>
    Boolean((props.seller as { is_verified?: boolean })?.is_verified),
);

// Optional: backend may add reviews_count later
const reviewsCount = computed(
    () => (props.seller as { reviews_count?: number })?.reviews_count ?? 0,
);

const reviewsDisplay = computed(() => {
    const rating = props.seller?.rating?.toFixed(1) ?? '0.0';
    return reviewsCount.value > 0 ? `${rating}(${reviewsCount.value})` : rating;
});

const followersDisplay = computed(() => {
    const n = followerCount.value;
    if (n >= 1000000) return `${(n / 1000000).toFixed(1)}M`;
    if (n >= 1000) return `${(n / 1000).toFixed(1)}k`;
    return String(n);
});

const fullPhoneNumber = computed(
    () => props.phoneNumber || props.seller?.phone || null,
);

const toggleFollow = async () => {
    if (!props.seller?.id) return;
    if (isCurrentUser.value) return;
    if (!isLoggedIn.value) {
        openLoginModal();
        return;
    }
    if (followLoading.value) return;
    if (isFollowing.value) return; // "Following" opens dropdown instead
    followLoading.value = true;
    try {
        const res = await axios.post(
            route('user.follow', { user: props.seller.id }),
        );
        if (res.data?.success) {
            isFollowing.value = true;
            followerCount.value =
                res.data.followers_count ?? followerCount.value + 1;
            toast('Following', 'success');
        } else {
            toast(res.data?.message || 'Could not follow', 'error');
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Something went wrong', 'error');
    } finally {
        followLoading.value = false;
    }
};

const doUnfollow = async () => {
    if (!props.seller?.id || !isFollowing.value) return;
    if (followLoading.value) return;
    followDropdownOpen.value = false;
    followLoading.value = true;
    try {
        const res = await axios.delete(
            route('user.unfollow', { user: props.seller.id }),
        );
        if (res.data?.success) {
            isFollowing.value = false;
            followerCount.value =
                res.data.followers_count ?? followerCount.value - 1;
            toast('Unfollowed', 'success');
        } else {
            toast(res.data?.message || 'Could not unfollow', 'error');
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Something went wrong', 'error');
    } finally {
        followLoading.value = false;
    }
};

function onDocumentClick(e: MouseEvent) {
    const target = e.target as Node;
    if (followDropdownRef.value && !followDropdownRef.value.contains(target)) {
        followDropdownOpen.value = false;
    }
}
onMounted(() => document.addEventListener('click', onDocumentClick));
onUnmounted(() => document.removeEventListener('click', onDocumentClick));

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
        const res = await axios.post(
            route('ad.contact-seller', { ad: props.adId }),
            { message, notify },
        );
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

const onAvatarError = (e: Event) => {
    const el = e.target as HTMLImageElement;
    if (el) el.src = placeholderAvatar;
};

const onCallClick = () => {
    if (fullPhoneNumber.value) {
        showPhone.value = true;
        window.location.href = `tel:${fullPhoneNumber.value}`;
    } else {
        emits('show-premium');
    }
};
</script>

<template>
    <h3 class="text-normal text-black-dark mb-3 font-medium">
        Seller Information
    </h3>

    <div
        class="border-gray-darker rounded-xl border bg-gradient-to-br from-[#EFF9FF] to-[#FFFFFF] p-4"
    >
        <div class="flex items-center gap-3">
            <!-- Avatar -->
            <div class="relative shrink-0">
                <img
                    :src="sellerAvatarUrl"
                    :alt="seller?.name || 'Seller'"
                    class="h-16 w-16 rounded-full object-cover"
                    @error="onAvatarError"
                />
                <span
                    v-if="isSellerOnline"
                    class="absolute right-0 bottom-0 h-3 w-3 rounded-full border-2 border-white bg-green-500"
                />
            </div>

            <!-- Content -->
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-1.5">
                    <Link
                        v-if="seller?.id"
                        :href="route('seller.profile', { id: seller.id })"
                        class="text-black-dark font-medium hover:underline"
                    >
                        {{ seller?.name || 'Unknown User' }}
                    </Link>
                    <span v-else class="text-black-dark font-medium">
                        {{ seller?.name || 'Unknown User' }}
                    </span>
                    <span
                        v-if="isVerified"
                        class="flex h-4 w-4 items-center justify-center rounded-full bg-green-500"
                    >
                        <svg
                            width="14"
                            height="14"
                            viewBox="0 0 14 14"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M8.38758 0.454134L9.20062 1.04921C9.33452 1.14723 9.4903 1.21198 9.65395 1.23736L10.6499 1.39051C11.1426 1.46652 11.5982 1.69752 11.9507 2.05001C12.3032 2.40249 12.5343 2.85811 12.6103 3.35077L12.7626 4.34752C12.7879 4.51117 12.8527 4.66694 12.9507 4.80083L13.5458 5.61294C13.8409 6.01523 14 6.50111 14 7C14 7.49889 13.8409 7.98477 13.5458 8.38706L12.9507 9.19917C12.8531 9.33329 12.7886 9.48863 12.7626 9.65248L12.6094 10.6484C12.5335 11.1413 12.3024 11.5972 11.9497 11.9499C11.5971 12.3025 11.1411 12.5336 10.6481 12.6095L9.6522 12.7626C9.48835 12.7887 9.333 12.8531 9.19887 12.9508L8.38671 13.5459C7.9844 13.8409 7.49848 14 6.99956 14C6.50065 14 6.01473 13.8409 5.61242 13.5459L4.80026 12.9508C4.66613 12.8531 4.51077 12.7887 4.34692 12.7626L3.35098 12.6095C2.85829 12.5335 2.40264 12.3025 2.05013 11.95C1.69763 11.5975 1.46661 11.1419 1.39059 10.6492L1.23744 9.65335C1.21141 9.48951 1.14693 9.33416 1.04928 9.20004L0.454162 8.38793C0.159094 7.98565 0 7.49976 0 7.00088C0 6.50199 0.159094 6.0161 0.454162 5.61382L1.04928 4.80171C1.1473 4.66782 1.21206 4.51205 1.23744 4.3484L1.39059 3.35077C1.46661 2.85811 1.69763 2.40249 2.05013 2.05001C2.40264 1.69752 2.85829 1.46652 3.35098 1.39051L4.3478 1.23736C4.51145 1.21198 4.66723 1.14723 4.80113 1.04921L5.61329 0.454134C6.0156 0.159084 6.50152 0 7.00044 0C7.49935 0 7.98527 0.159084 8.38758 0.454134ZM6.39044 1.51127L5.57916 2.10635C5.27411 2.32953 4.91997 2.47628 4.54646 2.53428L3.55139 2.68655C3.33425 2.71993 3.13342 2.82168 2.97808 2.97702C2.82273 3.13235 2.72098 3.33317 2.6876 3.55029L2.53532 4.54443C2.47731 4.91791 2.33056 5.27203 2.10736 5.57706L1.51224 6.38917C1.38268 6.56615 1.31284 6.77979 1.31284 6.99913C1.31284 7.21846 1.38268 7.4321 1.51224 7.60908L2.10736 8.42031C2.3314 8.72485 2.47843 9.07928 2.53532 9.45295L2.6876 10.448C2.75586 10.8934 3.10593 11.2434 3.55139 11.3117L4.54558 11.464C4.91909 11.522 5.27324 11.6687 5.57829 11.8919L6.39044 12.487C6.75276 12.7539 7.24724 12.7539 7.61043 12.487L8.42171 11.8919C8.72676 11.6687 9.08091 11.522 9.45442 11.464L10.4495 11.3117C10.6666 11.2783 10.8675 11.1766 11.0228 11.0212C11.1781 10.8659 11.2799 10.6651 11.3133 10.448L11.4656 9.45382C11.5236 9.08034 11.6703 8.72622 11.8935 8.42119L12.4886 7.60908C12.6182 7.4321 12.688 7.21846 12.688 6.99913C12.688 6.77979 12.6182 6.56615 12.4886 6.38917L11.8935 5.57794C11.6703 5.27291 11.5236 4.91878 11.4656 4.5453L11.3133 3.55029C11.2799 3.33317 11.1781 3.13235 11.0228 2.97702C10.8675 2.82168 10.6666 2.71993 10.4495 2.68655L9.45529 2.53428C9.08178 2.47628 8.72764 2.32953 8.42259 2.10635L7.61043 1.51127C7.43344 1.38172 7.21979 1.31188 7.00044 1.31188C6.78109 1.31188 6.56744 1.38172 6.39044 1.51127ZM9.871 5.93236L6.58911 9.21404C6.46604 9.33695 6.29921 9.40599 6.12527 9.40599C5.95133 9.40599 5.7845 9.33695 5.66143 9.21404L4.12988 7.68259C4.01379 7.5582 3.95055 7.39359 3.95349 7.22347C3.95643 7.05336 4.02532 6.89103 4.14563 6.77072C4.26595 6.65041 4.42829 6.58153 4.59841 6.57859C4.76854 6.57565 4.93316 6.63889 5.05756 6.75497L6.12527 7.82261L8.94332 5.00474C9.06772 4.88866 9.23234 4.82542 9.40246 4.82836C9.57259 4.8313 9.73493 4.90018 9.85524 5.02049C9.97556 5.1408 10.0444 5.30313 10.0474 5.47324C10.0503 5.64336 9.98708 5.80797 9.871 5.93236Z"
                                fill="#17B782"
                            />
                        </svg>
                    </span>
                </div>
                <p v-if="isVerified" class="text-xsmall text-pcity mt-0.5">
                    Verified Dealer
                </p>
                <div
                    class="text-xsmall mt-1.5 flex items-center gap-4 text-icity"
                >
                    <span class="flex items-center gap-1">
                        <svg
                            class="h-3.5 w-3.5 text-amber-400"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                            />
                        </svg>
                        {{ reviewsDisplay }}
                    </span>
                    <span class="flex items-center gap-1 text-icity">
                        <svg
                            width="9"
                            height="12"
                            viewBox="0 0 9 12"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M8.5 10.7857V9.64289C8.5 9.03668 8.25918 8.4553 7.83053 8.02665C7.40188 7.59799 6.8205 7.35718 6.21429 7.35718H2.78571C2.17951 7.35718 1.59812 7.59799 1.16947 8.02665C0.740816 8.4553 0.5 9.03668 0.5 9.64289V10.7857"
                                stroke="#89A1B6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M4.5 5.07143C5.76237 5.07143 6.78572 4.04808 6.78572 2.78571C6.78572 1.52335 5.76237 0.5 4.5 0.5C3.23764 0.5 2.21429 1.52335 2.21429 2.78571C2.21429 4.04808 3.23764 5.07143 4.5 5.07143Z"
                                stroke="#89A1B6"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        {{ followersDisplay }} followers
                    </span>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-4 flex flex-col gap-2">
            <div class="flex gap-2">
                <button
                    @click="openContactModal('')"
                    class="text-small text-pcity flex flex-1 items-center justify-center gap-2 rounded-sm border border-gray-normal px-4 py-1.5 "
                >
                    <svg
                        width="16"
                        height="15"
                        viewBox="0 0 16 15"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M4.63889 4.57353H10.8611M4.63889 7.63235H9.30556M12.4167 0.75C13.0355 0.75 13.629 0.991701 14.0666 1.42193C14.5042 1.85216 14.75 2.43568 14.75 3.04412V9.16176C14.75 9.7702 14.5042 10.3537 14.0666 10.784C13.629 11.2142 13.0355 11.4559 12.4167 11.4559H8.52778L4.63889 13.75V11.4559H3.08333C2.46449 11.4559 1.871 11.2142 1.43342 10.784C0.995833 10.3537 0.75 9.7702 0.75 9.16176V3.04412C0.75 2.43568 0.995833 1.85216 1.43342 1.42193C1.871 0.991701 2.46449 0.75 3.08333 0.75H12.4167Z"
                            stroke="#737373"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>

                    Message
                </button>
                <button
                    @click="onCallClick"
                    class="text-small flex flex-1 items-center justify-center gap-2 rounded-sm bgc-orange px-4 py-1.5  text-white"
                >
                    <svg
                        width="13"
                        height="13"
                        viewBox="0 0 13 13"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M12.2417 13C10.737 13 9.25046 12.6721 7.78194 12.0163C6.31343 11.3606 4.97731 10.4306 3.77361 9.22639C2.56991 8.0222 1.64017 6.68609 0.984389 5.21806C0.328611 3.75002 0.000481481 2.26344 0 0.758333C0 0.541667 0.0722222 0.361111 0.216667 0.216667C0.361111 0.0722222 0.541667 0 0.758333 0H3.68333C3.85185 0 4.00232 0.0572962 4.13472 0.171889C4.26713 0.286481 4.34537 0.421778 4.36944 0.577778L4.83889 3.10556C4.86296 3.29815 4.85694 3.46065 4.82083 3.59306C4.78472 3.72546 4.71852 3.83981 4.62222 3.93611L2.87083 5.70555C3.11157 6.15093 3.39733 6.58113 3.72811 6.99617C4.05889 7.4112 4.42313 7.81156 4.82083 8.19722C5.19398 8.57037 5.58519 8.91656 5.99444 9.23578C6.4037 9.555 6.83704 9.84678 7.29444 10.1111L8.99167 8.41389C9.1 8.30556 9.24156 8.22443 9.41633 8.1705C9.59111 8.11657 9.76252 8.10141 9.93056 8.125L12.4222 8.63056C12.5907 8.6787 12.7292 8.76609 12.8375 8.89272C12.9458 9.01935 13 9.16067 13 9.31667V12.2417C13 12.4583 12.9278 12.6389 12.7833 12.7833C12.6389 12.9278 12.4583 13 12.2417 13Z"
                            fill="white"
                        />
                    </svg>

                    Call Now
                </button>
            </div>
            <div
                v-if="!isCurrentUser"
                ref="followDropdownRef"
                class="relative w-full"
            >
                <button
                    :disabled="followLoading"
                    @click.stop="isFollowing ? (followDropdownOpen = !followDropdownOpen) : toggleFollow()"
                    class="text-small text-pcity flex w-full items-center justify-center gap-2 rounded-sm border border-gray-normal px-4 py-1.5"
                >
                    <svg
                        class="h-3 w-3"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4v16m8-8H4"
                        />
                    </svg>
                    {{
                        followLoading
                            ? '...'
                            : isFollowing
                              ? 'Following'
                              : 'Follow Seller'
                    }}
                    <svg
                        v-if="isFollowing && !followLoading"
                        class="ml-1 h-3.5 w-3.5 text-black-light"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 9l-7 7-7-7"
                        />
                    </svg>
                </button>
                <div
                    v-if="isFollowing && followDropdownOpen"
                    class="absolute left-0 right-0 top-full z-10 mt-1 rounded-sm border border-gray-200 bg-white shadow-md"
                >
                    <button
                        @click.stop="doUnfollow"
                        class="w-full px-4 py-2.5 text-left text-small text-black-light hover:bg-gray-50"
                    >
                        Unfollow
                    </button>
                </div>
            </div>
        </div>

        <ContactSellerModal
            v-model:open="showContactModal"
            :seller-name="seller?.name"
            :seller-id="sellerIdNumber"
            :ad-id="adIdNumber"
            :initial-message="contactInitialMessage"
        />
    </div>

    <!-- Safety Tips -->
    <div class="mt-6 rounded-xl border border-dark-green bg-[#0ACF83]/5 p-4">
        <!-- Header -->
        <div class="mb-4 flex items-center gap-2">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bgc-dark-green">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.01384 1.55863C6.70682 1.55863 6.4028 1.61911 6.11915 1.7366C5.8355 1.85409 5.57776 2.0263 5.36067 2.2434C5.14357 2.4605 4.97135 2.71823 4.85386 3.00189C4.73637 3.28554 4.6759 3.58956 4.6759 3.89658C4.6759 4.2036 4.73637 4.50762 4.85386 4.79127C4.97135 5.07493 5.14357 5.33266 5.36067 5.54976C5.57776 5.76686 5.8355 5.93907 6.11915 6.05656C6.4028 6.17406 6.70682 6.23453 7.01384 6.23453C7.63391 6.23453 8.22857 5.98821 8.66702 5.54976C9.10547 5.11131 9.35179 4.51664 9.35179 3.89658C9.35179 3.27652 9.10547 2.68185 8.66702 2.2434C8.22857 1.80495 7.63391 1.55863 7.01384 1.55863ZM3.11726 3.89658C3.11726 2.86314 3.5278 1.87203 4.25855 1.14128C4.9893 0.410531 5.98041 0 7.01384 0C8.04728 0 9.03839 0.410531 9.76914 1.14128C10.4999 1.87203 10.9104 2.86314 10.9104 3.89658C10.9104 4.93002 10.4999 5.92113 9.76914 6.65188C9.03839 7.38263 8.04728 7.79316 7.01384 7.79316C5.98041 7.79316 4.9893 7.38263 4.25855 6.65188C3.5278 5.92113 3.11726 4.93002 3.11726 3.89658ZM1.88049 12.1581C1.62877 12.4776 1.55863 12.7192 1.55863 12.8587C1.55863 12.9538 1.58747 13.0543 1.75736 13.1907C1.95141 13.3466 2.28885 13.5079 2.80476 13.6443C3.8319 13.917 5.30792 14.0277 7.01384 14.0277C7.18685 14.0277 7.35778 14.0264 7.52663 14.0238C7.73332 14.021 7.93265 14.1004 8.08078 14.2446C8.2289 14.3888 8.31368 14.5859 8.31647 14.7926C8.31926 14.9993 8.23983 15.1986 8.09565 15.3467C7.95148 15.4949 7.75436 15.5796 7.54768 15.5824C7.37103 15.585 7.19309 15.5863 7.01384 15.5863C5.27675 15.5863 3.63551 15.4772 2.40575 15.1515C1.79399 14.9894 1.21807 14.7571 0.781654 14.4064C0.31952 14.0355 0 13.5172 0 12.8587C0 12.2454 0.278995 11.6718 0.657743 11.1918C1.04272 10.7047 1.575 10.2566 2.19923 9.87471C3.44847 9.1141 5.14738 8.57248 7.01384 8.57248C7.36246 8.57248 7.70432 8.59066 8.03942 8.62703C8.24498 8.64883 8.43344 8.7514 8.56337 8.91217C8.6933 9.07293 8.75404 9.27873 8.73224 9.48428C8.71043 9.68983 8.60786 9.8783 8.4471 10.0082C8.28633 10.1382 8.08054 10.1989 7.87499 10.1771C7.59391 10.1464 7.30687 10.1311 7.01384 10.1311C5.43729 10.1311 4.01893 10.5909 3.01128 11.2058C2.50706 11.5128 2.12597 11.8464 1.88049 12.1581ZM12.7153 9.39154C12.5555 9.33829 12.3827 9.33829 12.2228 9.39154L9.88484 10.1709C9.7296 10.2226 9.59457 10.3218 9.49889 10.4546C9.40322 10.5873 9.35175 10.7468 9.35179 10.9104V12.2127C9.35168 13.0462 9.65897 13.8506 10.2149 14.4717C10.7707 15.0929 11.5362 15.4872 12.3646 15.5793C12.4348 15.5871 12.5044 15.5871 12.5735 15.5793C13.402 15.4872 14.1674 15.0929 14.7233 14.4717C15.2791 13.8506 15.5864 13.0462 15.5863 12.2127V10.9104C15.5864 10.7468 15.5349 10.5873 15.4392 10.4546C15.3435 10.3218 15.2085 10.2226 15.0533 10.1709L12.7153 9.39154ZM10.9104 12.2127V11.4723L12.4691 10.9525L14.0277 11.4723V12.2127C14.0277 13.1221 13.3614 13.8882 12.4691 14.0215C12.0357 13.9568 11.64 13.7388 11.3539 13.4069C11.0679 13.0751 10.9105 12.6516 10.9104 12.2134V12.2127Z" fill="white"/>
                </svg>

            </div>
            <span class="font-medium text-large text-dark-green">Safety Tips</span>
            <svg width="12" height="12 " viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5.5 10.5C8.26142 10.5 10.5 8.26142 10.5 5.5C10.5 2.73858 8.26142 0.5 5.5 0.5C2.73858 0.5 0.5 2.73858 0.5 5.5C0.5 8.26142 2.73858 10.5 5.5 10.5Z" stroke="#17B782" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5.5 7.5V5.5M5.5 3.5H5.505" stroke="#17B782" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

        </div>
        <!-- Content - Bulleted list -->
        <ul class="space-y-2 text-xsmall w-64 mx-auto  text-black-light">
            <li class="list-disc">Meet the seller in a safe public place</li>
            <li class="list-disc">Check the item before you buy</li>
            <li class="list-disc">Pay only after collecting the item</li>
            <li class="list-disc">Never share your personal or banking details</li>
        </ul>
    </div>
</template>
