<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

export interface BlogMenuItem {
  id: number;
  title: string;
  link: string;
}

const props = defineProps<{
  items: BlogMenuItem[];
}>();

function isExternal(href: string): boolean {
  const t = href.trim();
  return /^https?:\/\//i.test(t) || t.startsWith('//');
}

function normalizeHref(href: string): string {
  const t = href.trim();
  if (t === '' || isExternal(t)) {
    return t;
  }
  return t.startsWith('/') ? t : `/${t}`;
}
</script>

<template>
  <div
    v-if="props.items.length > 0"
    class="mb-6 rounded-lg border-2 border-green-700/80 bg-white px-4 py-3 dark:border-green-600/80 dark:bg-gray-900/40"
  >
    <p class="mb-2 text-xs font-medium text-gray-500 dark:text-gray-400">Blog menu</p>
    <nav class="flex flex-wrap items-center gap-x-8 gap-y-2 text-small" aria-label="Blog menu">
      <template v-for="item in props.items" :key="item.id">
        <a
          v-if="isExternal(item.link)"
          :href="item.link.trim()"
          target="_blank"
          rel="noopener noreferrer"
          class="text-blue-600 underline decoration-blue-600/80 underline-offset-2 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
        >
          {{ item.title }}
        </a>
        <Link
          v-else
          :href="normalizeHref(item.link)"
          class="text-gray-600 hover:text-black-darker dark:text-gray-300 dark:hover:text-white"
        >
          {{ item.title }}
        </Link>
      </template>
    </nav>
  </div>
</template>
