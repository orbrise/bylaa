<template>
    <WebLayout :show-navbar="false" :show-search="false" main-class="bg-white" :box="false">
        <!-- Page Header with Gradient Background -->
        <div class="bg-linear-to-r from-[#0ACF831A] to-[#A259FF1A] py-2">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class=" text-normal xxl:text-large font-medium text-black-light ">Upgrade your ad and get up to 10x more views
                </h1>
                <Link :href="route('')" class="text-xsmall xxl:text-small text-gray-normal transition-colors inline-block">
                Receive additional Premium Features <span class="bgc-green font-medium text-white px-0.5">FREE</span>
                with our
                special
                package deals
                </Link>
            </div>
        </div>
        <div class="container pageboxpd mx-auto   ">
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
                                <h3 class="text-large xxl:text-xlarge font-semibold">{{ pkg.title }}</h3>

                                <!-- Best Seller Badge (Plus Package Only) -->
                                <div v-if="pkg.title.toLowerCase().includes('plus')"
                                    class="flex items-center pl-3 pr-4 py-1.5"
                                    style="background: linear-gradient(90deg, #E31D47 0%, #FF5A5A 100%); clip-path: polygon(0% 0%, 100% 0%, 88% 50%, 100% 100%, 0% 100%);">
                                    <span class=" text-[10px]  font-bold uppercase tracking-wider">Best Seller</span>
                                </div>
                            </div>

                            <!-- Package Content -->
                            <div class="relative flex-1 flex flex-col px-4 py-5" :style="getPackageContentStyle(pkg)">
                                <!-- Price Display (Top Right) - Package currency and default currency -->
                                <div class="absolute top-4 right-4 text-right">
                                    <div class="text-large xxl:text-xlarge font-semibold text-black-light dark:text-white/90">
                                        {{ pkg.currency || props.defaultCurrency || 'AED' }} {{ formatPrice(pkg.price ?? pkg.promotion_price ?? 0) }}
                                    </div>
                                    <div v-if="pkg.price_in_default_currency != null && (pkg.currency || '') !== (props.defaultCurrency || '')"
                                        class="text-xsmall xxl:text-small text-gray-600 dark:text-gray-400 mt-0.5">
                                        {{ props.defaultCurrency || 'PKR' }} {{ formatPrice(pkg.price_in_default_currency) }}
                                    </div>
                                    <div v-if="(pkg.original_price ?? pkg.cut_price ?? 0) > 0 && (pkg.original_price ?? pkg.cut_price ?? 0) > (pkg.price ?? pkg.promotion_price ?? 0)"
                                        class="text-xsmall xxl:text-small text-[#FF7262] line-through opacity-80 mt-0.5">
                                        {{ pkg.currency || props.defaultCurrency || 'AED' }} {{ formatPrice(pkg.original_price ?? pkg.cut_price ?? 0) }}
                                    </div>
                                </div>

                                <!-- Included Simple Packages -->
                                <div v-if="pkg.simple_packages && pkg.simple_packages.length > 0" class="space-y-4">
                                    <div v-for="sp in pkg.simple_packages" :key="sp.id" class="flex items-center gap-2">
                                        <!-- Icon Container -->
                                        <div class="flex h-7 w-7 shrink-0 items-center justify-center text-white rounded-full overflow-hidden"
                                            :style="{ background: getSimplePackageIconBackground(sp) }">

                                            <span v-if="isValidSvgIcon(sp.icon)" v-html="processSvgIcon(sp.icon)"
                                                class="flex items-center justify-center w-4 h-4 [&>svg]:w-4 [&>svg]:h-4 [&>svg]:block [&>svg]:m-auto"></span>
                                            <span v-else
                                                class="text-small xxl:text-nsmall font-semibold flex items-center justify-center">{{
                                                    sp.title.charAt(0).toUpperCase() }}</span>
                                        </div>

                                        <!-- Package Details -->
                                        <div class="flex-1 pr-24">
                                            <div class="text-small  text-black-light dark:text-white/90 leading-tight"
                                                v-html="formatPackageTitle(sp.selected_option ? `${sp.selected_option.formatted_duration} ${sp.title}` : sp.title)">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mobile-only Select Button (new line, right-aligned at bottom) -->
                                <button @click="selectPackage(pkg)"
                                    class="mt-4 self-end rounded-sm px-3 py-1.5 text-medium font-semibold text-black-light bg-transparent border transition-all hover:bg-gray-50 flex md:hidden items-center justify-center gap-2"
                                    :style="{ borderColor: pkg.ribbon_color || '#d1d5db' }"
                                    :disabled="loadingPackageId === pkg.id" :class="{
                                        'ring-2 ring-brand-500 ring-offset-2': selectedPromotionPackages[pkg.id],
                                        'cursor-not-allowed opacity-80': loadingPackageId === pkg.id
                                    }">
                                    <div v-if="loadingPackageId === pkg.id">
                                        <ButtonLoader color="#333" style="transform: scale(0.5);" />
                                    </div>
                                    <span v-else>{{ selectedPromotionPackages[pkg.id] ? 'Selected' : 'Buy Now' }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Select Button - Separate from card (desktop only) -->
                        <button @click="selectPackage(pkg)"
                            class="mt-6 w-full rounded-xs py-1.5 text-large xxl:text-xlarge text-center font-semibold text-white transition-all hover:opacity-90 relative overflow-hidden hidden md:flex items-center justify-center min-h-[40px] gap-2"
                            :disabled="loadingPackageId === pkg.id" :class="{
                                'ring-2 ring-brand-500 ring-offset-2': selectedPromotionPackages[pkg.id],
                                'cursor-not-allowed opacity-80': loadingPackageId === pkg.id
                            }" :style="getPackageButtonStyle(pkg)">

                            <!-- Show Loader ONLY when loading (which implies unselected) -->
                            <div v-if="loadingPackageId === pkg.id">
                                <ButtonLoader color="#fff" style="transform: scale(0.6);" />
                            </div>

                            <!-- Text -->
                            <span>
                                {{ selectedPromotionPackages[pkg.id] ? 'Selected' : pkg.title }}
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Simple Packages (2 in 1 row) -->
                <div v-if="simplePackages.length > 0" class=" grid gap-4 md:grid-cols-3">
                    <div v-for="pkg in simplePackages" :key="pkg.id"
                        class="relative rounded-lg border border-gray-normal p-0 transition-all md:border-0 md:p-[1.5px]"
                        :style="!isMobile ? { background: getSimplePackageGradient(pkg) } : {}">
                        <div class="h-full rounded-[7px] bg-white dark:bg-white/3">
                            <!-- Mobile: Collapsed Header (Icon, Title, Arrow) -->
                            <button
                                @click="toggleCard(pkg.id)"
                                class="md:hidden w-full flex items-center justify-between px-3 py-2"
                            >
                                <div class="flex items-center gap-2 flex-1">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center text-white rounded-full overflow-hidden"
                                    :style="{ background: getSimplePackageIconBackground(pkg) }">
                                        <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                            class="flex items-center justify-center w-5 h-5 [&>svg]:w-5 [&>svg]:h-5 [&>svg]:block [&>svg]:m-auto"></span>
                                        <span v-else class="text-sm font-semibold flex items-center justify-center">{{
                                            pkg.title.charAt(0).toUpperCase() }}</span>
                                    </div>
                                    <h3 class="text-normal font-medium text-black-light dark:text-white/90">
                                        {{ pkg.title }}
                                    </h3>
                                </div>
                                <svg
                                    class="w-5 h-5 text-gray-500 transition-transform shrink-0"
                                    :class="{ 'rotate-180': expandedCards[pkg.id] }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Desktop: Always visible header -->
                            <div class="hidden md:block px-4 pt-4 pb-0">
                                <div class="mb-3 flex items-center gap-2">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center text-white rounded-full overflow-hidden"
                                        :style="{ background: getSimplePackageIconBackground(pkg) }">
                                    <span v-if="isValidSvgIcon(pkg.icon)" v-html="processSvgIcon(pkg.icon)"
                                        class="flex items-center justify-center w-5 h-5 [&>svg]:w-5 [&>svg]:h-5 [&>svg]:block [&>svg]:m-auto"></span>
                                    <span v-else class="text-sm font-semibold flex items-center justify-center">{{
                                        pkg.title.charAt(0).toUpperCase() }}</span>
                                </div>
                                <h3 class="text-normal xxl:text-large font-medium text-black-light dark:text-white/90">
                                    {{ pkg.title }}
                                </h3>
                                </div>
                            </div>

                            <!-- Content (Collapsible on mobile, always visible on desktop) -->
                            <Transition
                                enter-active-class="transition-all duration-200 ease-out"
                                enter-from-class="opacity-0 max-h-0"
                                enter-to-class="opacity-100 max-h-[1000px]"
                                leave-active-class="transition-all duration-200 ease-in"
                                leave-from-class="opacity-100 max-h-[1000px]"
                                leave-to-class="opacity-0 max-h-0"
                            >
                                <div
                                    v-show="expandedCards[pkg.id] || !isMobile"
                                    class="px-4 pb-6 overflow-hidden"
                                >
                            <!-- Description -->
                            <p v-if="pkg.short_description" class="mb-3 text-small text-gray-normal dark:text-gray-400">
                                {{ pkg.short_description }}
                            </p>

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
                                    <span class="text-xsmall xxl:text-small font-medium text-black-light dark:text-white/90">
                                        {{ option.formatted_price }}
                                    </span>
                                </label>
                            </div>
                            <div v-else class="text-sm text-gray-500 dark:text-gray-400">
                                No options available
                            </div>
                                </div>
                            </Transition>
                        </div>
                    </div>
                </div>

                <!-- Total Section -->
                <div class=" flex items-center justify-between  px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
                    <span class="text-normal  font-medium text-black-light dark:text-white/90">Total</span>
                    <span class="text-large xxl:text-xlarge font-medium text-black-light dark:text-white/90">
                        {{ formatPrice(totalPrice) }} {{ props.defaultCurrency || 'PKR' }}
                    </span>
                </div>

                <!-- Divider -->
                <div class="px-4">
                    <div class="border-t border-gray-100 dark:border-white/5"></div>
                </div>

                <!-- Proceed Button -->
                <div class="mt-4  mb-20 md:mb-4 text-center">
                    <button @click="openBoostModal" :disabled="!hasSelectedPackages || isProceedLoading"
                        class="rounded-sm w-52 py-1.5 text-normal font-medium text-white transition-all disabled:cursor-not-allowed flex items-center justify-center gap-2 mx-auto"
                        :class="[
                            hasSelectedPackages ? 'bgc-light-purple hover:bg-[#707DF0]' : 'bg-gray-400',
                            { 'opacity-80': isProceedLoading }
                        ]">
                        <ButtonLoader v-if="isProceedLoading" color="#fff" style="transform: scale(0.6);" />
                        <span>Proceed</span>
                    </button>
                </div>

                <!-- Skip Option -->
                <div class="mt-8 mb-3 text-center">
                    <button @click="skipPackages"
                        class="text-brand-600 hover:text-brand-700 hover:underline dark:text-brand-400 dark:hover:text-brand-300">
                        Skip for now - Continue without package
                    </button>
                </div>
            </div>







            <!-- Attention Popup -->




            <Dialog v-if="!isMobile" v-model:open="showAttentionModal">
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




            <!-- Boost Packages Modal (Desktop/Tablet) -->
            <BoostPackagesModal :open="showBoostModal" :selected-package-title="selectedPackageTitle"
                :boost-packages="props.boostPackages" :selected-boost-packages="selectedBoostPackages"
                :total-price="modalTotalPrice" :default-currency="props.defaultCurrency"
                :validation-errors="validationErrors" :loading="isModalLoading" @close="closeBoostModal"
                @toggle-boost="toggleBoostPackage" @proceed="proceedWithPackages" />

            <!-- Boost Packages (Mobile) -->
            <BoostPackages :open="showBoostModal" :selected-package-title="selectedPackageTitle"
                :boost-packages="props.boostPackages" :selected-boost-packages="selectedBoostPackages"
                :total-price="modalTotalPrice" :default-currency="props.defaultCurrency"
                :validation-errors="validationErrors" :loading="isModalLoading" @close="closeBoostModal"
                @back="closeBoostModal" @toggle-boost="toggleBoostPackage" @proceed="proceedWithPackages" />
        </div>
    </WebLayout>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { router } from '@inertiajs/vue3'
import WebLayout from '@/layouts/WebLayout.vue'
import { useRoute } from '@/composables/useRoute'
import { useSweetAlert } from '@/composables/useSweetAlert'
import AdSummary from '@/components/web/pages/packages/AdSummary.vue'
import BoostPackagesModal from '@/components/web/pages/packages/BoostPackagesModal.vue'
import BoostPackages from '@/components/web/pages/postad/BoostPackages.vue'
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import ButtonLoader from '@/components/web/general/ButtonLoader.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute()
const { success, error, toast } = useSweetAlert()
const { isMobile } = useDeviceDetection();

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
    ribbon_color?: string
    icon?: string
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
    price_in_default_currency?: number | null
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
    defaultCurrency?: string
    selectedPackageSlug?: string | null
}

const props = withDefaults(defineProps<Props>(), {
    boostPackages: () => [],
    selectedPackageSlug: null,
})

// Separate packages by type
const promotionPackages = computed(() => {
    return props.packages.filter((pkg: Package) => pkg.type === 1);
})

const simplePackages = computed(() => {
    return props.packages.filter((pkg: Package) => pkg.type === 0);
})

// Track selected options for simple packages
const selectedOptions = ref<Record<number, number>>({})
const selectedPrices = ref<Record<number, number>>({})
const selectedCurrencies = ref<Record<number, string>>({})

// Track promotion package prices (editable)
const promotionPrices = ref<Record<number, number>>({})
const selectedPromotionPackages = ref<Record<number, boolean>>({})

// Boost packages modal
const isProceedLoading = ref(false)
const isModalLoading = ref(false)
const showBoostModal = ref(false)
const selectedBoostPackages = ref<Record<number, boolean>>({})
const selectedPackageTitle = ref('Package')
const showAttentionModal = ref(false)
const validationErrors = ref<string[]>([])
const loadingPackageId = ref<number | null>(null);

// Track expanded cards on mobile
const expandedCards = ref<Record<number, boolean>>({});

// Toggle card expansion on mobile
const toggleCard = (pkgId: number) => {
    expandedCards.value[pkgId] = !expandedCards.value[pkgId];
};

// Helper functions for price calculation (must be defined before watch)

onMounted(() => {
    showAttentionModal.value = true;
});

// Pre-select simple package when opened with ?package=slug (e.g. from My Ads PremiumFeatures)
watch(
    () => [props.packages, props.selectedPackageSlug] as const,
    ([packages, slug]) => {
        if (!slug || !packages?.length) return
        const simple = packages.filter((p: Package) => p.type === 0)
        const pkg = simple.find((p: Package) => p.slug === slug)
        if (pkg?.options?.length) {
            selectedOptions.value[pkg.id] = pkg.options[0].id
            selectedPrices.value[pkg.id] = pkg.options[0].price
            selectedCurrencies.value[pkg.id] = pkg.options[0].currency
        }
    },
    { immediate: true }
)

// Initialize promotion prices from backend data
watch(() => props.packages, () => {
    promotionPackages.value.filter((pkg: Package) => pkg.type === 1).forEach((pkg: Package) => {
        // Use promotion_price or price from backend
        promotionPrices.value[pkg.id] = pkg.price ?? pkg.promotion_price ?? 0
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
            const promotionPrice = pkg.price ?? pkg.promotion_price ?? 0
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
    let total = typeof totalPrice.value === 'number' ? totalPrice.value : parseFloat(String(totalPrice.value)) || 0

    // Add selected boost packages
    if (props.boostPackages) {
        props.boostPackages.forEach(boost => {
            if (selectedBoostPackages.value[boost.id] === true && boost.price) {
                const boostPrice = typeof boost.price === 'number' ? boost.price : parseFloat(String(boost.price)) || 0
                total += boostPrice
            }
        })
    }

    return Math.round(total * 100) / 100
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
    // If already loading this package, do nothing
    if (loadingPackageId.value === pkg.id) return;

    // If ALREADY SELECTED, just toggle off immediately (no loading)
    if (selectedPromotionPackages.value[pkg.id]) {
        selectedPromotionPackages.value[pkg.id] = false;
        return;
    }

    // Set loading state causing spinner to show
    loadingPackageId.value = pkg.id;

    setTimeout(() => {
        // Build logic for selecting
        selectedPromotionPackages.value[pkg.id] = true;

        // Initialize price if not set
        if (!promotionPrices.value[pkg.id]) {
            promotionPrices.value[pkg.id] = pkg.price ?? pkg.promotion_price ?? 0
        }

        // Open boost modal
        selectedPackageTitle.value = pkg.title
        showBoostModal.value = true

        // Reset loading state
        loadingPackageId.value = null;
    }, 600); // 600ms delay to show loader
}

const openBoostModal = () => {
    if (!hasSelectedPackages.value || isProceedLoading.value) {
        return
    }
    isProceedLoading.value = true
    setTimeout(() => {
        selectedPackageTitle.value = getSelectedPackageTitle()
        showBoostModal.value = true
        isProceedLoading.value = false
    }, 600)
}

const closeBoostModal = () => {
    showBoostModal.value = false
    // Clear validation errors when closing modal
    validationErrors.value = []
}

const toggleBoostPackage = (boostId: number) => {
    selectedBoostPackages.value[boostId] = !selectedBoostPackages.value[boostId]
}

const proceedWithPackages = () => {
    if (!props.ad || !props.ad.id) {
        console.error('Ad ID is required')
        return
    }

    // Prepare simple packages data
    const simplePackagesData: Array<{ package_id: number; option_id: number }> = []
    simplePackages.value.forEach((pkg: Package) => {
        const optionId = selectedOptions.value[pkg.id]
        if (optionId !== undefined && optionId !== null) {
            simplePackagesData.push({
                package_id: pkg.id,
                option_id: optionId,
            })
        }
    })

    // Prepare promotion packages data
    const promotionPackagesData: number[] = []
    promotionPackages.value.forEach((pkg: Package) => {
        if (selectedPromotionPackages.value[pkg.id] === true) {
            promotionPackagesData.push(pkg.id)
        }
    })

    // Prepare boost packages data (IDs only - scope/options are admin config, snapped at purchase)
    const boostPackagesData: number[] = []
    if (props.boostPackages) {
        props.boostPackages.forEach((boost) => {
            if (selectedBoostPackages.value[boost.id] === true) {
                boostPackagesData.push(boost.id)
            }
        })
    }

    // Prepare request data
    const requestData = {
        ad_id: props.ad.id,
        simple_packages: simplePackagesData,
        promotion_packages: promotionPackagesData,
        boost_packages: boostPackagesData,
    }

    isModalLoading.value = true

    // Add ad package selection to cart (not saved to ad_package until after payment)
    router.post(route('cart.add-ad-packages'), requestData, {
        preserveState: false,
        preserveScroll: false,
        onSuccess: () => {
            isModalLoading.value = false
            closeBoostModal()
            success('Packages added to cart.', 'Success!', {
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false,
            })
        },
        onError: (errors) => {
            console.error('Error saving packages:', errors)

            // Collect all error messages
            const errorMessages: string[] = []
            let errorMessage = 'Failed to save packages. Please try again.'

            if (errors?.wallet_balance) {
                const walletError = Array.isArray(errors.wallet_balance)
                    ? errors.wallet_balance[0]
                    : errors.wallet_balance
                errorMessage = walletError
                errorMessages.push(walletError)
            } else if (errors?.packages) {
                const packagesError = Array.isArray(errors.packages)
                    ? errors.packages[0]
                    : errors.packages
                errorMessage = packagesError
                errorMessages.push(packagesError)
            } else if (errors?.payment) {
                const paymentError = Array.isArray(errors.payment)
                    ? errors.payment[0]
                    : errors.payment
                errorMessage = paymentError
                errorMessages.push(paymentError)
            } else if (errors?.message) {
                errorMessage = errors.message
                errorMessages.push(errors.message)
            } else if (typeof errors === 'object' && Object.keys(errors).length > 0) {
                // Format validation errors
                const formattedErrors = Object.values(errors).flat()
                errorMessages.push(...formattedErrors)
                errorMessage = formattedErrors.join('<br>')
            }

            // Set validation errors for modal display
            validationErrors.value = errorMessages

            // Show toast notification on top right
            toast(errorMessage, 'error', {
                timer: 5000,
                timerProgressBar: true,
                showConfirmButton: false,
            })

            // Keep modal open to show errors
            // Don't close the modal so user can see the errors
        },
        onFinish: () => {
            isModalLoading.value = false
        }
    })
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
    if (!color || typeof color !== 'string') {
        return '#000000';
    }
    // Simple darkening function - convert hex to RGB, darken, convert back
    const hex = color.replace('#', '').trim();
    if (hex.length !== 6) {
        console.warn('Invalid color format:', color);
        return color; // Return original if invalid
    }
    try {
        const r = parseInt(hex.substr(0, 2), 16)
        const g = parseInt(hex.substr(2, 2), 16)
        const b = parseInt(hex.substr(4, 2), 16)

        if (isNaN(r) || isNaN(g) || isNaN(b)) {
            console.warn('Invalid color values:', color);
            return color;
        }

        const darkenedR = Math.max(0, r - 30)
        const darkenedG = Math.max(0, g - 30)
        const darkenedB = Math.max(0, b - 30)

        return `#${darkenedR.toString(16).padStart(2, '0')}${darkenedG.toString(16).padStart(2, '0')}${darkenedB.toString(16).padStart(2, '0')}`
    } catch (e) {
        console.warn('Error darkening color:', color, e);
        return color;
    }
}

// Check if icon is a valid SVG string
const isValidSvgIcon = (icon: string | undefined | null): boolean => {
    if (!icon || typeof icon !== 'string') {
        return false
    }
    // Check if it contains SVG tags (case insensitive)
    const trimmedIcon = icon.trim()
    return trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG')
}

// Process SVG icon to ensure it displays in white and has proper dimensions
const processSvgIcon = (icon: string | undefined | null): string => {
    if (!icon || !isValidSvgIcon(icon)) {
        return ''
    }
    // Replace fill attributes with white
    let processedIcon = icon
        .replace(/fill="[^"]*"/gi, 'fill="white"')
        .replace(/fill='[^']*'/gi, "fill='white'")
        .replace(/fill:\s*[^;]*/gi, 'fill: white')

    // If no fill attribute exists, add it to path and other elements
    if (!processedIcon.includes('fill=') && !processedIcon.includes('fill:')) {
        processedIcon = processedIcon.replace(/<path/gi, '<path fill="white"')
        processedIcon = processedIcon.replace(/<circle/gi, '<circle fill="white"')
        processedIcon = processedIcon.replace(/<rect/gi, '<rect fill="white"')
        processedIcon = processedIcon.replace(/<polygon/gi, '<polygon fill="white"')
    }

    // Ensure stroke is white if it exists
    processedIcon = processedIcon.replace(/stroke="[^"]*"/gi, 'stroke="white"')
        .replace(/stroke='[^']*'/gi, "stroke='white'")
        .replace(/stroke:\s*[^;]*/gi, 'stroke: white')

    // Ensure SVG has width and height for proper display
    if (!processedIcon.includes('width=') && !processedIcon.includes('width:')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg width="100%" height="100%"')
    }

    // Ensure SVG has display block style
    if (!processedIcon.includes('style=')) {
        processedIcon = processedIcon.replace(/<svg/gi, '<svg style="display: block; width: 100%; height: 100%;"')
    } else {
        processedIcon = processedIcon.replace(/style="([^"]*)"/gi, (match, styles) => {
            if (!styles.includes('display')) {
                return `style="${styles}; display: block; width: 100%; height: 100%;"`
            }
            if (!styles.includes('width')) {
                return `style="${styles}; width: 100%; height: 100%;"`
            }
            return match
        })
    }

    return processedIcon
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

// Generate gradient from ribbon_color for border
const getSimplePackageGradient = (pkg: Package) => {
    const ribbonColor = pkg?.ribbon_color;
    if (ribbonColor && typeof ribbonColor === 'string' && ribbonColor.trim() !== '') {
        try {
            const darkenedColor = darkenColor(ribbonColor);
            return `linear-gradient(180deg, ${ribbonColor} 0%, #D9D9D9 100%)`;
        } catch (e) {
            console.warn('Error processing ribbon_color for gradient:', e, pkg);
        }
    }
    return '#e5e7eb';
}

// Generate gradient background for icon
const getSimplePackageIconBackground = (pkg: Package | SimplePackage) => {
    const ribbonColor = pkg?.ribbon_color;
    if (ribbonColor && typeof ribbonColor === 'string' && ribbonColor.trim() !== '') {
        try {
            const darkenedColor = darkenColor(ribbonColor);
            return `linear-gradient(135deg, ${ribbonColor} 100%, ${darkenedColor} 1%)`;
        } catch (e) {
            console.warn('Error processing ribbon_color for icon background:', e, pkg);
        }
    }
    return '#9ca3af';
}

const formatPackageTitle = (title: string) => {
    return title.replace(/FREE/g, '<strong>FREE</strong>');
}
</script>
