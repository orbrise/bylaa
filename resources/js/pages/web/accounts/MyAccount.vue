<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import AccountOverview from '@/components/web/pages/account/AccountOverview.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

const page = usePage();
const user = computed(() => page.props.auth?.user);

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

interface Props {
    adsCount?: number;
    walletBalance?: number;
    walletCurrency?: string;
    pageContent?: PageContent | null;
}

const props = withDefaults(defineProps<Props>(), {
    adsCount: 0,
    walletBalance: 0.0,
    walletCurrency: 'AED',
    pageContent: null,
});

const pageTitle = computed(() => props.pageContent?.title?.trim() || 'My Account - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.pageContent?.keywords?.trim() || undefined);
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-navbar="false" :show-search="false">
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-80 mb-2 shrink-0 bg-white  border-gray-200">
                <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white ">
                <div class="container  mx-auto  py-4">
                    <!-- Page Header -->
                    <div class="mb-3 px-4 flex bg-gray-50 p-1.5 rounded-md  items-center space-x-3">
                        <svg width="30" height="30" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="35" height="35" rx="17.5" fill="#237CCA" />
                            <path
                                d="M12.6953 17.7499C12.6953 19.0907 13.2279 20.3766 14.1761 21.3247C15.1242 22.2728 16.4101 22.8054 17.7509 22.8054C19.0917 22.8054 20.3776 22.2728 21.3257 21.3247C22.2738 20.3766 22.8064 19.0907 22.8064 17.7499C22.8064 16.4091 22.2738 15.1232 21.3257 14.1751C20.3776 13.227 19.0917 12.6943 17.7509 12.6943C16.4101 12.6943 15.1242 13.227 14.1761 14.1751C13.2279 15.1232 12.6953 16.4091 12.6953 17.7499Z"
                                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12.6944 17.75H22.8056M17.75 12.6944C20.2778 16.0648 20.2778 19.4352 17.75 22.8056C15.2222 19.4352 15.2222 16.0648 17.75 12.6944ZM17.1667 9.58333C17.1667 9.73804 17.2281 9.88642 17.3375 9.99581C17.4469 10.1052 17.5953 10.1667 17.75 10.1667C17.9047 10.1667 18.0531 10.1052 18.1625 9.99581C18.2719 9.88642 18.3333 9.73804 18.3333 9.58333C18.3333 9.42862 18.2719 9.28025 18.1625 9.17085C18.0531 9.06146 17.9047 9 17.75 9C17.5953 9 17.4469 9.06146 17.3375 9.17085C17.2281 9.28025 17.1667 9.42862 17.1667 9.58333ZM22.9417 11.975C22.9417 12.1297 23.0031 12.2781 23.1125 12.3875C23.2219 12.4969 23.3703 12.5583 23.525 12.5583C23.6797 12.5583 23.8281 12.4969 23.9375 12.3875C24.0469 12.2781 24.1083 12.1297 24.1083 11.975C24.1083 11.8203 24.0469 11.6719 23.9375 11.5625C23.8281 11.4531 23.6797 11.3917 23.525 11.3917C23.3703 11.3917 23.2219 11.4531 23.1125 11.5625C23.0031 11.6719 22.9417 11.8203 22.9417 11.975ZM25.3333 17.75C25.3333 17.9047 25.3948 18.0531 25.5042 18.1625C25.6136 18.2719 25.762 18.3333 25.9167 18.3333C26.0714 18.3333 26.2198 18.2719 26.3291 18.1625C26.4385 18.0531 26.5 17.9047 26.5 17.75C26.5 17.5953 26.4385 17.4469 26.3291 17.3375C26.2198 17.2281 26.0714 17.1667 25.9167 17.1667C25.762 17.1667 25.6136 17.2281 25.5042 17.3375C25.3948 17.4469 25.3333 17.5953 25.3333 17.75ZM22.9417 23.525C22.9417 23.6797 23.0031 23.8281 23.1125 23.9375C23.2219 24.0469 23.3703 24.1083 23.525 24.1083C23.6797 24.1083 23.8281 24.0469 23.9375 23.9375C24.0469 23.8281 24.1083 23.6797 24.1083 23.525C24.1083 23.3703 24.0469 23.2219 23.9375 23.1125C23.8281 23.0031 23.6797 22.9417 23.525 22.9417C23.3703 22.9417 23.2219 23.0031 23.1125 23.1125C23.0031 23.2219 22.9417 23.3703 22.9417 23.525ZM17.1667 25.9167C17.1667 26.0714 17.2281 26.2198 17.3375 26.3291C17.4469 26.4385 17.5953 26.5 17.75 26.5C17.9047 26.5 18.0531 26.4385 18.1625 26.3291C18.2719 26.2198 18.3333 26.0714 18.3333 25.9167C18.3333 25.762 18.2719 25.6136 18.1625 25.5042C18.0531 25.3948 17.9047 25.3333 17.75 25.3333C17.5953 25.3333 17.4469 25.3948 17.3375 25.5042C17.2281 25.6136 17.1667 25.762 17.1667 25.9167ZM11.3917 23.525C11.3917 23.6797 11.4531 23.8281 11.5625 23.9375C11.6719 24.0469 11.8203 24.1083 11.975 24.1083C12.1297 24.1083 12.2781 24.0469 12.3875 23.9375C12.4969 23.8281 12.5583 23.6797 12.5583 23.525C12.5583 23.3703 12.4969 23.2219 12.3875 23.1125C12.2781 23.0031 12.1297 22.9417 11.975 22.9417C11.8203 22.9417 11.6719 23.0031 11.5625 23.1125C11.4531 23.2219 11.3917 23.3703 11.3917 23.525ZM9 17.75C9 17.9047 9.06146 18.0531 9.17085 18.1625C9.28025 18.2719 9.42862 18.3333 9.58333 18.3333C9.73804 18.3333 9.88642 18.2719 9.99581 18.1625C10.1052 18.0531 10.1667 17.9047 10.1667 17.75C10.1667 17.5953 10.1052 17.4469 9.99581 17.3375C9.88642 17.2281 9.73804 17.1667 9.58333 17.1667C9.42862 17.1667 9.28025 17.2281 9.17085 17.3375C9.06146 17.4469 9 17.5953 9 17.75ZM11.3917 11.975C11.3917 12.1297 11.4531 12.2781 11.5625 12.3875C11.6719 12.4969 11.8203 12.5583 11.975 12.5583C12.1297 12.5583 12.2781 12.4969 12.3875 12.3875C12.4969 12.2781 12.5583 12.1297 12.5583 11.975C12.5583 11.8203 12.4969 11.6719 12.3875 11.5625C12.2781 11.4531 12.1297 11.3917 11.975 11.3917C11.8203 11.3917 11.6719 11.4531 11.5625 11.5625C11.4531 11.6719 11.3917 11.8203 11.3917 11.975Z"
                                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div>
                            <h1 class="text-normal font-medium text-bgc-light ">
                                {{ pageTitle }}
                            </h1>
                            <p class=" text-small  text-bgc-darker">
                                {{ pageDescription || 'Manage your account settings and preferences' }}
                            </p>
                        </div>
                    </div>



                    <!-- Account Content -->
                    <AccountOverview :user="user" :ads-count="adsCount" :wallet-balance="walletBalance"
                        :wallet-currency="walletCurrency" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>
