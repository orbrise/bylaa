<template>
  <AdminLayout>
    <Head title="Custom Fields" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Custom Fields</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage custom fields for all categories
          </p>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search custom fields..."
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <div class="w-64">
          <select
            v-model="categoryFilter"
            @change="handleSearch"
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
          >
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
        </div>
      </div>

      <!-- Custom Fields Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Required</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="customField in customFields?.data || []" :key="customField.id" class="hover:bg-gray-50 dark:hover:bg-white/3">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ customField.name }}</div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">{{ customField.slug }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <Link 
                    :href="route('admin.categories.show', { category: customField.category.id })"
                    class="text-sm text-brand-500 hover:text-brand-600 dark:text-brand-400"
                  >
                    {{ customField.category.name }}
                  </Link>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                    {{ customField.type }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="customField.is_required" class="text-success-600 dark:text-success-400">Yes</span>
                  <span v-else class="text-gray-400">No</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="customField.is_active ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ customField.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <Link 
                    :href="route('admin.categories.custom-fields', { category: customField.category.id })"
                    class="text-brand-500 hover:text-brand-600 dark:text-brand-400"
                  >
                    Manage
                  </Link>
                </td>
              </tr>
              <tr v-if="!customFields?.data || customFields.data.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No custom fields found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="customFields?.links && customFields.links.length > 3" class="px-6 py-4 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ customFields?.from || 0 }} to {{ customFields?.to || 0 }} of {{ customFields?.total || 0 }} custom fields
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in customFields?.links || []"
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

const { route } = useRoute()

interface Category {
  id: number
  name: string
}

interface CustomField {
  id: number
  name: string
  slug: string
  type: string
  is_required: boolean
  is_active: boolean
  category: Category
}

interface Props {
  customFields?: {
    data: CustomField[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  categories?: Category[]
  filters?: {
    search?: string
    category_id?: number
  }
}

const props = withDefaults(defineProps<Props>(), {
  customFields: () => ({
    data: [],
    links: [],
    from: 0,
    to: 0,
    total: 0,
  }),
  categories: () => [],
  filters: () => ({}),
})

const search = ref(props.filters?.search || '')
const categoryFilter = ref(props.filters?.category_id || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.custom-fields.index'), { 
    search: search.value,
    category_id: categoryFilter.value || undefined
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)
</script>

