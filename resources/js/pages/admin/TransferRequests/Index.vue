<template>
  <AdminLayout>
    <Head title="Transfer Requests" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Transfer Requests</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage wallet topup requests</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex items-center gap-4">
        <!-- Per Page -->
        <div class="flex flex-col">
          <select
            id="per-page"
            v-model="perPage"
            @change="handlePerPageChange"
            class="h-8 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option :value="10">10</option>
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
            placeholder="Search by email or name..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>

        <!-- Status Filter -->
        <div class="flex flex-col">
          <select
            id="status-filter"
            v-model="statusFilter"
            @change="handleStatusChange"
            class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option value="">All</option>
            <option :value="0">Pending</option>
            <option :value="1">Accepted</option>
            <option :value="2">Rejected</option>
          </select>
        </div>
      </div>

      <!-- Requests Table -->
      <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Reference</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Slip Image</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <template v-for="request in requests.data" :key="request.id">
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ request.wallet?.user?.name || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ request.wallet?.user?.email || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ formatCurrency(request.amount, request.wallet?.currency || defaultCurrency) }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400 max-w-xs truncate">{{ request.reference_text || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <a
                      v-if="request.slip_image"
                      :href="request.slip_image"
                      target="_blank"
                      class="text-blue-500 hover:text-blue-600 hover:underline text-sm"
                    >
                      View Image
                    </a>
                    <span v-else class="text-sm text-gray-400">—</span>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <span
                      :class="[
                        'px-2 py-1 text-xs font-medium rounded-full',
                        request.status === 0 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : '',
                        request.status === 1 ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : '',
                        request.status === 2 ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '',
                      ]"
                    >
                      {{ getStatusText(request.status) }}
                    </span>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ formatDate(request.created_at) }}</div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap text-right">
                    <div v-if="request.status === 0" class="flex items-center justify-end gap-2">
                      <button
                        @click="acceptRequest(request)"
                        class="px-3 py-1.5 text-sm font-medium text-white bg-green-500 rounded-lg hover:bg-green-600 transition-colors"
                      >
                        Accept
                      </button>
                      <button
                        @click="rejectRequest(request)"
                        class="px-3 py-1.5 text-sm font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition-colors"
                      >
                        Reject
                      </button>
                    </div>
                    <span v-else class="text-sm text-gray-400">—</span>
                  </td>
                </tr>
              </template>
              <tr v-if="requests.data.length === 0">
                <td colspan="8" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No transfer requests found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="requests.links && requests.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ requests.from }} to {{ requests.to }} of {{ requests.total }} requests
              </div>
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in requests.links"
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
import { useDebounceFn } from '@vueuse/core'
import { useRoute } from '@/composables/useRoute'
import axios from 'axios'
import { useSweetAlert } from '@/composables/useSweetAlert'

const { route } = useRoute()
const { confirm, toast } = useSweetAlert()

interface WalletTransferRequest {
  id: number
  wallet_id: number
  type: number
  amount: number
  slip_image: string | null
  reference_text: string | null
  status: number
  created_at: string
  wallet?: {
    currency?: string
    user?: {
      name: string
      email: string
    }
  }
}

interface Props {
  requests: {
    data: WalletTransferRequest[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    status?: string
    per_page?: number
  }
  defaultCurrency: string
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const perPage = ref(props.filters.per_page || 10)
const statusFilter = ref(props.filters.status || '')

const handleSearch = useDebounceFn(() => {
  const params: any = { search: search.value, per_page: perPage.value }
  if (statusFilter.value) {
    params.status = statusFilter.value
  }
  router.get(route('admin.transfer-requests.index'), params, {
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
  router.get(route('admin.transfer-requests.index'), params, {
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
  router.get(route('admin.transfer-requests.index'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const getStatusText = (status: number): string => {
  switch (status) {
    case 0:
      return 'Pending'
    case 1:
      return 'Accepted'
    case 2:
      return 'Rejected'
    default:
      return 'Unknown'
  }
}

const formatCurrency = (amount: number, currency: string) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || props.defaultCurrency || 'USD',
  }).format(amount)
}

const formatDate = (date: string): string => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const acceptRequest = async (request: WalletTransferRequest) => {
  const result = await confirm(
    `Are you sure you want to accept this transfer request of ${formatCurrency(request.amount, request.wallet?.currency || props.defaultCurrency)}?`,
    'Accept Transfer Request?'
  )

  if (result.isConfirmed) {
    try {
      const response = await axios.post(route('admin.transfer-requests.accept', { transferRequest: request.id }))
      if (response.data.success) {
        toast(response.data.message || 'Transfer request accepted successfully!', 'success')
        router.reload({ only: ['requests'] })
      }
    } catch (err: any) {
      toast(err.response?.data?.message || 'Failed to accept transfer request.', 'error')
    }
  }
}

const rejectRequest = async (request: WalletTransferRequest) => {
  const result = await confirm(
    `Are you sure you want to reject this transfer request of ${formatCurrency(request.amount, request.wallet?.currency || props.defaultCurrency)}?`,
    'Reject Transfer Request?'
  )

  if (result.isConfirmed) {
    try {
      const response = await axios.post(route('admin.transfer-requests.reject', { transferRequest: request.id }))
      if (response.data.success) {
        toast(response.data.message || 'Transfer request rejected successfully!', 'success')
        router.reload({ only: ['requests'] })
      }
    } catch (err: any) {
      toast(err.response?.data?.message || 'Failed to reject transfer request.', 'error')
    }
  }
}
</script>

