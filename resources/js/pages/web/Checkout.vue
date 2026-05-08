<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, watch, provide, onMounted, onBeforeUnmount } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import { useSweetAlert } from '@/composables/useSweetAlert';
import ContactInfoStep from '@/components/web/checkout/ContactInfoStep.vue';
import AddressStep from '@/components/web/checkout/AddressStep.vue';
import PaymentMethodStep from '@/components/web/checkout/PaymentMethodStep.vue';
import CompleteOrderStep from '@/components/web/checkout/CompleteOrderStep.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute();
const page = usePage();
const { toast } = useSweetAlert();
const { isMobile } = useDeviceDetection();
/** Completed order summary (flash data) – used when cart is empty after payment (same shape as cart items) */
interface CompletedOrderItem {
    id: number;
    type?: 'ad_package' | 'subscription';
    title: string;
    description: string;
    price: number;
    product?: { id?: string | number; title: string; image: string; description?: string };
    packages?: Array<{ id: number; type?: string; title: string; duration?: string; price: number; icon?: string | null; ribbon_color?: string | null }>;
}
interface CompletedOrder {
    cartItems?: CompletedOrderItem[];
    total?: number;
    currency?: string;
    /** First ad-package batch: sum of line package prices (checkout thanks row) */
    packagePrice?: number | null;
    packageDurationLabel?: string | null;
    packageExpiryFormatted?: string | null;
}

interface Props {
    cartItems?: Array<{
        id: number;
        title: string;
        description: string;
        price: number;
    }>;
    total?: number;
    currency?: string;
    /** Flash: order summary after payment so Complete Order step shows data when cart is empty */
    completedOrder?: CompletedOrder | null;
    /** Initial step when landing (e.g. 4 after redirect from payment) */
    initialStep?: number;
    walletBalance?: number;
    walletCurrency?: string;
    defaultCurrency?: string;
    emirates?: Array<{
        id: number;
        name: string;
        iso_code: string;
    }>;
    countries?: Array<{
        id: number;
        name: string;
        iso_code: string;
    }>;
    existingAddresses?: Array<{
        id: number;
        company?: string;
        firstName: string;
        lastName: string;
        street: string;
        postcode: string;
        city: string;
        emirate?: string;
        country: string;
        phone_number?: string;
    }>;
    /** Contact info from user profile (Settings) – pre-fills Step 1 */
    userContactInfo?: {
        companyName?: string;
        firstName?: string;
        lastName?: string;
        email?: string;
        phone?: string;
    };
    /** Default address from profile – pre-fills Step 1 & 2 */
    defaultAddress?: {
        id?: number;
        companyName?: string;
        firstName?: string;
        lastName?: string;
        street?: string;
        postcode?: string;
        city?: string;
        emirate?: string;
        country?: string;
        phone_number?: string;
    };
    adProduct?: {
        title: string;
        image: string;
        packages: Array<{
            id: number;
            title: string;
            price: number;
        }>;
    };
    /** Session draft (contact, address, payment) restored until order completes */
    checkoutDraft?: {
        contact?: Record<string, unknown>;
        address?: Record<string, unknown>;
        paymentMethod?: string | null;
        currentStep?: number | null;
    } | null;
}

const props = defineProps<Props>();

const totalSteps = 4;
const currentStep = ref(
    typeof props.initialStep === 'number' && props.initialStep >= 1 && props.initialStep <= totalSteps
        ? props.initialStep
        : 1
);

/** Furthest step the user may open via the stepper tabs (earned by clicking Next, or restored from draft / thanks page). */
function computeInitialHighestStep(): number {
    if (typeof props.initialStep === 'number' && props.initialStep >= 4) {
        return 4;
    }
    const cs = props.checkoutDraft?.currentStep;
    if (typeof cs === 'number' && cs >= 1 && cs < 4) {
        return cs;
    }
    return 1;
}

const highestStepUnlocked = ref(computeInitialHighestStep());

const isNextLoading = ref(false);
const draftSaveState = ref<'idle' | 'saving' | 'saved' | 'failed'>('idle');
const draftSaveMessage = ref('');
/** Ignore stale save-draft responses when a newer request was started */
let draftSaveSeq = 0;

// Sync step when landing with initialStep (e.g. redirect after payment)
watch(
    () => props.initialStep,
    (step) => {
        if (typeof step === 'number' && step >= 1 && step <= totalSteps) {
            currentStep.value = step;
            if (step >= 4) {
                highestStepUnlocked.value = 4;
            }
        }
    },
    { immediate: true }
);

watch(
    () => props.checkoutDraft?.currentStep,
    (cs) => {
        if (typeof cs !== 'number' || cs < 1 || cs > totalSteps) {
            return;
        }
        if (cs >= 4 && !(typeof props.initialStep === 'number' && props.initialStep >= 4)) {
            return;
        }
        highestStepUnlocked.value = Math.max(highestStepUnlocked.value, cs);
    }
);

// Success toast (top-right) when order is complete after Pay now
watch(
    () => [props.initialStep, props.completedOrder?.cartItems?.length],
    ([step, itemsLength]) => {
        if (step === 4 && itemsLength && itemsLength > 0) {
            toast('Order placed successfully!', 'success');
        }
    },
    { immediate: true }
);

const cartItems = computed(() => props.cartItems || []);
const total = computed(() => props.total || 0);
const currency = computed(() => props.currency || props.defaultCurrency || 'AED');

/** For Complete Order step: use flash completed order when cart is empty after payment */
const completeOrderItems = computed((): CompletedOrderItem[] | Array<{ id: number; title: string; description: string; price: number }> => {
    const completed = props.completedOrder?.cartItems;
    if (completed && Array.isArray(completed) && completed.length > 0) {
        return completed as CompletedOrderItem[];
    }
    return props.cartItems || [];
});
const completeOrderTotal = computed(() => {
    if (props.completedOrder && typeof props.completedOrder.total === 'number') {
        return props.completedOrder.total;
    }
    return props.total || 0;
});
const completeOrderCurrency = computed(() => {
    if (props.completedOrder?.currency) {
        return props.completedOrder.currency;
    }
    return props.currency || props.defaultCurrency || 'AED';
});
const completeOrderPackagePrice = computed(() => props.completedOrder?.packagePrice ?? null);
const completeOrderPackageDurationLabel = computed(() => props.completedOrder?.packageDurationLabel ?? null);
const completeOrderPackageExpiryFormatted = computed(() => props.completedOrder?.packageExpiryFormatted ?? null);
const walletBalance = computed(() => props.walletBalance ?? 0);
const walletCurrency = computed(() => props.walletCurrency ?? props.currency ?? props.defaultCurrency ?? 'AED');

/** Saved `user_addresses` rows; kept in sync with server props when Inertia reloads */
const existingAddressesList = ref([...(props.existingAddresses || [])]);

watch(
    () => props.existingAddresses,
    (list) => {
        existingAddressesList.value = Array.isArray(list) ? [...list] : [];
    },
    { deep: true }
);

// Pre-fill from user profile and address (same data as MySettings / Contact tab)
const checkoutData = ref({
    contactInfo: (() => {
        const contact = props.userContactInfo || {};
        const addr = props.defaultAddress || {};
        return {
            companyName: contact.companyName ?? addr.companyName ?? '',
            firstName: contact.firstName ?? addr.firstName ?? '',
            lastName: contact.lastName ?? addr.lastName ?? '',
            street: addr.street ?? '',
            postcode: addr.postcode ?? '',
            city: addr.city ?? '',
            emirate: addr.emirate ?? '',
            country: addr.country ?? 'United Arab Emirates',
        };
    })(),
    addressInfo: (() => {
        const addr = props.defaultAddress || {};
        const out: Record<string, any> = { ...addr };
        if (addr?.id) {
            out.selectedAddressId = addr.id;
        }
        return out;
    })(),
    paymentMethod: '',
});

/** Not a DB row — billing lines from step 1 / draft only; `place-order` sends `user_address_id: null`. */
const CONTACT_BILLING_VIRTUAL_ID = -1;

function pickBillingStr(
    ai: Record<string, unknown>,
    ci: Record<string, unknown>,
    key: string
): string {
    const a = ai[key];
    const c = ci[key];
    const sa = a !== undefined && a !== null ? String(a).trim() : '';
    const sc = c !== undefined && c !== null ? String(c).trim() : '';
    return sa || sc;
}

/** Copy contact billing fields into `addressInfo` when address fields are empty (step 1 often only updates contact in edge cases / draft reload). */
function syncBillingAddressFromContact() {
    const a = checkoutData.value.addressInfo as Record<string, unknown>;
    const c = checkoutData.value.contactInfo as Record<string, unknown>;
    if (a.billingAddressTab === 'new') {
        const nameKeys = ['companyName', 'firstName', 'lastName'] as const;
        const next = { ...a };
        let changed = false;
        for (const k of nameKeys) {
            const av = next[k];
            const aEmpty =
                av === undefined || av === null || (typeof av === 'string' && String(av).trim() === '');
            const cv = c[k];
            const cFull = cv !== undefined && cv !== null && String(cv).trim() !== '';
            if (aEmpty && cFull) {
                next[k] = cv;
                changed = true;
            }
        }
        if (changed) {
            checkoutData.value.addressInfo = next;
        }
        return;
    }
    const keys = ['companyName', 'firstName', 'lastName', 'street', 'postcode', 'city', 'emirate', 'country'] as const;
    const next = { ...a };
    let changed = false;
    for (const k of keys) {
        const av = next[k];
        const cv = c[k];
        const aEmpty =
            av === undefined || av === null || (typeof av === 'string' && String(av).trim() === '');
        const cFull = cv !== undefined && cv !== null && String(cv).trim() !== '';
        if (aEmpty && cFull) {
            next[k] = cv;
            changed = true;
        }
    }
    if (changed) {
        checkoutData.value.addressInfo = next;
    }
}

const billingAddressesForStep = computed(() => {
    const saved = existingAddressesList.value;
    if (saved.length > 0) {
        return saved;
    }
    const ci = checkoutData.value.contactInfo as Record<string, unknown>;
    const ai = checkoutData.value.addressInfo as Record<string, unknown>;
    const street = pickBillingStr(ai, ci, 'street');
    const city = pickBillingStr(ai, ci, 'city');
    if (!street || !city) {
        return [];
    }
    return [
        {
            id: CONTACT_BILLING_VIRTUAL_ID,
            company: pickBillingStr(ai, ci, 'companyName') || undefined,
            firstName: pickBillingStr(ai, ci, 'firstName'),
            lastName: pickBillingStr(ai, ci, 'lastName'),
            street,
            postcode: pickBillingStr(ai, ci, 'postcode'),
            city,
            emirate: pickBillingStr(ai, ci, 'emirate') || undefined,
            country: pickBillingStr(ai, ci, 'country') || 'United Arab Emirates',
        },
    ];
});

/** Map legacy / API snake_case keys onto the camelCase shape the checkout forms expect. */
function normalizeDraftLayer(raw: Record<string, unknown>): Record<string, unknown> {
    const out: Record<string, unknown> = { ...raw };
    const pairs: [camel: string, snake: string][] = [
        ['companyName', 'company_name'],
        ['firstName', 'first_name'],
        ['lastName', 'last_name'],
    ];
    for (const [camel, snake] of pairs) {
        const s = out[snake];
        const c = out[camel];
        if ((c === undefined || c === null || c === '') && s !== undefined && s !== null && s !== '') {
            out[camel] = s;
        }
        delete out[snake];
    }
    return out;
}

/** Merge session draft into local checkout state (runs on load and when Inertia passes updated props). */
function applyCheckoutDraftFromProps(d: Props['checkoutDraft']) {
    if (!d) {
        return;
    }
    if (d.contact && typeof d.contact === 'object' && !Array.isArray(d.contact)) {
        const c = normalizeDraftLayer(d.contact as Record<string, unknown>);
        checkoutData.value.contactInfo = {
            ...checkoutData.value.contactInfo,
            ...c,
        } as typeof checkoutData.value.contactInfo;
    }
    if (d.address && typeof d.address === 'object' && !Array.isArray(d.address)) {
        const a = normalizeDraftLayer(d.address as Record<string, unknown>);
        checkoutData.value.addressInfo = {
            ...checkoutData.value.addressInfo,
            ...a,
        };
    }
    if (d.paymentMethod != null && String(d.paymentMethod).trim() !== '') {
        checkoutData.value.paymentMethod = String(d.paymentMethod);
    }
    syncBillingAddressFromContact();
}

watch(
    () => props.checkoutDraft,
    (d) => applyCheckoutDraftFromProps(d),
    { deep: true, immediate: true }
);

watch(currentStep, (step) => {
    if (step === 2) {
        syncBillingAddressFromContact();
    }
});

const saveDraftNow = async () => {
    if (currentStep.value >= 4) return;
    const seq = ++draftSaveSeq;
    draftSaveState.value = 'saving';
    const payload = {
        contact_info: checkoutData.value.contactInfo,
        address_info: checkoutData.value.addressInfo,
        payment_method: checkoutData.value.paymentMethod,
        current_step: currentStep.value,
    };
    const csrfToken = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement | null)?.content;
    try {
        await axios.post('/checkout/save-draft', payload, {
            withCredentials: true,
            timeout: 15000,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
        });
        if (seq !== draftSaveSeq) return;
        draftSaveState.value = 'saved';
        draftSaveMessage.value = `Saved at ${new Date().toLocaleTimeString()}`;
    } catch (error: any) {
        if (seq !== draftSaveSeq) return;
        console.error('Failed to save checkout draft', error);
        draftSaveState.value = 'failed';
        draftSaveMessage.value = error?.response?.status
            ? `Save failed (HTTP ${error.response.status})`
            : 'Save failed';
    }
};

const persistDraftToSession = useDebounceFn(() => {
    void saveDraftNow();
}, 300);

watch(checkoutData, () => persistDraftToSession(), { deep: true });
watch(currentStep, () => persistDraftToSession());

/** Immediate persist (useDebounceFn in VueUse 12 has no .flush — call save directly). */
function flushPersistCheckoutDraft() {
    void saveDraftNow();
}

onMounted(() => {
    if (currentStep.value === 2) {
        syncBillingAddressFromContact();
    }
    window.addEventListener('pagehide', flushPersistCheckoutDraft);
    window.addEventListener('beforeunload', flushPersistCheckoutDraft);
});

onBeforeUnmount(() => {
    window.removeEventListener('pagehide', flushPersistCheckoutDraft);
    window.removeEventListener('beforeunload', flushPersistCheckoutDraft);
    flushPersistCheckoutDraft();
});

// Dummy ad product data for verification
const adProduct = computed(() => props.adProduct || {
    title: 'Iphone Airpod pro',
    image: '/assets/web/images/image 26.png',
    packages: [
        { id: 1, title: 'Top Ad', price: 190 },
        { id: 2, title: 'Pole Position', price: 290 },
        { id: 3, title: 'Gallery Ad', price: 190 }
    ]
});

const orderSummary = computed(() => {
    if (!props.cartItems || props.cartItems.length === 0) return null;

    return {
        items: props.cartItems.map(item => ({
            title: item.title,
            description: item.description,
            price: item.price,
        })),
        subtotal: props.total || 0,
        total: props.total || 0,
        currency: props.currency || props.defaultCurrency || 'AED',
    };
});

const handleContactInfoUpdate = (data: Record<string, any>) => {
    // Step 1 form has both contact and address fields; keep full shape for ContactInfoStep
    const { companyName, firstName, lastName, ...addressData } = data;
    checkoutData.value.contactInfo = { ...checkoutData.value.contactInfo, companyName, firstName, lastName, ...addressData };
    const addr = checkoutData.value.addressInfo as Record<string, unknown>;
    if (addr.billingAddressTab === 'new') {
        checkoutData.value.addressInfo = {
            ...checkoutData.value.addressInfo,
            companyName,
            firstName,
            lastName,
        };
    } else if (Object.keys(addressData).length > 0) {
        checkoutData.value.addressInfo = { ...checkoutData.value.addressInfo, ...addressData };
    }
    // Draft persists via debounced watch(checkoutData) — avoid overlapping saveDraftNow with Step 1 typing
};

const contactNamesForAddressStep = computed(() => {
    const c = checkoutData.value.contactInfo as Record<string, unknown>;
    return {
        companyName: c.companyName != null ? String(c.companyName) : '',
        firstName: c.firstName != null ? String(c.firstName) : '',
        lastName: c.lastName != null ? String(c.lastName) : '',
    };
});

const handleAddressUpdate = (data: Record<string, any>) => {
    checkoutData.value.addressInfo = data;
};

const handleSaveNewAddress = async (form: Record<string, string>) => {
    try {
        const { data } = await axios.post(route('checkout.save-address'), {
            street: form.street,
            postcode: form.postcode,
            city: form.city,
            country: form.country,
            emirate: form.emirate || null,
        });
        const newAddress = data.address;
        if (newAddress?.id) {
            existingAddressesList.value = [...existingAddressesList.value, newAddress];
            checkoutData.value.addressInfo = {
                ...form,
                selectedAddressId: newAddress.id,
                billingAddressTab: 'existing',
            };
            nextStep();
        }
    } catch (err: any) {
        const message = err?.response?.data?.message || 'Failed to save address.';
        console.error('Save address failed:', message, err);
    }
};

const handlePaymentMethodUpdate = (data: Record<string, any>) => {
    checkoutData.value.paymentMethod = data.paymentMethod || '';
};

const handleDeleteAddress = (addressId: number) => {
    // TODO: Implement delete address API call
    console.log('Delete address:', addressId);
};

const nextStep = () => {
    isNextLoading.value = true;
    setTimeout(() => {
        if (currentStep.value < totalSteps) {
            currentStep.value++;
            highestStepUnlocked.value = Math.max(highestStepUnlocked.value, currentStep.value);
        }
        isNextLoading.value = false;
        flushPersistCheckoutDraft();
    }, 600);
};

const isStepTabDisabled = (step: number) => step > highestStepUnlocked.value;

const goToStep = (step: number) => {
    if (step < 1 || step > totalSteps) return;
    if (isStepTabDisabled(step)) return;
    currentStep.value = step;
    flushPersistCheckoutDraft();
};

/** When on step 3 (payment) and user clicks Pay now with wallet: place order via API, then server redirects to thanks (step 4). */
const handlePaymentStepNext = () => {
    if (isNextLoading.value) {
        return;
    }
    if (currentStep.value !== 3) {
        nextStep();
        return;
    }
    if (checkoutData.value.paymentMethod === 'wallet') {
        const addr = checkoutData.value.addressInfo as Record<string, unknown>;
        const contact = checkoutData.value.contactInfo as Record<string, unknown>;
        const email = String(props.userContactInfo?.email ?? contact?.email ?? '');
        const phone = String(props.userContactInfo?.phone ?? addr?.phone_number ?? contact?.phone ?? '');
        const rawAddrId = addr?.selectedAddressId ?? addr?.id;
        const numAddr =
            rawAddrId !== null && rawAddrId !== undefined && rawAddrId !== ''
                ? Number(rawAddrId)
                : NaN;
        const userAddressId = Number.isFinite(numAddr) && numAddr > 0 ? numAddr : null;
        isNextLoading.value = true;
        router.post(
            route('checkout.place-order'),
            {
                payment_method: 'wallet',
                contact_info: { email, phone },
                user_address_id: userAddressId,
            },
            {
                onFinish: () => {
                    isNextLoading.value = false;
                },
            }
        );
        return;
    }
    nextStep();
};

const prevStep = () => {
    if (currentStep.value > 1) {
        currentStep.value--;
        flushPersistCheckoutDraft();
    }
};

const stepTitles = [
    'Contact Information',
    'Billing Address',
    'Payment Method',
    'Order Completed',
];

// Provide current step title to MobileHeader
const currentStepTitle = computed(() => stepTitles[currentStep.value - 1] || 'Checkout');
provide('checkoutStepTitle', currentStepTitle);
</script>
<template>

    <Head title="Checkout - Bylaa" />
    <WebLayout :show-navbar="false" :show-search="false" :box="false" full-width main-class="bg-white">
        <!-- Page Header with Gradient Background -->
        <div v-if="!isMobile" class="bg-gradient-to-r from-[#0ACF831A] to-[#A259FF1A] py-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class=" text-xlarge font-medium text-black-light ">Complete your purchase</h1>
                <!-- <Link :href="route('home')" class="text-nlarge text-gray-normal transition-colors inline-block">
                        Continue Shopping
                    </Link> -->
            </div>
        </div>

        <!-- Step Indicator (hidden on Complete Order step for both mobile and desktop) -->
        <div v-if="currentStep !== 4" class=" px-4 lg:px-8 mx-auto   py-6">
            <div class="flex mx-auto items-center justify-between lg:justify-evenly xl:justify-center xl:gap-10 xxl:gap-24  ">
                <div
                    v-for="(title, index) in stepTitles"
                    :key="index"
                    class="flex items-center"
                    :class="isStepTabDisabled(index + 1) ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'"
                    @click="goToStep(index + 1)"
                >
                    <div class="flex items-center">
                        <div :class="[
                            'w-7 h-7  rounded-full flex items-center justify-center text-sm ',
                            currentStep > index + 1
                                ? 'bgc-green text-white'
                                : currentStep === index + 1
                                    ? 'bgc-green text-white '
                                    : 'bg-gray-200 text-black-light'
                        ]">
                            <span v-if="currentStep > index + 1">✓</span>
                            <span v-else>{{ index + 1 }}</span>
                        </div>
                        <span :class="[
                            'ml-2 text-sm hidden md:block',
                            currentStep >= index + 1 ? 'text-gray-900' : 'text-gray-400'
                        ]">
                            {{ title }}
                        </span>
                    </div>
                    <div v-if="index < stepTitles.length - 1" :class="[
                        'flex-1 h-0.5 mx-4',
                        currentStep > index + 1 ? 'bg-green-600' : 'bg-gray-200'
                    ]"></div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="pb-12 lg:pb-24 px-4">
            <!-- Step 1: Contact Info -->
            <ContactInfoStep v-if="currentStep === 1" :form-data="checkoutData.contactInfo"
                :emirates="emirates || []" :countries="countries || []" :loading="isNextLoading"
                @update:form-data="handleContactInfoUpdate" @next="nextStep" />

            <!-- Step 2: Address -->
            <AddressStep v-if="currentStep === 2" :form-data="checkoutData.addressInfo"
                :contact-form-data="contactNamesForAddressStep"
                :existing-addresses="billingAddressesForStep" :emirates="emirates || []" :countries="countries || []"
                :loading="isNextLoading" @update:form-data="handleAddressUpdate" @next="nextStep" @back="prevStep"
                @delete-address="handleDeleteAddress" @save-new-address="handleSaveNewAddress" />

            <!-- Step 3: Payment Method (wallet: Pay now places order and redirects to thanks) -->
            <PaymentMethodStep v-if="currentStep === 3" :form-data="{ paymentMethod: checkoutData.paymentMethod }"
                :cart-items="cartItems" :total="total" :currency="currency" :wallet-balance="walletBalance"
                :wallet-currency="walletCurrency" :address-info="checkoutData.addressInfo as any"
                :ad-product="adProduct" :errors="(page.props as any).errors || {}" :loading="isNextLoading"
                @update:form-data="handlePaymentMethodUpdate" @next="handlePaymentStepNext" @back="prevStep"
                @change-address="prevStep" />

            <!-- Step 4: Complete Order (uses completedOrder flash when cart empty after payment) -->
            <CompleteOrderStep v-if="currentStep === 4" :items="completeOrderItems" :total="completeOrderTotal"
                :currency="completeOrderCurrency" :expiry-date="'13/04/26'"
                :package-price="completeOrderPackagePrice" :package-duration-label="completeOrderPackageDurationLabel"
                :package-expiry-formatted="completeOrderPackageExpiryFormatted" />
        </div>
    </WebLayout>
</template>
