<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

export interface BreadcrumbItem {
    title: string;
    href?: string;
}

interface Props {
    items: BreadcrumbItem[];
}

const props = defineProps<Props>();
</script>

<template>
    <nav v-if="items && items.length > 0" class="mb-4 flex items-center space-x-2 text-sm">
        <template v-for="(item, index) in items" :key="index">
            <!-- Home Icon (first item) -->
            <Link
                v-if="index === 0 && item.href"
                :href="item.href"
                class="text-gray-600 hover:text-gray-900"
            >
                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                    />
                </svg>
            </Link>
            <span v-else-if="index === 0" class="text-gray-600">
                <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                    />
                </svg>
            </span>

            <!-- Separator -->
            <span v-if="index > 0" class="text-gray-600">></span>

            <!-- Breadcrumb Item -->
            <Link
                v-if="item.href && index < items.length - 1"
                :href="item.href"
                class="text-gray-600 hover:text-gray-900"
            >
                {{ item.title }}
            </Link>
            <span
                v-else
                :class="index === items.length - 1 ? 'text-gray-900 font-bold' : 'text-gray-600'"
            >
                {{ item.title }}
            </span>
        </template>
    </nav>
</template>

