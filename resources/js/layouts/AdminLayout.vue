<template>
    <ThemeProvider>
        <SidebarProvider>
            <AdminLayoutContent>
                <slot></slot>
            </AdminLayoutContent>
        </SidebarProvider>
    </ThemeProvider>
</template>

<script setup lang="ts">
import ThemeProvider from '@/components/admin/layout/ThemeProvider.vue';
import SidebarProvider from '@/components/admin/layout/SidebarProvider.vue';
import AdminLayoutContent from '@/components/admin/layout/AdminLayoutContent.vue';
</script>
