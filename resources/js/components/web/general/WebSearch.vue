<script setup lang="ts">
/// <reference types="google.maps" />
import { ref, computed, watch, onMounted, onUnmounted, nextTick } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { asset } from '@/lib/utils';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';

const { route } = useRoute();
const page = usePage();
const { toast } = useSweetAlert();

interface SearchAd {
    id: number;
    slug: string;
    title: string;
    location_text: string;
    category_name?: string | null;
    image_url?: string | null;
    distance_km?: number;
}

const HEADER_SEARCH_KEY = 'headerSearchQuery';
const HEADER_SEARCH_LOCATION_LABEL = 'headerSearchLocationLabel';
const HEADER_SEARCH_DISTANCE = 'headerSearchDistance';
const HEADER_SEARCH_LAT = 'headerSearchLat';
const HEADER_SEARCH_LNG = 'headerSearchLng';
const HEADER_SEARCH_CITY = 'headerSearchCity';

const searchQuery = ref('');
const locationLabel = ref('Location');
const distanceText = ref('+0 km');
const searchLat = ref<number | null>(null);
const searchLng = ref<number | null>(null);
const searchCity = ref<string | null>(null);
const isLocationPanelOpen = ref(false);
const locationSearchInput = ref<HTMLInputElement | null>(null);
const isLocating = ref(false);
const results = ref<SearchAd[]>([]);
const showResults = ref(false);
const isLoading = ref(false);
const searchInputRef = ref<HTMLInputElement | null>(null);
const searchWrapRef = ref<HTMLDivElement | null>(null);
const searchFormRef = ref<HTMLFormElement | null>(null);
const resultsDropdownRef = ref<HTMLElement | null>(null);
const dropdownPosition = ref({ top: 0, left: 0, width: 0 });
const locationTriggerRef = ref<HTMLDivElement | null>(null);
const mobileLocationTriggerRef = ref<HTMLButtonElement | null>(null);
const locationPanelPosition = ref({ top: 0, left: 0, width: 0 });

const googlePlaceApiKey = computed(() => (page.props as { googlePlaceApiKey?: string }).googlePlaceApiKey);

function persistSelectedLocation() {
    sessionStorage.setItem(HEADER_SEARCH_LOCATION_LABEL, locationLabel.value || 'Location');
    sessionStorage.setItem(HEADER_SEARCH_DISTANCE, distanceText.value || '+0 km');
    if (searchLat.value != null) sessionStorage.setItem(HEADER_SEARCH_LAT, String(searchLat.value));
    else sessionStorage.removeItem(HEADER_SEARCH_LAT);
    if (searchLng.value != null) sessionStorage.setItem(HEADER_SEARCH_LNG, String(searchLng.value));
    else sessionStorage.removeItem(HEADER_SEARCH_LNG);
    if (searchCity.value?.trim()) sessionStorage.setItem(HEADER_SEARCH_CITY, searchCity.value.trim());
    else sessionStorage.removeItem(HEADER_SEARCH_CITY);
}

// Haversine distance in km between two points
function haversineDistanceKm(
    lat1: number,
    lng1: number,
    lat2: number,
    lng2: number
): number {
    const R = 6371; // Earth radius in km
    const dLat = ((lat2 - lat1) * Math.PI) / 180;
    const dLng = ((lng2 - lng1) * Math.PI) / 180;
    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos((lat1 * Math.PI) / 180) * Math.cos((lat2 * Math.PI) / 180) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return Math.round(R * c * 10) / 10;
}

// When on ad detail page, fill header location and show distance from user to ad
interface PageAd {
    location?: string | null;
    city?: string | null;
    latitude?: number | null;
    longitude?: number | null;
}

function updateDistanceFromAdPage() {
    const ad = (page.props as { ad?: PageAd }).ad;
    if (!ad) return;
    const adLat = ad.latitude;
    const adLng = ad.longitude;
    if (adLat == null || adLng == null) {
        distanceText.value = '+0 km';
        return;
    }
    const uLat = searchLat.value;
    const uLng = searchLng.value;
    if (uLat == null || uLng == null) {
        distanceText.value = '+0 km';
        return;
    }
    const km = haversineDistanceKm(adLat, adLng, uLat, uLng);
    distanceText.value = `${km} km`;
}

watch(
    () => (page.props as { ad?: PageAd }).ad,
    (ad) => {
        if (ad?.location) {
            locationLabel.value = ad.location;
            if (ad.city != null && ad.city !== '') {
                searchCity.value = ad.city;
            }
        }
        updateDistanceFromAdPage();
    },
    { immediate: true }
);

watch([searchLat, searchLng], () => {
    updateDistanceFromAdPage();
});

// When visitor location becomes available (IP geolocation or client fetch), use it for distance when no manual location is set
interface VisitorLocationProp {
    lat?: number | null;
    lng?: number | null;
    city?: string | null;
    region?: string | null;
    country?: string | null;
}
watch(
    () => (page.props as { visitorLocation?: VisitorLocationProp | null }).visitorLocation,
    (visitor) => {
        if (!visitor || visitor.lat == null || visitor.lng == null) return;
        if (searchLat.value != null || searchLng.value != null) return;
        searchLat.value = visitor.lat!;
        searchLng.value = visitor.lng!;
        if (visitor.city?.trim()) searchCity.value = visitor.city.trim();
        if (locationLabel.value === 'Location' && (visitor.city || visitor.region || visitor.country)) {
            const parts = [visitor.city, visitor.region, visitor.country].filter(Boolean);
            if (parts.length) locationLabel.value = parts.join(', ');
        }
    },
    { immediate: true }
);

let searchDebounce: ReturnType<typeof setTimeout> | null = null;
let autocompleteInstance: google.maps.places.Autocomplete | null = null;

let googleMapsLoadPromise: Promise<void> | null = null;
function loadGoogleMapsScript(apiKey: string): Promise<void> {
    if (!apiKey?.trim()) return Promise.reject(new Error('Google Maps API key not configured'));
    if (typeof window !== 'undefined' && (window as any).google?.maps?.places) return Promise.resolve();
    if (googleMapsLoadPromise) return googleMapsLoadPromise;
    googleMapsLoadPromise = new Promise((resolve, reject) => {
        (window as any).gm_authFailure = () => {
            googleMapsLoadPromise = null;
            reject(new Error('Google Maps API key is invalid or expired'));
        };
        (window as any).__googleMapsSearchLoaded = () => resolve();
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places&callback=__googleMapsSearchLoaded`;
        script.async = true;
        script.defer = true;
        script.onerror = () => reject(new Error('Failed to load Google Maps'));
        document.head.appendChild(script);
    });
    return googleMapsLoadPromise;
}

async function fetchResults() {
    const q = searchQuery.value.trim();
    if (!q) {
        results.value = [];
        showResults.value = false;
        return;
    }
    isLoading.value = true;
    try {
        const params = new URLSearchParams({ q });
        if (searchLat.value != null && searchLng.value != null) {
            params.set('lat', String(searchLat.value));
            params.set('lng', String(searchLng.value));
        }
        if (searchCity.value?.trim()) {
            params.set('city', searchCity.value.trim());
        }
        const path = route('search.ads');
        const pathStr = path === '#' ? '/search/ads' : path;
        const base = pathStr.startsWith('http') ? pathStr : `${window.location.origin}${pathStr.startsWith('/') ? pathStr : '/' + pathStr}`;
        const url = `${base}?${params}`;
        const res = await fetch(url, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!res.ok) {
            const text = await res.text();
            try {
                const err = JSON.parse(text);
                throw new Error(err.message || 'Search failed');
            } catch (e: any) {
                if (e?.message && e.message !== 'Search failed') throw e;
                throw new Error(`Search failed (${res.status})`);
            }
        }
        const data = await res.json();
        const ads = Array.isArray(data.ads) ? data.ads : (data.data?.ads ?? []);
        results.value = ads;
        showResults.value = true;
        // Update header distance: show nearest ad's distance when location is set.
        // Skip when on ad detail page – distance there should show user-to-current-ad (set by updateDistanceFromAdPage).
        const onAdPage = !!(page.props as { ad?: unknown }).ad;
        if (!onAdPage && searchLat.value != null && searchLng.value != null) {
            if (ads.length > 0) {
                const withDistance = ads.filter((a: SearchAd) => a.distance_km != null) as SearchAd[];
                const nearest = withDistance.length > 0
                    ? withDistance.reduce((a, b) => (a.distance_km! < b.distance_km! ? a : b))
                    : null;
                distanceText.value = nearest != null ? `${nearest.distance_km} km` : 'Near you';
            } else {
                distanceText.value = 'Near you';
            }
        }
    } catch (e: any) {
        results.value = [];
        toast(e?.message || 'Search failed. Try again.', 'error');
    } finally {
        isLoading.value = false;
    }
}

watch(searchQuery, () => {
    if (searchDebounce) clearTimeout(searchDebounce);
    searchDebounce = setTimeout(fetchResults, 300);
});

function onResultClick(ad: SearchAd) {
    // Hide dropdown immediately so list is not visible on ad page
    showResults.value = false;
    results.value = [];
    isLoading.value = false;
    // Persist ad title, location and distance for the ad page header
    sessionStorage.setItem(HEADER_SEARCH_KEY, ad.title);
    if (ad.location_text?.trim()) {
        sessionStorage.setItem(HEADER_SEARCH_LOCATION_LABEL, ad.location_text.trim());
    }
    if (ad.distance_km != null) {
        sessionStorage.setItem(HEADER_SEARCH_DISTANCE, String(ad.distance_km));
    }
    router.visit(route('ad.details', { slug: ad.slug }));
}

function handleSearchSubmit() {
    const q = searchQuery.value.trim();
    if (!q) return;
    fetchResults();
    showResults.value = true;
}

function getPlaceCity(place: google.maps.places.PlaceResult): string | null {
    if (!place.address_components) return null;
    const types = ['locality', 'administrative_area_level_2', 'administrative_area_level_1'];
    for (const t of types) {
        const c = place.address_components.find((x) => x.types.includes(t));
        if (c?.long_name) return c.long_name;
    }
    return null;
}

function setLocationFromPlace(place: google.maps.places.PlaceResult) {
    if (!place.geometry?.location) return;
    searchLat.value = place.geometry.location.lat();
    searchLng.value = place.geometry.location.lng();
    searchCity.value = getPlaceCity(place);
    locationLabel.value = place.formatted_address || place.name || 'Location set';
    distanceText.value = 'Near you';
    persistSelectedLocation();
    isLocationPanelOpen.value = false;
    // Trigger search with new location if there's a query
    if (searchQuery.value.trim()) {
        fetchResults();
    }
}

function clearLocation() {
    searchLat.value = null;
    searchLng.value = null;
    searchCity.value = null;
    locationLabel.value = 'Location';
    distanceText.value = '+0 km';
    persistSelectedLocation();
    isLocationPanelOpen.value = false;
    // Trigger search with cleared location if there's a query
    if (searchQuery.value.trim()) {
        fetchResults();
    }
}

async function useCurrentLocation() {
    if (!window.isSecureContext) {
        toast('Location needs HTTPS or localhost', 'error');
        return;
    }
    if (!navigator.geolocation) {
        toast('Geolocation is not supported', 'error');
        return;
    }
    try {
        const permissionsApi = (navigator as Navigator & { permissions?: Permissions }).permissions;
        if (permissionsApi?.query) {
            const status = await permissionsApi.query({ name: 'geolocation' as PermissionName });
            if (status.state === 'denied') {
                toast('Location blocked in browser. Allow location for this site.', 'error');
                return;
            }
        }
    } catch {
        // Ignore permission API issues and continue to geolocation call.
    }
    isLocating.value = true;
    navigator.geolocation.getCurrentPosition(
        async (position) => {
            try {
                // Always apply coordinates first, even when Google key/geocoder is unavailable.
                searchLat.value = position.coords.latitude;
                searchLng.value = position.coords.longitude;
                searchCity.value = null;
                locationLabel.value = 'My location';
                distanceText.value = 'Near you';

                // If Google key exists, try reverse geocoding for readable address.
                if (googlePlaceApiKey.value) {
                    try {
                        await loadGoogleMapsScript(googlePlaceApiKey.value);
                        const geocoder = new google.maps.Geocoder();
                        const result = await new Promise<google.maps.GeocoderResult[] | null>((resolve) => {
                            geocoder.geocode(
                                {
                                    location: {
                                        lat: position.coords.latitude,
                                        lng: position.coords.longitude,
                                    },
                                },
                                (results: google.maps.GeocoderResult[] | null, status: google.maps.GeocoderStatus) =>
                                    status === 'OK' && results?.length ? resolve(results) : resolve(null)
                            );
                        });
                        if (result?.[0]) {
                            searchCity.value = getPlaceCity(result[0] as google.maps.places.PlaceResult);
                            locationLabel.value = result[0].formatted_address || 'My location';
                        }
                    } catch {
                        // Keep fallback label; coordinates are still valid.
                    }
                }

                persistSelectedLocation();
                isLocationPanelOpen.value = false;
                toast('Location applied', 'success');
                if (searchQuery.value.trim()) {
                    fetchResults();
                }
            } catch (e: any) {
                toast('Failed to get location', 'error');
            } finally {
                isLocating.value = false;
            }
        },
        (error) => {
            if (error.code === error.PERMISSION_DENIED) {
                toast('Permission denied. Please allow location in browser.', 'error');
            } else if (error.code === error.TIMEOUT) {
                toast('Location request timed out. Try again.', 'error');
            } else if (error.code === error.POSITION_UNAVAILABLE) {
                toast('Location unavailable. Check GPS/network and retry.', 'error');
            } else {
                toast('Could not get your location. Check permissions.', 'error');
            }
            isLocating.value = false;
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 60000 }
    );
}

async function initLocationAutocomplete() {
    if (!googlePlaceApiKey.value || !locationSearchInput.value) return;
    try {
        await loadGoogleMapsScript(googlePlaceApiKey.value);
        const inputEl = locationSearchInput.value;
        if (!inputEl) return;
        autocompleteInstance = new google.maps.places.Autocomplete(inputEl, {
            types: ['establishment', 'geocode'],
            fields: ['geometry', 'formatted_address', 'name'],
        });
        autocompleteInstance.addListener('place_changed', () => {
            const place = autocompleteInstance?.getPlace();
            if (place?.geometry?.location) setLocationFromPlace(place);
        });
    } catch {
        // ignore
    }
}

function onScrollOrResize() {
    if (showResults.value) updateDropdownPosition();
    if (isLocationPanelOpen.value) updateLocationPanelPosition();
}

onMounted(() => {
    // Restore search title when landing from a list-item click (ad page)
    const savedQuery = sessionStorage.getItem(HEADER_SEARCH_KEY);
    if (savedQuery) {
        searchQuery.value = savedQuery;
        sessionStorage.removeItem(HEADER_SEARCH_KEY);
    }
    const savedLocation = sessionStorage.getItem(HEADER_SEARCH_LOCATION_LABEL);
    if (savedLocation) {
        locationLabel.value = savedLocation;
    }
    const savedDistance = sessionStorage.getItem(HEADER_SEARCH_DISTANCE);
    if (savedDistance !== null && savedDistance !== '') {
        const km = parseFloat(savedDistance);
        distanceText.value = Number.isFinite(km) ? `${km} km` : '+0 km';
    }
    const savedLat = sessionStorage.getItem(HEADER_SEARCH_LAT);
    const savedLng = sessionStorage.getItem(HEADER_SEARCH_LNG);
    if (savedLat !== null && savedLng !== null) {
        const lat = Number(savedLat);
        const lng = Number(savedLng);
        if (Number.isFinite(lat) && Number.isFinite(lng)) {
            searchLat.value = lat;
            searchLng.value = lng;
        }
    }
    const savedCity = sessionStorage.getItem(HEADER_SEARCH_CITY);
    if (savedCity && savedCity.trim()) {
        searchCity.value = savedCity.trim();
    }

    nextTick(() => {
        if (isLocationPanelOpen.value) initLocationAutocomplete();
    });
    window.addEventListener('scroll', onScrollOrResize, true);
    window.addEventListener('resize', onScrollOrResize);
    document.addEventListener('mousedown', handleDocumentMousedown);
});

watch(isLocationPanelOpen, (open) => {
    if (open) {
        updateLocationPanelPosition();
        if (googlePlaceApiKey.value) {
            nextTick(() => initLocationAutocomplete());
        }
    } else {
        autocompleteInstance = null;
    }
});

onUnmounted(() => {
    if (searchDebounce) clearTimeout(searchDebounce);
    autocompleteInstance = null;
    window.removeEventListener('scroll', onScrollOrResize, true);
    window.removeEventListener('resize', onScrollOrResize);
    document.removeEventListener('mousedown', handleDocumentMousedown);
});

function closeResults() {
    showResults.value = false;
}

function handleDocumentMousedown(e: MouseEvent) {
    if (!showResults.value) return;
    const target = e.target as Node;
    if (searchFormRef.value?.contains(target)) return;
    if (resultsDropdownRef.value?.contains(target)) return;
    if (target instanceof Element && target.closest('.pac-container')) return;
    closeResults();
}

function onSearchFocus() {
    if (searchQuery.value.trim()) showResults.value = true;
}

function updateDropdownPosition() {
    nextTick(() => {
        const el = searchWrapRef.value;
        if (el) {
            const rect = el.getBoundingClientRect();
            dropdownPosition.value = {
                top: rect.bottom + 4,
                left: rect.left,
                width: Math.max(rect.width, 280),
            };
        }
    });
}

watch(showResults, (visible) => {
    if (visible) updateDropdownPosition();
});

watch([results, isLoading], () => {
    if (showResults.value) updateDropdownPosition();
});

function updateLocationPanelPosition() {
    nextTick(() => {
        // Check mobile trigger first (visible on small screens)
        const mobileEl = mobileLocationTriggerRef.value;
        const desktopEl = locationTriggerRef.value;
        const formEl = searchFormRef.value;

        if (mobileEl && formEl && window.innerWidth < 768) {
            // Mobile: constrain dropdown within search bar bounds
            const mobileRect = mobileEl.getBoundingClientRect();
            const formRect = formEl.getBoundingClientRect();

            // Calculate available space within the form
            const maxWidth = formRect.width ; // Leave 8px padding on each side
            const dropdownWidth = Math.min(200, maxWidth); // Reduced width, max 240px

            // Calculate left position: align with icon button, but stay within form bounds
            const leftRelativeToForm = mobileRect.left - formRect.left;
            let leftPosition = formRect.left + leftRelativeToForm;

            // Ensure dropdown doesn't overflow form on the right
            const maxLeft = formRect.right - dropdownWidth - 2;
            leftPosition = Math.min(leftPosition, maxLeft);

            // Ensure dropdown doesn't overflow form on the left
            const minLeft = formRect.left + 8;
            leftPosition = Math.max(leftPosition, minLeft);

            // Position below the icon button
            locationPanelPosition.value = {
                top: mobileRect.bottom + 7,
                left: leftPosition,
                width: dropdownWidth,
            };
        } else if (desktopEl) {
            // Desktop: use location section width
            const rect = desktopEl.getBoundingClientRect();
            locationPanelPosition.value = {
                top: rect.bottom + 4,
                left: rect.left,
                width: rect.width,
            };
        }
    });
}
const getMobileThumbImage = (ad: SearchAd): string => {
    if (ad.image_url) return ad.image_url;
    return asset('assets/images/no-image-available.jpg');
};

</script>

<template>
    <div class=" w-full   flex justify-center relative">
        <!-- Click-outside overlay to close location panel -->
        <div v-if="isLocationPanelOpen" class="fixed inset-0 z-[99998]" aria-hidden="true" @click="isLocationPanelOpen = false" />
        <form ref="searchFormRef" @submit.prevent="handleSearchSubmit"
            class="relative z-[101] bg-white border border-[#D9D9D9] md:border-0  flex items-center gap-2 md:gap-0 h-12 md:h-10.5  rounded-lg md:rounded-md  md:w-full md:max-w-5xl md:overflow-visible w-full">
            <!-- Mobile: Search Input with separate rounded corners -->
            <div ref="searchWrapRef" class="flex-1 md:pl-2 md:px-1 lg:px-5 relative min-w-0">
                <input ref="searchInputRef" v-model="searchQuery" type="text" placeholder="I am looking for..."
                    autocomplete="off"
                    class="w-full h-12 md:h-full px-4 md:px-0 text-small md:text-medium xxl:text-normal text-gray-dark md:text-gray-dark focus:outline-none placeholder:text-gray-dark border-0  md:bg-transparent rounded-lg md:rounded-none "
                    @focus="onSearchFocus" />
            </div>

            <!-- Results dropdown: teleport to body so it is not clipped by header overflow -->
            <Teleport to="body">
                <Transition name="dropdown">
                    <div
                        ref="resultsDropdownRef"
                        v-show="showResults"
                        class="fixed bg-white border border-gray-200 rounded-lg shadow-lg z-[9999] max-h-[70vh]  overflow-y-auto mt-1.5 "
                        :style="{
                            top: dropdownPosition.top + 'px',
                            left: dropdownPosition.left + 'px',
                            width: dropdownPosition.width + 'px',
                        }">
                        <div v-if="isLoading" class="p-4 text-center text-gray-500 text-xsmall">Searching...</div>
                        <template v-else-if="results.length > 0">
                            <button v-for="ad in results" :key="ad.id" type="button"
                                class="w-full flex items-center gap-3 p-3 text-left hover:bg-gray-50 border-b border-gray-100 last:border-0 transition-colors"
                                @click="onResultClick(ad)">
                                <img
                                    v-if="getMobileThumbImage(ad)"
                                    :src="getMobileThumbImage(ad)"
                                    :alt="ad.title"
                                    class="h-14 w-16  rounded flex-shrink-0"
                                    loading="lazy"
                                    fetchpriority="low"
                                />
                                <div v-else
                                    class="w-12 h-12 rounded bg-gray-200 flex items-center justify-center flex-shrink-0 text-gray-400 text-xsmall">
                                    No image
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-small xxl:text-nsmall font-medium   text-gray-800 truncate">{{ ad.title }}</p>
                                    <p v-if="ad.location_text" class="text-xsmall text-gray-500 truncate">
                                        {{ ad.location_text }}
                                        <span v-if="ad.distance_km != null" class="text-gray-600">
                                            · {{ ad.distance_km }} km away
                                        </span>
                                    </p>
                                </div>
                            </button>
                        </template>
                        <div v-else class="p-8 text-center">
                            <p class="text-xsmall xxl:text-small font-medium text-gray-700 mb-1">No ads found</p>
                            <p class="text-xsmall xxl:text-small text-gray-500">Try adjusting your search or location</p>
                        </div>
                    </div>
                </Transition>
            </Teleport>

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 bg-gray-300"></div>

            <!-- Location -->
            <div ref="locationTriggerRef" class="hidden md:flex md:items-center md:gap-1 relative md:w-[160px] lg:w-[210px] pe-0.5 ">
                <button type="button" @click="isLocationPanelOpen = !isLocationPanelOpen"
                    class="flex items-center gap-2 px-2 text-gray-dark transition-colors min-w-0 flex-1">
                    <img :src="asset('web/images/Location.png')" alt="" class="flex-shrink-0 h-3.5 w-3">
                    <span class="text-small xxl:text-normal text-gray-dark truncate ">{{ locationLabel
                    }}</span>
                </button>
                <button v-if="locationLabel !== 'Location'" type="button" aria-label="Clear location (show all areas)"
                    class="flex-shrink-0 p-1   rounded hover:bg-gray-100 text-gray-dark hover:text-gray-dark transition-colors"
                    @click.stop="clearLocation">
                    <svg class="w-3 h-3 " fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <!-- Location panel: teleport to body so it appears over all content -->
                <Teleport to="body">
                    <Transition name="dropdown">
                        <div v-show="isLocationPanelOpen"
                            class="fixed bg-white border border-gray-200 rounded-lg shadow-sm z-[1000] mt-1.5 p-3 max-w-[calc(100vw-16px)] md:max-w-none"
                            :style="{
                                top: locationPanelPosition.top + 'px',
                                left: locationPanelPosition.left + 'px',
                                width: locationPanelPosition.width + 'px',
                            }"
                        >
                            <p class="text-xsmall md:text-small xxl:text-nsmall text-gray-600 mb-2">Search ads near a location</p>
                            <input ref="locationSearchInput" type="text" placeholder="Enter city or address..."
                                class="w-full px-3 py-2 border border-gray-200 rounded text-xsmall md:text-small xxl:text-nsmall mb-2 focus:outline-none focus:ring-1 focus:ring-blue-500" />
                            <button type="button"
                                class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xsmall md:text-small xxl:text-nsmall text-gray-700 bg-gray-100 hover:bg-gray-200 rounded transition-colors disabled:opacity-50"
                                :disabled="isLocating" @click="useCurrentLocation">
                                <span v-if="isLocating">Getting location...</span>
                                <span v-else>Use my location</span>
                            </button>
                            <button v-if="locationLabel !== 'Location'" type="button"
                                class="w-full mt-2 flex items-center justify-center gap-2 px-3 py-2 text-xsmall md:text-small text-gray-600 hover:text-gray-800 border border-gray-200 hover:bg-gray-50 rounded transition-colors"
                                @click="clearLocation">
                                Show all areas
                            </button>
                        </div>
                    </Transition>
                </Teleport>
            </div>

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 bg-gray-300"></div>

            <!-- Distance -->
            <div class="hidden md:flex items-center justify-center px-4  text-xsmall xxl:text-normal text-gray-dark md:w-[90px] lg:w-[110px] ">
                {{ distanceText }}
            </div>

            <!-- Divider -->
            <div class="hidden md:block w-px h-8 mx-2 bg-gray-300"></div>

            <!-- Mobile Location Icon Button -->
            <button  ref="mobileLocationTriggerRef" type="button" @click="isLocationPanelOpen = !isLocationPanelOpen"
                class=" hidden flex items-center justify-center h-8 w-8  flex-shrink-0 text-gray-400 hover:text-gray-600 transition-colors">
                <img :src="asset('web/images/Location.png')" alt="Location" class="h-3.5 w-3" />
            </button>

            <!-- Search Button -->
            <button type="submit"
                class=" flex items-center justify-center gap-1 h-10 w-10.5 mr-1 md:-mr-0 xl:-mr-0.5 md:h-auto md:w-auto px-4 md:px-3 lg:px-6 py-3 md:py-2 lg:py-2 text-large bgc-search-btn  transition-all rounded-xl md:rounded-md flex-shrink-0 shadow-sm md:shadow-none">
                <svg class="h-6.5 w-6.5 text-white flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M16 10a6 6 0 11-12 0 6 6 0 0112 0z" />
                </svg>
                <span class="hidden md:inline text-nsmall lg:text-nlarge  text-white">Search</span>
            </button>
        </form>
    </div>
</template>

<style scoped>
.dropdown-enter-active,
.dropdown-leave-active {
    transition: opacity 0.15s ease, transform 0.15s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}
</style>

<!-- Google Places appends .pac-container to document.body. Replace default heavy shadow with shadow-sm–level depth. -->
<style>
.pac-container {
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
    -webkit-box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
    -moz-box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
    background-color: #fff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 0.375rem !important;
}
.pac-item {
    background-color: #fff !important;
}
.pac-item:hover,
.pac-item-selected {
    background-color: #f9fafb !important;
}
</style>
