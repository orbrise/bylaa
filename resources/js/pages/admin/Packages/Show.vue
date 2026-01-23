<template>
  <AdminLayout>
    <Head :title="`Package: ${package.title}`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.packages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Packages
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ package.title }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <div class="flex items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ package.title }}</h1>
            <span :class="[
              'px-2 py-1 text-xs font-medium rounded',
              package.type === 0 
                ? 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400'
                : package.type === 2
                ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400'
                : 'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400'
            ]">
              {{ package.type === 0 ? 'Simple' : package.type === 2 ? 'Boost' : 'Promotion' }}
            </span>
            <span v-if="package.recommended" class="px-2 py-1 text-xs font-medium bg-brand-100 text-brand-700 dark:bg-brand-500/20 dark:text-brand-400 rounded-full">
              Recommended
            </span>
            <span v-if="package.status === 1" class="px-2 py-1 text-xs font-medium bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400 rounded">
              Active
            </span>
            <span v-else class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400 rounded">
              Inactive
            </span>
          </div>
          <p v-if="package.short_description" class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ package.short_description }}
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
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Basic Information -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Basic Information</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Title</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.title || '-' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Slug</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90 font-mono">{{ package.slug || '-' }}</p>
            </div>
            <div v-if="package.short_description">
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Short Description</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.short_description }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Type</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90 capitalize">{{ package.type }}</p>
            </div>
          </div>

          <!-- Simple Package Details -->
          <div v-if="package.type === 0 || package.type === 2" class="md:col-span-2 space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Package Options</h3>
            <div v-if="package.options && package.options.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div
                v-for="(option, index) in package.options"
                :key="index"
                class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg"
              >
                <div class="space-y-2">
                  <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-800 dark:text-white/90">Duration:</span>
                    <span class="text-sm text-gray-800 dark:text-white/90">
                      {{ option.formatted_duration }}
                      <span v-if="option.duration_in_days" class="text-gray-500 dark:text-gray-400">
                        ({{ option.duration_in_days }} days)
                      </span>
                    </span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-sm font-medium text-gray-800 dark:text-white/90">Price:</span>
                    <span class="text-sm text-gray-800 dark:text-white/90">
                      {{ option.formatted_price || `${Number(option.price).toFixed(2)} ${option.currency}` }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-sm text-gray-500 dark:text-gray-400">
              No options configured
            </div>
            <div v-if="package.country" class="mt-4">
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Country</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.country.name }}</p>
            </div>
          </div>

          <!-- Promotion Package Details -->
          <div v-if="package.type === 1" class="md:col-span-2 space-y-6">
            <!-- Included Simple Packages (from promotion_package table) -->
            <div v-if="package.simple_packages && package.simple_packages.length > 0" class="space-y-4">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Included Simple Packages</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                  v-for="(sp, index) in package.simple_packages"
                  :key="index"
                  class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg"
                >
                  <h4 class="font-medium text-gray-800 dark:text-white/90 mb-3">{{ sp.title }}</h4>
                  <div v-if="sp.selected_option" class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Duration:</span>
                      <span class="text-gray-800 dark:text-white/90 font-medium">
                        {{ sp.selected_option.formatted_duration }}
                        <span class="text-gray-500 dark:text-gray-400">
                          ({{ sp.selected_option.duration_in_days }} days)
                        </span>
                      </span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Price:</span>
                      <span class="font-semibold text-brand-600 dark:text-brand-400">
                        {{ sp.selected_option.formatted_price }}
                      </span>
                    </div>
                  </div>
                  <div v-else class="text-sm text-gray-400 italic">
                    No option selected
                  </div>
                </div>
              </div>
            </div>

            <!-- Child Packages (purchased as part of this promotion) -->
            <div v-if="package.child_packages && package.child_packages.length > 0" class="space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
              <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                Purchased Packages ({{ package.child_packages.length }})
              </h3>
              <p class="text-sm text-gray-500 dark:text-gray-400">
                Simple packages that were purchased as part of this promotion package
              </p>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                  v-for="(child, index) in package.child_packages"
                  :key="index"
                  class="p-4 border border-brand-200 dark:border-brand-700 rounded-lg bg-brand-50/50 dark:bg-brand-500/5"
                >
                  <div class="flex items-center justify-between mb-3">
                    <h4 class="font-medium text-gray-800 dark:text-white/90">{{ child.title }}</h4>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                      {{ child.ads_count }} ad(s)
                    </span>
                  </div>
                  <div v-if="child.selected_option" class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Duration:</span>
                      <span class="text-gray-800 dark:text-white/90 font-medium">
                        {{ child.selected_option.formatted_duration }}
                        <span class="text-gray-500 dark:text-gray-400">
                          ({{ child.selected_option.duration_in_days }} days)
                        </span>
                      </span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Price (at purchase):</span>
                      <span class="font-semibold text-brand-600 dark:text-brand-400">
                        {{ child.price ? `${Number(child.price).toFixed(2)} ${child.currency}` : child.selected_option.formatted_price }}
                      </span>
                    </div>
                    <div v-if="child.starts_at" class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Starts:</span>
                      <span class="text-gray-800 dark:text-white/90 text-xs">
                        {{ formatDate(child.starts_at) }}
                      </span>
                    </div>
                    <div v-if="child.expires_at" class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Expires:</span>
                      <span class="text-gray-800 dark:text-white/90 text-xs">
                        {{ formatDate(child.expires_at) }}
                      </span>
                    </div>
                  </div>
                  <div v-else-if="child.duration_value" class="space-y-2 text-sm">
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Duration:</span>
                      <span class="text-gray-800 dark:text-white/90 font-medium">
                        {{ child.duration_value }} {{ child.duration_type }}(s)
                      </span>
                    </div>
                    <div class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Price (at purchase):</span>
                      <span class="font-semibold text-brand-600 dark:text-brand-400">
                        {{ child.price ? `${Number(child.price).toFixed(2)} ${child.currency}` : '-' }}
                      </span>
                    </div>
                    <div v-if="child.starts_at" class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Starts:</span>
                      <span class="text-gray-800 dark:text-white/90 text-xs">
                        {{ formatDate(child.starts_at) }}
                      </span>
                    </div>
                    <div v-if="child.expires_at" class="flex justify-between items-center">
                      <span class="text-gray-500 dark:text-gray-400">Expires:</span>
                      <span class="text-gray-800 dark:text-white/90 text-xs">
                        {{ formatDate(child.expires_at) }}
                      </span>
                    </div>
                  </div>
                  <div v-else class="text-sm text-gray-400 italic">
                    No details available
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Ribbon Settings -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Ribbon Settings</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Show Ribbon</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.is_ribbon ? 'Yes' : 'No' }}</p>
            </div>
            <div v-if="package.is_ribbon && package.ribbon_color">
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Ribbon Color</label>
              <div class="mt-1 flex items-center gap-2">
                <div 
                  class="w-8 h-8 rounded border border-gray-300 dark:border-gray-600"
                  :style="{ backgroundColor: package.ribbon_color }"
                ></div>
                <span class="text-sm text-gray-800 dark:text-white/90">{{ package.ribbon_color }}</span>
            </div>
            </div>
          </div>

          <!-- Status & Ordering -->
          <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Status & Ordering</h3>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.status === 1 ? 'Active' : 'Inactive' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Sort Order</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.sort_order }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Recommended</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.recommended ? 'Yes' : 'No' }}</p>
            </div>
            <div>
              <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Associated Ads</label>
              <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ package.ads_count || 0 }} ads</p>
            </div>
          </div>

          <!-- Description -->
          <div class="md:col-span-2 space-y-4 border-t border-gray-200 dark:border-gray-700 pt-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Description</h3>
            <div>
              <p class="text-sm text-gray-800 dark:text-white/90 whitespace-pre-wrap">{{ package.description || 'No description provided' }}</p>
            </div>
          </div>

          <!-- Timestamps -->
          <div class="md:col-span-2 space-y-2 border-t border-gray-200 dark:border-gray-700 pt-4">
            <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
              <span>Created: {{ formatDate(package.created_at) }}</span>
              <span>Updated: {{ formatDate(package.updated_at) }}</span>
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
  type: number // 0: Simple, 1: Promotion, 2: Boost
  slug: string
  title: string
  short_description?: string
  country?: { id: number; name: string }
  is_ribbon: boolean
  ribbon_color?: string
  status: number
  sort_order: number
  recommended: boolean
  description?: string
  ads_count: number
  options?: Array<{
    id: number
    duration_value: number
    duration_type: string
    duration_in_days: number
    formatted_duration: string
    price: number
    currency: string
    formatted_price: string
  }>
  simple_packages?: Array<{
    id: number
    slug: string
    title: string
    selected_option?: {
      id: number
      duration_value: number
      duration_type: string
      duration_in_days: number
      formatted_duration: string
      price: number
      currency: string
      formatted_price: string
    }
  }>
  child_packages?: Array<{
    id: number
    slug: string
    title: string
    icon?: string
    ribbon_color?: string
    package_option_id?: number
    duration_value?: number
    duration_type?: string
    price?: number
    currency?: string
    starts_at?: string
    expires_at?: string
    selected_option?: {
      id: number
      duration_value: number
      duration_type: string
      duration_in_days: number
      formatted_duration: string
      price: number
      currency: string
      formatted_price: string
    }
    ads_count: number
  }>
  created_at: string
  updated_at: string
}

interface Props {
  package: Package
}

const props = defineProps<Props>()

const formatDate = (date: string) => {
  if (!date) return '-'
  return new Date(date).toLocaleString()
}

</script>
