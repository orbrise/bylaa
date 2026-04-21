<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const page = usePage();

const props = withDefaults(defineProps<{
    /** Size variant: sm = compact (mobile/small header), md = default (large header) */
    size?: 'sm' | 'md';
}>(), {
    size: 'md',
});

const isLoggedIn = computed(() => !!page.props.auth?.user);

const cartCount = computed(() => {
    const props = page.props as Record<string, unknown> | undefined;
    if (!props || typeof props !== 'object') return 0;
    const raw = props.cartCount;
    if (typeof raw === 'number' && Number.isFinite(raw)) return Math.max(0, Math.floor(raw));
    const n = Number(raw);
    return Number.isFinite(n) ? Math.max(0, Math.floor(n)) : 0;
});

const showCart = computed(() => isLoggedIn.value && cartCount.value > 0);

const sizeClasses = computed(() =>
    props.size === 'sm'
        ? 'h-8 w-8'
        : 'h-9 w-10'
);
</script>

<template>
    <Link v-if="showCart" :href="route('cart')"
        class="relative flex items-center justify-center rounded-md  text-gray-600 transition-colors"
        :class="sizeClasses" :aria-label="`Cart (${cartCount} item${cartCount !== 1 ? 's' : ''})`">
        <svg width="24" height="24" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.2 15.2C15.7039 15.2 16.1872 15.4002 16.5435 15.7565C16.8998 16.1128 17.1 16.5961 17.1 17.1C17.1 17.6039 16.8998 18.0872 16.5435 18.4435C16.1872 18.7998 15.7039 19 15.2 19C14.6961 19 14.2128 18.7998 13.8565 18.4435C13.5002 18.0872 13.3 17.6039 13.3 17.1C13.3 16.0455 14.1455 15.2 15.2 15.2ZM0 0H3.1065L3.9995 1.9H18.05C18.302 1.9 18.5436 2.00009 18.7218 2.17825C18.8999 2.35641 19 2.59804 19 2.85C19 3.0115 18.9525 3.173 18.886 3.325L15.485 9.4715C15.162 10.051 14.535 10.45 13.8225 10.45H6.745L5.89 11.9985L5.8615 12.1125C5.8615 12.1755 5.88652 12.2359 5.93106 12.2804C5.9756 12.325 6.03601 12.35 6.099 12.35H17.1V14.25H5.7C5.19609 14.25 4.71282 14.0498 4.3565 13.6935C4.00018 13.3372 3.8 12.8539 3.8 12.35C3.8 12.0175 3.8855 11.704 4.028 11.438L5.32 9.1105L1.9 1.9H0V0ZM5.7 15.2C6.20391 15.2 6.68718 15.4002 7.0435 15.7565C7.39982 16.1128 7.6 16.5961 7.6 17.1C7.6 17.6039 7.39982 18.0872 7.0435 18.4435C6.68718 18.7998 6.20391 19 5.7 19C5.19609 19 4.71282 18.7998 4.3565 18.4435C4.00018 18.0872 3.8 17.6039 3.8 17.1C3.8 16.0455 4.6455 15.2 5.7 15.2ZM14.25 8.55L16.891 3.8H4.883L7.125 8.55H14.25Z" fill="#445F77"/>
</svg>


        <span v-if="cartCount > 0"
            class="absolute right-0 -top-1 z-10 flex bgc-orange items-center justify-center text-[9px] xxl:text-xsmall font-semibold text-white"
            :class="
                cartCount > 9
                    ? 'md:-right-1 md:-top-1.5 h-4 min-w-4 px-1 md:px-1.5 rounded-full lg:h-5 lg:min-w-5'
                    : 'md:right-0.5 md:-top-1.5 h-4 w-4 rounded-full lg:h-5 lg:w-5'
            "
        >
            {{ cartCount > 9 ? '9+' : cartCount }}
        </span>
    </Link>
</template>
