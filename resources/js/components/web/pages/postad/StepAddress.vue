<script setup lang="ts">
/// <reference types="google.maps" />
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue';
import { useSweetAlert } from '@/composables/useSweetAlert';

interface AddressData {
    address: string;
    city: string;
    postalCode: string;
}

interface Props {
    modelValue: AddressData;
    isCompleted?: boolean;
    googlePlaceApiKey?: string;
}

const props = withDefaults(defineProps<Props>(), {
    isCompleted: false,
    googlePlaceApiKey: undefined,
});

const emit = defineEmits<{
    'update:modelValue': [value: AddressData];
}>();

const { toast } = useSweetAlert();

const addressSearchInput = ref<HTMLInputElement | null>(null);
const isLocating = ref(false);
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

function getPostcode(components: google.maps.GeocoderAddressComponent[]): string {
    const code = getComponent(components, 'postal_code');
    if (code) return code;
    const prefix = getComponent(components, 'postal_code_prefix');
    const suffix = getComponent(components, 'postal_code_suffix');
    return [prefix, suffix].filter(Boolean).join(' ').trim();
}

async function fetchPostcodeFromCoordinates(lat: number, lng: number, address?: string): Promise<string> {
    if (!props.googlePlaceApiKey) return '';
    try {
        await loadGoogleMapsScript(props.googlePlaceApiKey);
        const geocoder = new google.maps.Geocoder();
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

function emitAddress(data: { address: string; city: string; postalCode: string }) {
    emit('update:modelValue', {
        ...props.modelValue,
        address: data.address,
        city: data.city,
        postalCode: data.postalCode,
    });
}

async function fillFromPlace(place: google.maps.places.PlaceResult) {
    if (!place.address_components) return;
    const ac = place.address_components;
    const streetNumber = getComponent(ac, 'street_number');
    const route = getComponent(ac, 'route');
    const fullAddress =
        place.formatted_address ||
        [streetNumber, route].filter(Boolean).join(' ') ||
        place.name ||
        props.modelValue.address;
    let city = getComponentMulti(ac, ['locality', 'administrative_area_level_3', 'administrative_area_level_2', 'sublocality_level_1', 'sublocality']);
    let postcode = getPostcode(ac);
    if (!postcode && place.geometry?.location) {
        const pc = await fetchPostcodeFromCoordinates(
            place.geometry.location.lat(),
            place.geometry.location.lng(),
            place.formatted_address || fullAddress
        );
        if (pc) postcode = pc;
    }
    emitAddress({ address: fullAddress, city, postalCode: postcode });
}

async function fillFromGeocoderResult(result: google.maps.GeocoderResult) {
    const ac = result.address_components || [];
    const streetNumber = getComponent(ac, 'street_number');
    const route = getComponent(ac, 'route');
    const fullAddress =
        result.formatted_address ||
        [streetNumber, route].filter(Boolean).join(' ') ||
        props.modelValue.address;
    let city = getComponentMulti(ac, ['locality', 'administrative_area_level_3', 'administrative_area_level_2', 'sublocality_level_1', 'sublocality']) || props.modelValue.city;
    let postcode = getPostcode(ac) || props.modelValue.postalCode;
    if (!postcode && result.geometry?.location) {
        const loc = result.geometry.location;
        const pc = await fetchPostcodeFromCoordinates(loc.lat(), loc.lng(), result.formatted_address || fullAddress);
        if (pc) postcode = pc;
    }
    emitAddress({ address: fullAddress, city, postalCode: postcode });
}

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

async function initGooglePlaces() {
    if (!props.googlePlaceApiKey) return;
    const input = addressSearchInput.value;
    if (!input) {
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
            const service = new google.maps.places.PlacesService(document.createElement('div'));
            await new Promise<void>((resolve) => {
                service.getDetails(
                    { placeId, fields: ['address_components', 'name', 'formatted_address', 'geometry'] },
                    async (detail: google.maps.places.PlaceResult | null, status: google.maps.places.PlacesServiceStatus) => {
                        if (status === 'OK' && detail?.address_components?.length) {
                            await fillFromPlace(detail);
                            resolve();
                        } else if (place?.geometry?.location && props.googlePlaceApiKey) {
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
                                /* keep place data we have */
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

// Helper to update individual fields (manual entry)
const updateField = (field: keyof AddressData, value: string) => {
    emit('update:modelValue', {
        ...props.modelValue,
        [field]: value,
    });
};

const localData = computed({
    get: () => props.modelValue,
    set: (val) => emit('update:modelValue', val),
});

onMounted(async () => {
    if (props.googlePlaceApiKey) {
        await nextTick();
        initGooglePlaces();
    }
});

onUnmounted(() => {
    autocompleteInstance = null;
});
</script>

<template>
    <div class="space-y-3">
        <div class="flex items-center gap-2">
            <h2 class="text-nlarge font-medium text-black-light">Address</h2>
            <svg v-if="isCompleted" class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
        </div>
        <div class="space-y-3">
            <div>
                <label class="block text-small text-gray-dark">Postal address</label>
                <div class="relative mt-1">
                    <input
                        :value="localData.address"
                        @input="updateField('address', ($event.target as HTMLInputElement).value)"
                        type="text"
                        ref="addressSearchInput"
                        autocomplete="off"
                        placeholder="Search address (postcode & city auto-fill)"
                        class="w-full rounded-sm border border-gray-300 px-4 py-1 pr-32 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200"
                    />
                    <button
                        type="button"
                        @click="useCurrentLocation"
                        :disabled="!googlePlaceApiKey || isLocating"
                        class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1.5 text-xs text-gray-500 hover:text-black-dark disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ isLocating ? 'Locating...' : 'Use current location' }}
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.5 7H12.0556M12.0556 7C12.0556 8.34093 11.5233 9.62659 10.5751 10.5748C9.62693 11.5229 8.34093 12.0556 7 12.0556M12.0556 7C12.0556 5.65907 11.5233 4.37272 10.5751 3.42454C9.62693 2.47637 8.34093 1.94437 7 1.94437M7 0.5V1.94437M7 1.94437C5.65916 1.94437 4.37324 2.47633 3.42513 3.42444C2.47701 4.37256 1.94437 5.65848 1.94437 6.99932C1.94437 8.34015 2.47701 9.62607 3.42513 10.5742C4.37324 11.5223 5.65916 12.0556 7 12.0556M0.5 7H1.94437M7 13.5V12.0556"
                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                            />
                            <path
                                d="M6.99811 9.8888C7.76425 9.8888 8.49901 9.58445 9.04076 9.04271C9.5825 8.50097 9.88685 7.76621 9.88685 7.00007C9.88685 6.23392 9.5825 5.49916 9.04076 4.95742C8.49901 4.41568 7.76425 4.11133 6.99811 4.11133C6.23197 4.11133 5.49721 4.41568 4.95547 4.95742C4.41372 5.49916 4.10938 6.23392 4.10938 7.00007C4.10938 7.76621 4.41372 8.50097 4.95547 9.04271C5.49721 9.58445 6.23197 9.8888 6.99811 9.8888Z"
                                stroke="currentColor" stroke-miterlimit="10" stroke-linecap="round"
                            />
                        </svg>
                    </button>
                </div>
                <p v-if="googlePlaceApiKey" class="mt-1 text-xs text-gray-500">
                    Search or use current location to auto-fill postcode and city.
                </p>
            </div>
            <div>
                <label class="block text-small text-gray-dark">City</label>
                <input
                    :value="localData.city"
                    @input="updateField('city', ($event.target as HTMLInputElement).value)"
                    type="text"
                    placeholder="Auto-filled or enter manually"
                    class="mt-1 w-full rounded-sm border border-gray-300 px-4 py-1 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200"
                />
            </div>
            <div>
                <label class="block text-small text-gray-dark">Postal Code</label>
                <input
                    :value="localData.postalCode"
                    @input="updateField('postalCode', ($event.target as HTMLInputElement).value)"
                    type="text"
                    placeholder="Auto-filled or enter manually"
                    class="mt-1 w-full rounded-sm border border-gray-300 px-4 py-1 text-black-dark focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-200"
                />
            </div>
            <p class="mt-2 text-small text-gray-dark">
                Please ensure the city is correct. You cannot change it later, even with a Premium Feature.
            </p>
        </div>
    </div>
</template>
