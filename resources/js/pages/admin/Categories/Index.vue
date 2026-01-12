<template>
  <AdminLayout>
    <Head title="Categories" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Categories</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage product categories
          </p>
        </div>
        <Link :href="route('admin.categories.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
          Add Category
        </Link>
      </div>

      <!-- Search -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search categories..."
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
      </div>

      <!-- Categories Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Thumb</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Icon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Subcategories</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="category in categories.data" :key="category.id" class="hover:bg-gray-50 dark:hover:bg-white/[0.03]">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="category.thumb_image" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img :src="getImageUrl(category.thumb_image)" :alt="category.name" class="w-full h-full object-cover" />
                  </div>
                  <div v-else class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">No image</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="category.icon" class="w-8 h-8 flex items-center justify-center">
                    <img v-if="isImageUrl(category.icon)" :src="category.icon" :alt="category.name" class="w-full h-full object-contain" />
                    <div v-else v-html="category.icon"></div>
                  </div>
                  <div v-else class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">—</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <Link :href="route('admin.categories.show', { category: category.id })" class="text-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400">
                    {{ category.name }}
                  </Link>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ category.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300">
                      {{ category.children_count || 0 }} subcategories
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="category.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ category.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(category.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.categories.show', { category: category.id })" 
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="View Details"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <Link 
                      :href="route('admin.categories.attributes', { category: category.id })" 
                      class="p-2 text-purple-500 hover:text-purple-600 hover:bg-purple-50 dark:text-purple-400 dark:hover:bg-purple-500/10 rounded-lg transition-colors"
                      title="Attributes"
                    >
                      <AttributesIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deleteCategory(category)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="categories.data.length === 0">
                <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No categories found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="categories.links && categories.links.length > 3" class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ categories.from }} to {{ categories.to }} of {{ categories.total }} categories
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in categories.links"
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
import { EyeIcon, AttributesIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface Category {
  id: number
  name: string
  slug: string
  is_active: boolean
  created_at: string
  children_count?: number
  thumb_image?: string
  icon?: string
}

interface Props {
  categories: {
    data: Category[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    parent_id?: number
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.categories.index'), { search: search.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const getImageUrl = (path: string) => {
  if (!path) return ''
  // If path starts with http, return as is
  if (path.startsWith('http')) return path
  // Otherwise, prepend storage URL
  return `/storage/${path}`
}

const isImageUrl = (icon: string) => {
  if (!icon) return false
  // Check if it's an image URL or starts with /storage/
  return icon.startsWith('http') || icon.startsWith('/storage/') || icon.startsWith('/')
}

const deleteCategory = (category: Category) => {
  if (confirm(`Are you sure you want to delete "${category.name}"? This action cannot be undone.`)) {
    router.delete(route('admin.categories.destroy', { category: category.id }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}
</script>

