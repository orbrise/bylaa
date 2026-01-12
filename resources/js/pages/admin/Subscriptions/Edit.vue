<template>
  <AdminLayout>
    <Head :title="`Edit Subscription - ${subscription.plan_name}`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.subscriptions.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Subscriptions
        </Link>
        <span>/</span>
        <Link :href="route('admin.subscriptions.show', { subscription: subscription.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ subscription.plan_name }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Subscription</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update subscription information
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- User -->
          <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              User (Customer) *
            </label>
            <select
              id="user_id"
              v-model="form.user_id"
              required
              class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
            >
              <option value="">Select a user</option>
              <option v-for="user in users" :key="user.id" :value="user.id">
                {{ user.name }} ({{ user.email }})
              </option>
            </select>
            <p v-if="form.errors.user_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.user_id }}
            </p>
          </div>

          <!-- Plan Details -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="plan_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Plan Name *
              </label>
              <input
                id="plan_name"
                v-model="form.plan_name"
                type="text"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g., Premium Plan"
              />
              <p v-if="form.errors.plan_name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.plan_name }}
              </p>
            </div>
            <div>
              <label for="plan_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Plan Type *
              </label>
              <select
                id="plan_type"
                v-model="form.plan_type"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="monthly">Monthly</option>
                <option value="yearly">Yearly</option>
                <option value="lifetime">Lifetime</option>
              </select>
              <p v-if="form.errors.plan_type" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.plan_type }}
              </p>
            </div>
          </div>

          <!-- Price & Billing -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Price *
              </label>
              <input
                id="price"
                v-model.number="form.price"
                type="number"
                step="0.01"
                min="0"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="0.00"
              />
              <p v-if="form.errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.price }}
              </p>
            </div>
            <div>
              <label for="billing_cycle" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Billing Cycle *
              </label>
              <select
                id="billing_cycle"
                v-model="form.billing_cycle"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="monthly">Monthly</option>
                <option value="yearly">Yearly</option>
              </select>
              <p v-if="form.errors.billing_cycle" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.billing_cycle }}
              </p>
            </div>
          </div>

          <!-- Status -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Status *
              </label>
              <select
                id="status"
                v-model="form.status"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="pending">Pending</option>
                <option value="active">Active</option>
                <option value="cancelled">Cancelled</option>
                <option value="expired">Expired</option>
                <option value="suspended">Suspended</option>
              </select>
              <p v-if="form.errors.status" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.status }}
              </p>
            </div>
            <div>
              <label for="payment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Payment Status *
              </label>
              <select
                id="payment_status"
                v-model="form.payment_status"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
                <option value="failed">Failed</option>
                <option value="refunded">Refunded</option>
              </select>
              <p v-if="form.errors.payment_status" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.payment_status }}
              </p>
            </div>
          </div>

          <!-- Dates -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Start Date *
              </label>
              <input
                id="start_date"
                v-model="form.start_date"
                type="date"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              />
              <p v-if="form.errors.start_date" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.start_date }}
              </p>
            </div>
            <div>
              <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                End Date (optional)
              </label>
              <input
                id="end_date"
                v-model="form.end_date"
                type="date"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              />
              <p v-if="form.errors.end_date" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.end_date }}
              </p>
            </div>
          </div>

          <!-- Auto Renew -->
          <div class="flex items-center">
            <input
              id="auto_renew"
              v-model="form.auto_renew"
              type="checkbox"
              class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
            />
            <label for="auto_renew" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
              Auto Renew
            </label>
          </div>

          <!-- Cancellation Reason & Notes -->
          <div>
            <label for="cancellation_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Cancellation Reason (if cancelled)
            </label>
            <textarea
              id="cancellation_reason"
              v-model="form.cancellation_reason"
              rows="3"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Optional cancellation reason"
            />
          </div>

          <div>
            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Notes
            </label>
            <textarea
              id="notes"
              v-model="form.notes"
              rows="3"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Additional notes"
            />
          </div>

          <!-- Error Messages -->
          <div v-if="Object.keys(form.errors).length > 0" class="rounded-lg bg-red-50 border border-red-200 p-4 dark:bg-red-900/20 dark:border-red-800">
            <p class="text-sm text-red-800 dark:text-red-200 font-medium mb-2">Please fix the errors:</p>
            <ul class="text-sm text-red-700 dark:text-red-300 list-disc list-inside">
              <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
            </ul>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <Link
              :href="route('admin.subscriptions.show', { subscription: subscription.id })"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600"
            >
              Cancel
            </Link>
            <button
              type="submit"
              :disabled="form.processing"
              class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 disabled:opacity-50 dark:bg-brand-600 dark:hover:bg-brand-700"
            >
              <span v-if="form.processing" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Updating...
              </span>
              <span v-else>Update Subscription</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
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
  cancellation_reason: string | null
  notes: string | null
}

interface Props {
  subscription: Subscription
  users: User[]
}

const props = defineProps<Props>()

const form = useForm({
  user_id: props.subscription.user_id,
  plan_name: props.subscription.plan_name,
  plan_type: props.subscription.plan_type,
  price: Number(props.subscription.price),
  status: props.subscription.status,
  payment_status: props.subscription.payment_status,
  billing_cycle: props.subscription.billing_cycle,
  auto_renew: props.subscription.auto_renew,
  start_date: props.subscription.start_date,
  end_date: props.subscription.end_date || '',
  cancellation_reason: props.subscription.cancellation_reason || '',
  notes: props.subscription.notes || '',
})

const submit = () => {
  form.put(route('admin.subscriptions.update', { subscription: props.subscription.id }))
}
</script>
