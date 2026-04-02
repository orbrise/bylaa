<template>
  <AdminLayout>
    <Head :title="`Edit menu item · ${item.title}`" />

    <div class="mx-auto max-w-3xl space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
          <Link :href="indexUrl" class="hover:text-brand-600 dark:hover:text-brand-400">Blog menu</Link>
          <span>/</span>
          <span class="text-gray-700 dark:text-gray-300">Edit</span>
        </nav>
        <a
          :href="route('blog.index')"
          target="_blank"
          rel="noopener noreferrer"
          class="inline-flex shrink-0 items-center px-3 py-2 text-xs font-medium rounded-lg border border-[#00A651] text-[#00A651] bg-white hover:bg-green-50 dark:border-green-500 dark:text-green-400 dark:hover:bg-green-950/30"
        >
          Blog
        </a>
      </div>

      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit menu item</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update the label, URL, and sort order. Click <strong>Save</strong> when you are done.
        </p>
      </div>

      <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
        <form class="space-y-5" @submit.prevent="submit">
          <div>
            <label for="menu-title" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Blog title</label>
            <input
              id="menu-title"
              v-model="form.title"
              type="text"
              required
              class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200/90 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:ring-gray-600/50"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
          </div>
          <div>
            <label for="menu-link" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Blog link</label>
            <input
              id="menu-link"
              v-model="form.link"
              type="text"
              required
              placeholder="/blog or https://…"
              class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-slate-900 shadow-sm placeholder:text-gray-400 focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200/90 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:ring-gray-600/50"
            />
            <p v-if="form.errors.link" class="mt-1 text-sm text-red-600">{{ form.errors.link }}</p>
          </div>
          <div class="max-w-xs">
            <label for="menu-sort" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Sort order</label>
            <input
              id="menu-sort"
              v-model.number="form.sort_order"
              type="number"
              min="0"
              class="w-full h-10 rounded-lg border border-gray-300 bg-white px-3 text-sm text-slate-900 shadow-sm focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-200/90 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:ring-gray-600/50"
            />
            <p v-if="form.errors.sort_order" class="mt-1 text-sm text-red-600">{{ form.errors.sort_order }}</p>
          </div>
          <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
            <button
              type="submit"
              :disabled="form.processing"
              class="h-10 min-w-[6rem] rounded-lg bg-[#00A651] px-5 text-sm font-medium text-white transition-colors hover:bg-[#008f47] disabled:opacity-50"
            >
              {{ form.processing ? 'Saving…' : 'Save' }}
            </button>
            <Link
              :href="indexUrl"
              class="inline-flex h-10 items-center rounded-lg border border-gray-300 bg-white px-5 text-sm font-medium text-slate-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
            >
              Cancel
            </Link>
          </div>
        </form>
      </div>

      <div class="rounded-xl border border-red-200 bg-red-50/80 p-5 dark:border-red-900/50 dark:bg-red-950/30">
        <h2 class="text-sm font-semibold text-red-900 dark:text-red-200">Danger zone</h2>
        <p class="mt-1 text-sm text-red-800/90 dark:text-red-300/90">
          Deleting removes this link from the blog menu immediately.
        </p>
        <Link
          :href="deleteUrl"
          class="mt-4 inline-flex h-10 items-center rounded-lg bg-[#E50012] px-5 text-sm font-medium text-white transition-colors hover:bg-[#cc0010]"
        >
          Delete menu item…
        </Link>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed, watch } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Item {
  id: number
  title: string
  link: string
  sort_order: number
}

const props = defineProps<{
  item: Item
  filters: { search?: string }
}>()

const form = useForm({
  title: props.item.title,
  link: props.item.link,
  sort_order: props.item.sort_order,
  search: props.filters.search || '',
})

watch(
  () => props.filters.search,
  (s) => {
    form.search = s || ''
  },
)

const indexQuery = computed(() => {
  const s = props.filters.search?.trim()
  return s ? { search: s } : {}
})

const indexUrl = computed(() => route('admin.blog-menu.index', indexQuery.value))

const deleteUrl = computed(() =>
  route('admin.blog-menu.delete', { blog_menu_item: props.item.id, ...indexQuery.value }),
)

const submit = () => {
  form.put(route('admin.blog-menu.update', { blog_menu_item: props.item.id }))
}
</script>
