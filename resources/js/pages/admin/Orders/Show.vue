<template>
  <AdminLayout>
    <Head :title="`Order #${orderData?.order?.id}`" />
    <div class="space-y-4">
      <nav class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.orders.index')" class="hover:text-gray-700 dark:hover:text-gray-300">Orders</Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">#{{ orderData?.order?.id }}</span>
      </nav>

      <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white/90">Order #{{ orderData?.order?.id }}</h1>
        <Link
          :href="route('admin.orders.index')"
          class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
        >
          Back to list
        </Link>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Order & Customer -->
        <div class="lg:col-span-2 space-y-4">
          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Order & status</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
              <div>
                <span class="text-gray-500 dark:text-gray-400">Order status</span>
                <p>
                  <span :class="orderStatusClass(orderData?.order?.order_status)" class="inline-flex px-2 py-0.5 rounded font-medium">
                    {{ orderStatusLabel(orderData?.order?.order_status) }}
                  </span>
                </p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Payment status</span>
                <p>
                  <span :class="paymentStatusClass(orderData?.order?.payment_status)" class="inline-flex px-2 py-0.5 rounded font-medium">
                    {{ paymentStatusLabel(orderData?.order?.payment_status) }}
                  </span>
                </p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Payment method</span>
                <p class="font-medium text-gray-800 dark:text-white/90">{{ paymentMethodLabel(orderData?.order?.payment_method) }}</p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Subtotal</span>
                <p class="font-medium">{{ (orderData?.order?.currency || 'AED') }} {{ Number(orderData?.order?.subtotal ?? 0).toFixed(2) }}</p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Discount</span>
                <p class="font-medium">{{ (orderData?.order?.currency || 'AED') }} {{ Number(orderData?.order?.discount ?? 0).toFixed(2) }}</p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Total</span>
                <p class="font-semibold text-gray-800 dark:text-white/90">{{ (orderData?.order?.currency || 'AED') }} {{ Number(orderData?.order?.total ?? 0).toFixed(2) }}</p>
              </div>
              <div class="sm:col-span-2">
                <span class="text-gray-500 dark:text-gray-400">Contact</span>
                <p class="font-medium">{{ orderData?.order?.contact_email ?? '—' }} / {{ orderData?.order?.contact_phone ?? '—' }}</p>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Created</span>
                <p class="font-medium">{{ formatDate(orderData?.order?.created_at) }}</p>
              </div>
            </div>
          </div>

          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Order items</h2>
            <div class="overflow-x-auto">
              <table class="w-full text-xs">
                <thead>
                  <tr class="border-b border-gray-200 dark:border-gray-700">
                    <th class="py-2 text-left font-medium text-gray-500 dark:text-gray-400">Title</th>
                    <th class="py-2 text-left font-medium text-gray-500 dark:text-gray-400">Type</th>
                    <th class="py-2 text-left font-medium text-gray-500 dark:text-gray-400">Packages</th>
                    <th class="py-2 text-right font-medium text-gray-500 dark:text-gray-400">Price</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                  <tr v-for="item in orderData?.items" :key="item.id">
                    <td class="py-2 font-medium text-gray-800 dark:text-white/90">{{ item.title }}</td>
                    <td class="py-2 text-gray-600 dark:text-gray-400">{{ itemTypeLabel(item.type) }}</td>
                    <td class="py-2 text-gray-600 dark:text-gray-400">{{ formatPackageNames(item.package_names) }}</td>
                    <td class="py-2 text-right font-medium">{{ (item.currency || 'AED') }} {{ Number(item.price).toFixed(2) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <p v-if="!orderData?.items?.length" class="py-2 text-xs text-gray-500 dark:text-gray-400">No items</p>
          </div>
        </div>

        <!-- Sidebar: Customer, Address, Payments -->
        <div class="space-y-4">
          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Customer</h2>
            <div v-if="orderData?.user" class="space-y-2 text-xs">
              <p class="font-medium text-gray-800 dark:text-white/90">{{ orderData.user.name }}</p>
              <p class="text-gray-600 dark:text-gray-400">{{ orderData.user.email }}</p>
              <p v-if="orderData.user.company_name" class="text-gray-500 dark:text-gray-400">{{ orderData.user.company_name }}</p>
              <Link
                :href="route('admin.customers.show', { customer: orderData.user.id })"
                class="inline-block text-brand-500 hover:text-brand-600 font-medium"
              >
                View customer
              </Link>
            </div>
            <p v-else class="text-xs text-gray-500 dark:text-gray-400">—</p>
          </div>

          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Billing address</h2>
            <div v-if="orderData?.address" class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
              <p>{{ orderData.address.street }}</p>
              <p>{{ orderData.address.postcode }} {{ orderData.address.city }}</p>
              <p>{{ orderData.address.emirate }} {{ orderData.address.country }}</p>
            </div>
            <p v-else class="text-xs text-gray-500 dark:text-gray-400">—</p>
          </div>

          <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-4">
            <h2 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-3">Payments</h2>
            <div v-for="pay in orderData?.payments" :key="pay.id" class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-800 last:border-0 text-xs">
              <div>
                <span class="font-medium">{{ paymentMethodLabel(pay.payment_method) }}</span>
                <span class="ml-2 text-gray-500 dark:text-gray-400">{{ pay.status }}</span>
              </div>
              <span class="font-medium">{{ Number(pay.amount).toFixed(2) }}</span>
            </div>
            <p v-if="!orderData?.payments?.length" class="text-xs text-gray-500 dark:text-gray-400">—</p>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface OrderData {
  order: {
    id: number
    order_status: number
    payment_status: number
    payment_method: string | null
    subtotal: number
    discount: number
    total: number
    currency: string
    contact_email: string | null
    contact_phone: string | null
    created_at: string | null
  }
  user: { id: number; name: string; email: string; company_name: string | null } | null
  address: { street: string; postcode: string; city: string; emirate: string | null; country: string | null } | null
  items: Array<{ id: number; type: string; title: string; price: number; currency: string | null; package_names?: string[] }>
  payments: Array<{ id: number; amount: number; payment_method: string | null; status: string; reference: string | null }>
}

interface Props {
  orderData: OrderData
}

defineProps<Props>()

const orderStatusLabel = (s: number | string | undefined) => (Number(s) === 1 ? 'Complete' : 'Pending')
const paymentStatusLabel = (s: number | string | undefined) => (Number(s) === 1 ? 'Paid' : 'Pending')
const paymentMethodLabel = (m: string | null | undefined) => (m === 'wallet' ? 'Wallet' : m === 'card' ? 'Card' : (m ?? '—'))
const itemTypeLabel = (t: string) => {
  const map: Record<string, string> = {
    ad_package_batch: 'Ad package',
    ad_package_selection: 'Ad package',
    subscription: 'Subscription',
  }
  return map[t] ?? t
}

const orderStatusClass = (s: number | string | undefined) =>
  Number(s) === 1 ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400'
const paymentStatusClass = (s: number | string | undefined) =>
  Number(s) === 1 ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'

const formatDate = (d: string | null | undefined) => {
  if (!d) return '—'
  try {
    return new Date(d).toLocaleString(undefined, { dateStyle: 'short', timeStyle: 'short' })
  } catch {
    return d
  }
}

const formatPackageNames = (names: string[] | undefined) => {
  if (!names?.length) return '—'
  return names.join(', ')
}
</script>
