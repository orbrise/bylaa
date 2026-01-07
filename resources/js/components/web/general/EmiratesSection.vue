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
    <div class=" mt-2 rounded-lg bg-white py-4 px-4 ">
        <h2 class="pb-2 text-xlarge  font-medium text-bgc-nav ">Emirates</h2>
        <hr class="mb-4 text-gray-200" />

        <div class="grid grid-cols-2  gap-y-2 sm:grid-cols-3 lg:grid-cols-4">
            <Link
                v-for="emirate in emirates"
                :key="emirate"
                class="text-large pb-4  text-pcity hover:underline"
                :href="`/emirate/${emirate
                    .toLowerCase()
                    .replace(/\s+/g, '-')}`"
            >
                {{ emirate }}
            </Link>
        </div>

        
    </div>
</template>
