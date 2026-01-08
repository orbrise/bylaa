<script setup lang="ts">
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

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
        address: 'X23W+CPP - Jabal Ali Industrial Second - Dubai United Arab Emirates',
        phone: '+987-654-3210',
        email: 'info@bylaa',
        socialMedia: [
            { name: 'Facebook', url: 'https://www.facebook.com', icon: 'facebook' },
            { name: 'Twitter', url: 'https://www.twitter.com', icon: 'twitter' },
            { name: 'Instagram', url: 'https://www.instagram.com', icon: 'instagram' },
            { name: 'LinkedIn', url: 'https://www.linkedin.com', icon: 'linkedin' },
        ],
    },
    copyright: '© 2026 Bylaa.com. All Rights Reserved.™',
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
    <footer class="mt-auto bg-white border-t pt-6  border-gray-500/20">
        <div class="container mx-auto myboxpd py-8 sm:py-10 lg:py-14 mb-4 ">
            <!-- Main Footer Content -->

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 justify-between gap-y-10">
                <!-- ABOUT US Section -->
                <div class="lg:col-span-5 lg:space-y-4.5 md:space-y-4 sm:space-y-4 pr-10 ">
                    <h3 class=" uppercase text-footer-links font-medium tracking-wide">
                        {{ footer.aboutUs.title }}
                    </h3>
                    <p class="text-normal  text-bgc-light   leading-relaxed">

                        {{ footer.aboutUs.description }}
                    </p>
                    <div class="w-full mt-4">
                        <img :src="asset('web/images/logo/logo.svg')" alt="Bylaa" class="h-12 w-auto object-contain">
                    </div>
                </div>

                <!-- QUICK LINKS Section -->
                <div class="lg:col-span-2 space-y-3 sm:space-y-4">
                    <h3 class="text-footer-links font-medium  uppercase tracking-wide">
                        QUICK LINKS
                    </h3>
                    <ul class="lg:space-y-2 md:space-y-2 sm:space-y-2">
                        <li v-for="link in footer.quickLinks" :key="link.href">
                            <Link :href="link.href" class="text-normal  text-bgc-light hover:text-bgc-nav transition-colors">
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- LOCATION Section -->
                <div class="lg:col-span-2 space-y-3 sm:space-y-4">
                    <h3 class="text-footer-links font-medium   uppercase  tracking-wide">
                        LOCATION
                    </h3>
                    <ul class="lg:space-y-2 md:space-y-2 sm:space-y-2">
                        <li v-for="location in footer.locations" :key="location.href">
                            <Link :href="location.href" class="text-normal  text-bgc-light hover:text-bgc-nav   transition-colors">
                                {{ location.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- CONTACT US Section -->
                <div class="lg:col-span-3 space-y-3 sm:space-y-4">
                    <h3 class="text-footer-links font-medium  uppercase tracking-wide">
                        {{ footer.contact.title }}
                    </h3>
                    <div class="lg:space-y-6 md:space-y-6 sm:space-y-3">
                        <p class="text-normal text-bgc-light leading-relaxed w-52">
                            {{ footer.contact.address }}
                        </p>
                        <p class="text-normal  text-bgc-light">
                            Phone: <a :href="`tel:${footer.contact.phone.replace(/[^0-9+]/g, '')}`" class="hover:text-[#ff7262] transition-colors">{{ footer.contact.phone }}</a>
                        </p>
                        <p class="text-normal  text-bgc-light">
                            E-mail: <a :href="`mailto:${footer.contact.email}`" class="hover:text-[#ff7262]  transition-colors">{{ footer.contact.email }}</a>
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
                                        <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                                    </svg>
                                </a>

                                <!-- Twitter/X -->
                                <a
                                    v-else-if="social.icon.toLowerCase() === 'twitter'"
                                    :href="social.url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    :class="` w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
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
                                    :class="` w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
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
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="white" viewBox="0 0 24 24">
                                        <path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.482 0h-4.938v16h4.938v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.939v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/>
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
            <div class="container mx-auto px-8 sm:px-6 lg:px-11 py-3 sm:py-5">
                <p class="text-center  text-bgc-nav  text-xsmall  tracking-wider">
                    {{ footer.copyright }}
                </p>
            </div>
        </div>
    </footer>
</template>
