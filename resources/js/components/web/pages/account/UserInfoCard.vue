<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { useRoute } from '@/composables/useRoute';
import UserProfileSection from './UserProfileSection.vue';
import { asset } from '@/lib/utils';
const { route } = useRoute();
const page = usePage();
const user = computed(() => page.props.auth?.user);

const userName = computed(() => user.value?.name || 'User');
const userEmail = computed(() => user.value?.email || '');

// Profile image URL comes from server (HandleInertiaRequests + User.profile_image_url)
const profileImageUrl = computed(() => (user.value as { profile_image_url?: string } | undefined)?.profile_image_url ?? null);

// Subscription data
const activeSubscription = computed(() => user.value?.active_subscription);
const subscription = computed(() => activeSubscription.value?.subscription);
const isPremium = computed(() => {
    return activeSubscription.value &&
        subscription.value &&
        parseFloat(activeSubscription.value.price || 0) > 0;
});

// Remaining time calculation
const remainingTime = ref({ months: 0, days: 0, hours: 0 });
let timeInterval: ReturnType<typeof setInterval> | null = null;

const calculateRemainingTime = () => {
    if (!activeSubscription.value?.end_date) {
        remainingTime.value = { months: 0, days: 0, hours: 0 };
        return;
    }

    const endDate = new Date(activeSubscription.value.end_date);
    const now = new Date();
    const diff = endDate.getTime() - now.getTime();

    if (diff <= 0) {
        remainingTime.value = { months: 0, days: 0, hours: 0 };
        return;
    }

    const totalDays = Math.floor(diff / (1000 * 60 * 60 * 24));
    const months = Math.floor(totalDays / 30);
    const days = totalDays % 30;
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));

    remainingTime.value = { months, days, hours };
};

onMounted(() => {
    calculateRemainingTime();
    // Update every hour
    timeInterval = setInterval(calculateRemainingTime, 60 * 60 * 1000);
});

onUnmounted(() => {
    if (timeInterval) {
        clearInterval(timeInterval);
    }
});

const formatRemainingTime = computed(() => {
    const { months, days, hours } = remainingTime.value;
    const parts: string[] = [];

    if (months > 0) {
        parts.push(`${months} ${months === 1 ? 'month' : 'months'}`);
    }
    if (days > 0) {
        parts.push(`${days} ${days === 1 ? 'day' : 'days'}`);
    }
    if (hours > 0 || parts.length === 0) {
        parts.push(`${hours} ${hours === 1 ? 'hour' : 'hours'}`);
    }

    return parts.join(', ');
});

// Format subscription end date and time: "02 feb 2025 12:00 AM"
const formattedEndDate = computed(() => {
    if (!activeSubscription.value?.end_date) {
        return '—';
    }

    const endDate = new Date(activeSubscription.value.end_date);

    // Format: "02 feb 2025 12:00 AM"
    const day = endDate.getDate().toString().padStart(2, '0');
    const monthNames = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];
    const month = monthNames[endDate.getMonth()];
    const year = endDate.getFullYear();

    // Format time as 12-hour with AM/PM
    let hours = endDate.getHours();
    const minutes = endDate.getMinutes().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; // 0 should be 12
    const time = `${hours.toString().padStart(2, '0')}:${minutes} ${ampm}`;

    return `${day} ${month} ${year} ${time}`;
});
</script>

<template>
    <div class="bg-white rounded-lg  border border-gray-200 overflow-hidden">
        <!-- Premium banner (image) / Upgrade strip below when not premium -->
            <div v-if="isPremium"
                class="relative min-h-20 overflow-hidden rounded-t-xl bg-cover bg-center bg-no-repeat"
                role="img"
                aria-label="Profile banner"
                :style="{ backgroundImage: `url('${asset('web/images/profileimage.png')}')` }"
            >
                <div
                    v-if="isPremium"
                    class="absolute inset-0 flex flex-col items-center justify-center gap-2  px-2 py-4"
                >
                    <div class="flex items-center justify-center gap-1.5">
                        <svg width="19" height="25" viewBox="0 0 19 25" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.73906 13.9286L7.77813 10.5357L5.04688 8.33333H8.43125L9.5 5L10.5687 8.33333H13.9531L11.1922 10.5357L12.2312 13.9286L9.5 11.8155L6.73906 13.9286ZM2.375 25V15.8036C1.62292 14.9702 1.03906 14.0179 0.623438 12.9464C0.207813 11.875 0 10.7341 0 9.52381C0 6.86508 0.920312 4.61309 2.76094 2.76786C4.60156 0.922619 6.84792 0 9.5 0C12.1521 0 14.3984 0.922619 16.2391 2.76786C18.0797 4.61309 19 6.86508 19 9.52381C19 10.7341 18.7922 11.875 18.3766 12.9464C17.9609 14.0179 17.3771 14.9702 16.625 15.8036V25L9.5 22.619L2.375 25ZM9.5 16.6667C11.4792 16.6667 13.1615 15.9722 14.5469 14.5833C15.9323 13.1944 16.625 11.5079 16.625 9.52381C16.625 7.53968 15.9323 5.85317 14.5469 4.46429C13.1615 3.0754 11.4792 2.38095 9.5 2.38095C7.52083 2.38095 5.83854 3.0754 4.45312 4.46429C3.06771 5.85317 2.375 7.53968 2.375 9.52381C2.375 11.5079 3.06771 13.1944 4.45312 14.5833C5.83854 15.9722 7.52083 16.6667 9.5 16.6667ZM4.75 21.4583L9.5 20.2381L14.25 21.4583V17.7679C13.5573 18.1647 12.81 18.4774 12.008 18.706C11.206 18.9345 10.37 19.0484 9.5 19.0476C8.62996 19.0468 7.79356 18.9325 6.99081 18.7048C6.18806 18.477 5.44112 18.1651 4.75 17.769V21.4583Z" fill="#237CCA"/>
</svg>

                        <span class="text-normal xxl:text-nlarge font-medium text-blue">Premium Account</span>
                    </div>
                    <p class="text-center text-xsmall text-blue">
                        Expires at: {{ formattedEndDate }}
                    </p>
                </div>
            </div>
            <div v-if="!isPremium"
                class="relative min-h-20 overflow-hidden rounded-t-xl bg-cover bg-center bg-no-repeat"
                role="img"
                aria-label="Profile banner"
                :style="{ backgroundImage: `url('${asset('web/images/profileimage.png')}')` }">
        <div v-if="!isPremium" class="px-2 py-4 absolute inset-0 flex flex-col items-center justify-center ">
            <Link :href="route('my-account.upgrade')"
                class="relative flex items-center justify-center gap-2 text-white transition-colors">
                <svg width="17" height="23" viewBox="0 0 19 25" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.73906 13.9286L7.77813 10.5357L5.04688 8.33333H8.43125L9.5 5L10.5687 8.33333H13.9531L11.1922 10.5357L12.2312 13.9286L9.5 11.8155L6.73906 13.9286ZM2.375 25V15.8036C1.62292 14.9702 1.03906 14.0179 0.623438 12.9464C0.207813 11.875 0 10.7341 0 9.52381C0 6.86508 0.920312 4.61309 2.76094 2.76786C4.60156 0.922619 6.84792 0 9.5 0C12.1521 0 14.3984 0.922619 16.2391 2.76786C18.0797 4.61309 19 6.86508 19 9.52381C19 10.7341 18.7922 11.875 18.3766 12.9464C17.9609 14.0179 17.3771 14.9702 16.625 15.8036V25L9.5 22.619L2.375 25ZM9.5 16.6667C11.4792 16.6667 13.1615 15.9722 14.5469 14.5833C15.9323 13.1944 16.625 11.5079 16.625 9.52381C16.625 7.53968 15.9323 5.85317 14.5469 4.46429C13.1615 3.0754 11.4792 2.38095 9.5 2.38095C7.52083 2.38095 5.83854 3.0754 4.45312 4.46429C3.06771 5.85317 2.375 7.53968 2.375 9.52381C2.375 11.5079 3.06771 13.1944 4.45312 14.5833C5.83854 15.9722 7.52083 16.6667 9.5 16.6667ZM4.75 21.4583L9.5 20.2381L14.25 21.4583V17.7679C13.5573 18.1647 12.81 18.4774 12.008 18.706C11.206 18.9345 10.37 19.0484 9.5 19.0476C8.62996 19.0468 7.79356 18.9325 6.99081 18.7048C6.18806 18.477 5.44112 18.1651 4.75 17.769V21.4583Z" fill="#237CCA"/>
</svg>
                <span class="text-normal xxl:text-nlarge font-medium text-blue">Upgrade to Premium Account!</span>
            </Link>
        </div>
        </div>

        <!-- User Info Section -->
        <UserProfileSection
            :user-name="userName"
            :user-email="userEmail"
            :profile-image-url="profileImageUrl"
            :is-premium="isPremium"
            :formatted-end-date="formattedEndDate"
        />
    </div>
</template>
