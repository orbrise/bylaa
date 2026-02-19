<script setup lang="ts">
import { ref, watch, computed } from 'vue';
import axios from 'axios';
import { useRoute } from '@/composables/useRoute';
import { Dialog, DialogContent } from '@/components/ui/dialog';

const { route } = useRoute();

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
    category?: Category | null;
    customFields?: CategoryCustomField[];
    carCompanies?: CustomFieldOption[];
    initialFilters?: Record<string, unknown>;
}

const props = withDefaults(defineProps<Props>(), {
    modelValue: false,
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

// Car models (loaded when make is selected)
const carModels = ref<Array<{ id: number; name: string }>>([]);
const carModelsLoading = ref(false);
// Accordion: which section is expanded (e.g. 'price', or custom field slug). One open at a time.
const expandedSection = ref<string | null>(null);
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

// Sync local state from initialFilters when modal opens; collapse accordion when closed
watch(() => props.modelValue, (open) => {
    if (!open) {
        expandedSection.value = null;
    } else if (props.initialFilters) {
        adsWithPicture.value = props.initialFilters.with_picture === true;
        priceMin.value = props.initialFilters.price_min != null ? String(props.initialFilters.price_min) : '';
        priceMax.value = props.initialFilters.price_max != null ? String(props.initialFilters.price_max) : '';
        const attrs: Record<string, string | number | boolean> = {};
        for (const [key, value] of Object.entries(props.initialFilters)) {
            if (key === 'price_min' || key === 'price_max' || key === 'with_picture') continue;
            attrs[key] = value as string | number | boolean;
        }
        attributeValues.value = attrs;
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
    attributeValues.value = {};
};

const handleApplyFilters = () => {
    const filters: Record<string, unknown> = {
        price_min: priceMin.value || undefined,
        price_max: priceMax.value || undefined,
        with_picture: adsWithPicture.value || undefined,
    };
    for (const [slug, value] of Object.entries(attributeValues.value)) {
        if (value !== '' && value !== undefined && value !== null) {
            filters[slug] = value;
        }
    }
    emit('apply', filters);
    emit('update:modelValue', false);
};
</script>

<template>
    <Dialog :open="modelValue" @update:open="(val: boolean) => emit('update:modelValue', val)">
        <DialogContent class="w-sm p-0 border-none bg-white rounded-2xl max-h-[95vh] overflow-hidden flex flex-col">
            <div class="overflow-y-auto flex-1 p-6">
                <!-- Header -->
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

                <!-- Price: min – to – max (like reference design) -->
                <div v-if="category" class="py-3 border-b border-grey-dark">
                    <label class="block text-nsmall text-black-light mb-1.5">Price (AED)</label>
                    <div class="flex w-full items-center gap-2">
                        <input
                            v-model="priceMin"
                            type="number"
                            min="0"
                            step="1"
                            placeholder="min"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                        />
                        <span class="shrink-0 text-small text-gray-500">to</span>
                        <input
                            v-model="priceMax"
                            type="number"
                            min="0"
                            step="1"
                            placeholder="max"
                            class="flex-1 min-w-0 w-0 rounded px-3 py-1.5 text-small text-black-dark placeholder-gray-400 border border-gray-200 bg-white focus:border-blue-500 focus:outline-none"
                        />
                    </div>
                </div>

                <!-- Dynamic custom fields: inputs direct, select options with accordion -->
                <template v-for="customField in customFields" :key="`${customField.slug}-${customField.id}`">
                    <!-- Text: direct input (no accordion) -->
                    <div v-if="customField.type === 'text'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ customField.name }}</label>
                        <input
                            :value="attributeValues[customField.slug] ?? ''"
                            @input="setAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                            type="text"
                            :placeholder="customField.help_text || customField.name"
                            class="w-full rounded-sm px-3 py-1.5 text-small text-black-dark placeholder-gray-400 focus:outline-none"
                        />
                    </div>
                    <!-- Number: direct input (no accordion) -->
                    <div v-else-if="customField.type === 'number'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ customField.name }}</label>
                        <input
                            :value="attributeValues[customField.slug] ?? ''"
                            @input="setAttribute(customField.slug, ($event.target as HTMLInputElement).value ? Number(($event.target as HTMLInputElement).value) : '')"
                            type="number"
                            :placeholder="customField.help_text || customField.name"
                            class="w-full rounded-sm px-3 py-1.5 text-small text-black-dark placeholder-gray-400 focus:outline-none"
                        />
                    </div>
                    <!-- Date: direct input (no accordion) -->
                    <div v-else-if="customField.type === 'date'" class="py-3 border-b border-grey-dark">
                        <label class="block text-nsmall text-black-light mb-1.5">{{ customField.name }}</label>
                        <input
                            :value="attributeValues[customField.slug] ?? ''"
                            @input="setAttribute(customField.slug, ($event.target as HTMLInputElement).value)"
                            type="date"
                            class="w-full rounded-sm px-3 py-1.5 text-small text-black-dark focus:outline-none"
                        />
                    </div>
                    <!-- Car Make: accordion row, options listed below when expanded -->
                    <div v-else-if="customField.type === 'car_make'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light hover:bg-gray-50/50 transition-colors"
                            @click="toggleSection(customField.slug)"
                        >
                            <span :class="{ 'text-gray-400': !attributeValues[customField.slug] }">
                                {{ attributeValues[customField.slug] || customField.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(customField.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(customField.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(customField.slug, '')"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 hover:bg-gray-50 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in carMakeOptions"
                                :key="getOptionLabel(opt)"
                                type="button"
                                @click.stop="setAttribute(customField.slug, getOptionLabel(opt)); toggleSection(customField.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark hover:bg-gray-50 rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[customField.slug] === getOptionLabel(opt) }">
                                {{ getOptionLabel(opt) }}
                            </button>
                        </div>
                    </div>
                    <!-- Car Model: accordion row -->
                    <div v-else-if="customField.type === 'car_model'" class="border-b border-grey-dark">
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light hover:bg-gray-50/50 transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
                            :disabled="!attributeValues[makeSlug]"
                            @click="toggleSection(customField.slug)"
                        >
                            <span :class="{ 'text-gray-400': !attributeValues[customField.slug] }">
                                {{ carModelsLoading ? 'Loading...' : (attributeValues[customField.slug] || (attributeValues[makeSlug] ? customField.name : `Select ${makeSlug} first`)) }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(customField.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div v-show="isExpanded(customField.slug)" class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(customField.slug, ''); toggleSection(customField.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 hover:bg-gray-50 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="m in carModels"
                                :key="m.id"
                                type="button"
                                @click.stop="setAttribute(customField.slug, m.name); toggleSection(customField.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark hover:bg-gray-50 rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[customField.slug] === m.name }">
                                {{ m.name }}
                            </button>
                        </div>
                    </div>
                    <!-- Select: block style = collapsible grid of blocks; list style = collapsible list -->
                    <div v-else-if="customField.type === 'select' && customField.options" class="border-b border-grey-dark">
                        <!-- Header row (same for both): click to expand/collapse -->
                        <button
                            type="button"
                            class="w-full flex items-center justify-between py-3 text-left text-nsmall text-black-light hover:bg-gray-50/50 transition-colors"
                            @click="toggleSection(customField.slug)"
                        >
                            <span :class="{ 'text-gray-400': !attributeValues[customField.slug] }">
                                {{ attributeValues[customField.slug] || customField.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-200"
                                :class="{ 'rotate-180': isExpanded(customField.slug) }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <!-- Block style: grid of option blocks (collapsed by default) -->
                        <div v-show="isExpanded(customField.slug)" v-if="(customField.select_option_style || 'list') === 'block'" class="pb-3 pt-0">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    @click="setAttribute(customField.slug, '')"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="!attributeValues[customField.slug] ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200 hover:bg-gray-50'"
                                >
                                    All
                                </button>
                                <button
                                    v-for="opt in getSelectOptions(customField)"
                                    :key="opt.value"
                                    type="button"
                                    @click="setAttribute(customField.slug, opt.value)"
                                    class="inline-flex items-center px-3 py-1.5 rounded-md text-small transition-colors border"
                                    :class="attributeValues[customField.slug] === opt.value ? 'bgc-green text-white border-transparent' : 'bg-white text-black-dark border-gray-200 hover:bg-gray-50'"
                                >
                                    {{ opt.label }}
                                </button>
                            </div>
                        </div>
                        <!-- List style: vertical list of options (collapsed by default) -->
                        <div v-show="isExpanded(customField.slug)" v-else class="pb-3 pt-0 max-h-60 overflow-y-auto">
                            <button type="button" @click.stop="setAttribute(customField.slug, ''); toggleSection(customField.slug)"
                                class="w-full text-left px-3 py-2 text-small text-gray-500 hover:bg-gray-50 rounded-sm">
                                All
                            </button>
                            <button
                                v-for="opt in getSelectOptions(customField)"
                                :key="opt.value"
                                type="button"
                                @click.stop="setAttribute(customField.slug, opt.value); toggleSection(customField.slug)"
                                class="w-full text-left px-3 py-2 text-small text-black-dark hover:bg-gray-50 rounded-sm"
                                :class="{ 'bg-gray-100 font-medium': attributeValues[customField.slug] === opt.value }">
                                {{ opt.label }}
                            </button>
                        </div>
                    </div>
                    <!-- Boolean / Checkbox: keep as single row with toggle (no accordion) -->
                    <div v-else-if="customField.type === 'boolean' || customField.type === 'checkbox'"
                        class="py-3 border-b border-grey-dark flex items-center justify-between">
                        <span class="text-nsmall text-black-light">{{ customField.name }}</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                :checked="attributeValues[customField.slug] === true"
                                @change="setAttribute(customField.slug, ($event.target as HTMLInputElement).checked ? true : false)"
                                class="sr-only peer"
                            />
                            <div class="relative inline-flex h-4.5 w-8 items-center rounded-full transition-colors duration-200 shadow-inner"
                                :class="attributeValues[customField.slug] === true ? 'bgc-green' : 'bg-gray-400'">
                                <span
                                    class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition duration-200"
                                    :class="attributeValues[customField.slug] === true ? 'translate-x-4' : 'translate-x-0.5'" />
                            </div>
                        </label>
                    </div>
                </template>

                <!-- Action buttons -->
                <div class="flex gap-3 mt-6 pt-5 pb-2  border-grey-dark">
                    <button @click="handleReset"
                        class="flex-1 py-1.5 text-small text-black-light bg-white border border-grey-dark rounded-sm hover:bg-gray-50 transition-colors">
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
</template>
