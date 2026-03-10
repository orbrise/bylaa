<script setup lang="ts">
import { computed } from 'vue';
import { asset } from '@/lib/utils';
import AdCard from './AdCard.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';
import type { FormattedAd } from '@/types';
import type { ViewType } from './CategoryFilters.vue';

interface PackageInfo {
    id: number;
    title: string;
    slug: string;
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
}

interface PackageGroupFromApi {
    key: string;
    package: PackageInfo | null;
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
    };
};

const groupsWithAds = computed(() =>
    (props.packageAds?.groups ?? [])
        .map(group => ({
            key: group.key,
            shortLabel: group.package?.title ?? group.key.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase()),
            ads: (group.ads ?? []).map(toFormattedAd),
        }))
        .filter(g => g.ads.length > 0)
);
</script>

<template>
    <div v-if="groupsWithAds.length > 0" class="space-y-4">
        <div v-for="group in groupsWithAds" :key="group.key" class="space-y-4">
            <div
                v-for="ad in group.ads"
                :key="ad.id"
                class="relative"
            >
                <span
                    class="absolute top-3 right-3  px-2 py-1 text-xsmall font-medium rounded-md bg-gray-800/90 text-white"
                >
                    {{ group.shortLabel }}
                </span>
                <template v-if="viewType === 'no-image'">
                    <AdCard :ad="ad" />
                </template>
                <template v-else-if="viewType === 'with-image'">
                    <AdCardImg :ad="ad" />
                </template>
                <template v-else-if="viewType === 'details'">
                    <AdCardDetails :ad="ad" />
                </template>
            </div>
        </div>
    </div>
</template>
