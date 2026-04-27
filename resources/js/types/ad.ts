/**
 * Ad-related TypeScript types
 * Centralized type definitions for ads across the application
 */

/**
 * Category information
 */
export interface AdCategory {
    id: number;
    name: string;
    slug: string;
    icon?: string | null;
    color?: string | null;
}

/**
 * Ad Image information
 */
export interface AdImage {
    id: number;
    image_url: string;
    image_path: string;
    main_image_url?: string | null;
    main_image_path?: string | null;
    detail_image_url?: string | null;
    detail_image_path?: string | null;
    thumb_image_url?: string | null;
    thumb_image_path?: string | null;
    mobile_thumb_image_url?: string | null;
    mobile_thumb_image_path?: string | null;
    is_primary: boolean;
}

/**
 * Seller information
 */
export interface AdSeller {
    id: string;
    name: string;
    email?: string;
    registeredDate: string;
    rating: number;
    followers: number;
    is_following?: boolean;
    profile_image?: string | null;
    profile_image_url?: string | null;
    isOnline: boolean;
    phone: string | null;
}

/**
 * Simple Package type
 */
export interface SimplePackage {
    id: number;
    title: string;
    icon?: string;
    slug: string;
    ribbon_color?: string;
    type?: number; // 0 = simple, 1 = promotion, 2 = boost
}

/**
 * Base Ad type - matches backend response
 */
export interface Ad {
    id: number;
    slug: string;
    title: string;
    description: string;
    price?: number | null;
    city?: string | null;
    address?: string | null;
    is_wishlisted?: boolean;
    status: string;
    views: number;
    featured: boolean;
    category?: AdCategory | null;
    images?: AdImage[];
    simple_packages?: SimplePackage[];
    /** All active type-0 package ids (includes bundle/promo child rows); used to hide “Get more views” when complete */
    purchased_simple_package_ids?: number[];
    purchased_packages?: Array<{
        id: number;
        title: string;
        icon?: string | null;
        ribbon_color?: string | null;
        type: number;
        expires_at: string | null;
    }>;
    attributes?: Record<string, { value: string | number | boolean | null; type: string; label?: string }>;
    created_at: string;
    updated_at?: string;
}

/**
 * Ad Details type - for AdDetails page with full information
 */
export interface AdDetails {
    id: number;
    slug: string;
    title: string;
    description: string;
    price: string | null; // Formatted price
    location: string;
    category: string; // Category name as string
    categoryPath: string;
    condition: string;
    adId: string;
    shipping: string | null; // Formatted shipping cost
    canShip: boolean;
    postedAt: string;
    phoneNumber?: string | null;
    website?: string | null;
    postalCode?: string | null;
    status: string;
    views: number;
    featured: boolean;
    images: Array<string | {
        main_image_url?: string | null;
        mobile_thumb_image_url?: string | null;
        thumb_image_url?: string | null;
        image_url?: string | null;
    }>; // Gallery images (main + thumb variants)
    attributes?: Record<string, string | number | boolean | null | { value: any; type: string; label?: string; icon?: string | null; is_highlighted?: boolean }>;
    simple_packages?: SimplePackage[];
    price_insight?: string | null;
    seller: AdSeller;
    created_at?: string;
    updated_at?: string;
    is_wishlisted?: boolean;
}

/**
 * Formatted Ad type - for listing pages (simplified)
 */
export interface FormattedAd {
    id: number;
    slug?: string;
    title: string;
    description: string;
    location: string;
    image: string;
    imageCount: number;
    is_wishlisted?: boolean;
    images?: Array<{
        id: number;
        image_url: string;
        image_path: string;
        main_image_url?: string | null;
        main_image_path?: string | null;
        detail_image_url?: string | null;
        detail_image_path?: string | null;
        thumb_image_url?: string | null;
        thumb_image_path?: string | null;
        mobile_thumb_image_url?: string | null;
        mobile_thumb_image_path?: string | null;
        is_primary: boolean;
    }>;
    category: string;
    categoryData?: AdCategory | null; // Full category object with icon and color
    price?: string | null;
    postedDate?: string;
    visibility?: string;
    status?: string;
    views?: number;
    messages?: number;
    favorites?: number;
    simple_packages?: SimplePackage[];
    /** All active type-0 package ids (includes bundle/promo child rows) */
    purchased_simple_package_ids?: number[];
    /** Active packages (simple/promo/boost) with title and expiry for My Ads details */
    purchased_packages?: Array<{
        id: number;
        title: string;
        type: number;
        expires_at: string | null;
    }>;
    attributes?: Record<string, { value: string | number | boolean | null; type: string; label?: string }>;
}

/**
 * Pagination information
 */
export interface Pagination {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}

