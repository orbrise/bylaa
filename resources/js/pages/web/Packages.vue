<template>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="container mx-auto px-4 py-8">
            <!-- Ad Summary Section -->
            <div v-if="ad"
                class="mb-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-white/3">
                <h2 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white/90">Your Ad</h2>
                <div class="flex gap-4">
                    <!-- Ad Image -->
                    <div v-if="ad.images && ad.images.length > 0" class="h-24 w-24 shrink-0 overflow-hidden rounded-lg">
                        <img :src="ad.images[0].url" :alt="ad.title" class="h-full w-full object-cover" />
                    </div>
                    <!-- Ad Details -->
                    <div class="flex-1">
                        <h3 class="mb-1 text-base font-medium text-gray-900 dark:text-white/90">{{ ad.title }}</h3>
                        <p v-if="ad.category" class="mb-1 text-sm text-gray-600 dark:text-gray-400">{{ ad.category.name
                            }}</p>
                        <p v-if="ad.price" class="text-lg font-semibold text-brand-600 dark:text-brand-400">
                            {{ formatPrice(ad.price) }}
                        </p>
                        <p v-else class="text-sm text-gray-500 dark:text-gray-400">Price not specified</p>
                    </div>
                </div>
            </div>

            <!-- Packages Section -->
            <div>
                <h1 class="mb-1 text-xl font-bold text-gray-900 dark:text-white/90">Choose a Package</h1>
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">Select a promotion package to boost your ad
                    visibility</p>

                <!-- Promotion Packages (2 in 1 row) -->
                <div v-if="promotionPackages.length > 0" class="mb-6 grid gap-4 md:grid-cols-2">
                    <div v-for="pkg in promotionPackages" :key="pkg.id" class="flex flex-col">
                        <!-- Package Card -->
                        <div
                            class="group relative flex-1 overflow-hidden rounded-xl border-2 border-gray-200 bg-white shadow-lg transition-all hover:shadow-xl dark:border-gray-700 dark:bg-white/3">
                            <!-- Ribbon Badge -->
                            <div v-if="pkg.is_ribbon && pkg.ribbon_color" class="absolute right-0 top-0 z-10"
                                :style="{ backgroundColor: pkg.ribbon_color }">
                            </div>
                            <!-- Package Header with Background Color -->
                            <div class="px-4 py-3 text-white" :style="{
                                backgroundColor: pkg.ribbon_color || (pkg.id % 2 === 0 ? '#14b8a6' : '#f97316')
                            }">
                                <h3 class="text-xl font-bold">{{ pkg.title }}</h3>
                            </div>

                            <!-- Package Content -->
                            <div class="px-4 py-4">
                                <!-- Included Simple Packages -->
                                <div v-if="pkg.simple_packages && pkg.simple_packages.length > 0"
                                    class="mb-4 space-y-2">
                                    <div v-for="(sp, index) in pkg.simple_packages" :key="sp.id"
                                        class="flex items-center gap-2">
                                        <!-- Icon Circle -->
                                        <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-white"
                                            :style="{
                                                backgroundColor: getSimplePackageColor(index)
                                            }">
                                            <span class="text-xs font-bold">{{ index + 1 }}</span>
                                        </div>

                                        <!-- Package Details -->
                                        <div class="flex-1">
                                            <div class="text-xs font-medium text-gray-900 dark:text-white/90">
                                                {{ sp.selected_option ? `${sp.selected_option.formatted_duration}
                                                ${sp.title}` : sp.title }}
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Price Display -->
                                <div>
                                    <!-- Promotion Price (Actual Price) -->
                                    <div class="mb-1">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-white/90">
                                            {{ formatPrice(getPromotionPrice(pkg)) }} {{ pkg.currency || 'PKR' }}
                                        </div>
                                        <!-- Old Price (Total of Simple Packages) - Strikethrough -->
                                        <div v-if="getOriginalPrice(pkg) > 0 && getOriginalPrice(pkg) > getPromotionPrice(pkg)"
                                            class="mt-0.5 text-base text-gray-500 line-through dark:text-gray-400">
                                            {{ formatPrice(getOriginalPrice(pkg)) }} {{ pkg.currency || 'PKR' }}
                                        </div>
                                        <!-- Discount Badge -->
                                        <div v-if="hasDiscount(pkg)"
                                            class="mt-1 text-xs font-medium text-green-600 dark:text-green-400">
                                            Save {{ formatPrice(getOriginalPrice(pkg) - getPromotionPrice(pkg)) }} {{
                                                pkg.currency || 'PKR' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Select Button - Separate from card -->
                        <button @click="selectPackage(pkg)"
                            class="mt-3 w-full rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition-all hover:opacity-90"
                            :class="{
                                'ring-2 ring-brand-500 ring-offset-2': selectedPromotionPackages[pkg.id]
                            }" :style="{
                                background: `linear-gradient(135deg, ${pkg.ribbon_color || (pkg.id % 2 === 0 ? '#14b8a6' : '#f97316')} 0%, ${darkenColor(pkg.ribbon_color || (pkg.id % 2 === 0 ? '#0d9488' : '#ea580c'))} 100%)`
                            }">
                            {{ selectedPromotionPackages[pkg.id] ? 'Selected' : pkg.title }}
                        </button>
                    </div>
                </div>

                <!-- Simple Packages (3 in 1 row) -->
                <div v-if="simplePackages.length > 0" class="mb-6 grid gap-4 md:grid-cols-3">
                    <div v-for="(pkg, index) in simplePackages" :key="pkg.id"
                        class="group relative rounded-xl border-2 bg-white p-4 transition-all hover:shadow-lg dark:bg-white/3"
                        :style="{
                            borderColor: getSimplePackageBorderColor(index, pkg)
                        }">
                        <!-- Icon & Title -->
                        <div class="mb-3 flex items-center gap-2">
                            <div v-if="pkg.icon"
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white [&>svg]:w-6 [&>svg]:h-6 [&>svg]:fill-white [&>svg]:stroke-white"
                                :style="{
                                    backgroundColor: getSimplePackageBorderColor(index, pkg)
                                }" v-html="pkg.icon"></div>
                            <div v-else
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
                                :style="{
                                    backgroundColor: getSimplePackageBorderColor(index, pkg)
                                }">
                                <span class="text-base font-bold">{{ getSimplePackageIcon(index) }}</span>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 dark:text-white/90">{{ pkg.title }}</h3>
                            </div>
                        </div>

                        <!-- Description -->
                        <p v-if="pkg.short_description" class="mb-3 text-xs text-gray-600 dark:text-gray-400">
                            {{ pkg.short_description }}
                        </p>

                        <!-- View More Link -->
                        <a href="#" class="mb-3 block text-xs text-blue-600 hover:underline dark:text-blue-400">
                            View More
                        </a>

                        <!-- Package Options (Radio Buttons) -->
                        <div v-if="pkg.options && pkg.options.length > 0" class="space-y-1.5">
                            <label v-for="option in pkg.options" :key="option.id"
                                class="flex cursor-pointer items-center justify-between rounded-lg border border-gray-200 p-2 transition-all hover:border-brand-500 hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-white/5"
                                :class="{ 'border-brand-500 bg-brand-50 dark:bg-brand-500/10': selectedOptions[pkg.id] === option.id }">
                                <div class="flex items-center gap-2">
                                    <input type="radio" :name="`package-${pkg.id}`" :value="option.id"
                                        :checked="selectedOptions[pkg.id] === option.id"
                                        @change="handleOptionChange(pkg.id, option.id)"
                                        class="h-3.5 w-3.5 text-brand-500 focus:ring-brand-500" />
                                    <span class="text-xs font-medium text-gray-900 dark:text-white/90">
                                        {{ option.formatted_duration }}
                                    </span>
                                </div>
                                <span class="text-xs font-semibold text-gray-900 dark:text-white/90">
                                    {{ option.formatted_price }}
                                </span>
                            </label>
                        </div>
                        <div v-else class="text-sm text-gray-500 dark:text-gray-400">
                            No options available
                        </div>
                    </div>
                </div>

                <!-- Total Section -->
                <div
                    class="mt-4 flex items-center justify-between rounded-lg border-2 border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
                    <span class="text-base font-semibold text-gray-900 dark:text-white/90">Total</span>
                    <span class="text-xl font-bold text-gray-900 dark:text-white/90">
                        {{ formatPrice(totalPrice) }} {{ selectedCurrency || 'PKR' }}
                    </span>
                </div>

                <!-- Proceed Button -->
                <div class="mt-4 text-center">
                    <button @click="openBoostModal" :disabled="!hasSelectedPackages"
                        class="rounded-lg px-8 py-3 text-base font-semibold text-white transition-all disabled:cursor-not-allowed disabled:opacity-50"
                        :class="hasSelectedPackages ? 'bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700' : 'bg-gray-400'">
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

            <!-- Boost Packages Modal -->
            <Teleport to="body">
                <div v-if="showBoostModal"
                    class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 p-4"
                    @click.self="closeBoostModal">
                    <div class="relative w-full max-w-sm rounded-3xl  bg-white  ">
                        <!-- Modal Header -->
                        <div class="rounded-t-3xl bg-gradient-to-r from-[#FF7262] to-[#FFA662] px-6 py-3">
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
                                        <div @click="toggleBoostPackage(boost.id)" :class="selectedBoostPackages[boost.id]
                                            ? 'bg-gradient-to-r from-[#FF7262] to-[#FFA662] border-transparent'
                                            : 'bg-gray-200 border-transparent'"
                                            class="flex h-4 w-4 shrink-0 cursor-pointer items-center justify-center rounded-sm border transition-all">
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
import { ref, computed, watch, Teleport } from 'vue'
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
    return props.packages.filter(pkg => pkg.type === 1)
})

const simplePackages = computed(() => {
    return props.packages.filter(pkg => pkg.type === 0)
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

// Helper functions for price calculation (must be defined before watch)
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

const hasDiscount = (pkg: Package): boolean => {
    const promotionPrice = getPromotionPrice(pkg)
    const originalPrice = getOriginalPrice(pkg)
    return promotionPrice < originalPrice && originalPrice > 0
}

// Initialize promotion prices from backend data
watch(() => props.packages, (packages: Package[]) => {
    packages.filter((pkg: Package) => pkg.type === 1).forEach((pkg: Package) => {
        // Use promotion_price or price from backend
        promotionPrices.value[pkg.id] = getPromotionPrice(pkg)
    })
}, { immediate: true })

// Calculate total price
const totalPrice = computed(() => {
    let total = 0

    // Add selected simple package option prices
    // Iterate through all simple packages and check if they have a selected option
    simplePackages.value.forEach(pkg => {
        const optionId = selectedOptions.value[pkg.id]
        // Check if optionId exists (including 0, which is a valid ID)
        if (optionId !== undefined && optionId !== null && pkg.options && Array.isArray(pkg.options)) {
            const option = pkg.options.find(o => o.id === optionId)
            if (option && option.price !== undefined && option.price !== null) {
                const price = typeof option.price === 'number' ? option.price : parseFloat(String(option.price))
                if (!isNaN(price) && isFinite(price)) {
                    total += price
                }
            }
        }
    })

    // Add selected promotion package prices
    promotionPackages.value.forEach(pkg => {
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
    const hasSimplePackage = simplePackages.value.some(pkg => {
        return selectedOptions.value[pkg.id] !== undefined && selectedOptions.value[pkg.id] !== null
    })

    // Check if any promotion package is selected
    const hasPromotionPackage = promotionPackages.value.some(pkg => {
        return selectedPromotionPackages.value[pkg.id] === true
    })

    return hasSimplePackage || hasPromotionPackage
})

// Get selected package title for modal
const getSelectedPackageTitle = (): string => {
    // Check promotion packages first
    const selectedPromo = promotionPackages.value.find(pkg => selectedPromotionPackages.value[pkg.id] === true)
    if (selectedPromo) {
        return selectedPromo.title
    }

    // Check simple packages
    const selectedSimple = simplePackages.value.find(pkg => {
        return selectedOptions.value[pkg.id] !== undefined && selectedOptions.value[pkg.id] !== null
    })
    if (selectedSimple) {
        const optionId = selectedOptions.value[selectedSimple.id]
        const option = selectedSimple.options?.find(o => o.id === optionId)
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
    simplePackages.value.forEach(pkg => {
        const optionId = selectedOptions.value[pkg.id]
        if (optionId && pkg.options) {
            const option = pkg.options.find(o => o.id === optionId)
            if (option && option.currency) {
                simplePackageCurrencies.push(option.currency)
            }
        }
    })

    // Get currency from selected promotion packages
    const promotionPackageCurrencies: string[] = []
    promotionPackages.value.forEach(pkg => {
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
    const pkg = simplePackages.value.find(p => p.id === packageId)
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

const selectOption = (packageId: number, optionId: number, price: number) => {
    // Use handleOptionChange to ensure consistency
    handleOptionChange(packageId, optionId)
}

const updatePromotionPrice = (packageId: number, event: Event) => {
    const target = event.target as HTMLInputElement
    const price = parseFloat(target.value) || 0
    promotionPrices.value[packageId] = price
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
const getSimplePackageColor = (index: number) => {
    const colors = ['#f97316', '#3b82f6', '#a855f7'] // Orange, Blue, Purple
    return colors[index % colors.length]
}

const getSimplePackageBorderColor = (index: number, pkg?: Package) => {
    // Use ribbon_color if available, otherwise fallback to index-based colors
    if (pkg?.ribbon_color) {
        return pkg.ribbon_color
    }
    const colors = ['#f97316', '#3b82f6', '#a855f7'] // Orange, Blue, Purple
    return colors[index % colors.length]
}

const getSimplePackageIcon = (index: number) => {
    const icons = ['Q', 'G', 'P'] // Top Ad, Gallery Ad, Premium Ad
    return icons[index % icons.length]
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
</script>
