<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface Ad {
    id: number;
    title: string;
    price: string;
    location: string;
    description: string;
    category: string;
    condition: string;
    adId: string;
    shipping: string;
    postedAt: string;
}

interface Props {
    ad: Ad;
}

defineProps<Props>();
</script>

<template>
    <div class="space-y-6">
        <!-- Title and Price -->
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                {{ ad.title }}, {{ ad.location.split(',')[0] }}
            </h1>
            <div class="text-4xl font-bold text-gray-900 mb-4">
                {{ ad.price }}
            </div>
        </div>

        <!-- Location -->
        <div class="flex items-center space-x-2 text-gray-600">
            <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"
                />
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                />
            </svg>
            <span>{{ ad.location }}</span>
        </div>

        <!-- Posted Date and Actions -->
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Posted: {{ ad.postedAt }}
            </div>
            <div class="flex items-center space-x-4">
                <button
                    class="flex items-center space-x-1 text-gray-600 hover:text-gray-900"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                        />
                    </svg>
                    <span class="text-sm">Save</span>
                </button>
                <button
                    class="flex items-center space-x-1 text-gray-600 hover:text-gray-900"
                >
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8.684 13.342c-.396 0-.72-.316-.72-.72V8.72c0-.404.324-.72.72-.72h4.632c.396 0 .72.316.72.72v3.902c0 .404-.324.72-.72.72h-4.632zm5.28 0c-.396 0-.72-.316-.72-.72V8.72c0-.404.324-.72.72-.72h4.632c.396 0 .72.316.72.72v3.902c0 .404-.324.72-.72.72h-4.632z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M8 12h8m-8-4h8m-8 8h8"
                        />
                    </svg>
                    <span class="text-sm">Share</span>
                </button>
            </div>
        </div>

        <!-- Description -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-2">
                Description
            </h2>
            <p class="text-gray-700 leading-relaxed">{{ ad.description }}</p>
        </div>

        <!-- Highlights -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-3">
                Highlights
            </h2>
            <div class="space-y-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg
                            class="w-5 h-5 text-blue-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                            />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600">Price</div>
                        <div class="font-semibold text-gray-900">
                            {{ ad.price }}
                        </div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg
                            class="w-5 h-5 text-green-600"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"
                            />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600">Shipping</div>
                        <div class="font-semibold text-gray-900">
                            {{ ad.shipping }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- More Details -->
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-3">
                More Details
            </h2>
            <div class="space-y-2 text-gray-700">
                <div>
                    <span class="font-medium">Condition:</span>
                    {{ ad.condition }}
                </div>
                <div>
                    <span class="font-medium">Ad ID:</span> {{ ad.adId }}
                </div>
            </div>
        </div>

        <!-- Flag Button -->
        <div>
            <button
                class="flex items-center space-x-2 text-gray-600 hover:text-gray-900"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"
                    />
                </svg>
                <span>Flag</span>
            </button>
        </div>

        <!-- More Info Section -->
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-sm text-gray-600">
                <span class="font-medium">More info about this ad:</span> This
                ad is in the
                <Link
                    :href="`/category/${ad.category.toLowerCase().replace(/\s+/g, '-')}`"
                    class="text-blue-600 hover:underline"
                >
                    {{ ad.category }}
                </Link>
                category. You might also be interested in related categories or
                nearby locations for a wider search.
            </p>
        </div>
    </div>
</template>

