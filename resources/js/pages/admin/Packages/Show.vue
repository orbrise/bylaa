<template>
  <AdminLayout>
    <Head :title="`Package: ${package.name}`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.packages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Packages
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ package.name }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ package.name }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Package details and information
          </p>
        </div>
        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.packages.edit', { package: package.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600"
          >
            Edit Package
          </Link>
        </div>
      </div>

      <!-- Package Details -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Basic Information -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Basic Information</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Name</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.name }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Short Name</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.short_name || '-' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Ribbon</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.ribbon || '-' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Show Badge</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.show_badge ? 'Yes' : 'No' }}</p>
            </div>
          </div>

          <!-- Pricing -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Pricing</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Price</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatPrice(package.price) }} {{ package.currency }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Currency</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.currency }}</p>
            </div>
          </div>

          <!-- Promotion Details -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Promotion Details</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Promotion Time</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.promotion_time }} days</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Pictures Limit</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.pictures_limit }} pictures</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Publication Duration</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.publication_duration }} days</p>
            </div>
          </div>

          <!-- Social Media Ads -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Social Media Ads</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Facebook Ads</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.facebook_ads_duration || 0 }} days</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Google Ads</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.google_ads_duration || 0 }} days</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Twitter Ads</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.twitter_ads_duration || 0 }} days</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">LinkedIn Ads</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.linkedin_ads_duration || 0 }} days</p>
            </div>
          </div>

          <!-- Status -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Status</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Position</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.position }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Recommended</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.recommended ? 'Yes' : 'No' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Active</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.active ? 'Yes' : 'No' }}</p>
            </div>
          </div>

          <!-- Description -->
          <div class="md:col-span-2 space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Description</h3>
            <div>
              <p class="text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ package.description || 'No description provided' }}</p>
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

interface Package {
  id: number
  name: string
  short_name: string | null
  ribbon: string | null
  show_badge: boolean
  price: string | number
  currency: string
  promotion_time: number
  pictures_limit: number
  publication_duration: number
  facebook_ads_duration: number | null
  google_ads_duration: number | null
  twitter_ads_duration: number | null
  linkedin_ads_duration: number | null
  description: string | null
  position: number
  recommended: boolean
  active: boolean
}

interface Props {
  package: Package
}

const props = defineProps<Props>()

const formatPrice = (price: string | number) => {
  return Number(price).toFixed(2)
}
</script>

