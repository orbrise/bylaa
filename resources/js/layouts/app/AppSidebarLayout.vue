<script setup lang="ts">
import AppContent from '@/components/default/AppContent.vue';
import AppShell from '@/components/default/AppShell.vue';
import AppSidebar from '@/components/default/AppSidebar.vue';
import AppSidebarHeader from '@/components/default/AppSidebarHeader.vue';
import type { BreadcrumbItemType } from '@/types';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});
</script>

<template>
    <AppShell variant="sidebar" class="web-layout">
        <AppSidebar />
        <AppContent variant="sidebar" class="overflow-x-hidden">
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppContent>
    </AppShell>
</template>
