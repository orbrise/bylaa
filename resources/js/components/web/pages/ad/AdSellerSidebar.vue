<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Seller {
    id: string;
    registeredDate: string;
    rating: number;
    followers: number;
    isOnline: boolean;
    phone: string;
}

interface Props {
    seller: Seller;
    adId: number;
}

const props = defineProps<Props>();

const showPhone = ref(false);
const currentSafetyTip = ref(1);
const totalSafetyTips = 12;

const nextSafetyTip = () => {
    currentSafetyTip.value =
        currentSafetyTip.value >= totalSafetyTips
            ? 1
            : currentSafetyTip.value + 1;
};

const prevSafetyTip = () => {
    currentSafetyTip.value =
        currentSafetyTip.value <= 1
            ? totalSafetyTips
            : currentSafetyTip.value - 1;
};

const revealPhone = () => {
    showPhone.value = true;
};
</script>

<template>
    <div class="space-y-4">
        <!-- Action Buttons -->
        <div class="space-y-3">
            <Link
                :href="`/my-account/my-ads/${adId}/edit`"
                class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-bold"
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
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                    />
                </svg>
                <span>Edit ad</span>
            </Link>

            <Link
                href="/premium"
                class="w-full flex items-center justify-center space-x-2 px-4 py-3 text-white rounded-lg transition-opacity hover:opacity-90 font-bold"
                style="background: linear-gradient(to right, #0d9488, #1e40af);"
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
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                    />
                </svg>
                <span>Get more views</span>
            </Link>
        </div>

        <!-- Seller Profile Card -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 relative overflow-hidden">
            <!-- Gradient Background Pattern -->
            <div
                class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-br from-blue-50 via-white to-blue-50 opacity-50"
            ></div>

            <div class="text-center relative z-10">
                <!-- Avatar -->
                <div
                    class="w-24 h-24 bg-yellow-200 rounded-full mx-auto mb-4 flex items-center justify-center relative"
                >
                    <svg
                        class="w-16 h-16 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        />
                    </svg>
                </div>

                <!-- User ID -->
                <div
                    class="text-2xl font-bold text-blue-900 mb-6 underline decoration-2 underline-offset-2"
                >
                    I{{ seller.id }}
                </div>

                <!-- Info Row -->
                <div class="flex items-center justify-center space-x-6 mb-6">
                    <!-- Registration Date -->
                    <div class="text-center">
                        <div class="text-lg font-semibold text-gray-800 mb-1">
                            {{ seller.registeredDate }}
                        </div>
                        <div class="text-xs text-gray-500">Registered</div>
                    </div>

                    <!-- Rating -->
                    <div class="text-center">
                        <div class="text-lg font-semibold text-gray-800 mb-1">
                            {{ seller.rating.toFixed(1) }}
                        </div>
                        <div class="text-xs text-gray-500">Rating</div>
                    </div>

                    <!-- Followers -->
                    <div class="text-center">
                        <div class="text-lg font-semibold text-gray-800 mb-1">
                            {{ seller.followers }}
                        </div>
                        <div class="text-xs text-gray-500">Followers</div>
                    </div>
                </div>

                <!-- Phone Button -->
                <button
                    v-if="!showPhone"
                    @click="revealPhone"
                    class="w-full flex items-center justify-center space-x-2 px-4 py-3 border-2 border-blue-600 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition-colors mb-3 font-medium"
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
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                        />
                    </svg>
                    <span>{{ seller.phone }} Click to reveal</span>
                </button>
                <div
                    v-else
                    class="w-full flex items-center justify-center space-x-2 px-4 py-3 border-2 border-blue-600 bg-white text-blue-600 rounded-lg mb-3 font-medium"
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
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                        />
                    </svg>
                    <span>{{ seller.phone }}</span>
                </div>

                <!-- Online Status -->
                <div
                    class="w-full flex items-center justify-center space-x-2 px-4 py-2 border border-gray-300 bg-white rounded-lg"
                >
                    <div
                        class="w-2 h-2 rounded-full bg-green-500"
                    ></div>
                    <span class="text-sm text-gray-800 font-medium">
                        Online
                    </span>
                </div>
            </div>
        </div>

        <!-- Safety Tips -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center space-x-2 mb-3">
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
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                    />
                </svg>
                <h3 class="font-semibold text-green-900">Safety Tips</h3>
            </div>
            <p class="text-sm text-green-800 mb-3">
                Arrange a safe place to meet to complete a transaction.
            </p>
            <div class="flex items-center justify-between">
                <button
                    @click="prevSafetyTip"
                    class="text-green-700 hover:text-green-900"
                >
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15 19l-7-7 7-7"
                        />
                    </svg>
                </button>
                <span class="text-xs text-green-700">
                    {{ currentSafetyTip }}/{{ totalSafetyTips }}
                </span>
                <button
                    @click="nextSafetyTip"
                    class="text-green-700 hover:text-green-900"
                >
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 5l7 7-7 7"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Bottom Action Buttons (Duplicate) -->
        <div class="space-y-3 pt-4 border-t border-gray-200">
            <Link
                :href="`/my-account/my-ads/${adId}/edit`"
                class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-bold"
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
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                    />
                </svg>
                <span>Edit ad</span>
            </Link>

            <Link
                href="/premium"
                class="w-full flex items-center justify-center space-x-2 px-4 py-3 text-white rounded-lg transition-opacity hover:opacity-90 font-bold"
                style="background: linear-gradient(to right, #0d9488, #1e40af);"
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
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                    />
                </svg>
                <span>Get more views</span>
            </Link>
        </div>
    </div>
</template>

