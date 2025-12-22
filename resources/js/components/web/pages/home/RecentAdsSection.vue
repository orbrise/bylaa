<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

const recentAds = [
    {
        title: 'What Is Orthopedic Surgery',
        icon: '📞',
        iconBg: 'bg-purple-100',
        iconColor: 'text-purple-600',
    },
    {
        title: 'Efficient Mushroom AC Plant |',
        icon: '📞',
        iconBg: 'bg-purple-100',
        iconColor: 'text-purple-600',
    },
    {
        title: 'Snacks Packing Machine for',
        icon: '⚙️',
        iconBg: 'bg-amber-100',
        iconColor: 'text-amber-700',
    },
    {
        title: 'Best home Vastu advisor near me',
        icon: '🏠',
        iconBg: 'bg-blue-100',
        iconColor: 'text-blue-600',
    },
    {
        title: 'Natural Lapis Lazuli Gemstone',
        icon: '💎',
        iconBg: 'bg-purple-100',
        iconColor: 'text-purple-600',
    },
    {
        title: 'Professional Vastu tips for house',
        icon: '🏠',
        iconBg: 'bg-blue-100',
        iconColor: 'text-blue-600',
    },
    {
        title: 'Leading App Development Company',
        icon: '💻',
        iconBg: 'bg-green-100',
        iconColor: 'text-green-600',
    },
    {
        title: 'Microbiological Testing',
        icon: '🔬',
        iconBg: 'bg-blue-100',
        iconColor: 'text-blue-600',
    },
];
</script>

<template>
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">WHAT'S CURRENTLY HAPPENING AT LOCANTO?</h2>
        <div class="relative overflow-hidden" style="height: 180px;">
            <!-- Scrolling Container -->
            <div
                class="ticker-list"
                style="animation: scroll-up 20s linear infinite; transform: translateY(0);"
            >
                <!-- Duplicate ads for seamless loop -->
                <div
                    v-for="(ad, index) in [...recentAds, ...recentAds]"
                    :key="`${ad.title}-${index}`"
                    class="mb-3"
                >
                    <Link
                        :href="`/ad/${ad.title.toLowerCase().replace(/\s+/g, '-').replace(/[|,]/g, '')}`"
                        class="flex items-start space-x-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors"
                    >
                        <!-- Circular Icon -->
                        <div
                            class="w-10 h-10 rounded-full flex items-center justify-center shrink-0"
                            :class="ad.iconBg"
                        >
                            <span class="text-xl" :class="ad.iconColor">{{ ad.icon }}</span>
                        </div>
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="text-xs text-gray-500 mb-1">New ad:</div>
                            <div class="text-sm text-gray-900 font-medium truncate">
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
@keyframes scroll-up {
    0% {
        transform: translateY(0);
    }
    100% {
        transform: translateY(-50%);
    }
}

.ticker-list {
    will-change: transform;
}
</style>

