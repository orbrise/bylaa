<template>
  <AdminLayout>
    <Head :title="`${customer.name} - Customer Details`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.customers.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Customers
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ customer.name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ customer.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Customer details and subscription information
          </p>
        </div>
        <div class="flex gap-3">
          <Link
            :href="route('admin.customers.edit', { customer: customer.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Customer
          </Link>
        </div>
      </div>

      <!-- Customer Details Card -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Basic Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Basic Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ customer.name }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ customer.email }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Total Ads</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ customer.ads_count || 0 }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Joined</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(customer.created_at) }}</p>
              </div>
            </div>
          </div>

          <!-- Subscription Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Current Subscription</h2>
            <div v-if="customer.active_subscription && customer.active_subscription.subscription">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Subscription Plan</label>
                  <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">
                    {{ customer.active_subscription.subscription.title }}
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</label>
                  <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                    {{ formatCurrency(customer.active_subscription.price) }}
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                  <p class="mt-1">
                    <span :class="getStatusClass(customer.active_subscription.status)" class="text-sm font-medium">
                      {{ customer.active_subscription.status }}
                    </span>
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Payment Status</label>
                  <p class="mt-1">
                    <span :class="getPaymentStatusClass(customer.active_subscription.payment_status)" class="text-sm font-medium">
                      {{ customer.active_subscription.payment_status }}
                    </span>
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Start Date</label>
                  <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                    {{ formatDate(customer.active_subscription.start_date) }}
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">End Date</label>
                  <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                    {{ customer.active_subscription.end_date ? formatDate(customer.active_subscription.end_date) : 'Never expires' }}
                  </p>
                </div>
              </div>
            </div>
            <div v-else class="text-sm text-gray-500 dark:text-gray-400">
              No active subscription. Default: Free Account
            </div>
          </div>

          <!-- Subscription History -->
          <div v-if="customer.user_subscriptions && customer.user_subscriptions.length > 0" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Subscription History</h2>
            <div class="space-y-4">
              <div v-for="sub in customer.user_subscriptions" :key="sub.id" class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                  <h3 class="text-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ sub.subscription?.title || 'N/A' }}
                  </h3>
                  <span :class="getStatusClass(sub.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ sub.status }}
                  </span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-3 text-xs">
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Price:</span>
                    <span class="ml-1 text-gray-800 dark:text-white/90">{{ formatCurrency(sub.price) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Start:</span>
                    <span class="ml-1 text-gray-800 dark:text-white/90">{{ formatDate(sub.start_date) }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">End:</span>
                    <span class="ml-1 text-gray-800 dark:text-white/90">{{ sub.end_date ? formatDate(sub.end_date) : 'N/A' }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Payment:</span>
                    <span :class="getPaymentStatusClass(sub.payment_status)" class="ml-1 font-medium">{{ sub.payment_status }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Account Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-sm font-semibold text-gray-800 dark:text-white/90 mb-4">Account Info</h3>
            <div class="space-y-3">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email Verified</label>
                <p class="mt-1">
                  <span :class="customer.email_verified_at ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ customer.email_verified_at ? 'Verified' : 'Not Verified' }}
                  </span>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()
const page = usePage()

interface Subscription {
  id: number
  title: string
  price: number
}

interface UserSubscription {
  id: number
  subscription_id: number
  subscription?: Subscription
  price: number
  status: string
  payment_status: string
  start_date: string
  end_date: string | null
}

interface Customer {
  id: number
  name: string
  email: string
  created_at: string
  email_verified_at: string | null
  ads_count?: number
  active_subscription?: UserSubscription
  user_subscriptions?: UserSubscription[]
}

interface Props {
  customer: Customer
  ads?: any
}

const props = defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const formatCurrency = (amount: number) => {
  const currency = (page.props as any).defaultCurrency || 'AED'
  return `${currency} ${Number(amount).toFixed(2)}`
}

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    active: 'text-green-600 dark:text-green-400',
    cancelled: 'text-red-600 dark:text-red-400',
    expired: 'text-gray-600 dark:text-gray-400',
    pending: 'text-yellow-600 dark:text-yellow-400',
  }
  return classes[status] || 'text-gray-600 dark:text-gray-400'
}

const getPaymentStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    paid: 'text-green-600 dark:text-green-400',
    pending: 'text-yellow-600 dark:text-yellow-400',
    failed: 'text-red-600 dark:text-red-400',
    refunded: 'text-gray-600 dark:text-gray-400',
  }
  return classes[status] || 'text-gray-600 dark:text-gray-400'
}
</script>

