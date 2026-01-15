<template>
  <WebLayout>
    <div class="container mx-auto px-4 py-8">
      <!-- Ad Summary Section -->
      <div v-if="ad" class="mb-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-xl font-semibold text-gray-900">Your Ad</h2>
        <div class="flex gap-6">
          <!-- Ad Image -->
          <div v-if="ad.images && ad.images.length > 0" class="h-32 w-32 shrink-0 overflow-hidden rounded-lg">
            <img :src="ad.images[0].url" :alt="ad.title" class="h-full w-full object-cover" />
          </div>
          <!-- Ad Details -->
          <div class="flex-1">
            <h3 class="mb-2 text-lg font-medium text-gray-900">{{ ad.title }}</h3>
            <p v-if="ad.category" class="mb-2 text-sm text-gray-600">{{ ad.category.name }}</p>
            <p v-if="ad.price" class="text-lg font-semibold text-brand-600">
              {{ formatPrice(ad.price) }} PKR
            </p>
            <p v-else class="text-sm text-gray-500">Price not specified</p>
          </div>
        </div>
      </div>

      <!-- Packages Section -->
      <div>
        <h1 class="mb-2 text-2xl font-bold text-gray-900">Choose a Package</h1>
        <p class="mb-6 text-gray-600">Select a promotion package to boost your ad visibility</p>

        <!-- Packages Grid -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          <div
            v-for="pkg in packages"
            :key="pkg.id"
            class="group relative rounded-lg border-2 border-gray-200 bg-white p-6 transition-all hover:border-brand-500 hover:shadow-lg"
            :class="{ 'border-brand-500 ring-2 ring-brand-500': pkg.recommended }"
          >
            <!-- Recommended Badge -->
            <div
              v-if="pkg.recommended"
              class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-brand-500 px-4 py-1 text-xs font-semibold text-white"
            >
              Recommended
            </div>

            <!-- Package Header -->
            <div class="mb-4">
              <h3 class="text-xl font-bold text-gray-900">{{ pkg.name }}</h3>
              <p v-if="pkg.short_name" class="mt-1 text-sm text-purple-600">{{ pkg.short_name }}</p>
            </div>

            <!-- Price -->
            <div class="mb-4">
              <div class="text-3xl font-bold text-gray-900">
                {{ formatPrice(pkg.price) }}
                <span class="text-lg font-normal text-gray-600">{{ pkg.currency }}</span>
              </div>
              <p v-if="pkg.price === 0" class="text-sm text-green-600">Free</p>
            </div>

            <!-- Package Features -->
            <div class="mb-6 space-y-2">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ pkg.pictures_limit }} Pictures</span>
              </div>
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ pkg.publication_duration }} Days Publication</span>
              </div>
              <div v-if="pkg.promotion_time > 0" class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ pkg.promotion_time }} Days Promotion</span>
              </div>
              <div v-if="pkg.show_badge" class="flex items-center gap-2 text-sm text-gray-600">
                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Badge Display</span>
              </div>
            </div>

            <!-- Description -->
            <p v-if="pkg.description" class="mb-4 text-sm text-gray-600">{{ pkg.description }}</p>

            <!-- Select Button -->
            <button
              @click="selectPackage(pkg)"
              class="w-full rounded-lg bg-brand-500 px-4 py-2 font-medium text-white transition-colors hover:bg-brand-600"
            >
              Select Package
            </button>
          </div>
        </div>

        <!-- Skip Option -->
        <div class="mt-8 text-center">
          <button
            @click="skipPackages"
            class="text-brand-600 hover:text-brand-700 hover:underline"
          >
            Skip for now - Continue without package
          </button>
        </div>
      </div>
    </div>
  </WebLayout>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'
import { useRoute } from '@/composables/useRoute'

const { route } = useRoute()

interface Ad {
  id: number
  slug: string
  title: string
  price: number | null
  category?: {
    name: string
  }
  images?: Array<{
    url: string
  }>
}

interface Package {
  id: number
  name: string
  short_name: string | null
  price: number
  currency: string
  promotion_time: number
  pictures_limit: number
  publication_duration: number
  show_badge: boolean
  description: string | null
  recommended: boolean
}

interface Props {
  ad: Ad | null
  packages: Package[]
}

const props = defineProps<Props>()

const formatPrice = (price: number | string) => {
  return Number(price).toLocaleString('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

const selectPackage = (pkg: Package) => {
  // TODO: Implement package selection logic
  // This will likely involve:
  // 1. Creating an ad_package relationship
  // 2. Processing payment (if not free)
  // 3. Redirecting to success page or ad details
  
  alert(`Package "${pkg.name}" selected! (Feature to be implemented)`)
  
  // For now, redirect to ad details if ad exists
  if (props.ad && props.ad.slug) {
    router.visit(route('ad.details', { slug: props.ad.slug }))
  }
}

const skipPackages = () => {
  // Redirect to ad details if ad exists
  if (props.ad && props.ad.slug) {
    router.visit(route('ad.details', { slug: props.ad.slug }))
  } else {
    router.visit(route('home'))
  }
}
</script>

