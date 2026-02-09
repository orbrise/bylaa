/**
 * Visitor IP + current location (same approach as profile ContactTab "Use current location"):
 * - Browser geolocation (navigator.geolocation) + Google reverse geocode for real GPS-based location
 * - Fallback: ip-api.com from browser for IP and approximate location
 */

/// <reference types="google.maps" />

export interface VisitorLocationPayload {
    ip: string;
    country: string | null;
    country_code: string | null;
    region: string | null;
    city: string | null;
    lat: number | null;
    lng: number | null;
    timezone: string | null;
}

let googleMapsLoadPromise: Promise<void> | null = null;

function loadGoogleMapsScript(apiKey: string): Promise<void> {
    if (typeof window !== 'undefined' && (window as any).google?.maps) {
        return Promise.resolve();
    }
    if (googleMapsLoadPromise) return googleMapsLoadPromise;
    googleMapsLoadPromise = new Promise((resolve, reject) => {
        (window as any).gm_authFailure = () => {
            googleMapsLoadPromise = null;
            reject(new Error('Google Maps API key is invalid or expired'));
        };
        (window as any).__googleMapsVisitorLoaded = () => resolve();
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&callback=__googleMapsVisitorLoaded`;
        script.async = true;
        script.defer = true;
        script.onerror = () => {
            googleMapsLoadPromise = null;
            reject(new Error('Failed to load Google Maps'));
        };
        document.head.appendChild(script);
    });
    return googleMapsLoadPromise;
}

function getComponent(
    components: google.maps.GeocoderAddressComponent[],
    type: string,
    useShort = false
): string {
    const c = components.find((x) => x.types.includes(type));
    return c ? (useShort ? c.short_name : c.long_name) : '';
}

function getComponentMulti(
    components: google.maps.GeocoderAddressComponent[],
    types: string[],
    useShort = false
): string {
    for (const type of types) {
        const val = getComponent(components, type, useShort);
        if (val) return val;
    }
    return '';
}

function getStateName(components: google.maps.GeocoderAddressComponent[]): string {
    return getComponentMulti(components, ['administrative_area_level_1', 'administrative_area_level_2']);
}

/** Get IP + approximate location from browser (ip-api.com sees the user's real IP). */
async function getIpFromIpApi(): Promise<VisitorLocationPayload | null> {
    try {
        const res = await fetch(
            'https://ip-api.com/json/?fields=status,country,countryCode,regionName,city,lat,lon,timezone,query',
            { mode: 'cors', cache: 'no-store' }
        );
        const data = await res.json();
        if (data?.status === 'success') {
            return {
                ip: data.query ?? '',
                country: data.country ?? null,
                country_code: data.countryCode ?? null,
                region: data.regionName ?? null,
                city: data.city ?? null,
                lat: data.lat ?? null,
                lng: data.lon ?? null,
                timezone: data.timezone ?? null,
            };
        }
    } catch {
        /* ignore */
    }
    return null;
}

/** Fallback: ipinfo.io (no key, returns ip, city, region, country, loc). */
async function getIpFromIpInfo(): Promise<VisitorLocationPayload | null> {
    try {
        const res = await fetch('https://ipinfo.io/json', { mode: 'cors', cache: 'no-store' });
        const data = await res.json();
        const ip = data?.ip;
        if (!ip) return null;
        let lat: number | null = null;
        let lng: number | null = null;
        if (typeof data.loc === 'string') {
            const [latStr, lngStr] = data.loc.split(',');
            if (latStr != null && lngStr != null) {
                lat = parseFloat(latStr);
                lng = parseFloat(lngStr);
            }
        }
        return {
            ip,
            country: null,
            country_code: typeof data.country === 'string' ? data.country : null,
            region: data.region ?? null,
            city: data.city ?? null,
            lat: Number.isFinite(lat) ? lat! : null,
            lng: Number.isFinite(lng) ? lng! : null,
            timezone: data.timezone ?? null,
        };
    } catch {
        /* ignore */
    }
    return null;
}

/** Get IP + approximate location from browser (tries ip-api, then ipinfo.io). */
export async function getIpAndLocationFromApi(): Promise<VisitorLocationPayload | null> {
    const payload = await getIpFromIpApi();
    if (payload) return payload;
    return getIpFromIpInfo();
}

/** Get current location via browser GPS + Google reverse geocode (same as profile "Use current location"). */
export async function getCurrentLocationFromBrowser(
    googlePlaceApiKey: string
): Promise<Omit<VisitorLocationPayload, 'ip' | 'timezone'> & { lat: number; lng: number } | null> {
    if (!navigator.geolocation) return null;
    return new Promise((resolve) => {
        navigator.geolocation.getCurrentPosition(
            async (position) => {
                try {
                    await loadGoogleMapsScript(googlePlaceApiKey);
                    const geocoder = new google.maps.Geocoder();
                    const results = await new Promise<google.maps.GeocoderResult[] | null>((res) => {
                        geocoder.geocode(
                            {
                                location: {
                                    lat: position.coords.latitude,
                                    lng: position.coords.longitude,
                                },
                            },
                            (r: google.maps.GeocoderResult[] | null, status: google.maps.GeocoderStatus) => {
                                if (status === 'OK' && r?.length) res(r);
                                else res(null);
                            }
                        );
                    });
                    if (results?.[0]?.address_components) {
                        const ac = results[0].address_components;
                        const country = getComponent(ac, 'country');
                        const country_code = getComponent(ac, 'country', true);
                        const region = getStateName(ac);
                        const city = getComponentMulti(ac, [
                            'locality',
                            'administrative_area_level_3',
                            'administrative_area_level_2',
                            'sublocality',
                        ]);
                        resolve({
                            country: country || null,
                            country_code: country_code || null,
                            region: region || null,
                            city: city || null,
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        });
                    } else {
                        resolve({
                            country: null,
                            country_code: null,
                            region: null,
                            city: null,
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        });
                    }
                } catch {
                    resolve(null);
                }
            },
            () => resolve(null),
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    });
}

/**
 * Fetch visitor IP and current location: try browser geolocation + Google reverse geocode first,
 * then merge with IP from ip-api.com. Falls back to IP-only (ip-api) if no Google key or user denies GPS.
 */
export async function fetchVisitorLocation(googlePlaceApiKey?: string): Promise<VisitorLocationPayload | null> {
    // Always get IP (and fallback location) from browser so API sees real user IP
    const ipPayload = await getIpAndLocationFromApi();
    if (!ipPayload) return null;

    // Prefer real current location from GPS + Google (same as profile contact form)
    if (googlePlaceApiKey) {
        const gpsLocation = await getCurrentLocationFromBrowser(googlePlaceApiKey);
        if (gpsLocation) {
            return {
                ip: ipPayload.ip,
                country: gpsLocation.country,
                country_code: gpsLocation.country_code,
                region: gpsLocation.region,
                city: gpsLocation.city,
                lat: gpsLocation.lat,
                lng: gpsLocation.lng,
                timezone: ipPayload.timezone,
            };
        }
    }

    return ipPayload;
}
