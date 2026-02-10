<template>
  <AdminLayout>
    <Head title="Packages" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Packages</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage packages (Simple, Promotion, and Extra Boost)
          </p>
        </div>
        <Link :href="route('admin.packages.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
          Add Package
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-3 flex-wrap">
        <div class="flex-1 min-w-[200px]">
          <input
            v-model="search"
            type="text"
            placeholder="Search by title..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <select
          v-model="typeFilter"
          @change="handleFilter"
          class="h-9 w-[140px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Types</option>
          <option :value="0">Simple</option>
          <option :value="1">Promotion</option>
          <option :value="2">Boost</option>
        </select>
        <select
          v-model="statusFilter"
          @change="handleFilter"
          class="h-9 w-[140px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
        <select
          v-model="recommendedFilter"
          @change="handleFilter"
          class="h-9 w-[160px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All</option>
          <option value="1">Recommended</option>
          <option value="0">Not Recommended</option>
        </select>
        <select
          v-model="perPage"
          @change="handlePerPageChange"
          class="h-9 w-[100px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
        <button
          v-if="hasActiveFilters"
          @click="clearFilters"
          class="h-9 px-4 py-1 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors whitespace-nowrap"
        >
          Clear Filters
        </button>
      </div>

      <!-- Bulk Actions Bar -->
      <div v-if="selectedPackages.length > 0" class="flex items-center justify-between p-4 bg-brand-50 dark:bg-brand-900/20 border border-brand-200 dark:border-brand-800 rounded-lg">
        <div class="text-sm text-gray-700 dark:text-gray-300">
          <span class="font-medium">{{ selectedPackages.length }}</span> package{{ selectedPackages.length === 1 ? '' : 's' }} selected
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
            @click="selectedPackages = []"
            class="px-3 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200"
          >
            Clear
          </button>
        </div>
      </div>

      <!-- Packages Table -->
      <div class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-gray-700">
              <tr>
                <th class="px-6 py-4 text-left w-12">
                  <input
                    type="checkbox"
                    :checked="selectedPackages.length === packages.data.length && packages.data.length > 0"
                    :indeterminate="selectedPackages.length > 0 && selectedPackages.length < packages.data.length"
                    @change="toggleSelectAll"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                </th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Type</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Sort / Display</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Title</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Duration & Price</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-white/3">
              <template v-for="pkg in packages.data" :key="pkg.id">
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition-colors">
                  <td class="px-6 py-4">
                    <input
                      type="checkbox"
                      :value="pkg.id"
                      v-model="selectedPackages"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </td>
                  <td class="px-6 py-4">
                    <div class="flex flex-col gap-1">
                      <span :class="[
                        'inline-flex w-fit px-2.5 py-1 text-xs font-semibold rounded-full',
                        pkg.type === 0 ? 'bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-400'
                        : pkg.type === 2 ? 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400'
                        : 'bg-purple-100 text-purple-800 dark:bg-purple-500/20 dark:text-purple-400'
                      ]">
                        {{ pkg.type === 0 ? 'Simple' : pkg.type === 2 ? 'Boost' : 'Promotion' }}
                      </span>
                      <span v-if="pkg.type === 0 && pkg.is_spotlight" class="inline-flex w-fit px-2.5 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">
                        Spotlight
                      </span>
                      <template v-if="pkg.type === 2 && pkg.boost_options && pkg.boost_options.length > 0">
                        <span
                          v-for="opt in pkg.boost_options"
                          :key="opt"
                          class="inline-flex w-fit px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-300 capitalize"
                        >
                          {{ opt }}
                        </span>
                      </template>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="flex flex-col gap-0.5 text-sm text-gray-700 dark:text-gray-300">
                      <span>Sort Order: {{ pkg.sort_order ?? '-' }}</span>
                      <span>Display Item: {{ pkg.number_of_item_display ?? '-' }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <div class="flex flex-col gap-1.5">
                      <Link 
                        :href="route('admin.packages.show', { package: pkg.id })" 
                        class="text-sm font-semibold text-gray-900 hover:text-brand-600 dark:text-white/90 dark:hover:text-brand-400 transition-colors"
                      >
                        {{ pkg.title }}
                      </Link>
                     
                      <div class="flex flex-col gap-1 mt-1">
                      
                        <span v-if="pkg.recommended" class="inline-flex w-fit px-2 py-0.5 text-xs font-medium bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-400 rounded-full">
                          Recommended
                        </span>
                        <span v-if="pkg.is_ribbon" class="inline-flex w-fit px-2 py-0.5 text-xs font-medium bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400 rounded-full">
                          Ribbon
                        </span>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4">
                    <div v-if="pkg.type === 2" class="flex flex-col gap-1 text-sm text-gray-800 dark:text-white/90">
                      <div v-if="pkg.formatted_duration || pkg.formatted_price">
                        <span v-if="pkg.formatted_duration" class="font-medium">{{ pkg.formatted_duration }}</span>
                        <span v-if="pkg.formatted_duration && pkg.formatted_price" class="text-gray-500 dark:text-gray-400 mx-1.5">•</span>
                        <span v-if="pkg.formatted_price" class="font-semibold text-brand-600 dark:text-brand-400">{{ pkg.formatted_price }}</span>
                      </div>
                      <span v-else-if="pkg.formatted_price" class="font-semibold text-brand-600 dark:text-brand-400">{{ pkg.formatted_price }}</span>
                    </div>
                    <div v-else-if="(pkg.type === 0 || pkg.type === 2) && pkg.options && pkg.options.length > 0" class="flex flex-col gap-1">
                      <div 
                        v-for="(option, index) in pkg.options" 
                        :key="index"
                        class="text-sm text-gray-800 dark:text-white/90"
                      >
                        <span class="font-medium">{{ option.formatted_duration }}</span>
                        <span class="text-gray-500 dark:text-gray-400 mx-1.5">•</span>
                        <span class="font-semibold text-brand-600 dark:text-brand-400">{{ option.formatted_price }}</span>
                      </div>
                    </div>
                    <div v-else-if="pkg.type === 1 && pkg.simple_packages && pkg.simple_packages.length > 0" class="flex flex-col gap-1">
                      <div 
                        v-for="(sp, index) in pkg.simple_packages" 
                        :key="index"
                        class="text-sm text-gray-800 dark:text-white/90"
                      >
                        <span class="font-medium text-gray-700 dark:text-gray-300">{{ sp.title }}</span>
                       <br>
                        <span v-if="sp.selected_option" class="font-medium">{{ sp.selected_option.formatted_duration }}</span>
                        <span v-if="sp.selected_option" class="text-gray-500 dark:text-gray-400 mx-1.5">•</span>
                        <span v-if="sp.selected_option" class="font-semibold text-brand-600 dark:text-brand-400">{{ sp.selected_option.formatted_price }}</span>
                      </div>
                    </div>
                    <div v-else class="text-sm text-gray-400">-</div>
                  </td>
                  <td class="px-6 py-4">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input
                        type="checkbox"
                        :checked="pkg.status === 1"
                        @change="toggleStatus(pkg)"
                        class="sr-only peer"
                      />
                      <div class="admin-toggle-switch"></div>
                    </label>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-right">
                    <div class="flex items-center justify-end gap-2">
                      <Link 
                        :href="route('admin.packages.edit', { package: pkg.id })" 
                        class="px-3 py-1.5 text-sm font-medium text-white bg-brand-500 hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700 rounded-lg transition-colors shadow-sm"
                        title="Edit"
                      >
                        Edit
                      </Link>
                      <button 
                        @click="deletePackage(pkg)"
                        class="px-3 py-1.5 text-sm font-medium text-white bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-700 rounded-lg transition-colors shadow-sm"
                        title="Delete"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-if="packages.data.length === 0">
                <td colspan="7" class="px-6 py-16 text-center">
                  <div class="flex flex-col items-center gap-3">
                    <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                      <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900 dark:text-white/90">No packages found</p>
                      <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Try adjusting your search or filters</p>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="packages.links && packages.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ packages.from }} to {{ packages.to }} of {{ packages.total }} packages
              </div>
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in packages.links"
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
import { ref, computed, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { useSweetAlert } from '@/composables/useSweetAlert'
import apiService from '@/services/api'

const { route } = useRoute()
const { confirm, success, error } = useSweetAlert()

interface Package {
  id: number
  type: number // 0: Simple, 1: Promotion, 2: Boost
  slug: string
  title: string
  short_description?: string
  country?: { id: number; name: string }
  is_ribbon: boolean
  ribbon_color?: string
  status: number
  sort_order: number
  number_of_item_display?: number | null
  recommended: boolean
  description?: string
  options?: Array<{
    duration_value: number
    duration_type: string
    formatted_duration: string
    price: number
    currency: string
    formatted_price: string
  }>
  simple_packages?: Array<{
    id: number
    title: string
    selected_option?: {
      formatted_duration: string
      formatted_price: string
    }
  }>
  is_spotlight?: boolean
  boost_options?: string[]
  price?: number | null
  currency?: string | null
  formatted_price?: string
  formatted_duration?: string | null
}

interface Props {
  packages: {
    data: Package[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    type?: string
    status?: string
    recommended?: string
    per_page?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const typeFilter = ref(props.filters.type || '')
const statusFilter = ref(props.filters.status || '')
const recommendedFilter = ref(props.filters.recommended || '')
const perPage = ref(props.filters.per_page || '10')
const selectedPackages = ref<number[]>([])

// Computed property to check if any filters are active
const hasActiveFilters = computed(() => {
  return !!(search.value || typeFilter.value || statusFilter.value || recommendedFilter.value)
})

// Watch for prop changes to sync filters with URL
watch(() => props.filters, (newFilters) => {
  search.value = newFilters.search || ''
  typeFilter.value = newFilters.type || ''
  statusFilter.value = newFilters.status || ''
  recommendedFilter.value = newFilters.recommended || ''
  perPage.value = newFilters.per_page || '10'
}, { immediate: true })

const handleSearch = useDebounceFn(() => {
  applyFilters()
}, 300)

const handleFilter = () => {
  applyFilters()
}

const handlePerPageChange = () => {
  applyFilters()
}

const applyFilters = () => {
  const filters: Record<string, string> = {}
  
  if (search.value) filters.search = search.value
  if (typeFilter.value) filters.type = typeFilter.value
  if (statusFilter.value) filters.status = statusFilter.value
  if (recommendedFilter.value) filters.recommended = recommendedFilter.value
  if (perPage.value && perPage.value !== '10') filters.per_page = perPage.value

  router.get(route('admin.packages.index'), filters, {
    preserveState: false,
    preserveScroll: false,
    replace: true,
  })
}

const clearFilters = () => {
  search.value = ''
  typeFilter.value = ''
  statusFilter.value = ''
  recommendedFilter.value = ''
  perPage.value = '10'
  
  router.get(route('admin.packages.index'), {}, {
    preserveState: false,
    preserveScroll: false,
    replace: true,
  })
}

const toggleSelectAll = () => {
  if (selectedPackages.value.length === props.packages.data.length) {
    selectedPackages.value = []
  } else {
    selectedPackages.value = props.packages.data.map(p => p.id)
  }
}

const toggleStatus = async (pkg: Package) => {
  try {
    const newStatus = pkg.status === 1 ? 0 : 1
    await apiService.put(route('admin.packages.update', { package: pkg.id }), {
      status: newStatus,
      slug: pkg.slug,
    })
    
    // Update local state immediately for better UX
    const p = props.packages.data.find(p => p.id === pkg.id)
    if (p) {
      p.status = newStatus
    }
    
    success('Package status updated successfully!')
  } catch (err: any) {
    error(err.response?.data?.message || 'Failed to update package status.')
  }
}

const bulkAction = async (action: string) => {
  if (selectedPackages.value.length === 0) {
    error('Please select at least one package.')
    return
  }

  const actionText = action === 'delete' ? 'delete' : action === 'activate' ? 'activate' : 'deactivate'
  const result = await confirm(
    `Are you sure you want to ${actionText} ${selectedPackages.value.length} package${selectedPackages.value.length === 1 ? '' : 's'}?`,
    `Bulk ${actionText.charAt(0).toUpperCase() + actionText.slice(1)}?`
  )

  if (result.isConfirmed) {
    try {
      await apiService.post(route('admin.packages.bulk-update'), {
        ids: selectedPackages.value,
        action: action,
      })
      
      selectedPackages.value = []
      success(`Packages ${actionText}d successfully!`)
      router.reload()
    } catch (err: any) {
      error(err.response?.data?.message || 'Failed to perform bulk action.')
    }
  }
}

const deletePackage = async (pkg: Package) => {
  const result = await confirm(
    `Are you sure you want to delete "${pkg.title}"? This action cannot be undone.`,
    'Delete Package?'
  )

  if (result.isConfirmed) {
    try {
      await apiService.delete(route('admin.packages.destroy', { package: pkg.id }))
      success('Package deleted successfully!')
      router.reload()
    } catch (err: any) {
      error(err.response?.data?.message || 'Failed to delete package.')
    }
  }
}
</script>
