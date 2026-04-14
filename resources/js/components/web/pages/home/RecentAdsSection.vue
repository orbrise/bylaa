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

/** Fallback when category + parent have no ribbon color (WebController sends `color`). */
const DEFAULT_RIBBON_BG = '#64748b'

type CategoryParent = {
  name?: string | null
  icon?: string | null
  color?: string | null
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
  ribbonBgColor: string
}

const getCategoryData = (ad: FormattedAd): CategoryDataWithParent | null =>
  (ad.categoryData as CategoryDataWithParent | null) || null

function trimStr(v: string | null | undefined): string {
  return (v ?? '').trim()
}

/** Icon: category → parent → '' (letter fallback). */
function resolveCategoryIconHtml(categoryData: CategoryDataWithParent | null): string {
  if (!categoryData) return ''
  const own = trimStr(categoryData.icon)
  if (own) return own
  const parentIcon = trimStr(categoryData.parent?.icon)
  if (parentIcon) return parentIcon
  return ''
}

/** Ribbon / category color from admin: category first, then parent (see WebController formatAdForRecent). */
function resolveRibbonBgColor(categoryData: CategoryDataWithParent | null): string {
  if (!categoryData) return DEFAULT_RIBBON_BG
  const own = trimStr(categoryData.color)
  if (own) return own
  const parentColor = trimStr(categoryData.parent?.color)
  if (parentColor) return parentColor
  return DEFAULT_RIBBON_BG
}

/** Display name for the ad’s category (not parent-first). */
function resolveCategoryDisplayName(ad: FormattedAd, categoryData: CategoryDataWithParent | null): string {
  const fromData = categoryData?.name?.trim()
  if (fromData) return fromData
  const fromAd = String(ad.category ?? '').trim()
  if (fromAd) return fromAd
  return 'Other'
}

/** First letter of the category name, uppercase (when no SVG icon). */
function resolveLetterIcon(ad: FormattedAd, categoryData: CategoryDataWithParent | null): string {
  const name = resolveCategoryDisplayName(ad, categoryData)
  const first = name.charAt(0)
  return first ? first.toUpperCase() : '?'
}

const ads = computed(() => {
  return props.ads.map((ad): RecentAdItem => {
    const categoryData = getCategoryData(ad)
    const iconHtml = resolveCategoryIconHtml(categoryData)

    return {
      id: ad.id,
      categoryName: resolveCategoryDisplayName(ad, categoryData),
      adTitle: ad.title.trim(),
      href: route('ad.details', { slug: ad.slug || String(ad.id) }),
      iconHtml,
      iconText: resolveLetterIcon(ad, categoryData),
      ribbonBgColor: resolveRibbonBgColor(categoryData),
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
    <div class="relative overflow-hidden h-[220px]">
      <!-- marquee -->
      <div class="marquee">
        <div
          v-for="(ad, index) in marqueeAds"
          :key="`${ad.id}-${index}`"
          class="mb-3"
        >
          <Link
            :href="ad.href"
            class="flex items-start space-x-2 p-2 bg-white  rounded-md  transition-colors"
          >
            <!-- icon: white on category ribbon color; SVG from category → parent → letter -->
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 text-white"
              :style="{ backgroundColor: ad.ribbonBgColor }"
            >
              <span v-if="ad.iconHtml" class="text-xl text-white recent-icon-html" v-html="ad.iconHtml" />
              <span v-else class="text-xl font-semibold leading-none">{{ ad.iconText }}</span>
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

/* Category icons: white on ribbon background (admin may ship fill/stroke attrs) */
.recent-icon-html :deep(svg) {
  width: 18px;
  height: 18px;
  display: block;
  color: white;
}

.recent-icon-html :deep(svg path),
.recent-icon-html :deep(svg circle),
.recent-icon-html :deep(svg rect),
.recent-icon-html :deep(svg polygon),
.recent-icon-html :deep(svg polyline),
.recent-icon-html :deep(svg line) {
  fill: white;
  stroke: currentColor;
  stroke-width: 0.5;
}
</style>
