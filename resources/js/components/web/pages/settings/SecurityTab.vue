<script setup lang="ts">
import { ref } from 'vue';

const twoFactorEnabled = ref(false);
const loginAlerts = ref(true);
const suspiciousActivityAlerts = ref(true);
const sessionTimeout = ref('30'); // minutes
</script>

<template>
    <div class="max-w-2xl">
        <div class="space-y-8">
            <!-- Two-factor Authentication Section -->
            <div class="border border-gray-200 rounded-lg p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-2">
                            <h3 class="text-lg font-semibold text-gray-900">Two-factor authentication (2FA)</h3>
                            <span class="px-3 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-full">
                                Recommended
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-3">
                            Keep your account secure and add extra layers of confirmation when logging in, protecting your account even further.
                        </p>
                        <p class="text-sm text-gray-500 mb-4">
                            Turn on two-factor authentication (2FA) to add a secure second step to verify yourself when logging in.
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <div class="flex items-center space-x-3">
                        <span class="text-sm font-medium text-gray-700">Two-factor authentication (2FA)</span>
                        <span
                            :class="[
                                'px-2 py-1 text-xs font-medium rounded',
                                twoFactorEnabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600',
                            ]">
                            {{ twoFactorEnabled ? 'Enabled' : 'Disabled' }}
                        </span>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input
                            v-model="twoFactorEnabled"
                            type="checkbox"
                            class="peer sr-only" />
                        <div
                            class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300">
                        </div>
                        <div
                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                        </div>
                    </label>
                </div>
            </div>

            <!-- Login Alerts Section -->
            <div class="border border-gray-200 rounded-lg p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Login Alerts</h3>
                    <p class="text-sm text-gray-600">
                        Get notified when someone logs into your account from a new device or location.
                    </p>
                </div>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Email notifications for new logins</span>
                        <p class="text-xs text-gray-500 mt-1">Receive an email when a new device logs into your account</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input
                            v-model="loginAlerts"
                            type="checkbox"
                            class="peer sr-only" />
                        <div
                            class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300">
                        </div>
                        <div
                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                        </div>
                    </label>
                </div>
            </div>

            <!-- Suspicious Activity Alerts -->
            <div class="border border-gray-200 rounded-lg p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Suspicious Activity Alerts</h3>
                    <p class="text-sm text-gray-600">
                        Get notified about unusual activity on your account, such as login attempts from unfamiliar locations.
                    </p>
                </div>
                
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <div>
                        <span class="text-sm font-medium text-gray-700">Alert me about suspicious activity</span>
                        <p class="text-xs text-gray-500 mt-1">We'll notify you if we detect unusual account activity</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input
                            v-model="suspiciousActivityAlerts"
                            type="checkbox"
                            class="peer sr-only" />
                        <div
                            class="peer h-6 w-11 rounded-full bg-gray-200 transition-colors peer-checked:bg-green-500 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300">
                        </div>
                        <div
                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                        </div>
                    </label>
                </div>
            </div>

            <!-- Session Timeout -->
            <div class="border border-gray-200 rounded-lg p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Session Management</h3>
                    <p class="text-sm text-gray-600">
                        Control how long your session stays active before requiring you to log in again.
                    </p>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <label for="sessionTimeout" class="block text-sm font-medium text-gray-700 mb-2">
                        Session timeout (minutes)
                    </label>
                    <select
                        id="sessionTimeout"
                        v-model="sessionTimeout"
                        class="w-full md:w-48 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="15">15 minutes</option>
                        <option value="30">30 minutes</option>
                        <option value="60">1 hour</option>
                        <option value="120">2 hours</option>
                        <option value="240">4 hours</option>
                        <option value="480">8 hours</option>
                        <option value="1440">24 hours</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-2">
                        Your session will automatically expire after the selected time of inactivity.
                    </p>
                </div>
            </div>

            <!-- Active Sessions -->
            <div class="border border-gray-200 rounded-lg p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Active Sessions</h3>
                    <p class="text-sm text-gray-600">
                        View and manage devices that are currently logged into your account.
                    </p>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between py-3">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Current Session</p>
                                <p class="text-xs text-gray-500">Chrome on Windows • Last active: Just now</p>
                                <p class="text-xs text-gray-400">IP: 192.168.1.1 • Dubai, UAE</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded">
                            Active
                        </span>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="pt-6">
                <button
                    type="button"
                    class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</template>

