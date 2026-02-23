<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { FormattedAd } from '@/types';
import WishlistStarButton from '@/components/web/WishlistStarButton.vue';
import { useRoute } from '@/composables/useRoute';
import { computed } from 'vue';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
}

const props = defineProps<Props>();

function formatAttributeName(key: string): string {
    return key
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function formatAttributeValue(value: any, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }

    if (attributeType === 'checkbox' || attributeType === 'radio' || attributeType === 'boolean') {
        if (typeof value === 'boolean') {
            return value ? 'Yes' : 'No';
        }
        if (value === '1' || value === 1 || value === 'true' || value === true) {
            return 'Yes';
        }
        if (value === '0' || value === 0 || value === 'false' || value === false) {
            return 'No';
        }
        return 'No';
    }

    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    if (value instanceof Date) {
        return value.toLocaleDateString();
    }

    return String(value);
}

/** Custom field icon SVG from backend (database). When set, use it; otherwise show generic placeholder. */
function getCustomFieldIcon(attrData: unknown): string | null {
    if (attrData && typeof attrData === 'object' && 'icon' in attrData && typeof (attrData as { icon?: string }).icon === 'string') {
        const icon = (attrData as { icon: string }).icon.trim();
        return icon || null;
    }
    return null;
}

// Get location (city) from location string
const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});

// Extract brand from title (e.g., "Mercedes-Benz C-Class..." -> "Mercedes")
const brandName = computed(() => {
    const title = props.ad.title || '';
    if (title.includes('Mercedes')) return 'Mercedes';
    if (title.includes('BMW')) return 'BMW';
    if (title.includes('Audi')) return 'Audi';
    if (title.includes('Toyota')) return 'Toyota';
    // Extract first word as brand
    const firstWord = title.split(' ')[0];
    return firstWord || 'Car';
});

// Get first 6 attributes for display (include attrData for custom field icon)
const displayAttributes = computed(() => {
    const attrs = props.ad.attributes || {};
    const entries = Object.entries(attrs).slice(0, 6);
    return entries.map(([key, value]) => ({
        key,
        attrData: value,
        label: formatAttributeName(key),
        value: formatAttributeValue(
            typeof value === 'object' && value !== null && 'value' in value ? value.value : value,
            typeof value === 'object' && value !== null && 'type' in value ? value.type : undefined
        ),
    }));
});

// Generate feature tags based on ad properties
const featureTags = computed(() => {
    const tags: Array<{ label: string; color: string; icon: string }> = [];
    
    // Check for premium package
    if (props.ad.simple_packages && props.ad.simple_packages.length > 0) {
        tags.push({ label: 'Premium', color: 'purple', icon: 'diamond' });
    }
    
    // Check for low mileage (assuming mileage < 100000)
    const mileage = props.ad.attributes?.mileage || props.ad.attributes?.mileage_km;
    if (mileage) {
        const mileageValue = typeof mileage === 'object' && 'value' in mileage 
            ? mileage.value 
            : mileage;
        const mileageNum = typeof mileageValue === 'string' 
            ? parseInt(mileageValue.replace(/[^\d]/g, '')) 
            : Number(mileageValue);
        if (mileageNum < 100000) {
            tags.push({ label: 'Low Mileage', color: 'green', icon: 'check' });
        }
    }
    
    // Verified tag (you can add logic based on your verification system)
    tags.push({ label: 'Verified', color: 'red', icon: 'check' });
    
    return tags.slice(0, 3); // Max 3 tags
});
</script>

<template>
    <div v-if="props.ad" class="md:hidden bg-white rounded-lg border border-gray-200 p-4 mb-4">
        <!-- Top Section: Image Badge, Brand, Icons, Heart -->
        <div class="flex items-start justify-between mb-3">
            <div class="flex items-center gap-3 flex-1">
                <!-- Image Count Badge -->
                <div v-if="props.ad.imageCount > 0" class="relative shrink-0">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-200">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <div
                        class="absolute -bottom-1 -right-1 w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center text-white text-xsmall font-medium border-2 border-white">
                        {{ props.ad.imageCount }}
                    </div>
                </div>

                <!-- Brand Name -->
                <div class="flex-1">
                    <h3 class="text-normal font-medium text-black-light">{{ brandName }}</h3>
                </div>

                <!-- Colored Icons (Placeholder - adjust based on your data) -->
                <div class="flex items-center gap-1">
                    <div class="w-6 h-6 rounded-full bg-green-500"></div>
                    <div class="w-6 h-6 rounded-full bg-orange-500"></div>
                    <div class="w-6 h-6 rounded-full bg-purple-500 flex items-center justify-center">
                        <span class="text-white text-xsmall font-medium">C</span>
                    </div>
                </div>
            </div>

            <!-- Heart Icon (Wishlist) -->
            <div class="ml-2" @click.stop>
                <WishlistStarButton :ad-id="props.ad.id" :is-wishlisted="props.ad.is_wishlisted || false" size="sm" />
            </div>
        </div>

        <!-- Model Name -->
        <h4 class="text-normal font-medium text-black-light mb-2">{{ props.ad.title }}</h4>

        <!-- Location and Time -->
        <div class="flex items-center gap-4 mb-3 text-small text-gray-600">
            <div class="flex items-center gap-1">
                <svg width="12" height="14" viewBox="0 0 12 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6 0C2.68629 0 0 2.68629 0 6C0 10.5 6 14 6 14C6 14 12 10.5 12 6C12 2.68629 9.31371 0 6 0ZM6 8C4.89543 8 4 7.10457 4 6C4 4.89543 4.89543 4 6 4C7.10457 4 8 4.89543 8 6C8 7.10457 7.10457 8 6 8Z"
                        fill="#6B7280"
                    />
                </svg>
                <span>{{ locationCity || props.ad.location }}</span>
            </div>
            <div class="flex items-center gap-1">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6 0C2.68629 0 0 2.68629 0 6C0 9.31371 2.68629 12 6 12C9.31371 12 12 9.31371 12 6C12 2.68629 9.31371 0 6 0ZM6.5 6V3H5.5V6.5H9V5.5H6.5V6Z"
                        fill="#6B7280"
                    />
                </svg>
                <span>{{ props.ad.postedDate || '2 days ago' }}</span>
            </div>
        </div>

        <!-- Price -->
        <div v-if="props.ad.price" class="mb-4">
            <div class="text-large font-semibold text-blue-600">{{ props.ad.price }}</div>
        </div>

        <!-- Attributes Grid: icons from custom field (database) -->
        <div class="grid grid-cols-2 gap-3 mb-4">
            <div v-for="attr in displayAttributes" :key="attr.key" class="flex items-center gap-2">
                <div class="shrink-0">
                    <div v-if="getCustomFieldIcon(attr.attrData)" class="w-4 h-4 [&>svg]:w-full [&>svg]:h-full [&>svg]:text-[#445F77]" v-html="getCustomFieldIcon(attr.attrData)" />
                    <svg v-else class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>

                <!-- Label and Value -->
                <div class="flex-1 min-w-0">
                    <span class="text-xsmall text-gray-600">{{ attr.label }}</span>
                    <span class="text-xsmall text-black-light block truncate">{{ attr.value }}</span>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <p class="text-small text-black-light leading-relaxed line-clamp-2">
                {{ props.ad.description }}
            </p>
        </div>

        <!-- Feature Tags -->
        <div v-if="featureTags.length > 0" class="flex flex-wrap gap-2 mb-4">
            <span
                v-for="tag in featureTags"
                :key="tag.label"
                class="px-3 py-1 text-xsmall rounded-full border flex items-center gap-1"
                :class="{
                    'border-purple-300 text-purple-600': tag.color === 'purple',
                    'border-green-500 text-green-600': tag.color === 'green',
                    'border-red-500 text-red-600': tag.color === 'red',
                }"
            >
                <svg v-if="tag.icon === 'diamond'" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 0L8 4L12 6L8 8L6 12L4 8L0 6L4 4L6 0Z" fill="currentColor" />
                </svg>
                <svg v-else-if="tag.icon === 'check'" width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 3L4.5 8.5L2 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span>{{ tag.label }}</span>
            </span>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-3 pt-3 border-t border-gray-200">
            <Link
                :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
                class="flex items-center gap-2 px-4 py-2 text-small text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex-1 justify-center"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                <span>Share</span>
            </Link>
            <Link
                :href="route('ad.details', { slug: props.ad.slug || String(props.ad.id) })"
                class="flex items-center gap-2 px-4 py-2 text-small text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex-1 justify-center"
            >
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>View Details</span>
            </Link>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

