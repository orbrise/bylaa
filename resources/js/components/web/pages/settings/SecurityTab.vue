<script setup lang="ts">
import { ref } from 'vue';

const twoFactorEnabled = ref(false);
</script>

<template>
    <div class="max-w-3xl">
        <!-- Two-factor Authentication Section -->
        <div>
            <div class="mb-18">
                <div class="flex items-center gap-3 mb-2">
                    <h3 class="text-nsmall text-black-light">Two-factor authentication (2FA)</h3>
                    <span class="px-5 py-1 text-small text-blue-darker bg-light-blue rounded-full">
                        Recommended
                    </span>
                </div>
                <p class="text-small text-gray-light mb-4">
                    Keep your account secure and add extra layers of confirmation when logging in, protecting your
                    account even further.
                </p>
            </div>

            <p class="text-small text-gray-light mb-6">
                Turn on two-factor authentication (2FA) to add a secure second step to verify yourself when logging in.
            </p>

            <div class="flex  items-center justify-between py-4 px-6 bg-gray-50">
                <div class="flex items-center gap-3">
                    <span class="text-small text-black-light">Two-factor authentication (2FA)</span>
                </div>
                <label
                    class="relative flex flex-col-reverse md:flex-row lg:flex-row  cursor-pointer items-center gap-3">
                    <span class="px-3 py-1 text-xsmall font-medium text-gray-lighter">
                        {{ twoFactorEnabled ? 'Enabled' : 'Disabled' }}
                    </span>
                    <div class="relative  items-center">
                        <input v-model="twoFactorEnabled" type="checkbox" class="peer sr-only" />
                        <div class="peer h-6 w-11 rounded-full transition-colors peer-focus:outline-none"
                            :class="twoFactorEnabled ? 'bgc-green' : 'bgc-gray-dark'">
                        </div>
                        <div
                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition-transform peer-checked:translate-x-5">
                        </div>
                    </div>
                </label>

            </div>
        </div>
    </div>
</template>
