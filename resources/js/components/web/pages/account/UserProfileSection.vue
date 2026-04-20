<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useRoute } from '@/composables/useRoute';
import {useDeviceDetection} from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();
interface Props {
    userName: string;
    userEmail: string;
    profileImageUrl?: string | null;
    isPremium?: boolean;
    formattedEndDate?: string;
}

const props = withDefaults(defineProps<Props>(), {
    isPremium: false,
    formattedEndDate: '—',
});
const { route } = useRoute();

const userInitial = computed(() => props.userName.charAt(0).toUpperCase());
const avatarLoadFailed = ref(false);

watch(() => props.profileImageUrl, () => {
    avatarLoadFailed.value = false;
});
</script>

<template>
    <div class="  text-center  ">
        <!-- Avatar -->
        <div class="flex justify-center mb-2">
            <img
                v-if="profileImageUrl && !avatarLoadFailed"
                :key="profileImageUrl"
                :src="profileImageUrl"
                :alt="userName"
                class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md"
                @error="avatarLoadFailed = true"
            />
            <div
                v-else
                class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-3xl font-semibold text-gray-600 border-4 border-white shadow-md">
                {{ userInitial }}
            </div>
        </div>

        <!-- Username -->
        <h3 class="text-nsmall font-medium text-bgc-darkest mb-0.5">
            {{ userName }}
        </h3>

        <!-- Email -->
        <p class="text-small text-bgc-light mb-1.5 md:mb-5">
            {{ userEmail }}
        </p>

        <!-- Upgrade to Premium Link or Premium Account (mobile only) -->
        <template v-if="isMobile">
            <!-- Premium Account: SVG + text in blue, expires date below -->
            <div v-if="isPremium" class="mb-1 flex flex-col items-center gap-1">
                <div class="flex items-center justify-center gap-1.5">
                    <svg width="15" height="20" viewBox="0 0 19 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M6.73906 13.9286L7.77813 10.5357L5.04688 8.33333H8.43125L9.5 5L10.5687 8.33333H13.9531L11.1922 10.5357L12.2312 13.9286L9.5 11.8155L6.73906 13.9286ZM2.375 25V15.8036C1.62292 14.9702 1.03906 14.0179 0.623438 12.9464C0.207813 11.875 0 10.7341 0 9.52381C0 6.86508 0.920312 4.61309 2.76094 2.76786C4.60156 0.922619 6.84792 0 9.5 0C12.1521 0 14.3984 0.922619 16.2391 2.76786C18.0797 4.61309 19 6.86508 19 9.52381C19 10.7341 18.7922 11.875 18.3766 12.9464C17.9609 14.0179 17.3771 14.9702 16.625 15.8036V25L9.5 22.619L2.375 25ZM9.5 16.6667C11.4792 16.6667 13.1615 15.9722 14.5469 14.5833C15.9323 13.1944 16.625 11.5079 16.625 9.52381C16.625 7.53968 15.9323 5.85317 14.5469 4.46429C13.1615 3.0754 11.4792 2.38095 9.5 2.38095C7.52083 2.38095 5.83854 3.0754 4.45312 4.46429C3.06771 5.85317 2.375 7.53968 2.375 9.52381C2.375 11.5079 3.06771 13.1944 4.45312 14.5833C5.83854 15.9722 7.52083 16.6667 9.5 16.6667ZM4.75 21.4583L9.5 20.2381L14.25 21.4583V17.7679C13.5573 18.1647 12.81 18.4774 12.008 18.706C11.206 18.9345 10.37 19.0484 9.5 19.0476C8.62996 19.0468 7.79356 18.9325 6.99081 18.7048C6.18806 18.477 5.44112 18.1651 4.75 17.769V21.4583Z"
                            fill="#237CCA" />
                    </svg>
                    <span class="text-small font-medium text-blue">Premium Account</span>
                </div>
                <p class="text-xsmall text-blue">
                    Expires at: {{ formattedEndDate }}
                </p>
            </div>
            <!-- Upgrade to Premium Link -->
            <Link v-else :href="route('my-account.upgrade')"
                class="inline-flex items-center justify-center gap-1.5 mb-6 text-small font-medium text-blue transition-colors hover:text-blue-700">
                <svg width="15" height="20" viewBox="0 0 19 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6.73906 13.9286L7.77813 10.5357L5.04688 8.33333H8.43125L9.5 5L10.5687 8.33333H13.9531L11.1922 10.5357L12.2312 13.9286L9.5 11.8155L6.73906 13.9286ZM2.375 25V15.8036C1.62292 14.9702 1.03906 14.0179 0.623438 12.9464C0.207813 11.875 0 10.7341 0 9.52381C0 6.86508 0.920312 4.61309 2.76094 2.76786C4.60156 0.922619 6.84792 0 9.5 0C12.1521 0 14.3984 0.922619 16.2391 2.76786C18.0797 4.61309 19 6.86508 19 9.52381C19 10.7341 18.7922 11.875 18.3766 12.9464C17.9609 14.0179 17.3771 14.9702 16.625 15.8036V25L9.5 22.619L2.375 25ZM9.5 16.6667C11.4792 16.6667 13.1615 15.9722 14.5469 14.5833C15.9323 13.1944 16.625 11.5079 16.625 9.52381C16.625 7.53968 15.9323 5.85317 14.5469 4.46429C13.1615 3.0754 11.4792 2.38095 9.5 2.38095C7.52083 2.38095 5.83854 3.0754 4.45312 4.46429C3.06771 5.85317 2.375 7.53968 2.375 9.52381C2.375 11.5079 3.06771 13.1944 4.45312 14.5833C5.83854 15.9722 7.52083 16.6667 9.5 16.6667ZM4.75 21.4583L9.5 20.2381L14.25 21.4583V17.7679C13.5573 18.1647 12.81 18.4774 12.008 18.706C11.206 18.9345 10.37 19.0484 9.5 19.0476C8.62996 19.0468 7.79356 18.9325 6.99081 18.7048C6.18806 18.477 5.44112 18.1651 4.75 17.769V21.4583Z"
                        fill="#17B782" />
                </svg>
                <span class="text-small text-dark-green">Upgrade to Premium</span>
            </Link>
        </template>

        <!-- View Profile Button -->
        <Link
            :href="route('my-profile')"
            :class="[
                'inline-flex items-center  transition-colors relative',
                isMobile
                    ? 'w-64 py-4 px-4 border border-gray-normal bg-white rounded-sm text-orange text-small'
                    : 'text-small w-64  mb-5 py-2 border-2 border-text-light-blue text-light-blue rounded-md justify-center gap-2'
            ]">
            <!-- Mobile: Centered group (Person Icon + Text) -->
            <div v-if="isMobile" class="flex items-center gap-2   absolute left-1/2 transform -translate-x-1/2">
                <!-- Person Icon -->
                <svg width="14" height="14" viewBox="0 0 14 17" fill="none" xmlns="http://www.w3.org/2000/svg" class="shrink-0">
                    <path d="M12.75 16.1785V14.4642C12.75 13.5549 12.3888 12.6828 11.7458 12.0399C11.1028 11.3969 10.2307 11.0356 9.32143 11.0356H4.17857C3.26926 11.0356 2.39719 11.3969 1.75421 12.0399C1.11122 12.6828 0.75 13.5549 0.75 14.4642V16.1785" stroke="#FF7262" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.74986 7.60714C8.64341 7.60714 10.1784 6.07212 10.1784 4.17857C10.1784 2.28502 8.64341 0.75 6.74986 0.75C4.85631 0.75 3.32129 2.28502 3.32129 4.17857C3.32129 6.07212 4.85631 7.60714 6.74986 7.60714Z" stroke="#FF7262" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>View my profile</span>
            </div>

            <!-- Desktop: Simple centered layout -->
            <template v-else>
                <span>View my profile</span>
            </template>

            <!-- Arrow Icon (Mobile only) - Positioned at right corner -->
            <svg v-if="isMobile" width="18" height="18" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute right-2 text-orange shrink-0">
                <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </Link>
    </div>
</template>

