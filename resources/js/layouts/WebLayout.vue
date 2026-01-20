<script setup lang="ts">
import { computed, onMounted } from 'vue';
import WebHeader from '@/components/web/general/WebHeader.vue';
import WebFooter from '@/components/web/general/WebFooter.vue';

const props = withDefaults(defineProps<{
    mainClass?: string;
    showNavbar?: boolean;
    showSearch?: boolean;
    box?: boolean;
}>(), {
    mainClass: ' bgc-white',
    showNavbar: true,
    showSearch: true,
    box: true,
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
onMounted(() => {
    // Remove dark class if present
    document.documentElement.classList.remove('dark');
    // Prevent dark mode from being applied
    const observer = new MutationObserver(() => {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
        }
    });
    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });
});
</script>


<template>
    <div class=" container mx-auto min-h-screen flex flex-col bg-white">
        <WebHeader 
            :show-navbar="showNavbar"
            :show-search="showSearch"
        />
        <div class="flex-1 flex">
            <main :class="[mainElementClasses, mainClasses]">
                <slot />
            </main>
        </div>
        <WebFooter />
    </div>
</template>

