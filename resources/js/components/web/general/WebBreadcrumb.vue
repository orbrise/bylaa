<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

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
    <nav v-if="items && items.length > 0" class="mb-1 flex items-center space-x-2 text-xsmall">
        <template v-for="(item, index) in items" :key="index">
            <!-- Home Icon (first item) -->
            <div class="flex items-center gap-2">
            <Link v-if="index === 0 && item.href" :href="item.href" class="text-gray-light">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </Link>
            <span v-else-if="index === 0" class="text-gray-light">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </span>

            <!-- Separator -->
            <svg v-if="index > 0" width="6" height="11" viewBox="0 0 6 11" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M5.76144 6.11102L1.15212 11L0 9.77797L4.03325 5.5L0 1.22203L1.15212 0L5.76144 4.88898C5.91419 5.05105 6 5.27083 6 5.5C6 5.72916 5.91419 5.94895 5.76144 6.11102Z"
                    fill="#7894AB" />
            </svg>


            <!-- Breadcrumb Item -->
            <Link v-if="item.href && index < items.length - 1" :href="item.href"
                class="text-black-light hover:text-black-dark text-small lg:text-nsmall xxl:text-normal">
                {{ item.title }}
            </Link>
            <span v-else :class="index === items.length - 1 ? 'text-orange text-small lg:text-nsmall xxl:text-normal' : 'text-gray-light'">
                    {{ item.title }}
                </span>
            </div>
        </template>
    </nav>

</template>
