<script setup lang="ts">
import { computed } from 'vue';

interface ProfileDisplay {
    account?: {
        name?: string;
        email?: string;
        username?: string;
        form_of_address?: string;
        birthday?: string;
        company_name?: string;
    };
    contact?: {
        street?: string;
        postcode?: string;
        city?: string;
        website?: string;
        phone_number?: string;
        country_name?: string;
        state_name?: string;
    } | null;
    profile?: {
        profile_image_url?: string | null;
        about?: string | null;
        imprint?: string | null;
        display_european_dispute?: boolean;
        share_favorites?: boolean;
    };
}

const props = withDefaults(
    defineProps<{
        profileDisplay?: ProfileDisplay | null;
    }>(),
    {
        profileDisplay: null,
    }
);

const account = computed(() => props.profileDisplay?.account ?? {});
const contact = computed(() => props.profileDisplay?.contact ?? null);
const profile = computed(() => props.profileDisplay?.profile ?? {});

function formatDate(value: string | undefined): string {
    if (!value) return '—';
    const d = new Date(value);
    return Number.isNaN(d.getTime()) ? value : d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
}
</script>

<template>
    <div class="space-y-6 sm:space-y-8">
        <!-- Account -->
        <section class="bg-white rounded-lg border border-gray-200 px-6 py-6 sm:px-8 sm:py-7">
            <h2 class="text-lg font-semibold text-gray-900 mb-5">Account</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Name</dt>
                    <dd class="font-medium text-gray-900">{{ account.name || '—' }}</dd>
                </div>
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Email</dt>
                    <dd class="font-medium text-gray-900">{{ account.email || '—' }}</dd>
                </div>
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Username</dt>
                    <dd class="font-medium text-gray-900">{{ account.username || '—' }}</dd>
                </div>
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Form of address</dt>
                    <dd class="font-medium text-gray-900">{{ account.form_of_address || '—' }}</dd>
                </div>
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Birthday</dt>
                    <dd class="font-medium text-gray-900">{{ account.birthday ? formatDate(account.birthday) : '—' }}</dd>
                </div>
                <div class="py-0.5">
                    <dt class="text-gray-500 mb-0.5">Company name</dt>
                    <dd class="font-medium text-gray-900">{{ account.company_name || '—' }}</dd>
                </div>
            </dl>
        </section>

        <!-- Contact -->
        <section class="bg-white rounded-lg border border-gray-200 px-6 py-6 sm:px-8 sm:py-7">
            <h2 class="text-lg font-semibold text-gray-900 mb-5">Contact</h2>
            <template v-if="contact">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">Street</dt>
                        <dd class="font-medium text-gray-900">{{ contact.street || '—' }}</dd>
                    </div>
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">Postcode</dt>
                        <dd class="font-medium text-gray-900">{{ contact.postcode || '—' }}</dd>
                    </div>
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">City</dt>
                        <dd class="font-medium text-gray-900">{{ contact.city || '—' }}</dd>
                    </div>
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">State</dt>
                        <dd class="font-medium text-gray-900">{{ contact.state_name || '—' }}</dd>
                    </div>
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">Country</dt>
                        <dd class="font-medium text-gray-900">{{ contact.country_name || '—' }}</dd>
                    </div>
                    <div class="py-0.5">
                        <dt class="text-gray-500 mb-0.5">Phone</dt>
                        <dd class="font-medium text-gray-900">{{ contact.phone_number || '—' }}</dd>
                    </div>
                    <div class="sm:col-span-2 py-0.5">
                        <dt class="text-gray-500 mb-0.5">Website</dt>
                        <dd class="font-medium text-gray-900">
                            <a v-if="contact.website" :href="contact.website" target="_blank" rel="noopener" class="text-blue-600 hover:underline">{{ contact.website }}</a>
                            <span v-else>—</span>
                        </dd>
                    </div>
                </dl>
            </template>
            <p v-else class="text-sm text-gray-500">No contact details added yet.</p>
        </section>

        <!-- Profile / Imprint -->
        <section class="bg-white rounded-lg border border-gray-200 px-6 py-6 sm:px-8 sm:py-7">
            <h2 class="text-lg font-semibold text-gray-900 mb-5">Profile & Imprint</h2>
            <div class="space-y-4 text-sm">
                <div v-if="profile?.about" class="pt-0.5">
                    <dt class="text-gray-500 mb-1">About</dt>
                    <dd class="text-gray-900 whitespace-pre-wrap mt-1">{{ profile.about }}</dd>
                </div>
                <div v-if="profile?.imprint" class="pt-0.5">
                    <dt class="text-gray-500 mb-1">Imprint</dt>
                    <dd class="text-gray-900 whitespace-pre-wrap mt-1">{{ profile.imprint }}</dd>
                </div>
                <div class="flex flex-wrap gap-4 pt-3">
                    <span class="text-gray-500">Display European dispute:</span>
                    <span class="font-medium text-gray-900">{{ profile?.display_european_dispute ? 'Yes' : 'No' }}</span>
                    <span class="text-gray-500">Share favourites:</span>
                    <span class="font-medium text-gray-900">{{ profile?.share_favorites ? 'Yes' : 'No' }}</span>
                </div>
                <p v-if="!profile?.about && !profile?.imprint" class="text-gray-500">No profile or imprint message added yet.</p>
            </div>
        </section>
    </div>
</template>
