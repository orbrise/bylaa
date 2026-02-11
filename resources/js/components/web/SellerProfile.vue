<template>
    <div class="bg-gray-100/30 p-4 md:p-6" v-if="data">
        <div class="flex flex-col lg:flex-row gap-4 md:gap-6 max-w-7xl mx-auto">
            <!-- Left Card - 35% width -->
            <div class="w-full lg:w-[30%] bg-white rounded-lg shadow-sm p-4 md:p-6">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden mb-3 md:mb-4 mt-10 bg-gray-100">
                        <img :src="avatarUrl" :alt="data.name" class="w-full h-full object-cover"
                            @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                    </div>

                    <!-- Name -->
                    <h2 class="text-normal font-semibold text-blue-600 mb-1 text-center">{{ data.name }}</h2>

                    <!-- Location -->
                    <div v-if="data.location" class="flex items-center text-slate-600 mb-3 md:mb-4 justify-center">
                        <span class="text-normal font-medium md:text-base">{{ data.location }}</span>
                    </div>

                    <div class="flex gap-3 mt-3">
                        <div class="ps-3">
                            <div class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center">
                                <img :src="asset('assets/web/images/user.png')" alt="" />
                            </div>
                            <div class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center mt-6">
                                <img :src="asset('assets/web/images/calender1.png')" alt="" />
                            </div>
                            <div class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center mt-6">
                                <img :src="asset('assets/web/images/userid.png')" alt="" />
                            </div>
                        </div>
                        <div>
                            <!-- Followers/Following -->
                            <div class="text-slate-600 mb-6">
                                <span class="text-normal font-medium">Followers: {{ data.followers ?? 0 }} | Following: {{ data.following ?? 0 }}</span>
                            </div>
                            <!-- Registration Date -->
                            <div class="text-slate-600 mb-6">
                                <span class="text-normal font-medium md:text-base">Registered: {{ data.registered ?? '—' }}</span>
                            </div>
                            <!-- Description -->
                            <div v-if="data.description" class="text-slate-600 mb-6 text-start">
                                <span class="text-normal font-medium text-sm md:text-base">{{ data.description }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Follow Button -->
                    <button
                        class="flex items-center text-center text-normal font-semibold border-2 border-blue-300 text-blue-400 px-8 md:px-10 py-2 md:py-2.5 rounded-md gap-2 transition-colors shrink-0 text-sm md:text-base mt-2">
                        <span>Follow this user</span>
                        <img :src="asset('assets/web/images/downarrow.png')" alt="arrow" />
                    </button>
                </div>
            </div>

            <!-- Right Card - 65% width -->
            <div class="w-full lg:w-[70%] bg-white rounded-lg shadow-sm">
                <!-- Navigation Bar -->
                <div class="border-b border-gray-200">
                    <nav class="flex flex-col lg:flex-row lg:space-x-8 px-4 md:px-6">
                        <button v-for="navItem in navItems" :key="navItem.id" @click="activeNav = navItem.id" :class="[
                            'py-3 lg:py-4 px-1 text-sm font-medium transition-all relative',
                            activeNav === navItem.id ? 'text-orange-600' : 'text-gray-500 hover:text-gray-700'
                        ]">
                            {{ navItem.name }}
                            <div v-if="activeNav === navItem.id" class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-600" />
                            <div v-else class="absolute bottom-0 left-0 right-0 h-0.5 bg-transparent hover:bg-gray-300 transition-colors" />
                        </button>
                    </nav>
                </div>

                <!-- Content Section -->
                <div class="p-4 lg:p-6">
                    <!-- Profile Tab -->
                    <div v-show="activeNav === 'profile'" class="flex flex-col items-center mt-5">
                        <div class="w-24 h-24 rounded-full overflow-hidden mb-4 lg:mb-0 bg-gray-100">
                            <img :src="avatarUrl" :alt="data.name" class="w-full h-full object-cover"
                                @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                        </div>
                        <h3 class="text-normal font-semibold text-blue-600 mb-4">{{ data.name }}</h3>
                        <div class="w-full text-left mt-10 mb-20 px-0 md:px-0 lg:px-20 space-y-2">
                            <p v-if="data.company" class="text-slate-600 text-normal font-medium">{{ data.company }}</p>
                            <p v-if="data.contactPerson" class="text-slate-600 text-normal font-medium">{{ data.contactPerson }}</p>
                            <p v-if="data.address" class="text-slate-600 text-normal font-medium">{{ data.address }}</p>
                            <p v-if="data.location" class="text-slate-600 text-normal font-medium">{{ data.location }}</p>
                            <p v-if="data.fullDescription" class="text-slate-600 text-normal font-medium mt-10 whitespace-pre-wrap">{{ data.fullDescription }}</p>
                            <p v-if="!data.company && !data.contactPerson && !data.address && !data.location && !data.fullDescription" class="text-slate-400 text-small">No profile information available.</p>
                        </div>
                    </div>

                    <!-- Imprint Tab -->
                    <div v-show="activeNav === 'imprint'" class="mt-5 mb-20">
                        <h3 class="text-normal font-semibold text-blue-600 mb-4">{{ data.name }}</h3>
                        <div v-if="data.imprint" class="text-slate-600 text-normal font-medium whitespace-pre-wrap">{{ data.imprint }}</div>
                        <p v-else class="text-slate-400 text-small">No imprint information available.</p>
                    </div>

                    <!-- Favourites Tab -->
                    <div v-show="activeNav === 'favourites'" class="mt-5 mb-20">
                        <p class="text-slate-500 text-small">Favourites will be shown here.</p>
                    </div>

                    <!-- Reviews Tab -->
                    <div v-show="activeNav === 'reviews'" class="mt-5 mb-20">
                        <p class="text-slate-500 text-small">Reviews will be shown here.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-8">
            <FloatingActionButtons />
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { asset } from '@/lib/utils'
import FloatingActionButtons from './pages/ad/FloatingActionButtons.vue'

interface UserData {
    id?: string | number
    name?: string
    location?: string
    profilePicture?: string
    profile_image?: string
    profile_image_url?: string
    followers?: number
    following?: number
    registered?: string
    description?: string
    company?: string
    contactPerson?: string
    address?: string
    fullDescription?: string
    imprint?: string
}

const props = defineProps<{ userData?: UserData }>()

const placeholderAvatar = asset('web/images/no_avatar_mobile.png')

const data = computed(() => props.userData ?? ({ name: '—' } as UserData))

const avatarUrl = computed(() => {
    const u = data.value
    if (!u) return placeholderAvatar
    const origin = typeof window !== 'undefined' ? window.location.origin : ''
    if (u.profile_image_url) {
        const url = u.profile_image_url
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`
    }
    if (u.profilePicture) {
        const url = u.profilePicture
        return url.startsWith('http') ? url : `${origin}${url.startsWith('/') ? '' : '/'}${url}`
    }
    if (u.profile_image) {
        const path = String(u.profile_image).replace(/^\//, '')
        return `${origin}/storage/${path}`
    }
    return placeholderAvatar
})

const activeNav = ref('profile')
const navItems = [
    { id: 'profile', name: 'Profile' },
    { id: 'favourites', name: 'Favourites' },
    { id: 'reviews', name: 'Reviews' },
    { id: 'imprint', name: 'Imprint' },
]
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
