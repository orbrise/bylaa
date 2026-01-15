<template>
  <AdminLayout>
    <Head title="Packages" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Packages</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage promotion packages for ads
          </p>
        </div>
        <Link :href="route('admin.packages.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600">
          Add Package
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search by name or short name..."
            class="w-full h-11 rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          @change="handleFilter"
          class="h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
        <select
          v-model="recommendedFilter"
          @change="handleFilter"
          class="h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All</option>
          <option value="1">Recommended</option>
          <option value="0">Not Recommended</option>
        </select>
        <select
          v-model="perPage"
          @change="handlePerPageChange"
          class="h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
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
      <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left w-12">
                  <input
                    type="checkbox"
                    :checked="selectedPackages.length === packages.data.length && packages.data.length > 0"
                    :indeterminate="selectedPackages.length > 0 && selectedPackages.length < packages.data.length"
                    @change="toggleSelectAll"
                    class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                  />
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('name')">
                  Name
                  <span v-if="sortField === 'name'" class="ml-1">{{ sortDirection === 'asc' ? '↑' : '↓' }}</span>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('price')">
                  Price
                  <span v-if="sortField === 'price'" class="ml-1">{{ sortDirection === 'asc' ? '↑' : '↓' }}</span>
                </th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Currency</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider cursor-pointer" @click="toggleSort('active')">
                  Active
                  <span v-if="sortField === 'active'" class="ml-1">{{ sortDirection === 'asc' ? '↑' : '↓' }}</span>
                </th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <template v-for="pkg in packages.data" :key="pkg.id">
                <!-- Main Row -->
                <tr class="hover:bg-gray-50 dark:hover:bg-white/3">
                  <td class="px-4 py-1">
                    <input
                      type="checkbox"
                      :value="pkg.id"
                      v-model="selectedPackages"
                      class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                    />
                  </td>
                  <td class="px-4 py-1">
                    <div class="flex items-center gap-2">
                      <Link 
                        :href="route('admin.packages.show', { package: pkg.id })" 
                        class="text-sm font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400"
                      >
                        {{ pkg.name }}
                      </Link>
                      <span v-if="pkg.short_name" class="px-2 py-0.5 text-xs font-medium bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400 rounded">
                        {{ pkg.short_name }}
                      </span>
                      <span v-if="pkg.recommended" class="px-2 py-0.5 text-xs font-medium bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-400 rounded-full">
                        Recommended
                      </span>
                    </div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                      {{ formatPrice(pkg.price) }}
                    </div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ pkg.currency }}</div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input
                        type="checkbox"
                        :checked="pkg.active"
                        @change="toggleStatus(pkg)"
                        class="sr-only peer"
                      />
                      <div class="admin-toggle-switch"></div>
                    </label>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap text-right">
                    <div class="flex items-center justify-end gap-2">
                      <Link 
                        :href="route('admin.packages.edit', { package: pkg.id })" 
                        class="px-3 py-1.5 text-sm font-medium text-white bg-brand-500 hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700 rounded-lg transition-colors"
                        title="Edit"
                      >
                        Edit
                      </Link>
                      <button 
                        @click="deletePackage(pkg)"
                        class="px-3 py-1.5 text-sm font-medium text-white bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-700 rounded-lg transition-colors"
                        title="Delete"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-if="packages.data.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  No packages found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="packages.links && packages.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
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
import { ref } from 'vue'
import { Head, Link, router, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { confirm, success, error } = useSweetAlert()

interface Package {
  id: number
  name: string
  short_name: string | null
  ribbon: string | null
  show_badge: boolean
  price: string | number
  currency: string
  promotion_time: number
  pictures_limit: number
  publication_duration: number
  facebook_ads_duration: number | null
  google_ads_duration: number | null
  twitter_ads_duration: number | null
  linkedin_ads_duration: number | null
  description: string | null
  position: number
  recommended: boolean
  active: boolean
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
    status?: string
    recommended?: string
    per_page?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')
const recommendedFilter = ref(props.filters.recommended || '')
const perPage = ref(props.filters.per_page || '10')
const selectedPackages = ref<number[]>([])
const sortField = ref<string | null>(null)
const sortDirection = ref<'asc' | 'desc'>('asc')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.packages.index'), {
    search: search.value,
    status: statusFilter.value,
    recommended: recommendedFilter.value,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleFilter = () => {
  router.get(route('admin.packages.index'), {
    search: search.value,
    status: statusFilter.value,
    recommended: recommendedFilter.value,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const handlePerPageChange = () => {
  router.get(route('admin.packages.index'), {
    search: search.value,
    status: statusFilter.value,
    recommended: recommendedFilter.value,
    per_page: perPage.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const formatPrice = (price: string | number) => {
  return Number(price).toFixed(2)
}

const toggleSelectAll = () => {
  if (selectedPackages.value.length === props.packages.data.length) {
    selectedPackages.value = []
  } else {
    selectedPackages.value = props.packages.data.map(p => p.id)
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

const toggleStatus = async (pkg: Package) => {
  router.put(route('admin.packages.update', { package: pkg.id }), {
    ...pkg,
    active: !pkg.active,
  }, {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      // Update local state immediately for better UX
      const p = props.packages.data.find(p => p.id === pkg.id)
      if (p) {
        p.active = !pkg.active
      }
    },
    onError: () => {
      error('Failed to update package status.')
    }
  })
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
    const form = useForm({
      ids: selectedPackages.value,
      action: action,
    })

    form.post(route('admin.packages.bulk-update'), {
      preserveScroll: true,
      onSuccess: () => {
        selectedPackages.value = []
        success(`Packages ${actionText}d successfully!`)
        router.reload()
      },
      onError: () => {
        error('Failed to perform bulk action.')
      }
    })
  }
}

const deletePackage = async (pkg: Package) => {
  const result = await confirm(
    `Are you sure you want to delete "${pkg.name}"? This action cannot be undone.`,
    'Delete Package?'
  )

  if (result.isConfirmed) {
    router.delete(route('admin.packages.destroy', { package: pkg.id }), {
      preserveScroll: true,
      onSuccess: () => {
        success('Package deleted successfully!')
        router.reload()
      },
      onError: () => {
        error('Failed to delete package.')
      }
    })
  }
}
</script>

