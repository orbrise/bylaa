<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

const props = withDefaults(defineProps<{ pageContent?: PageContent | null }>(), { pageContent: null });

const pageTitle = computed(() => props.pageContent?.title?.trim() || 'Page not found - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
    </Head>
    <WebLayout>
        <div class="min-h-[60vh] flex flex-col items-center justify-center px-4 py-12">
            <div class="max-w-lg w-full text-center">
                <!-- 404 number -->
                <p class="text-8xl md:text-9xl font-bold text-brand-500/20 tracking-tighter select-none leading-none">
                    404
                </p>
                <h1 class="mt-4 text-2xl md:text-3xl font-semibold text-black-dark">
                    {{ pageTitle }}
                </h1>
                <p class="mt-3 text-small text-black-light max-w-md mx-auto">
                    {{ pageDescription || "The page you're looking for doesn't exist or has been moved. Check the address or go back to the homepage." }}
                </p>
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link
                        :href="route('home')"
                        class="inline-flex items-center justify-center rounded-sm bgc-light-purple px-6 py-2.5 text-sm font-medium text-white hover:bg-[#707DF0] focus:outline-none focus:ring-1 focus:ring-brand-500/20 focus:ring-offset-1 transition-colors"
                    >
                        Go to homepage
                    </Link>
                    <button
                        type="button"
                        @click="() => window.history.back()"
                        class="inline-flex items-center justify-center rounded-sm border border-grey-lightest bg-white px-6 py-2.5 text-sm font-medium text-black-dark hover:bg-gray-50 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500/20 transition-colors"
                    >
                        Go back
                    </button>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
