<script setup lang="ts">
import UserInfoCard from './UserInfoCard.vue';
import AccountNavigation from './AccountNavigation.vue';
import PostAdButtons from './PostAdButtons.vue';
</script>

<template>
    <div class="p-4 space-y-6">
        <!-- Section 1: User Info Card -->
        <UserInfoCard />

        <!-- Section 2: Post Ad Buttons -->
        <PostAdButtons />

        <!-- Section 3: Account Navigation -->
        <AccountNavigation />
    </div>
</template>
