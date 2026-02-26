<template>
    <div class="hidden md:block bg-gray-100/30 p-4 md:p-6" v-if="data">
        <div class="flex flex-col lg:flex-row gap-4 md:gap-6 max-w-7xl mx-auto">
            <!-- Left Card - 35% width -->
            <div class="w-full lg:w-[35%] bg-white rounded-lg shadow-sm p-4 md:p-6">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden mb-3 md:mb-4 mt-10 bg-gray-100">
                        <img :src="avatarUrl" :alt="data.name" class="w-full h-full object-cover"
                            @error="(e: Event) => { (e.target as HTMLImageElement).src = placeholderAvatar; }" />
                    </div>

                    <!-- Name -->
                    <h2 class="text-normal font-medium text-blue mb-1 text-center">{{ data.name }}</h2>

                    <!-- Location -->
                    <div v-if="data.location" class="flex items-center text-black-light mb-3 md:mb-4 justify-center">
                        <span class="text-normal  md:text-base">{{ getCountry(data.location) }}</span>
                    </div>

                    <div class="flex gap-3 mt-3">
                        <div class="">
                            <div class="bgc-aed-btn rounded-full p-2 flex items-center justify-center">
                                <svg width="15" height="15" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M9.04372 8.4C9.96624 8.4 10.851 8.76875 11.5033 9.42513C12.1556 10.0815 12.5221 10.9717 12.5221 11.9V13.3C12.5221 13.4857 12.4488 13.6637 12.3183 13.795C12.1879 13.9263 12.0109 14 11.8264 14C11.6419 14 11.465 13.9263 11.3345 13.795C11.204 13.6637 11.1307 13.4857 11.1307 13.3V11.9C11.1307 11.343 10.9109 10.8089 10.5195 10.4151C10.1281 10.0212 9.59723 9.8 9.04372 9.8H3.47835C2.92484 9.8 2.394 10.0212 2.00261 10.4151C1.61122 10.8089 1.39134 11.343 1.39134 11.9V13.3C1.39134 13.4857 1.31805 13.6637 1.18758 13.795C1.05712 13.9263 0.880174 14 0.695671 14C0.511168 14 0.334221 13.9263 0.203757 13.795C0.0732937 13.6637 0 13.4857 0 13.3V11.9C0 10.9717 0.366468 10.0815 1.01879 9.42513C1.6711 8.76875 2.55584 8.4 3.47835 8.4H9.04372ZM12.8101 4.9567C12.935 4.82982 13.1034 4.75578 13.2807 4.74972C13.4581 4.74367 13.6311 4.80606 13.7643 4.92413C13.8974 5.04219 13.9807 5.20701 13.997 5.38484C14.0134 5.56266 13.9616 5.74006 13.8522 5.8807L13.7938 5.9472L11.8264 7.9268C11.7066 8.04732 11.5472 8.11973 11.3782 8.13042C11.2091 8.14112 11.042 8.08938 10.9081 7.9849L10.8427 7.9268L9.85905 6.937C9.73296 6.81132 9.65937 6.6419 9.65335 6.46342C9.64733 6.28493 9.70934 6.11088 9.82668 5.97689C9.94401 5.8429 10.1078 5.75911 10.2845 5.74266C10.4613 5.72621 10.6376 5.77834 10.7773 5.8884L10.8427 5.9465L11.3346 6.4421L12.8101 4.9567ZM6.26104 0C7.18356 0 8.06829 0.368749 8.72061 1.02513C9.37292 1.6815 9.73939 2.57174 9.73939 3.5C9.73939 4.42826 9.37292 5.3185 8.72061 5.97487C8.06829 6.63125 7.18356 7 6.26104 7C5.33852 7 4.45379 6.63125 3.80147 5.97487C3.14915 5.3185 2.78268 4.42826 2.78268 3.5C2.78268 2.57174 3.14915 1.6815 3.80147 1.02513C4.45379 0.368749 5.33852 0 6.26104 0ZM6.26104 1.4C5.98697 1.4 5.71558 1.45432 5.46237 1.55985C5.20917 1.66539 4.97909 1.82007 4.7853 2.01508C4.5915 2.21008 4.43777 2.44158 4.33289 2.69636C4.22801 2.95115 4.17403 3.22422 4.17403 3.5C4.17403 3.77578 4.22801 4.04885 4.33289 4.30364C4.43777 4.55842 4.5915 4.78992 4.7853 4.98492C4.97909 5.17993 5.20917 5.33461 5.46237 5.44015C5.71558 5.54568 5.98697 5.6 6.26104 5.6C6.81455 5.6 7.34539 5.37875 7.73678 4.98492C8.12817 4.5911 8.34805 4.05695 8.34805 3.5C8.34805 2.94305 8.12817 2.4089 7.73678 2.01508C7.34539 1.62125 6.81455 1.4 6.26104 1.4Z"
                                        fill="white" />
                                </svg>

                            </div>
                            <div class="bgc-aed-btn rounded-full p-2 flex items-center justify-center mt-6">
                                <svg width="15" height="15" viewBox="0 0 12 12" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.2 1.2H9V0.6C9 0.44087 8.93679 0.288258 8.82426 0.175736C8.71174 0.0632141 8.55913 0 8.4 0C8.24087 0 8.08826 0.0632141 7.97574 0.175736C7.86321 0.288258 7.8 0.44087 7.8 0.6V1.2H4.2V0.6C4.2 0.44087 4.13679 0.288258 4.02426 0.175736C3.91174 0.0632141 3.75913 0 3.6 0C3.44087 0 3.28826 0.0632141 3.17574 0.175736C3.06321 0.288258 3 0.44087 3 0.6V1.2H1.8C1.32261 1.2 0.864773 1.38964 0.527208 1.72721C0.189642 2.06477 0 2.52261 0 3V10.2C0 10.6774 0.189642 11.1352 0.527208 11.4728C0.864773 11.8104 1.32261 12 1.8 12H10.2C10.6774 12 11.1352 11.8104 11.4728 11.4728C11.8104 11.1352 12 10.6774 12 10.2V3C12 2.52261 11.8104 2.06477 11.4728 1.72721C11.1352 1.38964 10.6774 1.2 10.2 1.2ZM10.8 10.2C10.8 10.3591 10.7368 10.5117 10.6243 10.6243C10.5117 10.7368 10.3591 10.8 10.2 10.8H1.8C1.64087 10.8 1.48826 10.7368 1.37574 10.6243C1.26321 10.5117 1.2 10.3591 1.2 10.2V6H10.8V10.2ZM10.8 4.8H1.2V3C1.2 2.84087 1.26321 2.68826 1.37574 2.57574C1.48826 2.46321 1.64087 2.4 1.8 2.4H3V3C3 3.15913 3.06321 3.31174 3.17574 3.42426C3.28826 3.53679 3.44087 3.6 3.6 3.6C3.75913 3.6 3.91174 3.53679 4.02426 3.42426C4.13679 3.31174 4.2 3.15913 4.2 3V2.4H7.8V3C7.8 3.15913 7.86321 3.31174 7.97574 3.42426C8.08826 3.53679 8.24087 3.6 8.4 3.6C8.55913 3.6 8.71174 3.53679 8.82426 3.42426C8.93679 3.31174 9 3.15913 9 3V2.4H10.2C10.3591 2.4 10.5117 2.46321 10.6243 2.57574C10.7368 2.68826 10.8 2.84087 10.8 3V4.8Z"
                                        fill="white" />
                                </svg>
                            </div>
                            <div class="bgc-aed-btn rounded-full p-2 flex items-center justify-center mt-6">
                                <svg width="15" height="16" viewBox="0 0 12 15" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M3.9375 7.7625H7.7625M3.9375 10.3125H5.85M0.75 2.025V12.225C0.75 12.5632 0.88433 12.8875 1.12344 13.1266C1.36255 13.3657 1.68685 13.5 2.025 13.5H9.675C10.0132 13.5 10.3375 13.3657 10.5766 13.1266C10.8157 12.8875 10.95 12.5632 10.95 12.225V4.79302C10.95 4.62317 10.916 4.45503 10.8501 4.29848C10.7842 4.14193 10.6877 4.00013 10.5662 3.8814L7.73572 1.11337C7.49753 0.880469 7.17764 0.750041 6.8445 0.75H2.025C1.68685 0.75 1.36255 0.88433 1.12344 1.12344C0.88433 1.36255 0.75 1.68685 0.75 2.025Z"
                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M7.125 0.75V3.3C7.125 3.63815 7.25933 3.96245 7.49844 4.20156C7.73755 4.44067 8.06185 4.575 8.4 4.575H10.95"
                                        stroke="white" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>

                            </div>
                        </div>
                        <div>
                            <!-- Followers/Following -->
                            <div class="text-black-light mt-1 mb-7.5">
                                <span class="text-normal ">Followers: {{ followerCount }} | Following: {{
                                    data.following ?? 0 }}</span>
                            </div>
                            <!-- Registration Date -->
                            <div class="text-black-light mb-6">
                                <span class="text-normal  ">Registered: {{ data.registered ?? '—'
                                }}</span>
                            </div>
                            <!-- Description -->
                            <div v-if="data.description" class="text-black-light mb-6 text-start">
                                <span class="text-normal ">{{ data.description }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Follow / Following + dropdown -->
                    <div v-if="!isCurrentUser" ref="followDropdownRef" class="relative inline-block mt-6 mb-4">
                        <button :disabled="followLoading"
                            @click.stop="isFollowing ? (followDropdownOpen = !followDropdownOpen) : toggleFollow()"
                            :class="isFollowing
                                ? 'flex items-center justify-center text-center text-normal  border-2 border-light-blue text-light-blue  w-56 mx-auto py-2 md:py-2.5 rounded-md gap-2 transition-colors  text-sm md:text-base'
                                : 'flex items-center justify-center text-center text-normal  border-2 border-light-blue text-light-blue w-56 mx-auto py-2 md:py-2.5 rounded-md gap-2 transition-colors  text-sm md:text-base'">
                            <span>{{ followLoading ? '...' : (isFollowing ? 'Following' : 'Follow this user') }}</span>
                            <svg v-if="isFollowing && !followLoading" width="11" height="6" viewBox="0 0 11 6"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M4.88898 5.76144L-5.0361e-08 1.15212L1.22203 -4.27409e-07L5.5 4.03325L9.77797 -5.34166e-08L11 1.15212L6.11102 5.76144C5.94895 5.91419 5.72916 6 5.5 6C5.27084 6 5.05105 5.91419 4.88898 5.76144Z"
                                    fill="#1ABCFE" />
                            </svg>
                            <img v-else-if="!isFollowing" :src="asset('assets/web/images/downarrow.png')" alt="arrow" />
                        </button>
                        <div v-if="isFollowing && followDropdownOpen"
                            class="absolute left-1/2 top-full z-10 mt-0.5 min-w-[220px] -translate-x-1/2 rounded-sm border border-gray-200 bg-white py-1">
                            <button @click.stop="doUnfollow"
                                class="w-full px-3 py-2 text-left text-small text-black-light">
                                Unfollow
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Card - 65% width -->
            <div class="w-full lg:w-[65%] bg-white rounded-lg shadow-sm">
                <!-- Navigation Bar -->
                <div class="border-b border-gray-200">
                    <nav class="flex flex-col lg:flex-row lg:space-x-8 px-4 md:px-6">
                        <button v-for="navItem in navItems" :key="navItem.id" @click="activeNav = navItem.id" :class="[
                            'py-3 lg:py-4 px-1 text-sm  transition-all relative',
                            activeNav === navItem.id ? 'text-orange-600' : 'text-black-light '
                        ]">
                            {{ navItem.name }}
                            <div v-if="activeNav === navItem.id"
                                class="absolute bottom-0 left-0 right-0 h-0.5 bg-orange-600" />
                            <div v-else
                                class="absolute bottom-0 left-0 right-0 h-0.5 bg-transparent hover:bg-gray-300 transition-colors" />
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
                        <h3 class="text-normal font-medium text-blue my-4">{{ data.name }}</h3>
                        <div class="w-full text-left mt-6 mb-20 px-0 md:px-0 lg:px-20 space-y-3">
                            <div v-if="data.company">
                                <p class=" text-black-dark text-normal">Company:</p>
                                <p class="text-black-light text-normal">{{ data.company }}</p>
                            </div>
                            <div v-if="data.contactPerson">
                                <p class=" text-black-dark text-normal">Contact person:</p>
                                <p class="text-black-light text-normal">{{ data.contactPerson }}</p>
                            </div>
                            <div v-if="data.location">
                                <p class=" text-black-dark text-normal">Location:</p>
                                <p class="text-black-light text-normal">{{ data.location }}</p>
                            </div>
                            <div v-if="data.fullDescription" class="mt-6">
                                <p class=" text-black-dark text-normal mb-1">Description</p>
                                <p class="text-black-light text-normal whitespace-pre-wrap">{{ data.fullDescription }}</p>
                            </div>
                            <p v-if="!data.company && !data.contactPerson && !data.address && !data.location && !data.fullDescription"
                                class="text-black-light text-small">No profile information available.</p>
                        </div>
                    </div>

                    <!-- Imprint Tab -->
                    <div v-show="activeNav === 'imprint'" class="mt-5 mb-20">
                        <h3 class="text-normal font-medium text-blue mb-4">{{ data.name }}</h3>
                        <div v-if="data.imprint" class="text-black-light text-normal  whitespace-pre-wrap">{{
                            data.imprint }}</div>
                        <p v-else class="text-black-light text-small">No imprint information available.</p>
                    </div>

                    <!-- Favourites Tab -->
                    <div v-show="activeNav === 'favourites'" class="mt-5 mb-20">
                        <p class="text-black-light text-small">Favourites will be shown here.</p>
                    </div>

                    <!-- Reviews Tab -->
                    <div v-show="activeNav === 'reviews'" class="mt-5 mb-20">
                        <p class="text-black-light text-small">Reviews will be shown here.</p>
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
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { asset } from '@/lib/utils'
import { useRoute } from '@/composables/useRoute'
import { useLoginModal } from '@/composables/useLoginModal'
import { useSweetAlert } from '@/composables/useSweetAlert'
import axios from 'axios'

const { route } = useRoute()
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
    is_following?: boolean
    registered?: string
    description?: string
    company?: string
    contactPerson?: string
    address?: string
    fullDescription?: string
    imprint?: string
}

const props = defineProps<{ userData?: UserData }>()
const page = usePage()
const { openLoginModal } = useLoginModal()
const { toast } = useSweetAlert()

const isFollowing = ref(!!props.userData?.is_following)
const followerCount = ref(props.userData?.followers ?? 0)
const followLoading = ref(false)
const followDropdownOpen = ref(false)
const followDropdownRef = ref<HTMLElement | null>(null)

watch(() => [props.userData?.is_following, props.userData?.followers], () => {
    isFollowing.value = !!props.userData?.is_following
    followerCount.value = props.userData?.followers ?? 0
}, { deep: true })

const isLoggedIn = computed(() => !!page.props.auth?.user)
const isCurrentUser = computed(() => {
    const uid = page.props.auth?.user?.id
    return uid != null && props.userData?.id != null && String(uid) === String(props.userData.id)
})

const toggleFollow = async () => {
    if (!props.userData?.id) return
    if (isCurrentUser.value) return
    if (!isLoggedIn.value) { openLoginModal(); return }
    if (followLoading.value) return
    if (isFollowing.value) return
    followLoading.value = true
    try {
        const res = await axios.post(route('user.follow', { user: props.userData.id }))
        if (res.data?.success) {
            isFollowing.value = true
            followerCount.value = res.data.followers_count ?? followerCount.value + 1
            toast('Following', 'success')
        } else {
            toast(res.data?.message || 'Could not follow', 'error')
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Something went wrong', 'error')
    } finally {
        followLoading.value = false
    }
}

const doUnfollow = async () => {
    if (!props.userData?.id || !isFollowing.value) return
    if (followLoading.value) return
    followDropdownOpen.value = false
    followLoading.value = true
    try {
        const res = await axios.delete(route('user.unfollow', { user: props.userData.id }))
        if (res.data?.success) {
            isFollowing.value = false
            followerCount.value = res.data.followers_count ?? followerCount.value - 1
            toast('Unfollowed', 'success')
        }
    } catch (err: any) {
        toast(err.response?.data?.message || 'Something went wrong', 'error')
    } finally {
        followLoading.value = false
    }
}

function onDocumentClick(e: MouseEvent) {
    if (followDropdownRef.value && !followDropdownRef.value.contains(e.target as Node)) {
        followDropdownOpen.value = false
    }
}
onMounted(() => document.addEventListener('click', onDocumentClick))
onUnmounted(() => document.removeEventListener('click', onDocumentClick))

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

// Extract city and country from location string
const getCityAndCountry = (location?: string): string => {
    if (!location) return '';
    const parts = location.split(',').map(p => p.trim()).filter(p => p);
    if (parts.length === 0) return '';
    // If only one part, return it (could be city or country)
    if (parts.length === 1) return parts[0];
    // Return last two parts (city and country)
    return parts.slice(-2).join(', ');
}

// Extract only country from location string
const getCountry = (location?: string): string => {
    if (!location) return '';
    const parts = location.split(',').map(p => p.trim()).filter(p => p);
    if (parts.length === 0) return '';
    // Return the last part (country)
    return parts[parts.length - 1];
}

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
