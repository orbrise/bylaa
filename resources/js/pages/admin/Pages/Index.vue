<template>
  <AdminLayout>
    <Head title="Pages" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Pages</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage website pages
          </p>
        </div>
        <Link :href="route('admin.pages.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
          Add Page
        </Link>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search pages..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Pages Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Default</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Used for</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Published</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="page in pages.data" :key="page.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-1 whitespace-nowrap">
                  <Link :href="route('admin.pages.show', { page: page.id })" class="text-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400">
                    {{ page.title }}
                  </Link>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ page.slug }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span v-if="page.is_default" class="inline-flex items-center rounded-md bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">Yes</span>
                  <span v-else class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">No</span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span v-if="page.is_default && page.usage_label" class="inline-flex items-center rounded-md bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                    {{ page.usage_label }}
                  </span>
                  <span v-else-if="page.is_default" class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                    System
                  </span>
                  <span v-else class="text-sm text-gray-400">—</span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span :class="page.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ page.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <span :class="page.is_published ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ page.is_published ? 'Published' : 'Draft' }}
                  </span>
                </td>
                <td class="px-4 py-1 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(page.created_at) }}</div>
                </td>
                <td class="px-4 py-1 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.pages.show', { page: page.id })" 
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <Link 
                      :href="route('admin.pages.edit', { page: page.id })" 
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deletePage(page)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="pages.data.length === 0">
                <td colspan="8" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No pages found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="pages.links && pages.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ pages.from }} to {{ pages.to }} of {{ pages.total }} pages
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in pages.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm rounded-lg',
                  link.active
                    ? 'bg-brand-500 text-white'
                    : 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed'
                ]"
                v-html="link.label"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { EyeIcon, EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface Page {
  id: number
  title: string
  slug: string
  is_active: boolean
  is_published: boolean
  is_default?: boolean
  usage_label?: string | null
  created_at: string
}

interface Props {
  pages: {
    data: Page[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.pages.index'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const deletePage = (page: Page) => {
  if (confirm(`Are you sure you want to delete "${page.title}"? This action cannot be undone.`)) {
    router.delete(route('admin.pages.destroy', { page: page.id }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}
</script>

