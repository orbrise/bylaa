<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import axios from 'axios';
import { asset } from '@/lib/utils';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { isMobile } = useDeviceDetection();
interface FollowUser {
    id: string;
    name: string;
    profile_image?: string | null;
    profile_image_url?: string | null;
    followers_count: number;
    registered_at?: string;
}

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

interface Props {
    following?: FollowUser[];
    followers?: FollowUser[];
    pageContent?: PageContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    following: () => [],
    followers: () => [],
    pageContent: null,
});

const pageTitle = computed(() => props.pageContent?.title?.trim() || 'Following - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.pageContent?.keywords?.trim() || undefined);

const page = usePage();
const { route } = useRoute();
const { toast } = useSweetAlert();

const getInitialTab = () => {
    if (typeof window !== 'undefined' && window.location.search) {
        const params = new URLSearchParams(window.location.search);
        if (params.get('tab') === 'following') return 'following';
    }
    const url = typeof page.url === 'string' ? page.url : '';
    const q = url.indexOf('?');
    if (q !== -1) {
        const params = new URLSearchParams(url.slice(q + 1));
        if (params.get('tab') === 'following') return 'following';
    }
    return 'followers';
};

const activeTab = ref<'following' | 'followers'>(getInitialTab());
watch(() => page.url, () => { activeTab.value = getInitialTab(); }, { immediate: false });

const followingList = ref<FollowUser[]>([...props.following]);
const loadingIds = ref<Set<string>>(new Set());

const unfollow = async (user: FollowUser) => {
    if (loadingIds.value.has(user.id)) return;
    loadingIds.value.add(user.id);
    try {
        const res = await axios.delete(route('user.unfollow', { user: user.id }));
        if (res.data?.success) {
            followingList.value = followingList.value.filter((u) => u.id !== user.id);
            toast('Unfollowed', 'success');
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Could not unfollow', 'error');
    } finally {
        loadingIds.value.delete(user.id);
    }
};

const isLoading = (id: string) => loadingIds.value.has(id);
const followersList = computed(() => [...props.followers]);
const followingEmpty = computed(() => followingList.value.length === 0);
const followersEmpty = computed(() => followersList.value.length === 0);
const placeholderAvatar = asset('web/images/no_avatar_mobile.png');

function avatarUrl(user: FollowUser): string {
    const origin = typeof window !== 'undefined' ? window.location.origin : '';
    if (user.profile_image_url) {
        const url = user.profile_image_url;
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`;
    }
    if (user.profile_image) {
        const path = String(user.profile_image).replace(/^\//, '');
        return `${origin}/storage/${path}`;
    }
    return placeholderAvatar;
}
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white border-gray-200">
                <AccountSidebar />
            </aside>
            <div class="flex-1 min-w-0 bg-white">
                <div class="container rounded-[5px] mx-auto py-4">
                    <div class="mb-5 flex gap-2 bgc-lighter-gray px-2 py-3 rounded-md items-center">
                        <div v-if="!isMobile" class="bgc-blue p-1.5 rounded-full">
                            <svg  width="20" height="20" viewBox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.9987 9.88802C10.4715 9.88802 11.6654 8.69411 11.6654 7.22135C11.6654 5.74859 10.4715 4.55469 8.9987 4.55469C7.52594 4.55469 6.33203 5.74859 6.33203 7.22135C6.33203 8.69411 7.52594 9.88802 8.9987 9.88802Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.4436 13.4442C13.4436 11.4798 11.4534 9.88867 8.99913 9.88867C6.54491 9.88867 4.55469 11.4798 4.55469 13.4442" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div v-if="isMobile"
                            class="mb-0 flex items-center justify-center w-14 h-14 rounded-2xl bg-[#75C8FF]/15 p-4">
                            <div class="shrink-0 w-9 h-9 bg-[#75C8FF] rounded-xl flex items-center justify-center">
                                <svg width="26" height="26" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.9987 9.88802C10.4715 9.88802 11.6654 8.69411 11.6654 7.22135C11.6654 5.74859 10.4715 4.55469 8.9987 4.55469C7.52594 4.55469 6.33203 5.74859 6.33203 7.22135C6.33203 8.69411 7.52594 9.88802 8.9987 9.88802Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M13.4436 13.4442C13.4436 11.4798 11.4534 9.88867 8.99913 9.88867C6.54491 9.88867 4.55469 11.4798 4.55469 13.4442" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h1 class="text-nlarge xxl:text-large text-black-light">Following &amp; Followers</h1>
                            <p class=" text-xsmall md:text-small xxl:text-nsmall text-gray-normal">People you follow and people who follow you.</p>
                        </div>
                    </div>
                    <div class="mb-6 flex gap-6 border-b border-graylightest">
                        <button type="button" @click="activeTab = 'followers'" :class="activeTab === 'followers' ? 'border-b-2 border-orange  pb-2  text-small xxl:text-normal text-orange' : 'pb-2   text-small xxl:text-normal  text-black-light '">Followers ({{ followersList.length }})</button>
                        <button type="button" @click="activeTab = 'following'" :class="activeTab === 'following' ? 'border-b-2 border-orange  pb-2  text-small xxl:text-normal text-orange' : 'pb-2   text-small xxl:text-normal  text-black-light '">Following ({{ followingList.length }})</button>
                    </div>
                    <div v-show="activeTab === 'followers'">
                        <div v-if="followersEmpty" class="rounded-lg border border-gray-darker bg-white p-8 text-center">
                            <p class="text-gray-500">You don't have any followers yet.</p>
                            <p class="mt-1 text-small xxl:text-nsmall text-gray-400">Share your profile or ads to get more followers.</p>
                        </div>
                        <ul v-else class="space-y-3">
                            <li v-for="user in followersList" :key="user.id" class="flex items-center gap-4 rounded-lg border border-gray-darker bg-white px-2 py-4">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <img :src="avatarUrl(user)" :alt="user.name" class="h-12 w-12 rounded-full object-cover shrink-0 border border-gray-200" @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                                    <div class="min-w-0">
                                        <Link :href="route('seller.profile', { id: user.id })" class="font-medium  text-normal text-blue  truncate block">{{ user.name }}</Link>
                                        <span class="text-small text-gray-500">{{ user.followers_count }} followers<span v-if="user.registered_at"> · Registered {{ user.registered_at }}</span></span>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div v-show="activeTab === 'following'">
                        <div v-if="followingEmpty" class="rounded-lg border border-gray-darker bg-white p-8 text-center">
                            <p class="text-gray-500">You are not following anyone yet.</p>
                            <p class="mt-1 text-small xxl:text-nsmall text-gray-400">Follow sellers from their ad or profile page.</p>
                        </div>
                        <ul v-else class="space-y-3">
                            <li v-for="user in followingList" :key="user.id" class="flex items-center justify-between gap-4 rounded-lg border border-gray-darker bg-white px-2 py-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img :src="avatarUrl(user)" :alt="user.name" class="h-12 w-12 rounded-full object-cover shrink-0 border border-gray-200" @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                                    <div class="min-w-0">
                                        <Link :href="route('seller.profile', { id: user.id })" class="font-medium text-blue hover:underline truncate block">{{ user.name }}</Link>
                                        <span class="text-small text-gray-500">{{ user.followers_count }} followers<span v-if="user.registered_at"> · Registered {{ user.registered_at }}</span></span>
                                    </div>
                                </div>
                                <button :disabled="isLoading(user.id)" @click="unfollow(user)" class="shrink-0 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-small font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50">{{ isLoading(user.id) ? '...' : 'Unfollow' }}</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </WebLayout>
</template>
