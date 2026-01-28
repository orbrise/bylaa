<template>
  <AdminLayout>
    <Head title="Subscriptions" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Subscriptions</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Manage subscription packages
          </p>
        </div>
        <Link :href="route('admin.subscriptions.create')" class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700">
          Add Subscription
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <div class="flex-1">
          <input
            v-model="search"
            type="text"
            placeholder="Search by title or description..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>
        <select
          v-model="statusFilter"
          @change="handleFilter"
          class="h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Status</option>
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <select
          v-model="durationTypeFilter"
          @change="handleFilter"
          class="h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        >
          <option value="">All Duration Types</option>
          <option value="day">Day</option>
          <option value="week">Week</option>
          <option value="month">Month</option>
          <option value="year">Year</option>
        </select>
      </div>

      <!-- Subscriptions Table -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">TITLE</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">PRICE</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">DURATION</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">STATUS</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ACTIONS</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="subscription in subscriptions.data" :key="subscription.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-4 py-3 whitespace-nowrap">
                  <Link 
                    :href="route('admin.subscriptions.show', { subscription: subscription.id })"
                    class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400 dark:hover:text-brand-300"
                  >
                    {{ subscription.title }}
                  </Link>
                  <div v-if="subscription.description" class="text-xs text-gray-500 dark:text-gray-400 mt-1 line-clamp-1">
                    {{ subscription.description }}
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                    {{ formatCurrency(subscription.price) }}
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-800 dark:text-white/90">
                    {{ subscription.duration_value }} {{ formatDurationType(subscription.duration_type, subscription.duration_value) }}
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span :class="getStatusClass(subscription.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ subscription.status }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right">
                  <div class="flex items-center justify-end gap-2">
                    <Link 
                      :href="route('admin.subscriptions.show', { subscription: subscription.id })" 
                      class="p-2 text-purple-500 hover:text-purple-600 hover:bg-purple-50 dark:text-purple-400 dark:hover:bg-purple-500/10 rounded-lg transition-colors"
                      title="View Details"
                    >
                      <EyeIcon class="w-5 h-5" />
                    </Link>
                    <Link 
                      :href="route('admin.subscriptions.edit', { subscription: subscription.id })" 
                      class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                      title="Edit"
                    >
                      <EditIcon class="w-5 h-5" />
                    </Link>
                    <button 
                      @click="deleteSubscription(subscription)"
                      class="p-2 text-red-500 hover:text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10 rounded-lg transition-colors"
                      title="Delete"
                    >
                      <TrashIcon class="w-5 h-5" />
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="subscriptions.data.length === 0">
                <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                  No subscriptions found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="subscriptions.links && subscriptions.links.length > 3" class="px-4 py-3 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-500 dark:text-gray-400">
              Showing {{ subscriptions.from }} to {{ subscriptions.to }} of {{ subscriptions.total }} subscriptions
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in subscriptions.links"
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
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useDebounceFn } from '@vueuse/core'
import { EyeIcon, EditIcon, TrashIcon } from '@/icons'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const page = usePage()
const { confirm, toast } = useSweetAlert()

interface Subscription {
  id: number
  title: string
  description: string | null
  price: number
  duration_type: string
  duration_value: number
  status: string
}

interface Props {
  subscriptions: {
    data: Subscription[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    status?: string
    duration_type?: string
  }
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || '')
const durationTypeFilter = ref(props.filters.duration_type || '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.subscriptions.index'), {
    search: search.value,
    status: statusFilter.value,
    duration_type: durationTypeFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}, 300)

const handleFilter = () => {
  router.get(route('admin.subscriptions.index'), {
    search: search.value,
    status: statusFilter.value,
    duration_type: durationTypeFilter.value,
  }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const formatCurrency = (amount: number) => {
  const currency = (page.props as any).defaultCurrency || 'AED'
  return `${currency} ${Number(amount).toFixed(2)}`
}

const formatDurationType = (type: string, value: number) => {
  const types: Record<string, string> = {
    day: value === 1 ? 'day' : 'days',
    week: value === 1 ? 'week' : 'weeks',
    month: value === 1 ? 'month' : 'months',
    year: value === 1 ? 'year' : 'years',
  }
  return types[type] || type
}

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    active: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400',
    inactive: 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400',
  }
  return classes[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}

const deleteSubscription = async (subscription: Subscription) => {
  const result = await confirm(
    `Are you sure you want to delete subscription "${subscription.title}"? This action cannot be undone.`,
    'Delete Subscription?'
  )

  if (result.isConfirmed) {
    router.delete(route('admin.subscriptions.destroy', { subscription: subscription.id }), {
      preserveScroll: true,
      onSuccess: () => {
        toast('Subscription deleted successfully', 'success')
      },
      onError: (errors) => {
        toast(errors.message || 'Failed to delete subscription', 'error')
      },
    })
  }
}
</script>
