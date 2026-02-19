import { ref, type Ref } from 'vue';

// Shared search query state for mobile header search
const mobileSearchQuery: Ref<string> = ref('');

export function useMobileSearch() {
    return {
        mobileSearchQuery,
        setMobileSearchQuery: (query: string) => {
            mobileSearchQuery.value = query;
        },
    };
}

