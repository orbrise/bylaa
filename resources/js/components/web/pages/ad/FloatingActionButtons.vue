<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';

const { route } = useRoute();

// Scroll to top function
const scrollToTop = () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
};
</script>

<template>
    <div class="flex justify-center items-center pt-4">
        <!-- Back to Top Button -->
        <button
            @click="scrollToTop"
            class="bgc-back-btn   w-full justify-center text-slate-600 px-6 py-5 flex items-center gap-2 text-xlarge font-semibold"
        >
            <img class="h-5" :src="asset('web/images/top.png')" >
            Back to Top
        </button>
    </div>
</template>
