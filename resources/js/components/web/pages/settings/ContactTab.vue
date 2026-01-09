<script setup lang="ts">
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const street = ref('');
const postcode = ref('');
const city = ref('');
const website = ref('');
const storedNumbers = ref<string[]>([]);

const useCurrentLocation = () => {
    // Implement geolocation logic here
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition((position) => {
            // You can use a reverse geocoding API to get the city name
            console.log('Location:', position.coords.latitude, position.coords.longitude);
        });
    }
};

const addNumber = () => {
    // Implement add number logic here
    console.log('Add number clicked');
};
</script>

<template>
    <div class="max-w-3xl">
        <form class="space-y-3">
            <!-- Street -->
            <div>
                <label for="street" class="block text-nsmall font-medium text-black-light mb-2">Street</label>
                <input id="street" v-model="street" type="text"
                    class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Postcode and City -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="postcode" class="block text-nsmall font-medium text-black-light mb-2">Postcode</label>
                    <input id="postcode" v-model="postcode" type="text"
                        class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
                </div>
                <div>
                    <label for="city" class="block text-nsmall font-medium text-black-light mb-2">City</label>
                    <div class="relative">
                        <input id="city" v-model="city" type="text"
                            class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
                        <button type="button" @click="useCurrentLocation"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-small text-gray-lighter hover:text-black-light flex items-center gap-1.5">
                            Use current location
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M13.5 7H12.0556M12.0556 7C12.0556 8.34093 11.5233 9.62659 10.5751 10.5748C9.62693 11.5229 8.34093 12.0556 7 12.0556M12.0556 7C12.0556 5.65907 11.5233 4.37272 10.5751 3.42454C9.62693 2.47637 8.34093 1.94437 7 1.94437M7 0.5V1.94437M7 1.94437C5.65916 1.94437 4.37324 2.47633 3.42513 3.42444C2.47701 4.37256 1.94437 5.65848 1.94437 6.99932C1.94437 8.34015 2.47701 9.62607 3.42513 10.5742C4.37324 11.5223 5.65916 12.0556 7 12.0556M0.5 7H1.94437M7 13.5V12.0556"
                                    stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                                <path
                                    d="M6.99811 9.8888C7.76425 9.8888 8.49901 9.58445 9.04076 9.04271C9.5825 8.50097 9.88685 7.76621 9.88685 7.00007C9.88685 6.23392 9.5825 5.49916 9.04076 4.95742C8.49901 4.41568 7.76425 4.11133 6.99811 4.11133C6.23197 4.11133 5.49721 4.41568 4.95547 4.95742C4.41372 5.49916 4.10938 6.23392 4.10938 7.00007C4.10938 7.76621 4.41372 8.50097 4.95547 9.04271C5.49721 9.58445 6.23197 9.8888 6.99811 9.8888Z"
                                    stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                            </svg>

                        </button>
                    </div>
                </div>
            </div>

            <!-- Website -->
            <div>
                <label for="website" class="block text-nsmall font-medium text-black-light mb-2">Website</label>
                <input id="website" v-model="website" type="url"
                    class="w-full px-4 py-2.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-2 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Stored phone numbers -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-nsmall font-medium text-black-light">Stored phone numbers</label>
                    <button type="button" @click="addNumber"
                        class="px-4 py-2 border border-gray-normal text-black-light text-small rounded-md hover:bg-gray-50 transition-colors flex items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        Add number
                    </button>
                </div>
                <div class="w-full px-4 py-3 border border-gray-normal rounded-md bg-gray-50">
                    <p class="text-small text-gray-lighter">You don't have any numbers saved</p>
                </div>
            </div>
        </form>
    </div>
</template>
