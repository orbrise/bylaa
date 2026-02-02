<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const page = usePage();

const currentRoute = computed(() => (page.props as any).currentRouteName);

const navItems = computed(() => [
    {
        name: 'Home',
        icon: 'home',
        link: route('home'),
        active: currentRoute.value === 'home',
        special: false
    },
    {
        name: 'My Ads',
        icon: 'my-ads',
        link: route('my-account.my-ads'),
        active: !!currentRoute.value?.includes('my-ads'),
        special: false
    },
    {
        name: 'Post ad',
        icon: 'post',
        link: route('post'),
        active: false,
        special: true
    },
    {
        name: 'Message',
        icon: 'message',
        link: route('my-account.messages'),
        active: !!currentRoute.value?.includes('messages'),
        special: false
    },
    {
        name: 'Profile',
        icon: 'profile',
        link: route('my-account'),
        active: !!currentRoute.value?.includes('my-account'),
        special: false
    },
]);
</script>

<template>
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-lightest z-50 px-2 pt-2 pb-safe">
        <div class="flex items-center justify-around max-w-lg mx-auto h-16">
            <Link v-for="item in navItems" :key="item.name" :href="item.link"
                class="flex flex-col items-center justify-center flex-1 h-full transition-all group">

                <!-- Special Post ad Button -->
                <div v-if="item.special" class="mt-1">
                    <div
                        class="h-8 w-8 bgc-header-btn rounded-full flex items-center justify-center shadow-lg transform transition-all duration-300 group-hover:scale-110 group-active:scale-95">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 5V19M5 12H19" stroke="white" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>

                <!-- Regular Nav Items -->
                <div v-else class="flex flex-col items-center transition-all duration-300">
                    <div class="h-9 w-10 flex items-center justify-center rounded-xl transition-all duration-300 group-hover:bg-[#f0f7ff]"
                        :class="[item.active ? 'bg-[#f0f7ff]' : '']">

                        <!-- Home Icon -->
                        <svg v-if="item.icon === 'home'" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            class="transition-colors duration-300"
                            :class="[item.active ? 'text-blue' : 'text-gray-400']">
                            <path
                                d="M3 9.5L12 3L21 9.5V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V9.5Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9 21V12H15V21" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        <!-- My Ads Icon -->
                        <svg v-else-if="item.icon === 'my-ads'" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            class="transition-colors duration-300"
                            :class="[item.active ? 'text-blue' : 'text-gray-400']">
                            <path
                                d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M10 9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        <!-- Message Icon -->
                        <svg v-else-if="item.icon === 'message'" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            class="transition-colors duration-300"
                            :class="[item.active ? 'text-blue' : 'text-gray-400']">
                            <path
                                d="M21 11.5C21.0034 12.8199 20.6951 14.1219 20.1 15.3C19.3944 16.7112 18.3098 17.8992 16.9674 18.7303C15.6251 19.5614 14.0705 20.0041 12.48 20.01C11.1294 20.011 9.79215 19.6845 8.59 19.06L3 21L4.94 15.41C4.31551 14.208 3.98896 12.8635 3.99 11.5C3.99587 9.90953 4.43857 8.35489 5.2697 7.01256C6.10083 5.67023 7.28881 4.58557 8.7 3.87999C10.1112 3.17443 11.6881 2.89814 13.2512 3.08191C14.8144 3.26569 16.3022 3.89939 17.5451 4.91253C18.7881 5.92568 19.7348 7.27807 20.2785 8.81643C20.8222 10.3548 20.9414 12.0156 20.6225 13.6111C20.3036 15.2066 19.5587 16.671 18.47 17.84"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <!-- Profile Icon -->
                        <svg v-else-if="item.icon === 'profile'" width="22" height="22" viewBox="0 0 24 24" fill="none"
                            class="transition-colors duration-300"
                            :class="[item.active ? 'text-blue' : 'text-gray-400']">
                            <path
                                d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>
                </div>

                <span class="text-[10px] mt-1 transition-colors duration-300 font-medium" :class="[
                    item.special ? 'text-orange font-semibold' :
                        item.active ? 'text-blue' : 'text-gray-400'
                ]">
                    {{ item.name }}
                </span>
            </Link>
        </div>
    </nav>
</template>

<style scoped>
.pb-safe {
    padding-bottom: env(safe-area-inset-bottom);
}
</style>
