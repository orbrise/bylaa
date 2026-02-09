import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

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

/** Top states, top cities, and popular cities for sidebar, footer, and location sections. */
export interface WebLocations {
    topStates: WebLocationItem[];
    topCities: WebLocationItem[];
    popularCities: WebLocationItem[];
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
