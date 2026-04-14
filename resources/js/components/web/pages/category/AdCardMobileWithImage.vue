<script setup lang="ts">
import WishlistHeartButton from '@/components/web/WishlistHeartButton.vue';
import { useRoute } from '@/composables/useRoute';
import { asset } from '@/lib/utils';
import type { FormattedAd } from '@/types';
import {
    getPackageIconStyle,
    isValidSvgIcon,
    processSvgIcon,
} from '@/utils/packageUtils';
import { Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const { route } = useRoute();

interface Props {
    ad: FormattedAd;
    priorityLcp?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    priorityLcp: false,
});

const noImageUrl = asset('assets/images/no-image-available.jpg');

const thumbImage = computed(() => {
    const images = props.ad.images;
    if (Array.isArray(images) && images.length > 0) {
        const primary = images.find((img) => img.is_primary) || images[0];
        if (primary?.mobile_thumb_image_url) return primary.mobile_thumb_image_url;
        if (primary?.thumb_image_url) return primary.thumb_image_url;
        if (primary?.image_url) return primary.image_url;
    }

    return props.ad.image || noImageUrl;
});

// Get location (city) from location string
const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});

// Get package icon URL (for non-SVG icons)
const packageIconUrl = (icon: string | null | undefined): string => {
    if (!icon || typeof icon !== 'string') return '';
    const trimmedIcon = icon.trim();
    if (trimmedIcon.startsWith('http') || trimmedIcon.startsWith('/'))
        return trimmedIcon;
    if (trimmedIcon.includes('<svg') || trimmedIcon.includes('<SVG')) return '';
    return `/storage/${trimmedIcon}`;
};

const packageFirstLetter = (title: string): string => {
    return title ? title.charAt(0).toUpperCase() : '';
};

// First 5 words of title, then line-clamp handles overflow
const titleFirstFiveWords = computed(() => {
    const t = props.ad?.title || '';
    const words = t.trim().split(/\s+/).slice(0, 5);
    return words.join(' ');
});

function formatAttributeValue(value: any, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }
    if (
        attributeType === 'checkbox' ||
        attributeType === 'radio' ||
        attributeType === 'boolean'
    ) {
        if (typeof value === 'boolean') return value ? 'Yes' : 'No';
        if (value === '1' || value === 1 || value === 'true' || value === true)
            return 'Yes';
        if (
            value === '0' ||
            value === 0 ||
            value === 'false' ||
            value === false
        )
            return 'No';
        return 'No';
    }
    if (typeof value === 'boolean') return value ? 'Yes' : 'No';
    return String(value);
}

/** Custom field icon from DB only (icon column). When set and looks like SVG, use it; else default. */
function getCustomFieldIcon(attrData: unknown): string | null {
    if (attrData && typeof attrData === 'object' && 'icon' in attrData && typeof (attrData as { icon?: string }).icon === 'string') {
        const icon = (attrData as { icon: string }).icon.trim();
        return icon || null;
    }
    return null;
}

/** Single default placeholder when custom field has no icon (no static icon list in Vue). */
const DEFAULT_ATTRIBUTE_ICON_SVG = '<svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
/** Returns SVG for attribute: custom field icon column from DB only; otherwise default placeholder. */
function getAttributeIconSvg(_key: string, attrData?: unknown): string {
    const icon = getCustomFieldIcon(attrData);
    if (icon && icon.toLowerCase().includes('<svg')) return icon;
    return DEFAULT_ATTRIBUTE_ICON_SVG;
}

function formatKeyAsLabel(key: string): string {
    return key.replace(/[_-]/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}

const displayAttributes = computed(() => {
    if (!props.ad.attributes) return [];
    return Object.entries(props.ad.attributes).map(([key, value]) => ({
        key,
        attrData: value,
        value:
            typeof value === 'object' && value !== null && 'value' in value
                ? value.value
                : value,
        type:
            typeof value === 'object' && value !== null && 'type' in value
                ? value.type
                : undefined,
        label:
            typeof value === 'object' && value !== null && 'label' in value
                ? value.label
                : formatKeyAsLabel(key),
    }));
});

// Get first package for package button
const firstPackage = computed(() => {
    return props.ad.simple_packages && props.ad.simple_packages.length > 0
        ? props.ad.simple_packages[0]
        : null;
});

const hasLowMileage = computed(() => {
    if (!props.ad.attributes) return false;
    const mileageKey = Object.keys(props.ad.attributes).find((key) =>
        key.toLowerCase().includes('mileage'),
    );
    if (!mileageKey) return false;
    const mileageValue = props.ad.attributes[mileageKey];
    const value =
        typeof mileageValue === 'object' &&
        mileageValue !== null &&
        'value' in mileageValue
            ? mileageValue.value
            : mileageValue;
    if (typeof value === 'string' && value.toLowerCase().includes('low'))
        return true;
    const num =
        typeof value === 'string'
            ? parseInt(value.replace(/\D/g, ''))
            : Number(value);
    return !isNaN(num) && num < 100000;
});

const isVerified = computed(() => false);

const goToDetails = () => {
    router.visit(
        route('ad.details', { slug: props.ad.slug || String(props.ad.id) }),
    );
};

const onImageError = (e: Event) => {
    const t = e.target as HTMLImageElement;
    if (t) t.src = noImageUrl;
};
</script>

<template>
    <Link
        v-if="props.ad"
        :href="
            route('ad.details', { slug: props.ad.slug || String(props.ad.id) })
        "
        class="border-gray-normal mb-4 block overflow-hidden rounded-xl border bg-white md:hidden"
    >
        <!-- Image Section with Overlays -->
        <div class="relative aspect-[16/10] w-full overflow-hidden bg-gray-100">
            <img
                :src="thumbImage"
                :alt="props.ad.title"
                class="h-full w-full object-cover"
                :loading="priorityLcp ? 'eager' : 'lazy'"
                :fetchpriority="priorityLcp ? 'high' : 'low'"
                width="800"
                height="500"
                @error="onImageError"
            />

            <!-- Top-Left: Package Badges -->
            <div class="absolute top-3 left-2 flex items-center gap-1">
                <div
                    v-for="(pkg, index) in (
                        props.ad.simple_packages || []
                    ).slice(0, 3)"
                    :key="pkg.id || index"
                    class="flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-full"
                    :style="getPackageIconStyle(pkg, index)"
                    :title="pkg.title"
                >
                    <span
                        v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                        v-html="processSvgIcon(pkg.icon)"
                        class="flex h-full w-full items-center justify-center p-1 [&>svg]:m-auto [&>svg]:block [&>svg]:h-4 [&>svg]:w-4"
                    />
                    <img
                        v-else-if="packageIconUrl(pkg.icon)"
                        :src="packageIconUrl(pkg.icon)"
                        :alt="pkg.title"
                        class="h-4 w-4 object-contain"
                    />
                    <span
                        v-else
                        class="text-[10px] leading-none font-semibold text-white"
                    >
                        {{ packageFirstLetter(pkg.title) }}
                    </span>
                </div>
            </div>

            <!-- Top-Right: Wishlist Heart Button -->
            <div
                class="absolute top-2 right-2 flex h-8 w-8 items-center justify-center rounded-full bg-white shadow-sm"
                @click.stop
            >
                <WishlistHeartButton
                    :ad-id="props.ad.id"
                    :is-wishlisted="props.ad.is_wishlisted || false"
                />
            </div>

            <!-- Bottom Center: Carousel Dots -->
            <div
                v-if="(props.ad.imageCount || 0) > 1"
                class="absolute bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1"
            >
                <span
                    v-for="i in Math.min(props.ad.imageCount || 1, 5)"
                    :key="i"
                    class="h-1.5 w-1.5 rounded-full transition-colors"
                    :class="i === 1 ? 'bg-gray-600' : 'bg-white/70'"
                />
            </div>
        </div>

        <!-- Content Section (same structure as No Images) -->
        <div class="px-3 py-4">
            <!-- Price and Best Price -->
            <div class="flex items-center gap-1.5">
                <span
                    v-if="props.ad.price"
                    class="text-large text-blue font-medium"
                    >{{ props.ad.price }}</span
                >
                <span class="text-small text-light-green font-medium"
                    >Best Price</span
                >
            </div>

            <!-- Title -->
            <h5
                class="text-nlarge text-black-dark mb-1.5 line-clamp-1 font-medium"
            >
                {{ titleFirstFiveWords }}
            </h5>

            <!-- Location and Time -->
            <div class="text-small text-pcity mb-2 flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <svg
                        width="13"
                        height="13"
                        viewBox="0 0 10 12"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M4.80042 0.800415C5.86109 0.800518 6.8785 1.22132 7.62854 1.97131C8.37869 2.72146 8.80042 3.73955 8.80042 4.80042C8.80025 6.43281 7.78697 7.9868 6.70471 9.17053C6.17066 9.75465 5.63515 10.2322 5.23303 10.5631C5.06027 10.7053 4.911 10.8178 4.79944 10.902C4.68794 10.8178 4.53925 10.705 4.36682 10.5631C3.9647 10.2322 3.42919 9.75465 2.89514 9.17053C1.81292 7.98681 0.800577 6.43277 0.800415 4.80042C0.800415 3.73955 1.22117 2.72146 1.97131 1.97131C2.72146 1.22117 3.73955 0.800415 4.80042 0.800415ZM4.80042 2.74963C4.25672 2.74963 3.73467 2.96577 3.35022 3.35022C2.96577 3.73467 2.74963 4.25672 2.74963 4.80042C2.74974 5.34392 2.96592 5.86529 3.35022 6.24963C3.73467 6.63408 4.25672 6.85022 4.80042 6.85022C5.34397 6.85012 5.86528 6.63399 6.24963 6.24963C6.63399 5.86528 6.85012 5.34397 6.85022 4.80042C6.85022 4.25672 6.63408 3.73467 6.24963 3.35022C5.86529 2.96592 5.34392 2.74974 4.80042 2.74963Z"
                            stroke="#FF7262"
                            stroke-width="0.8"
                        />
                        <path
                            d="M9.20002 4.80002C9.20002 8.37502 4.80002 11.4 4.80002 11.4C4.80002 11.4 0.400024 8.37502 0.400024 4.80002C0.400024 3.63307 0.863595 2.51391 1.68875 1.68875C2.51391 0.863595 3.63307 0.400024 4.80002 0.400024C5.96698 0.400024 7.08613 0.863595 7.91129 1.68875C8.73645 2.51391 9.20002 3.63307 9.20002 4.80002Z"
                            stroke="#FF7262"
                            stroke-width="0.8"
                        />
                        <path
                            d="M6.45002 4.80002C6.45002 5.23763 6.27619 5.65732 5.96675 5.96675C5.65732 6.27619 5.23763 6.45002 4.80002 6.45002C4.36242 6.45002 3.94273 6.27619 3.6333 5.96675C3.32386 5.65732 3.15002 5.23763 3.15002 4.80002C3.15002 4.36242 3.32386 3.94273 3.6333 3.6333C3.94273 3.32386 4.36242 3.15002 4.80002 3.15002C5.23763 3.15002 5.65732 3.32386 5.96675 3.6333C6.27619 3.94273 6.45002 4.36242 6.45002 4.80002Z"
                            stroke="#FF7262"
                            stroke-width="0.8"
                        />
                    </svg>

                    <span>{{ locationCity || props.ad.location }}</span>
                </div>
                <div
                    v-if="props.ad.postedDate"
                    class="flex items-center gap-1.5"
                >
                    <svg
                        width="13"
                        height="13"
                        viewBox="0 0 11 12"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M5.76129 11.691L5.75462 11.6921L5.71516 11.7116L5.70404 11.7138L5.69626 11.7116L5.6568 11.6915C5.65087 11.6901 5.64642 11.6912 5.64346 11.6949L5.64124 11.7004L5.63179 11.9383L5.63457 11.9494L5.64013 11.9567L5.69793 11.9978L5.70626 12L5.71293 11.9978L5.77074 11.9567L5.77741 11.9478L5.77963 11.9383L5.77018 11.701C5.7687 11.6951 5.76573 11.6917 5.76129 11.691ZM5.90802 11.6282L5.90023 11.6293L5.79797 11.681L5.79241 11.6865L5.79074 11.6927L5.80075 11.9316L5.80353 11.9383L5.80797 11.9428L5.91969 11.9939C5.92673 11.9957 5.9321 11.9943 5.93581 11.9894L5.93803 11.9817L5.91913 11.6404C5.91728 11.6334 5.91357 11.6293 5.90802 11.6282ZM5.51063 11.6293C5.50818 11.6278 5.50525 11.6273 5.50245 11.628C5.49966 11.6286 5.49721 11.6302 5.49562 11.6326L5.49229 11.6404L5.47339 11.9817C5.47376 11.9883 5.47691 11.9928 5.48284 11.995L5.49117 11.9939L5.60289 11.9422L5.60845 11.9378L5.61011 11.9316L5.62012 11.6927L5.61845 11.686L5.61289 11.6804L5.51063 11.6293Z"
                            fill="#737373"
                        />
                        <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M4.86143 0.432903C4.89397 0.576619 4.8681 0.727373 4.78952 0.852023C4.71093 0.976673 4.58607 1.06501 4.44237 1.09763C4.33331 1.12244 4.22522 1.15136 4.11834 1.18433C4.0486 1.20586 3.97531 1.21345 3.90264 1.20665C3.82996 1.19985 3.75934 1.17881 3.69481 1.14472C3.63027 1.11063 3.57308 1.06417 3.5265 1.00798C3.47992 0.951786 3.44486 0.88697 3.42333 0.817231C3.4018 0.747492 3.39421 0.674194 3.40101 0.601524C3.4078 0.528853 3.42885 0.458233 3.46293 0.393695C3.49702 0.329157 3.54349 0.271965 3.59968 0.225384C3.65587 0.178804 3.72069 0.143747 3.79043 0.122216C3.92382 0.0807172 4.05906 0.0445908 4.19615 0.0138371C4.26735 -0.00235469 4.34105 -0.00435779 4.41302 0.0079421C4.485 0.020242 4.55384 0.0466038 4.61562 0.0855212C4.67741 0.124439 4.73092 0.175149 4.77309 0.234754C4.81527 0.294359 4.84529 0.361691 4.86143 0.432903ZM6.0008 0.432903C6.03341 0.289204 6.12176 0.164336 6.24641 0.0857528C6.37106 0.00716926 6.52181 -0.0186983 6.66553 0.0138371C9.14101 0.575185 10.9896 2.78834 10.9896 5.4339C10.9896 8.50352 8.50074 10.9918 5.43167 10.9918C2.78556 10.9918 0.572405 9.14379 0.0110576 6.66831C-0.0177554 6.52601 0.0102526 6.3781 0.0890913 6.25619C0.16793 6.13428 0.291341 6.04806 0.432929 6.01596C0.574518 5.98387 0.723044 6.00845 0.846742 6.08445C0.970441 6.16045 1.05949 6.28184 1.09485 6.42265C1.27171 7.19728 1.65292 7.91037 2.19881 8.48772C2.74471 9.06508 3.43534 9.4856 4.19886 9.70554C4.96239 9.92548 5.7709 9.9368 6.54028 9.73832C7.30966 9.53984 8.01179 9.13882 8.57364 8.57697C9.13548 8.01513 9.5365 7.31299 9.73498 6.54361C9.93346 5.77423 9.92214 4.96572 9.7022 4.2022C9.48226 3.43868 9.06174 2.74804 8.48439 2.20215C7.90703 1.65625 7.19395 1.27504 6.41931 1.09818C6.27559 1.06545 6.15077 0.976976 6.07228 0.852213C5.9938 0.727451 5.96808 0.576621 6.0008 0.432903ZM2.43763 1.38775C2.48734 1.44127 2.52601 1.50406 2.55143 1.57253C2.57685 1.641 2.58853 1.71381 2.5858 1.7868C2.58306 1.85979 2.56596 1.93152 2.53549 1.99789C2.50501 2.06427 2.46175 2.12399 2.40818 2.17364C2.32592 2.24959 2.24681 2.32852 2.17086 2.4104C2.06989 2.51546 1.93171 2.57666 1.78606 2.58084C1.64042 2.58502 1.49895 2.53183 1.39213 2.43274C1.28531 2.33364 1.22168 2.19656 1.21493 2.05101C1.20819 1.90546 1.25887 1.76308 1.35607 1.65453C1.45055 1.55226 1.54911 1.45352 1.65175 1.35829C1.70527 1.30859 1.76805 1.26992 1.83653 1.2445C1.905 1.21907 1.97781 1.2074 2.0508 1.21013C2.12378 1.21287 2.19552 1.22996 2.26189 1.26044C2.32827 1.29092 2.38799 1.33418 2.43763 1.38775ZM5.43112 2.09916C5.57852 2.09916 5.71989 2.15772 5.82412 2.26195C5.92835 2.36618 5.98691 2.50754 5.98691 2.65495V5.2038L7.49143 6.70832C7.59267 6.81315 7.64869 6.95354 7.64742 7.09927C7.64616 7.24499 7.58771 7.38439 7.48466 7.48744C7.38161 7.59049 7.24221 7.64894 7.09649 7.6502C6.95076 7.65147 6.81037 7.59545 6.70554 7.49421L5.03817 5.82684C4.93394 5.72263 4.87536 5.58129 4.87533 5.4339V2.65495C4.87533 2.50754 4.93388 2.36618 5.03811 2.26195C5.14235 2.15772 5.28371 2.09916 5.43112 2.09916ZM0.814174 3.42638C0.955006 3.46981 1.07282 3.5674 1.14172 3.69768C1.21061 3.82797 1.22494 3.98028 1.18155 4.12112C1.14858 4.228 1.11966 4.33609 1.09485 4.44515C1.05949 4.58596 0.970441 4.70734 0.846742 4.78334C0.723044 4.85934 0.574518 4.88393 0.432929 4.85183C0.291341 4.81974 0.16793 4.73352 0.0890913 4.61161C0.0102526 4.4897 -0.0177554 4.34178 0.0110576 4.19949C0.0421818 4.06239 0.0783082 3.92715 0.119437 3.79376C0.162866 3.65293 0.260452 3.53511 0.390734 3.46622C0.521017 3.39732 0.673329 3.383 0.814174 3.42638Z"
                            fill="#737373"
                        />
                    </svg>

                    <span>{{ props.ad.postedDate }}</span>
                </div>
            </div>

            <!-- Attributes Grid (3x2): icons from custom field (database) -->
            <div v-if="displayAttributes.length > 0" class="">
                <div class="grid grid-cols-3 gap-5 py-2">
                    <div
                        v-for="attr in displayAttributes.slice(0, 6)"
                        :key="attr.key"
                        class="flex items-center gap-2"
                    >
                        <div class="shrink-0 h-[19px] w-[19px] [&>svg]:h-full [&>svg]:w-full [&>svg]:max-h-[19px] [&>svg]:max-w-[19px] [&>svg]:text-[#737373]">
                            <div class="h-full w-full" v-html="getAttributeIconSvg(attr.key, attr.attrData)" />
                        </div>
                        <!-- Label + Value -->
                        <div class="flex min-w-0 flex-col">
                            <span class="text-xxsmall text-pcity">{{
                                attr.label
                            }}</span>
                            <span class="text-xsmall text-black-light">
                                {{
                                    formatAttributeValue(attr.value, attr.type)
                                }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <!-- <div v-if="props.ad.description" class="mb-4">
                <p class="text-xsmall text-pcity line-clamp-2 leading-relaxed">
                    {{ props.ad.description }}
                </p>
            </div> -->
        </div>

        <!-- Feature Tags (Premium, Low Mileage, Verified) -->
        <div class="flex items-center gap-1.5 px-3.5 pb-4.5">
            <!-- Package Type Button -->
            <button
                v-if="firstPackage"
                @click.stop
                class="text-xsmall flex items-center gap-1.5 rounded-full border px-2 py-1.5 font-medium"
                :style="{
                    color: firstPackage.ribbon_color || '#8B5CF6',
                    borderColor: firstPackage.ribbon_color || '#8B5CF6',
                }"
            >
                <!-- Package Icon (with package bg color) -->
                <span
                    class="flex h-4 w-4 shrink-0 items-center justify-center overflow-hidden rounded-full [&_svg]:shrink-0"
                    :style="{
                        backgroundColor: firstPackage.ribbon_color || '#8B5CF6',
                    }"
                >
                    <span
                        v-if="
                            firstPackage.icon &&
                            isValidSvgIcon(firstPackage.icon)
                        "
                        v-html="processSvgIcon(firstPackage.icon)"
                        class="flex h-full w-full items-center justify-center p-0.5 [&>svg]:m-auto [&>svg]:block [&>svg]:h-2.5 [&>svg]:w-2.5"
                    />
                    <img
                        v-else-if="packageIconUrl(firstPackage.icon)"
                        :src="packageIconUrl(firstPackage.icon)"
                        :alt="firstPackage.title"
                        class="h-2.5 w-2.5 object-contain"
                    />
                    <span
                        v-else
                        class="text-[8px] leading-none font-semibold text-white"
                    >
                        {{ packageFirstLetter(firstPackage.title) }}
                    </span>
                </span>
                <span>{{ firstPackage.title }}</span>
            </button>

            <!-- Low Mileage Button -->
            <button

                class="text-xsmall border-dark-green text-dark-green flex items-center gap-1.5 rounded-full border px-2 py-1.5 font-medium"
            >
                <svg
                    width="13"
                    height="13"
                    viewBox="0 0 9 9"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M7.71428 4.50002C7.71458 3.9828 7.58881 3.47331 7.34785 3.01566L6.86732 3.49652C7.00237 3.81382 7.0718 4.15517 7.07142 4.50002H7.71428ZM6.88307 2.57145L6.42857 2.11695L4.91303 3.63216C4.78422 3.56976 4.64312 3.53682 4.5 3.53573C4.30928 3.53573 4.12284 3.59229 3.96427 3.69824C3.80569 3.8042 3.6821 3.9548 3.60911 4.131C3.53613 4.3072 3.51703 4.50109 3.55424 4.68814C3.59144 4.87519 3.68328 5.04701 3.81814 5.18187C3.953 5.31673 4.12482 5.40857 4.31187 5.44577C4.49893 5.48298 4.69281 5.46389 4.86901 5.3909C5.04521 5.31792 5.19581 5.19432 5.30177 5.03574C5.40773 4.87717 5.46428 4.69073 5.46428 4.50002C5.46319 4.35689 5.43025 4.2158 5.36785 4.08698L6.88307 2.57145ZM4.5 4.82145C4.43642 4.82145 4.37428 4.80259 4.32142 4.76728C4.26856 4.73196 4.22736 4.68176 4.20303 4.62302C4.17871 4.56429 4.17234 4.49966 4.18474 4.43731C4.19715 4.37496 4.22776 4.31768 4.27271 4.27273C4.31766 4.22778 4.37494 4.19717 4.43729 4.18476C4.49964 4.17236 4.56427 4.17873 4.623 4.20306C4.68173 4.22738 4.73193 4.26858 4.76725 4.32144C4.80257 4.3743 4.82142 4.43644 4.82142 4.50002C4.82142 4.58526 4.78756 4.66702 4.72728 4.7273C4.667 4.78758 4.58524 4.82145 4.5 4.82145ZM4.5 1.92859C4.8448 1.92866 5.18606 1.99807 5.5035 2.1327L5.98435 1.65184C5.4948 1.39551 4.94736 1.26992 4.39503 1.28722C3.8427 1.30451 3.30419 1.46411 2.83163 1.75056C2.35907 2.03701 1.96847 2.44061 1.69764 2.92229C1.42681 3.40397 1.28492 3.94742 1.28571 4.50002H1.92857C1.92942 3.81829 2.20061 3.16473 2.68266 2.68268C3.16471 2.20063 3.81827 1.92944 4.5 1.92859Z"
                        fill="#17B782"
                    />
                    <path
                        d="M4.5 9C3.60999 9 2.73996 8.73608 1.99994 8.24162C1.25991 7.74715 0.683138 7.04435 0.342544 6.22208C0.00194977 5.39981 -0.0871652 4.49501 0.0864683 3.6221C0.260102 2.74918 0.688685 1.94736 1.31802 1.31802C1.94736 0.688685 2.74918 0.260102 3.6221 0.0864683C4.49501 -0.0871652 5.39981 0.00194977 6.22208 0.342544C7.04435 0.683138 7.74715 1.25991 8.24162 1.99994C8.73608 2.73996 9 3.60999 9 4.5C8.99864 5.69306 8.5241 6.83686 7.68048 7.68048C6.83686 8.5241 5.69306 8.99864 4.5 9ZM4.5 0.642859C3.73713 0.642859 2.99139 0.869077 2.35709 1.2929C1.72278 1.71673 1.2284 2.31914 0.936467 3.02394C0.644529 3.72874 0.568144 4.50428 0.716973 5.25249C0.865802 6.00071 1.23316 6.68798 1.77259 7.22741C2.31202 7.76685 2.9993 8.1342 3.74751 8.28303C4.49572 8.43186 5.27127 8.35548 5.97607 8.06354C6.68087 7.7716 7.28327 7.27722 7.7071 6.64292C8.13093 6.00861 8.35715 5.26287 8.35715 4.5C8.35595 3.47739 7.9492 2.497 7.2261 1.77391C6.503 1.05081 5.52261 0.64405 4.5 0.642859Z"
                        fill="#17B782"
                    />
                </svg>

                Low Mileage
            </button>

            <!-- Verified Button -->
            <button

                class="text-xsmall border-orange text-orange flex items-center gap-1.5 rounded-full border px-2 py-1.5 font-medium"
            >
                <svg
                    width="15"
                    height="15"
                    viewBox="0 0 10 10"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M5.99113 0.324381L6.57187 0.749437C6.66751 0.819447 6.77878 0.865703 6.89568 0.88383L7.60707 0.99322C7.95899 1.04751 8.28446 1.21252 8.53624 1.46429C8.78803 1.71606 8.95305 2.04151 9.00734 2.3934L9.11611 3.10537C9.13424 3.22226 9.1805 3.33353 9.25052 3.42917L9.6756 4.00924C9.88636 4.29659 10 4.64365 10 5C10 5.35635 9.88636 5.70341 9.6756 5.99076L9.25052 6.57083C9.18077 6.66663 9.13471 6.77759 9.11611 6.89463L9.00672 7.60597C8.95251 7.95807 8.78746 8.28372 8.53553 8.53563C8.28361 8.78753 7.95794 8.95257 7.60582 9.00678L6.89443 9.11617C6.77739 9.13476 6.66643 9.18082 6.57062 9.25056L5.99051 9.67562C5.70314 9.88637 5.35606 10 4.99969 10C4.64332 10 4.29623 9.88637 4.00887 9.67562L3.42876 9.25056C3.33295 9.18082 3.22198 9.13476 3.10494 9.11617L2.39355 9.00678C2.04164 8.95249 1.71617 8.78748 1.46438 8.53571C1.21259 8.28394 1.04758 7.95849 0.993282 7.6066L0.883886 6.89525C0.865292 6.77822 0.819233 6.66726 0.749484 6.57146L0.324401 5.99138C0.113638 5.70404 0 5.35697 0 5.00063C0 4.64428 0.113638 4.29721 0.324401 4.00987L0.749484 3.42979C0.819498 3.33415 0.865757 3.22289 0.883886 3.106L0.993282 2.3934C1.04758 2.04151 1.21259 1.71606 1.46438 1.46429C1.71617 1.21252 2.04164 1.04751 2.39355 0.99322L3.10557 0.88383C3.22247 0.865703 3.33374 0.819447 3.42938 0.749437L4.00949 0.324381C4.29686 0.113631 4.64394 0 5.00031 0C5.35668 0 5.70377 0.113631 5.99113 0.324381ZM4.5646 1.07948L3.98512 1.50454C3.76722 1.66395 3.51426 1.76877 3.24747 1.8102L2.53671 1.91897C2.38161 1.94281 2.23816 2.01549 2.1272 2.12644C2.01624 2.23739 1.94356 2.38084 1.91971 2.53592L1.81094 3.24602C1.76951 3.51279 1.66468 3.76574 1.50526 3.98362L1.08017 4.56369C0.987628 4.69011 0.93774 4.84271 0.93774 4.99938C0.93774 5.15604 0.987628 5.30864 1.08017 5.43506L1.50526 6.01451C1.66529 6.23204 1.77031 6.4852 1.81094 6.75211L1.91971 7.46283C1.96847 7.78099 2.21852 8.03103 2.53671 8.07978L3.24685 8.18855C3.51364 8.22997 3.7666 8.3348 3.98449 8.49421L4.5646 8.91927C4.8234 9.10992 5.1766 9.10992 5.43602 8.91927L6.01551 8.49421C6.2334 8.3348 6.48636 8.22997 6.75315 8.18855L7.46392 8.07978C7.61902 8.05594 7.76247 7.98326 7.87343 7.87231C7.98439 7.76136 8.05707 7.61791 8.08091 7.46283L8.18968 6.75273C8.23112 6.48596 8.33594 6.23301 8.49537 6.01513L8.92045 5.43506C9.013 5.30864 9.06289 5.15604 9.06289 4.99938C9.06289 4.84271 9.013 4.69011 8.92045 4.56369L8.49537 3.98424C8.33594 3.76636 8.23112 3.51342 8.18968 3.24664L8.08091 2.53592C8.05707 2.38084 7.98439 2.23739 7.87343 2.12644C7.76247 2.01549 7.61902 1.94281 7.46392 1.91897L6.75378 1.8102C6.48699 1.76877 6.23403 1.66395 6.01614 1.50454L5.43602 1.07948C5.3096 0.986941 5.15699 0.937056 5.00031 0.937056C4.84364 0.937056 4.69103 0.986941 4.5646 1.07948ZM7.05071 4.2374L4.70651 6.58146C4.6186 6.66925 4.49943 6.71856 4.37519 6.71856C4.25095 6.71856 4.13178 6.66925 4.04388 6.58146L2.94991 5.48756C2.867 5.39871 2.82182 5.28113 2.82392 5.15962C2.82602 5.03811 2.87523 4.92216 2.96117 4.83623C3.04711 4.7503 3.16306 4.70109 3.28458 4.69899C3.4061 4.6969 3.52368 4.74206 3.61254 4.82498L4.37519 5.58758L6.38808 3.57481C6.47694 3.4919 6.59453 3.44673 6.71605 3.44883C6.83756 3.45093 6.95352 3.50013 7.03946 3.58606C7.1254 3.672 7.1746 3.78795 7.1767 3.90946C7.1788 4.03097 7.13363 4.14855 7.05071 4.2374Z"
                        fill="#FF7262"
                    />
                </svg>

                Verified
            </button>
        </div>
        <!-- Action Buttons: Share and View Details -->
        <div class="flex justify-between items-center space-x-3 px-3 pb-4">
            <button
                @click.stop
                class="border-gray-normal text-pcity text-small flex flex-1 items-center justify-center gap-1.5 rounded-md border bg-white px-3 py-2.5 font-medium transition-colors hover:bg-gray-50"
            >
                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                Share
            </button>
            <button
                @click.stop="goToDetails"
                class="border-gray-normal text-pcity text-small flex flex-1 items-center justify-center gap-1.5 rounded-md border bg-white px-3 py-2.5 font-medium transition-colors hover:bg-gray-50"
            >
                <svg
                    width="16"
                    height="10"
                    viewBox="0 0 16 10"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                >
                    <path
                        d="M0.750183 5.41667C3.55018 -0.805555 11.9502 -0.805555 14.7502 5.41667"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                    <path
                        d="M7.75017 8.52778C7.44376 8.52778 7.14034 8.46743 6.85724 8.35017C6.57415 8.23291 6.31693 8.06103 6.10026 7.84436C5.88359 7.62769 5.71171 7.37047 5.59445 7.08738C5.47719 6.80428 5.41684 6.50087 5.41684 6.19445C5.41684 5.88803 5.47719 5.58461 5.59445 5.30152C5.71171 5.01843 5.88359 4.7612 6.10026 4.54453C6.31693 4.32786 6.57415 4.15599 6.85724 4.03873C7.14034 3.92147 7.44376 3.86111 7.75017 3.86111C8.36901 3.86111 8.9625 4.10695 9.40009 4.54453C9.83767 4.98212 10.0835 5.57561 10.0835 6.19445C10.0835 6.81329 9.83767 7.40678 9.40009 7.84436C8.9625 8.28195 8.36901 8.52778 7.75017 8.52778Z"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
                View Details
            </button>
        </div>
    </Link>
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
