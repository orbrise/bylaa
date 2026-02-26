<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useLoginModal } from '@/composables/useLoginModal';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';
import CategoryMobileHeader from '@/components/web/general/CategoryMobileHeader.vue';

interface UserData {
    id?: string | number;
    name?: string;
    location?: string;
    city?: string | null;
    country?: string | null;
    profilePicture?: string;
    profile_image?: string;
    profile_image_url?: string;
    followers?: number;
    following?: number;
    is_following?: boolean;
    registered?: string;
    description?: string;
    company?: string;
    contactPerson?: string;
    address?: string;
    fullDescription?: string;
    imprint?: string;
}

const props = defineProps<{ userData?: UserData }>();
const page = usePage();
const { openLoginModal } = useLoginModal();
const { toast } = useSweetAlert();
const { route } = useRoute();

const isFollowing = ref(!!props.userData?.is_following);
const followerCount = ref(props.userData?.followers ?? 0);
const followLoading = ref(false);
const followDropdownOpen = ref(false);
const followDropdownRef = ref<HTMLElement | null>(null);

watch(
    () => [props.userData?.is_following, props.userData?.followers],
    () => {
        isFollowing.value = !!props.userData?.is_following;
        followerCount.value = props.userData?.followers ?? 0;
    },
    { deep: true },
);

const isLoggedIn = computed(() => !!page.props.auth?.user);
const isCurrentUser = computed(() => {
    const uid = page.props.auth?.user?.id;
    return uid != null && props.userData?.id != null && String(uid) === String(props.userData.id);
});

const toggleFollow = async () => {
    if (!props.userData?.id) return;
    if (isCurrentUser.value) return;
    if (!isLoggedIn.value) {
        openLoginModal();
        return;
    }
    if (followLoading.value) return;
    if (isFollowing.value) return;
    followLoading.value = true;
    try {
        const res = await axios.post(route('user.follow', { user: props.userData.id }));
        if (res.data?.success) {
            isFollowing.value = true;
            followerCount.value = res.data.followers_count ?? followerCount.value + 1;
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
    if (!props.userData?.id || !isFollowing.value) return;
    if (followLoading.value) return;
    followDropdownOpen.value = false;
    followLoading.value = true;
    try {
        const res = await axios.delete(route('user.unfollow', { user: props.userData.id }));
        if (res.data?.success) {
            isFollowing.value = false;
            followerCount.value = res.data.followers_count ?? followerCount.value - 1;
            toast('Unfollowed', 'success');
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Something went wrong', 'error');
    } finally {
        followLoading.value = false;
    }
};

function onDocumentClick(e: MouseEvent) {
    if (followDropdownRef.value && !followDropdownRef.value.contains(e.target as Node)) {
        followDropdownOpen.value = false;
    }
}
onMounted(() => document.addEventListener('click', onDocumentClick));
onUnmounted(() => document.removeEventListener('click', onDocumentClick));

const placeholderAvatar = asset('web/images/no_avatar_mobile.png');
const data = computed(() => props.userData ?? ({ name: '—' } as UserData));

const avatarUrl = computed(() => {
    const u = data.value;
    if (!u) return placeholderAvatar;
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    if (u.profile_image_url) {
        const url = u.profile_image_url;
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`;
    }
    if (u.profilePicture) {
        const url = u.profilePicture;
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`;
    }
    if (u.profile_image) {
        const path = String(u.profile_image).replace(/^\//, '');
        return `${origin}/storage/${path}`;
    }
    return placeholderAvatar;
});

const locationCityAndCountry = computed(() => {
    const city = data.value?.city;
    const country = data.value?.country;
    if (city && country) return `${city}, ${country}`;
    if (city) return city;
    if (country) return country;
    // Fallback: parse location string, strip leading numbers from parts
    const loc = data.value?.location;
    if (!loc) return '';
    const parts = loc.split(',').map((p) => p.trim()).filter((p) => p);
    if (parts.length === 0) return '';
    const lastTwo = parts.slice(-2).map((p) => p.replace(/^(?:No\.?\s*|#\s*)?[\d\s\-\.\/]+/i, '').trim()).filter((p) => p);
    return lastTwo.join(', ') || '';
});

const followersDisplay = computed(() => {
    const n = followerCount.value;
    if (n >= 1000000) return `${(n / 1000000).toFixed(1)}M`;
    if (n >= 1000) return `${(n / 1000).toFixed(1)}k`;
    return String(n);
});

const activeTab = ref('profile');
const tabs = [
    { id: 'profile', name: 'Profile', icon: 'profile' },
    { id: 'favourites', name: 'Favourites', icon: 'heart' },
    { id: 'reviews', name: 'Reviews', icon: 'star' },
    { id: 'imprint', name: 'Imprint', icon: 'document' },
];
</script>

<template>
    <div class="md:hidden">
        <!-- Header: Profile title + back button -->
        <CategoryMobileHeader
            category-name="Profile"
            :use-history-back="true"
        />

        <div class="pt-6 pb-20 px-4">
            <!-- Card 1: Avatar + Info + Follow -->
            <div v-if="data" class="bg-white rounded-lg border border-gray-normal p-4 mb-6">
                <div class="flex gap-3">
                    <!-- Avatar (left) -->
                    <div class="shrink-0">
                        <div class="w-18 h-18 rounded-full overflow-hidden bg-gray-100">
                            <img
                                :src="avatarUrl"
                                :alt="data.name"
                                class="w-full h-full object-cover"
                                @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar }"
                            />
                        </div>
                    </div>
                    <!-- Info (right) -->
                    <div class="min-w-0 flex-1">
                        <h2 class="text-nsmall font-medium text-black-dark mb-1">
                            {{ data.name || 'Unknown User' }}
                        </h2>
                        <div v-if="locationCityAndCountry" class="flex items-center gap-1.5 text-pcity text-xsmall mb-1.5">
                            <svg width="12" height="12" viewBox="0 0 10 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.80042 0.800415C5.86109 0.800518 6.8785 1.22132 7.62854 1.97131C8.37869 2.72146 8.80042 3.73955 8.80042 4.80042C8.80025 6.43281 7.78697 7.9868 6.70471 9.17053C6.17066 9.75465 5.63515 10.2322 5.23303 10.5631C5.06027 10.7053 4.911 10.8178 4.79944 10.902C4.68794 10.8178 4.53925 10.705 4.36682 10.5631C3.9647 10.2322 3.42919 9.75465 2.89514 9.17053C1.81292 7.98681 0.800577 6.43277 0.800415 4.80042C0.800415 3.73955 1.22117 2.72146 1.97131 1.97131C2.72146 1.22117 3.73955 0.800415 4.80042 0.800415ZM4.80042 2.74963C4.25672 2.74963 3.73467 2.96577 3.35022 3.35022C2.96577 3.73467 2.74963 4.25672 2.74963 4.80042C2.74974 5.34392 2.96592 5.86529 3.35022 6.24963C3.73467 6.63408 4.25672 6.85022 4.80042 6.85022C5.34397 6.85012 5.86528 6.63399 6.24963 6.24963C6.63399 5.86528 6.85012 5.34397 6.85022 4.80042C6.85022 4.25672 6.63408 3.73467 6.24963 3.35022C5.86529 2.96592 5.34392 2.74974 4.80042 2.74963Z" stroke="#FF7262" stroke-width="0.8"/>
                        <path d="M9.20002 4.80002C9.20002 8.37502 4.80002 11.4 4.80002 11.4C4.80002 11.4 0.400024 8.37502 0.400024 4.80002C0.400024 3.63307 0.863595 2.51391 1.68875 1.68875C2.51391 0.863595 3.63307 0.400024 4.80002 0.400024C5.96698 0.400024 7.08613 0.863595 7.91129 1.68875C8.73645 2.51391 9.20002 3.63307 9.20002 4.80002Z" stroke="#FF7262" stroke-width="0.8"/>
                        <path d="M6.45002 4.80002C6.45002 5.23763 6.27619 5.65732 5.96675 5.96675C5.65732 6.27619 5.23763 6.45002 4.80002 6.45002C4.36242 6.45002 3.94273 6.27619 3.6333 5.96675C3.32386 5.65732 3.15002 5.23763 3.15002 4.80002C3.15002 4.36242 3.32386 3.94273 3.6333 3.6333C3.94273 3.32386 4.36242 3.15002 4.80002 3.15002C5.23763 3.15002 5.65732 3.32386 5.96675 3.6333C6.27619 3.94273 6.45002 4.36242 6.45002 4.80002Z" stroke="#FF7262" stroke-width="0.8"/>
                        </svg>

                            <span>{{ locationCityAndCountry }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-pcity text-xsmall">
                            <svg width="12" height="12" viewBox="0 0 11 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.30553 11.75V10.5278C9.30553 9.87951 9.048 9.25775 8.58957 8.79933C8.13115 8.34091 7.5094 8.08337 6.8611 8.08337H3.19444C2.54613 8.08337 1.92438 8.34091 1.46596 8.79933C1.00754 9.25775 0.75 9.87951 0.75 10.5278V11.75" stroke="#7B7BFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.02775 5.63888C6.37778 5.63888 7.47219 4.54446 7.47219 3.19444C7.47219 1.84441 6.37778 0.75 5.02775 0.75C3.67773 0.75 2.58331 1.84441 2.58331 3.19444C2.58331 4.54446 3.67773 5.63888 5.02775 5.63888Z" stroke="#7B7BFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                            <span>{{ followersDisplay }} followers</span>
                        </div>
                    </div>
                </div>
                 <!-- Follow button -->
                 <div v-if="!isCurrentUser" ref="followDropdownRef" class="relative mt-6">
                            <button
                                :disabled="followLoading"
                                @click.stop="isFollowing ? (followDropdownOpen = !followDropdownOpen) : toggleFollow()"
                                class="w-full py-2 rounded-md bgc-orange text-white text-small "
                            >
                                {{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow this user') }}
                            </button>
                            <div
                                v-if="isFollowing && followDropdownOpen"
                                class="absolute left-0 right-0 top-full z-10 mt-1 rounded-lg border border-gray-200 bg-white py-1 shadow-sm"
                            >
                                <button
                                    @click.stop="doUnfollow"
                                    class="w-full px-4 py-2 text-left text-small text-black-light"
                                >
                                    Unfollow
                                </button>
                            </div>
                        </div>
            </div>


            <!-- Card 2: Tabs -->
            <div class="bg-white rounded-lg border border-gray-normal overflow-hidden">
                <!-- Tab headers -->
                <div class="flex border-b border-gray-200">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="activeTab = tab.id"
                        :class="[
                            'flex-1 flex flex-col items-center justify-center gap-1 py-3 px-2 text-xsmall  transition-colors relative',
                            activeTab === tab.id ? 'text-orange' : 'text-pcity',
                        ]"
                    >
                        <!-- Profile: person silhouette -->
                        <svg v-if="tab.icon === 'profile'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <!-- Favourites: heart outline -->
                        <svg v-else-if="tab.icon === 'heart'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        </svg>
                        <!-- Reviews: star outline -->
                        <svg v-else-if="tab.icon === 'star'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                        <!-- Imprint: document outline -->
                        <svg v-else-if="tab.icon === 'document'" class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                        <span>{{ tab.name }}</span>
                        <div
                            v-if="activeTab === tab.id"
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-600"
                        />
                    </button>
                </div>

                <!-- Tab content -->
                <div class="p-4">
                    <!-- Profile tab -->
                    <div v-show="activeTab === 'profile'" class="space-y-3">
                        <div v-if="data.company">
                            <p class="text-black-dark text-small font-medium">Company:</p>
                            <p class="text-black-light text-small">{{ data.company }}</p>
                        </div>
                        <div v-if="data.contactPerson">
                            <p class="text-black-dark text-small font-medium">Contact person:</p>
                            <p class="text-black-light text-small">{{ data.contactPerson }}</p>
                        </div>
                        <div v-if="data.location">
                            <p class="text-black-dark text-small font-medium">Location:</p>
                            <p class="text-black-light text-small">{{ data.location }}</p>
                        </div>
                        <div v-if="data.fullDescription" class="mt-4">
                            <p class="text-black-dark text-small font-medium mb-1">Description</p>
                            <p class="text-black-light text-small whitespace-pre-wrap">{{ data.fullDescription }}</p>
                        </div>
                        <p
                            v-if="!data.company && !data.contactPerson && !data.address && !data.location && !data.fullDescription"
                            class="text-black-light text-small"
                        >
                            No profile information available.
                        </p>
                    </div>

                    <!-- Favourites tab -->
                    <div v-show="activeTab === 'favourites'" class="py-4">
                        <p class="text-black-light text-small">Favourites will be shown here.</p>
                    </div>

                    <!-- Reviews tab -->
                    <div v-show="activeTab === 'reviews'" class="py-4">
                        <p class="text-black-light text-small">Reviews will be shown here.</p>
                    </div>

                    <!-- Imprint tab -->
                    <div v-show="activeTab === 'imprint'" class="py-2">
                        <h3 class="text-normal font-medium text-blue mb-3">{{ data.name }}</h3>
                        <div v-if="data.imprint" class="text-black-light text-small whitespace-pre-wrap">
                            {{ data.imprint }}
                        </div>
                        <p v-else class="text-black-light text-small">No imprint information available.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
