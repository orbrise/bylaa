<template>
  <AdminLayout>
    <Head title="Wallets" />
    
    <div class="space-y-6 w-full min-w-0">
      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Wallets</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Manage user wallets</p>
        </div>
      </div>

      <!-- General Actions Bar -->
      <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-800 rounded-lg">
        <div class="flex-1">
          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase mb-1 block">Search User</label>
          <div class="relative">
            <input
              v-model="generalSearch"
              type="text"
              placeholder="Search by email or name..."
              class="w-100 h-9 rounded-lg border border-gray-300 bg-white px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
              @input="handleGeneralSearch"
            />
            <div v-if="generalSearchResults.length > 0" class="absolute  z-10 w-100 mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg max-h-60 overflow-y-auto">
              <button
                v-for="user in generalSearchResults"
                :key="user.id"
                @click="selectGeneralUser(user)"
                class="w-full px-4 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700"
              >
                <div class="font-medium">{{ user.name }}</div>
                <div class="text-xs text-gray-500">{{ user.email }}</div>
              </button>
            </div>
          </div>
        </div>
        <div class="flex gap-2 mt-4">
          <button
            v-if="selectedGeneralWallet"
            @click="openGeneralTopupModal"
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
          >
            <TopupIcon class="w-5 h-5" />
            <span>Topup</span>
          </button>
          <button
            v-if="selectedGeneralWallet"
            @click="openGeneralTransferModal"
            class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-purple-500 rounded-lg hover:bg-purple-600"
          >
            <TransferIcon class="w-5 h-5" />
            <span>Transfer</span>
          </button>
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
            class="h-8 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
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
            class="w-full h-9 rounded-lg border border-gray-300 bg-transparent px-4 py-1 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
            @input="handleSearch"
          />
        </div>

        <!-- Status Filter -->
        <div class="flex flex-col">
          <select
            id="status-filter"
            v-model="statusFilter"
            @change="handleStatusChange"
            class="h-9 rounded-lg border border-gray-300 bg-white px-3 py-1 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
          >
            <option value="">All</option>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>

      <!-- Wallets Table -->
      <div class="rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden w-full min-w-0">
        <div class="overflow-x-auto w-full">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Balance</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Currency</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <template v-for="wallet in wallets.data" :key="wallet.id">
                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ wallet.user?.name || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ wallet.user?.email || '—' }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ formatCurrency(wallet.balance, wallet.currency) }}</div>
                  </td>
                  <td class="px-4 py-1">
                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ wallet.currency }}</div>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap">
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input
                        type="checkbox"
                        :checked="wallet.status === 1"
                        @click.prevent="toggleStatus(wallet, $event)"
                        class="sr-only peer"
                      />
                      <div class="admin-toggle-switch"></div>
                    </label>
                  </td>
                  <td class="px-4 py-1 whitespace-nowrap text-right">
                    <div class="flex items-center justify-end gap-2">
                      <button
                        @click="openTopupModal(wallet)"
                        class="p-2 text-green-500 hover:text-green-600 hover:bg-green-50 dark:text-green-400 dark:hover:bg-green-500/10 rounded-lg transition-colors"
                        title="Topup"
                      >
                        <TopupIcon class="w-5 h-5" />
                      </button>
                      <button
                        @click="openTransferModal(wallet)"
                        class="p-2 text-purple-500 hover:text-purple-600 hover:bg-purple-50 dark:text-purple-400 dark:hover:bg-purple-500/10 rounded-lg transition-colors"
                        title="Transfer"
                      >
                        <TransferIcon class="w-5 h-5" />
                      </button>
                      <Link
                        :href="route('admin.wallets.transactions', { wallet: wallet.id })"
                        class="p-2 text-blue-500 hover:text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-500/10 rounded-lg transition-colors"
                        title="Transactions"
                      >
                        <TransactionIcon class="w-5 h-5" />
                      </Link>
                    </div>
                  </td>
                </tr>
              </template>
              <tr v-if="wallets.data.length === 0">
                <td colspan="6" class="px-4 py-1 text-center text-gray-500 dark:text-gray-400">
                  No wallets found
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="wallets.links && wallets.links.length > 3" class="px-4 py-1 border-t border-gray-200 dark:border-gray-800">
          <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-4">
              <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing {{ wallets.from }} to {{ wallets.to }} of {{ wallets.total }} wallets
              </div>
            </div>
            <div class="flex gap-2">
              <Link
                v-for="link in wallets.links"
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

    <!-- Topup Modal -->
    <div v-if="showTopupModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 " @click.self="closeTopupModal">
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md mx-4 transform transition-all">
        <div class="p-6">
          <!-- Header -->
          <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-brand-100 dark:bg-brand-900/30">
              <TopupIcon class="w-5 h-5 text-brand-600 dark:text-brand-400" />
            </div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-white/90">Topup Wallet</h3>
          </div>

          <!-- User Info Card -->
          <div v-if="selectedWallet" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="space-y-2">
              <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">User</span>
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ selectedWallet.user?.name || '—' }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Email</span>
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ selectedWallet.user?.email || '—' }}</span>
              </div>
              <div class="flex items-center gap-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Balance</span>
                <span class="text-lg font-bold text-brand-600 dark:text-brand-400">{{ formatCurrency(selectedWallet.balance, selectedWallet.currency) }}</span>
              </div>
            </div>
          </div>

          <!-- Amount Input -->
          <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Amount to Topup</label>
            <input
              v-model="topupAmount"
              type="number"
              step="0.01"
              min="0.01"
              placeholder="0.00"
              class="w-full h-11 rounded-lg border-2 border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400 transition-colors"
            />
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-3 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
            <button
              @click="closeTopupModal"
              class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition-colors"
            >
              Cancel
            </button>
            <button
              @click="submitTopup"
              :disabled="!topupAmount || parseFloat(topupAmount) <= 0"
              class="flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md hover:shadow-lg"
            >
              <TopupIcon class="w-4 h-4" />
              Topup
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Transfer Modal -->
    <div v-if="showTransferModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" @click.self="closeTransferModal">
      <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl w-full max-w-md mx-4 transform transition-all">
        <div class="p-6">
          <!-- Header -->
          <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900/30">
              <TransferIcon class="w-5 h-5 text-purple-600 dark:text-purple-400" />
            </div>
            <h3 class="text-xl font-bold text-gray-800 dark:text-white/90">Transfer Funds</h3>
          </div>

          <!-- From Wallet Info Card -->
          <div v-if="selectedWallet" class="mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="space-y-2">
              <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">From</span>
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ selectedWallet.user?.name || '—' }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Email</span>
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ selectedWallet.user?.email || '—' }}</span>
              </div>
              <div class="flex items-center gap-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Balance</span>
                <span class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ formatCurrency(selectedWallet.balance, selectedWallet.currency) }}</span>
              </div>
            </div>
          </div>
          <!-- To User Search -->
          <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Transfer To</label>
            <div class="relative">
              <input
                v-model="transferSearch"
                type="text"
                placeholder="Search by email or name..."
                class="w-full h-11 rounded-lg border-2 border-gray-300 bg-white px-4 py-2 text-sm text-gray-800 placeholder:text-gray-400 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-purple-400 transition-colors"
                @input="handleTransferSearch"
              />
              <div v-if="transferSearchResults.length > 0" class="absolute z-10 w-full mt-2 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 rounded-lg shadow-xl max-h-60 overflow-y-auto">
                <button
                  v-for="user in transferSearchResults"
                  :key="user.id"
                  @click="selectTransferUser(user)"
                  class="w-full px-4 py-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700 last:border-b-0"
                >
                  <div class="font-semibold text-gray-800 dark:text-white/90">{{ user.name }}</div>
                  <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ user.email }}</div>
                </button>
              </div>
            </div>
            <div v-if="selectedTransferWallet" class="mt-3 p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
              <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-purple-600 dark:text-purple-400 uppercase tracking-wide">Selected</span>
                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ selectedTransferWallet.user?.name || '—' }}</span>
              </div>
              <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ selectedTransferWallet.user?.email || '—' }}</div>
            </div>
          </div>

          <!-- Amount Input -->
          <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Transfer Amount</label>
            <input
              v-model="transferAmount"
              type="number"
              step="0.01"
              min="0.01"
              placeholder="0.00"
              class="w-full h-11 rounded-lg border-2 border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-800 placeholder:text-gray-400 focus:border-purple-500 focus:outline-none focus:ring-2 focus:ring-purple-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-purple-400 transition-colors"
            />
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-3 justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
            <button
              @click="closeTransferModal"
              class="px-5 py-2.5 text-sm font-semibold text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 transition-colors"
            >
              Cancel
            </button>
            <button
              @click="submitTransfer"
              :disabled="!transferAmount || !selectedTransferWallet || parseFloat(transferAmount) <= 0"
              class="flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-purple-500 rounded-lg hover:bg-purple-600 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md hover:shadow-lg"
            >
              <TransferIcon class="w-4 h-4" />
              Transfer
            </button>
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
import { TopupIcon, TransferIcon, TransactionIcon } from '@/icons'
import { useSweetAlert } from '@/composables/useSweetAlert'
import axios from 'axios'

const { route } = useRoute()
const { confirm, toast, error } = useSweetAlert()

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

interface User {
  id: number
  name: string
  email: string
  wallet_id?: number
  wallet_balance?: number
}

interface Props {
  wallets: {
    data: Wallet[]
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
const showTopupModal = ref(false)
const showTransferModal = ref(false)
const selectedWallet = ref<Wallet | null>(null)
const topupAmount = ref('')
const transferAmount = ref('')
const transferSearch = ref('')
const transferSearchResults = ref<User[]>([])
const selectedTransferWallet = ref<Wallet | null>(null)
const generalSearch = ref('')
const generalSearchResults = ref<User[]>([])
const selectedGeneralWallet = ref<Wallet | null>(null)

const handleSearch = useDebounceFn(() => {
  const params: any = { search: search.value, per_page: perPage.value }
  if (statusFilter.value) {
    params.status = statusFilter.value
  }
  router.get(route('admin.wallets.index'), params, {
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
  router.get(route('admin.wallets.index'), params, {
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
  router.get(route('admin.wallets.index'), params, {
    preserveState: false,
    preserveScroll: false,
  })
}

const toggleStatus = async (wallet: Wallet, event?: Event) => {
  // Prevent default checkbox toggle
  if (event) {
    event.preventDefault()
  }
  
  const newStatus = wallet.status === 1 ? 0 : 1
  const statusText = newStatus === 1 ? 'activate' : 'deactivate'
  const userInfo = wallet.user ? `${wallet.user.name} (${wallet.user.email})` : 'this wallet'
  
  const result = await confirm(
    `Are you sure you want to ${statusText} the wallet for ${userInfo}?`,
    `${statusText.charAt(0).toUpperCase() + statusText.slice(1)} Wallet?`
  )

  if (result.isConfirmed) {
    try {
      const response = await axios.put(route('admin.wallets.toggle-status', { wallet: wallet.id }))
      if (response.data.success) {
        wallet.status = newStatus
        toast(`Wallet ${statusText}d successfully!`, 'success')
      }
    } catch (err: any) {
      error(err.response?.data?.message || 'Failed to update wallet status.')
    }
  }
  // If cancelled, the checkbox state remains unchanged (no action needed)
}

const openTopupModal = (wallet: Wallet) => {
  selectedWallet.value = wallet
  topupAmount.value = ''
  showTopupModal.value = true
}

const closeTopupModal = () => {
  showTopupModal.value = false
  selectedWallet.value = null
  topupAmount.value = ''
}

const submitTopup = async () => {
  if (!selectedWallet.value || !topupAmount.value) return

  try {
    const response = await axios.post(route('admin.wallets.topup'), {
      wallet_id: selectedWallet.value.id,
      amount: parseFloat(topupAmount.value),
    })

    if (response.data.success) {
      toast('Wallet topped up successfully!', 'success')
      closeTopupModal()
      // Clear general search if it was used
      generalSearch.value = ''
      generalSearchResults.value = []
      selectedGeneralWallet.value = null
      router.reload()
    }
  } catch (err: any) {
    error(err.response?.data?.message || 'Failed to topup wallet.')
  }
}

const openTransferModal = (wallet: Wallet) => {
  selectedWallet.value = wallet
  transferAmount.value = ''
  transferSearch.value = ''
  transferSearchResults.value = []
  selectedTransferWallet.value = null
  showTransferModal.value = true
}

const closeTransferModal = () => {
  showTransferModal.value = false
  selectedWallet.value = null
  transferAmount.value = ''
  transferSearch.value = ''
  transferSearchResults.value = []
  selectedTransferWallet.value = null
}

const handleTransferSearch = useDebounceFn(async () => {
  if (!transferSearch.value) {
    transferSearchResults.value = []
    return
  }

  try {
    const response = await axios.get(route('admin.wallets.search-users'), {
      params: { q: transferSearch.value },
    })
    transferSearchResults.value = response.data
  } catch (err) {
    transferSearchResults.value = []
  }
}, 300)

const selectTransferUser = async (user: User) => {
  transferSearch.value = user.email
  transferSearchResults.value = []

  try {
    const response = await axios.get(route('admin.wallets.get-wallet-by-user'), {
      params: { user_id: user.id },
    })
    // Ensure user data is attached to wallet
    if (response.data.wallet && response.data.user) {
      response.data.wallet.user = response.data.user
    }
    selectedTransferWallet.value = response.data.wallet
  } catch (err: any) {
    error(err.response?.data?.message || 'Failed to load wallet.')
  }
}

const submitTransfer = async () => {
  if (!selectedWallet.value || !selectedTransferWallet.value || !transferAmount.value) return

  try {
    const response = await axios.post(route('admin.wallets.transfer'), {
      from_wallet_id: selectedWallet.value.id,
      to_wallet_id: selectedTransferWallet.value.id,
      amount: parseFloat(transferAmount.value),
    })

    if (response.data.success) {
      toast('Transfer completed successfully!', 'success')
      closeTransferModal()
      // Clear general search if it was used
      generalSearch.value = ''
      generalSearchResults.value = []
      selectedGeneralWallet.value = null
      router.reload()
    }
  } catch (err: any) {
    error(err.response?.data?.message || 'Failed to transfer funds.')
  }
}

const handleGeneralSearch = useDebounceFn(async () => {
  if (!generalSearch.value) {
    generalSearchResults.value = []
    return
  }

  try {
    const response = await axios.get(route('admin.wallets.search-users'), {
      params: { q: generalSearch.value },
    })
    generalSearchResults.value = response.data
  } catch (err) {
    generalSearchResults.value = []
  }
}, 300)

const selectGeneralUser = async (user: User) => {
  generalSearch.value = user.email
  generalSearchResults.value = []

  try {
    const response = await axios.get(route('admin.wallets.get-wallet-by-user'), {
      params: { user_id: user.id },
    })
    // Ensure user data is attached to wallet
    if (response.data.wallet && response.data.user) {
      response.data.wallet.user = response.data.user
    }
    selectedGeneralWallet.value = response.data.wallet
  } catch (err: any) {
    error(err.response?.data?.message || 'Failed to load wallet.')
  }
}

const openGeneralTopupModal = () => {
  if (selectedGeneralWallet.value) {
    selectedWallet.value = selectedGeneralWallet.value
    topupAmount.value = ''
    showTopupModal.value = true
  }
}

const openGeneralTransferModal = () => {
  if (selectedGeneralWallet.value) {
    openTransferModal(selectedGeneralWallet.value)
  }
}

const formatCurrency = (amount: number, currency: string) => {
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: currency || props.defaultCurrency || 'USD',
  }).format(amount)
}
</script>

