<template>
    <div class="bg-white rounded-xl py-10 ">
        <div class=" mx-auto">
            <!-- Category Title -->
            <h1 class="text-normal md:text-nlarge font-medium text-black-dark mb-2  md:text-left">
                {{ categoryData.title }}
            </h1>

            <!-- Category Description -->
            <p class="text-xsmall md:text-nsmall text-black-light leading-relaxed  md:text-left">
                {{ categoryData.description }}
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';

// Category data - can be passed as props or fetched from API
const categoryData = ref({
    title: 'Cars for sale in Vehicles United Arab Emirates',
    description: 'Find the best deals on cars for sale across the United Arab Emirates. Browse through our extensive collection of new and used vehicles from trusted sellers and dealerships. Whether you\'re looking for luxury cars, family SUVs, or budget-friendly options, we have the perfect vehicle to match your needs and budget. All listings are verified to ensure a safe and reliable buying experience.'
});
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
