<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

/* -------------------- PROPS -------------------- */
interface Props {
    emirates?: string[];
    initialShowCount?: number;
}

const props = withDefaults(defineProps<Props>(), {
    emirates: () => [
        'Abu Dhabi',
        'Ajman',
        'Dubai',
        'Fujairah',
        'Ras Al Khaimah',
        'Sharjah',
        'Umm Al Quwain',
    ],
    initialShowCount: 4,
});

/* -------------------- STATE -------------------- */
const showMore = ref(false);

/* -------------------- COMPUTED -------------------- */
const visibleEmirates = computed(() =>
    showMore.value ? props.emirates : props.emirates.slice(0, props.initialShowCount),
);
</script>

<template>
    <div class=" mt-5 rounded-lg bg-white py-10 ">
        <h2 class="pb-6 text-xlarge px-11 md:px-15 lg:px-11 font-medium text-bgc-nav ">Emirates</h2>
        <hr class="mb-6 text-gray-200" />

        <div class="grid grid-cols-2  gap-y-7 sm:grid-cols-3 lg:grid-cols-4">
            <Link
                v-for="emirate in emirates"
                :key="emirate"
                class="text-large pb-4 font-medium text-pcity px-11 md:px-15 lg:px-11 hover:underline"
                :href="`/emirate/${emirate
                    .toLowerCase()
                    .replace(/\s+/g, '-')}`"
            >
                {{ emirate }}
            </Link>
        </div>

        <!-- <div class="mt-6">
            <button
                @click="showMore = !showMore"
                class="flex items-center gap-2 rounded-full bg-teal-50 px-4 py-2 text-sm font-medium text-teal-800"
            >
                {{ showMore ? 'Show less' : 'Show more' }}
                <svg
                    class="h-4 w-4 transition-transform"
                    :class="{ 'rotate-180': showMore }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                    />
                </svg>
            </button>
        </div> -->
    </div>
</template>
