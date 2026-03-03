<template>
    <div v-if="hasContent" class="bg-white rounded-lg  py-10 " :class="{ 'px-4': padding }">
        <div class=" mx-auto">
            <!-- Category Title -->
            <h1 v-if="title" class="text-normal md:text-nlarge xxl:text-large font-medium text-black-dark mb-2  md:text-left">
                {{ title }}
            </h1>

            <!-- Category Description -->
            <p v-if="description" class="text-xsmall md:text-nsmall xxl:text-normal text-black-light leading-relaxed  md:text-left">
                {{ description }}
            </p>

            <!-- Category body (HTML from content table) -->
            <div v-if="content" class="text-xsmall md:text-nsmall xxl:text-normal text-black-light leading-relaxed md:text-left prose prose-sm max-w-none" v-html="content" />
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    title?: string | null;
    description?: string | null;
    content?: string | null;
    padding?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    title: null,
    description: null,
    content: null,
    padding: true,
});

const hasContent = computed(() =>
    Boolean(props.title?.trim() || props.description?.trim() || props.content?.trim())
);
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
