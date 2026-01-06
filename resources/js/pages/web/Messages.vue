<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { asset } from '@/lib/utils';

const activeTab = ref('messages');
const selectedMessage = ref(null);

const tabs = [
    { id: 'messages', label: 'Messages', icon: 'chat' },
    { id: 'starred', label: 'Starred', icon: 'star' },
    { id: 'archived', label: 'Archived', icon: 'folder' },
    { id: 'deleted', label: 'Deleted', icon: 'trash' },
    { id: 'media', label: 'Media', icon: 'image' },
    { id: 'more', label: 'More', icon: 'menu' },
];
</script>

<template>
    <Head title="Messages" />
    <WebLayout main-class="flex-1 min-w-0 bg-gray-50" :show-navbar="false" :show-search="false">
        <div class="flex h-[calc(100vh-200px)] min-h-screen">
            <!-- Left Sidebar - Messages List (1/3 width) -->
            <aside class="w-full md:w-1/3 bg-white border-r border-gray-200 flex flex-col">
                <!-- Search and Settings -->
                <div class="p-4 border-b border-gray-200 flex items-center space-x-2">
                    <div class="flex-1 relative">
                        <input
                            type="text"
                            placeholder="Search messages"
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        <svg
                            class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>

                <!-- Empty State Message -->
                <div class="flex-1 flex items-center justify-center p-6">
                    <div class="bg-gray-50 rounded-lg p-6 max-w-sm text-center">
                        <p class="text-sm text-gray-600 leading-relaxed">
                            You currently have no messages. Why don't you contact advertisers through the
                            <span class="font-semibold text-blue-600">"contact advertiser"</span> button on the ad page?
                            You will then see your sent and received messages here.
                        </p>
                    </div>
                </div>

                <!-- Bottom Navigation Tabs -->
                <div class="border-t border-gray-200 p-2 flex items-center justify-around bg-gray-50">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="activeTab = tab.id"
                        :class="[
                            'flex flex-col items-center justify-center p-2 rounded-lg transition-colors',
                            activeTab === tab.id
                                ? 'text-red-600'
                                : 'text-gray-500 hover:text-gray-700',
                        ]">
                        <!-- Chat Icon -->
                        <svg
                            v-if="tab.icon === 'chat'"
                            class="h-5 w-5 mb-1"
                            :class="activeTab === tab.id ? 'text-red-600' : ''"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <!-- Star Icon -->
                        <svg
                            v-else-if="tab.icon === 'star'"
                            class="h-5 w-5 mb-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                        <!-- Folder Icon -->
                        <svg
                            v-else-if="tab.icon === 'folder'"
                            class="h-5 w-5 mb-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        <!-- Trash Icon -->
                        <svg
                            v-else-if="tab.icon === 'trash'"
                            class="h-5 w-5 mb-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <!-- Image Icon -->
                        <svg
                            v-else-if="tab.icon === 'image'"
                            class="h-5 w-5 mb-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <!-- Menu Icon -->
                        <svg
                            v-else-if="tab.icon === 'menu'"
                            class="h-5 w-5 mb-1"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <div
                            v-if="activeTab === tab.id"
                            class="h-0.5 w-full bg-red-600 mt-1 rounded"></div>
                    </button>
                </div>
            </aside>

            <!-- Main Content Area - Message Display (2/3 width) -->
            <main class="hidden md:flex flex-1 flex-col bg-white">
                <!-- Empty State -->
                <div class="flex-1 flex items-center justify-center p-8">
                    <div class="text-center">
                        <svg
                            class="mx-auto h-16 w-16 text-gray-400 mb-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <p class="text-gray-500 text-lg">Select a message to start chatting</p>
                    </div>
                </div>

                <!-- Message Input Field -->
                <div class="border-t border-gray-200 p-4 bg-gray-50">
                    <div class="flex items-center space-x-2">
                        <!-- Timer Icon -->
                        <button class="p-2 bg-blue-500 rounded-full text-white hover:bg-blue-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                        <!-- Plus Icon -->
                        <button class="p-2 bg-blue-500 rounded-full text-white hover:bg-blue-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </button>
                        <!-- Message Input -->
                        <input
                            type="text"
                            placeholder="Type a message..."
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                        <!-- Emoji Icon -->
                        <button class="p-2 text-yellow-500 hover:text-yellow-600 transition-colors">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm0 18c-4.411 0-8-3.589-8-8s3.589-8 8-8 8 3.589 8 8-3.589 8-8 8z" />
                                <circle cx="8.5" cy="10.5" r="1.5" />
                                <circle cx="15.5" cy="10.5" r="1.5" />
                                <path
                                    d="M12 18c2.28 0 4.22-1.66 5-4H7c.78 2.34 2.72 4 5 4z" />
                            </svg>
                        </button>
                        <!-- More Options -->
                        <button class="p-2 text-gray-500 hover:text-gray-700 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </main>
        </div>
    </WebLayout>
</template>

