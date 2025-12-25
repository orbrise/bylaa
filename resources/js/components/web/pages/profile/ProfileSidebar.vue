<script setup lang="ts">
import ProfileCard from './ProfileCard.vue';
import ViewMyFollowers from './ViewMyFollowers.vue';
import CategoriesSection from './CategoriesSection.vue';
</script>

<template>
    <div class="p-4 space-y-6">
        <!-- Section 1: Profile Card -->
        <ProfileCard />

        <!-- Section 2: View My Followers -->
        <ViewMyFollowers />

        <!-- Section 3: Categories Section -->
        <CategoriesSection />
    </div>
</template>

