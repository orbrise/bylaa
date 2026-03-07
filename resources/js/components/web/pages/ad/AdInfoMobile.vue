<script setup lang="ts">
import type { AdDetails } from '@/types';
import {
    getPackageIconStyle,
    isValidSvgIcon,
    processSvgIcon,
} from '@/utils/packageUtils';
import { computed } from 'vue';

interface Props {
    ad: AdDetails;
    priceInsight?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    priceInsight: null,
});

const emits = defineEmits<{
    'show-premium': [];
}>();

function formatAttributeName(key: string): string {
    return key
        .split('_')
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function formatAttributeValue(value: unknown, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }
    if (
        attributeType === 'checkbox' ||
        attributeType === 'radio' ||
        attributeType === 'boolean'
    ) {
        if (typeof value === 'boolean') return value ? 'Yes' : 'No';
        if (value == '1' || value == 1 || value == 'true' || value == true)
            return 'Yes';
        if (value === '0' || value == 0 || value == 'false' || value == false)
            return 'No';
        return 'No';
    }
    if (typeof value === 'boolean') return value ? 'Yes' : 'No';
    if (value instanceof Date) return value.toLocaleDateString();
    return String(value);
}

function formatDate(dateString: string): string {
    if (!dateString) return '';
    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffTime = Math.abs(now.getTime() - date.getTime());
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        if (diffDays === 0) return 'Today';
        if (diffDays === 1) return 'Yesterday';
        if (diffDays < 7) return `${diffDays} days ago`;
        if (diffDays < 30) {
            const weeks = Math.floor(diffDays / 7);
            return `${weeks} week${weeks > 1 ? 's' : ''} ago`;
        }
        if (diffDays < 365) {
            const months = Math.floor(diffDays / 30);
            return `${months} month${months > 1 ? 's' : ''} ago`;
        }
        const years = Math.floor(diffDays / 365);
        return `${years} year${years > 1 ? 's' : ''} ago`;
    } catch {
        return dateString;
    }
}

function getCustomFieldIcon(attrData: unknown): string | null {
    if (
        attrData &&
        typeof attrData === 'object' &&
        'icon' in attrData &&
        typeof (attrData as { icon?: string }).icon === 'string'
    ) {
        const icon = (attrData as { icon: string }).icon.trim();
        return icon || null;
    }
    return null;
}

function isHighlightAttr(_key: string, attrData: unknown): boolean {
    if (
        attrData &&
        typeof attrData === 'object' &&
        'is_highlighted' in attrData
    ) {
        return !!(attrData as { is_highlighted?: boolean }).is_highlighted;
    }
    return false;
}

function getAttributeLabel(key: string, attrData: unknown): string {
    if (
        attrData &&
        typeof attrData === 'object' &&
        attrData !== null &&
        'label' in attrData &&
        typeof (attrData as { label?: string }).label === 'string'
    ) {
        const label = (attrData as { label: string }).label.trim();
        if (label) return label;
    }
    return formatAttributeName(key);
}

function getAttrValue(attrData: unknown): unknown {
    if (
        attrData &&
        typeof attrData === 'object' &&
        attrData !== null &&
        'value' in attrData
    ) {
        return (attrData as { value: unknown }).value;
    }
    return attrData;
}

function getAttrType(attrData: unknown): string | undefined {
    if (
        attrData &&
        typeof attrData === 'object' &&
        attrData !== null &&
        'type' in attrData
    ) {
        return (attrData as { type?: string }).type;
    }
    return undefined;
}

const locationCity = computed(() => {
    if (!props.ad.location) return '';
    const parts = props.ad.location.split(',');
    return parts[parts.length - 1].trim();
});

const isVerified = computed(() =>
    Boolean((props.ad.seller as { is_verified?: boolean })?.is_verified),
);

const highlightAttributes = computed(() => {
    if (!props.ad.attributes) return {};
    const out: Record<string, unknown> = {};
    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        if (isHighlightAttr(key, value)) out[key] = value;
    });
    return out;
});

const moreDetailsAttributes = computed(() => {
    if (!props.ad.attributes) return {};
    const out: Record<string, unknown> = {};
    Object.entries(props.ad.attributes).forEach(([key, value]) => {
        if (!isHighlightAttr(key, value)) out[key] = value;
    });
    return out;
});

const fullPhoneNumber = computed(
    () => props.ad.phoneNumber || props.ad.seller?.phone || null,
);

const whatsappUrl = computed(() => {
    const phone = fullPhoneNumber.value;
    if (!phone) return null;
    const digits = phone.replace(/\D/g, '');
    return digits ? `https://wa.me/${digits}` : null;
});

function packageIconUrl(icon: string | undefined | null): string | null {
    if (!icon || typeof icon !== 'string') return null;
    const t = icon.trim();
    if (t.startsWith('http') || t.startsWith('/')) return t;
    return `/${t}`;
}

function packageFirstLetter(title: string): string {
    return title && title.length > 0 ? title.charAt(0).toUpperCase() : '?';
}

function onCallClick() {
    if (fullPhoneNumber.value) {
        window.location.href = `tel:${fullPhoneNumber.value}`;
    } else {
        emits('show-premium');
    }
}

function onWhatsAppClick() {
    if (whatsappUrl.value) {
        window.open(whatsappUrl.value, '_blank');
    } else {
        emits('show-premium');
    }
}
</script>

<template>
    <div class="bg-white  pt-4 pb-4 md:hidden">
        <!-- Title -->
        <h1 class="text-xlarge text-black-dark mb-1 font-medium">
            {{ ad.title }}
        </h1>

        <!-- Model (from year attribute) -->
        <div class="flex items-center justify-between mb-3">
        <p v-if="ad.attributes?.year" class="text-small text-pcity mt-1 ">
            {{
                formatAttributeValue(
                    getAttrValue(ad.attributes.year),
                    getAttrType(ad.attributes.year),
                )
            }}
            Model
        </p>
        <div class="flex items-center gap-2">
                <span
                    class="text-small inline-flex items-center gap-1.5 rounded-full px-2.5  font-medium border-dark-green border text-dark-green"
                >
                <svg width="14" height="14" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5.99113 0.324381L6.57187 0.749437C6.66751 0.819447 6.77878 0.865703 6.89568 0.88383L7.60707 0.99322C7.95899 1.04751 8.28446 1.21252 8.53624 1.46429C8.78803 1.71606 8.95305 2.04151 9.00734 2.3934L9.11611 3.10537C9.13424 3.22226 9.1805 3.33353 9.25052 3.42917L9.6756 4.00924C9.88636 4.29659 10 4.64365 10 5C10 5.35635 9.88636 5.70341 9.6756 5.99076L9.25052 6.57083C9.18077 6.66663 9.13471 6.77759 9.11611 6.89463L9.00672 7.60597C8.95251 7.95807 8.78746 8.28372 8.53553 8.53563C8.28361 8.78753 7.95794 8.95257 7.60582 9.00678L6.89443 9.11617C6.77739 9.13476 6.66643 9.18082 6.57062 9.25056L5.99051 9.67562C5.70314 9.88637 5.35606 10 4.99969 10C4.64332 10 4.29623 9.88637 4.00887 9.67562L3.42876 9.25056C3.33295 9.18082 3.22198 9.13476 3.10494 9.11617L2.39355 9.00678C2.04164 8.95249 1.71617 8.78748 1.46438 8.53571C1.21259 8.28394 1.04758 7.95849 0.993282 7.6066L0.883886 6.89525C0.865292 6.77822 0.819233 6.66726 0.749484 6.57146L0.324401 5.99138C0.113638 5.70404 0 5.35697 0 5.00063C0 4.64428 0.113638 4.29721 0.324401 4.00987L0.749484 3.42979C0.819498 3.33415 0.865757 3.22289 0.883886 3.106L0.993282 2.3934C1.04758 2.04151 1.21259 1.71606 1.46438 1.46429C1.71617 1.21252 2.04164 1.04751 2.39355 0.99322L3.10557 0.88383C3.22247 0.865703 3.33374 0.819447 3.42938 0.749437L4.00949 0.324381C4.29686 0.113631 4.64394 0 5.00031 0C5.35668 0 5.70377 0.113631 5.99113 0.324381ZM4.5646 1.07948L3.98512 1.50454C3.76722 1.66395 3.51426 1.76877 3.24747 1.8102L2.53671 1.91897C2.38161 1.94281 2.23816 2.01549 2.1272 2.12644C2.01624 2.23739 1.94356 2.38084 1.91971 2.53592L1.81094 3.24602C1.76951 3.51279 1.66468 3.76574 1.50526 3.98362L1.08017 4.56369C0.987628 4.69011 0.93774 4.84271 0.93774 4.99938C0.93774 5.15604 0.987628 5.30864 1.08017 5.43506L1.50526 6.01451C1.66529 6.23204 1.77031 6.4852 1.81094 6.75211L1.91971 7.46283C1.96847 7.78099 2.21852 8.03103 2.53671 8.07978L3.24685 8.18855C3.51364 8.22997 3.7666 8.3348 3.98449 8.49421L4.5646 8.91927C4.8234 9.10992 5.1766 9.10992 5.43602 8.91927L6.01551 8.49421C6.2334 8.3348 6.48636 8.22997 6.75315 8.18855L7.46392 8.07978C7.61902 8.05594 7.76247 7.98326 7.87343 7.87231C7.98439 7.76136 8.05707 7.61791 8.08091 7.46283L8.18968 6.75273C8.23112 6.48596 8.33594 6.23301 8.49537 6.01513L8.92045 5.43506C9.013 5.30864 9.06289 5.15604 9.06289 4.99938C9.06289 4.84271 9.013 4.69011 8.92045 4.56369L8.49537 3.98424C8.33594 3.76636 8.23112 3.51342 8.18968 3.24664L8.08091 2.53592C8.05707 2.38084 7.98439 2.23739 7.87343 2.12644C7.76247 2.01549 7.61902 1.94281 7.46392 1.91897L6.75378 1.8102C6.48699 1.76877 6.23403 1.66395 6.01614 1.50454L5.43602 1.07948C5.3096 0.986941 5.15699 0.937056 5.00031 0.937056C4.84364 0.937056 4.69103 0.986941 4.5646 1.07948ZM7.05071 4.2374L4.70651 6.58146C4.6186 6.66925 4.49943 6.71856 4.37519 6.71856C4.25095 6.71856 4.13178 6.66925 4.04388 6.58146L2.94991 5.48756C2.867 5.39871 2.82182 5.28113 2.82392 5.15962C2.82602 5.03811 2.87523 4.92216 2.96117 4.83623C3.04711 4.7503 3.16306 4.70109 3.28458 4.69899C3.4061 4.6969 3.52368 4.74206 3.61254 4.82498L4.37519 5.58758L6.38808 3.57481C6.47694 3.4919 6.59453 3.44673 6.71605 3.44883C6.83756 3.45093 6.95352 3.50013 7.03946 3.58606C7.1254 3.672 7.1746 3.78795 7.1767 3.90946C7.1788 4.03097 7.13363 4.14855 7.05071 4.2374Z" fill="#17B782"/>
</svg>

                    Verified
                </span>
            </div>
        </div>

        <!-- Price -->
         <div class="flex items-start justify-between mb-1">
        <div v-if="ad.price" class="text-xlarge text-blue  font-medium">
            {{ ad.price }}
        </div>
        <div
                v-if="ad.simple_packages?.length"
                class="flex items-center gap-1.5"
            >
                <div
                    v-for="(pkg, index) in ad.simple_packages"
                    :key="pkg.id ?? index"
                    class="flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-full"
                    :style="getPackageIconStyle(pkg, index)"
                    :title="pkg.title"
                >
                    <span
                        v-if="pkg.icon && isValidSvgIcon(pkg.icon)"
                        v-html="processSvgIcon(pkg.icon)"
                        class="flex h-full w-full items-center justify-center p-1 [&>svg]:m-auto [&>svg]:block [&>svg]:h-5 [&>svg]:w-5"
                    />
                    <img
                        v-else-if="packageIconUrl(pkg.icon)"
                        :src="packageIconUrl(pkg.icon)"
                        :alt="pkg.title"
                        class="h-4 w-4 object-contain"
                    />
                    <span v-else class="text-xsmall font-semibold text-white">
                        {{ packageFirstLetter(pkg.title) }}
                    </span>
                </div>
            </div>
            </div>

        <!-- Price insight -->
        <p v-if="priceInsight" class="text-small text-green mb-2 font-medium">
            {{ priceInsight }}
        </p>

        <!-- Location + Posted time -->
        <div class="text-xsmall text-pcity mt-1 mb-4 flex items-center gap-3">
            <span class="flex items-center gap-1">
                <svg
                    width="10"
                    height="12"
                    viewBox="0 0 10 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M4.80039 0.800415C5.86107 0.800518 6.87847 1.22132 7.62852 1.97131C8.37866 2.72146 8.80039 3.73955 8.80039 4.80042C8.80023 6.43281 7.78695 7.9868 6.70469 9.17053C6.17064 9.75465 5.63513 10.2322 5.23301 10.5631C5.06025 10.7053 4.91097 10.8178 4.79942 10.902C4.68792 10.8178 4.53922 10.705 4.3668 10.5631C3.96468 10.2322 3.42917 9.75465 2.89512 9.17053C1.8129 7.98681 0.800554 6.43277 0.800392 4.80042C0.800392 3.73955 1.22115 2.72146 1.97129 1.97131C2.72144 1.22117 3.73953 0.800415 4.80039 0.800415ZM4.80039 2.74963C4.2567 2.74963 3.73465 2.96577 3.3502 3.35022C2.96575 3.73467 2.74961 4.25672 2.74961 4.80042C2.74971 5.34392 2.9659 5.86529 3.3502 6.24963C3.73465 6.63408 4.2567 6.85022 4.80039 6.85022C5.34395 6.85012 5.86525 6.63399 6.24961 6.24963C6.63397 5.86528 6.85009 5.34397 6.8502 4.80042C6.8502 4.25672 6.63406 3.73467 6.24961 3.35022C5.86526 2.96592 5.3439 2.74974 4.80039 2.74963Z"
                        stroke="#FF7262"
                        stroke-width="0.8"
                    />
                    <path
                        d="M9.2 4.80002C9.2 8.37502 4.8 11.4 4.8 11.4C4.8 11.4 0.400002 8.37502 0.400002 4.80002C0.400002 3.63307 0.863572 2.51391 1.68873 1.68875C2.51389 0.863595 3.63305 0.400024 4.8 0.400024C5.96695 0.400024 7.08611 0.863595 7.91127 1.68875C8.73643 2.51391 9.2 3.63307 9.2 4.80002Z"
                        stroke="#FF7262"
                        stroke-width="0.8"
                    />
                    <path
                        d="M6.45 4.80002C6.45 5.23763 6.27616 5.65732 5.96673 5.96675C5.65729 6.27619 5.23761 6.45002 4.8 6.45002C4.36239 6.45002 3.94271 6.27619 3.63328 5.96675C3.32384 5.65732 3.15 5.23763 3.15 4.80002C3.15 4.36242 3.32384 3.94273 3.63328 3.6333C3.94271 3.32386 4.36239 3.15002 4.8 3.15002C5.23761 3.15002 5.65729 3.32386 5.96673 3.6333C6.27616 3.94273 6.45 4.36242 6.45 4.80002Z"
                        stroke="#FF7262"
                        stroke-width="0.8"
                    />
                </svg>

                {{ locationCity || ad.location }}
            </span>
            <span class="flex items-center gap-1">
                <svg
                    width="12"
                    height="12"
                    viewBox="0 0 12 12"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M6.19289 2.0647V5.49341L8.12746 7.43286L8.19875 7.50317L8.12746 7.57349L7.57375 8.12817L7.50343 8.19849L7.43214 8.12817L5.23683 5.93188L5.20753 5.90259V2.0647H6.19289Z"
                        fill="#737373"
                        stroke="#737373"
                        stroke-width="0.2"
                    />
                    <path
                        d="M1.87187 0.100403V1.62286C2.35466 1.16683 2.9153 0.80009 3.52812 0.540833C4.21525 0.250177 4.95392 0.100509 5.7 0.100403C6.80757 0.100403 7.89041 0.428427 8.81133 1.04376C9.7322 1.6591 10.45 2.5342 10.8738 3.55743C11.2975 4.58059 11.4082 5.70664 11.1922 6.79279C10.9761 7.87896 10.4431 8.87687 9.65996 9.65997C8.87686 10.4431 7.87895 10.9761 6.79277 11.1922C5.70663 11.4082 4.58058 11.2975 3.55742 10.8738C2.53419 10.45 1.65908 9.73221 1.04375 8.81134C0.428414 7.89043 0.100391 6.80759 0.10039 5.70001V5.6004H1.08574V5.70001C1.08331 6.7783 1.45847 7.82369 2.14629 8.65411C2.83417 9.48447 3.7915 10.0476 4.85137 10.2459C5.91138 10.4442 7.00744 10.2648 7.94902 9.73907C8.89056 9.21341 9.61915 8.37527 10.0066 7.36896C10.3941 6.36255 10.4161 5.2517 10.0701 4.23029C9.72414 3.20894 9.03136 2.34093 8.11211 1.77716C7.19285 1.21345 6.10508 0.989655 5.03789 1.14435C4.0471 1.28801 3.13267 1.75003 2.42949 2.45685H4.22832V3.44318H0.885547V0.100403H1.87187Z"
                        fill="#737373"
                        stroke="#737373"
                        stroke-width="0.2"
                    />
                </svg>

                Posted {{ ad.created_at ? formatDate(ad.created_at) : '' }}
            </span>
        </div>

        <div class="border-gray-lightest my-3 border"></div>

        <!-- Description -->
        <div class="mb-4">
            <h3 class="text-nlarge text-black-dark mb-2 font-medium">
                Description
            </h3>
            <p
                class="text-small text-pcity mb-2 leading-relaxed whitespace-pre-line"
            >
                {{ ad.description || 'No description provided.' }}
            </p>
        </div>

        <p class="text-small text-black-dark my-5 font-medium">
            Serious buyers only. Price slightly negotiable.
        </p>

        <!-- Contact Number -->
        <div class="border-gray-normal mb-5 rounded-xl border p-4">
            <div class="flex items-center justify-between gap-3">
                <div class="">
                    <p class="text-small text-pcity">Contact Number</p>
                    <p class="text-normal text-black-dark font-medium">
                        {{ fullPhoneNumber ? fullPhoneNumber : '••••••••••' }}
                    </p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        v-if="fullPhoneNumber"
                        @click="onWhatsAppClick"
                        aria-label="WhatsApp"
                    >
                        <svg
                            width="38"
                            height="38"
                            viewBox="0 0 38 38"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <g clip-path="url(#clip0_163_1649)">
                                <path
                                    d="M0.810911 18.7726C0.81002 21.9653 1.65077 25.0828 3.24944 27.8306L0.65802 37.2189L10.3409 34.6997C13.0191 36.1464 16.0197 36.9044 19.069 36.9046H19.077C29.1433 36.9046 37.3375 28.7769 37.3418 18.7869C37.3438 13.946 35.4455 9.39393 31.9967 5.96922C28.5485 2.5448 23.9626 0.65791 19.0763 0.655701C9.00882 0.655701 0.815215 8.78299 0.811059 18.7726"
                                    fill="url(#paint0_linear_163_1649)"
                                />
                                <path
                                    d="M0.158828 18.7667C0.157789 22.0743 1.02867 25.3033 2.68434 28.1495L0 37.8744L10.0301 35.2649C12.7937 36.76 15.9052 37.5483 19.0714 37.5494H19.0796C29.507 37.5494 37.9955 29.1294 38 18.7817C38.0018 13.7669 36.0353 9.05122 32.4633 5.50381C28.8908 1.95685 24.1408 0.00206202 19.0796 0C8.65034 0 0.162984 8.41891 0.158828 18.7667ZM6.1321 27.6593L5.75759 27.0694C4.18327 24.5856 3.35231 21.7152 3.3535 18.7679C3.35677 10.1671 10.4111 3.16961 19.0855 3.16961C23.2863 3.17138 27.2341 4.79625 30.2035 7.74434C33.1727 10.6927 34.8065 14.612 34.8055 18.7805C34.8016 27.3814 27.7471 34.3797 19.0796 34.3797H19.0733C16.2511 34.3782 13.4832 33.6262 11.0693 32.205L10.4948 31.867L4.54278 33.4154L6.1321 27.6593Z"
                                    fill="url(#paint1_linear_163_1649)"
                                />
                                <path
                                    d="M14.3506 10.921C13.9965 10.14 13.6237 10.1242 13.2869 10.1105C13.0111 10.0987 12.6959 10.0996 12.3809 10.0996C12.0656 10.0996 11.5533 10.2173 11.1203 10.6864C10.6869 11.156 9.46556 12.2907 9.46556 14.5985C9.46556 16.9063 11.1597 19.1369 11.3958 19.4501C11.6323 19.7628 14.6664 24.6504 19.4716 26.5306C23.4651 28.0932 24.2778 27.7824 25.1446 27.7041C26.0114 27.626 27.9417 26.5697 28.3355 25.4743C28.7296 24.3791 28.7296 23.4403 28.6115 23.2441C28.4933 23.0486 28.178 22.9313 27.7053 22.6968C27.2325 22.4623 24.9081 21.3273 24.4748 21.1707C24.0414 21.0143 23.7262 20.9363 23.411 21.406C23.0957 21.8749 22.1904 22.9313 21.9144 23.2441C21.6388 23.5577 21.3628 23.5967 20.8902 23.3621C20.4171 23.1267 18.8946 22.632 17.0883 21.0341C15.6829 19.7907 14.7341 18.2552 14.4583 17.7855C14.1825 17.3165 14.4287 17.0623 14.6658 16.8286C14.8782 16.6184 15.1387 16.2808 15.3753 16.007C15.611 15.7331 15.6897 15.5376 15.8473 15.2248C16.0051 14.9116 15.9262 14.6377 15.8081 14.4031C15.6897 14.1684 14.771 11.8485 14.3506 10.921Z"
                                    fill="white"
                                />
                            </g>
                            <defs>
                                <linearGradient
                                    id="paint0_linear_163_1649"
                                    x1="1834.85"
                                    y1="3656.98"
                                    x2="1834.85"
                                    y2="0.655701"
                                    gradientUnits="userSpaceOnUse"
                                >
                                    <stop stop-color="#1FAF38" />
                                    <stop offset="1" stop-color="#60D669" />
                                </linearGradient>
                                <linearGradient
                                    id="paint1_linear_163_1649"
                                    x1="1900"
                                    y1="3787.44"
                                    x2="1900"
                                    y2="0"
                                    gradientUnits="userSpaceOnUse"
                                >
                                    <stop stop-color="#F9F9F9" />
                                    <stop offset="1" stop-color="white" />
                                </linearGradient>
                                <clipPath id="clip0_163_1649">
                                    <rect width="38" height="38" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                    </button>
                    <button
                        v-if="fullPhoneNumber"
                        @click="onCallClick"
                        aria-label="Call"
                    >
                        <svg
                            width="35"
                            height="35"
                            viewBox="0 0 37 37"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle
                                cx="18.5"
                                cy="18.5"
                                r="18.5"
                                fill="#7B7BFF"
                            />
                            <path
                                d="M25.125 26C23.3889 26 21.6736 25.6217 19.9792 24.865C18.2847 24.1083 16.7431 23.0353 15.3542 21.6458C13.9653 20.2564 12.8925 18.7147 12.1358 17.0208C11.3792 15.3269 11.0006 13.6117 11 11.875C11 11.625 11.0833 11.4167 11.25 11.25C11.4167 11.0833 11.625 11 11.875 11H15.25C15.4444 11 15.6181 11.0661 15.7708 11.1983C15.9236 11.3306 16.0139 11.4867 16.0417 11.6667L16.5833 14.5833C16.6111 14.8056 16.6042 14.9931 16.5625 15.1458C16.5208 15.2986 16.4444 15.4306 16.3333 15.5417L14.3125 17.5833C14.5903 18.0972 14.92 18.5936 15.3017 19.0725C15.6833 19.5514 16.1036 20.0133 16.5625 20.4583C16.9931 20.8889 17.4444 21.2883 17.9167 21.6567C18.3889 22.025 18.8889 22.3617 19.4167 22.6667L21.375 20.7083C21.5 20.5833 21.6633 20.4897 21.865 20.4275C22.0667 20.3653 22.2644 20.3478 22.4583 20.375L25.3333 20.9583C25.5278 21.0139 25.6875 21.1147 25.8125 21.2608C25.9375 21.4069 26 21.57 26 21.75V25.125C26 25.375 25.9167 25.5833 25.75 25.75C25.5833 25.9167 25.375 26 25.125 26Z"
                                fill="white"
                            />
                        </svg>
                    </button>
                    <template v-if="!fullPhoneNumber">
                        <button
                            @click="emits('show-premium')"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-green-500 text-white"
                            aria-label="WhatsApp"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                            >
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                                />
                            </svg>
                        </button>
                        <button
                            @click="emits('show-premium')"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-500 text-white"
                            aria-label="Call"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"
                                />
                            </svg>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        <!-- Key Specifications -->
        <div v-if="Object.keys(highlightAttributes).length > 0" class="my-7">
            <h3 class="text-normal text-black-dark mb-5 font-medium">
                Key Specifications
            </h3>
            <div class="grid grid-cols-3 gap-x-3 gap-y-6">
                <div
                    v-for="(attrData, key) in highlightAttributes"
                    :key="key"
                    class="flex items-center gap-2"
                >
                    <div
                        class="flex h-11 w-11 min-w-11 shrink-0 items-center justify-center rounded bg-gray-100"
                    >
                        <div
                            v-if="getCustomFieldIcon(attrData)"
                            class="[&>svg]:h-4 [&>svg]:w-4 [&>svg]:text-[#445F77]"
                            v-html="getCustomFieldIcon(attrData) || ''"
                        />
                        <svg
                            v-else
                            class="h-5 w-5 text-gray-500"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <div class="flex min-w-0 flex-col items-start text-left">
                        <p class="text-xsmall mb-0.5 text-gray-400">
                            {{ getAttributeLabel(key, attrData) }}
                        </p>
                        <p class="text-xsmall text-pcity font-medium">
                            {{
                                formatAttributeValue(
                                    getAttrValue(attrData),
                                    getAttrType(attrData),
                                )
                            }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- More Details -->
        <div v-if="Object.keys(moreDetailsAttributes).length > 0">
            <h3 class="text-normal text-black-dark my-5 font-medium">
                More Details
            </h3>
            <div
                class="border-gray-normal grid grid-cols-2 overflow-hidden rounded-xl border"
            >
                <div
                    v-for="(attrData, key, index) in moreDetailsAttributes"
                    :key="key"
                    :class="[
                        'border-gray-normal flex items-center justify-between border-b px-4 py-3',
                        index % 2 === 1 ? '' : '',
                    ]"
                >
                    <span class="text-xsmall text-pcity">{{
                        getAttributeLabel(key, attrData)
                    }}</span>
                    <span class="text-small text-black-light font-medium">
                        {{
                            formatAttributeValue(
                                getAttrValue(attrData),
                                getAttrType(attrData),
                            )
                        }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
