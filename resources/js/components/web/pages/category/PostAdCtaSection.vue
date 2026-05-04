<template>
    <!-- Blog article CTA: centered, pale blue panel + coral button (see design reference) -->
    <div
        v-if="variant === 'blog-detail'"
        class="md:mt-8 rounded-xl border px-4 py-6  text-center "
        style="background-color: #f5f7ff; border-color: #e0e7ff"
    >
        <h2 class="text-xxlarge font-medium text-black-darker">
            Ready to Post Your Ad?
        </h2>
        <p class=" mt-2 text-nsmall leading-relaxed text-black-light">
            Join thousands of users buying and selling on Bylaa. Create your free listing today!
        </p>
        <div class="mt-6 flex justify-center">
            <Link
                :href="route('post')"
                class="inline-flex items-center gap-2 rounded-md bgc-blue px-5 py-2 text-normal text-white  transition-opacity hover:opacity-95"
            >
                <span
                    class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white"
                    aria-hidden="true"
                >
                    <svg
                        width="12"
                        height="12"
                        viewBox="0 0 14 14"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M7 1V13M1 7H13"
                            stroke="#ff705a"
                            stroke-width="2"
                            stroke-linecap="round"
                        />
                    </svg>
                </span>
                Post Your AD Now
            </Link>
        </div>
    </div>

    <div
        v-else
        class=" p-6 rounded-lg overflow-hidden bg-linear-to-r from-[#1ABCFE1A] to-[#F24E1E1A] border border-gray-200 mb-10"
    >
        <div class="flex flex-col gap-4 w-full">
            <!-- Prompt with icon (AdCardDetails-style layout) -->
            <div class="flex gap-2 items-center justify-start w-full">
                <div class="shrink-0 w-9 h-9 rounded-full bgc-black-light flex items-center justify-center">
                    <div v-html="categoryIcon" class="flex items-center justify-center [&>svg]:w-4.5 [&>svg]:h-4.5 [&>svg]:fill [&>svg]:text-white"></div>
                </div>
                <h2 class="text-normal md:text-large xxl:text-xlarge font-medium text-black-light">
                    Have a {{ displayItem }} to sell?
                </h2>
            </div>

            <!-- Input and Button -->
            <div class="flex flex-col sm:flex-row gap-2 w-full">
                <input
                    v-model="titleInput"
                    type="text"
                    placeholder="Enter your title and post your ad"
                    class="flex-1 w-full px-4 py-2 bg-white rounded-sm border border-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500/20 focus:outline-none text-small xxl:text-normal placeholder:text-gray-400"
                    @keydown.enter.prevent="goToPost"
                />
                <Link
                    :href="postHref"
                    class="inline-flex items-center justify-center gap-2 px-3 py-1.5 bgc-orange text-white font-medium text-small xxl:text-normal rounded-md whitespace-nowwrap transition-colors">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0 2.61818C0 1.9238 0.275843 1.25785 0.766848 0.766848C1.25785 0.275843 1.9238 0 2.61818 0H12.5091C13.2035 0 13.8694 0.275843 14.3604 0.766848C14.8514 1.25785 15.1273 1.9238 15.1273 2.61818V7.73353C14.6967 7.34775 14.2052 7.03595 13.6727 6.81076V2.61818C13.6727 2.30957 13.5501 2.01359 13.3319 1.79537C13.1137 1.57714 12.8177 1.45455 12.5091 1.45455H2.61818C2.30957 1.45455 2.01359 1.57714 1.79537 1.79537C1.57714 2.01359 1.45455 2.30957 1.45455 2.61818V12.5091C1.45455 12.8177 1.57714 13.1137 1.79537 13.3319C2.01359 13.5501 2.30957 13.6727 2.61818 13.6727H6.81076C7.03595 14.2052 7.34775 14.6967 7.73353 15.1273H2.61818C1.9238 15.1273 1.25785 14.8514 0.766848 14.3604C0.275843 13.8694 0 13.2035 0 12.5091V2.61818ZM11.6364 16C12.7937 16 13.9036 15.5403 14.7219 14.7219C15.5403 13.9036 16 12.7937 16 11.6364C16 10.4791 15.5403 9.36915 14.7219 8.55081C13.9036 7.73247 12.7937 7.27273 11.6364 7.27273C10.4791 7.27273 9.36915 7.73247 8.55081 8.55081C7.73247 9.36915 7.27273 10.4791 7.27273 11.6364C7.27273 12.7937 7.73247 13.9036 8.55081 14.7219C9.36915 15.5403 10.4791 16 11.6364 16ZM12.2182 8.87273V11.0545H14.4C14.5157 11.0545 14.6267 11.1005 14.7086 11.1824C14.7904 11.2642 14.8364 11.3752 14.8364 11.4909C14.8364 11.6066 14.7904 11.7176 14.7086 11.7995C14.6267 11.8813 14.5157 11.9273 14.4 11.9273H12.2182V14.1091C12.2182 14.2248 12.1722 14.3358 12.0904 14.4176C12.0085 14.4995 11.8975 14.5455 11.7818 14.5455C11.6661 14.5455 11.5551 14.4995 11.4733 14.4176C11.3914 14.3358 11.3455 14.2248 11.3455 14.1091V11.9273H9.16364C9.0479 11.9273 8.93691 11.8813 8.85508 11.7995C8.77325 11.7176 8.72727 11.6066 8.72727 11.4909C8.72727 11.3752 8.77325 11.2642 8.85508 11.1824C8.93691 11.1005 9.0479 11.0545 9.16364 11.0545H11.3455V8.87273C11.3455 8.757 11.3914 8.646 11.4733 8.56417C11.5551 8.48234 11.6661 8.43636 11.7818 8.43636C11.8975 8.43636 12.0085 8.48234 12.0904 8.56417C12.1722 8.646 12.2182 8.757 12.2182 8.87273Z" fill="white"/>
</svg>

                    Post Free AD
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useRoute } from '@/composables/useRoute';

interface Category {
    id?: number;
    name?: string;
    slug?: string;
    icon?: string | null;
    color?: string | null;
    children?: Category[];
}

interface Props {
    /** Default: category prompt + title input. `blog-detail`: centered Bylaa blog CTA. */
    variant?: 'default' | 'blog-detail';
    categoryName?: string;
    category?: Category | null;
    categories?: Category[] | null;
}

const props = withDefaults(defineProps<Props>(), {
    variant: 'default',
    categoryName: '',
    category: null,
    categories: null,
});

const { route } = useRoute();
const titleInput = ref('');

// Format category name for prompt: "Cars" -> "car", "Mobile Phones" -> "mobile phone"
const displayItem = computed(() => {
    const name = (props.category?.name || props.categoryName || '').trim();
    if (!name) return 'item';
    const lower = name.toLowerCase();
    if (lower === 'cars') return 'car';
    if (lower.includes('estate') || lower.includes('property')) return 'property';
    if (lower.endsWith('s') && lower.length > 2) return lower.slice(0, -1);
    return lower;
});

// Helper function to find category in categories array (including nested children)
const findCategoryInTree = (categories: Category[] | null | undefined, targetSlug?: string, targetName?: string): Category | null => {
    if (!categories) return null;

    for (const cat of categories) {
        // Check if this category matches
        if (targetSlug && cat.slug === targetSlug) return cat;
        if (targetName && cat.name?.toLowerCase() === targetName.toLowerCase()) return cat;

        // Check children recursively
        if (cat.children && cat.children.length > 0) {
            const found = findCategoryInTree(cat.children, targetSlug, targetName);
            if (found) return found;
        }
    }
    return null;
};

// Get category icon - find from categories array if category prop doesn't have icon
const categoryIcon = computed(() => {
    // First, check if category prop has icon
    if (props.category?.icon) {
        return props.category.icon;
    }

    // Try to find category from categories array by slug or name
    const targetSlug = props.category?.slug;
    const targetName = props.category?.name || props.categoryName;
    const foundCategory = findCategoryInTree(props.categories || [], targetSlug, targetName);

    if (foundCategory?.icon) {
        return foundCategory.icon;
    }

    // Default icon (the current hardcoded SVG)
    return `<svg width="36" height="36" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M29.2486 20.9013C28.8495 20.9013 28.4594 21.0215 28.1275 21.2466C27.7957 21.4718 27.5371 21.7918 27.3844 22.1662C27.2316 22.5406 27.1917 22.9526 27.2695 23.35C27.3474 23.7475 27.5396 24.1126 27.8218 24.3992C28.104 24.6857 28.4635 24.8809 28.8549 24.9599C29.2463 25.039 29.6521 24.9984 30.0208 24.8433C30.3895 24.6882 30.7046 24.4256 30.9263 24.0887C31.1481 23.7517 31.2664 23.3555 31.2664 22.9503C31.2657 22.4071 31.0529 21.8863 30.6746 21.5022C30.2964 21.1181 29.7835 20.902 29.2486 20.9013ZM14.5042 22.9509C14.5042 22.5457 14.3858 22.1495 14.1641 21.8126C13.9423 21.4756 13.6272 21.213 13.2585 21.0579C12.8898 20.9029 12.4841 20.8623 12.0927 20.9414C11.7013 21.0204 11.3417 21.2156 11.0595 21.5021C10.7773 21.7887 10.5852 22.1538 10.5073 22.5512C10.4294 22.9487 10.4694 23.3607 10.6221 23.7351C10.7748 24.1095 11.0334 24.4295 11.3653 24.6547C11.6971 24.8798 12.0872 25 12.4863 25C13.0213 24.9993 13.5341 24.7832 13.9124 24.3991C14.2907 24.015 14.5035 23.4942 14.5042 22.9509ZM32.3314 23.2959C32.3813 22.8686 32.3444 22.4354 32.223 22.0231C32.1016 21.6107 31.8983 21.228 31.6257 20.8986C31.353 20.5691 31.0168 20.2999 30.6377 20.1076C30.2586 19.9152 29.8447 19.8037 29.4215 19.7801C28.9984 19.7564 28.5749 19.821 28.1773 19.97C27.7797 20.119 27.4164 20.3491 27.1098 20.6461C26.8031 20.9432 26.5597 21.3009 26.3945 21.6972C26.2293 22.0935 26.1458 22.52 26.1491 22.9503H15.2728C15.4862 23.883 15.5935 23.3935 15.586 22.899C15.2295 21.4809 14.2802 20.3796 12.9431 19.8329C9.4219 23.4402 7 21.7853 7 20.1608C7 18.4781 11.9904 16.1114 15.1645 16V17.9889H19.3206C19.6576 19.4368 20.4972 18.8713 20.7228 18.2264L20.3314 16.7378L21.9331 18.2277H27.339C31.0153 18.2264 34 19.5939 34 21.2766C34 22.0533 33.3696 22.7581 32.3314 23.2959Z" fill="white"/>
    </svg>`;
});

// Optional: pass title as query param when posting (if PostAd page supports it)
const postHref = computed(() => {
    const base = route('post');
    if (titleInput.value.trim()) {
        try {
            const url = new URL(base, window.location.origin);
            url.searchParams.set('title', titleInput.value.trim());
            return url.pathname + url.search;
        } catch {
            return base;
        }
    }
    return base;
});

function goToPost() {
    router.visit(postHref.value);
}
</script>
