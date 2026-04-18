<template>
    <Teleport to="body">
        <div v-if="open" class="hidden md:flex fixed inset-0 z-[9999] items-center justify-center bg-black/50 p-4"
            @click.self="$emit('close')">
            <div class="relative w-full max-w-md rounded-3xl bg-white">
                <!-- Modal Header -->
                <div class="rounded-t-2xl bg-linear-to-r from-[#FF7262] to-[#FFA662] px-6 py-3">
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
                        <button @click="$emit('close')" class="text-white bg-white rounded-full p-0.5 ">
                            <svg class="h-4 w-4" fill="none" stroke="#FF7262" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Content -->
                <div class="px-6 pb-4">
                    <!-- Validation Errors Alert -->
                    <div v-if="validationErrors && validationErrors.length > 0"
                        class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 dark:border-red-800 dark:bg-red-900/20">
                        <div class="flex items-start gap-2">
                            <svg class="h-5 w-5 shrink-0 text-red-600 dark:text-red-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="flex-1">
                                <h3 class="text-sm font-semibold text-red-800 dark:text-red-300 mb-1">Validation Error
                                </h3>
                                <ul class="list-disc list-inside space-y-1">
                                    <li v-for="(error, index) in validationErrors" :key="index"
                                        class="text-xs text-red-700 dark:text-red-400">
                                        {{ error }}
                                    </li>
                                </ul>
                                <div v-if="hasWalletError" class="mt-2">
                                    <a :href="walletLink"
                                        class="text-xs font-semibold text-red-800 underline hover:text-red-900 dark:text-red-300 dark:hover:text-red-200">
                                        Go to Wallet to add funds
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upgrade Message -->
                    <p class="my-4 text-xsmall text-center text-black-dark dark:text-gray-300">
                        Upgrade your {{ selectedPackageTitle }} now and get an extra boost
                    </p>

                    <!-- Boost Package Options -->
                    <div v-if="boostPackages && boostPackages.length > 0" class="space-y-4">
                        <div v-for="boost in boostPackages" :key="boost.id"
                            class="flex items-start gap-1.5 rounded-sm border p-2.5 transition-all" :class="selectedBoostPackages[boost.id]
                                ? 'border-orange-500 bg-orange-50 dark:bg-orange-900/20'
                                : 'border-gray-normal dark:border-gray-700'">
                            <div class="relative flex items-center">
                                <input type="checkbox" :id="`boost-${boost.id}`"
                                    :checked="selectedBoostPackages[boost.id]" @change="$emit('toggle-boost', boost.id)"
                                    class="sr-only" />
                                <div @click="$emit('toggle-boost', boost.id)"
                                    :class="['custom-check-indicator', { 'active': selectedBoostPackages[boost.id] }]">
                                    <svg v-if="selectedBoostPackages[boost.id]" width="12" height="8" viewBox="0 0 12 9"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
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
                                            <span class="text-small font-medium text-black-light dark:text-white/90">
                                                {{ boost.title }}
                                            </span>
                                            <span
                                                class="text-small text-right font-semibold text-black-light dark:text-white/90">
                                                {{ formatPrice(boost.price || 0) }} {{ boost.currency || defaultCurrency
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
                            (Found {{ boostPackages?.length || 0 }} boost packages)
                        </div>
                    </div>

                    <!-- Total Section -->
                    <div class="mt-2 flex items-center justify-between border-gray-200 pt-3 dark:border-gray-700">
                        <span class="text-normal font-medium text-black-light dark:text-white/90">Total</span>
                        <span class="text-normal font-medium text-black-dark dark:text-white/90">
                            {{ formatPrice(totalPrice) }} {{ defaultCurrency }}
                        </span>
                    </div>
                </div>

                <!-- Divider -->
                <div class="px-6">
                    <div class="border-t border-gray-lightest"></div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="rounded-b-3xl mt-3 pb-5 flex items-center justify-center py-2 dark:border-gray-700 bg-white">
                    <button @click="$emit('proceed')" :disabled="loading"
                        class="w-52 rounded-sm bgc-light-purple px-6 py-2 text-sm font-semibold text-white transition-all hover:from-purple-700 hover:to-blue-700 flex items-center justify-center gap-2">
                        <ButtonLoader v-if="loading" color="#fff" style="transform: scale(0.6);" />
                        <span>Proceed</span>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from '@/composables/useRoute'
import ButtonLoader from '@/components/web/general/ButtonLoader.vue'

const { route } = useRoute()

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

// Check if there's a wallet-related error
const hasWalletError = computed(() => {
    return props.validationErrors.some(error =>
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
