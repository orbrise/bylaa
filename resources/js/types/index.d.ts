import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';
import type { CategoryTreeItem } from '@/api/categoryTreeApi';
import type { LocationsSectionData } from '@/api/locationsSection';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon;
    isActive?: boolean;
}

/** Visitor IP/location from geo API (session-scoped, used for location-based ads). */
export interface VisitorLocation {
    ip: string;
    country: string | null;
    country_code: string | null;
    region: string | null;
    city: string | null;
    lat: number | null;
    lng: number | null;
    timezone: string | null;
}

/** Location item (state or city) for web location lists. */
export interface WebLocationItem {
    id: number;
    name: string;
    slug: string;
}

/** City area in location tree. */
export interface WebLocationArea {
    id: number;
    name: string;
    slug: string;
}

/** City with areas in location tree. */
export interface WebLocationCity extends WebLocationItem {
    areas: WebLocationArea[];
}

/** State with cities in location tree (default country). */
export interface WebLocationState extends WebLocationItem {
    cities: WebLocationCity[];
}

/** Top states, top cities, popular cities. */
export interface WebLocations {
    topStates: WebLocationItem[];
    topCities: WebLocationItem[];
    popularCities: WebLocationItem[];
    footerTopCities: WebLocationItem[];
    /**
     * Default country tree (states → cities → city areas), only populated when a
     * page explicitly fetches it via /locations-tree. Not in the eager Inertia
     * payload — LocationList.vue lazy-fetches this.
     */
    locationTree?: WebLocationState[];
}

/** Blog header menu row (shared Inertia prop `blogMenuItems`). */
export interface BlogMenuItemLink {
    id: number;
    title: string;
    link: string;
}

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
    routes: Record<string, string>;
    /** Set for non-admin pages; use for location-based ads and personalization. */
    visitorLocation: VisitorLocation | null;
    /** Top locations (states + cities) for sidebar, footer, and location sections. */
    webLocations: WebLocations;
    /** Full category tree (cached); provided on listing/sitemap pages. */
    categoriesTree?: CategoryTreeItem[];
    /** Locations homepage/section block payload (cached); provided where needed. */
    locationsSection?: LocationsSectionData;
    /** Ordered blog nav links for `BlogMenu` in the web header (non-admin). */
    blogMenuItems?: BlogMenuItemLink[];
};

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
}

export type BreadcrumbItemType = BreadcrumbItem;

// Export ad types
export * from './ad';
