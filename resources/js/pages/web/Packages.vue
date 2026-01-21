<template>
    <WebLayout :show-navbar="false" :show-search="false" main-class="bg-white" :box="false">
        <!-- Page Header with Gradient Background -->
        <div class="bg-linear-to-r from-[#0ACF831A] to-[#A259FF1A] py-2">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class=" text-large font-medium text-black-light ">Upgrade your ad and get up to 10x more views
                </h1>
                <Link :href="route('')" class="text-small text-gray-normal transition-colors inline-block">
                Receive additional Premium Features <span class="bgc-green font-medium text-white px-0.5">FREE</span>
                with our
                special
                package deals
                </Link>
            </div>
        </div>
        <div class="container pageboxpd mx-auto  ">
            <!-- Ad Summary Section -->
            <AdSummary :ad="ad" />

            <!-- Packages Section -->
            <div>
                <!-- <h1 class="mb-1 text-xl font-bold text-gray-900 dark:text-white/90">Choose a Package</h1>
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">Select a promotion package to boost your ad
                    visibility</p> -->

                <!-- Promotion Packages (2 in 1 row) -->
                <div v-if="promotionPackages.length > 0" class="mb-4 mt-4 grid gap-4 md:grid-cols-2">
                    <div v-for="pkg in promotionPackages" :key="pkg.id" class="flex flex-col">
                        <!-- Package Card -->
                        <div
                            class="group relative flex flex-1 flex-col overflow-hidden rounded-sm bg-white transition-all dark:border-gray-700 dark:bg-white/3">
                            <!-- Ribbon Badge -->
                            <div v-if="pkg.is_ribbon && pkg.ribbon_color" class="absolute right-0 top-0 z-10"
                                :style="{ backgroundColor: pkg.ribbon_color }">
                            </div>
                            <!-- Package Header with Background Color -->
                            <div class="relative flex items-center justify-between px-4 py-2 text-white"
                                :style="getPackageHeaderStyle(pkg)">
                                <h3 class="text-large font-semibold">{{ pkg.title }}</h3>

                                <!-- Best Seller Badge (Plus Package Only) -->
                                <div v-if="pkg.title.toLowerCase().includes('plus')"
                                    class="flex items-center pl-3 pr-4 py-1.5"
                                    style="background: linear-gradient(90deg, #E31D47 0%, #FF5A5A 100%); clip-path: polygon(0% 0%, 100% 0%, 88% 50%, 100% 100%, 0% 100%);">
                                    <span class="text-[10px] font-bold uppercase tracking-wider">Best Seller</span>
                                </div>
                            </div>

                            <!-- Package Content -->
                            <div class="relative flex-1 flex flex-col px-4 py-5" :style="getPackageContentStyle(pkg)">
                                <!-- Price Display (Top Right) -->
                                <div class="absolute top-4 right-4 text-right">
                                    <div class="text-large font-semibold text-black-light dark:text-white/90">
                                        {{ pkg.currency || 'AED' }} {{ formatPrice(getPromotionPrice(pkg)) }}
                                    </div>
                                    <div v-if="getOriginalPrice(pkg) > 0 && getOriginalPrice(pkg) > getPromotionPrice(pkg)"
                                        class="text-xs text-[#FF7262] line-through opacity-80">
                                        {{ pkg.currency || 'AED' }} {{ formatPrice(getOriginalPrice(pkg)) }}
                                    </div>
                                </div>

                                <!-- Included Simple Packages -->
                                <div v-if="pkg.simple_packages && pkg.simple_packages.length > 0" class="space-y-4">
                                    <div v-for="sp in pkg.simple_packages" :key="sp.id" class="flex items-center gap-2">
                                        <!-- Icon Container -->
                                        <div
                                            class="flex h-6 w-6 shrink-0 items-center justify-center text-white [&>svg]:block">
                                            <span v-html="getSimplePackageIconForTitle(sp.title)"></span>
                                        </div>

                                        <!-- Package Details -->
                                        <div class="flex-1 pr-24">
                                            <div class="text-small  text-black-light dark:text-white/90 leading-tight"
                                                v-html="formatPackageTitle(sp.selected_option ? `${sp.selected_option.formatted_duration} ${sp.title}` : sp.title)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Select Button - Separate from card -->
                        <button @click="selectPackage(pkg)"
                            class="mt-6 w-full rounded-xs py-1.5 text-large text-center font-semibold text-white transition-all hover:opacity-90"
                            :class="{
                                'ring-2 ring-brand-500 ring-offset-2': selectedPromotionPackages[pkg.id]
                            }" :style="getPackageButtonStyle(pkg)">
                            {{ selectedPromotionPackages[pkg.id] ? 'Selected' : pkg.title }}
                        </button>
                    </div>
                </div>

                <!-- Simple Packages (3 in 1 row) -->
                <div v-if="simplePackages.length > 0" class=" grid gap-4 md:grid-cols-3">
                    <div v-for="pkg in simplePackages" :key="pkg.id"
                        class="relative rounded-lg p-[1.5px] transition-all"
                        :style="{ background: getSimplePackageGradient(pkg.title) }">
                        <div class="h-full rounded-[7px] bg-white px-4 pt-4 pb-6 dark:bg-white/3">
                            <!-- Icon & Title -->
                            <div class="mb-3 flex items-center gap-2">
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center text-white [&>svg]:block">
                                    <span v-html="getSimplePackageIconForTitle(pkg.title)"></span>
                                </div>
                                <h3 class="text-normal font-medium text-black-light dark:text-white/90">
                                    {{ pkg.title }}
                                </h3>
                            </div>

                            <!-- Description -->
                            <p v-if="pkg.short_description" class="mb-3 text-small text-gray-normal dark:text-gray-400">
                                {{ pkg.short_description }}
                            </p>

                            <!-- View More Link -->
                            <a href="#" class="mb-3 block text-xsmall text-light-blue  dark:text-blue-400">
                                View More
                            </a>

                            <!-- Package Options (Radio Buttons) -->
                            <div v-if="pkg.options && pkg.options.length > 0" class="space-y-4">
                                <label v-for="option in pkg.options" :key="option.id"
                                    class="flex cursor-pointer items-center justify-between rounded-xs border border-gray-normal px-3 py-2 transition-all hover:border-brand-500 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-white/5"
                                    :class="{ 'border-brand-500 bg-brand-50 dark:bg-brand-500/10': selectedOptions[pkg.id] === option.id }">
                                    <div class="flex items-center gap-1">
                                        <input type="radio" :name="`package-${pkg.id}`" :value="option.id"
                                            :checked="selectedOptions[pkg.id] === option.id"
                                            @change="handleOptionChange(pkg.id, option.id)" class="sr-only" />
                                        <div :class="[
                                            'custom-check-indicator',
                                            { 'active': selectedOptions[pkg.id] === option.id }
                                        ]">
                                            <svg v-if="selectedOptions[pkg.id] === option.id" width="12" height="8"
                                                viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 4.5L4.5 8L11 1" stroke="white" stroke-width="2.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <span class="text-xsmall text-black-light dark:text-white/90">
                                            {{ option.formatted_duration }}
                                        </span>
                                    </div>
                                    <span class="text-xsmall font-medium text-black-light dark:text-white/90">
                                        {{ option.formatted_price }}
                                    </span>
                                </label>
                            </div>
                            <div v-else class="text-sm text-gray-500 dark:text-gray-400">
                                No options available
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Section -->
                <div class=" flex items-center justify-between  px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
                    <span class="text-normal font-medium text-black-light dark:text-white/90">Total</span>
                    <span class="text-large font-medium text-black-light dark:text-white/90">
                        {{ formatPrice(totalPrice) }} {{ selectedCurrency || 'PKR' }}
                    </span>
                </div>

                <!-- Divider -->
                <div class="px-4">
                    <div class="border-t border-gray-100 dark:border-white/5"></div>
                </div>

                <!-- Proceed Button -->
                <div class="mt-4 mb-4 text-center">
                    <button @click="openBoostModal" :disabled="!hasSelectedPackages"
                        class="rounded-sm w-52 py-1 text-normal font-medium text-white transition-all disabled:cursor-not-allowed disabled:opacity-50"
                        :class="hasSelectedPackages ? 'bgc-light-purple hover:from-purple-700 hover:to-blue-700' : 'bg-gray-400'">
                        Proceed
                    </button>
                </div>

                <!-- Skip Option -->
                <div class="mt-4 text-center">
                    <button @click="skipPackages"
                        class="text-brand-600 hover:text-brand-700 hover:underline dark:text-brand-400 dark:hover:text-brand-300">
                        Skip for now - Continue without package
                    </button>
                </div>
            </div>







            <!-- Attention Popup -->




            <Dialog v-model:open="showAttentionModal">
                <DialogContent class="w-md p-0 bg-white rounded-2xl border-none overflow-visible mt-12">
                    <!-- Floating Icon -->
                    <div
                        class="absolute -top-12 left-1/2 -translate-x-1/2 w-24 h-24  flex items-center justify-center p-1">
                        <svg width="133" height="133" viewBox="0 0 133 133" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="66.5" cy="66.5" r="66.5" fill="#FF7262" />
                            <path
                                d="M33 67C33 57.9826 36.5821 49.3346 42.9584 42.9584C49.3346 36.5821 57.9826 33 67 33C76.0174 33 84.6654 36.5821 91.0416 42.9584C97.4179 49.3346 101 57.9826 101 67C101 76.0174 97.4179 84.6654 91.0416 91.0416C84.6654 97.4179 76.0174 101 67 101C57.9826 101 49.3346 97.4179 42.9584 91.0416C36.5821 84.6654 33 76.0174 33 67ZM67 39.375C59.6734 39.375 52.6469 42.2855 47.4662 47.4662C42.2855 52.6469 39.375 59.6734 39.375 67C39.375 74.3266 42.2855 81.3531 47.4662 86.5338C52.6469 91.7145 59.6734 94.625 67 94.625C74.3266 94.625 81.3531 91.7145 86.5338 86.5338C91.7145 81.3531 94.625 74.3266 94.625 67C94.625 59.6734 91.7145 52.6469 86.5338 47.4662C81.3531 42.2855 74.3266 39.375 67 39.375ZM60.625 65.9375C60.625 65.0921 60.9608 64.2814 61.5586 63.6836C62.1564 63.0858 62.9671 62.75 63.8125 62.75H68.0625C68.9079 62.75 69.7186 63.0858 70.3164 63.6836C70.9142 64.2814 71.25 65.0921 71.25 65.9375V77.625H72.3125C73.1579 77.625 73.9686 77.9608 74.5664 78.5586C75.1642 79.1564 75.5 79.9671 75.5 80.8125C75.5 81.6579 75.1642 82.4686 74.5664 83.0664C73.9686 83.6642 73.1579 84 72.3125 84H63.8125C62.9671 84 62.1564 83.6642 61.5586 83.0664C60.9608 82.4686 60.625 81.6579 60.625 80.8125C60.625 79.9671 60.9608 79.1564 61.5586 78.5586C62.1564 77.9608 62.9671 77.625 63.8125 77.625H64.875V69.125H63.8125C62.9671 69.125 62.1564 68.7892 61.5586 68.1914C60.9608 67.5936 60.625 66.7829 60.625 65.9375ZM67 58.5C65.8728 58.5 64.7918 58.0522 63.9948 57.2552C63.1978 56.4582 62.75 55.3772 62.75 54.25C62.75 53.1228 63.1978 52.0418 63.9948 51.2448C64.7918 50.4478 65.8728 50 67 50C68.1272 50 69.2082 50.4478 70.0052 51.2448C70.8022 52.0418 71.25 53.1228 71.25 54.25C71.25 55.3772 70.8022 56.4582 70.0052 57.2552C69.2082 58.0522 68.1272 58.5 67 58.5Z"
                                fill="white" />
                        </svg>

                    </div>

                    <div class="pt-16 pb-6 px-6 flex flex-col items-center text-center">
                        <h2 class="text-large font-bold text-orange tracking-widest uppercase mb-1">Attention</h2>

                        <p class="text-normal font-medium text-black-dark mb-4 px-4">
                            You have 1 free ad(s) remaining in this area for the next 24 hours.
                        </p>

                        <p class="text-small  text-black-dark mb-5 px-8 leading-relaxed">
                            if you proceed without a Premium Feature, this ad will be deducted from your free daily
                            limit
                        </p>

                        <div class="w-full h-[2px] bgc-gray-light mb-6"></div>

                        <button @click="showAttentionModal = false"
                            class="w-60 py-2 bgc-light-purple hover:bg-[#707DF0] transition-colors rounded-md text-white font-semibold text-normal">
                            OK
                        </button>
                    </div>
                </DialogContent>
            </Dialog>




            <!-- Boost Packages Modal -->
            <Teleport to="body">
                <div v-if="showBoostModal"
                    class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 p-4"
                    @click.self="closeBoostModal">
                    <div class="relative w-full max-w-sm rounded-3xl  bg-white  ">
                        <!-- Modal Header -->
                        <div class="rounded-t-3xl bg-linear-to-r from-[#FF7262] to-[#FFA662] px-6 py-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg width="17" height="17" viewBox="0 0 24 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M24 2.79048L8.47474 18L0 9.69762L2.84841 6.90714L8.47474 12.419L21.1516 0L24 2.79048Z"
                                            fill="white" />
                                    </svg>

                                    <h2 class="text-nsmall font-medium text-white">{{ selectedPackageTitle }} added to
                                        your
                                        cart</h2>
                                </div>
                                <button @click="closeBoostModal" class="text-white hover:text-gray-200">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Modal Content -->
                        <div class="px-6 py-4">
                            <!-- Upgrade Message -->
                            <p class="mb-4 text-xsmall  text-center text-black-dark dark:text-gray-300">
                                Upgrade your {{ selectedPackageTitle }} now and get an extra boost
                            </p>

                            <!-- Boost Package Options -->
                            <div v-if="props.boostPackages && props.boostPackages.length > 0" class="space-y-4">
                                <div v-for="boost in props.boostPackages" :key="boost.id"
                                    class="flex items-start gap-1.5 rounded-sm border p-2.5 transition-all" :class="selectedBoostPackages[boost.id]
                                        ? 'border-orange-500 bg-orange-50 dark:bg-orange-900/20'
                                        : 'border-gray-normal dark:border-gray-700'">
                                    <div class="relative flex items-center">
                                        <input type="checkbox" :id="`boost-${boost.id}`"
                                            :checked="selectedBoostPackages[boost.id]"
                                            @change="toggleBoostPackage(boost.id)" class="sr-only" />
                                        <div @click="toggleBoostPackage(boost.id)"
                                            :class="['custom-check-indicator', { 'active': selectedBoostPackages[boost.id] }]">
                                            <svg v-if="selectedBoostPackages[boost.id]" width="12" height="8"
                                                viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 4.5L4.5 8L11 1" stroke="white" stroke-width="2.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1">
                                        <label :for="`boost-${boost.id}`"
                                            class="flex cursor-pointer items-center justify-between gap-3">
                                            <div class="flex-1">
                                                <div class="flex justify-between gap-2">

                                                    <span
                                                        class="text-small font-medium text-black-light dark:text-white/90">
                                                        {{ boost.title }}
                                                    </span>
                                                    <span
                                                        class="text-small text-right font-semibold text-black-light dark:text-white/90">
                                                        {{ formatPrice(boost.price || 0) }} {{ boost.currency || 'PKR'
                                                        }}
                                                    </span>
                                                </div>
                                                <div v-if="boost.short_description || boost.description"
                                                    class="mt-0.5 text-xs text-black-light dark:text-gray-400">
                                                    {{ boost.short_description || boost.description }}
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="py-8 text-center text-gray-500 dark:text-gray-400">
                                No boost packages available
                                <div class="mt-2 text-xs text-gray-400">
                                    (Found {{ props.boostPackages?.length || 0 }} boost packages)
                                </div>
                            </div>

                            <!-- Total Section -->
                            <div
                                class="mt-2 flex items-center justify-between   border-gray-200 pt-3 dark:border-gray-700">
                                <span class="text-normal font-medium text-black-light dark:text-white/90">Total</span>
                                <span class="text-normal font-medium text-black-dark dark:text-white/90">
                                    {{ formatPrice(modalTotalPrice) }} {{ modalCurrency }}
                                </span>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="px-6">
                            <div class="border-t border-gray-lightest "></div>
                        </div>

                        <!-- Modal Footer -->
                        <div
                            class="rounded-b-3xl  mt-3 pb-5 flex items-center justify-center    py-2 dark:border-gray-700 bg-white ">
                            <button @click="proceedWithPackages"
                                class=" w-52 rounded-sm bgc-light-purple px-6 py-1.5 text-sm font-semibold text-white transition-all hover:from-purple-700 hover:to-blue-700">
                                Proceed
                            </button>
                        </div>
                    </div>
                </div>
            </Teleport>
        </div>
    </WebLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'
import { useRoute } from '@/composables/useRoute'
import AdSummary from '@/components/web/pages/packages/AdSummary.vue'
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';

const { route } = useRoute()

interface Ad {
    id: number
    slug: string
    title: string
    price: number | null
    category?: {
        name: string
    }
    description?: string
    images?: Array<{
        id: number
        image_url?: string
        image_path?: string
        url?: string
        alt_text?: string
    }>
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

interface SimplePackage {
    id: number
    slug: string
    title: string
    selected_option?: PackageOption
}

interface Package {
    id: number
    type: number // 0: Simple, 1: Promotion, 2: Boost
    slug: string
    title: string
    icon?: string
    short_description?: string
    description?: string
    is_ribbon: boolean
    ribbon_color?: string
    status: number
    sort_order: number
    recommended: boolean
    price?: number
    currency?: string
    original_price?: number
    cut_price?: number
    promotion_price?: number
    has_discount?: boolean
    discount_amount?: number
    country?: {
        id: number
        name: string
    }
    options?: PackageOption[]
    simple_packages?: SimplePackage[]
}

interface BoostPackage {
    id: number
    type: number
    slug: string
    title: string
    icon?: string
    short_description?: string
    description?: string
    is_ribbon: boolean
    ribbon_color?: string
    status: number
    sort_order: number
    recommended: boolean
    price?: number
    currency?: string
}

interface Props {
    ad: Ad | null
    packages: Package[]
    boostPackages?: BoostPackage[]
}

const props = withDefaults(defineProps<Props>(), {
    boostPackages: () => [],
})

// Separate packages by type
const promotionPackages = computed(() => {
    return props.packages
        .filter((pkg: Package) => pkg.type === 1)
        .sort((a: Package, b: Package) => {
            const titleA = a.title.toLowerCase();
            const titleB = b.title.toLowerCase();
            if (titleA.includes('plus')) return -1;
            if (titleB.includes('plus')) return 1;
            if (titleA.includes('pro')) return -1;
            if (titleB.includes('pro')) return 1;
            return 0;
        });
})

const simplePackages = computed(() => {
    return props.packages
        .filter((pkg: Package) => pkg.type === 0)
        .sort((a: Package, b: Package) => {
            const titleA = a.title.toLowerCase();
            const titleB = b.title.toLowerCase();
            const getOrder = (title: string) => {
                if (title.includes('top')) return 1;
                if (title.includes('gallery')) return 2;
                if (title.includes('premium')) return 3;
                return 4;
            };
            return getOrder(titleA) - getOrder(titleB);
        });
})

// Track selected options for simple packages
const selectedOptions = ref<Record<number, number>>({})
const selectedPrices = ref<Record<number, number>>({})
const selectedCurrencies = ref<Record<number, string>>({})

// Track promotion package prices (editable)
const promotionPrices = ref<Record<number, number>>({})
const selectedPromotionPackages = ref<Record<number, boolean>>({})

// Boost packages modal
const showBoostModal = ref(false)
const selectedBoostPackages = ref<Record<number, boolean>>({})
const selectedPackageTitle = ref('Package')
const showAttentionModal = ref(false)

// Helper functions for price calculation (must be defined before watch)

onMounted(() => {
    showAttentionModal.value = true;
});
const getOriginalPrice = (pkg: Package): number => {
    // Use original_price or cut_price from backend if available (total of simple packages)
    if (pkg.original_price !== undefined && pkg.original_price !== null) {
        return pkg.original_price
    }

    // Otherwise calculate from simple packages
    if (!pkg.simple_packages || pkg.simple_packages.length === 0) {
        return 0
    }

    let total = 0

    pkg.simple_packages.forEach(sp => {
        if (sp.selected_option) {
            total += sp.selected_option.price
        }
    })

    return total
}

const getPromotionPrice = (pkg: Package): number => {
    // Return the actual promotion price (discounted price set by admin)
    return pkg.price ?? pkg.promotion_price ?? getOriginalPrice(pkg)
}




// Initialize promotion prices from backend data
watch(() => props.packages, () => {
    promotionPackages.value.filter((pkg: Package) => pkg.type === 1).forEach((pkg: Package) => {
        // Use promotion_price or price from backend
        promotionPrices.value[pkg.id] = getPromotionPrice(pkg)
    })
}, { immediate: true })

// Calculate total price
const totalPrice = computed(() => {
    let total = 0

    // Add selected simple package option prices
    // Iterate through all simple packages and check if they have a selected option
    simplePackages.value.forEach((pkg: Package) => {
        const optionId = selectedOptions.value[pkg.id]
        // Check if optionId exists (including 0, which is a valid ID)
        if (optionId !== undefined && optionId !== null && pkg.options && Array.isArray(pkg.options)) {
            const option = pkg.options.find((o: PackageOption) => o.id === optionId)
            if (option && option.price !== undefined && option.price !== null) {
                const price = typeof option.price === 'number' ? option.price : parseFloat(String(option.price))
                if (!isNaN(price) && isFinite(price)) {
                    total += price
                }
            }
        }
    })

    // Add selected promotion package prices
    promotionPackages.value.forEach((pkg: Package) => {
        if (selectedPromotionPackages.value[pkg.id] === true) {
            const promotionPrice = getPromotionPrice(pkg)
            const price = typeof promotionPrice === 'number' ? promotionPrice : parseFloat(String(promotionPrice))
            if (!isNaN(price) && isFinite(price)) {
                total += price
            }
        }
    })

    return Math.round(total * 100) / 100 // Round to 2 decimal places
})

// Check if any packages are selected
const hasSelectedPackages = computed(() => {
    // Check if any simple package option is selected
    const hasSimplePackage = simplePackages.value.some((pkg: Package) => {
        return selectedOptions.value[pkg.id] !== undefined && selectedOptions.value[pkg.id] !== null
    })

    // Check if any promotion package is selected
    const hasPromotionPackage = promotionPackages.value.some((pkg: Package) => {
        return selectedPromotionPackages.value[pkg.id] === true
    })

    return hasSimplePackage || hasPromotionPackage
})

// Get selected package title for modal
const getSelectedPackageTitle = (): string => {
    // Check promotion packages first
    const selectedPromo = promotionPackages.value.find((pkg: Package) => selectedPromotionPackages.value[pkg.id] === true)
    if (selectedPromo) {
        return selectedPromo.title
    }

    // Check simple packages
    const selectedSimple = simplePackages.value.find((pkg: Package) => {
        return selectedOptions.value[pkg.id] !== undefined && selectedOptions.value[pkg.id] !== null
    })
    if (selectedSimple) {
        const optionId = selectedOptions.value[selectedSimple.id]
        const option = selectedSimple.options?.find((o: PackageOption) => o.id === optionId)
        return option ? `${selectedSimple.title} - ${option.formatted_duration}` : selectedSimple.title
    }

    return 'Package'
}

// Modal total price (includes boost packages)
const modalTotalPrice = computed(() => {
    let total = totalPrice.value

    // Add selected boost packages
    if (props.boostPackages) {
        props.boostPackages.forEach(boost => {
            if (selectedBoostPackages.value[boost.id] === true && boost.price) {
                total += boost.price
            }
        })
    }

    return Math.round(total * 100) / 100
})

// Modal currency
const modalCurrency = computed(() => {
    // Get currency from boost packages if selected, otherwise use selected currency
    if (props.boostPackages) {
        const selectedBoost = props.boostPackages.find(boost => selectedBoostPackages.value[boost.id] === true)
        if (selectedBoost && selectedBoost.currency) {
            return selectedBoost.currency
        }
    }
    return selectedCurrency.value || 'PKR'
})

const selectedCurrency = computed(() => {
    // Get currency from selected simple package options first
    const simplePackageCurrencies: string[] = []
    simplePackages.value.forEach((pkg: Package) => {
        const optionId = selectedOptions.value[pkg.id]
        if (optionId && pkg.options) {
            const option = pkg.options.find((o: PackageOption) => o.id === optionId)
            if (option && option.currency) {
                simplePackageCurrencies.push(option.currency)
            }
        }
    })

    // Get currency from selected promotion packages
    const promotionPackageCurrencies: string[] = []
    promotionPackages.value.forEach((pkg: Package) => {
        if (selectedPromotionPackages.value[pkg.id] && pkg.currency) {
            promotionPackageCurrencies.push(pkg.currency)
        }
    })

    // Combine all currencies and get the first one (or default to PKR)
    const allCurrencies = [...simplePackageCurrencies, ...promotionPackageCurrencies]
    return allCurrencies.length > 0 ? allCurrencies[0] : 'PKR'
})

const formatPrice = (price: number | string) => {
    return Number(price).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })
}

const handleOptionChange = (packageId: number, optionId: number) => {
    const pkg = simplePackages.value.find((p: Package) => p.id === packageId)
    if (!pkg || !pkg.options) {
        return
    }

    const option = pkg.options.find(o => o.id === optionId)
    if (!option) {
        return
    }

    // Update selected option (radio buttons always have one selected, so we just update)
    selectedOptions.value[packageId] = optionId
    selectedPrices.value[packageId] = option.price
    selectedCurrencies.value[packageId] = option.currency

    // Open boost modal after selection
    selectedPackageTitle.value = `${pkg.title} - ${option.formatted_duration}`
}



const selectPackage = (pkg: Package) => {
    // Toggle selection
    selectedPromotionPackages.value[pkg.id] = !selectedPromotionPackages.value[pkg.id]

    // Initialize price if not set
    if (!promotionPrices.value[pkg.id]) {
        promotionPrices.value[pkg.id] = getPromotionPrice(pkg)
    }

    // Open boost modal if package is selected
    if (selectedPromotionPackages.value[pkg.id]) {
        selectedPackageTitle.value = pkg.title
        showBoostModal.value = true
    }
}

const openBoostModal = () => {
    if (!hasSelectedPackages.value) {
        return
    }
    selectedPackageTitle.value = getSelectedPackageTitle()
    showBoostModal.value = true
}

const closeBoostModal = () => {
    showBoostModal.value = false
}

const toggleBoostPackage = (boostId: number) => {
    selectedBoostPackages.value[boostId] = !selectedBoostPackages.value[boostId]
}

const proceedWithPackages = () => {
    // TODO: Implement final package selection logic
    // This will involve:
    // 1. Creating ad_package relationships for selected packages
    // 2. Processing payment (if not free)
    // 3. Redirecting to success page or ad details

    console.log('Selected packages:', {
        simple: selectedOptions.value,
        promotion: selectedPromotionPackages.value,
        boost: selectedBoostPackages.value,
        total: modalTotalPrice.value,
    })

    // For now, just close modal and redirect
    closeBoostModal()
    skipPackages()
}

const skipPackages = () => {
    // Redirect to ad details if ad exists
    if (props.ad && props.ad.slug) {
        router.visit(route('ad.details', { slug: props.ad.slug }))
    } else {
        router.visit(route('home'))
    }
}

// Helper functions for styling
const getPackageHeaderStyle = (pkg: Package) => {
    const title = pkg.title.toLowerCase();
    if (title.includes('plus')) {
        return { background: 'linear-gradient(135deg, #FF7262 0%, #FFA662 100%)' };
    } else if (title.includes('pro')) {
        return { background: 'linear-gradient(135deg, #22829F 0%, #47AECD 100%)' };
    }
    return { backgroundColor: pkg.ribbon_color || (pkg.id % 2 === 0 ? '#14b8a6' : '#f97316') };
}

const getPackageContentStyle = (pkg: Package) => {
    const title = pkg.title.toLowerCase();
    if (title.includes('plus')) {
        return { background: 'linear-gradient(135deg, rgba(255, 114, 98, 0.12) 0%, rgba(255, 166, 98, 0.12) 100%)' };
    } else if (title.includes('pro')) {
        return { background: 'linear-gradient(135deg, rgba(34, 130, 159, 0.12) 0%, rgba(71, 174, 205, 0.12) 100%)' };
    }
    return { backgroundColor: '#f9fafb' };
}

const darkenColor = (color: string): string => {
    // Simple darkening function - convert hex to RGB, darken, convert back
    const hex = color.replace('#', '')
    const r = parseInt(hex.substr(0, 2), 16)
    const g = parseInt(hex.substr(2, 2), 16)
    const b = parseInt(hex.substr(4, 2), 16)

    const darkenedR = Math.max(0, r - 30)
    const darkenedG = Math.max(0, g - 30)
    const darkenedB = Math.max(0, b - 30)

    return `#${darkenedR.toString(16).padStart(2, '0')}${darkenedG.toString(16).padStart(2, '0')}${darkenedB.toString(16).padStart(2, '0')}`
}

const getPackageButtonStyle = (pkg: Package) => {
    const title = pkg.title.toLowerCase();
    if (title.includes('plus')) {
        return { background: 'linear-gradient(135deg, #FF7262 0%, #FFA662 100%)' };
    } else if (title.includes('pro')) {
        return { background: 'linear-gradient(135deg, #22829F 0%, #47AECD 100%)' };
    }
    return {
        background: `linear-gradient(135deg, ${pkg.ribbon_color || (pkg.id % 2 === 0 ? '#14b8a6' : '#f97316')} 0%, ${darkenColor(pkg.ribbon_color || (pkg.id % 2 === 0 ? '#0d9488' : '#ea580c'))} 100%)`
    };
}

const getSimplePackageGradient = (title: string) => {
    const t = title.toLowerCase();
    if (t.includes('top')) return 'linear-gradient(180deg, #FF7262 0%, #D9D9D9 100%)';
    if (t.includes('gallery')) return 'linear-gradient(180deg, #22829F 0%, #D9D9D9 100%)';
    if (t.includes('premium')) return 'linear-gradient(180deg, #7C83FD 0%, #D9D9D9 100%)';
    return '#e5e7eb';
}

const getSimplePackageIconForTitle = (title: string) => {
    const t = title.toLowerCase();
    if (t.includes('top')) {
        return `<svg width="100%" height="100%" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="18" cy="18" r="18" fill="url(#paint0_linear_1159_875)"/>
<path d="M18.4862 15.0931C17.5528 15.0931 16.7536 15.4256 16.0889 16.0905C15.4241 16.7554 15.0917 17.5548 15.0917 18.4885C15.0917 19.1251 15.251 19.7123 15.5695 20.2499C15.888 20.7875 16.3299 21.2048 16.8951 21.5019C17.1214 21.6151 17.2806 21.7812 17.3728 22.0002C17.4651 22.2192 17.4614 22.4422 17.3618 22.6691C17.2628 22.8672 17.1143 23.0157 16.9163 23.1147C16.7183 23.2138 16.5203 23.2138 16.3223 23.1147C15.4312 22.6903 14.7206 22.0608 14.1905 21.226C13.6604 20.3913 13.3951 19.4788 13.3945 18.4885C13.3945 17.0738 13.8895 15.8712 14.8796 14.8809C15.8697 13.8906 17.0719 13.3954 18.4862 13.3954C19.4905 13.3954 20.4135 13.6608 21.2553 14.1916C22.0971 14.7224 22.7229 15.4474 23.1325 16.3664C23.2173 16.5644 23.2139 16.7625 23.1223 16.9606C23.0306 17.1586 22.8855 17.3001 22.6869 17.385C22.4606 17.484 22.2343 17.484 22.008 17.385C21.7817 17.286 21.612 17.1233 21.4989 16.8969C21.2018 16.331 20.7846 15.889 20.2471 15.571C19.7097 15.253 19.1227 15.0937 18.4862 15.0931ZM18.4862 11.6977C16.591 11.6977 14.9857 12.3556 13.6703 13.6713C12.3549 14.987 11.6973 16.5927 11.6973 18.4885C11.6973 20.2711 12.2842 21.799 13.4581 23.0723C14.6321 24.3456 16.103 25.0671 17.871 25.2369C18.1114 25.2652 18.3199 25.3713 18.4964 25.5552C18.6729 25.7391 18.7544 25.9513 18.7408 26.1918C18.7273 26.4323 18.6387 26.6304 18.4752 26.786C18.3117 26.9416 18.1103 27.0124 17.871 26.9982C16.7678 26.9275 15.7387 26.6516 14.7837 26.1706C13.8287 25.6896 12.9942 25.0634 12.2803 24.2921C11.5663 23.5208 11.0076 22.6366 10.6042 21.6394C10.2008 20.6423 9.99944 19.592 10 18.4885C10 17.3143 10.2229 16.2108 10.6687 15.178C11.1145 14.1452 11.719 13.2469 12.4822 12.4829C13.2454 11.7189 14.1436 11.1143 15.1766 10.6689C16.2097 10.2235 17.3129 10.0006 18.4862 10C20.7068 10 22.6411 10.7569 24.2891 12.2707C25.9372 13.7845 26.8387 15.6519 26.9937 17.8731C27.022 18.0994 26.955 18.2941 26.7926 18.4571C26.6302 18.6201 26.4285 18.7084 26.1875 18.7219C25.9465 18.7355 25.731 18.6577 25.5409 18.4885C25.3508 18.3193 25.241 18.1142 25.2116 17.8731C24.9994 16.1754 24.2606 14.7219 22.995 13.5125C21.7294 12.3032 20.2265 11.6983 18.4862 11.6977ZM24.8934 26.5526L22.0929 23.7726L21.4564 25.7037C21.3857 25.9018 21.2513 25.9974 21.0533 25.9906C20.8553 25.9839 20.721 25.8811 20.6502 25.6825L18.7196 19.2525C18.663 19.0968 18.6984 18.9554 18.8257 18.828C18.953 18.7007 19.0944 18.6653 19.25 18.7219L25.6783 20.6531C25.8764 20.7238 25.979 20.8582 25.9864 21.0563C25.9937 21.2543 25.8981 21.3887 25.6996 21.4595L23.7689 22.0961L26.5694 24.8973C26.8098 25.1378 26.9301 25.4137 26.9301 25.725C26.9301 26.0362 26.8098 26.3121 26.5694 26.5526C26.3289 26.7931 26.0498 26.9133 25.7318 26.9133C25.4138 26.9133 25.1344 26.7931 24.8934 26.5526Z" fill="white"/>
<defs>
<linearGradient id="paint0_linear_1159_875" x1="0" y1="18" x2="36" y2="18" gradientUnits="userSpaceOnUse">
<stop stop-color="#FF7262"/>
<stop offset="1" stop-color="#FFA662"/>
</linearGradient>
</defs>
</svg>
`;
    }
    if (t.includes('gallery')) {
        return `<svg width="100%" height="100%" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="18" cy="18" r="18" fill="url(#paint0_linear_1159_873)"/>
<path d="M18.5844 25.3772H23.6519C23.5463 25.7692 23.3653 26.0858 23.1089 26.327C22.8525 26.5682 22.5207 26.719 22.1135 26.7793L12.2501 27.9778C11.7524 28.0532 11.3036 27.9365 10.9036 27.6278C10.5036 27.319 10.2738 26.9156 10.2141 26.4175L9.01508 16.5353C8.95475 16.0378 9.07541 15.5931 9.37704 15.2011C9.67868 14.8092 10.0783 14.583 10.576 14.5227L11.6167 14.387V16.1961L10.8023 16.3092L12.0239 26.1913L18.5844 25.3772ZM15.2363 23.5682C14.7386 23.5682 14.3127 23.3912 13.9586 23.0372C13.6044 22.6832 13.4271 22.2572 13.4265 21.7591V11.8091C13.4265 11.3116 13.6038 10.8859 13.9586 10.5319C14.3133 10.1779 14.7392 10.0006 15.2363 10H25.1902C25.6879 10 26.1141 10.1773 26.4688 10.5319C26.8235 10.8865 27.0006 11.3122 27 11.8091V21.7591C27 22.2566 26.8229 22.6826 26.4688 23.0372C26.1147 23.3918 25.6885 23.5688 25.1902 23.5682H15.2363ZM15.2363 21.7591H25.1902V11.8091H15.2363V21.7591ZM20.2359 20.8545C21.2614 20.8545 22.1325 20.5002 22.8492 19.7917C23.5659 19.0831 23.9616 18.2314 24.0364 17.2364C23.0109 17.2364 22.1325 17.5906 21.4014 18.2992C20.6702 19.0078 20.2817 19.8595 20.2359 20.8545ZM20.2359 20.8545C20.1906 19.8595 19.8024 19.0078 19.0713 18.2992C18.3401 17.5906 17.4614 17.2364 16.4353 17.2364C16.5107 18.2314 16.9067 19.0831 17.6234 19.7917C18.3401 20.5002 19.2109 20.8545 20.2359 20.8545ZM20.2359 18.1409C20.4922 18.1409 20.7073 18.0541 20.8811 17.8804C21.0548 17.7067 21.1414 17.492 21.1408 17.2364V17.0102L21.367 17.1007C21.5932 17.1911 21.8234 17.2137 22.0574 17.1685C22.2915 17.1233 22.4686 16.9951 22.5886 16.7841C22.7243 16.5579 22.7696 16.3167 22.7243 16.0604C22.6791 15.8042 22.5283 15.6232 22.2719 15.5177L22.0457 15.4273L22.2719 15.3368C22.5283 15.2313 22.6755 15.0465 22.7135 14.7823C22.7515 14.5182 22.7099 14.2809 22.5886 14.0704C22.4529 13.8443 22.2719 13.7126 22.0457 13.6752C21.8194 13.6378 21.5932 13.664 21.367 13.7539L21.1408 13.8443V13.6182C21.1408 13.3619 21.0539 13.1472 20.8802 12.9741C20.7064 12.8011 20.4919 12.7142 20.2368 12.7136C19.9816 12.713 19.7668 12.7999 19.5925 12.9741C19.4181 13.1484 19.3313 13.3631 19.3319 13.6182V13.8443L19.1056 13.7539C18.8794 13.6634 18.6532 13.6369 18.427 13.6743C18.2007 13.7116 18.0198 13.8437 17.884 14.0704C17.7634 14.2815 17.722 14.5191 17.76 14.7832C17.7981 15.0474 17.945 15.2319 18.2007 15.3368L18.427 15.4273L18.2007 15.5177C17.9443 15.6232 17.7935 15.8042 17.7483 16.0604C17.703 16.3167 17.7483 16.5579 17.884 16.7841C18.0047 16.9951 18.182 17.1233 18.4161 17.1685C18.6502 17.2137 18.88 17.1911 19.1056 17.1007L19.3319 17.0102V17.2364C19.3319 17.4926 19.4187 17.7076 19.5925 17.8813C19.7662 18.055 19.981 18.1415 20.2368 18.1409M20.2368 16.3318C19.9804 16.3318 19.7656 16.245 19.5925 16.0713C19.4193 15.8976 19.3322 15.6829 19.331 15.4273C19.3298 15.1716 19.4166 14.9569 19.5916 14.7832C19.7665 14.6096 19.9813 14.5227 20.2359 14.5227C20.4904 14.5227 20.7055 14.6096 20.8811 14.7832C21.0566 14.9569 21.1432 15.1716 21.1408 15.4273C21.1383 15.6829 21.0515 15.8979 20.8802 16.0722C20.7088 16.2465 20.4941 16.333 20.2359 16.3318" fill="white"/>
<defs>
<linearGradient id="paint0_linear_1159_873" x1="0" y1="18" x2="36" y2="18" gradientUnits="userSpaceOnUse">
<stop stop-color="#22829F"/>
<stop offset="1" stop-color="#47AECD"/>
</linearGradient>
</defs>
</svg>
`;
    }
    if (t.includes('premium')) {
        return `<svg width="100%" height="100%" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<circle cx="18" cy="18" r="18" fill="url(#paint0_linear_1159_874)"/>
<path fill-rule="evenodd" clip-rule="evenodd" d="M14.5636 11H13.9658C12.4936 11 11.757 11 11.2159 11.3956C10.6739 11.7921 10.4722 12.4772 10.0679 13.8474L9.46001 15.9076H13.6132L14.5636 11ZM9.00101 17.7961L9.00912 17.8452C9.05978 18.0807 9.22392 18.277 9.55322 18.6657L15.3742 25.559L13.6386 17.8707H9.38807C9.25491 17.8707 9.12405 17.8454 9.00101 17.7961ZM20.6258 25.559L26.4468 18.6657C26.7761 18.276 26.9402 18.0817 26.9909 17.8452L27 17.7961C26.8773 17.8453 26.7458 17.8706 26.6129 17.8707H22.3625L20.6258 25.559ZM26.54 15.9076L25.9321 13.8474C25.5288 12.4772 25.3261 11.7921 24.7851 11.3956C24.242 11 23.5074 11 22.0362 11H21.4384L22.3878 15.9076H26.54ZM19.3765 11H16.6245L15.6751 15.9076H20.3259L19.3765 11ZM18.0005 28L15.7126 17.8707H20.2884L18.0005 28Z" fill="white"/>
<defs>
<linearGradient id="paint0_linear_1159_874" x1="0" y1="18" x2="36" y2="18" gradientUnits="userSpaceOnUse">
<stop stop-color="#7B7BFF"/>
<stop offset="1" stop-color="#B1B1FF"/>
</linearGradient>
</defs>
</svg>
`;
    }
    return '';
}

const formatPackageTitle = (title: string) => {
    return title.replace(/FREE/g, '<strong>FREE</strong>');
}
</script>
