<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

interface FooterLink {
    label: string;
    href: string;
}

interface SocialMedia {
    name: string;
    url: string;
    icon: string;
}

interface FooterData {
    aboutUs: {
        title: string;
        description: string;
    };
    quickLinks: FooterLink[];
    locations: FooterLink[];
    contact: {
        title: string;
        address: string;
        phone: string;
        email: string;
        socialMedia: SocialMedia[];
    };
    copyright: string;
}

interface Props {
    footerData?: Partial<FooterData>;
}

const defaultFooterData: FooterData = {
    aboutUs: {
        title: 'ABOUT US',
        description: 'Welcome to Bylaa.com - UAE Best Classified Website! We are introducing an extremely transparent and purposeful Website where we will help you buy, rent, sell or even rent out your property, a place where you can sit back relax and let us market your business and listings.',
    },
    quickLinks: [
        { label: 'Contact Us', href: '/contact' },
        { label: 'Site map', href: '/sitemap' },
        { label: 'Anti Scam', href: '/anti-scam' },
        { label: 'Terms', href: '/terms' },
        { label: 'Privacy', href: '/privacy' },
        { label: 'Pricing', href: '/pricing' },
    ],
    locations: [
        { label: 'All Cities in UAE', href: '/location/all-cities' },
        { label: 'Dubai', href: '/location/dubai' },
        { label: 'Abu Dhabi', href: '/location/abu-dhabi' },
        { label: 'Ajman', href: '/location/ajman' },
        { label: 'Al Ain', href: '/location/al-ain' },
        { label: 'Sharjah', href: '/location/sharjah' },
    ],
    contact: {
        title: 'CONTACT US',
        address: 'X23W+CPP - Jabal Ali Industrial Second - Dubai - United Arab Emirates',
        phone: '+987-654-3210',
        email: 'info@bylaa',
        socialMedia: [
            { name: 'Facebook', url: 'https://www.facebook.com', icon: 'facebook' },
            { name: 'Twitter', url: 'https://www.twitter.com', icon: 'twitter' },
            { name: 'Instagram', url: 'https://www.instagram.com', icon: 'instagram' },
            { name: 'LinkedIn', url: 'https://www.linkedin.com', icon: 'linkedin' },
        ],
    },
    copyright: 'Copyright © 2025 Bylaa™',
};

const props = withDefaults(defineProps<Props>(), {
    footerData: () => ({}),
});

const footer = computed((): FooterData => {
    const data = props.footerData || {};
    return {
        aboutUs: {
            ...defaultFooterData.aboutUs,
            ...(data.aboutUs || {}),
        },
        quickLinks: data.quickLinks || defaultFooterData.quickLinks,
        locations: data.locations || defaultFooterData.locations,
        contact: {
            ...defaultFooterData.contact,
            ...(data.contact || {}),
            socialMedia: data.contact?.socialMedia || defaultFooterData.contact.socialMedia,
        },
        copyright: data.copyright || defaultFooterData.copyright,
    };
});

const getSocialIconBg = (iconName: string): string => {
    switch (iconName.toLowerCase()) {
        case 'facebook':
            return 'bg-[#1877F2]';
        case 'twitter':
            return 'bg-black';
        case 'instagram':
            return 'bg-gradient-to-br from-[#F56040] via-[#E1306C] to-[#C13584]';
        case 'linkedin':
            return 'bg-[#0A66C2]';
        default:
            return 'bg-gray-600';
    }
};
</script>

<template>
    <footer class="mt-auto bg-white">
        <div class="container mx-auto px-6 sm:px-6 lg:px-9 py-8 sm:py-10 lg:py-12">
            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 lg:gap-12">
                <!-- ABOUT US Section -->
                <div class="space-y-3 sm:space-y-4">
                    <h3 class="text-sm sm:text-base font-bold uppercase text-gray-800 tracking-wide">
                        {{ footer.aboutUs.title }}
                    </h3>
                    <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                        {{ footer.aboutUs.description }}
                    </p>
                </div>

                <!-- QUICK LINKS Section -->
                <div class="space-y-3 sm:space-y-4">
                    <h3 class="text-sm sm:text-base font-bold uppercase text-gray-800 tracking-wide">
                        QUICK LINKS
                    </h3>
                    <ul class="space-y-2 sm:space-y-3">
                        <li v-for="link in footer.quickLinks" :key="link.href">
                            <Link :href="link.href" class="text-xs sm:text-sm text-gray-700 hover:text-[#ff7262] hover:underline transition-colors">
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- LOCATION Section -->
                <div class="space-y-3 sm:space-y-4">
                    <h3 class="text-sm sm:text-base font-bold uppercase text-gray-800 tracking-wide">
                        LOCATION
                    </h3>
                    <ul class="space-y-2 sm:space-y-3">
                        <li v-for="location in footer.locations" :key="location.href">
                            <Link :href="location.href" class="text-xs sm:text-sm text-gray-700 hover:text-[#ff7262] hover:underline transition-colors">
                                {{ location.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- CONTACT US Section -->
                <div class="space-y-3 sm:space-y-4">
                    <h3 class="text-sm sm:text-base font-bold uppercase text-gray-800 tracking-wide">
                        {{ footer.contact.title }}
                    </h3>
                    <div class="space-y-2 sm:space-y-3">
                        <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                            {{ footer.contact.address }}
                        </p>
                        <p class="text-xs sm:text-sm text-gray-700">
                            Phone: <a :href="`tel:${footer.contact.phone.replace(/[^0-9+]/g, '')}`" class="hover:text-[#ff7262] hover:underline transition-colors">{{ footer.contact.phone }}</a>
                        </p>
                        <p class="text-xs sm:text-sm text-gray-700">
                            E-mail: <a :href="`mailto:${footer.contact.email}`" class="hover:text-[#ff7262] hover:underline transition-colors">{{ footer.contact.email }}</a>
                        </p>

                        <!-- Social Media Icons -->
                        <div class="flex items-center gap-2 sm:gap-3 pt-2">
                            <template v-for="social in footer.contact.socialMedia" :key="social.name">
                                <!-- Facebook -->
                                <a
                                    v-if="social.icon.toLowerCase() === 'facebook'"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="`w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>

                                <!-- Twitter/X -->
                                <a
                                    v-else-if="social.icon.toLowerCase() === 'twitter'"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="`w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </a>

                                <!-- Instagram -->
                                <a
                                    v-else-if="social.icon.toLowerCase() === 'instagram'"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="`w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                                    </svg>
                                </a>

                                <!-- LinkedIn -->
                                <a
                                    v-else-if="social.icon.toLowerCase() === 'linkedin'"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="`w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name"
                                >
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Section -->
        <div class="border-t border-gray-200">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-5">
                <p class="text-center font-bold text-xs sm:text-sm text-gray-700">
                    {{ footer.copyright }}
                </p>
            </div>
        </div>
    </footer>
</template>
