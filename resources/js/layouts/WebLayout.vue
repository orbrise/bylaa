<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';
import ProfileCompletionBanner from '@/components/web/pages/settings/ProfileCompletionBanner.vue';
import MobileNavigation from '@/components/web/general/MobileNavigation.vue';
import PageLoader from '@/components/web/general/PageLoader.vue';
import { useRoute } from '@/composables/useRoute';
import { useChatNotifications } from '@/composables/useChatNotifications';

const page = usePage();

// Subscribe to user channel for live chat message notifications (every page).
useChatNotifications();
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
}>(), {
    mainClass: ' bgc-white',
    showNavbar: true,
    showSearch: true,
    box: true,
    hideMobileHeader: false,
    hideSearchOnMobile: false,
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
let removeStartListener: (() => void) | null = null;
let removeFinishListener: (() => void) | null = null;

onMounted(() => {
    // Global Loader Events
    removeStartListener = router.on('start', () => {
        isLoading.value = true;
    });

    removeFinishListener = router.on('finish', () => {
        isLoading.value = false;
    });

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
    if (removeStartListener) removeStartListener();
    if (removeFinishListener) removeFinishListener();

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
    <div class=" container mx-auto min-h-screen flex flex-col bg-white">
        <!-- Global Page Loader Overlay -->
        <div v-if="isLoading" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/80">
            <PageLoader />
        </div>

        <WebHeader :show-navbar="showNavbar" :show-search="showSearch" :hide-mobile-header="hideMobileHeader" :hide-search-on-mobile="hideSearchOnMobile">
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

        <div class="flex-1 flex">
            <main :class="[mainElementClasses, mainClasses]">
                <slot />
            </main>
        </div>
        <WebFooter class="md:block hidden" />
        <MobileNavigation />
    </div>
</template>
