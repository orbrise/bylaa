<script setup lang="ts">
import { computed, onMounted, onUnmounted, provide, ref } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';
import ProfileCompletionBanner from '@/components/web/pages/settings/ProfileCompletionBanner.vue';
import MobileNavigation from '@/components/web/general/MobileNavigation.vue';
import PageLoader from '@/components/web/general/PageLoader.vue';
import Profile from '@/pages/web/accounts/Profile.vue';
import { useRoute } from '@/composables/useRoute';
import { useNotificationBroadcast } from '@/composables/useNotificationBroadcast';

const page = usePage();

// Profile panel state (slide-in from right on mobile)
const profilePanelOpen = ref(false);
const openProfilePanel = () => { profilePanelOpen.value = true; };
const closeProfilePanel = () => { profilePanelOpen.value = false; };
provide('openProfilePanel', openProfilePanel);
provide('closeProfilePanel', closeProfilePanel);
provide('profilePanelOpen', profilePanelOpen);

// Subscribe to user channel for real-time notifications (header count + MyNotificationCentre list).
useNotificationBroadcast();
const { route } = useRoute();
const showBanner = ref(true);
const isLoading = ref(false);

const props = withDefaults(defineProps<{
    mainClass?: string;
    showNavbar?: boolean;
    showSearch?: boolean;
    box?: boolean;
    hideMobileHeader?: boolean;
    hideSearchOnMobile?: boolean;
    /** When true, layout is fixed to viewport height - no page scroll (e.g. chat page) */
    constrainViewport?: boolean;
    /** When true, shows BlogMenu in the desktop web header */
    showBlogMenu?: boolean;
}>(), {
    mainClass: ' bgc-white',
    showNavbar: true,
    showSearch: true,
    box: true,
    hideMobileHeader: false,
    hideSearchOnMobile: false,
    constrainViewport: false,
    showBlogMenu: false,
});

const mainClasses = computed(() => props.mainClass);
const mainElementClasses = computed(() => {
    const classes = ['flex-1', 'min-w-0'];
    if (props.box) {
        classes.push('myboxpd');
    }
    return classes.join(' ');
});

// Force light mode for website
let darkModeObserver: MutationObserver | null = null;
let darkModeInterval: number | null = null;
let removeInertiaLoadingListeners: Array<() => void> = [];

onMounted(() => {
    /** Hide overlay whenever a visit ends — `finish` alone misses cancel / error / invalid / exception, leaving a stuck spinner. */
    const endLoading = () => {
        isLoading.value = false;
    };

    removeInertiaLoadingListeners = [
        router.on('start', () => {
            isLoading.value = true;
        }),
        router.on('finish', endLoading),
        router.on('cancel', endLoading),
        router.on('error', endLoading),
        router.on('invalid', endLoading),
        router.on('exception', endLoading),
    ];

    // Remove dark class immediately
    const preventDarkMode = () => {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
        }
    };

    // Run immediately
    preventDarkMode();

    // Prevent dark mode from being applied - aggressive observer
    darkModeObserver = new MutationObserver(() => {
        preventDarkMode();
    });
    darkModeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });

    // Periodic check as backup
    darkModeInterval = window.setInterval(preventDarkMode, 100);
});

onUnmounted(() => {
    removeInertiaLoadingListeners.forEach((off) => off());
    removeInertiaLoadingListeners = [];

    if (darkModeObserver) {
        darkModeObserver.disconnect();
        darkModeObserver = null;
    }
    if (darkModeInterval !== null) {
        clearInterval(darkModeInterval);
        darkModeInterval = null;
    }
});

// Get profile completion from shared props
const profileCompletion = computed(() => (page.props as any).profileCompletion);

// Handle navigation to settings page with specific tab
const handleNavigate = (tab: string) => {
    router.visit(route('my-account.settings') + `#${tab}`, {
        preserveScroll: false,
        onSuccess: () => {
            // Scroll to top after navigation
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
};
</script>


<template>
    <div class="container mx-auto flex flex-col bg-white" :class="constrainViewport ? 'h-screen min-h-0 overflow-hidden' : 'min-h-screen'">
        <!-- Global Page Loader Overlay -->
        <div v-if="isLoading" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/80">
            <PageLoader />
        </div>

        <WebHeader
            :show-navbar="showNavbar"
            :show-search="showSearch"
            :hide-mobile-header="hideMobileHeader || profilePanelOpen"
            :hide-search-on-mobile="hideSearchOnMobile || profilePanelOpen"
            :show-blog-menu="showBlogMenu"
        >
            <template #mobile-header>
                <slot name="mobile-header" />
            </template>
        </WebHeader>

        <!-- Profile Completion Banner - Show on all pages after header -->
        <div class="w-full">
            <ProfileCompletionBanner v-if="profileCompletion && showBanner && profileCompletion.percentage < 100"
                :profile-completion="profileCompletion" @close="showBanner = false" @navigate="handleNavigate"
                class="px-4 py-2  md:block hidden" />
        </div>

        <div
            class="flex-1 flex min-h-0"
            :class="constrainViewport ? 'overflow-hidden' : 'overflow-y-auto'"
        >
            <main
                :class="[
                    mainElementClasses,
                    mainClasses,
                    !constrainViewport ? 'min-h-0' : '',
                ]"
            >
                <slot />
            </main>
        </div>
        <WebFooter class="md:block hidden" />

        <!-- Profile slide-in panel (mobile only) -->
        <Teleport to="body">
            <Transition name="profile-panel" :duration="350">
                <div
                    v-if="profilePanelOpen"
                    class="md:hidden fixed inset-0 z-[1100] flex"
                    role="dialog"
                    aria-modal="true"
                    aria-label="My Bylaa profile">
                    <!-- Backdrop -->
                    <div
                        class="profile-panel-backdrop absolute inset-0 bg-black/30"
                        aria-hidden="true"
                        @click="closeProfilePanel"
                    />
                    <!-- Panel -->
                    <div
                        class="profile-panel-content relative w-full h-full min-h-dvh bg-white shadow-xl overflow-hidden flex flex-col"
                        @click.stop
                    >
                        <Profile :as-panel="true" @close="closeProfilePanel" />
                    </div>
                </div>
            </Transition>
        </Teleport>

        <MobileNavigation />
    </div>
</template>

<style scoped>
.profile-panel-enter-active .profile-panel-backdrop,
.profile-panel-leave-active .profile-panel-backdrop {
    transition: opacity 0.6s cubic-bezier(0.32, 0.72, 0, 1);
}
.profile-panel-enter-active .profile-panel-content,
.profile-panel-leave-active .profile-panel-content {
    transition: transform 0.8s cubic-bezier(0.32, 0.72, 0, 1);
    will-change: transform;
}
.profile-panel-enter-from .profile-panel-backdrop,
.profile-panel-leave-to .profile-panel-backdrop {
    opacity: 0;
}
.profile-panel-enter-from .profile-panel-content,
.profile-panel-leave-to .profile-panel-content {
    transform: translateX(100%);
}
</style>
