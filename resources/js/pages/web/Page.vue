<template>
  <WebLayout :show-navbar="false" :show-search="false">
    <Head :title="page.meta_title || page.title" />
    <meta name="description" :content="page.meta_description || undefined" />
    <meta name="keywords" :content="page.meta_keywords || undefined" />

    <div class="container mx-auto px-4 py-8">
      <!-- Page Title -->
      <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold text-gray-900">{{ page.title }}</h1>
      </div>

      <!-- Page Content -->
      <div class="mx-auto max-w-4xl">
        <div 
          class="rounded-lg border-2 border-dashed border-gray-300 bg-white p-8"
          v-html="page.content"
        ></div>
      </div>
    </div>
  </WebLayout>
</template>

<script setup lang="ts">
import { Head } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'

interface Page {
  id: number
  title: string
  slug: string
  content: string
  excerpt: string | null
  meta_title: string | null
  meta_description: string | null
  meta_keywords: string | null
}

interface Props {
  page: Page
}

defineProps<Props>()
</script>

<style scoped>
:deep(h2) {
  margin-bottom: 1rem;
  font-size: 1.5rem;
  line-height: 2rem;
  font-weight: 700;
  color: rgb(17 24 39);
}

:deep(h3) {
  margin-bottom: 0.75rem;
  margin-top: 1.5rem;
  font-size: 1.25rem;
  line-height: 1.75rem;
  font-weight: 600;
  color: rgb(31 41 55);
}

:deep(h4) {
  margin-bottom: 0.5rem;
  margin-top: 1rem;
  font-size: 1.125rem;
  line-height: 1.75rem;
  font-weight: 500;
  color: rgb(55 65 81);
}

:deep(p) {
  margin-bottom: 1rem;
  color: rgb(55 65 81);
  line-height: 1.625;
}

:deep(ul) {
  margin-bottom: 1rem;
  margin-left: 1.5rem;
  list-style-type: disc;
}

:deep(ul li) {
  margin-top: 0.5rem;
  margin-bottom: 0.5rem;
}

:deep(li) {
  color: rgb(55 65 81);
}

:deep(strong) {
  font-weight: 600;
  color: rgb(17 24 39);
}
</style>

