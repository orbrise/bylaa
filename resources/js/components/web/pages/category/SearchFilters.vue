<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';
import { Dialog, DialogContent } from '@/components/ui/dialog';
import {useDeviceDetection} from '@/composables/useDeviceDetection';

const { route } = useRoute();
const { isMobile } = useDeviceDetection();
interface CustomFieldOption {
    id?: number;
    name: string;
}
interface CategoryCustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    select_option_style?: 'list' | 'block' | null;
    options?: string[] | CustomFieldOption[];
    is_required?: boolean;
    help_text?: string;
}
interface Category {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    modelValue?: boolean;
    /** When true, renders as full-page content without Dialog (for mobile filters page) */
    standalone?: boolean;
    category?: Category | null;
    customFields?: CategoryCustomField[];
    carCompanies?: CustomFieldOption[];
    initialFilters?: Record<string, unknown>;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
    standalone: false,
    category: null,
    customFields: () => [],
    carCompanies: () => [],
    initialFilters: () => ({}),
});

const emit = defineEmits<{
    'update:modelValue': [value: boolean];
    apply: [filters: Record<string, unknown>];
}>();

// Local filter state
const adsWithPicture = ref(false);
const priceMin = ref('');
const priceMax = ref('');
const attributeValues = ref<Record<string, string | number | boolean>>({});

// Price range slider (0 - 500,000 AED)
const PRICE_RANGE_MAX = 500000;
const priceMinNum = computed({
    get: () => {
        const n = parseInt(priceMin.value, 10);
        return isNaN(n) || n < 0 ? 0 : Math.min(n, PRICE_RANGE_MAX);
    },
    set: (v: number) => { priceMin.value = v <= 0 ? '' : String(v); },
});
const priceMaxNum = computed({
    get: () => {
        const n = parseInt(priceMax.value, 10);
        return isNaN(n) || n <= 0 ? PRICE_RANGE_MAX : Math.min(Math.max(n, 0), PRICE_RANGE_MAX);
    },
    set: (v: number) => { priceMax.value = v >= PRICE_RANGE_MAX ? '' : String(v); },
});
const priceRangeDisplay = computed(() => {
    const min = priceMinNum.value;
    const max = priceMaxNum.value;
    return `AED ${min.toLocaleString()} - ${max.toLocaleString()}`;
});
const priceMaxPercent = computed(() => (priceMaxNum.value / PRICE_RANGE_MAX) * 100);

function onPriceMaxSliderInput(e: Event) {
    const v = parseInt((e.target as HTMLInputElement).value, 10);
    const clamped = Math.max(0, Math.min(v, PRICE_RANGE_MAX));
    priceMax.value = clamped >= PRICE_RANGE_MAX ? '' : String(clamped);
}

// Mileage range (0 - 500,000 km) – same structure as Price
const MILEAGE_RANGE_MAX = 500000;
const mileageMin = ref('');
const mileageMax = ref('');
const mileageMinNum = computed({
    get: () => {
        const n = parseInt(mileageMin.value, 10);
        return isNaN(n) || n < 0 ? 0 : Math.min(n, MILEAGE_RANGE_MAX);
    },
    set: (v: number) => { mileageMin.value = v <= 0 ? '' : String(v); },
});
const mileageMaxNum = computed({
    get: () => {
        const n = parseInt(mileageMax.value, 10);
        return isNaN(n) || n <= 0 ? MILEAGE_RANGE_MAX : Math.min(Math.max(n, 0), MILEAGE_RANGE_MAX);
    },
    set: (v: number) => { mileageMax.value = v >= MILEAGE_RANGE_MAX ? '' : String(v); },
});
const mileageRangeDisplay = computed(() => {
    const min = mileageMinNum.value;
    const max = mileageMaxNum.value;
    return `${min.toLocaleString()} - ${max.toLocaleString()} km`;
});
const mileageMaxPercent = computed(() => (mileageMaxNum.value / MILEAGE_RANGE_MAX) * 100);

const yearRangeDisplay = computed(() => {
    const from = attributeValues.value['year_from'];
    const to = attributeValues.value['year_to'];
    if (!from && !to) return '';
    if (from && to) return `${from} – ${to}`;
    if (from) return `From ${from}`;
    return `To ${to}`;
});

function onMileageMaxSliderInput(e: Event) {
    const v = parseInt((e.target as HTMLInputElement).value, 10);
    const clamped = Math.max(0, Math.min(v, MILEAGE_RANGE_MAX));
    mileageMax.value = clamped >= MILEAGE_RANGE_MAX ? '' : String(clamped);
}

// Car models (loaded when make is selected)
const carModels = ref<Array<{ id: number; name: string }>>([]);
const carModelsLoading = ref(false);
// Accordion: which section is expanded (e.g. 'price', or custom field slug). One open at a time.
const expandedSection = ref<string | null>(null);
// Make "Show More" expanded state (mobile pill layout)
const makeShowMoreExpanded = ref(false);
const MAKE_INITIAL_VISIBLE = 8;
const visibleMakeOptions = computed(() => {
    const opts = carMakeOptions.value;
    if (makeShowMoreExpanded.value) return opts;
    return opts.slice(0, MAKE_INITIAL_VISIBLE);
});
const hasMoreMakes = computed(() => carMakeOptions.value.length > MAKE_INITIAL_VISIBLE);
function toggleMakeShowMore() {
    makeShowMoreExpanded.value = !makeShowMoreExpanded.value;
}
// Pill-style "Show More" for select fields (e.g. Body Type) – same layout as Make
const PILL_INITIAL_VISIBLE = 8;
const pillShowMoreExpanded = ref<Record<string, boolean>>({});
function togglePillShowMore(slug: string) {
    pillShowMoreExpanded.value = { ...pillShowMoreExpanded.value, [slug]: !pillShowMoreExpanded.value[slug] };
}
function getVisiblePillOptions(field: CategoryCustomField): Array<{ value: string; label: string }> {
    const opts = getSelectOptions(field);
    if (pillShowMoreExpanded.value[field.slug] || opts.length <= PILL_INITIAL_VISIBLE) return opts;
    return opts.slice(0, PILL_INITIAL_VISIBLE);
}
function hasMorePillOptions(field: CategoryCustomField): boolean {
    return getSelectOptions(field).length > PILL_INITIAL_VISIBLE;
}
function toggleSection(sectionId: string) {
    expandedSection.value = expandedSection.value === sectionId ? null : sectionId;
}
function isExpanded(sectionId: string) {
    return expandedSection.value === sectionId;
}

// Car make options: from custom field options or carCompanies
const carMakeOptions = computed(() => {
    const makeField = props.customFields?.find(f => (f.slug === 'make' || f.slug === 'car_make') && (f.type === 'car_make' || f.type === 'select'));
    if (makeField?.options && Array.isArray(makeField.options) && makeField.options.length > 0) {
        return (makeField.options as CustomFieldOption[]).map(o => typeof o === 'string' ? { name: o } : o);
    }
    return props.carCompanies || [];
});

// Selected make name -> we need company id for API; resolve from carMakeOptions (which have id when from carCompanies)
function getMakeCompanyId(makeName: string): number | null {
    if (!makeName) return null;
    const opt = carMakeOptions.value.find(o => o.name === makeName);
    return opt?.id ?? null;
}

// When make (or attribute that is make) changes, fetch car models
const makeSlug = computed(() => props.customFields?.find(f => f.type === 'car_make')?.slug ?? 'make');

/** Custom field slugs that should appear above Price on mobile (e.g. Condition) */
const CUSTOM_FIELDS_BEFORE_PRICE_MOBILE = ['condition', 'item_condition', 'item-condition'];
/** Order for vehicle filters: Make, Model, Year, then Body Type, Transmission, Fuel Type, Mileage, Color (then any others) */
const CUSTOM_FIELDS_ORDER_MOBILE = ['make', 'model', 'year', 'body-type', 'transmission', 'fuel-type', 'mileage', 'color'];

/** Order for popup (desktop/tablet): Make, Condition, Body Type, Year, Price, Fuel, Mileage, Engine Power, Transmission, Color, Engine Capacity, Number of Owners */
const modalOrderedSections = computed(() => {
    const sections: Array<{ type: 'field'; field: CategoryCustomField } | { type: 'price' } | { type: 'mileage' }> = [];
    const fields = props.customFields ?? [];
    const fieldBySlug = (slug: string) => fields.find(f => f.slug.toLowerCase() === slug.toLowerCase());
    const conditionField = fields.find(f => CUSTOM_FIELDS_BEFORE_PRICE_MOBILE.includes(f.slug.toLowerCase()));

    // 1. Make
    const makeField = fieldBySlug('make') ?? fields.find(f => f.type === 'car_make');
    if (makeField) sections.push({ type: 'field', field: makeField });
    // 2. Model (next row after Make – "Select make first" when make not selected)
    const modelField = fieldBySlug('model') ?? fields.find(f => f.type === 'car_model');
    if (modelField) sections.push({ type: 'field', field: modelField });
    // 3. Condition
    if (conditionField) sections.push({ type: 'field', field: conditionField });
    // 3. Body Type
    const bodyField = fieldBySlug('body-type');
    if (bodyField) sections.push({ type: 'field', field: bodyField });
    // 4. Year
    const yearField = fieldBySlug('year');
    if (yearField) sections.push({ type: 'field', field: yearField });
    // 5. Price
    if (props.category) sections.push({ type: 'price' });
    // 6. Fuel Type
    const fuelField = fieldBySlug('fuel-type');
    if (fuelField) sections.push({ type: 'field', field: fuelField });
    // 7. Mileage
    if (fields.some(f => f.slug === 'mileage')) sections.push({ type: 'mileage' });
    // 8. Engine Power
    const enginePowerField = fieldBySlug('engine-power');
    if (enginePowerField) sections.push({ type: 'field', field: enginePowerField });
    // 9. Transmission
    const transField = fieldBySlug('transmission');
    if (transField) sections.push({ type: 'field', field: transField });
    // 10. Color
    const colorField = fieldBySlug('color');
    if (colorField) sections.push({ type: 'field', field: colorField });
    // 11. Engine Capacity
    const engineCapField = fieldBySlug('engine-capacity');
    if (engineCapField) sections.push({ type: 'field', field: engineCapField });
    // 12. Number of Owners
    const ownersField = fieldBySlug('number-of-owners');
    if (ownersField) sections.push({ type: 'field', field: ownersField });
    // Any other fields (e.g. Model) at the end
    const includedIds = new Set(sections.filter((s): s is { type: 'field'; field: CategoryCustomField } => s.type === 'field').map(s => s.field.id));
    for (const f of fields) {
        if (!includedIds.has(f.id)) sections.push({ type: 'field', field: f });
    }
    return sections;
});
const mobileOrderedSections = computed(() => {
    const before: CategoryCustomField[] = [];
    const after: CategoryCustomField[] = [];
    for (const f of props.customFields ?? []) {
        if (CUSTOM_FIELDS_BEFORE_PRICE_MOBILE.includes(f.slug.toLowerCase())) {
            before.push(f);
        } else {
            after.push(f);
        }
    }
    // Sort "after" fields by desired order: Make, Model, Year, Body Type, Transmission, Fuel Type, Mileage, Color, then rest
    after.sort((a, b) => {
        const orderList = CUSTOM_FIELDS_ORDER_MOBILE;
        const aIdx = orderList.indexOf(a.slug.toLowerCase());
        const bIdx = orderList.indexOf(b.slug.toLowerCase());
        const aOrder = aIdx >= 0 ? aIdx : orderList.length;
        const bOrder = bIdx >= 0 ? bIdx : orderList.length;
        return aOrder - bOrder;
    });
    const sections: Array<{ type: 'field'; field: CategoryCustomField } | { type: 'price' }> = before.map(f => ({ type: 'field' as const, field: f }));
    if (props.category) {
        sections.push({ type: 'price' });
    }
    sections.push(...after.map(f => ({ type: 'field' as const, field: f })));
    return sections;
});
watch(() => attributeValues.value[makeSlug.value], async (makeName) => {
    if (!makeName) {
        carModels.value = [];
        const modelSlug = props.customFields?.find(f => f.type === 'car_model')?.slug ?? 'model';
        if (attributeValues.value[modelSlug]) {
            attributeValues.value = { ...attributeValues.value, [modelSlug]: '' };
        }
        return;
    }
    const companyId = getMakeCompanyId(String(makeName));
    if (companyId == null) {
        carModels.value = [];
        return;
    }
    carModelsLoading.value = true;
    try {
        const res = await axios.get(route('listing.car-models'), {
            params: { car_company_id: companyId },
        });
        carModels.value = res.data.carModels ?? [];
    } catch {
        carModels.value = [];
    } finally {
        carModelsLoading.value = false;
    }
    const modelSlug = props.customFields?.find(f => f.type === 'car_model')?.slug ?? 'model';
    const currentModel = attributeValues.value[modelSlug];
    if (currentModel && !carModels.value.some(m => m.name === currentModel)) {
        attributeValues.value = { ...attributeValues.value, [modelSlug]: '' };
    }
}, { immediate: true });

function syncFromInitialFilters() {
    if (!props.initialFilters) return;
    adsWithPicture.value = props.initialFilters.with_picture === true;
    priceMin.value = props.initialFilters.price_min != null ? String(props.initialFilters.price_min) : '';
    priceMax.value = props.initialFilters.price_max != null ? String(props.initialFilters.price_max) : '';
    mileageMin.value = props.initialFilters.mileage_min != null ? String(props.initialFilters.mileage_min) : '';
    mileageMax.value = props.initialFilters.mileage_max != null ? String(props.initialFilters.mileage_max) : '';
    const attrs: Record<string, string | number | boolean> = {};
    for (const [key, value] of Object.entries(props.initialFilters)) {
        if (key === 'price_min' || key === 'price_max' || key === 'with_picture' || key === 'mileage_min' || key === 'mileage_max') continue;
        attrs[key] = value as string | number | boolean;
    }
    attributeValues.value = attrs;
}

// Sync local state from initialFilters when modal opens; collapse accordion when closed
watch(() => props.modelValue, (open) => {
    if (!open) {
        expandedSection.value = null;
    } else {
        syncFromInitialFilters();
    }
});

// Standalone mode: sync from initialFilters on mount and when they change
watch(() => props.initialFilters, () => {
    if (props.standalone) syncFromInitialFilters();
}, { immediate: true, deep: true });

// Keep mileage min <= max when user types
watch([mileageMin, mileageMax], () => {
    const minN = parseInt(mileageMin.value, 10);
    const maxN = parseInt(mileageMax.value, 10);
    if (!isNaN(minN) && !isNaN(maxN) && minN > maxN) {
        mileageMax.value = String(minN);
    }
});

// Keep min <= max when user types in price inputs
watch([priceMin, priceMax], () => {
    const minN = parseInt(priceMin.value, 10);
    const maxN = parseInt(priceMax.value, 10);
    if (!isNaN(minN) && !isNaN(maxN) && minN > maxN) {
        priceMax.value = String(minN);
    }
    if (!isNaN(minN) && !isNaN(maxN) && maxN < minN) {
        priceMin.value = String(maxN);
    }
});

function setAttribute(slug: string, value: string | number | boolean) {
    attributeValues.value = { ...attributeValues.value, [slug]: value };
}

function getOptionLabel(option: string | CustomFieldOption): string {
    return typeof option === 'string' ? option : option.name;
}

function getSelectOptions(field: CategoryCustomField): Array<{ value: string; label: string }> {
    const opts = field.options;
    if (!opts || !Array.isArray(opts)) return [];
    return opts.map(o => ({
        value: typeof o === 'string' ? o : o.name,
        label: typeof o === 'string' ? o : o.name,
    }));
}

const handleReset = () => {
    adsWithPicture.value = false;
    priceMin.value = '';
    priceMax.value = '';
    mileageMin.value = '';
    mileageMax.value = '';
    attributeValues.value = {};
    makeShowMoreExpanded.value = false;
};

const handleApplyFilters = () => {
    const filters: Record<string, unknown> = {
        price_min: priceMin.value || undefined,
        price_max: priceMax.value || undefined,
        mileage_min: mileageMin.value || undefined,
        mileage_max: mileageMax.value || undefined,
        with_picture: adsWithPicture.value || undefined,
    };
    for (const [slug, value] of Object.entries(attributeValues.value)) {
        if (value !== '' && value !== undefined && value !== null) {
            filters[slug] = value;
        }
    }
    // Ensure year_from <= year_to when both are set (swap if needed for valid range)
    const yFrom = filters['year_from'];
    const yTo = filters['year_to'];
    if (yFrom != null && yTo != null && yFrom !== '' && yTo !== '') {
        const fromNum = Number(yFrom);
        const toNum = Number(yTo);
        if (!isNaN(fromNum) && !isNaN(toNum) && fromNum > toNum) {
            filters['year_from'] = toNum;
            filters['year_to'] = fromNum;
        }
    }
    // Ensure mileage_min <= mileage_max when both are set
    const mFrom = filters['mileage_min'];
    const mTo = filters['mileage_max'];
    if (mFrom != null && mTo != null && mFrom !== '' && mTo !== '') {
        const fromNum = Number(mFrom);
        const toNum = Number(mTo);
        if (!isNaN(fromNum) && !isNaN(toNum) && fromNum > toNum) {
            filters['mileage_min'] = toNum;
            filters['mileage_max'] = fromNum;
        }
    }
    emit('apply', filters);
    if (!props.standalone) {
        emit('update:modelValue', false);
    }
};
</script>

<template>
    <Dialog v-if="!standalone" :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class="w-sm p-0 border-none bg-white rounded-2xl max-h-[95vh] overflow-hidden flex flex-col">
            <div class="overflow-y-auto flex-1 p-6">
                <!-- Header (modal only) -->
                <h2 class="text-normal font-medium text-black-dark mb-4 border-b pb-3 border-grey-dark">
                    Adjust your search
                </h2>

                <!-- Ads with picture toggle -->
                <div class="flex items-center justify-between pb-3 border-b border-grey-dark">
                    <span class="text-nsmall text-black-light">Ads with picture</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" v-model="adsWithPicture" class="sr-only peer">
                        <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                            :class="adsWithPicture ? 'bgc-green' : 'bg-gray-400'">
                            <span
                                class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                                :class="adsWithPicture ? 'translate-x-4' : 'translate-x-0.5'" />
                        </div>
                    </label>
                </div>

                <!-- Modal order: Make, Condition, Body Type, Year, Price, Fuel, Mileage, Engine Power, Transmission, Color, Engine Capacity, Number of Owners -->
                <template v-for="section in modalOrderedSections" :key="section.type === 'price' ? 'modal-price' : section.type === 'mileage' ? 'modal-mileage' : `modal-${section.field.slug}-${section.field.id}`">
                    <!-- Price section -->
                    <div v-if="section.type === 'price'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection('price')"
                        >
                            <span :class="{ 'text-black-dark': isExpanded('price'), 'text-gray-400': !isExpanded('price') && !priceMin && !priceMax }">
                                {{ (priceMin || priceMax) ? priceRangeDisplay : 'Price Range' }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded('price') }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded('price')" class="pb-3 pt-0">
                            <div class="flex w-full items-center gap-2">
                                <input v-model="priceMin" type="number" min="0" step="1000" placeholder="Min"
                                    class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none" />
                                <span class="shrink-0 text-small text-gray-500">to</span>
                                <input v-model="priceMax" type="number" min="0" step="1000" placeholder="Max"
                                    class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none" />
                            </div>
                        </div>
                    </div>
                    <!-- Mileage section -->
                    <div v-else-if="section.type === 'mileage'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection('mileage')"
                        >
                            <span :class="{ 'text-black-dark': isExpanded('mileage'), 'text-gray-400': !isExpanded('mileage') && !mileageMin && !mileageMax }">
                                {{ (mileageMin || mileageMax) ? mileageRangeDisplay : 'Mileage Range' }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded('mileage') }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded('mileage')" class="pb-3 pt-0">
                            <div class="flex w-full items-center gap-2">
                                <input v-model="mileageMin" type="number" min="0" step="1000" placeholder="Min"
                                    class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none" />
                                <span class="shrink-0 text-small text-gray-500">to</span>
                                <input v-model="mileageMax" type="number" min="0" step="1000" placeholder="Max"
                                    class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none" />
                            </div>
                        </div>
                    </div>
                    <!-- Custom field (section.type === 'field') -->
                    <template v-else-if="section.type === 'field'">
                    <div v-if="section.field.type === 'text'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                        <input
                            :value="attributeValues[section.field.slug] ?? ''"
                            @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value)"
                            type="text"
                            :placeholder="section.field.help_text || section.field.name"
                            class="w-full rounded-sm   text-small text-black-dark placeholder-gray-400 focus:outline-none"
                        />
                    </div>
                    <!-- Year: From/To range (slug === 'year') -->
                    <div v-else-if="section.field.type === 'number' && section.field.slug === 'year'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection('year')"
                        >
                            <span :class="{ 'text-black-dark': isExpanded('year'), 'text-gray-400': !isExpanded('year') && !attributeValues['year_from'] && !attributeValues['year_to'] }">
                                {{ yearRangeDisplay || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded('year') }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded('year')" class="pb-3 pt-0">
                            <div class="flex gap-2">
                                <div class="flex-1 min-w-0">
                                    <label class="block text-nsmall text-black-light mb-1">From</label>
                                    <input
                                        :value="attributeValues['year_from'] ?? ''"
                                        @input="setAttribute('year_from', ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                                        type="number"
                                        placeholder="Any"
                                        min="1900"
                                        :max="new Date().getFullYear() + 1"
                                        class="w-full rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                                    />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <label class="block text-nsmall text-black-light mb-1">To</label>
                                    <input
                                        :value="attributeValues['year_to'] ?? ''"
                                        @input="setAttribute('year_to', ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                                        type="number"
                                        placeholder="Any"
                                        min="1900"
                                        :max="new Date().getFullYear() + 1"
                                        class="w-full rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Engine Capacity & Number of Owners: collapsible with arrow -->
                    <div v-else-if="section.field.type === 'number' && (section.field.slug === 'engine-capacity' || section.field.slug === 'number-of-owners')" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                            <input :value="attributeValues[section.field.slug] ?? ''"
                                @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                                type="number" :placeholder="section.field.help_text || section.field.name"
                                class="w-full rounded-sm py-1.5 text-small text-black-dark placeholder-gray-400 border-none outline-none focus:outline-none focus:ring-0 bg-transparent" />
                        </div>
                    </div>
                    <!-- Number: direct input (no accordion) – mileage has dedicated section -->
                    <div v-else-if="section.field.type === 'number' && section.field.slug !== 'mileage'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                        <input
                            :value="attributeValues[section.field.slug] ?? ''"
                            @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                            type="number"
                            :placeholder="section.field.help_text || section.field.name"
                            class="w-full rounded-sm   text-small text-black-dark placeholder-gray-400 focus:outline-none"
                        />
                    </div>
                    <!-- Date: direct input (no accordion) -->
                    <div v-else-if="section.field.type === 'date'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                        <input
                            :value="attributeValues[section.field.slug] ?? ''"
                            @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value)"
                            type="date"
                            class="w-full rounded-sm px-3 py-1.5 text-small text-black-dark focus:outline-none"
                        />
                    </div>
                    <!-- Car Make: accordion row, options listed below when expanded -->
                    <div v-else-if="section.field.type === 'car_make'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light  transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ attributeValues[section.field.slug] || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(section.field.slug, '')"
                                class="w-full text-left px-3 py-2 text-small text-gray-500  rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in carMakeOptions"
                                :key="getOptionLabel(opt)"
                                type="button"
                                @click.stop="setAttribute(section.field.slug, getOptionLabel(opt)); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark  rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === getOptionLabel(opt) }">
                                {{ getOptionLabel(opt) }}
                            </button>
                        </div>
                    </div>
                    <!-- Car Model: accordion row -->
                    <div v-else-if="section.field.type === 'car_model'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
                            :disabled="!attributeValues[makeSlug]"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ carModelsLoading ? 'Loading...' : (attributeValues[section.field.slug] || (attributeValues[makeSlug] ? section.field.name : `Select ${makeSlug} first`)) }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500  rounded-sm">
                                All
                            </button>
                            <button
                                v-for="m in carModels"
                                :key="m.id"
                                type="button"
                                @click.stop="setAttribute(section.field.slug, m.name); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark  rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === m.name }">
                                {{ m.name }}
                            </button>
                        </div>
                    </div>
                    <!-- Body Type: same list layout as Make (modal/tablet/desktop only) -->
                    <div v-else-if="section.field.slug === 'body-type' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ attributeValues[section.field.slug] || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in getSelectOptions(section.field)"
                                :key="opt.value"
                                type="button"
                                @click.stop="setAttribute(section.field.slug, opt.value); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === opt.value }">
                                {{ opt.label }}
                            </button>
                        </div>
                    </div>
                    <!-- Fuel Type: same list layout as Make (modal/tablet/desktop only) -->
                    <div v-else-if="section.field.slug === 'fuel-type' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ attributeValues[section.field.slug] || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in getSelectOptions(section.field)"
                                :key="opt.value"
                                type="button"
                                @click.stop="setAttribute(section.field.slug, opt.value); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === opt.value }">
                                {{ opt.label }}
                            </button>
                        </div>
                    </div>
                    <!-- Transmission: same block style as Condition -->
                    <div v-else-if="section.field.slug === 'transmission' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ attributeValues[section.field.slug] || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="setAttribute(section.field.slug, '')"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="!attributeValues[section.field.slug] ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200'">
                                    All
                                </button>
                                <button v-for="opt in getSelectOptions(section.field)" :key="opt.value" type="button"
                                    @click="setAttribute(section.field.slug, opt.value)"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="attributeValues[section.field.slug] === opt.value ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200'">
                                    {{ opt.label }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Select: block style = collapsible grid of blocks; list style = collapsible list (fuel-type has dedicated block above) -->
                    <div v-else-if="section.field.type === 'select' && section.field.options && section.field.slug !== 'fuel-type'" class="border-b border-grey-dark">
                        <!-- Header row (same for both): click to expand/collapse -->
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection(section.field.slug)"
                        >
                            <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                                {{ attributeValues[section.field.slug] || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Block style: grid of option blocks (collapsed by default) -->
                        <div v-show="isExpanded(section.field.slug)" v-if="(section.field.select_option_style || 'list') === 'block'" class="pb-3 pt-0">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    @click="setAttribute(section.field.slug, '')"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="!attributeValues[section.field.slug] ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200'"
                                >
                                    All
                                </button>
                                <button
                                    v-for="opt in getSelectOptions(section.field)"
                                    :key="opt.value"
                                    type="button"
                                    @click="setAttribute(section.field.slug, opt.value)"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="attributeValues[section.field.slug] === opt.value ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200'"
                                >
                                    {{ opt.label }}
                                </button>
                            </div>
                        </div>
                        <!-- List style: vertical list of options (collapsed by default) -->
                        <div v-show="isExpanded(section.field.slug)" v-else class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in getSelectOptions(section.field)"
                                :key="opt.value"
                                type="button"
                                @click.stop="setAttribute(section.field.slug, opt.value); toggleSection(section.field.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === opt.value }">
                                {{ opt.label }}
                            </button>
                        </div>
                    </div>
                    <!-- Boolean / Checkbox: keep as single row with toggle (no accordion) -->
                    <div v-else-if="section.field.type === 'boolean' || section.field.type === 'checkbox'"
                        class="py-3 border-b border-grey-dark flex items-center justify-between">
                        <span class="text-nsmall text-black-light">{{ section.field.name }}</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                :checked="attributeValues[section.field.slug] === true"
                                @change="setAttribute(section.field.slug, ($event.target as HTMLInputElement).checked ? true : false)"
                                class="sr-only peer"
                            />
                            <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                                :class="attributeValues[section.field.slug] === true ? 'bgc-green' : 'bg-gray-400'">
                                <span
                                    class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                                    :class="attributeValues[section.field.slug] === true ? 'translate-x-4' : 'translate-x-0.5'" />
                            </div>
                        </label>
                    </div>
                    </template>
                </template>

                <!-- Action buttons -->
                <div class="flex gap-3 mt-6 pt-5 pb-2  border-grey-dark">
                    <button @click="handleReset"
                        class="flex-1 py-1.5 text-small text-black-light bg-white border border-grey-dark rounded-sm  transition-colors">
                        Reset
                    </button>
                    <button @click="handleApplyFilters"
                        class="flex-1 py-1.5 text-small text-white bgc-blue rounded-sm transition-colors">
                        Apply Filters
                    </button>
                </div>
            </div>
        </DialogContent>
    </Dialog>
    <!-- Standalone: full-page content (no Dialog, no internal header) -->
    <div v-else class="overflow-y-auto flex-1 p-4 md:p-6 bg-white min-h-screen">

        <div class="flex items-center justify-between pb-3 border-b border-grey-dark">
            <span class="text-nsmall text-black-light">Ads with picture</span>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" v-model="adsWithPicture" class="sr-only peer">
                <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                    :class="adsWithPicture ? 'bgc-green' : 'bg-gray-400'">
                    <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                        :class="adsWithPicture ? 'translate-x-4' : 'translate-x-0.5'" />
                </div>
            </label>
        </div>
        <!-- Mobile order: Condition above Price, then rest of custom fields -->
        <template v-for="section in mobileOrderedSections" :key="section.type === 'price' ? 'standalone-price' : `standalone-${section.field.slug}-${section.field.id}`">
            <!-- Price section -->
            <div v-if="section.type === 'price'" class="border-b border-grey-dark">
                <button
                    type="button"
                    class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection('price')"
                >
                    <span :class="{ 'text-black-dark': isExpanded('price'), 'text-gray-400': !isExpanded('price') && !priceMin && !priceMax }">
                        Price Range
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded('price') }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded('price')" class="pb-3 pt-0">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-nsmall text-blue">{{ priceRangeDisplay }}</span>
                    </div>
                    <div class="relative h-2 mb-3">
                        <div class="absolute inset-0 bg-gray-200/50 rounded-full" />
                        <div class="absolute h-2  rounded-full pointer-events-none"
                            :style="{ left: '0%', right: (100 - priceMaxPercent) + '%' }" />
                        <input type="range" min="0" :max="PRICE_RANGE_MAX" step="1000"
                            :value="priceMaxNum" @input="onPriceMaxSliderInput"
                            class="price-range-input absolute inset-0 w-full h-2 bg-transparent appearance-none cursor-pointer" />
                    </div>
                    <div class="flex w-full items-center gap-2">
                        <input v-model="priceMin" type="number" min="0" step="1000" placeholder="Min"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:outline-none" />
                        <span class="shrink-0 text-small text-gray-500">to</span>
                        <input v-model="priceMax" type="number" min="0" step="1000" placeholder="Max"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:outline-none" />
                    </div>
                </div>
            </div>
            <!-- Custom field -->
            <template v-else-if="section.type === 'field'">
            <div v-if="section.field.type === 'text'" class="py-3 border-b border-grey-dark">
                <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                <input :value="attributeValues[section.field.slug] ?? ''"
                    @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value)"
                    type="text" :placeholder="section.field.help_text || section.field.name"
                    class="w-full rounded-sm py-1.5 text-small text-black-dark placeholder-gray-400 focus:outline-none" />
            </div>
            <!-- Year: From/To range (slug === 'year') -->
            <div v-else-if="section.field.type === 'number' && section.field.slug === 'year'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                            @click="toggleSection('year')"
                        >
                            <span :class="{ 'text-black-dark': isExpanded('year'), 'text-gray-400': !isExpanded('year') && !attributeValues['year_from'] && !attributeValues['year_to'] }">
                                {{ yearRangeDisplay || section.field.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded('year') }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded('year')" class="pb-3 pt-0">
                            <div class="flex gap-2">
                                <div class="flex-1 min-w-0">
                                    <label class="block text-nsmall text-black-light mb-1">From</label>
                                    <input
                                        :value="attributeValues['year_from'] ?? ''"
                                        @input="setAttribute('year_from', ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                                        type="number"
                                        placeholder="Any"
                                        min="1900"
                                        :max="new Date().getFullYear() + 1"
                                        class="w-full rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                                    />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <label class="block text-nsmall text-black-light mb-1">To</label>
                                    <input
                                        :value="attributeValues['year_to'] ?? ''"
                                        @input="setAttribute('year_to', ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                                        type="number"
                                        placeholder="Any"
                                        min="1900"
                                        :max="new Date().getFullYear() + 1"
                                        class="w-full rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
            <!-- Mileage: same as Price (range slider + min/max inputs) -->
            <div v-else-if="section.field.slug === 'mileage' && section.field.type === 'number'" class="border-b border-grey-dark">
                <button
                    type="button"
                    class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection('mileage')"
                >
                    <span :class="{ 'text-black-dark': isExpanded('mileage'), 'text-gray-400': !isExpanded('mileage') && !mileageMin && !mileageMax }">
                        Mileage (KM)
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded('mileage') }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded('mileage')" class="pb-3 pt-0">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-nsmall text-blue">{{ mileageRangeDisplay }}</span>
                    </div>
                    <div class="relative h-2 mb-3">
                        <div class="absolute inset-0 bg-gray-200/50 rounded-full" />
                        <div class="absolute h-2  rounded-full pointer-events-none"
                            :style="{ left: '0%', right: (100 - mileageMaxPercent) + '%' }" />
                        <input type="range" min="0" :max="MILEAGE_RANGE_MAX" step="1000"
                            :value="mileageMaxNum" @input="onMileageMaxSliderInput"
                            class="price-range-input absolute inset-0 w-full h-2 bg-transparent appearance-none cursor-pointer" />
                    </div>
                    <div class="flex w-full items-center gap-2">
                        <input v-model="mileageMin" type="number" min="0" step="1000" placeholder="Min"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:outline-none" />
                        <span class="shrink-0 text-small text-gray-500">to</span>
                        <input v-model="mileageMax" type="number" min="0" step="1000" placeholder="Max"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:outline-none" />
                    </div>
                </div>
            </div>
            <!-- Engine Capacity & Number of Owners: collapsible with arrow -->
            <div v-else-if="section.field.type === 'number' && (section.field.slug === 'engine-capacity' || section.field.slug === 'number-of-owners')" class="border-b border-grey-dark">
                <button
                    type="button"
                    class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)"
                >
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                        {{ section.field.name }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-1 pt-0">
                    <input :value="attributeValues[section.field.slug] ?? ''"
                        @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                        type="number" :placeholder="section.field.help_text || section.field.name"
                        class="w-full rounded-sm  text-small text-black-dark placeholder-gray-400 border-none outline-none focus:outline-none focus:ring-0 bg-transparent" />
                </div>
            </div>
            <div v-else-if="section.field.type === 'number'" class="pt-3 pb-1 border-b border-grey-dark">
                <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                <input :value="attributeValues[section.field.slug] ?? ''"
                    @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                    type="number" :placeholder="section.field.help_text || section.field.name"
                    class="w-full rounded-sm   text-small text-black-dark placeholder-gray-400 focus:outline-none" />
            </div>
            <div v-else-if="section.field.type === 'date'" class="py-3 border-b border-grey-dark">
                <label class="block text-nsmall text-black-light mb-1.5">{{ section.field.name }}</label>
                <input :value="attributeValues[section.field.slug] ?? ''"
                    @input="setAttribute(section.field.slug, ($event.target as HTMLInputElement).value)"
                    type="date" class="w-full rounded-sm px-3 py-1.5 text-small text-black-dark focus:outline-none" />
            </div>
            <div v-else-if="section.field.type === 'car_make'" class="border-b border-grey-dark">
                <button type="button" class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                        {{ attributeValues[section.field.slug] || section.field.name }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="setAttribute(section.field.slug, '')"
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-small transition-colors border"
                            :class="!attributeValues[section.field.slug] ? 'bg-blue-50 text-blue border-gray-normal  ' : ' text-pcity border-gray-normal'">
                            All
                        </button>
                        <button v-for="opt in visibleMakeOptions" :key="getOptionLabel(opt)" type="button"
                            @click="setAttribute(section.field.slug, getOptionLabel(opt))"
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-small transition-colors border"
                            :class="attributeValues[section.field.slug] === getOptionLabel(opt) ? 'bg-blue-50 text-blue border-gray-normal rounded-full  ' : ' text-pcity border-gray-normal'">
                            {{ getOptionLabel(opt) }}
                        </button>
                    </div>
                    <button v-if="hasMoreMakes" type="button"
                        @click="toggleMakeShowMore"
                        class="mt-2 flex items-center gap-1 text-small text-blue">
                        {{ makeShowMoreExpanded ? 'Show Less' : 'Show More' }}
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': makeShowMoreExpanded }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Body Type: same pill layout as Make -->
            <div v-else-if="section.field.slug === 'body-type' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                <button type="button" class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                        {{ attributeValues[section.field.slug] || section.field.name }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="setAttribute(section.field.slug, '')"
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-small transition-colors border"
                            :class="!attributeValues[section.field.slug] ? 'bg-blue-50 text-blue border-gray-normal  ' : ' text-pcity border-gray-normal'">
                            All
                        </button>
                        <button v-for="opt in getVisiblePillOptions(section.field)" :key="opt.value" type="button"
                            @click="setAttribute(section.field.slug, opt.value)"
                            class="inline-flex items-center px-3 py-1.5 rounded-full text-small transition-colors border"
                            :class="attributeValues[section.field.slug] === opt.value ? 'bg-blue-50 text-blue border-gray-normal rounded-full  ' : ' text-pcity border-gray-normal'">
                            {{ opt.label }}
                        </button>
                    </div>
                    <button v-if="hasMorePillOptions(section.field)" type="button"
                        @click="togglePillShowMore(section.field.slug)"
                        class="mt-2 flex items-center gap-1 text-small text-blue">
                        {{ pillShowMoreExpanded[section.field.slug] ? 'Show Less' : 'Show More' }}
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': pillShowMoreExpanded[section.field.slug] }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Fuel Type: pill grid with collapse -->
            <div v-else-if="section.field.slug === 'fuel-type' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                <button type="button" class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                        {{ attributeValues[section.field.slug] || section.field.name }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="setAttribute(section.field.slug, '')"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-full text-small transition-colors border border-gray-normal bg-white"
                            :class="!attributeValues[section.field.slug] ? 'text-pcity border-gray-normal' : 'text-pcity'">
                            All
                        </button>
                        <button v-for="opt in getSelectOptions(section.field)" :key="opt.value" type="button"
                            @click="setAttribute(section.field.slug, opt.value)"
                            class="inline-flex items-center justify-center px-4 py-2 rounded-full text-small transition-colors border border-gray-normal bg-white"
                            :class="attributeValues[section.field.slug] === opt.value ? 'border-gray-normal text-pcity' : 'border-gray-normal text-pcity'">
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </div>
            <!-- Transmission: same block style as Condition -->
            <div v-else-if="section.field.slug === 'transmission' && section.field.type === 'select' && section.field.options" class="border-b border-grey-dark">
                <button type="button" class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">
                        {{ attributeValues[section.field.slug] || section.field.name }}
                    </span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="setAttribute(section.field.slug, '')"
                            class="inline-flex items-center justify-center  py-1.5 rounded-md text-small transition-colors border"
                            :class="!attributeValues[section.field.slug] ? 'bg-[#FF7262] md:bg-[#0BC47D] text-white border-transparent w-24 ' :  ' bg-white text-pcity border-gray-normal'">
                            All
                        </button>
                        <button v-for="opt in getSelectOptions(section.field)" :key="opt.value" type="button"
                            @click="setAttribute(section.field.slug, opt.value)"
                            class="inline-flex items-center justify-center  py-1.5 rounded-md text-small transition-colors border"
                            :class="attributeValues[section.field.slug] === opt.value ? 'bg-[#FF7262] md:bg-[#0BC47D] text-white border-transparent  ' : 'w-24 bg-white text-pcity border-gray-normal'">
                            {{ opt.label }}
                        </button>
                    </div>
                </div>
            </div>
            <div v-else-if="section.field.type === 'car_model'" class="border-b border-grey-dark">
                <button type="button" class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
                    :disabled="!attributeValues[makeSlug]" @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">{{ carModelsLoading ? 'Loading...' : (attributeValues[section.field.slug] || (attributeValues[makeSlug] ? section.field.name : `Select ${makeSlug} first`)) }}</span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                    <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)" class="w-full text-left px-3 py-2 text-small text-gray-500 rounded-sm">All</button>
                    <button v-for="m in carModels" :key="m.id" type="button"
                        @click.stop="setAttribute(section.field.slug, m.name); toggleSection(section.field.slug)"
                        class="w-full text-left px-3 py-2 text-small text-black-dark rounded-sm"
                        :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === m.name }">{{ m.name }}</button>
                </div>
            </div>
            <div v-else-if="section.field.type === 'select' && section.field.options && section.field.slug !== 'fuel-type'" class="border-b border-grey-dark">
                <button type="button" class="w-full flex  items-center justify-between py-3 text-left text-nsmall text-black-light transition-colors"
                    @click="toggleSection(section.field.slug)">
                    <span :class="{ 'text-black-dark': isExpanded(section.field.slug), 'text-gray-400': !isExpanded(section.field.slug) && !attributeValues[section.field.slug] }">{{ attributeValues[section.field.slug] || section.field.name }}</span>
                    <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200" :class="{ 'rotate-180': isExpanded(section.field.slug) }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div v-show="isExpanded(section.field.slug)" v-if="(section.field.select_option_style || 'list') === 'block'" class="pb-3 pt-0">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="setAttribute(section.field.slug, '')"
                            class="inline-flex items-center justify-center  py-1.5 rounded-md text-small transition-colors border"
                            :class="!attributeValues[section.field.slug] ? 'bg-[#FF7262] md:bg-[#0BC47D] text-white border-transparent w-25  ' : ' bg-white text-pcity border-gray-normal'">All</button>
                        <button v-for="opt in getSelectOptions(section.field)" :key="opt.value" type="button" @click="setAttribute(section.field.slug, opt.value)"
                            class="inline-flex items-center justify-center  py-1.5 rounded-md text-small transition-colors border"
                            :class="attributeValues[section.field.slug] === opt.value ?  '  bg-[#FF7262] md:bg-[#0BC47D] text-white border-transparent' : 'w-25  bg-white text-pcity border-gray-normal'">{{ opt.label }}</button>
                    </div>
                </div>
                <div v-show="isExpanded(section.field.slug)" v-else class="pb-3 pt-0 max-h-60 overflow-y-auto">
                    <button type="button" @click.stop="setAttribute(section.field.slug, ''); toggleSection(section.field.slug)" class="w-full text-left px-3 py-2 text-small text-gray-500 rounded-sm">All</button>
                    <button v-for="opt in getSelectOptions(section.field)" :key="opt.value" type="button"
                        @click.stop="setAttribute(section.field.slug, opt.value); toggleSection(section.field.slug)"
                        class="w-full text-left px-3 py-2 text-small text-black-dark rounded-sm"
                        :class="{ 'bg-gray-100 font-medium': attributeValues[section.field.slug] === opt.value }">{{ opt.label }}</button>
                </div>
            </div>
            <div v-else-if="section.field.type === 'boolean' || section.field.type === 'checkbox'"
                class="py-3 border-b border-grey-dark flex items-center justify-between">
                <span class="text-nsmall text-black-light">{{ section.field.name }}</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" :checked="attributeValues[section.field.slug] === true"
                        @change="setAttribute(section.field.slug, ($event.target as HTMLInputElement).checked ? true : false)" class="sr-only peer" />
                    <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                        :class="attributeValues[section.field.slug] === true ? 'bgc-green' : 'bg-gray-400'">
                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                            :class="attributeValues[section.field.slug] === true ? 'translate-x-4' : 'translate-x-0.5'" />
                    </div>
                </label>
            </div>
            </template>
        </template>
        <div class="flex gap-3  pt-5 pb-14 md:pb-2 border-grey-dark">
            <button @click="handleReset" class="flex-1 py-1.5 text-small text-black-light bg-white border border-grey-dark rounded-md transition-colors">Reset</button>
            <button @click="handleApplyFilters" class="flex-1 py-1.5 text-small text-white bg-[#FF7262] md:bg-[#237CCA] rounded-md transition-colors">Apply Filters</button>
        </div>
    </div>
</template>

<style scoped>
.price-range-input::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 1rem;
    height: 1rem;
    border-radius: 9999px;
    background: #3b82f6;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
.price-range-input::-webkit-slider-runnable-track {
    background: transparent;
}
.price-range-input::-moz-range-thumb {
    width: 1rem;
    height: 1rem;
    border-radius: 9999px;
    background: #3b82f6;
    border: 0;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
}
.price-range-input::-moz-range-track {
    background: transparent;
}
</style>
