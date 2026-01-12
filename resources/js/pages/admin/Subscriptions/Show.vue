<template>
  <AdminLayout>
    <Head :title="`${subscription.plan_name} - Subscriptions`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.subscriptions.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Subscriptions
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ subscription.plan_name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ subscription.plan_name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Subscription details
          </p>
        </div>
        <div class="flex gap-3">
          <Link
            :href="route('admin.subscriptions.edit', { subscription: subscription.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Subscription
          </Link>
        </div>
      </div>

      <!-- Subscription Details -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- User Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">User Information</h2>
            <div v-if="subscription.user" class="flex items-center">
              <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800">
                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">{{ getInitials(subscription.user.name) }}</span>
              </div>
              <div class="ml-4">
                <div class="text-sm font-medium text-gray-800 dark:text-white/90">{{ subscription.user.name }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">{{ subscription.user.email }}</div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-500 dark:text-gray-400">User not found</p>
          </div>

          <!-- Plan Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Plan Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Plan Name</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subscription.plan_name }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Plan Type</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subscription.plan_type }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</label>
                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">${{ formatPrice(subscription.price) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Billing Cycle</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subscription.billing_cycle }}</p>
              </div>
            </div>
          </div>

          <!-- Status & Dates -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Status & Dates</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                <p class="mt-1">
                  <span :class="getStatusClass(subscription.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ subscription.status }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Payment Status</label>
                <p class="mt-1">
                  <span :class="getPaymentStatusClass(subscription.payment_status)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ subscription.payment_status }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Start Date</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(subscription.start_date) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">End Date</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  {{ subscription.end_date ? formatDate(subscription.end_date) : 'No end date' }}
                </p>
              </div>
            </div>
          </div>

          <!-- Additional Information -->
          <div v-if="subscription.cancellation_reason || subscription.notes" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Additional Information</h2>
            <div class="space-y-4">
              <div v-if="subscription.cancellation_reason">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Cancellation Reason</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ subscription.cancellation_reason }}</p>
              </div>
              <div v-if="subscription.notes">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Notes</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ subscription.notes }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Subscription Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Subscription Info</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Auto Renew</label>
                <p class="mt-1">
                  <span :class="subscription.auto_renew ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ subscription.auto_renew ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div v-if="subscription.cancelled_at">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Cancelled At</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(subscription.cancelled_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(subscription.created_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Last Updated</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(subscription.updated_at) }}</p>
              </div>
            </div>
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

interface User {
  id: number
  name: string
  email: string
}

interface Subscription {
  id: number
  user_id: number
  plan_name: string
  plan_type: string
  price: string | number
  status: string
  payment_status: string
  billing_cycle: string
  auto_renew: boolean
  start_date: string
  end_date: string | null
  cancelled_at: string | null
  cancellation_reason: string | null
  notes: string | null
  created_at: string
  updated_at: string
  user?: User
}

interface Props {
  subscription: Subscription
}

const props = defineProps<Props>()

const getInitials = (name: string) => {
  if (!name) return 'N/A'
  const parts = name.split(' ')
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }
  return name.substring(0, 2).toUpperCase()
}

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const formatPrice = (price: string | number) => {
  return Number(price).toFixed(2)
}

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    active: 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400',
    cancelled: 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400',
    expired: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
    pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
    suspended: 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400',
  }
  return classes[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}

const getPaymentStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    paid: 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400',
    pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
    failed: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
    refunded: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400',
  }
  return classes[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}
</script>
