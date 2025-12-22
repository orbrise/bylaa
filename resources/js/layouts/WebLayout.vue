<script setup lang="ts">
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';
</script>

<template>
    <div class=" container mx-auto min-h-screen flex flex-col bg-gray-50">
        <WebHeader />
        <div class="flex-1 flex">
            <main class="flex-1 min-w-0">
                <slot />
            </main>
        </div>
        <WebFooter />
    </div>
</template>

