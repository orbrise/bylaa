<template>
  <AdminLayout>
    <Head :title="`${category.name} - Categories`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.categories.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Categories
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ category.name }}</span>
      </nav>

      <!-- Header -->
        <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ category.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage subcategories for this category
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.categories.order')"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Category Order
          </Link>
          <Link
            :href="route('admin.categories.subcategories.create', { category: category.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Add Subcategory
          </Link>
        </div>
      </div>

      <!-- Category Info Card -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/3">
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center gap-4">
            <div v-if="category.thumb_image" class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
              <img :src="getImageUrl(category.thumb_image)" :alt="category.name" class="w-full h-full object-cover" />
            </div>
            <div v-else class="w-16 h-16 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
              <span class="text-xs text-gray-400">No image</span>
            </div>
            <div v-if="category.icon" class="w-12 h-12 flex items-center justify-center">
              <img v-if="isImageUrl(category.icon)" :src="category.icon" :alt="category.name" class="w-full h-full object-contain" />
              <div v-else v-html="category.icon"></div>
            </div>
            <div v-else class="w-12 h-12 rounded bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
              <span class="text-xs text-gray-400">No icon</span>
            </div>
          </div>
          <Link 
            :href="route('admin.categories.edit', { category: category.id })"
            class="px-4 py-2 text-sm font-meAbu Dhabi
Ajman
Dubai
Sharjahdium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Category
          </Link>
        </div>
        <div class="grid grid-cols-1 md:griAbu Dhabi
Ajman
Dubai
Sharjahd-cols-3 gap-6">
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.slug }}</p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
            <p class="mt-1">
              <span :class="category.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                {{ category.is_active ? 'Active' : 'Inactive' }}
              </span>
            </p>
          </div>
          <div>
            <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Subcategories</label>
            <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subcategories.length }}</p>
          </div>
        </div>
        <div v-if="category.description" class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-800">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</label>
          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.description }}</p>
        </div>
      </div>

      <!-- Subcategories Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90">Subcategories</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Thumb</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Icon</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sort Order</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="subcategory in subcategories" :key="subcategory.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="subcategory.thumb_image" class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img :src="getImageUrl(subcategory.thumb_image)" :alt="subcategory.name" class="w-full h-full object-cover" />
                  </div>
                  <div v-else class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">No image</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="subcategory.icon" class="w-8 h-8 flex items-center justify-center">
                    <img v-if="isImageUrl(subcategory.icon)" :src="subcategory.icon" :alt="subcategory.name" class="w-full h-full object-contain" />
                    <div v-else v-html="subcategory.icon"></div>
                  </div>
                  <div v-else class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                    <span class="text-xs text-gray-400">—</span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ subcategory.name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="subcategory.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ subcategory.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ subcategory.sort_order || 0 }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ formatDate(subcategory.created_at) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.categories.subcategories.edit', { category: category.id, subcategory: subcategory.id })"
                      class="p-2 text-brand-500 hover:text-brand-600 hover:bg-brand-50 dark:text-brand-400 dark:hover:bg-brand-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deleteSubcategory(subcategory)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="subcategories.length === 0">
                <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No subcategories found. Click "Add Subcategory" to create one.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { EditIcon, TrashIcon } from '@/icons'

const { route } = useRoute()

interface Subcategory {
  id: number
  name: string
  slug: string
  is_active: boolean
  sort_order: number
  created_at: string
  thumb_image?: string
  icon?: string
  description?: string
}

interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
  thumb_image?: string
  icon?: string
  sort_order?: number
}

interface Props {
  category: Category
  subcategories: Subcategory[]
}

const props = defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const getImageUrl = (path: string) => {
  if (!path) return ''
  if (path.startsWith('http')) return path
  return `/storage/${path}`
}

const isImageUrl = (icon: string) => {
  if (!icon) return false
  return icon.startsWith('http') || icon.startsWith('/storage/') || icon.startsWith('/')
}

const deleteSubcategory = (subcategory: Subcategory) => {
  if (confirm('Are you sure you want to delete this subcategory?')) {
    router.delete(route('admin.categories.subcategories.destroy', { 
      category: props.category.id, 
      subcategory: subcategory.id 
    }), {
      preserveScroll: true,
      onSuccess: () => {
        router.reload()
      },
    })
  }
}
</script>

