<script setup lang="ts">
/// <reference types="google.maps" />
import { ref, watch, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';
import { useSweetAlert } from '@/composables/useSweetAlert';
import { useRoute } from '@/composables/useRoute';
import axios from 'axios';
import CustomSelect from '@/components/web/general/CustomSelect.vue';

const { route } = useRoute();
const { toast } = useSweetAlert();

interface Country {
    id: number;
    name: string;
    iso_code: string;
    slug: string;
}

interface State {
    id: number;
    name: string;
    iso_code: string;
    slug: string;
}

interface Props {
    address?: {
        street?: string;
        postcode?: string;
        city?: string;
        website?: string;
        country_id?: number;
        state_id?: number;
        phone_number?: string;
        latitude?: number | null;
        longitude?: number | null;
    };
    countries?: Country[];
    defaultCountryId?: number;
    googlePlaceApiKey?: string;
}

const props = withDefaults(defineProps<Props>(), {
    address: () => ({}),
    countries: () => [],
    defaultCountryId: undefined,
    googlePlaceApiKey: undefined,
});

const street = ref(props.address?.street || '');
const postcode = ref(props.address?.postcode || '');
const city = ref(props.address?.city || '');
const website = ref(props.address?.website || '');
const toId = (v: unknown): number | null => {
    if (v == null) return null;
    const n = Number(v);
    return Number.isNaN(n) ? null : n;
};
const countryId = ref<number | null>(toId(props.address?.country_id ?? props.defaultCountryId));
const stateId = ref<number | null>(toId(props.address?.state_id));
const phoneNumber = ref(props.address?.phone_number || '');
const latitude = ref<number | null>(
    props.address?.latitude != null ? Number(props.address.latitude) : null
);
const longitude = ref<number | null>(
    props.address?.longitude != null ? Number(props.address.longitude) : null
);
const states = ref<State[]>([]);
const isLoadingStates = ref(false);
const isSaving = ref(false);
const addressSearchInput = ref<HTMLInputElement | null>(null);
const isLocating = ref(false);
const isFillingFromApi = ref(false); // Prevents country watch from resetting state during API fill
let autocompleteInstance: google.maps.places.Autocomplete | null = null;

// Load Google Maps script once (shared promise)
let googleMapsLoadPromise: Promise<void> | null = null;

function loadGoogleMapsScript(apiKey: string): Promise<void> {
    if (!apiKey || apiKey.trim() === '') {
        return Promise.reject(new Error('Google Maps API key is not configured'));
    }
    if (typeof window !== 'undefined' && (window as any).google?.maps?.places) {
        return Promise.resolve();
    }
    if (googleMapsLoadPromise) return googleMapsLoadPromise;
    googleMapsLoadPromise = new Promise((resolve, reject) => {
        // Handle Google Maps auth failure (InvalidKeyMapError, etc.)
        (window as any).gm_authFailure = () => {
            googleMapsLoadPromise = null;
            reject(new Error('Google Maps API key is invalid or expired. Check your GOOGLE_PLACE_API_KEY in .env'));
        };
        (window as any).__googleMapsLoaded = () => resolve();
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places&callback=__googleMapsLoaded`;
        script.async = true;
        script.defer = true;
        script.onerror = () => reject(new Error('Failed to load Google Maps'));
        document.head.appendChild(script);
    });
    return googleMapsLoadPromise;
}

// Get address component by type from Google place
function getComponent(
    components: google.maps.GeocoderAddressComponent[],
    type: string,
    useShort = false
): string {
    const c = components.find((x) => x.types.includes(type));
    return c ? (useShort ? c.short_name : c.long_name) : '';
}

// Try multiple component types (Google uses different types by region)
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

// Extract postcode (postal_code, postal_code_prefix, postal_code_prefix+_suffix)
function getPostcode(components: google.maps.GeocoderAddressComponent[]): string {
    const code = getComponent(components, 'postal_code');
    if (code) return code;
    const prefix = getComponent(components, 'postal_code_prefix');
    const suffix = getComponent(components, 'postal_code_suffix');
    return [prefix, suffix].filter(Boolean).join(' ').trim();
}

// Extract state/province (administrative_area_level_1 or level_2 in some regions)
function getStateComponent(components: google.maps.GeocoderAddressComponent[]): { name: string; short: string } {
    const name = getComponentMulti(components, ['administrative_area_level_1', 'administrative_area_level_2']);
    const short = getComponentMulti(components, ['administrative_area_level_1', 'administrative_area_level_2'], true);
    return { name, short };
}

// When postcode is missing from place result, hit Geocoder API to fetch it
async function fetchPostcodeFromCoordinates(lat: number, lng: number, address?: string): Promise<string> {
    if (!props.googlePlaceApiKey) return '';
    try {
        await loadGoogleMapsScript(props.googlePlaceApiKey);
        const geocoder = new google.maps.Geocoder();

        // Try reverse geocode (lat/lng) first
        const reverseResults = await new Promise<google.maps.GeocoderResult[] | null>((resolve) => {
            geocoder.geocode(
                { location: { lat, lng } },
                (r: google.maps.GeocoderResult[] | null, s: google.maps.GeocoderStatus) =>
                    s === 'OK' && r?.length ? resolve(r) : resolve(null)
            );
        });
        if (reverseResults) {
            for (const r of reverseResults) {
                const code = getPostcode(r.address_components || []);
                if (code) return code;
            }
        }

        // Fallback: forward geocode by address string (sometimes returns postcode)
        if (address?.trim()) {
            const forwardResults = await new Promise<google.maps.GeocoderResult[] | null>((resolve) => {
                geocoder.geocode(
                    { address: address.trim() },
                    (r: google.maps.GeocoderResult[] | null, s: google.maps.GeocoderStatus) =>
                        s === 'OK' && r?.length ? resolve(r) : resolve(null)
                );
            });
            if (forwardResults) {
                for (const r of forwardResults) {
                    const code = getPostcode(r.address_components || []);
                    if (code) return code;
                }
            }
        }
    } catch {
        /* ignore */
    }
    return '';
}

// Fill form from Google Place result (Autocomplete place details)
async function fillFromPlace(place: google.maps.places.PlaceResult) {
    if (!place.address_components) return;
    isFillingFromApi.value = true;
    try {
        const ac = place.address_components;

        const streetNumber = getComponent(ac, 'street_number');
        const route = getComponent(ac, 'route');
        const fullAddress =
            place.formatted_address ||
            [streetNumber, route].filter(Boolean).join(' ') ||
            place.name ||
            street.value;

        street.value = fullAddress;

        // Capture coordinates from place geometry if available
        if (place.geometry?.location) {
            latitude.value = place.geometry.location.lat();
            longitude.value = place.geometry.location.lng();
        }

        city.value = getComponentMulti(ac, ['locality', 'administrative_area_level_3', 'administrative_area_level_2', 'sublocality_level_1', 'sublocality']);
        postcode.value = getPostcode(ac);

        // If postcode missing (e.g. Pakistan), hit Geocoder API with coordinates and address
        if (!postcode.value && place.geometry?.location) {
            const pc = await fetchPostcodeFromCoordinates(
                place.geometry.location.lat(),
                place.geometry.location.lng(),
                place.formatted_address || street.value
            );
            if (pc) postcode.value = pc;
        }

        const countryShort = getComponent(ac, 'country', true);
        const countryLong = getComponent(ac, 'country');
        const matchedCountry = props.countries?.find(
            (c) =>
                c.iso_code?.toUpperCase() === countryShort?.toUpperCase() ||
                c.name?.toLowerCase() === countryLong?.toLowerCase()
        );
        if (matchedCountry) {
            countryId.value = matchedCountry.id;
            await loadStates(matchedCountry.id);
            const { name: stateName, short: stateShort } = getStateComponent(ac);
            const matchedState = states.value.find(
                (s) =>
                    (stateName && s.name?.toLowerCase() === stateName.toLowerCase()) ||
                    (stateShort && s.iso_code?.toUpperCase() === stateShort.toUpperCase()) ||
                    (stateName && s.name?.toLowerCase().includes(stateName.toLowerCase())) ||
                    (stateName && stateName.toLowerCase().includes(s.name?.toLowerCase() ?? ''))
            );
            stateId.value = matchedState?.id ?? null;
        } else {
            countryId.value = null;
            stateId.value = null;
        }
    } finally {
        isFillingFromApi.value = false;
    }
}

// Fill form from Geocoder result (reverse geocode or manual verification)
async function fillFromGeocoderResult(result: google.maps.GeocoderResult) {
    isFillingFromApi.value = true;
    try {
        const ac = result.address_components || [];

        const streetNumber = getComponent(ac, 'street_number');
        const route = getComponent(ac, 'route');
        const fullAddress =
            result.formatted_address ||
            [streetNumber, route].filter(Boolean).join(' ') ||
            street.value;
        street.value = fullAddress;

        city.value = getComponentMulti(ac, ['locality', 'administrative_area_level_3', 'administrative_area_level_2', 'sublocality_level_1', 'sublocality']) || city.value;
        postcode.value = getPostcode(ac) || postcode.value;

        // If postcode missing, hit Geocoder API with coordinates and address
        if (!postcode.value && result.geometry?.location) {
            const loc = result.geometry.location;
            const pc = await fetchPostcodeFromCoordinates(loc.lat(), loc.lng(), result.formatted_address || street.value);
            if (pc) postcode.value = pc;
        }

        const countryShort = getComponent(ac, 'country', true);
        const countryLong = getComponent(ac, 'country');
        const matchedCountry = props.countries?.find(
            (c) =>
                c.iso_code?.toUpperCase() === countryShort?.toUpperCase() ||
                c.name?.toLowerCase() === countryLong?.toLowerCase()
        );
        if (matchedCountry) {
            countryId.value = matchedCountry.id;
            await loadStates(matchedCountry.id);
            const { name: stateName, short: stateShort } = getStateComponent(ac);
            const matchedState = states.value.find(
                (s) =>
                    (stateName && s.name?.toLowerCase() === stateName.toLowerCase()) ||
                    (stateShort && s.iso_code?.toUpperCase() === stateShort.toUpperCase()) ||
                    (stateName && s.name?.toLowerCase().includes(stateName.toLowerCase())) ||
                    (stateName && stateName.toLowerCase().includes(s.name?.toLowerCase() ?? ''))
            );
            stateId.value = matchedState?.id ?? null;
        } else {
            countryId.value = null;
            stateId.value = null;
        }

        // If geometry is available, capture coordinates
        if (result.geometry?.location) {
            latitude.value = result.geometry.location.lat();
            longitude.value = result.geometry.location.lng();
        }
    } finally {
        isFillingFromApi.value = false;
    }
}

// Define loadStates function first before it's used in watch
const loadStates = async (countryIdValue: number) => {
    isLoadingStates.value = true;
    try {
        const response = await axios.get(route('my-account.settings.states'), {
            params: { country_id: countryIdValue },
        });
        states.value = response.data.states || [];
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || 'Failed to load states';
        toast(errorMessage, 'error');
        states.value = [];
    } finally {
        isLoadingStates.value = false;
    }
};

// Watch for prop changes (sync from server after save/reload)
watch(() => props.address, (newAddress) => {
    if (newAddress) {
        street.value = newAddress.street || '';
        postcode.value = newAddress.postcode || '';
        city.value = newAddress.city || '';
        website.value = newAddress.website || '';
        countryId.value = toId(newAddress.country_id ?? props.defaultCountryId);
        stateId.value = toId(newAddress.state_id);
        phoneNumber.value = newAddress.phone_number || '';
        latitude.value = newAddress.latitude != null ? Number(newAddress.latitude) : null;
        longitude.value = newAddress.longitude != null ? Number(newAddress.longitude) : null;
    }
}, { immediate: true, deep: true });

// Load states when country changes (don't reset state when filling from API or if state is valid)
watch(countryId, async (newCountryId, oldCountryId) => {
    if (newCountryId) {
        const currentStateId = stateId.value;
        await loadStates(newCountryId);
        // Only reset state if: not filling from API AND (country actually changed OR current state is not in new states)
        if (!isFillingFromApi.value && newCountryId !== oldCountryId) {
            const isStateValid = currentStateId && states.value.some(s => Number(s.id) === Number(currentStateId));
            if (!isStateValid) {
                stateId.value = null;
            }
        }
    } else {
        states.value = [];
        if (!isFillingFromApi.value) stateId.value = null;
    }
}, { immediate: true });

// Load states on mount if country is already selected; init Google Places when key is present
onMounted(async () => {
    if (countryId.value) {
        await loadStates(countryId.value);
    }
    if (props.googlePlaceApiKey) {
        await nextTick();
        initGooglePlaces();
    }
});

onUnmounted(() => {
    autocompleteInstance = null;
});

// Options for CustomSelect (expects { id, name }) - ensure numeric ids
const countryOptions = computed(() =>
    (props.countries || []).map((c) => ({ id: Number(c.id), name: c.name }))
);
const stateOptions = computed(() =>
    states.value.map((s) => ({ id: Number(s.id), name: s.name }))
);

// Use browser geolocation + reverse geocode to fill form
const useCurrentLocation = () => {
    if (!props.googlePlaceApiKey) {
        toast('Location search is not configured', 'error');
        return;
    }
    if (!navigator.geolocation) {
        toast('Geolocation is not supported by your browser', 'error');
        return;
    }
    isLocating.value = true;
    navigator.geolocation.getCurrentPosition(
        async (position) => {
            try {
                // Save raw coordinates from browser geolocation
                latitude.value = position.coords.latitude;
                longitude.value = position.coords.longitude;

                await loadGoogleMapsScript(props.googlePlaceApiKey!);
                const geocoder = new google.maps.Geocoder();
                const result = await new Promise<google.maps.GeocoderResult[] | null>((resolve) => {
                    geocoder.geocode(
                        {
                            location: {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude,
                            },
                        },
                        (results: google.maps.GeocoderResult[] | null, status: google.maps.GeocoderStatus) => {
                            if (status === 'OK' && results?.length) resolve(results);
                            else resolve(null);
                        }
                    );
                });
                if (result?.[0]) {
                    await fillFromGeocoderResult(result[0]);
                    toast('Location applied', 'success');
                } else {
                    toast('Could not resolve address for this location', 'error');
                }
            } catch (e: any) {
                const msg = e?.message?.includes('invalid') || e?.message?.includes('API key')
                    ? 'Google Maps API key is invalid. Please configure GOOGLE_PLACE_API_KEY in .env'
                    : 'Failed to get address from location';
                toast(msg, 'error');
            } finally {
                isLocating.value = false;
            }
        },
        () => {
            toast('Could not get your location. Check permissions.', 'error');
            isLocating.value = false;
        }
    );
};

// Initialize Google Places Autocomplete when script is loaded
async function initGooglePlaces() {
    if (!props.googlePlaceApiKey) return;
    const input = addressSearchInput.value;
    if (!input) {
        // Input may not be in DOM yet (e.g. tab just switched); retry after short delay
        await new Promise((r) => setTimeout(r, 100));
        if (!addressSearchInput.value) {
            toast('Address search is not ready. Please try again.', 'error');
            return;
        }
    }
    try {
        await loadGoogleMapsScript(props.googlePlaceApiKey);
        const inputEl = addressSearchInput.value;
        if (!inputEl) return;
        autocompleteInstance = new google.maps.places.Autocomplete(inputEl, {
            types: ['address'],
            fields: ['address_components', 'place_id', 'name', 'geometry', 'formatted_address'],
        });
        autocompleteInstance.addListener('place_changed', async () => {
            const place = autocompleteInstance?.getPlace();
            const placeId = place?.place_id;
            if (!placeId) return;

            // Capture coordinates from selected place if available
            if (place?.geometry?.location) {
                latitude.value = place.geometry.location.lat();
                longitude.value = place.geometry.location.lng();
            }
            const service = new google.maps.places.PlacesService(document.createElement('div'));
            await new Promise<void>((resolve) => {
                service.getDetails(
                    { placeId, fields: ['address_components', 'name', 'formatted_address', 'geometry'] },
                    async (detail: google.maps.places.PlaceResult | null, status: google.maps.places.PlacesServiceStatus) => {
                        if (status === 'OK' && detail?.address_components?.length) {
                            await fillFromPlace(detail);
                            resolve();
                        } else if (place?.geometry?.location && props.googlePlaceApiKey) {
                            // Fallback: reverse geocode for complete address_components (postcode, state)
                            try {
                                const geocoder = new google.maps.Geocoder();
                                const loc = place.geometry!.location!;
                                const results = await new Promise<google.maps.GeocoderResult[] | null>((res) => {
                                    geocoder.geocode(
                                        { location: { lat: loc.lat(), lng: loc.lng() } },
                                        (r: google.maps.GeocoderResult[] | null, s: google.maps.GeocoderStatus) =>
                                            (s === 'OK' && r?.length ? res(r) : res(null))
                                    );
                                });
                                if (results?.[0]) {
                                    await fillFromGeocoderResult(results[0]);
                                }
                            } catch {
                                // Keep place data we have
                            }
                            resolve();
                        } else {
                            resolve();
                        }
                    }
                );
            });
        });
    } catch (e: any) {
        const msg = e?.message?.includes('invalid') || e?.message?.includes('API key')
            ? 'Google Maps API key is invalid. Please configure GOOGLE_PLACE_API_KEY in .env'
            : e?.message || 'Failed to load address search';
        toast(msg, 'error');
    }
}

const saveAddress = async () => {
    if (isSaving.value) return;

    isSaving.value = true;

    try {
        // Only verify with Google when we already have coordinates (data came from API).
        // Manual entry: save as-is, lat/lng stay null.
        if (props.googlePlaceApiKey && latitude.value != null && longitude.value != null && (street.value || city.value || postcode.value)) {
            try {
                await loadGoogleMapsScript(props.googlePlaceApiKey);
                const geocoder = new google.maps.Geocoder();
                const query = [street.value, postcode.value, city.value]
                    .filter((v) => v && v.toString().trim().length > 0)
                    .join(', ');

                if (query.trim().length > 0) {
                    const result = await new Promise<google.maps.GeocoderResult[] | null>((resolve) => {
                        geocoder.geocode(
                            { address: query },
                            (results: google.maps.GeocoderResult[] | null, status: google.maps.GeocoderStatus) => {
                                if (status === 'OK' && results?.length) resolve(results);
                                else resolve(null);
                            }
                        );
                    });

                    if (result?.[0]) {
                        await fillFromGeocoderResult(result[0]);
                    }
                }
            } catch (e) {
                // If Google verification fails, keep current form data
            }
        }

        const response = await axios.post(route('my-account.settings.address'), {
            street: street.value,
            postcode: postcode.value,
            city: city.value,
            website: website.value,
            country_id: countryId.value != null ? toId(countryId.value) : null,
            state_id: stateId.value != null ? toId(stateId.value) : null,
            phone_number: phoneNumber.value,
            latitude: latitude.value,
            longitude: longitude.value,
        }, {
            headers: {
                'Accept': 'application/json',
            },
        });

        toast('Address saved successfully', 'success');

        // Reload page to get updated data and refresh profile completion banner
        router.reload({ only: ['address', 'profileCompletion'] });
    } catch (error: any) {
        const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Failed to save address';
        toast(errorMessage, 'error');
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>
    <div class="max-w-3xl pb-16 md:pb-0">
        <form class="space-y-3" @submit.prevent="saveAddress">
            <!-- Street -->
            <div>
                <div class="flex items-center justify-between mb-1 ">
                    <label for="street" class="block text-nsmall font-medium text-black-light ">Street</label>
                    <button type="button" @click="useCurrentLocation" :disabled="!googlePlaceApiKey || isLocating"
                        class="text-small text-gray-lighter hover:text-black-light flex items-center gap-1.5 disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ isLocating ? 'Locating...' : 'Use current location' }}
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.5 7H12.0556M12.0556 7C12.0556 8.34093 11.5233 9.62659 10.5751 10.5748C9.62693 11.5229 8.34093 12.0556 7 12.0556M12.0556 7C12.0556 5.65907 11.5233 4.37272 10.5751 3.42454C9.62693 2.47637 8.34093 1.94437 7 1.94437M7 0.5V1.94437M7 1.94437C5.65916 1.94437 4.37324 2.47633 3.42513 3.42444C2.47701 4.37256 1.94437 5.65848 1.94437 6.99932C1.94437 8.34015 2.47701 9.62607 3.42513 10.5742C4.37324 11.5223 5.65916 12.0556 7 12.0556M0.5 7H1.94437M7 13.5V12.0556"
                                stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                            <path
                                d="M6.99811 9.8888C7.76425 9.8888 8.49901 9.58445 9.04076 9.04271C9.5825 8.50097 9.88685 7.76621 9.88685 7.00007C9.88685 6.23392 9.5825 5.49916 9.04076 4.95742C8.49901 4.41568 7.76425 4.11133 6.99811 4.11133C6.23197 4.11133 5.49721 4.41568 4.95547 4.95742C4.41372 5.49916 4.10938 6.23392 4.10938 7.00007C4.10938 7.76621 4.41372 8.50097 4.95547 9.04271C5.49721 9.58445 6.23197 9.8888 6.99811 9.8888Z"
                                stroke="#8596A6" stroke-miterlimit="10" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
                <div class="relative">
                    <input id="street" v-model="street" type="text" ref="addressSearchInput" autocomplete="off"
                        placeholder="Search address (postcode & city auto-fill)"
                        class="w-full indent-2 py-1.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
                <p v-if="googlePlaceApiKey" class="mt-1 text-xs text-gray-lighter">
                    Search or use current location to auto-fill postcode, city and coordinates.
                </p>
                <p v-if="latitude != null && longitude != null" class="mt-1 text-xs text-gray-lighter">
                    Coordinates: {{ latitude?.toFixed(5) }}, {{ longitude?.toFixed(5) }} (saved with address)
                </p>
            </div>

            <!-- Postcode and City (auto-filled from Google API or enter manually) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="postcode" class="block text-nsmall font-medium text-black-light mb-1">Postcode</label>
                    <input id="postcode" v-model="postcode" type="text" placeholder="Auto-filled or enter manually"
                        class="w-full indent-2 py-1.5 border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
                <div>
                    <label for="city" class="block text-nsmall font-medium text-black-light mb-1">City</label>
                    <input id="city" v-model="city" type="text" placeholder="Auto-filled or enter manually"
                        class="w-full indent-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
                </div>
            </div>

            <!-- Country and State (using CustomSelect) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="country" class="block text-sm text-black-dark mb-1">Country</label>
                    <CustomSelect
                        v-model="countryId"
                        :options="countryOptions"
                        placeholder="Please select"
                        orange-focus
                    />
                </div>
                <div>
                    <label for="state" class="block text-sm text-black-dark mb-1">State</label>
                    <CustomSelect
                        v-model="stateId"
                        :options="stateOptions"
                        placeholder="Please select"
                        :disabled="!countryId || isLoadingStates"
                        orange-focus
                    />
                </div>
            </div>

            <!-- Website -->
            <div>
                <label for="website" class="block text-nsmall font-medium text-black-light mb-1">Website</label>
                <input id="website" v-model="website" type="url"
                    class="w-full indent-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent" />
            </div>

            <!-- Contact Number -->
            <div>
                <label for="phone_number" class="block text-nsmall font-medium text-black-light mb-1">Contact
                    Number</label>
                <input id="phone_number" v-model="phoneNumber" type="tel"
                    class="w-full indent-2 py-1.5  border border-gray-normal text-black-light text-small rounded-md focus:outline-none focus:ring-1 focus:ring-orange focus:border-transparent"
                    placeholder="Enter your contact number" />
            </div>

            <!-- Save Button -->
            <div class="pt-4">
                <button type="submit" :disabled="isSaving"
                    class="px-6 py-2 text-gray-light text-small rounded-lg border border-gray-normal font-medium hover:border-gray-400 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    {{ isSaving ? 'Saving...' : 'Save Changes' }}
                </button>
            </div>
        </form>
    </div>
</template>
