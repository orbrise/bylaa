<template>
    <Teleport to="body">
        <div v-if="open && isMobile" class="fixed inset-0 z-[9999] flex items-end bg-black/50"
            @click.self="$emit('close')">
            <div class="relative w-full h-full bg-white  overflow-hidden flex flex-col">
                <!-- Modal Header -->
                <!-- <div class="rounded-t-3xl bg-linear-to-r from-[#FF7262] to-[#FFA662] px-4 py-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg width="17" height="17" viewBox="0 0 24 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M24 2.79048L8.47474 18L0 9.69762L2.84841 6.90714L8.47474 12.419L21.1516 0L24 2.79048Z"
                                    fill="white" />
                            </svg>
                            <h2 class="text-nsmall font-medium text-white">{{ selectedPackageTitle }} added to your
                                cart</h2>
                        </div>
                        <button @click="$emit('close')" class="text-white bg-white rounded-full p-0.5">
                            <svg class="h-4 w-4" fill="none" stroke="#FF7262" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div> -->

                <!-- Modal Content -->
                <div class="flex-1 overflow-y-auto px-4 py-4">
                    <!-- Validation Errors Alert -->
                    <div v-if="validationErrors && validationErrors.length > 0"
                        class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3">
                        <div class="flex items-start gap-2">
                            <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-red-800 mb-1">Validation Error</h3>
                                <ul class="list-disc list-inside space-y-1">
                                    <li v-for="(error, index) in validationErrors" :key="index"
                                        class="text-xs text-red-700">
                                        {{ error }}
                                    </li>
                                </ul>
                                <div v-if="hasWalletError" class="mt-2">
                                    <a :href="walletLink"
                                        class="text-xs font-semibold text-red-800 underline hover:text-red-900">
                                        Go to Wallet to add funds
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upgrade Message -->
                    <!-- <p class="mb-4 text-xsmall text-center text-black-dark">
                        Upgrade your {{ selectedPackageTitle }} now and get an extra boost
                    </p> -->

                    <!-- Boost Package Options -->
                    <div v-if="boostPackages && boostPackages.length > 0" class="space-y-3">
                        <div v-for="boost in boostPackages" :key="boost.id"
                            class="rounded-lg border border-gray-normal bg-white p-4 transition-all"
                            :class="selectedBoostPackages[boost.id]
                                ? 'border-orange-500 bg-orange-50'
                                : ''">
                            <!-- Checkbox, Title, and Price Row -->
                            <div class="flex items-center gap-3">
                                <!-- Checkbox -->
                                <div class="relative flex items-center pt-0.5">
                                    <input type="checkbox" :id="`boost-mobile-${boost.id}`"
                                        :checked="selectedBoostPackages[boost.id]"
                                        @change="$emit('toggle-boost', boost.id)" class="sr-only" />
                                    <div @click="$emit('toggle-boost', boost.id)"
                                        :class="[
                                            'custom-check-indicator',
                                            { 'active': selectedBoostPackages[boost.id] }
                                        ]">
                                        <svg v-if="selectedBoostPackages[boost.id]" width="20" height="10"
                                            viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M1 4.5L4.5 8L11 1" stroke="white" stroke-width="2.5"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Title and Price -->
                                <label :for="`boost-mobile-${boost.id}`"
                                    class="flex-1 flex items-center justify-between cursor-pointer">
                                    <span class="text-normal font-medium text-black-light">
                                        {{ boost.title }}
                                    </span>
                                    <span class="text-normal font-semibold text-black-light">
                                        {{ formatPrice(boost.price || 0) }} {{ boost.currency || defaultCurrency }}
                                    </span>
                                </label>
                            </div>

                            <!-- Description -->
                            <div v-if="boost.short_description || boost.description" class=" ml-7">
                                <p class="text-small text-gray-500">
                                    {{ boost.short_description || boost.description }}
                                </p>
                            </div>

                            <!-- View Cities Section (if applicable) -->
                            <div v-if="boost.title.toLowerCase().includes('city') || boost.slug?.includes('city')"
                                class="mt-3 ml-7">
                                <button @click="toggleCities(boost.id)"
                                    class="flex items-center gap-1 text-blue text-small transition-colors">
                                    <span>View cities</span>
                                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': showCities[boost.id] }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 15l7-7 7 7" />
                                    </svg>
                                </button>

                                <!-- Cities List -->
                                <Transition
                                    enter-active-class="transition-all duration-200 ease-out"
                                    enter-from-class="opacity-0 max-h-0"
                                    enter-to-class="opacity-100 max-h-96"
                                    leave-active-class="transition-all duration-200 ease-in"
                                    leave-from-class="opacity-100 max-h-96"
                                    leave-to-class="opacity-0 max-h-0"
                                >
                                    <div v-if="showCities[boost.id]" class="mt-2 flex flex-wrap gap-3">
                                        <span v-for="city in uaeCities" :key="city"
                                            class="px-3 py-1 bgc-lighter-gray text-small text-black-light rounded-sm">
                                            {{ city }}
                                        </span>
                                    </div>
                                </Transition>
                            </div>
                        </div>
                    </div>
                    <div v-else class="py-8 text-center text-gray-500">
                        No boost packages available
                    </div>

                    <!-- Total Section -->
                    <div class="mt-4 flex items-center justify-between border-t border-gray-200 pt-3">
                        <span class="text-normal font-medium text-black-light">Total</span>
                        <span class="text-normal font-medium text-black-dark">
                            {{ formatPrice(totalPrice) }} {{ defaultCurrency }}
                        </span>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="border-t border-gray-lightest px-4 py-4 bg-white">
                    <button @click="$emit('proceed')" :disabled="loading"
                        class="w-full rounded-sm bgc-light-purple px-6 py-2 text-sm font-semibold text-white transition-all hover:opacity-90 flex items-center justify-center gap-2">
                        <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                        <span>Proceed</span>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute } from '@/composables/useRoute'
import { useDeviceDetection } from '@/composables/useDeviceDetection'
import ButtonLoader from '@/components/web/general/ButtonLoader.vue'

const { route } = useRoute()
const { isMobile } = useDeviceDetection()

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
    open: boolean
    selectedPackageTitle: string
    boostPackages?: BoostPackage[]
    selectedBoostPackages: Record<number, boolean>
    totalPrice: number
    defaultCurrency?: string
    validationErrors?: string[]
    loading?: boolean
}

const props = withDefaults(defineProps<Props>(), {
    boostPackages: () => [],
    defaultCurrency: 'AED',
    validationErrors: () => [],
    loading: false,
})

// Track which cities sections are expanded
const showCities = ref<Record<number, boolean>>({})

// UAE Cities list
const uaeCities = [
    'Abu Dhabi',
    'Dubai',
    'Sharjah',
    'Ajman',
    'Fujairah',
    'Ras Al Khaimah',
    'Umm Al Quwain'
]

const toggleCities = (boostId: number) => {
    showCities.value[boostId] = !showCities.value[boostId]
}

// Check if there's a wallet-related error
const hasWalletError = computed(() => {
    return props.validationErrors.some((error: string) =>
        error.toLowerCase().includes('wallet') ||
        error.toLowerCase().includes('balance') ||
        error.toLowerCase().includes('insufficient')
    )
})

const walletLink = computed(() => {
    return route('my-account.wallet')
})

defineEmits<{
    close: []
    'toggle-boost': [id: number]
    proceed: []
}>()

const formatPrice = (price: number | string) => {
    return Number(price).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })
}
</script>

