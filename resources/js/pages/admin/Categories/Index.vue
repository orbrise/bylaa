<template>
  <AdminLayout>
    <Head title="Categories" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Breadcrumb -->
      <div v-if="breadcrumbs && breadcrumbs.length > 0" class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
        <button @click="navigateToRoot" class="hover:text-brand-500">Categories</button>
        <span v-for="(crumb, index) in breadcrumbs" :key="crumb.id">
          <span>/</span>
          <button 
            v-if="index < breadcrumbs.length - 1"
            @click="navigateToCategory(crumb.id)"
            class="hover:text-brand-500"
          >
            {{ crumb.name }}
          </button>
          <span v-else class="text-gray-800 dark:text-white/90">{{ crumb.name }}</span>
        </span>
      </div>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">
            {{ parent ? `${parent.name} - Subcategories` : 'Categories' }}
          </h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ parent ? `Manage subcategories of ${parent.name}` : 'Manage product categories' }}
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            v-if="!parent"
            :href="route('admin.categories.order')"
            class="px-4 py-1 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            Category Order
          </Link>
          <button
            v-if="parent"
            @click="navigateBack"
            class="px-4 py-1 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
          >
            ← Back
          </button>
          <button
            @click="navigateToCreate"
            class="px-4 py-1 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
          >
            Add {{ parent ? 'Subcategory' : 'Category' }}
          </button>
        </div>
      </div>

      <!-- Bulk Actions Bar -->
      <div v-if="selectedCategories.length > 0" class="flex items-center justify-between p-4 bg-brand-50 dark:bg-brand-900/20 border border-brand-200 dark:border-brand-800 rounded-lg">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          <span class="font-medium">{{ selectedCategories.length }}</span> categor{{ selectedCategories.length === 1 ? 'y' : 'ies' }} selected
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="bulkAction('activate')"
            class="px-3 py-1.5 text-sm font-medium text-success-700 bg-success-100 hover:bg-success-200 dark:bg-success-900/30 dark:text-success-300 dark:hover:bg-success-900/50 rounded-lg transition-colors"
          >
            Activate
          </button>
          <button
            @click="bulkAction('deactivate')"
            class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 rounded-lg transition-colors"
          >
            Deactivate
          </button>
          <button
            @click="bulkAction('delete')"
            class="px-3 py-1.5 text-sm font-medium text-red-700 bg-red-100 hover:bg-red-200 dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50 rounded-lg transition-colors"
          >
            Delete
          </button>
          <button
            @click="selectedCategories = []"
            class="px-3 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200"
          >
            Clear
          </button>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <!-- Per Page -->
        <div class="flex flex-col">
          <!-- <label for="per-page" class="text-sm text-gray-500 dark:text-gray-400 mb-1 whitespace-nowrap">Per page:</label> -->
          <select
            id="per-page"
            v-model="perPage"
            @change="handlePerPageChange"
            class="h-8 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option :value="10" >10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Search -->
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search categories..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>

        <!-- Status Filter -->
        <div class="flex flex-col">
          <!-- <label for="status-filter" class="text-sm text-gray-500 dark:text-gray-400 mb-1 whitespace-nowrap">Status:</label> -->
          <select
            id="status-filter"
            v-model="statusFilter"
            @change="handleStatusChange"
            class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option value="">All</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
      <!-- Categories Table -->
      <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left w-12">
                  <input
                    type="checkbox"
                    :checked="selectedCategories.length === categories.data.length && categories.data.length > 0"
                    :indeterminate="selectedCategories.length > 0 && selectedCategories.length < categories.data.length"
                    @change="toggleSelectAll"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('name')">
                  Details
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('name')">
                  Name
                  <span v-if="sortField === 'name'" class="ml-1">{{ sortDirection === 'asc' ? '↑' : '↓' }}</span>
                </th>
                
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Subcategories</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Custom Fields</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('is_active')">
                  Active
                  <span v-if="sortField === 'is_active'" class="ml-1">{{ sortDirection === 'asc' ? '↑' : '↓' }}</span>
                </th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <template v-for="category in categories.data" :key="category.id">
                <!-- Main Row -->
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                  <td class="px-4 py-1">
                    <input
                      type="checkbox"
                      :value="category.id"
                      v-model="selectedCategories"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </td>

                  <td class="px-4 py-1">
                    <div class="flex items-center gap-2">
                      <button
                       
                        @click="toggleRow(category.id)"
                        class="p-1 hover:bg-gray-100 dark:hover:bg-gray-800 rounded transition-colors"
                      >
                        <ChevronDownIcon v-if="!expandedRows.includes(category.id)" class="w-4 h-4 text-gray-400" />
                        <ChevronUpIcon v-else class="w-4 h-4 text-gray-400" />
                      </button>
                      </div>  
                  </td>
                  <td class="px-4 py-1">
                    <div class="flex items-center gap-2">
                      
                      <button
                        v-if="(category.children_count || 0) > 0"
                        @click="navigateToCategory(category.id)"
                        class="text-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400 e"
                      >
                        {{ category.name }}
                      </button>
                      <Link 
                        v-else
                        :href="route('admin.categories.show', { category: category.id })" 
                        class="text-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400 "
                      >
                        {{ category.name }}
                      </Link>
                    </div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <button
                      v-if="(category.children_count || 0) > 0"
                      @click="navigateToCategory(category.id)"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 cursor-pointer transition-colors"
                      title="View subcategories"
                    >
                      {{ category.children_count || 0 }} subcategor{{ (category.children_count || 0) === 1 ? 'y' : 'ies' }}
                    </button>
                    <span
                      v-else
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300"
                    >
                      {{ category.children_count || 0 }} subcategor{{ (category.children_count || 0) === 1 ? 'y' : 'ies' }}
                    </span>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <Link
                      :href="route('admin.categories.custom-fields', { category: category.id })"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300 hover:bg-purple-200 dark:hover:bg-purple-900/50 cursor-pointer transition-colors"
                      title="Manage custom fields"
                    >
                      {{ category.custom_fields_count || 0 }} custom field{{ (category.custom_fields_count || 0) === 1 ? '' : 's' }}
                    </Link>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input
                        type="checkbox"
                        :checked="category.is_active"
                        @change="toggleStatus(category)"
                        class="sr-only peer"
                      />
                      <div class="admin-toggle-switch"></div>
                    </label>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap text-right">
                    <div class="flex items-center justify-end gap-2">
                      <Link 
                        :href="route('admin.categories.edit', { category: category.id })" 
                        class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                        title="Edit"
                      >
                        <EditIcon class="w-5 h-5" />
                      </Link>
                      <button
                        type="button"
                        @click.prevent="deleteCategory(category)"
                        class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                        title="Delete"
                      >
                        <TrashIcon class="w-5 h-5" />
                      </button>
                    </div>
                  </td>
                </tr>
                <!-- Expanded Details Row -->
                <tr v-if="expandedRows.includes(category.id)" class="bg-gray-50 dark:bg-gray-800/30">
                  <td colspan="7" class="px-4 py-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ID</label>
                        <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.id }}</p>
                      </div>
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Slug</label>
                        <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.slug }}</p>
                      </div>
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</label>
                        <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ category.description || '—' }}</p>
                      </div>
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Picture</label>
                        <div class="mt-1">
                          <div v-if="category.thumb_image" class="w-16 h-16 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800">
                            <img :src="getImageUrl(category.thumb_image)" :alt="category.name" class="w-full h-full object-cover" />
                          </div>
                          <span v-else class="text-xs text-gray-400">No image</span>
                        </div>
                      </div>
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Icon</label>
                        <div class="mt-1">
                          <div v-if="category.icon" class="w-8 h-8 flex items-center justify-center text-gray-600 dark:text-gray-300">
                            <img v-if="isImageUrl(category.icon)" :src="category.icon" :alt="category.name" class="w-full h-full object-contain" />
                            <div v-else v-html="category.icon" class="w-full h-full flex items-center justify-center"></div>
                          </div>
                          <span v-else class="text-xs text-gray-400">No icon</span>
                        </div>
                      </div>
                      <div>
                        <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                        <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(category.created_at) }}</p>
                      </div>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-if="categories.data.length === 0">
                <td colspan="7" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No categories found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="categories.links && categories.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ categories.from }} to {{ categories.to }} of {{ categories.total }} categories
              </div>
             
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
import { ref, watch } from 'vue'
import { Head, Link, router, usePage, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { EditIcon, TrashIcon, ChevronDownIcon, ChevronUpIcon } from '@/icons'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { confirm, success, error, toast } = useSweetAlert()

// Show success flash (e.g. after activate/deactivate) as top-right toast
watch(
  () => (page.props.flash as { success?: string } | undefined)?.success,
  (message) => {
    if (message) {
      toast(message, 'success')
    }
  },
  { immediate: true }
)

interface Category {
  id: number
  name: string
  slug: string
  description?: string
  is_active: boolean
  created_at: string
  children_count?: number
  custom_fields_count?: number
  thumb_image?: string
  icon?: string
}

interface Breadcrumb {
  id: number
  name: string
  slug: string
}

interface ParentCategory {
  id: number
  name: string
  slug: string
  parent_id?: number | null
}

interface Props {
  categories: {
    data: Category[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  parent?: ParentCategory | null
  breadcrumbs?: Breadcrumb[]
  filters: {
    search?: string
    parent_id?: number
    per_page?: number
    status?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const perPage = ref(props.filters.per_page || 3)
const statusFilter = ref(props.filters.status || '')
const selectedCategories = ref<number[]>([])
const expandedRows = ref<number[]>([])
const sortField = ref<string | null>(null)
const sortDirection = ref<'asc' | 'desc'>('asc')

const handleSearch = useDebounceFn(() => {
  const params: any = { search: search.value, per_page: perPage.value }
  if (statusFilter.value) {
    params.status = statusFilter.value
  }
  if (props.parent) {
    params.parent = props.parent.id
  }
  router.get(route('admin.categories.index'), params, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handlePerPageChange = () => {
  const params: any = { per_page: perPage.value }
  if (search.value) {
    params.search = search.value
  }
  if (statusFilter.value) {
    params.status = statusFilter.value
  }
  if (props.parent) {
    params.parent = props.parent.id
  }
  router.get(route('admin.categories.index'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const handleStatusChange = () => {
  const params: any = { per_page: perPage.value }
  if (search.value) {
    params.search = search.value
  }
  if (statusFilter.value) {
    params.status = statusFilter.value
  }
  if (props.parent) {
    params.parent = props.parent.id
  }
  router.get(route('admin.categories.index'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const navigateToCategory = (categoryId: number) => {
  router.get(route('admin.categories.index'), { parent: categoryId }, {
    preserveState: false,
    preserveScroll: false,
  })
}

const navigateToRoot = () => {
  router.get(route('admin.categories.index'), {}, {
    preserveState: false,
    preserveScroll: false,
  })
}

const navigateBack = () => {
  if (props.parent?.parent_id) {
    router.get(route('admin.categories.index'), { parent: props.parent.parent_id }, {
      preserveState: false,
      preserveScroll: false,
    })
  } else {
    navigateToRoot()
  }
}

const navigateToCreate = () => {
  const params: any = {}
  if (props.parent) {
    params.parent = props.parent.id
  }
  router.get(route('admin.categories.create'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const toggleRow = (categoryId: number) => {
  const index = expandedRows.value.indexOf(categoryId)
  if (index > -1) {
    expandedRows.value.splice(index, 1)
  } else {
    expandedRows.value.push(categoryId)
  }
}

const toggleSelectAll = () => {
  if (selectedCategories.value.length === props.categories.data.length) {
    selectedCategories.value = []
  } else {
    selectedCategories.value = props.categories.data.map(c => c.id)
  }
}

const toggleSort = (field: string) => {
  if (sortField.value === field) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortDirection.value = 'asc'
  }
  // TODO: Implement actual sorting on backend
}

const toggleStatus = async (category: Category) => {
  router.put(route('admin.categories.update', { category: category.id }), {
    is_active: !category.is_active
  }, {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      // Update local state immediately for better UX
      const cat = props.categories.data.find(c => c.id === category.id)
      if (cat) {
        cat.is_active = !category.is_active
      }
    },
    onError: () => {
      error('Failed to update category status.')
    }
  })
}

const bulkAction = async (action: string) => {
  if (selectedCategories.value.length === 0) {
    error('Please select at least one category.')
    return
  }

  const actionText = action === 'delete' ? 'delete' : action === 'activate' ? 'activate' : 'deactivate'
  const result = await confirm(
    `Are you sure you want to ${actionText} ${selectedCategories.value.length} categor${selectedCategories.value.length === 1 ? 'y' : 'ies'}?`,
    `Bulk ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}?`
  )

  if (result.isConfirmed) {
    const form = useForm({
      ids: selectedCategories.value,
      action: action,
      parent_id: props.parent?.id || null
    })

    form.post(route('admin.categories.bulk-update'), {
      preserveScroll: true,
      onSuccess: () => {
        selectedCategories.value = []
        success(`Categories ${actionText}d successfully!`)
        router.reload()
      },
      onError: () => {
        error('Failed to perform bulk action.')
      }
    })
  }
}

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
  // Check if it's an image URL or starts with /storage/ or /
  // If it contains <svg, it's SVG HTML code, not an image URL
  if (icon.trim().toLowerCase().includes('<svg')) return false
  return icon.startsWith('http') || icon.startsWith('/storage/') || icon.startsWith('/')
}

const deleteCategory = async (category: Category) => {
  const result = await confirm(
    `Are you sure you want to delete "${category.name}"? This action cannot be undone.`,
    'Delete Category?'
  )

  if (!result.isConfirmed) return

  const routeParams: { category: number; parent?: number } = { category: category.id }
  if (props.parent) {
    routeParams.parent = props.parent.id
  }
  const url = route('admin.categories.destroy', routeParams)

  router.post(url, { _method: 'DELETE' }, {
    preserveScroll: true,
    preserveState: false,
    onSuccess: () => {
      toast('Category deleted successfully.', 'success')
    },
    onError: () => {
      error('Failed to delete category.')
    },
  })
}
</script>
