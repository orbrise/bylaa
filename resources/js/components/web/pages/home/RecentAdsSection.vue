<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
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

/** Viewport height (must match template + slide transform). */
const SLIDE_HEIGHT_PX = 220
/** Ads visible at once. */
const CHUNK_SIZE = 3
/** Pause before advancing to the next group (ms). */
const SLIDE_INTERVAL_MS = 5000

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

const chunks = computed(() => {
  const list = ads.value
  if (!list.length) return [] as RecentAdItem[][]
  const out: RecentAdItem[][] = []
  for (let i = 0; i < list.length; i += CHUNK_SIZE) {
    out.push(list.slice(i, i + CHUNK_SIZE))
  }
  return out
})

const slideIndex = ref(0)

watch(chunks, (c: RecentAdItem[][]) => {
  if (slideIndex.value >= c.length) slideIndex.value = 0
})

let intervalId: ReturnType<typeof setInterval> | null = null

function startSlider() {
  stopSlider()
  if (chunks.value.length <= 1) return
  intervalId = setInterval(() => {
    const n = chunks.value.length
    if (n <= 1) return
    slideIndex.value = (slideIndex.value + 1) % n
  }, SLIDE_INTERVAL_MS)
}

function stopSlider() {
  if (intervalId != null) {
    clearInterval(intervalId)
    intervalId = null
  }
}

onMounted(() => {
  startSlider()
})

onUnmounted(() => {
  stopSlider()
})

watch(
  () => chunks.value.length,
  () => {
    slideIndex.value = 0
    startSlider()
  },
)
</script>

<template>
  <div class="bgc-lighter-gray rounded-xl p-6 pb-10">
    <h2 class="recent-heading leading-8 text-normal xxl:text-xlarge font-medium text-black-dark pb-6 uppercase tracking-wider">
      What's Currently Happening <br>at Bylaa?
    </h2>

    <div
      class="relative overflow-hidden rounded-md"
      :style="{ height: `${SLIDE_HEIGHT_PX}px` }"
    >
      <div
        class="flex flex-col transition-transform duration-700 ease-in-out will-change-transform"
        :style="{ transform: `translateY(-${slideIndex * SLIDE_HEIGHT_PX}px)` }"
      >
        <div
          v-for="(chunk, chunkIdx) in chunks"
          :key="chunkIdx"
          class="flex shrink-0 flex-col gap-3"
          :style="{ height: `${SLIDE_HEIGHT_PX}px` }"
        >
          <Link
            v-for="ad in chunk"
            :key="`${chunkIdx}-${ad.id}`"
            :href="ad.href"
            class="flex min-h-0 items-start space-x-2 rounded-md bg-white p-2 transition-colors"
            :class="chunk.length > 1 ? 'flex-1' : ''"
          >
            <!-- icon: white on category ribbon color; SVG from category → parent → letter -->
            <div
              class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
              :style="{ backgroundColor: ad.ribbonBgColor }"
            >
              <span v-if="ad.iconHtml" class="recent-icon-html text-xl text-white" v-html="ad.iconHtml" />
              <span v-else class="text-xl font-semibold leading-none">{{ ad.iconText }}</span>
            </div>

            <!-- text -->
            <div class="min-w-0 flex-1">
              <div class="mb-1 text-xsmall font-medium text-bgc-dark xxl:text-small">{{ ad.categoryName }}</div>
              <div class="truncate text-xsmall font-medium text-bgc-darkest xxl:text-small">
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
