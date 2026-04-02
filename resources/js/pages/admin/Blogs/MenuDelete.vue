<template>
  <AdminLayout>
    <Head title="Delete menu item" />

    <div class="mx-auto max-w-lg space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
          <Link :href="indexUrl" class="hover:text-brand-600 dark:hover:text-brand-400">Blog menu</Link>
          <span>/</span>
          <Link :href="editUrl" class="hover:text-brand-600 dark:hover:text-brand-400">Edit</Link>
          <span>/</span>
          <span class="text-gray-700 dark:text-gray-300">Delete</span>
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

      <div class="rounded-xl border border-gray-200 bg-white p-8 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
        <div
          class="mx-auto mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950/50 dark:text-red-400"
          aria-hidden="true"
        >
          <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
            />
          </svg>
        </div>
        <h1 class="text-center text-xl font-bold text-gray-900 dark:text-white/90">Delete this menu item?</h1>
        <p class="mt-2 text-center text-sm text-gray-500 dark:text-gray-400">
          This will remove the link from your blog navigation. You can add it again later from the blog menu page.
        </p>

        <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-sm dark:border-gray-600 dark:bg-gray-900/40">
          <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Blog title</p>
          <p class="font-medium text-slate-800 dark:text-slate-200">{{ item.title }}</p>
          <p class="mt-3 text-xs font-medium text-slate-500 dark:text-slate-400">Blog link</p>
          <p class="mt-0.5 font-mono text-xs text-slate-600 dark:text-slate-400">{{ item.link }}</p>
          <p class="mt-2 text-xs text-slate-500 dark:text-slate-500">
            Sort order: {{ item.sort_order }}
          </p>
        </div>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
          <Link
            :href="editUrl"
            class="inline-flex h-11 min-w-[7rem] items-center justify-center rounded-lg border border-gray-300 bg-white px-5 text-sm font-medium text-slate-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
          >
            Cancel
          </Link>
          <button
            type="button"
            :disabled="processing"
            class="inline-flex h-11 min-w-[7rem] items-center justify-center rounded-lg bg-[#E50012] px-5 text-sm font-medium text-white transition-colors hover:bg-[#cc0010] disabled:opacity-50"
            @click="confirmDestroy"
          >
            {{ processing ? 'Deleting…' : 'Delete' }}
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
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

const processing = ref(false)

const indexQuery = computed(() => {
  const s = props.filters.search?.trim()
  return s ? { search: s } : {}
})

const indexUrl = computed(() => route('admin.blog-menu.index', indexQuery.value))

const editUrl = computed(() =>
  route('admin.blog-menu.edit', { blog_menu_item: props.item.id, ...indexQuery.value }),
)

const destroyUrl = computed(() => {
  const base = route('admin.blog-menu.destroy', { blog_menu_item: props.item.id })
  const s = props.filters.search?.trim()
  if (!s) {
    return base
  }
  const sep = base.includes('?') ? '&' : '?'
  return `${base}${sep}search=${encodeURIComponent(s)}`
})

const confirmDestroy = () => {
  processing.value = true
  router.delete(destroyUrl.value, {
    onFinish: () => {
      processing.value = false
    },
  })
}
</script>
