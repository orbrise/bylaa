<template>
  <AdminLayout>
    <Head :title="`Edit Customer - ${customer.name}`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.customers.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Customers
        </Link>
        <span>/</span>
        <Link :href="route('admin.customers.show', { customer: customer.id })" class="hover:text-gray-700 dark:hover:text-gray-300">
          {{ customer.name }}
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Customer</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update customer information and subscription
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Customer Information Section -->
          <div class="space-y-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 border-b border-gray-200 dark:border-gray-700 pb-2">
              Customer Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Name
                </label>
                <input
                  id="name"
                  v-model="form.name"
                  type="text"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.name }}
                </p>
              </div>

              <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Email
                </label>
                <input
                  id="email"
                  v-model="form.email"
                  type="email"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
                />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                  {{ form.errors.email }}
                </p>
              </div>
            </div>
          </div>

          <!-- Subscription Section -->
          <div class="space-y-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 border-b border-gray-200 dark:border-gray-700 pb-2">
              Subscription Management
            </h2>

            <!-- Current Subscription Info -->
            <div v-if="customer.active_subscription && customer.active_subscription.subscription" class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
              <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">Current Subscription</h3>
              <p class="text-sm text-blue-800 dark:text-blue-400">
                {{ customer.active_subscription.subscription.title }} - 
                {{ formatCurrency(customer.active_subscription.price) }} 
                ({{ customer.active_subscription.status }})
              </p>
              <p class="text-xs text-blue-700 dark:text-blue-500 mt-1">
                Valid until: {{ customer.active_subscription.end_date ? formatDate(customer.active_subscription.end_date) : 'Never expires' }}
              </p>
            </div>

            <!-- Subscription Selection -->
            <div>
              <label for="subscription_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Select Subscription *
              </label>
              <select
                id="subscription_id"
                v-model="form.subscription_id"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="1">Free Account ({{ formatCurrency(0) }})</option>
                <option 
                  v-for="subscription in subscriptions" 
                  :key="subscription.id" 
                  :value="subscription.id"
                >
                  {{ subscription.title }} - {{ formatCurrency(subscription.price) }} 
                  ({{ subscription.duration_value }} {{ subscription.duration_type }}{{ subscription.duration_value > 1 ? 's' : '' }})
                </option>
              </select>
              <p v-if="form.errors.subscription_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.subscription_id }}
              </p>
              <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                Default subscription is Free Account (ID: 1, Price: 0.00). Selecting a subscription will automatically calculate start and end dates based on duration.
              </p>
            </div>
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
              :href="route('admin.customers.show', { customer: customer.id })"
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
                Saving...
              </span>
              <span v-else>Save Changes</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()
const page = usePage()

interface Subscription {
  id: number
  title: string
  price: number
  duration_type: string
  duration_value: number
}

interface UserSubscription {
  id: number
  subscription?: Subscription
  price: number
  status: string
  end_date: string | null
}

interface Customer {
  id: number
  name: string
  email: string
  active_subscription?: UserSubscription
}

interface Props {
  customer: Customer
  subscriptions: Subscription[]
}

const props = defineProps<Props>()

const form = useForm({
  name: props.customer.name,
  email: props.customer.email,
  subscription_id: props.customer.active_subscription?.subscription?.id || 1,
})

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

const formatCurrency = (amount: number) => {
  const currency = (page.props as any).defaultCurrency || 'AED'
  return `${currency} ${Number(amount).toFixed(2)}`
}

const submit = () => {
  // Update customer info and subscription in one request
  form.post(route('admin.customers.update-subscription', { customer: props.customer.id }), {
    onSuccess: () => {
      // Success handled by Inertia redirect
    },
  })
}
</script>
