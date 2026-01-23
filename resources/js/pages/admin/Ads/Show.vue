<template>
  <AdminLayout>
    <Head :title="`${ad.title} - Ads`" />
    
    <div class="space-y-6">
      <!-- Breadcrumb -->
      <nav class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
        <Link :href="route('admin.ads.index')" class="hover:text-gray-700 dark:hover:text-gray-300">
          Ads
        </Link>
        <span>/</span>
        <span class="text-gray-700 dark:text-gray-300">{{ ad.title }}</span>
      </nav>

      <!-- Header -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-800 dark:text-white/90">{{ ad.title }}</h1>
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            View ad details
          </p>
        </div>
        <div class="flex gap-3">
          <Link
            :href="route('admin.ads.edit', { ad: ad.id })"
            class="px-4 py-2 text-sm font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 dark:bg-brand-600 dark:hover:bg-brand-700"
          >
            Edit Ad
          </Link>
        </div>
      </div>

      <!-- Ad Details Card -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Images -->
          <div v-if="ad.images && ad.images.length > 0" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Images</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
              <div
                v-for="image in ad.images"
                :key="image.id"
                class="relative aspect-square rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800"
              >
                <img
                  :src="getImageUrl(image.image_url || image.image_path)"
                  :alt="image.alt_text || ad.title"
                  class="w-full h-full object-cover"
                />
                <span v-if="image.is_primary" class="absolute top-2 left-2 px-2 py-1 text-xs font-medium bg-brand-500 text-white rounded">
                  Primary
                </span>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Description</h2>
            <div class="prose dark:prose-invert max-w-none">
              <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ ad.description }}</p>
            </div>
          </div>

          <!-- Attributes -->
          <div v-if="ad.attributes && ad.attributes.length > 0" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Attributes</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div v-for="attr in ad.attributes" :key="attr.id" class="flex items-start">
                <span class="text-sm font-medium text-gray-500 dark:text-gray-400 w-32">{{ attr.custom_field?.name || attr.category_attribute?.name || 'Custom Field' }}:</span>
                <span class="text-sm text-gray-800 dark:text-white/90">{{ attr.display_value || '-' }}</span>
              </div>
            </div>
          </div>

          <!-- Packages -->
          <div v-if="groupedPackages.length > 0" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Packages</h2>
            <div class="space-y-4">
              <div
                v-for="pkg in groupedPackages"
                :key="pkg.id"
                class="rounded-lg border border-gray-200 dark:border-gray-700 p-4 bg-gray-50 dark:bg-gray-800/50"
              >
                <!-- Parent Package (Promotion or Standalone) -->
                <div class="flex items-start justify-between mb-3">
                  <div>
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">{{ pkg.title }}</h3>
                    <p v-if="pkg.short_description" class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                      {{ pkg.short_description }}
                    </p>
                  </div>
                  <span
                    :class="getPackageTypeClass(pkg.type)"
                    class="px-2 py-1 text-xs font-medium rounded-full"
                  >
                    {{ getPackageTypeLabel(pkg.type) }}
                  </span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                  <div v-if="pkg.selected_option">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Selected Option</label>
                    <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                      {{ pkg.selected_option.formatted_duration || `${pkg.selected_option.duration_value} ${pkg.selected_option.duration_type}` }}
                    </p>
                  </div>
                  <div v-if="pkg.selected_option">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Option Price</label>
                    <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                      {{ pkg.selected_option.currency || 'AED' }} {{ formatPrice(pkg.selected_option.price) }}
                    </p>
                  </div>
                  <div v-if="pkg.pivot?.starts_at">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Starts At</label>
                    <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(pkg.pivot.starts_at) }}</p>
                  </div>
                  <div v-if="pkg.pivot?.expires_at">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Expires At</label>
                    <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(pkg.pivot.expires_at) }}</p>
                  </div>
                  <div v-if="pkg.pivot?.price || pkg.price">
                    <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Package Price</label>
                    <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                      {{ pkg.pivot?.currency || pkg.currency || 'AED' }} {{ formatPrice(pkg.pivot?.price || pkg.price) }}
                    </p>
                  </div>
                </div>

                <!-- Child Simple Packages (nested under promotion package) -->
                <div v-if="pkg.child_packages && pkg.child_packages.length > 0" class="mt-6 pt-6 border-t border-gray-300 dark:border-gray-600">
                  <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Included Packages:</h4>
                  <div class="space-y-4">
                    <div
                      v-for="childPkg in pkg.child_packages"
                      :key="childPkg.id"
                      class="rounded-lg border border-gray-300 dark:border-gray-600 p-4 bg-white dark:bg-gray-700/50"
                    >
                      <div class="flex items-start justify-between mb-3">
                        <div>
                          <h5 class="text-sm font-semibold text-gray-800 dark:text-white/90">{{ childPkg.title }}</h5>
                          <p v-if="childPkg.short_description" class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                            {{ childPkg.short_description }}
                          </p>
                        </div>
                        <span
                          :class="getPackageTypeClass(childPkg.type)"
                          class="px-2 py-1 text-xs font-medium rounded-full"
                        >
                          {{ getPackageTypeLabel(childPkg.type) }}
                        </span>
                      </div>
                      
                      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div v-if="childPkg.selected_option">
                          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Selected Option</label>
                          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                            {{ childPkg.selected_option.formatted_duration || `${childPkg.selected_option.duration_value} ${childPkg.selected_option.duration_type}` }}
                          </p>
                        </div>
                        <div v-if="childPkg.selected_option">
                          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Option Price</label>
                          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                            {{ childPkg.selected_option.currency || 'AED' }} {{ formatPrice(childPkg.selected_option.price) }}
                          </p>
                        </div>
                        <div v-if="childPkg.pivot?.starts_at">
                          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Starts At</label>
                          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(childPkg.pivot.starts_at) }}</p>
                        </div>
                        <div v-if="childPkg.pivot?.expires_at">
                          <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Expires At</label>
                          <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(childPkg.pivot.expires_at) }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Packages</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">No packages assigned to this ad.</p>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
          <!-- Status Card -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Status</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</label>
                <p class="mt-1">
                  <span :class="getStatusClass(ad.status)" class="px-3 py-1 text-sm font-medium rounded-full">
                    {{ ad.status || 'draft' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Featured</label>
                <p class="mt-1">
                  <span :class="ad.featured ? 'text-success-600 dark:text-success-400' : 'text-gray-400'" class="text-sm font-medium">
                    {{ ad.featured ? 'Yes' : 'No' }}
                  </span>
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Views</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.views || 0 }}</p>
              </div>
            </div>
          </div>

          <!-- Details Card -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Details</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Price</label>
                <p class="mt-1 text-lg font-semibold text-gray-800 dark:text-white/90">
                  ${{ formatPrice(ad.price) }}
                </p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Condition</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.condition || '-' }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Category</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.category?.name || '-' }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">User</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  <span v-if="ad.user">{{ ad.user.name }}</span>
                  <span v-else>-</span>
                </p>
                <p v-if="ad.user?.email" class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                  {{ ad.user.email }}
                </p>
              </div>
            </div>
          </div>

          <!-- Contact & Location -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Contact & Location</h3>
            <div class="space-y-4">
              <div v-if="ad.phone_number">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Phone</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.phone_number }}</p>
              </div>
              <div v-if="ad.website">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Website</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">
                  <a :href="ad.website" target="_blank" class="text-brand-500 hover:text-brand-600">{{ ad.website }}</a>
                </p>
              </div>
              <div v-if="ad.address">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Address</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.address }}</p>
              </div>
              <div v-if="ad.city">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">City</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.city }}</p>
              </div>
              <div v-if="ad.postal_code">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Postal Code</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.postal_code }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Can Ship</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ ad.can_ship ? 'Yes' : 'No' }}</p>
              </div>
              <div v-if="ad.can_ship && ad.shipping_cost">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Shipping Cost</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">${{ formatPrice(ad.shipping_cost) }}</p>
              </div>
            </div>
          </div>

          <!-- Dates -->
          <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/3 p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90 mb-4">Dates</h3>
            <div class="space-y-4">
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(ad.created_at) }}</p>
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Updated</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(ad.updated_at) }}</p>
              </div>
              <div v-if="ad.expires_at">
                <label class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Expires</label>
                <p class="mt-1 text-sm text-gray-800 dark:text-white/90">{{ formatDate(ad.expires_at) }}</p>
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
import { computed } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface User {
  id: number
  name: string
  email: string
}

interface Category {
  id: number
  name: string
}

interface CustomField {
  id: number
  name: string
  slug: string
}

interface AdCustomField {
  id: number
  display_value: string
  custom_field?: CustomField
  category_attribute?: CustomField // Backward compatibility
}

interface AdAttribute {
  id: number
  display_value: string
  custom_field?: CustomField
  category_attribute?: CustomField
}

interface AdImage {
  id: number
  image_path?: string
  image_url?: string
  is_primary: boolean
  alt_text?: string
}

interface PackageOption {
  id: number
  duration_value: number
  duration_type: string
  duration_in_days: number
  formatted_duration: string
  price: number
  currency: string
  formatted_price: string
}

interface Package {
  id: number
  type: number
  slug: string
  title: string
  short_description?: string
  description?: string
  price?: number
  currency?: string
  selected_option?: PackageOption
  pivot?: {
    package_option_id?: number
    parent_package_id?: number
    duration_value?: number
    duration_type?: string
    price?: number
    currency?: string
    starts_at?: string
    expires_at?: string
  }
  child_packages?: Package[]
}

interface Ad {
  id: number
  title: string
  slug: string
  description: string
  price: string | number
  condition?: string
  phone_number?: string
  website?: string
  address?: string
  city?: string
  postal_code?: string
  can_ship: boolean
  shipping_cost?: string | number
  status: string
  views: number
  featured: boolean
  expires_at?: string
  created_at: string
  updated_at: string
  user?: User
  category?: Category
  images?: AdImage[]
  attributes?: AdAttribute[]
  packages?: Package[]
}

interface Props {
  ad: Ad
}

const props = defineProps<Props>()

// Group packages: promotion packages with their child simple packages
const groupedPackages = computed(() => {
  if (!props.ad.packages || props.ad.packages.length === 0) {
    return []
  }

  const packages = props.ad.packages
  const promotionPackages: Package[] = []
  const standalonePackages: Package[] = []
  const childPackagesMap = new Map<number, Package[]>()

  // First, separate packages by type and group children
  packages.forEach((pkg) => {
    const parentId = pkg.pivot?.parent_package_id

    if (parentId) {
      // This is a child simple package
      if (!childPackagesMap.has(parentId)) {
        childPackagesMap.set(parentId, [])
      }
      childPackagesMap.get(parentId)!.push(pkg)
    } else if (pkg.type === 1) {
      // This is a promotion package
      promotionPackages.push(pkg)
    } else {
      // Standalone package (simple or boost without parent)
      standalonePackages.push(pkg)
    }
  })

  // Attach child packages to their parent promotion packages
  promotionPackages.forEach((promoPkg) => {
    promoPkg.child_packages = childPackagesMap.get(promoPkg.id) || []
  })

  // Return promotion packages first (with children), then standalone packages
  return [...promotionPackages, ...standalonePackages]
})

const formatDate = (date: string) => {
  if (!date) return ''
  const d = new Date(date)
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}

const formatPrice = (price: string | number) => {
  if (!price) return '0.00'
  return parseFloat(String(price)).toFixed(2)
}

const getImageUrl = (path: string) => {
  if (!path) return ''
  if (path.startsWith('http')) return path
  if (path.startsWith('/storage/')) return path
  return `/storage/${path}`
}

const getStatusClass = (status: string) => {
  const classes = {
    active: 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400',
    pending: 'bg-yellow-100 text-yellow-700 dark:bg-yellow-500/20 dark:text-yellow-400',
    draft: 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400',
    sold: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400',
    expired: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
    deleted: 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400',
  }
  return classes[status as keyof typeof classes] || classes.draft
}

const getPackageTypeLabel = (type: number) => {
  const types: Record<number, string> = {
    0: 'Simple',
    1: 'Promotion',
    2: 'Boost',
  }
  return types[type] || 'Unknown'
}

const getPackageTypeClass = (type: number) => {
  const classes: Record<number, string> = {
    0: 'bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400',
    1: 'bg-purple-100 text-purple-700 dark:bg-purple-500/20 dark:text-purple-400',
    2: 'bg-orange-100 text-orange-700 dark:bg-orange-500/20 dark:text-orange-400',
  }
  return classes[type] || 'bg-gray-100 text-gray-700 dark:bg-gray-500/20 dark:text-gray-400'
}
</script>

