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

const LOCATIONS_SECTION_URL = '/api/locations-section';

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
