<script setup lang="ts">
interface ReviewData {
    title: string;
    categoryPath: string;
    description: string;
    uploadedImages: Array<{ path: string; url: string; name: string }>;
    price: string;
    phoneNumber: string;
    website: string;
    condition: string;
    canShip: boolean;
    shippingCost: string;
    address: string;
    city: string;
    postalCode: string;
    attributes: Record<string, any>;
    customFields?: Array<{
        id: number;
        name: string;
        slug: string;
        type: string;
        options?: string[];
    }>;
}

interface Props {
    reviewData: ReviewData;
    isCompleted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
});

const formatAttributeValue = (value: any, fieldType: string, options?: string[]): string => {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }

    if (fieldType === 'boolean' || fieldType === 'checkbox') {
        return value ? 'Yes' : 'No';
    }

    if (fieldType === 'select' && options && Array.isArray(options)) {
        const option = options.find(opt => opt === value || opt.split(':')[0] === value);
        return option ? (option.includes(':') ? option.split(':')[1] : option) : String(value);
    }

    return String(value);
};

const getAttributeLabel = (slug: string): string => {
    if (!props.reviewData.customFields) return slug;
    const field = props.reviewData.customFields.find(f => f.slug === slug);
    return field ? field.name : slug;
};
</script>

<template>
    <div class="space-y-6">
        <div class="flex items-center gap-2">
            <h2 class="text-xl font-semibold text-gray-900">Review Your Ad</h2>
            <svg
                v-if="isCompleted"
                class="h-5 w-5 text-green-600"
                fill="currentColor"
                viewBox="0 0 20 20"
            >
                <path
                    fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd"
                />
            </svg>
        </div>

        <p class="text-sm text-gray-600">
            Please review all the information below. Once you click "Post your ad", your ad will be published.
        </p>

        <div class="space-y-6 divide-y divide-gray-200">
            <!-- Title -->
            <div class="pt-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Title</h3>
                <p class="text-base text-gray-900">{{ reviewData.title || 'Not provided' }}</p>
            </div>

            <!-- Category -->
            <div class="pt-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Category</h3>
                <p class="text-base text-gray-900">{{ reviewData.categoryPath || 'Not selected' }}</p>
            </div>

            <!-- Description -->
            <div class="pt-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">Description</h3>
                <p class="text-base text-gray-900 whitespace-pre-wrap">{{ reviewData.description || 'Not provided' }}</p>
            </div>

            <!-- Images -->
            <div class="pt-4" v-if="reviewData.uploadedImages && reviewData.uploadedImages.length > 0">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Images</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div
                        v-for="(image, index) in reviewData.uploadedImages"
                        :key="index"
                        class="relative aspect-square rounded-lg overflow-hidden border border-gray-200"
                    >
                        <img
                            :src="image.url"
                            :alt="image.name || `Image ${index + 1}`"
                            class="w-full h-full object-cover"
                            @error="($event.target as HTMLImageElement).src = 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\'%3E%3Crect fill=\'%23ddd\' width=\'100\' height=\'100\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'14\' dy=\'10.5\' x=\'50%25\' text-anchor=\'middle\'%3EImage%3C/text%3E%3C/svg%3E'"
                        />
                        <div
                            v-if="index === 0"
                            class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-2 py-1 rounded"
                        >
                            Primary
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="pt-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div v-if="reviewData.price">
                        <span class="text-sm font-medium text-gray-600">Price:</span>
                        <span class="ml-2 text-base text-gray-900">{{ reviewData.price }}</span>
                    </div>
                    <div v-if="reviewData.phoneNumber">
                        <span class="text-sm font-medium text-gray-600">Phone:</span>
                        <span class="ml-2 text-base text-gray-900">{{ reviewData.phoneNumber }}</span>
                    </div>
                    <div v-if="reviewData.website">
                        <span class="text-sm font-medium text-gray-600">Website:</span>
                        <a :href="reviewData.website" target="_blank" class="ml-2 text-base text-blue-600 hover:underline">
                            {{ reviewData.website }}
                        </a>
                    </div>
                    <div v-if="reviewData.condition">
                        <span class="text-sm font-medium text-gray-600">Condition:</span>
                        <span class="ml-2 text-base text-gray-900 capitalize">{{ reviewData.condition.replace('_', ' ') }}</span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Can Ship:</span>
                        <span class="ml-2 text-base text-gray-900">{{ reviewData.canShip ? 'Yes' : 'No' }}</span>
                    </div>
                    <div v-if="reviewData.shippingCost">
                        <span class="text-sm font-medium text-gray-600">Shipping Cost:</span>
                        <span class="ml-2 text-base text-gray-900">{{ reviewData.shippingCost }}</span>
                    </div>
                </div>
            </div>

            <!-- Custom Fields / Attributes -->
            <div class="pt-4" v-if="reviewData.attributes && Object.keys(reviewData.attributes).length > 0">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Additional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div
                        v-for="(value, slug) in Object.fromEntries(Object.entries(reviewData.attributes).filter(([_, v]) => v !== null && v !== undefined && v !== ''))"
                        :key="slug"
                    >
                        <span class="text-sm font-medium text-gray-600">{{ getAttributeLabel(slug) }}:</span>
                        <span class="ml-2 text-base text-gray-900">
                            {{
                                formatAttributeValue(
                                    value,
                                    reviewData.customFields?.find(f => f.slug === slug)?.type || 'text',
                                    reviewData.customFields?.find(f => f.slug === slug)?.options
                                )
                            }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="pt-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Address</h3>
                <div class="space-y-1">
                    <p v-if="reviewData.address" class="text-base text-gray-900">{{ reviewData.address }}</p>
                    <p v-if="reviewData.city || reviewData.postalCode" class="text-base text-gray-900">
                        {{ reviewData.city }}{{ reviewData.city && reviewData.postalCode ? ', ' : '' }}{{ reviewData.postalCode }}
                    </p>
                    <p v-if="!reviewData.address && !reviewData.city && !reviewData.postalCode" class="text-base text-gray-500">
                        No address provided
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

