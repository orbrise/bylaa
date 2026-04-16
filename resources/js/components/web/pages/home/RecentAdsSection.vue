<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue'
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

/** Viewport height (must match template). */
const SLIDE_HEIGHT_PX = 220
/** gap-3 */
const ROW_GAP_PX = 12
/** Equal row heights inside viewport (3 rows + 2 gaps). */
const ROW_HEIGHT_PX = (SLIDE_HEIGHT_PX - 2 * ROW_GAP_PX) / 3
/** One step = move up by one ad row + gap. */
const ROW_STEP_PX = ROW_HEIGHT_PX + ROW_GAP_PX

/** Pause before advancing one row (ms). */
const SLIDE_INTERVAL_MS = 4000
/** Must match CSS transition duration on the sliding strip. */
const SLIDE_DURATION_MS = 500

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

/** Two copies for seamless loop: after offset n steps, view matches offset 0. */
const extendedAds = computed(() => {
  const list = ads.value
  if (!list.length) return [] as RecentAdItem[]
  return [...list, ...list]
})

/** How many steps before we reset (one full cycle through ads). */
const cycleLength = computed(() => Math.max(0, ads.value.length))

/** Current translate step index: 0 .. n (n = seamless reset position). */
const slideIndex = ref(0)
/** Disable transition for instant jump after a full cycle. */
const noTransition = ref(false)

watch(
  ads,
  () => {
    slideIndex.value = 0
  },
  { deep: true },
)

let intervalId: ReturnType<typeof setInterval> | null = null
let jumpTimeoutId: ReturnType<typeof setTimeout> | null = null

function clearJumpTimeout() {
  if (jumpTimeoutId != null) {
    clearTimeout(jumpTimeoutId)
    jumpTimeoutId = null
  }
}

function advanceOneRow() {
  const n = cycleLength.value
  if (n <= 3) return

  clearJumpTimeout()

  if (slideIndex.value === n - 1) {
    slideIndex.value = n
    jumpTimeoutId = setTimeout(() => {
      noTransition.value = true
      slideIndex.value = 0
      nextTick(() => {
        requestAnimationFrame(() => {
          noTransition.value = false
        })
      })
    }, SLIDE_DURATION_MS)
  } else {
    slideIndex.value += 1
  }
}

function startSlider() {
  stopSlider()
  if (cycleLength.value <= 3) return
  intervalId = setInterval(advanceOneRow, SLIDE_INTERVAL_MS)
}

function stopSlider() {
  if (intervalId != null) {
    clearInterval(intervalId)
    intervalId = null
  }
  clearJumpTimeout()
}

onMounted(() => {
  startSlider()
})

onUnmounted(() => {
  stopSlider()
})

watch(
  () => cycleLength.value,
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
      <!-- One row per ad; translate by one row so top exits up, new ad enters from bottom -->
      <div
        class="flex flex-col gap-3 will-change-transform"
        :class="noTransition ? 'duration-0' : 'duration-500 ease-in-out'"
        :style="{
          transform: `translateY(-${slideIndex * ROW_STEP_PX}px)`,
          transitionProperty: noTransition ? 'none' : 'transform',
        }"
      >
        <div
          v-for="(ad, i) in extendedAds"
          :key="`${ad.id}-${i}`"
          class="shrink-0"
          :style="{ height: `${ROW_HEIGHT_PX}px` }"
        >
          <Link
            :href="ad.href"
            class="flex h-full min-h-0 items-start space-x-2 rounded-md bg-white p-2 transition-colors"
          >
            <div
              class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
              :style="{ backgroundColor: ad.ribbonBgColor }"
            >
              <span v-if="ad.iconHtml" class="recent-icon-html text-xl text-white" v-html="ad.iconHtml" />
              <span v-else class="text-xl font-semibold leading-none">{{ ad.iconText }}</span>
            </div>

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
