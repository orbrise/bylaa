<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import AccountSidebar from '@/components/web/pages/account/AccountSidebar.vue';
import AccountOverview from '@/components/web/pages/account/AccountOverview.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { asset } from '@/lib/utils';

const page = usePage();
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <WebLayout>
        <div class="flex min-h-screen">
            <!-- Left Sidebar -->
            <aside class="hidden lg:block w-100 mb-2 shrink-0 bg-white  border-gray-200">
                    <AccountSidebar />
            </aside>

            <!-- Main Content - Right Side -->
            <div class="flex-1 min-w-0 bg-white ">
                <div class="container mt-4 border border-gray-200 rounded-[5px] mx-auto px-3 py-5">
                    <!-- Page Header -->
                    <div class="mb-6 flex bg-gray-50 py-3 px-1 rounded-md  items-center space-x-3">
                        <div class="bgc-aed-btn p-2 rounded-full">
                        <img :src="asset('assets/web/images/world.png')" class="h-5   " alt="World" />
                        </div>
                        <div>
                            <h1 class="text-large font-semibold text-bgc-light ">
                                My Account
                            </h1>
                            <p class=" font-medium text-normal  text-bgc-darker">
                                Manage your account settings and preferences
                            </p>
                        </div>
                    </div>



                    <!-- Account Content -->
                    <AccountOverview :user="user" />
                </div>
            </div>
        </div>
    </WebLayout>
</template>

