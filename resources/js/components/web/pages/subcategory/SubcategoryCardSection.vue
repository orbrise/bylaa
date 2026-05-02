<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    slug_for_url?: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
    children?: Subcategory[];
}

interface Props {
    subcategories?: Subcategory[];
    categoryName?: string;
}

const props = withDefaults(defineProps<Props>(), {
    subcategories: () => [],
    categoryName: 'Categories',
});

const { route } = useRoute();

/** URL slug: use slug_for_url from backend (no parent) – appurl/categoryslug */
function slugForUrl(subcategory: Subcategory): string {
    return subcategory.slug_for_url ?? subcategory.slug;
}

// Default colors for cards if no color is provided
const defaultColors = [
    '#22c55e', // green
    '#a855f7', // purple
    '#ec4899', // pink
    '#3b82f6', // blue
    '#f59e0b', // amber
    '#ef4444', // red
];

const getCardColor = (index: number, subcategory: Subcategory): string => {
    return subcategory.color || defaultColors[index % defaultColors.length];
};
</script>

<template>
    <div class="rounded-lg py-2">
        <!-- Subcategories Grid - Card Style -->
        <div v-if="subcategories.length > 0" class="mb-8 grid grid-cols-1 gap-6 md:pt-2 sm:grid-cols-2 lg:grid-cols-3  ">
            <div v-for="(subcategory, index) in subcategories" :key="subcategory.id"
                class="group flex flex-col overflow-hidden rounded-md bg-white border border-gray-lightest transition-all ">
                <!-- Colored Header -->
                <div class="flex items-center justify-center gap-1 px-4 py-3  text-white" :style="{
                    backgroundColor: getCardColor(index, subcategory),
                }">
                    <!-- Icon -->
                    <div class="flex items-center justify-center gap-1.5 ">
                        <div v-if="subcategory.icon" v-html="subcategory.icon"
                            class="flex items-start justify-center [&>svg]:h-6 [&>svg]:w-6 [&>svg]:fill-white [&>svg]:text-white  ">
                        </div>
                        <svg class="mb-0.5" v-else width="15" height="15" viewBox="0 0 19 19" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M0 9.43196C0 9.86563 0.34137 10.1278 0.764055 10.1278C1.02488 10.1278 1.23162 10.0013 1.41151 9.82053L10.1855 1.78863C10.2841 1.68918 10.3922 1.65294 10.5088 1.65294C10.617 1.65294 10.7159 1.68918 10.8233 1.78863L19.5885 9.82053C19.7772 10.0013 19.9839 10.1278 20.2359 10.1278C20.6582 10.1278 21 9.86563 21 9.43196C21 9.16097 20.901 8.98943 20.7304 8.83562L17.6197 5.99V0.650307C17.6197 0.252876 17.3681 0 16.9726 0H15.7951C15.4084 0 15.1388 0.252876 15.1388 0.650307V3.72221L11.5786 0.451399C11.2641 0.153422 10.8774 0.00925162 10.5 0.00925162C10.1222 0.00925162 9.74477 0.153807 9.42104 0.451784L0.269644 8.83562C0.107781 8.98943 0 9.16097 0 9.43196ZM2.57101 17.0121C2.57101 18.268 3.32625 19 4.59353 19H8.23468V12.5759C8.23468 12.1604 8.51315 11.8898 8.92663 11.8898H12.1002C12.5137 11.8898 12.7833 12.1604 12.7833 12.5759V19H16.4153C17.6826 19 18.429 18.268 18.429 17.0121V10.3988L10.7965 3.48707C10.6975 3.39686 10.5898 3.35176 10.482 3.35176C10.383 3.35176 10.2841 3.39686 10.1763 3.49632L2.57101 10.4439V17.0121Z"
                                fill="white" />
                        </svg>

                    <!-- Title -->
                    <h3 class="flex text-normal xxl:text-xlarge  ">
                        {{ subcategory.name }}
                    </h3>
                    </div>
                </div>

                <!-- White Body -->
                <div class="flex justify-center  bg-white px-4 py-4">
                    <!-- Show child subcategories if available -->
                    <div v-if="subcategory.children && subcategory.children.length > 0" class="space-y-4 text-center">
                        <Link v-for="child in subcategory.children.slice(0, 4)" :key="child.id"
                            :href="route('listing', { slug: child.slug_for_url ?? child.slug })"
                            class="block  text-normal xxl:text-large text-black-light transition-colors hover:text-orange">
                            {{ child.name }}
                        </Link>
                    </div>
                    <!-- Show description or placeholder if no children -->
                    <div v-else-if="subcategory.description" class="text-small text-black-light">
                        {{ subcategory.description }}
                    </div>
                    <div v-else class="text-sm text-gray-500 italic">
                        No items available
                    </div>
                </div>

                <!-- More Button -->
                <div class="  bg-white p-4 ">
                    <Link :href="route('listing', { slug: slugForUrl(subcategory) })"
                        class="block w-42 mx-auto rounded-md border border-gray-darker bg-white  py-1.5 text-center text-small xxl:text-normal  text-black-light transition-colors  hover:text-orange">
                        More
                    </Link>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div v-else class="mb-8 px-8 py-12 text-center">
            <p class="text-gray-500">No subcategories available.</p>
        </div>
    </div>
</template>

<style scoped>
/* Additional styles if needed */
</style>
