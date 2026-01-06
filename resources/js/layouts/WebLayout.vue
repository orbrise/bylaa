<script setup lang="ts">
import { computed } from 'vue';
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';

const props = withDefaults(defineProps<{
    mainClass?: string;
    showNavbar?: boolean;
    showSearch?: boolean;
}>(), {
    mainClass: ' bgc-white',
    showNavbar: true,
    showSearch: true,
});

const mainClasses = computed(() => props.mainClass);
</script>


<template>
    <div class=" container mx-auto min-h-screen flex flex-col bg-white">
        <WebHeader 
            :show-navbar="showNavbar"
            :show-search="showSearch"
        />
        <div class="flex-1 flex">
            <main class="flex-1 min-w-0  myboxpd" :class="mainClasses">
                <slot />
            </main>
        </div>
        <WebFooter />
    </div>
</template>

