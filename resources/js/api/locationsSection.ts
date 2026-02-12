/**
 * Locations section API – fetches top states, top cities, and all cities (alphabetically)
 * for the default country. Used by LocationsSection.vue.
 */

export interface LocationItem {
    name: string;
    slug: string;
}

export interface LocationsSectionData {
    topLocations: LocationItem[];
    otherPopularLocations: LocationItem[];
    topCityAreas: LocationItem[];
    allCityAreas: LocationItem[];
    alphabetLocations: Record<string, LocationItem[]>;
}

/** City area in location tree. */
export interface LocationTreeArea {
    id: number;
    name: string;
    slug: string;
}

/** City with areas in location tree. */
export interface LocationTreeCity {
    id: number;
    name: string;
    slug: string;
    areas: LocationTreeArea[];
}

/** State with cities in location tree. */
export interface LocationTreeState {
    id: number;
    name: string;
    slug: string;
    cities: LocationTreeCity[];
}

export interface LocationsTreeResponse {
    locationTree: LocationTreeState[];
}

const LOCATIONS_SECTION_URL = '/api/locations-section';
const LOCATIONS_TREE_URL = '/api/locations-tree';

/**
 * Fetch locations section data (top states, top cities, alphabet cities) for default country.
 */
export async function fetchLocationsSection(): Promise<LocationsSectionData> {
    const response = await fetch(LOCATIONS_SECTION_URL, {
        method: 'GET',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error(`Locations section failed: ${response.status}`);
    }

    const data = (await response.json()) as LocationsSectionData;
    return {
        topLocations: data.topLocations ?? [],
        otherPopularLocations: data.otherPopularLocations ?? [],
        topCityAreas: data.topCityAreas ?? [],
        allCityAreas: data.allCityAreas ?? [],
        alphabetLocations: data.alphabetLocations ?? {},
    };
}

/**
 * Fetch location tree (states → cities → city areas) for default country.
 * Used by LocationList.vue after page load.
 */
export async function fetchLocationsTree(): Promise<LocationTreeState[]> {
    const response = await fetch(LOCATIONS_TREE_URL, {
        method: 'GET',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error(`Locations tree failed: ${response.status}`);
    }

    const data = (await response.json()) as LocationsTreeResponse;
    return data.locationTree ?? [];
}
