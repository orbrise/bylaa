<template>
    
    <div class="bg-gray-100/30 min-h-screen p-4 md:p-6">

        <div class="flex flex-col lg:flex-row gap-4 md:gap-6 max-w-7xl mx-auto">
            <!-- Left Card - 35% width -->
            <div class="w-full lg:w-[30%] bg-white rounded-lg shadow-sm p-4 md:p-6">
                <div class="flex flex-col items-center">
                    <!-- Profile Picture -->
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden mb-3 md:mb-4 mt-10">
                        <img :src="userData.profilePicture" :alt="userData.name" class="w-full h-full object-cover" />
                    </div>

                    <!-- Name -->
                    <h2 class="text-normal font-semibold text-blue-600 mb-1 text-center">{{ userData.name }}</h2>

                    <!-- Location -->
                    <div class="flex items-center text-slate-600 mb-3 md:mb-4 justify-center">
                        <span class="text-normal font-medium md:text-base">{{ userData.location }}</span>
                    </div>

                    <div class="flex gap-3 mt-3">
                        <div class="ps-3">
                            <div class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center">
                                <img :src="asset('assets/web/images/user.png')" class="" />
                            </div>
                            <div class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center mt-6">
                                <img :src="asset('assets/web/images/calender1.png')" class="" />
                            </div>
                            <div
                                class="bgc-aed-btn rounded-full p-1.5 flex items-center justify-center mt-6 ">
                                <img :src="asset('assets/web/images/userid.png')" class="w-7 h-4 " />
                            </div>
                        </div>
                        <div>
                            <!-- Followers/Following -->
                            <div class=" text-slate-600 mb-6 ">
                                <span class="text-normal font-medium text-sm md:text-base">Followers: {{
                                    userData.followers }} |
                                    Following: {{ userData.following }}</span>
                            </div>
                            <!-- Registration Date -->
                            <div class=" text-slate-600 mb-6">
                                <span class="text-normal font-medium md:text-base">Registered: {{ userData.registered
                                }}</span>
                            </div>
                            <!-- Description -->
                            <div class=" text-slate-600 mb-6 text-start">
                                <span class="text-normal font-medium text-sm md:text-base">{{ userData.description
                                    }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Follow Button -->
                    <button
                        class="flex items-center text-center text-normal font-semibold border-2 border-blue-300 text-blue-400 px-8 md:px-10 py-2 md:py-2.5 rounded-md gap-2 transition-colors shrink-0 text-sm md:text-base mt-2">
                        <span>Follow this user</span>
                        <img :src="asset('assets/web/images/downarrow.png')" class="" alt="arrow" />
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
                            activeNav === navItem.id
                                ? 'text-orange-600'
                                : 'text-gray-500 hover:text-gray-700'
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
                    <!-- Profile Info Section -->
                    <div class="flex flex-col items-center mt-5">
                        <!-- Profile Picture -->
                        <div class="w-24 h-24 rounded-full overflow-hidden mb-4 lg:mb-0">
                            <img :src="userData.profilePicture" :alt="userData.name"
                                class="w-full h-full object-cover" />
                        </div>

                        <!-- Name -->
                        <h3 class="text-normal font-semibold text-blue-600 mb-4">{{ userData.name }}</h3>

                        <!-- User Details -->
                        <div class="w-full text-left mt-10 mb-20 px-0 md:px-0 lg:px-20 ">
                            <p class="text-slate-600 text-normal font-medium ">{{ userData.company }}</p>
                            <p class="text-slate-600 text-normal font-medium">{{ userData.contactPerson }}</p>
                            <p class="text-slate-600 text-normal font-medium mt-4">{{ userData.address }}</p>
                            <p class="text-slate-600 text-normal font-medium ">{{ userData.location }}</p>
                            <p class="text-slate-600 text-normal font-medium mt-10">{{ userData.fullDescription }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="pt-15 pb-5 ">
    <FloatingActionButtons />
</div>
<WebFooter />
    </div>

</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { asset } from '@/lib/utils'
import {
    MapPin,
    Users,
    Calendar,
    Info,
    UserPlus,
    ChevronDown
} from 'lucide-vue-next'
import FloatingActionButtons from './pages/ad/FloatingActionButtons.vue'
import WebFooter from './general/WebFooter.vue'
import WebHeader from './general/WebHeader.vue'

interface Props {
    userData?: {
        id?: string | number;
        name?: string;
        location?: string;
        profilePicture?: string;
        followers?: number;
        following?: number;
        registered?: string;
        description?: string;
        company?: string;
        contactPerson?: string;
        address?: string;
        fullDescription?: string;
    };
}

const props = withDefaults(defineProps<Props>(), {
    userData: () => ({
        name: 'Omer Khalid',
        location: 'Dubai',
        profilePicture: 'https://picsum.photos/seed/omer-khalid/200/200.jpg',
        followers: 4,
        following: 0,
        registered: '8+ years ago',
        description: 'SELL AND PURCHASE ALL KIND OF LUXURY CAR IN U.A.E',
        company: 'Royal Motors',
        contactPerson: 'Raja Ammar',
        address: 'ras alkhor industrial area 2 showroom 11 building 2',
        fullDescription: 'SELL AND PURCHASE ALL KIND OF LUXURY CAR IN ALL OUR THE U.A.E'
    })
})

// Reactive data
const activeNav = ref('imprint')

// Use props data or fallback to defaults
const userData = computed(() => props.userData)

// Navigation items
const navItems = ref([
    { id: 'profile', name: 'Profile' },
    { id: 'favourites', name: 'Favourites' },
    { id: 'reviews', name: 'Reviews' },
    { id: 'imprint', name: 'Imprint' }
])
</script>

<style scoped>
/* Additional custom styles if needed */
</style>
