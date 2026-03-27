<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { formatCurrency } from '@/utils/currencyFormat';

interface Purchase {
    id: number;
    type: string;
    total: number;
    currency: string;
    order_status: number;
    payment_status: number;
    payment_method: string | null;
    created_at: string | null;
}

interface Props {
    purchases?: {
        data: Purchase[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        from: number | null;
        to: number | null;
        total: number;
        current_page: number;
        last_page: number;
        per_page: number;
    };
    defaultCurrency?: string;
}

const props = withDefaults(defineProps<Props>(), {
    purchases: () => ({
        data: [],
        links: [],
        from: null,
        to: null,
        total: 0,
        current_page: 1,
        last_page: 1,
        per_page: 10,
    }),
    defaultCurrency: 'PKR',
});

const rows = computed(() => props.purchases?.data ?? []);
const defaultCurrency = computed(() => props.defaultCurrency || 'PKR');

const getOrderStatus = (status: number): string => {
    return status === 1 ? 'Complete' : 'Pending';
};

const getPaymentStatus = (status: number): string => {
    return status === 1 ? 'Paid' : 'Pending';
};

const getMethod = (method: string | null): string => {
    if (method === 'wallet') return 'Wallet';
    if (method === 'card') return 'Card';
    return '-';
};

const getDateLabel = (date: string | null): string => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('en-US', {
        month: 'numeric',
        day: 'numeric',
        year: '2-digit',
    });
};
</script>

<template>
    <Head title="My Purchases" />
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>

            <div class="flex-1 min-w-0 bg-white">
                <div class="container mx-auto py-4">
                    <div class="mb-6 px-3 py-3 bg-gray-50 rounded-md">
                        <h1 class="text-normal xxl:text-large font-medium text-black-light">My Purchases</h1>
                        <p class="text-xsmall md:text-small xxl:text-nsmall text-gray-normal">
                            Manage your purchases and orders here.
                        </p>
                    </div>

                    <div v-if="rows.length > 0" class="rounded-lg border border-gray-200 bg-white">
                        <div class="md:hidden divide-y divide-gray-100">
                            <div v-for="purchase in rows" :key="purchase.id" class="p-3 text-sm text-gray-700">
                                <div class="grid grid-cols-2 gap-y-2 gap-x-3">
                                    <span class="text-gray-500">Order</span>
                                    <span class="justify-self-end">
                                        <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700">
                                            {{ getOrderStatus(purchase.order_status) }}
                                        </span>
                                    </span>

                                    <span class="text-gray-500">Payment</span>
                                    <span class="justify-self-end">
                                        <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700">
                                            {{ getPaymentStatus(purchase.payment_status) }}
                                        </span>
                                    </span>

                                    <span class="text-gray-500">Method</span>
                                    <span class="justify-self-end font-medium text-black-light">{{ getMethod(purchase.payment_method) }}</span>

                                    <span class="text-gray-500">Date</span>
                                    <span class="justify-self-end whitespace-nowrap">{{ getDateLabel(purchase.created_at) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[760px]">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr class="text-left text-xs uppercase tracking-wide text-gray-500">
                                        <th class="px-4 py-3">Type</th>
                                        <th class="px-4 py-3">Total</th>
                                        <th class="px-4 py-3">Order</th>
                                        <th class="px-4 py-3">Payment</th>
                                        <th class="px-4 py-3">Method</th>
                                        <th class="px-4 py-3 whitespace-nowrap">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="purchase in rows" :key="purchase.id" class="text-sm text-gray-700">
                                        <td class="px-4 py-3 font-medium text-blue-900">{{ purchase.type }}</td>
                                        <td class="px-4 py-3 font-semibold text-black-light">
                                            {{ formatCurrency(purchase.total, purchase.currency || defaultCurrency) }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700">
                                                {{ getOrderStatus(purchase.order_status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700">
                                                {{ getPaymentStatus(purchase.payment_status) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">{{ getMethod(purchase.payment_method) }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">{{ getDateLabel(purchase.created_at) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-if="(props.purchases?.links?.length ?? 0) > 3"
                            class="px-4 py-3 border-t border-gray-200 flex items-center justify-between gap-3">
                            <p class="text-sm text-gray-500">
                                Showing {{ props.purchases?.from }} to {{ props.purchases?.to }} of {{
                                    props.purchases?.total }} orders
                            </p>
                            <div class="flex items-center gap-2">
                                <Link v-for="link in props.purchases?.links ?? []" :key="link.label + (link.url ?? '')"
                                    :href="link.url || '#'" :class="[
                                        'px-3 py-1.5 text-sm rounded-md border',
                                        link.active
                                            ? 'bg-brand-500 text-white border-brand-500'
                                            : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50',
                                        !link.url && 'opacity-50 cursor-not-allowed pointer-events-none',
                                    ]" v-html="link.label" />
                            </div>
                        </div>
                    </div>

                    <div v-else class="py-14 text-center border border-dashed border-gray-300 rounded-lg bg-gray-50">
                        <p class="text-gray-600 text-base font-medium">No purchase orders found</p>
                        <p class="text-gray-500 text-sm mt-1">Your completed orders will appear here.</p>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
