<script setup lang="ts">
import { computed, ref } from 'vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import DialogHeader from '@/components/ui/dialog/DialogHeader.vue';
import DialogTitle from '@/components/ui/dialog/DialogTitle.vue';
import DialogDescription from '@/components/ui/dialog/DialogDescription.vue';
import DurationSelector from '@/components/web/pages/premium/DurationSelector.vue';
import AccountComparisonCards from '@/components/web/pages/premium/AccountComparisonCards.vue';
import AccountComparisonCardsMobile from '@/components/web/pages/premium/AccountComparisonCardsMobile.vue';
import ComparisonTable from '@/components/web/pages/premium/ComparisonTable.vue';
import { usePremiumAccount } from '@/composables/usePremiumAccount';
import { usePage } from '@inertiajs/vue3';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

interface SubscriptionFeature {
    id: number;
    title: string;
    fav_ico: string | null;
    sort_order: number;
}

interface Subscription {
    id: number;
    title: string;
    description: string;
    duration_type: string;
    duration_value: number;
    price: number;
    status: string;
    features?: SubscriptionFeature[];
}

interface Props {
    open?: boolean;
    freeSubscription?: Subscription | null;
    premiumSubscriptions?: Subscription[];
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
    freeSubscription: null,
    premiumSubscriptions: () => [],
});

const emits = defineEmits<{
    'update:open': [value: boolean];
}>();

const page = usePage();
const { isMobile } = useDeviceDetection(768);
const defaultCurrency = computed(() => (page.props as any).defaultCurrency || 'AED');

const isOpen = computed({
    get: () => props.open,
    set: (value) => emits('update:open', value),
});

// Use dynamic data if available, otherwise fall back to static composable
const hasDynamicData = computed(() => props.freeSubscription && props.premiumSubscriptions.length > 0);

// Dynamic subscription data
const freeAccountFeatures = computed(() => {
    if (hasDynamicData.value && props.freeSubscription?.features) {
        return props.freeSubscription.features.map(f => f.title);
    }
    // Fallback to static data
    const staticData = usePremiumAccount();
    return staticData.freeAccountFeatures;
});

const premiumFeatures = computed(() => {
    if (hasDynamicData.value && props.premiumSubscriptions && props.premiumSubscriptions.length > 0) {
        const firstPremium = props.premiumSubscriptions[0];
        return firstPremium.features?.map(f => f.title) || [];
    }
    // Fallback to static data
    const staticData = usePremiumAccount();
    return staticData.premiumFeatures;
});

const durationPrices = computed(() => {
    if (hasDynamicData.value && props.premiumSubscriptions) {
        const prices: { '1'?: { price: number; label: string }; '3'?: { price: number; label: string }; '6'?: { price: number; label: string } } = {};
        props.premiumSubscriptions.forEach(sub => {
            const key = sub.duration_value.toString() as '1' | '3' | '6';
            if (['1', '3', '6'].includes(key)) {
                const type = sub.duration_type === 'month' ? 'month' : sub.duration_type;
                prices[key] = {
                    price: parseFloat(sub.price.toString()),
                    label: `${sub.duration_value} ${type}${sub.duration_value > 1 ? 's' : ''}`
                };
            }
        });
        // Ensure all required keys exist with default values if missing
        return {
            '1': prices['1'] || { price: 0, label: '1 month' },
            '3': prices['3'] || { price: 0, label: '3 months' },
            '6': prices['6'] || { price: 0, label: '6 months' },
        };
    }
    // Fallback to static data
    const staticData = usePremiumAccount();
    return staticData.durationPrices;
});

const selectedDuration = ref<'1' | '3' | '6'>('3');
if (hasDynamicData.value && props.premiumSubscriptions.length > 0) {
    const firstDuration = props.premiumSubscriptions[0].duration_value.toString();
    if (['1', '3', '6'].includes(firstDuration)) {
        selectedDuration.value = firstDuration as '1' | '3' | '6';
    }
}

const currentPrice = computed(() => {
    const key = selectedDuration.value;
    return durationPrices.value[key]?.price || 0;
});

// Current duration value and type based on selected duration
const currentDurationValue = computed(() => {
    if (hasDynamicData.value && props.premiumSubscriptions) {
        const selectedSub = props.premiumSubscriptions.find(
            sub => sub.duration_value.toString() === selectedDuration.value.toString()
        );
        return selectedSub?.duration_value || null;
    }
    return null;
});

const currentDurationType = computed(() => {
    if (hasDynamicData.value && props.premiumSubscriptions) {
        const selectedSub = props.premiumSubscriptions.find(
            sub => sub.duration_value.toString() === selectedDuration.value.toString()
        );
        return selectedSub?.duration_type || null;
    }
    return null;
});

// Current subscription (for selected duration) – used to add to cart
const currentSubscription = computed(() => {
    if (hasDynamicData.value && props.premiumSubscriptions) {
        return props.premiumSubscriptions.find(
            sub => sub.duration_value.toString() === selectedDuration.value.toString()
        ) ?? null;
    }
    return null;
});

const comparisonFeatures = computed(() => {
    if (hasDynamicData.value) {
        const features: Array<{ name: string; free: boolean | string; premium: boolean | string; fav_ico?: string | null }> = [];
        
        // Create maps of features by title for easy lookup
        const freeFeaturesMap = new Map<string, SubscriptionFeature>();
        props.freeSubscription?.features?.forEach(f => {
            freeFeaturesMap.set(f.title, f);
        });
        
        const premiumFeaturesMap = new Map<string, SubscriptionFeature>();
        props.premiumSubscriptions.forEach(sub => {
            sub.features?.forEach(f => {
                if (!premiumFeaturesMap.has(f.title)) {
                    premiumFeaturesMap.set(f.title, f);
                }
            });
        });
        
        // Get all unique feature titles
        const allFeatureTitles = new Set([...freeFeaturesMap.keys(), ...premiumFeaturesMap.keys()]);
        
        allFeatureTitles.forEach(title => {
            const freeFeature = freeFeaturesMap.get(title);
            const premiumFeature = premiumFeaturesMap.get(title);
            
            // Use icon from premium feature if available, otherwise from free feature
            const icon = premiumFeature?.fav_ico || freeFeature?.fav_ico || null;
            
            features.push({
                name: title,
                free: freeFeature ? true : false,
                premium: premiumFeature ? true : false,
                fav_ico: icon,
            });
        });
        
        return features;
    }
    // Fallback to static data
    const staticData = usePremiumAccount();
    return staticData.comparisonFeatures;
});
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent   class="max-h-[90vh] w-full max-w-[1200px] overflow-y-auto p-0 bg-white">
            <DialogHeader>
                <DialogTitle class="font-semibold text-[22px] md:text-3xlarge lg:text-4xlarge text-black-dark text-center">
                    Instant Notifications
                </DialogTitle>
                <DialogDescription class=" text-[14px] md:text-large  lg:text-xx-large font-medium text-black-light text-center">
                    Upgrade to a premium Account to see new ads before others!
                </DialogDescription>
            </DialogHeader>

            <!-- Duration Selection -->
            <DurationSelector
                v-model="selectedDuration"
                :duration-prices="durationPrices" />

            <!-- Account Comparison Cards -->
            <!-- Mobile Version -->
            <AccountComparisonCardsMobile
                v-if="isMobile"
                :free-account-features="freeAccountFeatures"
                :premium-features="premiumFeatures"
                :current-price="currentPrice"
                :duration-value="currentDurationValue"
                :duration-type="currentDurationType"
                :free-subscription-features="freeSubscription?.features"
                :premium-subscription-features="premiumSubscriptions[0]?.features"
                :subscription-id="currentSubscription?.id"
                :price="currentPrice"
                :currency="defaultCurrency" />
            
            <!-- Desktop/Tablet Version -->
            <AccountComparisonCards
                v-if="!isMobile"
                :free-account-features="freeAccountFeatures"
                :premium-features="premiumFeatures"
                :current-price="currentPrice"
                :duration-value="currentDurationValue"
                :duration-type="currentDurationType"
                :free-subscription-features="freeSubscription?.features"
                :premium-subscription-features="premiumSubscriptions[0]?.features" />

            <!-- Detailed Comparison Table -->
            <ComparisonTable
                :comparison-features="comparisonFeatures"
                :current-price="currentPrice"
                :default-currency="defaultCurrency" />
        </DialogContent>
    </Dialog>
</template>
