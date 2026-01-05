<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

interface Props {
    title: string;
    icon: 'wallet' | 'megaphone' | 'messages' | 'followers' | 'purchases';
    content: string;
    buttonText: string;
    buttonHref: string;
    balance?: string;
    status?: string;
}

defineProps<Props>();
</script>

<template>
    <div
        class="relative flex h-full min-h-[240px] flex-col rounded-lg border border-gray-200 bg-white px-6 pt-6"
    >
        <!-- Status -->
        <div v-if="status" class="absolute right-6 top-6">
            <p class="text-nsmall font-medium text-bgc-light">{{ status }}</p>
        </div>

        <!-- HEADER -->
        <div class="flex items-start gap-2">
            <div class="mt-1 shrink-0 rounded-full bgc-aed-btn p-2">
                <img
                    v-if="icon === 'wallet'"
                    :src="asset('assets/web/images/mywallet-white.png')"
                    class="h-5 w-5"
                />
                <img
                    v-else-if="icon === 'megaphone'"
                    :src="asset('assets/web/images/myadds-white.png')"
                    class="h-5 w-5"
                />
                <img
                    v-else-if="icon === 'messages'"
                    :src="asset('assets/web/images/messages-white.png')"
                    class="h-5 w-5"
                />
                <img
                    v-else-if="icon === 'followers'"
                    :src="asset('assets/web/images/followers-white.png')"
                    class="h-5 w-5"
                />
                <img
                    v-else-if="icon === 'purchases'"
                    :src="asset('assets/web/images/purchase-white.png')"
                    class="h-5 w-5"
                />
            </div>

            <div>
                <h3 class="text-normal font-semibold text-bgc-light">
                    {{ title }}
                </h3>

                <template v-if="balance">
                    <p class="mt-1 text-small font-medium text-bgc-lighter">My Balance</p>
                    <p class="mt-1 text-nlarge font-bold text-blue-darker">
                        {{ balance }}
                    </p>
                </template>

                <p v-else class="mt-1 text-gray-600">
                    {{ content }}
                </p>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="mt-auto flex justify-center pb-6">
            <Link
                :href="buttonHref"
                class="rounded-sm border-2 border-gray-100 px-10  py-2 text-nsmall font-medium text-bgc-darkest "
            >
                {{ buttonText }}
            </Link>
        </div>
    </div>
</template>
