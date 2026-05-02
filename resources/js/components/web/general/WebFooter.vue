<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';

interface LocationItem {
    id: number;
    name: string;
    slug: string;
}

const page = usePage();

function trimStr(v: string | null | undefined): string {
    return (v ?? '').trim();
}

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
        description: '',
    },
    quickLinks: [
        { label: 'Contact Us', href: '/contact-us' },
        { label: 'Site map', href: '/sitemap' },
        { label: 'Anti Scam', href: '/anti-scam' },
        { label: 'Terms', href: '/terms' },
        { label: 'Privacy', href: '/privacy-policy' },
        { label: 'Pricing', href: '/pricing' },
    ],
    locations: [], // Filled dynamically from webLocations
    contact: {
        title: 'CONTACT US',
        address: '',
        phone: '',
        email: '',
        socialMedia: [],
    },
    copyright: '',
};

const props = withDefaults(defineProps<Props>(), {
    footerData: () => ({}),
});

// Prefer footer cities for default country; fall back to global top/popular lists if empty.
const footerLocations = computed((): FooterLink[] => {
    const webLocations = (page.props.webLocations as {
        footerTopCities?: LocationItem[];
        topCities?: LocationItem[];
        popularCities?: LocationItem[];
    } | undefined);
    let cities = webLocations?.footerTopCities ?? [];
    if (cities.length === 0) {
        cities = (webLocations?.topCities ?? []).slice(0, 6);
    }
    if (cities.length === 0) {
        cities = (webLocations?.popularCities ?? []).slice(0, 6);
    }
    return cities.map((c) => ({ label: c.name, href: `/${c.slug}` }));
});

const footer = computed((): FooterData => {
    const data = props.footerData || {};
    const settings = (page.props.footerSettings as {
        email?: string;
        phone?: string;
        address?: string;
        footer_message?: string;
        footer_copyright?: string;
    } | undefined) || {};
    const appName = typeof page.props.name === 'string' && page.props.name.trim() !== '' ? page.props.name : 'Bylaa';
    const defaultCopyrightLine = `© ${new Date().getFullYear()} ${appName}. All rights reserved.`;
    return {
        aboutUs: {
            ...defaultFooterData.aboutUs,
            ...(data.aboutUs || {}),
            description: settings.footer_message || data.aboutUs?.description || defaultFooterData.aboutUs.description,
        },
        quickLinks: data.quickLinks || defaultFooterData.quickLinks,
        locations: (data.locations && data.locations.length > 0) ? data.locations : footerLocations.value,
        contact: {
            ...defaultFooterData.contact,
            ...(data.contact || {}),
            address: settings.address || data.contact?.address || defaultFooterData.contact.address,
            phone: settings.phone || data.contact?.phone || defaultFooterData.contact.phone,
            email: settings.email || data.contact?.email || defaultFooterData.contact.email,
            socialMedia: data.contact?.socialMedia || defaultFooterData.contact.socialMedia,
        },
        copyright:
            trimStr(data.copyright)
            || trimStr(settings.footer_copyright)
            || defaultCopyrightLine,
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
    <footer class="mt-auto w-full shrink-0">
        <div
            class="w-screen max-w-[100vw] shrink-0 border-t border-gray-500/20 bg-white pt-6 relative left-1/2 -translate-x-1/2"
        >
        <div class="container mx-auto myboxpd py-8 sm:py-10 lg:py-14 mb-4 ps-5 md:ps-0 lg:ps-0">
            <!-- Main Footer Content -->

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-6">
                <!-- ABOUT US Section -->
                <div class="md:col-span-2 lg:col-span-5 space-y-4">
                    <div class="w-full mt-4">
                        <img :src="asset('web/images/logo/logo.svg')" alt="Bylaa" class="h-8 w-auto object-contain">
                    </div>
                    <p v-if="footer.aboutUs.description" class="text-small xxl:text-normal text-black-light max-w-sm leading-relaxed" v-html="footer.aboutUs.description" />
                </div>

                <!-- QUICK LINKS Section -->
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-normal xxl:text-large text-black-darker font-medium uppercase tracking-wide">
                        QUICK LINKS
                    </h3>
                    <ul class="space-y-1">
                        <li v-for="link in footer.quickLinks" :key="link.href">
                            <Link :href="link.href"
                                class="text-small xxl:text-normal text-black-light hover:text-orange transition-colors">
                                {{ link.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- LOCATION Section -->
                <div class="lg:col-span-2 space-y-4">
                    <h3 class="text-normal xxl:text-large text-black-darker font-medium uppercase tracking-wide">
                        LOCATION
                    </h3>
                    <ul class="space-y-1">
                        <li v-for="location in footer.locations" :key="location.href">
                            <Link :href="location.href"
                                class="text-small xxl:text-normal  text-black-light hover:text-orange transition-colors">
                                {{ location.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- CONTACT US Section (only when contact data is loaded) -->
                <div v-if="footer.contact.address || footer.contact.phone || footer.contact.email || (footer.contact.socialMedia && footer.contact.socialMedia.length > 0)" class="md:col-span-2 lg:col-span-3 space-y-4">
                    <h3 class="text-normal xxl:text-large text-black-darker font-medium uppercase tracking-wide">
                        {{ footer.contact.title }}
                    </h3>
                    <div class="space-y-4">
                        <p v-if="footer.contact.address" class="text-small xxl:text-normal text-black-light leading-relaxed max-w-xs" v-html="footer.contact.address" />
                        <p v-if="footer.contact.phone" class="text-small xxl:text-normal text-black-light">
                            Phone: <a :href="`tel:${footer.contact.phone.replace(/[^0-9+]/g, '')}`"
                                class="hover:text-orange transition-colors">{{ footer.contact.phone }}</a>
                        </p>
                        <p v-if="footer.contact.email" class="text-small xxl:text-normal text-black-light">
                            E-mail: <a :href="`mailto:${footer.contact.email}`"
                                class="hover:text-orange transition-colors">{{ footer.contact.email }}</a>
                        </p>

                        <!-- Social Media Icons -->
                        <div v-if="footer.contact.socialMedia && footer.contact.socialMedia.length > 0" class="flex items-center gap-3 pt-2">
                            <template v-for="social in footer.contact.socialMedia" :key="social.name">
                                <!-- Facebook -->
                                <a v-if="social.icon.toLowerCase() === 'facebook'" :href="social.url" target="_blank"
                                    rel="noopener noreferrer"
                                    :class="`w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                    </svg>
                                </a>

                                <!-- Twitter/X -->
                                <a v-else-if="social.icon.toLowerCase() === 'twitter'" :href="social.url"
                                    target="_blank" rel="noopener noreferrer"
                                    :class="`w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                </a>

                                <!-- Instagram -->
                                <a v-else-if="social.icon.toLowerCase() === 'instagram'" :href="social.url"
                                    target="_blank" rel="noopener noreferrer"
                                    :class="`w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                    </svg>
                                </a>

                                <!-- LinkedIn -->
                                <a v-else-if="social.icon.toLowerCase() === 'linkedin'" :href="social.url"
                                    target="_blank" rel="noopener noreferrer"
                                    :class="`w-9 h-9 flex items-center justify-center ${getSocialIconBg(social.icon)} rounded hover:opacity-90 transition-opacity`"
                                    :aria-label="social.name">
                                    <svg class="w-5 h-5" fill="white" viewBox="0 0 24 24">
                                        <path
                                            d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.482 0h-4.938v16h4.938v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.939v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z" />
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright Section (only when loaded) -->
        <div v-if="footer.copyright" class="border-t border-gray-200">
            <div class="container mx-auto px-8 sm:px-6 lg:px-11 py-2 sm:py-2">
                <p class="text-center  text-bgc-nav  text-xsmall xxl:text-small  tracking-wider">
                    {{ footer.copyright }}
                </p>
            </div>
        </div>
        </div>
    </footer>
</template>
