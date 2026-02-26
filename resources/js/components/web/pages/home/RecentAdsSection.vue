<script setup lang="ts">
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const ads = [
  { title: 'What Is Orthopedic Surgery', icon: '📞', iconBg: 'bg-purple-100', iconColor: 'text-purple-600' },
  { title: 'Efficient Mushroom AC Plant |', icon: '📞', iconBg: 'bg-purple-100', iconColor: 'text-purple-600' },
  { title: 'Snacks Packing Machine for', icon: '⚙️', iconBg: 'bg-amber-100', iconColor: 'text-amber-700' },
  { title: 'Best home Vastu advisor near me', icon: '🏠', iconBg: 'bg-blue-100', iconColor: 'text-blue-600' },
  { title: 'Natural Lapis Lazuli Gemstone', icon: '💎', iconBg: 'bg-purple-100', iconColor: 'text-purple-600' },
  { title: 'Professional Vastu tips for house', icon: '🏠', iconBg: 'bg-blue-100', iconColor: 'text-blue-600' },
]

// duplicate for seamless loop
const marqueeAds = computed(() => [...ads, ...ads])
</script>

<template>
  <div class="bg-white rounded-lg  p-6 pb-10">
    <h2 class=" recent-heading leading-8 text-normal xxl:text-large font-medium text-bgc-nav pb-6">
      What's Currently Happening <br>at Bylaa?
    </h2>

    <!-- viewport -->
    <div class="relative overflow-hidden h-[180px]">
      <!-- marquee -->
      <div class="marquee">
        <div
          v-for="(ad, index) in marqueeAds"
          :key="index"
          class="mb-3"
        >
          <Link
            href="#"
            class="flex items-start space-x-3 p-3 bg-gray-100 rounded-xl hover:bg-gray-100 transition-colors"
          >
            <!-- icon -->
            <div
              class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
              :class="ad.iconBg"
            >
              <span class="text-xl" :class="ad.iconColor">
                {{ ad.icon }}
              </span>
            </div>

            <!-- text -->
            <div class="flex-1 min-w-0 ">
              <div class="text-xsmall xxl:text-small font-medium text-bgc-dark mb-1">New ad:</div>
              <div class="text-xsmall xxl:text-small font-medium text-bgc-darkest                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            truncate">
                {{ ad.title }}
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
</style>
