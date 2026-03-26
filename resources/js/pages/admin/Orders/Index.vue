<template>
  <AdminLayout>
    <Head title="Orders" />
    <div class="space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">Orders</h1>
          <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Order list and status</p>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <input
          v-model="search"
          type="text"
          placeholder="ID, email, phone, customer..."
          class="h-8 w-48 rounded border border-gray-300 bg-transparent px-3 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-1 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
          @input="handleSearch"
        />
        <select
          v-model="orderStatusFilter"
          class="h-8 rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          @change="handleFilter"
        >
          <option value="">All order status</option>
          <option value="0">Pending</option>
          <option value="1">Complete</option>
        </select>
        <select
          v-model="paymentStatusFilter"
          class="h-8 rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          @change="handleFilter"
        >
          <option value="">All payment status</option>
          <option value="0">Pending</option>
          <option value="1">Paid</option>
        </select>
        <select
          v-model="paymentMethodFilter"
          class="h-8 rounded border border-gray-300 bg-white px-3 text-xs text-gray-800 focus:border-brand-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          @change="handleFilter"
        >
          <option value="">All payment method</option>
          <option value="wallet">Wallet</option>
          <option value="card">Card</option>
        </select>
      </div>

      <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-800/50">
              <tr>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ID</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Customer</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Type</th>
                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total</th>
                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Order</th>
                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Payment</th>
                <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Method</th>
                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Date</th>
                <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
              <tr v-for="order in orders.data" :key="order.id" class="hover:bg-gray-50 dark:hover:bg-white/5">
                <td class="px-3 py-2 whitespace-nowrap font-mono text-xs">
                  <Link
                    :href="route('admin.orders.show', { order: order.id })"
                    class="text-brand-500 hover:text-brand-600 font-medium"
                  >
                    {{ order.id }}
                  </Link>
                </td>
                <td class="px-3 py-2">
                  <div class="text-xs font-medium text-gray-800 dark:text-white/90">
                    <Link
                      v-if="order.user?.id"
                      :href="route('admin.customers.show', { customer: order.user.id })"
                      class="text-brand-500 hover:text-brand-600"
                    >
                      {{ order.user.name ?? '—' }}
                    </Link>
                    <span v-else>—</span>
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400">{{ order.user?.email ?? '—' }}</div>
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-xs">
                  <span class="text-gray-500 font-medium">{{ orderTypeLabel(order) }}</span>
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-right text-xs font-medium">
                  {{ (order.currency || 'AED') }} {{ Number(order.total).toFixed(2) }}
                </td>
                <td class="px-3 py-2 text-center">
                  <span :class="orderStatusClass(order.order_status)" class="inline-flex px-2 py-0.5 rounded text-xs font-medium">
                    {{ orderStatusLabel(order.order_status) }}
                  </span>
                </td>
                <td class="px-3 py-2 text-center">
                  <span :class="paymentStatusClass(order.payment_status)" class="inline-flex px-2 py-0.5 rounded text-xs font-medium">
                    {{ paymentStatusLabel(order.payment_status) }}
                  </span>
                </td>
                <td class="px-3 py-2 text-center text-xs text-gray-600 dark:text-gray-400">
                  {{ paymentMethodLabel(order.payment_method) }}
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400">
                  {{ formatDate(order.created_at) }}
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-right">
                  <Link
                    :href="route('admin.orders.show', { order: order.id })"
                    class="text-brand-500 hover:text-brand-600 text-xs font-medium"
                  >
                    View
                  </Link>
                </td>
              </tr>
              <tr v-if="orders.data.length === 0">
                <td colspan="9" class="px-3 py-4 text-center text-xs text-gray-500 dark:text-gray-400">No orders found</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div v-if="orders.links && orders.links.length > 3" class="px-3 py-2 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between">
          <span class="text-xs text-gray-500 dark:text-gray-400">
            {{ orders.from }}–{{ orders.to }} of {{ orders.total }}
          </span>
          <div class="flex gap-1">
            <Link
              v-for="link in orders.links"
              :key="link.label"
              :href="link.url || '#'"
              :class="['px-2 py-1 text-xs rounded', link.active ? 'bg-brand-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300', !link.url && 'opacity-50 cursor-not-allowed']"
              v-html="link.label"
            />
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

interface OrderUser {
  id: number
  name: string
  email: string
}

interface OrderRow {
  id: number
  total: number
  currency: string
  order_status: number
  payment_status: number
  payment_method: string | null
  created_at: string
  user?: OrderUser
  ad_package_count?: number
  subscription_count?: number
}

interface Props {
  orders: {
    data: OrderRow[]
    links: Array<{ label: string; url: string | null; active: boolean }>
    from: number
    to: number
    total: number
  }
  filters: { search?: string; order_status?: string; payment_status?: string; payment_method?: string }
}

const props = defineProps<Props>()

const search = ref(props.filters.search ?? '')
const orderStatusFilter = ref(props.filters.order_status ?? '')
const paymentStatusFilter = ref(props.filters.payment_status ?? '')
const paymentMethodFilter = ref(props.filters.payment_method ?? '')

const handleSearch = useDebounceFn(() => {
  router.get(route('admin.orders.index'), {
    search: search.value,
    order_status: orderStatusFilter.value,
    payment_status: paymentStatusFilter.value,
    payment_method: paymentMethodFilter.value,
  }, { preserveState: true, preserveScroll: true })
}, 300)

const handleFilter = () => {
  router.get(route('admin.orders.index'), {
    search: search.value,
    order_status: orderStatusFilter.value,
    payment_status: paymentStatusFilter.value,
    payment_method: paymentMethodFilter.value,
  }, { preserveState: true, preserveScroll: true })
}

const orderStatusLabel = (status: number | string) => Number(status) === 1 ? 'Complete' : 'Pending'
const paymentStatusLabel = (status: number | string) => Number(status) === 1 ? 'Paid' : 'Pending'
const paymentMethodLabel = (method: string | null) => method === 'wallet' ? 'Wallet' : method === 'card' ? 'Card' : (method ?? '—')

const orderTypeLabel = (order: OrderRow) => {
  const ad = order.ad_package_count ?? 0
  const sub = order.subscription_count ?? 0
  if (ad > 0 && sub > 0) return 'Ad package, Subscription'
  if (ad > 0) return 'Ad package'
  if (sub > 0) return 'Subscription'
  return '—'
}

const orderStatusClass = (status: number | string) =>
  Number(status) === 1 ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400'
const paymentStatusClass = (status: number | string) =>
  Number(status) === 1 ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'

const formatDate = (d: string) => {
  if (!d) return '—'
  try {
    return new Date(d).toLocaleDateString(undefined, { dateStyle: 'short' })
  } catch {
    return d
  }
}
</script>
