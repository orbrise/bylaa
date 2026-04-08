<script setup lang="ts">
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { useRoute } from '@/composables/useRoute'
import type { FormattedAd } from '@/types'

interface RecentAdsSectionProps {
  ads: FormattedAd[]
}

const props = withDefaults(defineProps<RecentAdsSectionProps>(), {
  ads: () => [],
})

const { route } = useRoute()

const ICON_BG_CLASSES = ['bg-purple-100', 'bg-amber-100', 'bg-blue-100'] as const
const ICON_COLOR_CLASSES = ['text-purple-600', 'text-amber-700', 'text-blue-600'] as const

type CategoryParent = {
  name?: string | null
  icon?: string | null
}

type CategoryDataWithParent = FormattedAd['categoryData'] & {
  parent?: CategoryParent | null
  parent_name?: string | null
  parent_icon?: string | null
}

type RecentAdItem = {
  id: number
  categoryName: string
  adTitle: string
  href: string
  iconHtml: string
  iconText: string
  iconBg: string
  iconColor: string
}

const getCategoryData = (ad: FormattedAd): CategoryDataWithParent | null =>
  (ad.categoryData as CategoryDataWithParent | null) || null

const getParentCategoryName = (categoryData: CategoryDataWithParent | null): string =>
  (categoryData?.parent?.name || categoryData?.parent_name || '').trim()

const getParentCategoryIcon = (categoryData: CategoryDataWithParent | null): string =>
  (categoryData?.parent?.icon || categoryData?.parent_icon || '').trim()

const ads = computed(() => {
  return props.ads.map((ad, i): RecentAdItem => {
    const categoryData = getCategoryData(ad)
    const parentName = getParentCategoryName(categoryData)
    const categoryName = parentName || categoryData?.name?.trim() || ad.category.trim() || 'Other'
    const iconHtml = getParentCategoryIcon(categoryData)
    const iconText = categoryName.charAt(0).toUpperCase() || '?'

    return {
      id: ad.id,
      categoryName,
      adTitle: ad.title.trim(),
      href: route('ad.details', { slug: ad.slug || String(ad.id) }),
      iconHtml,
      iconText,
      iconBg: ICON_BG_CLASSES[i % ICON_BG_CLASSES.length],
      iconColor: ICON_COLOR_CLASSES[i % ICON_COLOR_CLASSES.length],
    }
  })
})

// duplicate for seamless loop
const marqueeAds = computed<RecentAdItem[]>(() => (ads.value.length ? [...ads.value, ...ads.value] : []))
</script>

<template>
  <div class="bgc-lighter-gray rounded-xl p-6 pb-10">
    <h2 class="recent-heading leading-8 text-normal xxl:text-xlarge font-medium text-black-dark pb-6 uppercase tracking-wider">
      What's Currently Happening <br>at Bylaa?
    </h2>

    <!-- viewport -->
    <div class="relative overflow-hidden h-[180px]">
      <!-- marquee -->
      <div class="marquee">
        <div
          v-for="(ad, index) in marqueeAds"
          :key="`${ad.id}-${index}`"
          class="mb-3"
        >
          <Link
            :href="ad.href"
            class="flex items-start space-x-3 p-3 bg-white  rounded-md  transition-colors"
          >
            <!-- icon -->
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
              :class="ad.iconBg"
            >
              <span v-if="ad.iconHtml" class="text-xl recent-icon-html" :class="ad.iconColor" v-html="ad.iconHtml" />
              <span v-else class="text-xl" :class="ad.iconColor">{{ ad.iconText }}</span>
            </div>

            <!-- text -->
            <div class="flex-1 min-w-0">
              <div class="text-xsmall xxl:text-small font-medium text-bgc-dark mb-1">{{ ad.categoryName }}</div>
              <div class="text-xsmall xxl:text-small font-medium text-bgc-darkest truncate">
                {{ ad.adTitle }}
              </div>
            </div>
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
@keyframes marquee-up {
  from {
    transform: translateY(0);
  }
  to {
    transform: translateY(-50%);
  }
}

/* marquee container */
.marquee {
  animation: marquee-up 20s linear infinite;
  will-change: transform;
}

/* Force uploaded parent SVG icon visibility */
.recent-icon-html :deep(svg) {
  width: 24px;
  height: 24px;
  display: block;
}

/* Outline-friendly: do not force fill (filled look); inherit stroke color from iconColor */
.recent-icon-html :deep(svg *) {
  stroke: currentColor;
}
</style>
