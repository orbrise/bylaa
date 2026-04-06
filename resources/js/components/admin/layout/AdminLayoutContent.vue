<template>
    <div class="min-h-screen xl:flex">
        <app-sidebar />
        <Backdrop />
        <div class="flex-1 flex flex-col transition-all duration-300 ease-in-out overflow-hidden min-w-0"
            :class="[isExpanded || isHovered ? 'lg:ml-[290px]' : 'lg:ml-[70px]']">
            <app-header />
            <div class="relative flex-1 overflow-hidden p-4 mx-auto w-full max-w-screen-2xl md:px-6 md:py-5 min-w-0">
                <div
                    v-if="isLoading"
                    class="absolute inset-0 z-50 flex items-center justify-center bg-white/80 backdrop-blur-[1px]"
                    aria-busy="true"
                    aria-live="polite"
                >
                    <PageLoader />
                </div>
                <div class="w-full min-w-0">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppSidebar from '@/components/admin/layout/AppSidebar.vue';
import AppHeader from '@/components/admin/layout/AppHeader.vue';
import { useSidebar } from '@/composables/admin/useSidebar';
import Backdrop from '@/components/admin/layout/Backdrop.vue';
import { useSweetAlert } from '@/composables/useSweetAlert';
import PageLoader from '@/components/web/general/PageLoader.vue';
import { useInertiaNavigationLoading } from '@/composables/useInertiaNavigationLoading';

const { isLoading } = useInertiaNavigationLoading();
const { isExpanded, isHovered } = useSidebar();
const page = usePage()
const { handleFlashMessages } = useSweetAlert()

watch(
    () => page.props.flash as { success?: string; error?: string; warning?: string; info?: string } | undefined,
    (flash) => {
        if (flash) {
            handleFlashMessages(flash)
        }
    },
    { deep: true, immediate: true },
)
</script>
