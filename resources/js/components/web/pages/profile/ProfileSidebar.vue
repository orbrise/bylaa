<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileCard from './ProfileCard.vue';
import ViewMyFollowers from './ViewMyFollowers.vue';
import { useRoute } from '@/composables/useRoute';

const { route } = useRoute();
const page = usePage();

defineProps<{
    profileData?: {
        profile_image_url?: string | null;
        registered_at?: string | null;
        followers_count: number;
        rating: number;
        followers_list: Array<{ id: number; name: string; profile_image_url?: string | null; initial: string }>;
    } | null;
}>();

const user = computed(() => page.props.auth?.user);
const activeSubscription = computed(() => (user.value as any)?.active_subscription);
const subscription = computed(() => activeSubscription.value?.subscription);

const hasSubscription = computed(() => !!activeSubscription.value);

const subscriptionName = computed(() => subscription.value?.title || (activeSubscription.value as any)?.plan_name || (activeSubscription.value as any)?.subscription?.title || '—');
const subscriptionPrice = computed(() => {
    const p = activeSubscription.value?.price;
    if (p == null || p === '') return '—';
    const n = typeof p === 'number' ? p : parseFloat(String(p));
    return Number.isNaN(n) ? '—' : `${n.toFixed(2)}`;
});
const subscriptionCurrency = computed(() => (page.props as any).defaultCurrency || subscription.value?.currency || 'PKR');
const subscriptionStatus = computed(() => {
    const s = activeSubscription.value?.status;
    if (!s) return '—';
    return String(s).charAt(0).toUpperCase() + String(s).slice(1).toLowerCase();
});
const subscriptionExpiresAt = computed(() => {
    const end = activeSubscription.value?.end_date;
    if (!end) return '—';
    const d = new Date(end);
    if (Number.isNaN(d.getTime())) return end;
    const day = d.getDate().toString().padStart(2, '0');
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const month = months[d.getMonth()];
    const year = d.getFullYear();
    let h = d.getHours();
    const min = d.getMinutes().toString().padStart(2, '0');
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    return `${day} ${month} ${year} ${h.toString().padStart(2, '0')}:${min} ${ampm}`;
});
</script>

<template>
    <div class="p-4 space-y-6">
        <!-- Section 1: Profile Card -->
        <ProfileCard :profile-data="profileData" />

        <!-- Section 2: Subscription (when user has one) -->
        <section v-if="hasSubscription" class="bg-white border border-gray-200 rounded-lg p-4">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Subscription</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Name</dt>
                    <dd class="font-medium text-gray-900 text-right">{{ subscriptionName }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Price</dt>
                    <dd class="font-medium text-gray-900 text-right">{{ subscriptionPrice }} {{ subscriptionCurrency }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Status</dt>
                    <dd class="font-medium text-gray-900 text-right">
                        <span class="inline-flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            {{ subscriptionStatus }}
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-gray-500">Expires at</dt>
                    <dd class="font-medium text-gray-900 text-right">{{ subscriptionExpiresAt }}</dd>
                </div>
            </dl>
            <Link
                :href="route('my-account.upgrade')"
                class="mt-3 block text-center text-sm font-medium text-blue-600 hover:text-blue-700"
            >
                Manage subscription
            </Link>
        </section>

        <!-- Section 3: View My Followers -->
        <ViewMyFollowers :followers-list="profileData?.followers_list ?? []" :followers-count="profileData?.followers_count ?? 0" />
    </div>
</template>

