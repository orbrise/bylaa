<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import UserProfile from '@/components/web/UserProfile.vue';
import PostAdBanner from '../../PostAdBanner.vue';

interface Subcategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
    description?: string | null;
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
</script>

<template>
    <div class="rounded-lg  py-6 ">



        <!-- Subcategories Grid - 3 items per row -->
        <div
            v-if="subcategories.length > 0"
            class="mb-8 grid grid-cols-1 gap-3 px-8 pt-2 sm:grid-cols-2 lg:grid-cols-3 "
        >
            <Link
                v-for="subcategory in subcategories"
                :key="subcategory.id"
                :href="route('categoryListing', { slug: subcategory.slug })"
                class="group overflow-hidden rounded-md bg-white shadow-sm transition-all hover:shadow-lg"
            >

               <div
    class="relative h-50 md:h-52 lg:h-50 xl:h-64 overflow-hidden bg-cover bg-no-repeat"
    :style="{
        backgroundImage: `url(${asset('assets/web/images/sample.png')})`,
        backgroundSize: '100%',
        backgroundPosition: 'center 10%',
    }"
>
    <!-- Center Icon (unchanged) -->
    <!-- <div class="flex h-full items-center justify-center">
        <div
            class="flex h-24 w-24 items-center justify-center rounded-full"
            :style="{
                backgroundColor: subcategory.color
                    ? `${subcategory.color}40`
                    : '#1ABCFE40',
                color: subcategory.color || '#1ABCFE',
            }"
        >
            <span v-if="subcategory.icon" class="text-5xl">
                {{ subcategory.icon }}
            </span>
            <svg
                v-else
                class="h-12 w-12"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                />
            </svg>
        </div>
    </div> -->

    <!-- Bottom Overlay -->
    <div
        class="absolute bottom-0 left-0 right-0 flex items-center gap-2
               bg-gray-100/60 backdrop-blur-xs px-4 py-3"
    >
        <div class="flex h-8 w-8 shrink-0 items-center justify-center">
            <span v-if="subcategory.icon" class="text-xl font-semibold">
                {{ subcategory.icon }}
            </span>
            <img
                v-else
                :src="asset('assets/web/images/Car.logo.png')"
                class=" h-8 w-10 rounded-full"
                alt="Car logo"
            />
        </div>

        <h3 class="flex-1 text-xlarge font-semibold text-gray-900 group-hover:text-red-400">
            {{ subcategory.name }}
        </h3>
    </div>
</div>

            </Link>
        </div>

        <!-- Empty State -->
        <div
            v-else
            class="mb-8 px-8 py-12 text-center"
        >
            <p class="text-gray-500">No subcategories available.</p>
        </div>
    </div>



</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

