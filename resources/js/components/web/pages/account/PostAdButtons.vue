<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="bg-gray-50 rounded-lg p-4 space-y-3">
        <!-- Post a free ad Button -->
        <Link
            href="/post"
            class="flex items-center justify-between px-4 py-3 rounded-lg text-white font-medium transition-all hover:shadow-md group"
            style="background: linear-gradient(to right, #2563eb, #3b82f6);"
        >
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                    <svg
                        class="w-5 h-5 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4v16m8-8H4"
                        />
                    </svg>
                </div>
                <span>Post a free ad</span>
            </div>
            <svg
                class="w-5 h-5 transition-transform group-hover:translate-x-1"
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
        </Link>

        <!-- Dating Button -->
        <Link
            href="/category/dating"
            class="flex items-center justify-between px-4 py-3 rounded-lg text-white font-medium transition-all hover:shadow-md group"
            style="background: linear-gradient(to right, #ec4899, #f97316);"
        >
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                    <svg
                        class="w-5 h-5 text-white"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"
                        />
                    </svg>
                </div>
                <span>Dating</span>
            </div>
            <svg
                class="w-5 h-5 transition-transform group-hover:translate-x-1"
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
        </Link>
    </div>
</template>

