<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface WalletAction {
    id: string;
    title: string;
    description: string;
    icon: string;
    buttonText: string;
    href: string;
}

interface Props {
    walletActions: WalletAction[];
}

const props = defineProps<Props>();
</script>

<template>
    <div class="space-y-4 pb-14">
        <!-- Upgrade your ads -->
        <div class="bg-white border border-gray-darker rounded-lg p-2 flex items-center gap-2 ">
            <!-- Icon -->
            <div class="bg-[#75C8FF] p-1.5 rounded-lg shrink-0">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M8.48625 5.0931C7.55276 5.0931 6.75364 5.42557 6.08888 6.0905C5.42413 6.75544 5.09175 7.55477 5.09175 8.48851C5.09175 9.12514 5.25101 9.71227 5.56952 10.2499C5.88804 10.7875 6.32989 11.2048 6.89507 11.5019C7.12137 11.6151 7.28063 11.7812 7.37285 12.0002C7.46507 12.2192 7.46139 12.4422 7.36182 12.6691C7.26281 12.8672 7.1143 13.0157 6.91629 13.1147C6.71828 13.2138 6.52027 13.2138 6.32225 13.1147C5.4312 12.6903 4.72062 12.0608 4.19051 11.226C3.6604 10.3913 3.39506 9.47883 3.3945 8.48851C3.3945 7.07375 3.88953 5.87122 4.87959 4.88089C5.86965 3.89057 7.07187 3.3954 8.48625 3.3954C9.49045 3.3954 10.4135 3.66081 11.2553 4.19162C12.0971 4.72244 12.7229 5.44736 13.1325 6.36638C13.2173 6.56444 13.2139 6.76251 13.1223 6.96057C13.0306 7.15864 12.8855 7.30011 12.6869 7.385C12.4606 7.48403 12.2343 7.48403 12.008 7.385C11.7817 7.28597 11.612 7.12327 11.4989 6.89691C11.2018 6.33101 10.7846 5.88904 10.2471 5.57101C9.70968 5.25297 9.12271 5.09367 8.48625 5.0931ZM8.48625 1.6977C6.59098 1.6977 4.98567 2.35556 3.6703 3.67128C2.35493 4.987 1.69725 6.59274 1.69725 8.48851C1.69725 10.2711 2.28421 11.799 3.45815 13.0723C4.63208 14.3456 6.10302 15.0671 7.87099 15.2369C8.11144 15.2652 8.31991 15.3713 8.49643 15.5552C8.67294 15.7391 8.75441 15.9513 8.74083 16.1918C8.72725 16.4323 8.63871 16.6304 8.47521 16.786C8.31171 16.9416 8.1103 17.0124 7.87099 16.9982C6.76778 16.9275 5.73868 16.6516 4.7837 16.1706C3.82871 15.6896 2.99423 15.0634 2.28025 14.2921C1.56628 13.5208 1.0076 12.6366 0.604222 11.6394C0.200842 10.6423 -0.000564561 9.59201 1.18855e-06 8.48851C1.18855e-06 7.31426 0.222907 6.21076 0.668717 5.17799C1.11453 4.14522 1.71903 3.24685 2.48223 2.48289C3.24542 1.71892 4.14355 1.11426 5.17661 0.668894C6.20967 0.223531 7.31288 0.0005659 8.48625 0C10.7068 0 12.6411 0.756892 14.2891 2.27068C15.9372 3.78446 16.8387 5.65193 16.9937 7.87309C17.022 8.09945 16.955 8.29412 16.7926 8.4571C16.6302 8.62008 16.4285 8.70836 16.1875 8.72194C15.9465 8.73552 15.731 8.65771 15.5409 8.48851C15.3508 8.3193 15.241 8.11416 15.2116 7.87309C14.9994 6.17539 14.2606 4.72187 12.995 3.51254C11.7294 2.30321 10.2265 1.69827 8.48625 1.6977ZM14.8934 16.5526L12.0929 13.7726L11.4564 15.7037C11.3857 15.9018 11.2513 15.9974 11.0533 15.9906C10.8553 15.9839 10.721 15.8811 10.6502 15.6825L8.71962 9.25247C8.66304 9.09685 8.6984 8.95537 8.82569 8.82805C8.95299 8.70072 9.09443 8.66535 9.25001 8.72194L15.6783 10.6531C15.8764 10.7238 15.979 10.8582 15.9864 11.0563C15.9937 11.2543 15.8981 11.3887 15.6996 11.4595L13.7689 12.0961L16.5694 14.8973C16.8098 15.1378 16.9301 15.4137 16.9301 15.725C16.9301 16.0362 16.8098 16.3121 16.5694 16.5526C16.3289 16.7931 16.0498 16.9133 15.7318 16.9133C15.4138 16.9133 15.1344 16.7931 14.8934 16.5526Z"
                        fill="white" />
                </svg>
            </div>

            <!-- Title and Description -->
            <div class="flex-1 min-w-0">
                <h3 class="text-small font-medium text-black-light ">{{ walletActions[0].title }}</h3>
                <p class="text-xsmall text-bgc-lighter">{{ walletActions[0].description }}</p>
            </div>

            <!-- Button -->
            <Link :href="walletActions[0].href"
                class="bg-[#FFF7ED] text-black-light px-2 py-2 rounded-lg text-small  whitespace-nowrap shrink-0 transition-colors hover:bg-[#FFE4C4]">
                {{ walletActions[0].buttonText }}
            </Link>
        </div>

        <!-- Upgrade your account -->
        <div class="bg-white border border-gray-darker rounded-lg p-2 flex items-center gap-2 ">
            <!-- Icon -->
            <div class="bg-[#75C8FF] p-1.5 rounded-lg shrink-0">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1 15C1 13.9391 1.42143 12.9217 2.17157 12.1716C2.92172 11.4214 3.93913 11 5 11H13C14.0609 11 15.0783 11.4214 15.8284 12.1716C16.5786 12.9217 17 13.9391 17 15C17 15.5304 16.7893 16.0391 16.4142 16.4142C16.0391 16.7893 15.5304 17 15 17H3C2.46957 17 1.96086 16.7893 1.58579 16.4142C1.21071 16.0391 1 15.5304 1 15Z"
                        stroke="white" stroke-width="2" stroke-linejoin="round" />
                    <path
                        d="M9 7C10.6569 7 12 5.65685 12 4C12 2.34315 10.6569 1 9 1C7.34315 1 6 2.34315 6 4C6 5.65685 7.34315 7 9 7Z"
                        stroke="white" stroke-width="2" />
                </svg>
            </div>

            <!-- Title and Description -->
            <div class="flex-1 min-w-0">
                <h3 class="text-small font-medium text-black-light ">{{ walletActions[1].title }}</h3>
                <p class="text-xsmall text-bgc-lighter">{{ walletActions[1].description }}</p>
            </div>

            <!-- Button -->
            <Link :href="walletActions[1].href"
                class="bg-[#FFF7ED] text-black-light px-2 py-2 rounded-lg text-small  whitespace-nowrap shrink-0 transition-colors hover:bg-[#FFE4C4]">
                {{ walletActions[1].buttonText }}
            </Link>
        </div>

        <!-- Create a home page -->
        <div class="bg-white border border-gray-darker rounded-lg p-2 flex items-center gap-2 ">
            <!-- Icon -->
            <div class="bg-[#75C8FF] p-2 rounded-lg shrink-0">
                <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1 4.23077H16M6.35714 4.23077V15M6.35714 9.61538H16M2.07143 1H14.9286C14.9286 1 16 1 16 2.07692V13.9231C16 13.9231 16 15 14.9286 15H2.07143C2.07143 15 1 15 1 13.9231V2.07692C1 2.07692 1 1 2.07143 1Z"
                        stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>

            <!-- Title and Description -->
            <div class="flex-1 min-w-0">
                <h3 class="text-small font-medium text-black-light ">{{ walletActions[2].title }}</h3>
                <p class="text-xsmall text-bgc-lighter">{{ walletActions[2].description }}</p>
            </div>

            <!-- Button -->
            <Link :href="walletActions[2].href"
                class="bg-[#FFF7ED] text-black-light px-2 py-2 rounded-lg text-sm  whitespace-nowrap shrink-0 transition-colors hover:bg-[#FFE4C4]">
                {{ walletActions[2].buttonText }}
            </Link>
        </div>
    </div>
</template>

