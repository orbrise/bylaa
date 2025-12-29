<script setup lang="ts">
import type { AdDetails } from '@/types';
import WishlistButton from '@/components/web/WishlistButton.vue';

interface Props {
    ad: AdDetails;
    isWishlisted?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isWishlisted: false,
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth',
    });
}

function formatAttributeName(key: string): string {
    // Convert snake_case to Title Case
    return key
        .split('_')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
}

function formatAttributeValue(value: any, attributeType?: string): string {
    if (value === null || value === undefined || value === '') {
        return 'Not specified';
    }
    
    // Handle checkbox/radio/boolean attributes
    // Check if it's a boolean type or checkbox/radio type
    if (attributeType === 'checkbox' || attributeType === 'radio' || attributeType === 'boolean') {
        // Handle boolean values
        if (typeof value === 'boolean') {
            return value ? 'Yes' : 'No';
        }
        // Handle string/number values that represent true/false
        if (value === '1' || value === 1 || value === 'true' || value === true) {
            return 'Yes';
        }
        if (value === '0' || value === 0 || value === 'false' || value === false) {
            return 'No';
        }
        // For any other value, treat as "No"
        return 'No';
    }
    
    // Handle boolean values (for non-checkbox/radio attributes)
    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }
    
    // Handle date values
    if (value instanceof Date) {
        return value.toLocaleDateString();
    }
    
    // Return as string
    return String(value);
}

</script>

<template>
    <div class="space-y-6 text-gray-800">
        <!-- Title -->
        <h1 class="text-xl font-semibold">
            {{ ad.title }} –, {{ ad.location.split(',')[0] }}
        </h1>

        <!-- Location + Posted + Actions -->
        <div
            class="text-md flex items-center justify-between border-b pb-3 text-gray-300"
        >
            <!-- Location -->
            <div class="flex items-center gap-1 text-gray-600 underline">
                <svg
                    class="h-5 w-5 text-teal-600"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.05 2.636a7 7 0 119.9 9.9L10 17.485l-4.95-4.95a7 7 0 010-9.9zM10 9a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"
                    />
                </svg>
                {{ ad.location }}
            </div>

            <!-- Posted + Save + Share -->
            <div class="flex items-center gap-4 text-gray-800">
                <span>Posted: {{ ad.postedAt }}</span>

                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1">
                        <WishlistButton :ad-id="ad.id" :is-wishlisted="isWishlisted" size="sm" />
                        <span class="text-sm">Save</span>
                    </div>

                    <button class="flex items-center gap-1 hover:text-black">
                        <img
                            src="/assets/web/images/1400.svg"
                            class="h-4 w-4"
                        />
                        <span>Share</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Price -->
        <div v-if="ad.price" class="mb-4">
            <div class="text-3xl font-bold text-gray-900">
                {{ ad.price }}
            </div>
        </div>

        <!-- Description -->
        <div>
            <h2 class="pb-6 text-lg font-semibold">Description</h2>
            <div class="text-md space-y-1 whitespace-pre-line text-gray-700">
                {{ ad.description }}
            </div>
            <div class="border-b py-3 text-gray-300"></div>
        </div>

        <!-- Highlights -->
        <div>
            <h2 class="pb-6 text-lg font-semibold">Highlights</h2>

            <div class="flex w-[50%] justify-between text-sm">
                <div class="flex items-center gap-3">
                    <div class="rounded p-2">
                        <img
                            src="/assets/web/images/1407.svg"
                            alt="From date"
                            class="h-5 w-5"
                        />
                    </div>
                    <div>
                        <div class="text-gray-900">from</div>
                        <div class="text-md font-medium text-gray-700">
                            Dec 26th
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="rounded p-2">
                        <img
                            src="/assets/web/images/1407.svg"
                            alt="To date"
                            class="h-5 w-5"
                        />
                    </div>
                    <div>
                        <div class="text-gray-900">to</div>
                        <div class="text-md font-medium text-gray-700">
                            Dec 26th
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-b py-3 text-gray-300"></div>
        </div>

        <!-- More details -->
        <div>
            <h2 class="mb-4 text-lg font-bold">More details</h2>

            <div class="grid grid-cols-2 gap-10 text-sm">
                <div class="border-l-3 border-gray-200 pl-4">
                    <div class="text-medium text-gray-600">Address</div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        {{ ad.location || 'Not specified' }}
                    </div>
                </div>

                <div v-if="ad.phoneNumber" class="border-l-3 border-gray-200 pl-4">
                    <div class="text-medium text-gray-600">Phone Number</div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        <a :href="`tel:${ad.phoneNumber}`" class="text-blue-600 hover:underline">
                            {{ ad.phoneNumber }}
                        </a>
                    </div>
                </div>

                <div v-if="ad.website" class="border-l-3 border-gray-200 pl-4">
                    <div class="font-medium text-gray-600">Website</div>
                    <div class="text-md mt-1">
                        <a :href="ad.website" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline">
                            {{ ad.website }}
                        </a>
                    </div>
                </div>

                <div class="border-l-3 border-gray-200 pl-4">
                    <div class="text-medium text-gray-600">Ad ID</div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        {{ ad.adId }}
                    </div>
                </div>

                <div v-if="ad.category" class="border-l-3 border-gray-200 pl-4">
                    <div class="text-medium text-gray-600">Category</div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        {{ ad.category }}
                    </div>
                </div>

                <div v-if="ad.condition" class="border-l-3 border-gray-200 pl-4">
                    <div class="font-medium text-gray-600">Condition</div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        {{ ad.condition }}
                    </div>
                </div>
            </div>
            <div class="border-b py-3 text-gray-300"></div>
        </div>

        <!-- Category Attributes -->
        <div v-if="ad.attributes && Object.keys(ad.attributes).length > 0">
            <h2 class="mb-4 text-lg font-bold">Attributes</h2>
            <div class="grid grid-cols-2 gap-10 text-sm">
                <div
                    v-for="(attrData, key) in ad.attributes"
                    :key="key"
                    class="border-l-3 border-gray-200 pl-4"
                >
                    <div class="text-medium text-gray-600">
                        {{ formatAttributeName(key) }}
                    </div>
                    <div class="text-md mt-1 font-medium text-gray-700">
                        {{ formatAttributeValue(
                            typeof attrData === 'object' && attrData !== null && 'value' in attrData 
                                ? attrData.value 
                                : attrData,
                            typeof attrData === 'object' && attrData !== null && 'type' in attrData 
                                ? attrData.type 
                                : undefined
                        ) }}
                    </div>
                </div>
            </div>
            <div class="border-b py-3 text-gray-300"></div>
        </div>

        <!-- Footer -->
        <div class="text-md flex items-center justify-between text-gray-600">
            <span>Ad ID: {{ ad.adId }}</span>
            <div class="flex items-center gap-4">
                <button
                    class="flex items-center gap-1 text-gray-600 hover:text-black"
                >
                    <img
                        src="/assets/web/images/1425.svg"
                        alt="Flag"
                        class="h-5 w-5"
                    />
                    <span>Flag</span>
                </button>

                <button
                    class="flex items-center gap-1 text-gray-600 hover:text-black"
                >
                    <img
                        src="/assets/web/images/1426.svg"
                        alt="Block ad"
                        class="h-5 w-5"
                    />
                    <span>Block ad</span>
                </button>
            </div>
        </div>
        <!-- More info about this ad -->
<!-- More info about this ad -->
<div class="border-t text-gray-300 pt-6 mt-8">
    <h3 class="mb-4 text-lg font-semibold text-gray-900">
        More info about this ad
    </h3>

    <div class="space-y-4 text-sm leading-relaxed text-gray-700">
        <p>
            <strong>Microsoft Fabric Online Free Demo – in Hyderabad</strong>
            has been posted in the
            <a href="#" class="text-teal-600 hover:underline">
                Other Classes
            </a>
            category on Locanto.
        </p>

        <p>
            If you're still wanting to browse, there is so much to explore in
            the Other Classes category! Take a look at the ads
            <a href="#" class="text-teal-600 hover:underline">
                Best Graphic Designing Institute in Ghaziabad
            </a>,
            <a href="#" class="text-teal-600 hover:underline">Noida</a>,
            <a href="#" class="text-teal-600 hover:underline">
                Private Engineering College in Nagpur - RCOEM India
            </a>,
            <a href="#" class="text-teal-600 hover:underline">Nagpur</a>
            and
            <a href="#" class="text-teal-600 hover:underline">
                Microsoft Fabric Online Free Demo – 27th Dec in ameerpet
            </a>,
            Hyderabad to discover more of what you’re looking for. Right now,
            there are 24 classified ads in Other Classes in Hyderabad on Locanto.
        </p>

        <p>
            You can find the Other Classes category under Classes. Want something
            else? Check out the related categories
            <a href="#" class="text-teal-600 hover:underline">
                Computer Classes
            </a>,
            <a href="#" class="text-teal-600 hover:underline">
                Language Classes
            </a>
            and
            <a href="#" class="text-teal-600 hover:underline">
                SSC Exam Coaching Hyderabad
            </a>.
        </p>

        <p>
            Interested in more? Widen your search to view ads in nearby areas of
            Hyderabad. This includes
            <a href="#" class="text-teal-600 hover:underline">
                Other Classes in Gaddi Annaram
            </a>,
            <a href="#" class="text-teal-600 hover:underline">
                Uppal Kalan
            </a>
            and
            <a href="#" class="text-teal-600 hover:underline">
                Amberpet
            </a>.
            There are more ads within a 15 km radius for this category. If you
            want to view those ads,
            <a href="#" class="text-teal-600 hover:underline">
                click here
            </a>.
        </p>
    </div>

    <!-- Back to top -->
    <div class="mt-6 flex justify-center">
        <button
            @click="scrollToTop"
            class="flex items-center gap-2 rounded-full border border-teal-600 px-4 py-1.5 text-sm font-medium text-teal-600 bg-teal-50"
        >
            Back to top
            <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 15l7-7 7 7"
                />
            </svg>
        </button>
    </div>
</div>

    </div>
</template>
