<template>
    <ThemeProvider>
        <!-- Global Page Loader Overlay -->
        <div v-if="isLoading" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/80">
            <PageLoader />
        </div>
        <SidebarProvider>
            <AdminLayoutContent>
                <slot></slot>
            </AdminLayoutContent>
        </SidebarProvider>
    </ThemeProvider>
</template>

<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import ThemeProvider from '@/components/admin/layout/ThemeProvider.vue'
import SidebarProvider from '@/components/admin/layout/SidebarProvider.vue'
import AdminLayoutContent from '@/components/admin/layout/AdminLayoutContent.vue'
import PageLoader from '@/components/web/general/PageLoader.vue';

const isLoading = ref(false);

let removeStartListener: (() => void) | null = null;
let removeFinishListener: (() => void) | null = null;

onMounted(() => {
    document.body.classList.add('admin-sw-fullscreen-modal')

    // Global Loader Events
    removeStartListener = router.on('start', () => {
        isLoading.value = true;
    });

    removeFinishListener = router.on('finish', () => {
        isLoading.value = false;
    });
});

onUnmounted(() => {
    document.body.classList.remove('admin-sw-fullscreen-modal')

    if (removeStartListener) removeStartListener();
    if (removeFinishListener) removeFinishListener();
});
</script>
