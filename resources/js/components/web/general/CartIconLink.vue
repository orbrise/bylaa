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
        class="relative flex items-center justify-center rounded-md border border-gray-light text-gray-700 transition-colors"
        :class="sizeClasses"
        :aria-label="`Cart (${cartCount} item${cartCount !== 1 ? 's' : ''})`">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>
        <span v-if="cartCount > 0"
            class="absolute -right-1 -top-1 z-10 flex h-4 min-w-4 bgc-orange items-center justify-center rounded-full px-1 text-[10px] font-semibold text-white">
            {{ cartCount > 99 ? '99+' : cartCount }}
        </span>
    </Link>
</template>
