<script setup lang="ts">
import { computed } from 'vue';
import ProfilePhotoUpload from './ProfilePhotoUpload.vue';
import ProfileDetails from './ProfileDetails.vue';
import ProfileCategories from './ProfileCategories.vue';

// Get user data from props
const props = defineProps<{
    user?: {
        id?: number;
        profile_image?: string;
        about?: string;
        imprint?: string;
        display_european_dispute?: boolean;
        share_favorites?: boolean;
    };
    categories?: Array<{
        id: number;
        name: string;
        slug: string;
    }>;
    selectedCategories?: number[];
}>();

// Ensure categories is always an array
const categories = computed(() => props.categories || []);
</script>

<template>
    <div class="max-w-3xl">
        <div class="space-y-4">
            <!-- Your profile photo -->
            <ProfilePhotoUpload :profile-image="props.user?.profile_image" />

            <!-- Profile Details (About, Imprint, Favourites) -->
            <ProfileDetails 
                :about="props.user?.about"
                :imprint="props.user?.imprint"
                :display-european-dispute="props.user?.display_european_dispute"
                :share-favorites="props.user?.share_favorites"
            />

            <!-- Ads on your profile -->
            <ProfileCategories 
                :categories="categories"
                :selected-categories="props.selectedCategories || []" 
            />
            </div>
    </div>
</template>
