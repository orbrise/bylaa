<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface Props {
    previousAd?: {
        id: number;
        slug: string;
    } | null;
    nextAd?: {
        id: number;
        slug: string;
    } | null;
}

const props = defineProps<Props>();

const goBack = () => {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        window.location.href = route('home');
    }
};
</script>

<template>
    <div class="flex items-center justify-between pb-3">
        <!-- Back Button -->
        <div>
            <button
                v-if="!props.previousAd"
                @click="goBack"
                class="inline-flex items-center gap-1.5 text-black-light bgc-gray-lighter px-3 py-1.5 rounded-md text-xsmall hover:bg-gray-200 transition-colors">
                <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M2.54513 6L7 1.33312L5.72744 -2.50354e-07L2.62268e-07 6L5.72744 12L7 10.6669L2.54513 6Z"
                        fill="#445F77" />
                </svg>
                <span class="test-small xxl:text-normal">Back</span>
            </button>
            <Link
                v-else
                :href="route('ad.details')+ '/'  + props.previousAd.slug"
                class="inline-flex items-center gap-1.5 text-black-light bgc-gray-lighter px-3 py-1.5 rounded-md text-xsmall hover:bg-gray-200 transition-colors">
                <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M2.54513 6L7 1.33312L5.72744 -2.50354e-07L2.62268e-07 6L5.72744 12L7 10.6669L2.54513 6Z"
                        fill="#445F77" />
                </svg>
                <span class="test-small xxl:text-normal">Previous ad</span>
            </Link>
        </div>

        <!-- Next ad Button -->
        <div>
            <Link
                v-if="props.nextAd"
                :href="route('ad.details')+ '/'  + props.nextAd.slug"
                class="inline-flex items-center gap-1.5 text-black-light bgc-gray-lighter px-3 py-1.5 rounded-md text-xsmall xxl:text-normal hover:bg-gray-200 transition-colors">
                <span>Next ad</span>
                <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M4.45487 6L4.18564e-07 1.33312L1.27256 -2.50354e-07L7 6L1.27256 12L1.05732e-08 10.6669L4.45487 6Z"
                        fill="#445F77" />
                </svg>
            </Link>
        </div>
    </div>
</template>

