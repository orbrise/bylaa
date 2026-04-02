<script setup lang="ts">
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

const props = withDefaults(
    defineProps<{
        /** Current `search` query from the blog index URL (synced after navigation). */
        searchQuery?: string;
        /** Preserves category filter when submitting search. */
        activeCategory?: string;
    }>(),
    { searchQuery: '', activeCategory: undefined }
);

const { route } = useRoute();
const query = ref(props.searchQuery?.trim() ?? '');

watch(
    () => props.searchQuery,
    (v: string | undefined) => {
        query.value = v?.trim() ?? '';
    }
);

function buildParams(): Record<string, string> {
    const params: Record<string, string> = {};
    if (props.activeCategory) {
        params.category = props.activeCategory;
    }
    const term = query.value.trim();
    if (term) {
        params.search = term;
    }
    return params;
}

function submit(): void {
    router.get(route('blog.index'), buildParams(), {
        preserveState: true,
        preserveScroll: false,
        replace: false,
    });
}
</script>

<template>
    <form class="relative" role="search" @submit.prevent="submit">
        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-500" aria-hidden="true">
            <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M8.38889 15.7778C12.4697 15.7778 15.7778 12.4697 15.7778 8.38889C15.7778 4.30812 12.4697 1 8.38889 1C4.30812 1 1 4.30812 1 8.38889C1 12.4697 4.30812 15.7778 8.38889 15.7778Z" stroke="#999999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.666 13.666L19.9993 19.9993" stroke="#999999" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

        </span>
        <input
            v-model="query"
            type="search"
            name="search"
            autocomplete="off"
            placeholder="Search articles, tips, guide"
            class=" w-98 md:w-[275%] lg:w-50 xl:w-81  rounded-lg border border-gray-normal bg-white py-3.5 pl-9 pr-3 text-nsmall text-black-darker placeholder:text-gray-400 focus:border-[#237CCA] focus:outline-none focus:ring-1 focus:ring-[#237CCA]/25"
            :aria-label="'Search articles, tips, guide'"
        />
    </form>
</template>
