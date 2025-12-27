<script setup lang="ts">
import { ref, computed } from 'vue';
import AdCard from './AdCard.vue';
import AdCardImg from './AdCardImg.vue';
import AdCardDetails from './AdCardDetails.vue';

interface Ad {
    id: number;
    title: string;
    description: string;
    price?: number;
    city?: string;
    address?: string;
    category?: {
        id: number;
        name: string;
        slug: string;
    };
    images?: Array<{
        id: number;
        image_url: string;
        image_path: string;
        is_primary: boolean;
    }>;
    created_at: string;
}

interface Pagination {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

interface Props {
    categorySlug?: string;
    ads?: Ad[];
    pagination?: Pagination;
}

const props = withDefaults(defineProps<Props>(), {
    ads: () => [],
    pagination: undefined,
});

// Format ads for display
const formattedAds = computed(() => {
    return props.ads.map((ad) => {
        // Get primary image or first image
        const primaryImage = ad.images?.find(img => img.is_primary) || ad.images?.[0];
        // Use image_url if available, otherwise generate from image_path, or use placeholder
        let imageUrl = 'https://via.placeholder.com/150x150?text=No+Image';
        if (primaryImage) {
            if (primaryImage.image_url) {
                imageUrl = primaryImage.image_url;
            } else if (primaryImage.image_path) {
                // If image_path exists but no URL, construct it
                imageUrl = `/storage/${primaryImage.image_path}`;
            }
        }
        
        return {
            id: ad.id,
            slug: ad.slug,
            title: ad.title,
            description: ad.description || '',
            location: ad.city || ad.address || 'Location not specified',
            image: imageUrl,
            imageCount: ad.images?.length || 0,
            category: ad.category?.name || 'Uncategorized',
            postedDate: formatDate(ad.created_at),
            price: ad.price ? `₹${ad.price.toLocaleString()}` : null,
        };
    });
});

const formatDate = (dateString: string): string => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000);
    
    if (diffInSeconds < 60) return 'just now';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`;
    if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)} days ago`;
    return `${Math.floor(diffInSeconds / 604800)} weeks ago`;
};

// Sample ads data - fallback if no ads provided (for promotional ads)
const sampleAds = ref([
    {
        id: 1,
        title: 'b.arch coaching 2026 in mumbai',
        description:
            'nata coaching in andheri, Mumbai is made available to all those students that are willing to take admission in the first year of undergraduate program of 5yrs (Bachelor of Architecture). Certainly, the scores of NATA are used by all colleges and universities to judge a student\'s educational ...',
        location: 'New Delhi',
        image: 'https://via.placeholder.com/150x150?text=Image',
        imageCount: 1,
        postedDate: '2 days ago',
        category: 'Other Classes',
    },
    {
        id: 2,
        title: 'Art, Music & Dance Classes in Bangalore',
        description:
            'Professional art classes for beginners and advanced students. Learn painting, music, and dance from experienced instructors.',
        location: 'Bangalore',
        image: 'https://via.placeholder.com/150x150?text=Image',
        imageCount: 3,
        postedDate: '1 day ago',
        category: 'Art Classes',
    },
    {
        id: 3,
        title: 'Computer Programming Classes - Python & Java',
        description:
            'Learn programming from scratch. Courses available for Python, Java, and web development. Weekend batches available.',
        location: 'Mumbai',
        image: 'https://via.placeholder.com/150x150?text=Image',
        imageCount: 2,
        postedDate: '5 hours ago',
        category: 'Computer Classes',
    },
    {
        id: 4,
        title: 'Language Classes - English & French',
        description:
            'Improve your language skills with our certified instructors. Group classes and one-on-one sessions available.',
        location: 'Delhi',
        image: 'https://via.placeholder.com/150x150?text=Image',
        imageCount: 1,
        postedDate: '3 days ago',
        category: 'Language Classes',
    },
    {
        id: 5,
        title: 'SSC Exam Coaching - Best Results',
        description:
            'Comprehensive SSC exam preparation with experienced faculty. Mock tests and study materials included.',
        location: 'Pune',
        image: 'https://via.placeholder.com/150x150?text=Image',
        imageCount: 4,
        postedDate: '1 week ago',
        category: 'SSC Exam Coaching',
    },
]);

// Sample promotional ad with image
const promotionalAd = ref({
    id: 6,
    title: 'How Daily Learning Habits Shape Long-Term PGDM Careers',
    description:
        'The best college for PGDM in Greater Noida builds careers through consistent academic structure. Professional behaviour develops through regular practice and discipline. Accurate Group of Institutions integrates teamwork, communication, and applied activities into the curriculum to ensure holistic development.',
    location: 'Noida',
    category: 'Continuing Education',
    logo: 'A ACCURATE',
    headline: 'Admission Open',
    subheadline: 'PGDM Advantage',
    batch: 'BATCH 2025',
    features: [
        'Accurate Edge',
        '100% Placement Assistance',
        'Global Exposure',
        'Industry-Relevant Curriculum',
        'Skill Development',
        'Entrepreneurship Focus',
        'Mentorship Program',
    ],
    phone: '+91 1234567890',
    website: 'www.accurate.edu',
});

// Sample detailed promotional ad
const detailedPromoAd = ref({
    id: 7,
    logo: 'A ACCURATE GROUP OF INSTITUTIONS',
    headline: 'Admission Open',
    subheadline: 'PGDM Advantage',
    batch: 'BATCH 2025',
    yearsOfExcellence: '18',
    applyButtonText: 'APPLY NOW',
    features: [
        { text: '100% Placements' },
        {
            text: 'Industry-Vetted Record (Highest: ₹8.5 LPA)',
            highlight: 'Industry-Vetted Record',
        },
        { text: '6+ Specialized faculty' },
        { text: '6+ Specialized Tracks' },
        { text: 'Value-Add Learned Certifications' },
        { text: 'Hands-on Learning & Live Projects' },
        { text: 'Global Exposure' },
    ],
    address: 'D 49, Knowledge Park III, Greater Noida, UP',
    phone: '+91-9560148370',
    website: 'www.accurate.in',
    image: 'https://via.placeholder.com/256x320?text=Graduate',
});
</script>

<template>
    <div>
        <!-- Ads List -->
        <div v-if="formattedAds.length > 0" class="space-y-4">
            <AdCard
                v-for="ad in formattedAds"
                :key="ad.id"
                :ad="ad"
            />

            <!-- Promotional Ad Card with Image -->
            <AdCardImg :ad="promotionalAd" />

            <!-- Detailed Promotional Ad Card -->
            <AdCardDetails :ad="detailedPromoAd" />
        </div>
        <div v-else class="text-center py-12">
            <p class="text-gray-500 text-lg">No ads found in this category.</p>
        </div>

        <!-- Pagination -->
        <div v-if="pagination && pagination.last_page > 1" class="mt-8 flex justify-center">
            <nav class="flex items-center space-x-2">
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
                    disabled
                >
                    Previous
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700"
                >
                    1
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    2
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    3
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                >
                    Next
                </button>
            </nav>
        </div>
    </div>
</template>
