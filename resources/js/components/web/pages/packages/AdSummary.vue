<template>
    <div v-if="ad"
        class=" mt-4 rounded-md border border-gray-normal bg-white p-1.5 dark:border-gray-700 dark:bg-white/3">
        <!-- <h2 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white/90">Your Ad</h2> -->
        <div class="flex items-center  gap-4">
            <!-- Ad Image -->
            <div v-if="ad.images && ad.images.length > 0" class="h-30 w-30 shrink-0 overflow-hidden rounded-lg">
                <img :src="getImageUrl(ad.images[0])" :alt="ad.title" class="h-full w-full object-cover"
                    @error="handleImageError" />
            </div>
            <div v-else
                class="h-24 w-24 shrink-0 flex items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800">
                <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <!-- Ad Details -->
            <div class="">
                <h3 class=" text-normal xxl:text-large font-medium text-black-light dark:text-white/90 line-clamp-1 ">{{ ad.title }}</h3>
                <!-- <p v-if="ad.category" class="mb-1 text-sm text-gray-600 dark:text-gray-400">{{ ad.category.name }}</p> -->
                <p v-if="ad.description" class="mb-1 text-small text-gray-normal dark:text-gray-400 line-clamp-2">{{
                    ad.description }}</p>
                <!-- <p v-if="ad.price" class="text-lg font-semibold text-brand-600 dark:text-brand-400">
                    {{ formatPrice(ad.price) }}
                </p> -->
                <p v-else class="text-small xxl:text-nsmall text-gray-normal dark:text-gray-400">Price not specified</p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
interface AdImage {
    id: number
    image_url?: string
    image_path?: string
    url?: string
    alt_text?: string
}

interface Ad {
    id: number
    slug: string
    title: string
    price: number | null
    category?: {
        name: string
    }
    description?: string
    images?: AdImage[]
}

interface Props {
    ad: Ad | null
}

defineProps<Props>()

const formatPrice = (price: number | string) => {
    return Number(price).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })
}

const getImageUrl = (image: AdImage): string => {
    // Handle both image_url and url properties
    return image.image_url || image.url || ''
}

const handleImageError = (event: Event) => {
    const img = event.target as HTMLImageElement
    img.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgZmlsbD0iI2U1ZTdlYiIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBmb250LWZhbWlseT0iQXJpYWwiIGZvbnQtc2l6ZT0iMTQiIGZpbGw9IiM5Y2EzYWYiIHRleHQtYW5jaG9yPSJtaWRkbGUiIGR5PSIuM2VtIj5JbWFnZSBub3QgZm91bmQ8L3RleHQ+PC9zdmc+'
}
</script>
