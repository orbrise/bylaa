<template>
  <AdminLayout>
    <Head :title="`${subscription.title} - Subscriptions`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.subscriptions.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Subscriptions
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ subscription.title }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ subscription.title }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Subscription package details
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
          <!-- Basic Information -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Basic Information</h2>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Title</label>
                <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white/90">{{ subscription.title }}</p>
              </div>
              <div v-if="subscription.description">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Description</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ subscription.description }}</p>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</label>
                  <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ formatCurrency(subscription.price) }}
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Duration</label>
                  <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                    {{ subscription.duration_value }} {{ formatDurationType(subscription.duration_type, subscription.duration_value) }}
                  </p>
                </div>
                <div>
                  <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                  <p class="mt-1">
                    <span :class="getStatusClass(subscription.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                      {{ subscription.status }}
                    </span>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Features -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Features</h2>
            <div v-if="subscription.features && subscription.features.length > 0" class="space-y-3">
              <div 
                v-for="feature in subscription.features" 
                :key="feature.id"
                class="flex items-start gap-3 p-3 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors"
              >
                <div v-if="feature.fav_ico" class="flex-shrink-0 mt-0.5 text-gray-600 dark:text-gray-400" v-html="feature.fav_ico"></div>
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-800 dark:text-white/90">{{ feature.title }}</p>
                </div>
              </div>
            </div>
            <div v-else class="text-sm text-gray-500 dark:text-gray-400">
              No features added to this subscription.
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Subscription Info -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Subscription Info</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                <p class="mt-1">
                  <span :class="getStatusClass(subscription.status)" class="px-2 py-1 text-xs font-medium rounded-full">
                    {{ subscription.status }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</label>
                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white/90">
                  {{ formatCurrency(subscription.price) }}
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Duration</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  {{ subscription.duration_value }} {{ formatDurationType(subscription.duration_type, subscription.duration_value) }}
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Features Count</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  {{ subscription.features?.length || 0 }} feature(s)
                </p>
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
import { Head, Link, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()
const page = usePage()

interface Feature {
  id: number
  title: string
  fav_ico: string | null
  sort_order: number
}

interface Subscription {
  id: number
  title: string
  description: string | null
  price: number
  duration_type: string
  duration_value: number
  status: string
  created_at: string
  updated_at: string
  features?: Feature[]
}

interface Props {
  subscription: Subscription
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

const formatDurationType = (type: string, value: number) => {
  const types: Record<string, string> = {
    day: value === 1 ? 'day' : 'days',
    week: value === 1 ? 'week' : 'weeks',
    month: value === 1 ? 'month' : 'months',
    year: value === 1 ? 'year' : 'years',
  }
  return types[type] || type
}

const getStatusClass = (status: string) => {
  const classes: Record<string, string> = {
    active: 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400',
    inactive: 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400',
  }
  return classes[status] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}
</script>
