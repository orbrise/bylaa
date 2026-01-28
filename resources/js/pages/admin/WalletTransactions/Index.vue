<template>
  <AdminLayout>
    <Head title="Wallet Transactions" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Wallet Transactions</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">View all wallet transactions</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex flex-wrap items-end gap-4">
        <!-- Per Page -->
        <div class="flex flex-col">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Per Page</label>
          <select
            id="per-page"
            v-model="perPage"
            @change="handlePerPageChange"
            class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
        </div>

        <!-- Search -->
        <div class="flex-1 min-w-[200px]">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 block">Search User</label>
          <input
            v-model="search"
            type="text"
            placeholder="Search by email or name..."
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-1 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>

        <!-- Date From -->
        <div class="flex flex-col">
          <label for="date-from" class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Date From</label>
          <input
            id="date-from"
            v-model="dateFrom"
            type="date"
            :max="dateTo || undefined"
            class="h-9 w-full min-w-[140px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            style="position: relative; z-index: 1;"
            @change="handleDateChange"
          />
        </div>

        <!-- Date To -->
        <div class="flex flex-col">
          <label for="date-to" class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Date To</label>
          <input
            id="date-to"
            v-model="dateTo"
            type="date"
            :min="dateFrom || undefined"
            class="h-9 w-full min-w-[140px] rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            style="position: relative; z-index: 1;"
            @change="handleDateChange"
          />
        </div>

        <!-- Clear Filters -->
        <div class="flex flex-col">
          <button
            @click="clearFilters"
            class="h-9 px-4 py-1 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors"
          >
            Clear
          </button>
        </div>
      </div>

      <!-- Transactions Table -->
      <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Debit</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Credit</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <template v-for="transaction in transactions.data" :key="transaction.id">
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ transaction.wallet?.user?.name || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ transaction.wallet?.user?.email || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <span
                      :class="[
                        'px-2 py-1 text-xs font-medium rounded-full',
                        transaction.type === 0 ? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' : '',
                        transaction.type === 1 ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : '',
                        transaction.type === 2 ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400' : '',
                        transaction.type === 3 ? 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400' : '',
                        transaction.type === 4 ? 'bg-green-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '',
                      ]"
                    >
                      {{ getTypeText(transaction.type)   }}   
                    </span> 
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ formatCurrency(transaction.amount, transaction.wallet?.currency || defaultCurrency) }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-green-600 dark:text-green-400">{{ transaction.debit > 0 ? formatCurrency(transaction.debit, transaction.wallet?.currency || defaultCurrency) : '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ transaction.credit > 0 ? formatCurrency(transaction.credit, transaction.wallet?.currency || defaultCurrency) : '—' }}</div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <span
                      :class="[
                        'px-2 py-1 text-xs font-medium rounded-full',
                        transaction.status === 0 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : '',
                        transaction.status === 1 ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' : '',
                        transaction.status === 2 ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' : '',
                      ]"
                    >
                      {{ getStatusText(transaction.status) }}
                    </span>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ formatDate(transaction.created_at) }}</div>
                  </td>
                </tr>
              </template>
              <tr v-if="transactions.data.length === 0">
                <td colspan="8" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No transactions found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="transactions.links && transactions.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ transactions.from }} to {{ transactions.to }} of {{ transactions.total }} transactions
              </div>
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in transactions.links"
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

const { route } = useRoute()

interface WalletTransaction {
  id: number
  wallet_id: number
  amount: number
  debit: number
  credit: number
  type: number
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
  transactions: {
    data: WalletTransaction[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    search?: string
    date_from?: string
    date_to?: string
    per_page?: number
  }
  defaultCurrency: string
}

const props = defineProps<Props>()

const search = ref(props.filters.search || '')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')
const perPage = ref(props.filters.per_page || 15)

const handleSearch = useDebounceFn(() => {
  applyFilters()
}, 300)

const handleDateChange = () => {
  // Ensure dates are in YYYY-MM-DD format for the input
  if (dateFrom.value) {
    const fromDate = new Date(dateFrom.value)
    if (!isNaN(fromDate.getTime())) {
      dateFrom.value = fromDate.toISOString().split('T')[0]
    }
  }
  if (dateTo.value) {
    const toDate = new Date(dateTo.value)
    if (!isNaN(toDate.getTime())) {
      dateTo.value = toDate.toISOString().split('T')[0]
    }
  }
  applyFilters()
}

const handlePerPageChange = () => {
  applyFilters()
}

const clearFilters = () => {
  search.value = ''
  dateFrom.value = ''
  dateTo.value = ''
  perPage.value = 15
  applyFilters()
}

const applyFilters = () => {
  const params: any = { per_page: perPage.value }
  if (search.value) {
    params.search = search.value
  }
  if (dateFrom.value) {
    params.date_from = dateFrom.value
  }
  if (dateTo.value) {
    params.date_to = dateTo.value
  }
  router.get(route('admin.wallet-transactions.index'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const getTypeText = (type: number): string => {
  switch (type) {
    case 0:
      return 'General'
    case 1:
      return 'Topup'
    case 2:
      return 'Transfer'
    case 3:
      return 'Withdraw'
    case 4:
      return 'Purchase'
    default:
      return 'Unknown'
  }
}

const getStatusText = (status: number): string => {
  switch (status) {
    case 0:
      return 'Pending'
    case 1:
      return 'Completed'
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
</script>

