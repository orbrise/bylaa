<template>
  <AdminLayout>
    <Head title="Edit Package" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.packages.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Packages
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">Edit</span>
      </nav>

      <!-- Header -->
      <div>
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">Edit Package</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Update promotion package details
        </p>
      </div>

      <!-- Form -->
      <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03] p-6">
        <form @submit.prevent="submit" class="space-y-6">
          <!-- Basic Information -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Name *
              </label>
              <input
                id="name"
                v-model="form.name"
                type="text"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g., Urgent"
              />
              <p v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.name }}
              </p>
            </div>
            <div>
              <label for="short_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Short Name
              </label>
              <input
                id="short_name"
                v-model="form.short_name"
                type="text"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="e.g., urgent 30"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Short name for ribbon label</p>
              <p v-if="form.errors.short_name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.short_name }}
              </p>
            </div>
          </div>

          <!-- Ribbon & Badge -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="ribbon" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Ribbon
              </label>
              <select
                id="ribbon"
                v-model="form.ribbon"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="">-</option>
                <option value="urgent">Urgent</option>
                <option value="featured">Featured</option>
                <option value="premium">Premium</option>
                <option value="new">New</option>
              </select>
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Show listings with ribbon when viewing listings in search results list</p>
            </div>
            <div class="flex items-end">
              <div class="flex items-center">
                <input
                  id="show_badge"
                  v-model="form.show_badge"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="show_badge" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Show listings with a badge (in addition)
                </label>
              </div>
            </div>
          </div>

          <!-- Price & Currency -->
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
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Only one package can have a price of 0.00</p>
              <p v-if="form.errors.price" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.price }}
              </p>
            </div>
            <div>
              <label for="currency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Currency *
              </label>
              <select
                id="currency"
                v-model="form.currency"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-brand-400"
              >
                <option value="PKR">PKR</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="GBP">GBP</option>
              </select>
              <p v-if="form.errors.currency" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.currency }}
              </p>
            </div>
          </div>

          <!-- Promotion Details -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label for="promotion_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Promotion Time (days) *
              </label>
              <input
                id="promotion_time"
                v-model.number="form.promotion_time"
                type="number"
                min="0"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="29"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Duration to promote listings (in days)</p>
              <p v-if="form.errors.promotion_time" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.promotion_time }}
              </p>
            </div>
            <div>
              <label for="pictures_limit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Pictures Limit *
              </label>
              <input
                id="pictures_limit"
                v-model.number="form.pictures_limit"
                type="number"
                min="1"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="5"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maximum number of pictures allowed per listing</p>
              <p v-if="form.errors.pictures_limit" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.pictures_limit }}
              </p>
            </div>
            <div>
              <label for="publication_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Publication Duration (days) *
              </label>
              <input
                id="publication_duration"
                v-model.number="form.publication_duration"
                type="number"
                min="1"
                required
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="30"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Duration to show listings (in days)</p>
              <p v-if="form.errors.publication_duration" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.publication_duration }}
              </p>
            </div>
          </div>

          <!-- Social Media Ads Duration -->
          <div>
            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Social Media Ads (Duration)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
              <div>
                <label for="facebook_ads_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Facebook Ads (days)
                </label>
                <input
                  id="facebook_ads_duration"
                  v-model.number="form.facebook_ads_duration"
                  type="number"
                  min="0"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="0"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enter 0 to disable</p>
              </div>
              <div>
                <label for="google_ads_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Google Ads (days)
                </label>
                <input
                  id="google_ads_duration"
                  v-model.number="form.google_ads_duration"
                  type="number"
                  min="0"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="0"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enter 0 to disable</p>
              </div>
              <div>
                <label for="twitter_ads_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Twitter Ads (days)
                </label>
                <input
                  id="twitter_ads_duration"
                  v-model.number="form.twitter_ads_duration"
                  type="number"
                  min="0"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="0"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enter 0 to disable</p>
              </div>
              <div>
                <label for="linkedin_ads_duration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  LinkedIn Ads (days)
                </label>
                <input
                  id="linkedin_ads_duration"
                  v-model.number="form.linkedin_ads_duration"
                  type="number"
                  min="0"
                  class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                  placeholder="0"
                />
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Enter 0 to disable</p>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Description
            </label>
            <textarea
              id="description"
              v-model="form.description"
              rows="4"
              class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
              placeholder="Description"
            />
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">This will appear on the "Pricing" page. Enter one option (advantage) per line or separate them by comma, semicolon or point.</p>
            <p v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
              {{ form.errors.description }}
            </p>
          </div>

          <!-- Position & Status -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Position
              </label>
              <input
                id="position"
                v-model.number="form.position"
                type="number"
                class="w-full h-11 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-brand-400"
                placeholder="16"
              />
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">High number = top, Low number = bottom</p>
              <p v-if="form.errors.position" class="mt-1 text-sm text-red-600 dark:text-red-400">
                {{ form.errors.position }}
              </p>
            </div>
            <div class="flex items-end gap-4">
              <div class="flex items-center">
                <input
                  id="recommended"
                  v-model="form.recommended"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="recommended" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Recommended
                </label>
              </div>
              <div class="flex items-center">
                <input
                  id="active"
                  v-model="form.active"
                  type="checkbox"
                  class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-700"
                />
                <label for="active" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                  Active
                </label>
              </div>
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
              :href="route('admin.packages.index')"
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
              <span v-else>Update Package</span>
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

const form = useForm({
  name: props.package.name,
  short_name: props.package.short_name || '',
  ribbon: props.package.ribbon || '',
  show_badge: props.package.show_badge,
  price: Number(props.package.price),
  currency: props.package.currency,
  promotion_time: props.package.promotion_time,
  pictures_limit: props.package.pictures_limit,
  publication_duration: props.package.publication_duration,
  facebook_ads_duration: props.package.facebook_ads_duration || 0,
  google_ads_duration: props.package.google_ads_duration || 0,
  twitter_ads_duration: props.package.twitter_ads_duration || 0,
  linkedin_ads_duration: props.package.linkedin_ads_duration || 0,
  description: props.package.description || '',
  position: props.package.position,
  recommended: props.package.recommended,
  active: props.package.active,
})

const submit = () => {
  form.put(route('admin.packages.update', { package: props.package.id }))
}
</script>

