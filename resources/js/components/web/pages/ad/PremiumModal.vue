<script setup lang="ts">
import { computed } from 'vue';
import Dialog from '@/components/ui/dialog/Dialog.vue';
import DialogContent from '@/components/ui/dialog/DialogContent.vue';
import DialogHeader from '@/components/ui/dialog/DialogHeader.vue';
import DialogTitle from '@/components/ui/dialog/DialogTitle.vue';
import DialogDescription from '@/components/ui/dialog/DialogDescription.vue';
import DurationSelector from '@/components/web/pages/premium/DurationSelector.vue';
import AccountComparisonCards from '@/components/web/pages/premium/AccountComparisonCards.vue';
import ComparisonTable from '@/components/web/pages/premium/ComparisonTable.vue';
import { usePremiumAccount } from '@/composables/usePremiumAccount';
import { ref } from 'vue';

interface Props {
    open?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    open: false,
});

const emits = defineEmits<{
    'update:open': [value: boolean];
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value) => emits('update:open', value),
});

const { selectedDuration, currentPrice, freeAccountFeatures, premiumFeatures, comparisonFeatures, durationPrices } =
    usePremiumAccount();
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
            <AccountComparisonCards
                :free-account-features="freeAccountFeatures"
                :premium-features="premiumFeatures"
                :current-price="currentPrice" />

            <!-- Detailed Comparison Table -->
            <ComparisonTable
                :comparison-features="comparisonFeatures"
                :current-price="currentPrice" />
        </DialogContent>
    </Dialog>
</template>
