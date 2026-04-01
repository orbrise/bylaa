<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
</script>

<template>
    <div
        class="rounded-lg border border-light-yellow bg-yellow-50 p-4 "
    >
        <h3 class="text-xlarge  text-black-darker">Need Help?</h3>
        <p class="mt-2 text-nsmall text-pcity">
            Can't find what you're looking for? Our support team is here to help.
        </p>
        <Link
            :href="route('contact')"
            class="mt-5 flex h-11 w-full items-center justify-center rounded-md bgc-orange text-normal font-medium text-white transition-opacity hover:opacity-95"
        >
            Contact Support
        </Link>
    </div>
</template>
