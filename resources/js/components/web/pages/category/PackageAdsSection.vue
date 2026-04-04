<script setup lang="ts">
import { computed } from 'vue';
import { asset } from '@/lib/utils';
import { hexToRgba } from '@/utils/packageUtils';
import AdCard from './AdCard.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';
import type { FormattedAd } from '@/types';
import type { ViewType } from './CategoryFilters.vue';

interface PackageInfo {
    id: number;
    title: string;
    slug: string;
    ribbon_color?: string | null;
    /** Some payloads may use camelCase */
    ribbonColor?: string | null;
    icon?: string | null;
}

interface SimplePackageFromApi {
    id: number;
    title?: string;
    slug?: string;
    ribbon_color?: string | null;
    ribbonColor?: string | null;
    icon?: string | null;
}

interface FormattedAdFromApi {
    id: number;
    slug: string;
    title: string;
    description?: string;
    city?: string | null;
    address?: string | null;
    images?: Array<{ image_url?: string; image_path?: string; is_primary?: boolean }>;
    is_wishlisted?: boolean;
    category?: { name?: string } | string;
    created_at?: string;
    price?: number | string | null;
    /** Set by PHP formatAds(..., loadPackages: true) */
    simple_packages?: SimplePackageFromApi[];
}

interface PackageGroupFromApi {
    key: string;
    package: PackageInfo | null;
    /** Top-level ribbon from backend (same as DB `packages.ribbon_color`) */
    ribbon_color?: string | null;
    ribbonColor?: string | null;
    ads: FormattedAdFromApi[];
}

interface Props {
    packageAds: {
        groups: PackageGroupFromApi[];
    };
    viewType?: ViewType;
}

const props = withDefaults(defineProps<Props>(), {
    viewType: 'with-image',
});

const formatDate = (dateString?: string): string => {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000);

    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;
    return `${Math.floor(diffInSeconds / 604800)} weeks ago`;
};

const toFormattedAd = (ad: FormattedAdFromApi): FormattedAd => {
    const primaryImage = ad.images?.find(img => img.is_primary) || ad.images?.[0];
    let imageUrl = asset('assets/images/no-image-available.jpg');
    if (primaryImage) {
        if (primaryImage.image_url) {
            imageUrl = primaryImage.image_url;
        } else if (primaryImage.image_path) {
            imageUrl = `/storage/${primaryImage.image_path}`;
        }
    }
    const categoryName = typeof ad.category === 'object' && ad.category?.name
        ? ad.category.name
        : (typeof ad.category === 'string' ? ad.category : 'Uncategorized');
    return {
        id: ad.id,
        slug: ad.slug,
        title: ad.title,
        description: ad.description || '',
        location: ad.city || ad.address || 'Location not specified',
        image: imageUrl,
        imageCount: ad.images?.length || 0,
        images: ad.images || [],
        is_wishlisted: ad.is_wishlisted || false,
        category: categoryName,
        postedDate: formatDate(ad.created_at),
        price: ad.price != null ? (typeof ad.price === 'number' ? Number(ad.price).toLocaleString() : String(ad.price)) : null,
        simple_packages: Array.isArray(ad.simple_packages) ? ad.simple_packages : [],
    };
};

function normalizeRibbonColor(raw: unknown): string | null {
    if (typeof raw !== 'string') return null;
    const s = raw.trim();
    return s !== '' ? s : null;
}

function packageRibbonColor(pkg: PackageInfo | null | undefined): string | null {
    if (!pkg) return null;
    return normalizeRibbonColor(pkg.ribbon_color ?? pkg.ribbonColor ?? null);
}

function ribbonFromAdsPackages(ads: FormattedAdFromApi[], packageId: number | undefined): string | null {
    for (const ad of ads) {
        const list = ad.simple_packages;
        if (!list?.length) continue;
        const hit = packageId != null ? list.find(p => p.id === packageId) : undefined;
        const pkg = hit ?? list[0];
        const n = normalizeRibbonColor(pkg?.ribbon_color ?? pkg?.ribbonColor ?? null);
        if (n) return n;
    }
    return null;
}

function resolveGroupRibbonColor(group: PackageGroupFromApi, ads: FormattedAdFromApi[]): string | null {
    const pkgId = group.package?.id;
    return (
        normalizeRibbonColor(group.ribbon_color)
        ?? normalizeRibbonColor(group.ribbonColor)
        ?? packageRibbonColor(group.package)
        ?? ribbonFromAdsPackages(ads, pkgId)
    );
}

const groupsWithAds = computed(() =>
    (props.packageAds?.groups ?? [])
        .map((group: PackageGroupFromApi) => {
            const rawAds = group.ads ?? [];
            return {
                key: group.key,
                packageTitle:
                    group.package?.title
                    ?? group.key.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase()),
                ribbonColor: resolveGroupRibbonColor(group, rawAds),
                ads: rawAds.map(toFormattedAd),
            };
        })
        .filter(g => g.ads.length > 0)
);

function packageCardBorderStyle(ribbonColor: string | null): Record<string, string> {
    if (!ribbonColor) return {};
    return {
        borderTop: `4px solid ${ribbonColor}`,
        borderTopLeftRadius: '0.5rem',
        borderTopRightRadius: '0.5rem',
    };
}

function packageContentTintStyle(ribbonColor: string | null): Record<string, string> {
    if (!ribbonColor) return {};
    return { backgroundColor: hexToRgba(ribbonColor, 0.08) };
}

function ribbonBadgeStyle(ribbonColor: string | null) {
    const color = ribbonColor || '#3b82f6';
    return {
        backgroundColor: color,
        clipPath: 'polygon(15px 0, 100% 0, 100% 100%, 0 100%)',
        borderTopRightRadius: '0.5rem',
    };
}
</script>

<template>
    <div v-if="groupsWithAds.length > 0" class="space-y-4">
        <div v-for="group in groupsWithAds" :key="group.key" class="space-y-0">
            <div
                v-for="ad in group.ads"
                :key="ad.id"
                class="relative my-10"
            >
                <!-- Same stacking as account AdCard: ribbon shares the bordered box; overflow-hidden only on inner -->
                <div
                    class="relative rounded-lg border border-gray-200 transition-all duration-300"
                    :style="packageCardBorderStyle(group.ribbonColor)"
                >
                    <div
                        class="pointer-events-none absolute -top-7 right-0   px-6 py-1 text-white font-medium text-small shadow-sm"
                        :style="ribbonBadgeStyle(group.ribbonColor)"
                    >
                        {{ group.packageTitle }}
                    </div>
                    <div
                        class="relative z-0 overflow-hidden rounded-lg"
                        :style="packageContentTintStyle(group.ribbonColor)"
                    >
                        <AdCard
                            v-if="viewType === 'no-image'"
                            :ad="ad"
                            class="!rounded-none border-0 shadow-none"
                        />
                        <AdCardImg
                            v-else-if="viewType === 'with-image'"
                            :ad="ad"
                            class="!rounded-none border-0 shadow-none"
                        />
                        <AdCardDetails
                            v-else-if="viewType === 'details'"
                            :ad="ad"
                            class="!rounded-none border-0 shadow-none"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
