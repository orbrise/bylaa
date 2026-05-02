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

const GOOGLE_MAPS_SCRIPT_ID = 'google-maps-visitor-js';

function loadGoogleMapsScript(apiKey: string): Promise<void> {
    if (typeof window === 'undefined') {
        return Promise.resolve();
    }
    if ((window as unknown as { google?: { maps?: unknown } }).google?.maps) {
        return Promise.resolve();
    }
    const stale = document.getElementById(GOOGLE_MAPS_SCRIPT_ID) as HTMLScriptElement | null;
    if (stale?.dataset.loaded === '1') {
        return Promise.resolve();
    }
    if (googleMapsLoadPromise) {
        return googleMapsLoadPromise;
    }
    stale?.remove();

    googleMapsLoadPromise = new Promise((resolve, reject) => {
        const finishFail = (err: Error) => {
            googleMapsLoadPromise = null;
            document.getElementById(GOOGLE_MAPS_SCRIPT_ID)?.remove();
            reject(err);
        };
        const prevAuth = (window as unknown as { gm_authFailure?: () => void }).gm_authFailure;
        (window as unknown as { gm_authFailure?: () => void }).gm_authFailure = () => {
            try {
                prevAuth?.();
            } catch {
                /* ignore */
            }
            finishFail(new Error('Google Maps API key is invalid or expired'));
        };
        const script = document.createElement('script');
        script.id = GOOGLE_MAPS_SCRIPT_ID;
        const key = encodeURIComponent(apiKey.trim());
        script.src = `https://maps.googleapis.com/maps/api/js?key=${key}&loading=async&callback=__googleMapsVisitorLoaded`;
        script.async = true;
        script.defer = true;
        script.onerror = () => finishFail(new Error('Failed to load Google Maps'));
        (window as unknown as { __googleMapsVisitorLoaded?: () => void }).__googleMapsVisitorLoaded = () => {
            script.dataset.loaded = '1';
            resolve();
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
        if (!res.ok) {
            return null;
        }
        let data: Record<string, unknown>;
        try {
            data = (await res.json()) as Record<string, unknown>;
        } catch {
            return null;
        }
        if (data?.status === 'success') {
            return {
                ip: String(data.query ?? ''),
                country: (data.country as string) ?? null,
                country_code: (data.countryCode as string) ?? null,
                region: (data.regionName as string) ?? null,
                city: (data.city as string) ?? null,
                lat: typeof data.lat === 'number' ? data.lat : null,
                lng: typeof data.lon === 'number' ? data.lon : null,
                timezone: (data.timezone as string) ?? null,
            };
        }
    } catch {
        /* network / CORS / adblock */
    }
    return null;
}

/** Fallback: ipinfo.io (no key, returns ip, city, region, country, loc). */
async function getIpFromIpInfo(): Promise<VisitorLocationPayload | null> {
    try {
        const res = await fetch('https://ipinfo.io/json', { mode: 'cors', cache: 'no-store' });
        if (!res.ok) {
            return null;
        }
        let data: Record<string, unknown>;
        try {
            data = (await res.json()) as Record<string, unknown>;
        } catch {
            return null;
        }
        const ip = data?.ip != null ? String(data.ip) : '';
        if (!ip) {
            return null;
        }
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
    try {
        const payload = await getIpFromIpApi();
        if (payload) {
            return payload;
        }
        return await getIpFromIpInfo();
    } catch {
        return null;
    }
}

/** Get current location via browser GPS + Google reverse geocode (same as profile "Use current location"). */
export async function getCurrentLocationFromBrowser(
    googlePlaceApiKey: string
): Promise<Omit<VisitorLocationPayload, 'ip' | 'timezone'> & { lat: number; lng: number } | null> {
    if (typeof navigator === 'undefined' || !navigator.geolocation) {
        return null;
    }
    const key = googlePlaceApiKey?.trim();
    if (!key) {
        return null;
    }
    return new Promise((resolve) => {
        let settled = false;
        const done = (value: Omit<VisitorLocationPayload, 'ip' | 'timezone'> & { lat: number; lng: number } | null) => {
            if (settled) {
                return;
            }
            settled = true;
            resolve(value);
        };
        navigator.geolocation.getCurrentPosition(
            (position) => {
                void (async () => {
                    try {
                        await loadGoogleMapsScript(key);
                    } catch {
                        /* Maps script failed (key, network) — still return coordinates only */
                        done({
                            country: null,
                            country_code: null,
                            region: null,
                            city: null,
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        });
                        return;
                    }
                    try {
                        const geocoder = new google.maps.Geocoder();
                        const results = await new Promise<google.maps.GeocoderResult[] | null>((res) => {
                            try {
                                geocoder.geocode(
                                    {
                                        location: {
                                            lat: position.coords.latitude,
                                            lng: position.coords.longitude,
                                        },
                                    },
                                    (r: google.maps.GeocoderResult[] | null, status: google.maps.GeocoderStatus) => {
                                        if (status === 'OK' && r?.length) {
                                            res(r);
                                        } else {
                                            res(null);
                                        }
                                    }
                                );
                            } catch {
                                res(null);
                            }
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
                            done({
                                country: country || null,
                                country_code: country_code || null,
                                region: region || null,
                                city: city || null,
                                lat: position.coords.latitude,
                                lng: position.coords.longitude,
                            });
                        } else {
                            done({
                                country: null,
                                country_code: null,
                                region: null,
                                city: null,
                                lat: position.coords.latitude,
                                lng: position.coords.longitude,
                            });
                        }
                    } catch {
                        done({
                            country: null,
                            country_code: null,
                            region: null,
                            city: null,
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        });
                    }
                })().catch(() => done(null));
            },
            () => done(null),
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    });
}

/**
 * Fetch visitor IP and current location: try browser geolocation + Google reverse geocode first,
 * then merge with IP from ip-api.com. Falls back to IP-only (ip-api) if no Google key or user denies GPS.
 */
export async function fetchVisitorLocation(googlePlaceApiKey?: string): Promise<VisitorLocationPayload | null> {
    try {
        // Always get IP (and fallback location) from browser so API sees real user IP
        const ipPayload = await getIpAndLocationFromApi();
        if (!ipPayload) {
            return null;
        }

        // Prefer GPS + Google reverse geocode when key is present (Geocoding API must be enabled on the key)
        if (googlePlaceApiKey?.trim()) {
            try {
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
            } catch {
                /* Geolocation / Maps / Geocoder disabled or failed — use IP lookup only */
            }
        }

        return ipPayload;
    } catch {
        return null;
    }
}
