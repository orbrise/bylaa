<template>
  <AdminLayout>
    <Head title="Wallet Transactions" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-2 text-sm">
        <Link :href="route('admin.wallets.index')" class="text-gray-500 hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-400 transition-colors">Wallets</Link>
        <span class="text-gray-400 dark:text-gray-500">/</span>
        <span class="text-gray-800 dark:text-white/90 font-medium">Transactions</span>
      </div>

      <!-- Header Section -->
      <div class="flex items-start justify-between gap-4">
        <div class="flex-1">
          <div class="flex items-center gap-3 mb-4">
            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-brand-100 dark:bg-brand-900/30">
              <TransactionIcon class="w-6 h-6 text-brand-600 dark:text-brand-400" />
            </div>
            <div>
              <h1 class="text-3xl font-bold text-gray-800 dark:text-white/90">Transaction History</h1>
              <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                View all wallet transactions and activity
              </p>
            </div>
          </div>

          <!-- Wallet Info Card -->
          <div class="bg-gradient-to-r from-brand-50 to-purple-50 dark:from-brand-900/20 dark:to-purple-900/20 rounded-xl p-5 border border-brand-200 dark:border-brand-800 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">User</div>
                <div class="text-base font-bold text-gray-800 dark:text-white/90">{{ wallet.user?.name || '—' }}</div>
              </div>
              <div>
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Email</div>
                <div class="text-sm font-medium text-gray-700 dark:text-gray-300 break-all">{{ wallet.user?.email || '—' }}</div>
              </div>
              <div>
                <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-1">Current Balance</div>
                <div class="text-2xl font-bold text-brand-600 dark:text-brand-400">{{ formatCurrency(wallet.balance, wallet.currency) }}</div>
              </div>
            </div>
          </div>
        </div>
        <Link
          :href="route('admin.wallets.index')"
          class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-700 transition-colors shadow-sm hover:shadow"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Back
        </Link>
      </div>

      <!-- Filters -->
      <div class="flex items-center justify-between bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4 shadow-sm">
        <div class="flex items-center gap-3">
          <label for="per-page" class="text-sm font-medium text-gray-700 dark:text-gray-300">Show:</label>
          <select
            id="per-page"
            v-model="perPage"
            @change="handlePerPageChange"
            class="h-9 rounded-lg border-2 border-gray-300 bg-white px-4 py-1 text-sm font-medium text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400 transition-colors"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span class="text-sm text-gray-500 dark:text-gray-400">per page</span>
        </div>
        <div class="text-sm text-gray-600 dark:text-gray-400">
          <span class="font-semibold text-gray-800 dark:text-white/90">{{ transactions.total }}</span> total transactions
        </div>
      </div>

      <!-- Transactions Table -->
      <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0 shadow-sm">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-800/50">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Date & Time</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Type</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Debit</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Credit</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-gray-400 uppercase tracking-wider">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800/50">
              <template v-for="transaction in transactions.data" :key="transaction.id">
                <tr class="hover:bg-gray-50/50 dark:hover:bg-white/5 transition-colors">
                  <td class="px-6 py-3">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ formatDate(transaction.created_at) }}</div>
                  </td>
                  <td class="px-6 py-3">
                    <span :class="[
                      'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold shadow-sm',
                      getTypeClass(transaction.type)
                    ]">
                      <span v-if="transaction.type === 1" class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                      <span v-else-if="transaction.type === 2" class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                      <span v-else-if="transaction.type === 3" class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                      <span v-else class="w-1.5 h-1.5 rounded-full bg-gray-600"></span>
                      {{ getTypeLabel(transaction.type) }}
                    </span>
                  </td>
                  <td class="px-6 py-3">
                    <div class="text-sm font-bold text-gray-800 dark:text-white/90">
                      {{ formatCurrency(transaction.amount, wallet.currency) }}
                    </div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="text-sm font-semibold text-red-600 dark:text-red-400" v-if="transaction.debit > 0">
                      -{{ formatCurrency(transaction.debit, wallet.currency) }}
                    </div>
                    <div class="text-sm text-gray-400 dark:text-gray-500" v-else>—</div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="text-sm font-semibold text-green-600 dark:text-green-400" v-if="transaction.credit > 0">
                      +{{ formatCurrency(transaction.credit, wallet.currency) }}
                    </div>
                    <div class="text-sm text-gray-400 dark:text-gray-500" v-else>—</div>
                  </td>
                  <td class="px-6 py-3">
                    <span :class="[
                      'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold shadow-sm',
                      getStatusClass(transaction.status)
                    ]">
                      <span v-if="transaction.status === 0" class="w-1.5 h-1.5 rounded-full bg-yellow-600 animate-pulse"></span>
                      <span v-else-if="transaction.status === 1" class="w-1.5 h-1.5 rounded-full bg-green-600"></span>
                      <span v-else class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                      {{ getStatusLabel(transaction.status) }}
                    </span>
                  </td>
                </tr>
              </template>
              <tr v-if="transactions.data.length === 0">
                <td colspan="6" class="px-6 py-12 text-center">
                  <div class="flex flex-col items-center gap-2">
                    <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                      <TransactionIcon class="w-8 h-8 text-gray-400 dark:text-gray-500" />
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">No transactions found</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="transactions.links && transactions.links.length > 3" class="px-6 py-4 border-t border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-800/30">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-2">
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Showing</span>
              <span class="text-sm font-bold text-gray-800 dark:text-white/90">{{ transactions.from }}</span>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">to</span>
              <span class="text-sm font-bold text-gray-800 dark:text-white/90">{{ transactions.to }}</span>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">of</span>
              <span class="text-sm font-bold text-gray-800 dark:text-white/90">{{ transactions.total }}</span>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">transactions</span>
            </div>
            <div class="flex gap-1">
              <Link
                v-for="link in transactions.links"
                :key="link.label"
                :href="link.url || '#'"
                :class="[
                  'px-3 py-2 text-sm font-medium rounded-lg transition-all',
                  link.active
                    ? 'bg-brand-500 text-white shadow-md'
                    : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 border border-gray-300 dark:border-gray-700',
                  !link.url && 'opacity-50 cursor-not-allowed pointer-events-none'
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
import { TransactionIcon } from '@/icons'

const { route } = useRoute()

interface Wallet {
  id: number
  user_id: number
  balance: number
  currency: string
  status: number
  user?: {
    id: number
    name: string
    email: string
  }
}

interface Transaction {
  id: number
  wallet_id: number
  amount: number
  debit: number
  credit: number
  type: number
  status: number
  created_at: string
}

interface Props {
  wallet: Wallet
  transactions: {
    data: Transaction[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: {
    per_page?: number
  }
  defaultCurrency: string
}

const props = defineProps<Props>()

const perPage = ref(props.filters.per_page || 15)

const handlePerPageChange = () => {
  router.get(route('admin.wallets.transactions', { wallet: props.wallet.id }), {
    per_page: perPage.value,
  }, {
    preserveState: false,
    preserveScroll: false,
  })
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const formatCurrency = (amount: number, currency: string) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || props.defaultCurrency || 'USD',
  }).format(amount)
}

const getTypeLabel = (type: number) => {
  const types: Record<number, string> = {
    0: 'General',
    1: 'Topup',
    2: 'Transfer',
    3: 'Withdraw',
  }
  return types[type] || 'Unknown'
}

const getTypeClass = (type: number) => {
  const classes: Record<number, string> = {
    0: 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
    1: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
    2: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
    3: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
  }
  return classes[type] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'
}

const getStatusLabel = (status: number) => {
  const statuses: Record<number, string> = {
    0: 'Pending',
    1: 'Completed',
    2: 'Rejected',
  }
  return statuses[status] || 'Unknown'
}

const getStatusClass = (status: number) => {
  const classes: Record<number, string> = {
    0: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
    1: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
    2: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
  }
  return classes[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300'
}
</script>

