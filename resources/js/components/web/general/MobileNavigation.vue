<script setup lang="ts">
import { Link, usePage, router } from '@inertiajs/vue3'
import { computed, inject } from 'vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()
const page = usePage()
const openProfilePanel = inject<() => void>('openProfilePanel')
const profilePanelOpen = inject<{ value: boolean }>('profilePanelOpen')

const currentUrl = computed(() => page.url)
const isLoggedIn = computed(() => !!page.props.auth?.user)

function handleProfileClick() {
    if (!isLoggedIn.value) {
        router.visit(route('login'))
    } else if (openProfilePanel) {
        openProfilePanel()
    }
}

type NavItem = {
    name: string
    icon: 'home' | 'my-ads' | 'post' | 'message' | 'profile'
    link: string
    match: string
    special?: boolean
}

const navItems: NavItem[] = [
    {
        name: 'Home',
        icon: 'home',
        link: route('home'),
        match: '/',
    },
    {
        name: 'My Ads',
        icon: 'my-ads',
        link: route('my-account.my-ads'),
        match: '/my-account/my-ads',
    },
    {
        name: 'Post ad',
        icon: 'post',
        link: route('post'),
        match: '/post',
        special: true,
    },
    {
        name: 'Message',
        icon: 'message',
        link: route('my-account.messages'),
        match: '/my-account/messages',
    },
    {
        name: 'My Bylaa',
        icon: 'profile',
        link: route('my-account.my-menu'),
        match: '/my-menu',
    },
]
const isActive = (match: string) => {
    if (match === '/') {
        return currentUrl.value === '/'
    }

    if (match === '/my-account') {
        return currentUrl.value === '/my-account'
    }

    if (match === '/my-profile') {
        return currentUrl.value === '/my-profile'
    }

    return (
        currentUrl.value === match ||
        currentUrl.value.startsWith(match + '/')
    )
}



</script>

<template>
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-[100] bg-white border-t border-gray-lightest pt-1">
        <div class="flex h-14 w-full items-center justify-between px-4 ">

            <template v-for="item in navItems" :key="item.name">
            <!-- My Bylaa: redirect to login if guest, else open slide-in panel -->
            <button
                v-if="item.icon === 'profile'"
                type="button"
                @click="handleProfileClick"
                class="group flex h-full shrink-0 flex-col items-center justify-center">
                <div>
                    <div class="h-9 w-9 flex items-center justify-center rounded-xl transition" :class="(isActive(item.match) || profilePanelOpen?.value)
                        ? 'bg-[#f0f7ff] text-blue'
                        : 'text-gray-400'">
                        <svg width="15" height="19" viewBox="0 0 15 19" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.9722 17.75V15.8612C13.9722 14.8592 13.5742 13.8983 12.8657 13.1899C12.1573 12.4814 11.1964 12.0834 10.1944 12.0834H4.52778C3.52585 12.0834 2.56496 12.4814 1.85649 13.1899C1.14801 13.8983 0.75 14.8592 0.75 15.8612V17.75"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M7.36103 8.30556C9.44744 8.30556 11.1388 6.61419 11.1388 4.52778C11.1388 2.44137 9.44744 0.75 7.36103 0.75C5.27462 0.75 3.58325 2.44137 3.58325 4.52778C3.58325 6.61419 5.27462 8.30556 7.36103 8.30556Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
                <span class="text-[10px] font-medium text-gray-400 mb-1  ">{{ item.name }}</span>
            </button>
            <Link v-else :href="item.link"
                class="group flex h-full shrink-0 flex-col items-center justify-center">
                <!-- Special Post Ad -->
                <div v-if="item.special" class="  mb-1.5 ml-2.5 ">
                    <div class="h-6.5 w-6.5  bgc-header-btn rounded-full flex items-center justify-center shadow-lg">
                        <svg width="18" height="18" viewBox="0 0 24 24">
                            <path d="M12 5V19M5 12H19" stroke="white" stroke-width="2.5" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <!-- Normal Items -->
                <div v-else>
                    <div class="h-9 w-9  flex items-center justify-center rounded-xl transition" :class="isActive(item.match)
                        ? 'bg-[#f0f7ff] text-blue'
                        : 'text-gray-400'">
                        <!-- SVGs use currentColor -->
                        <svg v-if="item.icon === 'home'" width="16" height="17" viewBox="0 0 16 17" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.2235 15.75V9.43435C10.2235 9.22497 10.1404 9.02417 9.99231 8.87612C9.84426 8.72807 9.64346 8.6449 9.43408 8.6449H6.27627C6.06689 8.6449 5.86609 8.72807 5.71804 8.87612C5.56999 9.02417 5.48682 9.22497 5.48682 9.43435V15.75"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M0.75 7.06601C0.749945 6.83633 0.799999 6.6094 0.896671 6.40106C0.993342 6.19272 1.1343 6.00798 1.30972 5.85972L6.8359 1.123C7.12088 0.882145 7.48195 0.75 7.85508 0.75C8.22821 0.75 8.58928 0.882145 8.87427 1.123L14.4004 5.85972C14.5759 6.00798 14.7168 6.19272 14.8135 6.40106C14.9102 6.6094 14.9602 6.83633 14.9602 7.06601V14.1711C14.9602 14.5898 14.7938 14.9914 14.4977 15.2875C14.2016 15.5836 13.8 15.75 13.3813 15.75H2.32891C1.91015 15.75 1.50855 15.5836 1.21245 15.2875C0.916349 14.9914 0.75 14.5898 0.75 14.1711V7.06601Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>


                        <svg v-else-if="item.icon === 'my-ads'" width="15" height="18" viewBox="0 0 15 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4.8125 9.6875H9.6875M4.8125 12.9375H7.25M0.75 2.375V15.375C0.75 15.806 0.921205 16.2193 1.22595 16.524C1.5307 16.8288 1.94402 17 2.375 17H12.125C12.556 17 12.9693 16.8288 13.274 16.524C13.5788 16.2193 13.75 15.806 13.75 15.375V5.90288C13.75 5.68639 13.7067 5.4721 13.6227 5.27257C13.5387 5.07305 13.4157 4.89232 13.2609 4.741L9.65338 1.21312C9.34979 0.916284 8.94209 0.750053 8.5175 0.75H2.375C1.94402 0.75 1.5307 0.921205 1.22595 1.22595C0.921205 1.5307 0.75 1.94402 0.75 2.375Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M8.875 0.75V4C8.875 4.43098 9.04621 4.8443 9.35095 5.14905C9.6557 5.4538 10.069 5.625 10.5 5.625H13.75"
                                stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                        </svg>


                        <svg v-else-if="item.icon === 'message'" width="19" height="18" viewBox="0 0 19 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.2749 10.9507H12.2251M6.2749 6.70056H9.24998" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M11.0945 16.3823C14.651 16.1468 17.4833 13.2737 17.7162 9.66709C17.7613 8.96157 17.7613 8.23056 17.7162 7.52504C17.4833 3.91924 14.651 1.04787 11.0945 0.810712C9.86617 0.729763 8.63381 0.729763 7.40544 0.810712C3.84895 1.04702 1.01668 3.91924 0.783771 7.52589C0.738743 8.2392 0.738743 8.95463 0.783771 9.66794C0.868773 10.9812 1.44934 12.1976 2.13361 13.2244C2.53057 13.9427 2.26876 14.8395 1.8548 15.624C1.55729 16.1893 1.40769 16.4715 1.52754 16.6755C1.64654 16.8795 1.9143 16.8863 2.44896 16.8991C3.50724 16.9246 4.22041 16.6254 4.78653 16.208C5.10698 15.9709 5.26764 15.8527 5.37814 15.8391C5.48864 15.8255 5.7071 15.9156 6.14231 16.0941C6.53332 16.2556 6.98808 16.3551 7.40459 16.3831C8.61588 16.463 9.88156 16.463 11.0954 16.3831L11.0945 16.3823Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                        </svg>


                        <svg v-else-if="item.icon === 'profile'" width="15" height="19" viewBox="0 0 15 19" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.9722 17.75V15.8612C13.9722 14.8592 13.5742 13.8983 12.8657 13.1899C12.1573 12.4814 11.1964 12.0834 10.1944 12.0834H4.52778C3.52585 12.0834 2.56496 12.4814 1.85649 13.1899C1.14801 13.8983 0.75 14.8592 0.75 15.8612V17.75"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path
                                d="M7.36103 8.30556C9.44744 8.30556 11.1388 6.61419 11.1388 4.52778C11.1388 2.44137 9.44744 0.75 7.36103 0.75C5.27462 0.75 3.58325 2.44137 3.58325 4.52778C3.58325 6.61419 5.27462 8.30556 7.36103 8.30556Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                    </div>
                </div>

                <span class="text-[10px]  font-medium" :class="item.special
                    ? 'text-orange ml-2.5'
                    : 'text-gray-400 mb-1 '">
                    {{ item.name }}
                </span>
            </Link>
            </template>

        </div>
    </nav>
</template>
