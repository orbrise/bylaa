<script setup lang="ts">
import { computed } from 'vue';
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';

const props = withDefaults(defineProps<{
    mainClass?: string;
}>(), {
    mainClass: ' bgc-white',
});

const mainClasses = computed(() => props.mainClass);
</script>


<template>
    <div class=" container mx-auto min-h-screen flex flex-col bg-white">
        <WebHeader />
        <div class="flex-1 flex">
            <main class="flex-1 min-w-0  px-6 lg:px-12" :class="mainClasses">
                <slot />
            </main>
        </div>
        <WebFooter />
    </div>
</template>

