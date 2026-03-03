<script setup lang="ts">
import WebLayout from '@/layouts/WebLayout.vue';
import { ref, computed, watch, onMounted } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';
import { useRoute } from '@/composables/useRoute';
import { useSweetAlert } from '@/composables/useSweetAlert';
import PreviousStepsSummary from '@/components/web/pages/postad/PreviousStepsSummary.vue';
import StepTitle from '@/components/web/pages/postad/StepTitle.vue';
import StepCategory from '@/components/web/pages/postad/StepCategory.vue';
import StepDescription from '@/components/web/pages/postad/StepDescription.vue';
import StepImages from '@/components/web/pages/postad/StepImages.vue';
import StepDetails from '@/components/web/pages/postad/StepDetails.vue';
import StepAddress from '@/components/web/pages/postad/StepAddress.vue';
import StepReview from '@/components/web/pages/postad/StepReview.vue';
import StepNavigation from '@/components/web/pages/postad/StepNavigation.vue';
import PostAdMobileHeader from '@/components/web/pages/postad/PostAdMobileHeader.vue';
import PostAdProgressBar from '@/components/web/pages/postad/PostAdProgressBar.vue';
import AdPreview from '@/components/web/pages/postad/AdPreview.vue';
import { useDeviceDetection } from '@/composables/useDeviceDetection';

const { route } = useRoute();
const { isMobile } = useDeviceDetection();
const page = usePage();
const { toast } = useSweetAlert();

// Get user phone number if available
const userPhoneNumber = computed(() => {
    const user = (page.props as any).auth?.user;
    // Check if user has phone number field (adjust field name based on your database schema)
    return user?.phone_number || user?.phone || '';
});

// ============================================
// TYPES & INTERFACES
// ============================================

interface Category {
    id: number;
    name: string;
    slug: string;
    icon?: string;
    color?: string;
    children?: Category[];
}

interface CustomField {
    id: number;
    name: string;
    slug: string;
    type: string;
    options?: string[];
    is_required: boolean;
    help_text?: string;
}

interface AdLimits {
    posts_limit: number | null;
    images_per_ad_limit: number | null;
    current_posts_count: number;
    can_create_ad: boolean;
    upgrade_url: string;
}

interface PageContent {
    title?: string | null;
    description?: string | null;
    keywords?: string | null;
}

interface Props {
    categories?: Category[];
    countries?: Array<{ id: number; name: string; iso_code: string; slug: string }>;
    googlePlaceApiKey?: string;
    adLimits?: AdLimits;
    pageContent?: PageContent | null;
}

// ============================================
// PROPS & CONSTANTS
// ============================================

const props = withDefaults(defineProps<Props>(), {
    categories: () => [],
    countries: () => [],
    googlePlaceApiKey: undefined,
    adLimits: () => ({
        posts_limit: null,
        images_per_ad_limit: null,
        current_posts_count: 0,
        can_create_ad: true,
        upgrade_url: '',
    }),
    pageContent: null,
});

const pageTitle = computed(() => props.pageContent?.title?.trim() || 'Post ad - Bylaa');
const pageDescription = computed(() => props.pageContent?.description?.trim() || undefined);
const pageKeywords = computed(() => props.pageContent?.keywords?.trim() || undefined);

function showUpgradePopup(message: string, upgradeUrl: string) {
    return Swal.fire({
        title: 'Limit reached',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Upgrade plan',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed && upgradeUrl) {
            router.visit(upgradeUrl);
        }
    });
}

const steps = [
    { id: 1, name: 'Title', key: 'title' },
    { id: 2, name: 'Category', key: 'category' },
    { id: 3, name: 'Description', key: 'description' },
    { id: 4, name: 'Images', key: 'images' },
    { id: 5, name: 'Details about my offer', key: 'details' },
    { id: 6, name: 'Address', key: 'address' },
    { id: 7, name: 'Review', key: 'review' },
];

// ============================================
// STATE MANAGEMENT
// ============================================

const currentStep = ref(1);
const loading = ref(false);
const stepDetailsRef = ref<InstanceType<typeof StepDetails> | null>(null);
const categoryId = ref<number | null>(null);

const selectedCategory = ref<Category | null>(null);
const selectedSubcategory = ref<Category | null>(null);
const selectedNestedSubcategory = ref<Category | null>(null);

const formData = ref({
    title: '',
    category: '',
    categoryId: null as number | null,
    categoryPath: '',
    description: '',
    images: [] as File[],
    imagePreviews: [] as string[],
    uploadedImages: [] as Array<{ path: string; url: string; name: string; sort_order?: number }>,
    price: '',
    phoneNumber: '',
    website: '',
    condition: '',
    canShip: false,
    shippingCost: '',
    address: '',
    city: '',
    postalCode: '',
    country_id: null as number | null,
    state_id: null as number | null,
    latitude: null as number | null,
    longitude: null as number | null,
    attributes: {} as Record<string, any>,
});

const categoryCustomFields = ref<CustomField[]>([]);
const categoryAttributes = categoryCustomFields; // Alias for backward compatibility
/** Car companies (makes) for vehicle category only - used with CarModel in StepDetails */
const carCompanies = ref<Array<{ id: number; name: string }>>([]);

// ============================================
// COMPUTED PROPERTIES
// ============================================

const categories = computed(() => props.categories || []);

const subcategories = computed(() => {
    if (!selectedCategory.value) return [];
    return selectedCategory.value.children || [];
});

const nestedSubcategories = computed(() => {
    if (!selectedSubcategory.value) return [];
    return selectedSubcategory.value.children || [];
});

const completedStepsSummary = computed(() => {
    const summary: Array<{ step: number; name: string; value: string; images?: Array<{ path: string; url: string; name: string }> }> = [];
    steps.forEach((step) => {
        if (isStepCompleted(step.id) && step.id < currentStep.value) {
            let value = '';
            let images: Array<{ path: string; url: string; name: string }> | undefined = undefined;

            switch (step.key) {
                case 'title':
                    value = formData.value.title;
                    break;
                case 'category':
                    value = formData.value.categoryPath || formData.value.category;
                    break;
                case 'description':
                    value = formData.value.description;
                    break;
                case 'images':
                    value = `${formData.value.uploadedImages.length} image(s)`;
                    // Include image data for display
                    images = formData.value.uploadedImages.map(img => ({
                        path: img.path,
                        url: img.url,
                        name: img.name,
                    }));
                    break;
                case 'details':
                    const detailsParts = [];
                    // Explicitly access all fields to ensure reactivity
                    // Force reactivity by accessing formData properties directly
                    const price = formData.value.price;
                    const phoneNumber = formData.value.phoneNumber;
                    const website = formData.value.website;
                    const condition = formData.value.condition;

                    if (price) detailsParts.push(`Price: ${price}`);
                    if (phoneNumber) detailsParts.push(`Phone: ${phoneNumber}`);
                    if (website) detailsParts.push(`Website: ${website}`);
                    if (condition) detailsParts.push(`Condition: ${condition}`);

                    // Access attributes object and iterate through all properties to ensure reactivity
                    // This forces Vue to track all nested property changes
                    const attributes = formData.value.attributes || {};
                    const customFields = categoryCustomFields.value || [];

                    // Force reactivity by accessing all keys
                    const attributeKeys = Object.keys(attributes);

                    if (attributeKeys.length > 0) {
                        // Access all keys and values to ensure deep reactivity tracking
                        attributeKeys.forEach(key => {
                            // Access the value to trigger reactivity
                            const attrValue = attributes[key];
                            if (attrValue !== null && attrValue !== undefined && attrValue !== '') {
                                // Try to get the custom field name from categoryCustomFields
                                const customField = customFields.find(cf => cf.slug === key);
                                const fieldName = customField?.name || key;
                                if (typeof attrValue === 'boolean') {
                                    if (attrValue === true) {
                                        detailsParts.push(fieldName);
                                    }
                                } else {
                                    detailsParts.push(`${fieldName}: ${attrValue}`);
                                }
                            }
                        });
                    }

                    value = detailsParts.length > 0 ? detailsParts.join(', ') : 'Details entered';
                    break;
                case 'address':
                    const addressParts = [];
                    // Explicitly access all fields to ensure reactivity
                    const address = formData.value.address;
                    const city = formData.value.city;
                    const postalCode = formData.value.postalCode;

                    if (address) addressParts.push(address);
                    if (city) addressParts.push(city);
                    if (postalCode) addressParts.push(postalCode);
                    value = addressParts.length > 0 ? addressParts.join(', ') : 'Address entered';
                    break;
            }
            summary.push({ step: step.id, name: step.name, value, images });
        }
    });
    return summary;
});

const detailsData = computed({
    get: () => ({
        price: formData.value.price,
        phoneNumber: formData.value.phoneNumber,
        website: formData.value.website,
        condition: formData.value.condition,
        canShip: formData.value.canShip,
        shippingCost: formData.value.shippingCost,
        attributes: formData.value.attributes,
    }),
    set: (val) => {
        // Update each field individually to ensure reactivity
        // Use nullish coalescing to preserve empty strings and false values
        if (val.price !== undefined) formData.value.price = val.price ?? '';
        if (val.phoneNumber !== undefined) formData.value.phoneNumber = val.phoneNumber ?? '';
        if (val.website !== undefined) formData.value.website = val.website ?? '';
        if (val.condition !== undefined) formData.value.condition = val.condition ?? '';
        if (val.canShip !== undefined) formData.value.canShip = val.canShip ?? false;
        if (val.shippingCost !== undefined) formData.value.shippingCost = val.shippingCost ?? '';
        // Ensure attributes object is properly updated for reactivity - create new object reference
        if (val.attributes !== undefined) {
            formData.value.attributes = val.attributes && typeof val.attributes === 'object'
                ? { ...val.attributes }
                : {};
        }
    },
});

const addressData = computed({
    get: () => ({
        address: formData.value.address,
        city: formData.value.city,
        postalCode: formData.value.postalCode,
        country_id: formData.value.country_id ?? null,
        state_id: formData.value.state_id ?? null,
        latitude: formData.value.latitude ?? null,
        longitude: formData.value.longitude ?? null,
    }),
    set: (val) => {
        formData.value.address = val.address || '';
        formData.value.city = val.city || '';
        formData.value.postalCode = val.postalCode || '';
        formData.value.country_id = val.country_id ?? null;
        formData.value.state_id = val.state_id ?? null;
        formData.value.latitude = val.latitude ?? null;
        formData.value.longitude = val.longitude ?? null;
    },
});

// ============================================
// VALIDATION & STEP MANAGEMENT
// ============================================

const isStepValid = (step: number): boolean => {
    switch (step) {
        case 1:
            return formData.value.title.trim().length > 0;
        case 2:
            return formData.value.categoryId !== null && formData.value.category.length > 0;
        case 3:
            return formData.value.description.trim().length > 0;
        case 4:
            return formData.value.uploadedImages.length > 0;
        case 5:
            // Validate StepDetails required fields
            // Check price
            const priceStr = String(formData.value.price || '').trim();
            if (priceStr.length === 0) {
                return false;
            }

            // Check phone number
            const phoneStr = String(formData.value.phoneNumber || '').trim();
            if (phoneStr.length === 0) {
                return false;
            }

            // Check required custom fields
            if (categoryCustomFields.value && categoryCustomFields.value.length > 0) {
                const requiredFields = categoryCustomFields.value.filter(field => field.is_required);

                for (const customField of requiredFields) {
                    const value = formData.value.attributes?.[customField.slug];
                    let isValid = false;

                    if (customField.type === 'boolean' || customField.type === 'checkbox') {
                        isValid = value === true;
                    } else if (customField.type === 'number') {
                        isValid = value !== null && value !== undefined && value !== '';
                    } else {
                        isValid = value !== null && value !== undefined && String(value).trim() !== '';
                    }

                    if (!isValid) {
                        return false;
                    }
                }
            }

            return true;
        case 6:
            const addressValid = (
                formData.value.address.trim().length > 0 &&
                formData.value.city.trim().length > 0 &&
                formData.value.postalCode.trim().length > 0
            );
            console.log('Step 6 Validation:', {
                addressValid,
                address: formData.value.address,
                city: formData.value.city,
                postalCode: formData.value.postalCode
            });
            return addressValid;
        case 7:
            // Review step is always valid if all previous steps are completed
            return true;
        default:
            return false;
    }
};

const isStepCompleted = (step: number): boolean => {
    return isStepValid(step);
};

// Computed property for current step validity (reactive)
// Explicitly track all dependencies to ensure reactivity
const currentStepValid = computed(() => {
    // Access step first
    const step = currentStep.value;

    // For step 5, explicitly access all dependencies to ensure reactivity
    if (step === 5) {
        // Access all step 5 dependencies to ensure reactivity
        const price = formData.value.price;
        const phoneNumber = formData.value.phoneNumber;
        const attributes = formData.value.attributes || {};
        const customFields = categoryCustomFields.value || [];

        // Validate price
        const priceStr = String(price || '').trim();
        if (priceStr.length === 0) {
            return false;
        }

        // Validate phone number
        const phoneStr = String(phoneNumber || '').trim();
        if (phoneStr.length === 0) {
            return false;
        }

        // Validate required custom fields
        if (customFields.length > 0) {
            const requiredFields = customFields.filter(field => field.is_required);

            for (const customField of requiredFields) {
                const value = attributes[customField.slug];
                let isValid = false;

                if (customField.type === 'boolean' || customField.type === 'checkbox') {
                    isValid = value === true;
                } else if (customField.type === 'number') {
                    isValid = value !== null && value !== undefined && value !== '';
                } else {
                    isValid = value !== null && value !== undefined && String(value).trim() !== '';
                }

                if (!isValid) {
                    return false;
                }
            }
        }

        return true;
    }

    return isStepValid(step);
});

// ============================================
// SESSION MANAGEMENT
// ============================================

const initAdSession = async () => {
    try {
        await axios.post(route('ads.init'));
    } catch (error) {
        console.error('Failed to initialize ad session:', error);
    }
};

const saveStepToSession = async (step?: number) => {
    try {
        // Use provided step or current step
        const stepToSave = step !== undefined ? step : currentStep.value;
        // Always create a fresh object to avoid contamination
        const stepData: Record<string, any> = {};

        switch (stepToSave) {
            case 1:
                stepData.title = formData.value.title || '';
                break;
            case 2:
                stepData.category = formData.value.category || '';
                stepData.categoryId = formData.value.categoryId || null;
                stepData.categoryPath = formData.value.categoryPath || '';
                break;
            case 3:
                stepData.description = formData.value.description || '';
                break;
            case 4:
                stepData.images = formData.value.uploadedImages || [];
                break;
            case 5:
                // Only save step 5 (Details) fields - explicitly set each field
                stepData.price = formData.value.price || '';
                stepData.phoneNumber = formData.value.phoneNumber || '';
                stepData.website = formData.value.website || '';
                stepData.condition = formData.value.condition || '';
                stepData.canShip = formData.value.canShip || false;
                stepData.shippingCost = formData.value.shippingCost || '';
                // Ensure attributes is always an object, even if empty
                stepData.attributes = formData.value.attributes && typeof formData.value.attributes === 'object'
                    ? { ...formData.value.attributes }
                    : {};
                break;
            case 6:
                // Only save step 6 (Address) fields
                stepData.address = formData.value.address || '';
                stepData.city = formData.value.city || '';
                stepData.postalCode = formData.value.postalCode || '';
                stepData.country_id = formData.value.country_id ?? null;
                stepData.state_id = formData.value.state_id ?? null;
                stepData.latitude = formData.value.latitude ?? null;
                stepData.longitude = formData.value.longitude ?? null;
                break;
            case 7:
                // Review step - save all data
                stepData.title = formData.value.title || '';
                stepData.category = formData.value.category || '';
                stepData.categoryId = formData.value.categoryId || null;
                stepData.categoryPath = formData.value.categoryPath || '';
                stepData.description = formData.value.description || '';
                stepData.images = formData.value.uploadedImages || [];
                stepData.price = formData.value.price || '';
                stepData.phoneNumber = formData.value.phoneNumber || '';
                stepData.website = formData.value.website || '';
                stepData.condition = formData.value.condition || '';
                stepData.canShip = formData.value.canShip || false;
                stepData.shippingCost = formData.value.shippingCost || '';
                stepData.attributes = formData.value.attributes && typeof formData.value.attributes === 'object'
                    ? { ...formData.value.attributes }
                    : {};
                stepData.address = formData.value.address || '';
                stepData.city = formData.value.city || '';
                stepData.postalCode = formData.value.postalCode || '';
                stepData.country_id = formData.value.country_id ?? null;
                stepData.state_id = formData.value.state_id ?? null;
                stepData.latitude = formData.value.latitude ?? null;
                stepData.longitude = formData.value.longitude ?? null;
                break;
        }

        console.log(`Saving step ${stepToSave}:`, {
            stepData,
            formDataSnapshot: {
                price: formData.value.price,
                phoneNumber: formData.value.phoneNumber,
                website: formData.value.website,
                condition: formData.value.condition,
                attributes: formData.value.attributes,
                address: formData.value.address,
                city: formData.value.city,
                postalCode: formData.value.postalCode,
            }
        });

        await axios.post(route('ads.save-step'), {
            step: stepToSave,
            data: stepData,
        });
        console.log(`Step ${stepToSave} data saved successfully`);
    } catch (error) {
        console.error('Failed to save step:', error);
    }
};

const loadDraftData = async () => {
    try {
        const response = await axios.get(route('ads.draft'));
        const draft = response.data;

        if (draft && draft.data && Object.keys(draft.data).length > 0) {
            if (draft.step) {
                currentStep.value = draft.step;
            }

            const data = draft.data;

            // Restore form data
            if (data.title) formData.value.title = data.title;
            if (data.category) formData.value.category = data.category;
            if (data.categoryId) formData.value.categoryId = data.categoryId;
            if (data.categoryPath) formData.value.categoryPath = data.categoryPath;
            if (data.description) formData.value.description = data.description;
            if (data.price) formData.value.price = data.price;
            if (data.phoneNumber) formData.value.phoneNumber = data.phoneNumber;
            if (data.website) formData.value.website = data.website;
            if (data.condition) formData.value.condition = data.condition;
            if (data.canShip !== undefined) formData.value.canShip = data.canShip;
            if (data.shippingCost) formData.value.shippingCost = data.shippingCost;
            if (data.address) formData.value.address = data.address;
            if (data.city) formData.value.city = data.city;
            if (data.postalCode) formData.value.postalCode = data.postalCode;
            if (data.country_id != null) formData.value.country_id = data.country_id;
            if (data.state_id != null) formData.value.state_id = data.state_id;
            if (data.latitude != null) formData.value.latitude = data.latitude;
            if (data.longitude != null) formData.value.longitude = data.longitude;
            if (data.attributes) {
                // Create a new object reference to ensure reactivity
                formData.value.attributes = { ...data.attributes };
            }

            // Restore images
            if (data.images && Array.isArray(data.images) && data.images.length > 0) {
                // Ensure images have the correct structure
                // Backend provides: path, url, name, size, mime_type
                formData.value.uploadedImages = data.images.map((img: any, index: number) => ({
                    path: img.path || '',
                    url: img.url || '', // Backend already provides full URL via Storage::url()
                    name: img.name || `Image ${index + 1}`,
                    size: img.size || null,
                    mime_type: img.mime_type || null,
                }));
                formData.value.imagePreviews = formData.value.uploadedImages.map((img: any) => img.url);
                console.log('Restored images from draft:', formData.value.uploadedImages);
            }

            // Restore category selection
            if (data.categoryId && props.categories) {
                let found = false;
                for (const mainCat of props.categories) {
                    if (mainCat.id === data.categoryId) {
                        selectedCategory.value = mainCat;
                        selectedSubcategory.value = mainCat;
                        selectedNestedSubcategory.value = null;
                        found = true;
                        break;
                    }
                    if (mainCat.children && mainCat.children.length > 0) {
                        for (const subCat of mainCat.children) {
                            if (subCat.id === data.categoryId) {
                                selectedCategory.value = mainCat;
                                selectedSubcategory.value = subCat;
                                selectedNestedSubcategory.value = null;
                                found = true;
                                break;
                            }
                            if (subCat.children && subCat.children.length > 0) {
                                for (const nestedSubCat of subCat.children) {
                                    if (nestedSubCat.id === data.categoryId) {
                                        selectedCategory.value = mainCat;
                                        selectedSubcategory.value = subCat;
                                        selectedNestedSubcategory.value = nestedSubCat;
                                        found = true;
                                        break;
                                    }
                                }
                                if (found) break;
                            }
                        }
                        if (found) break;
                    }
                }
            }

            // Load category custom fields if on step 5
            if (currentStep.value === 5 && formData.value.categoryId) {
                await loadCategoryCustomFields();
            }
        } else {
            await initAdSession();
        }
    } catch (error) {
        console.error('Failed to load draft data:', error);
        await initAdSession();
    }
};

// ============================================
// CATEGORY MANAGEMENT
// ============================================

const loadCategoryCustomFields = async () => {
    if (!formData.value.categoryId) {
        categoryCustomFields.value = [];
        carCompanies.value = [];
        return;
    }

    try {
        const response = await axios.get(route('ads.category-custom-fields'), {
            params: { category_id: formData.value.categoryId },
        });
        const fields = response.data.customFields || response.data.attributes || [];
        categoryCustomFields.value = fields;
        carCompanies.value = response.data.carCompanies ?? [];
        console.log('Loaded custom fields for category', formData.value.categoryId, ':', fields);
    } catch (error) {
        console.error('Failed to load category custom fields:', error);
        categoryCustomFields.value = [];
        carCompanies.value = [];
    }
};

const selectMainCategory = async (category: Category) => {
    selectedCategory.value = category;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryPath = '';
    formData.value.categoryId = null;
    await saveStepToSession();
};

const selectSubcategory = async (subcategory: Category) => {
    if (!selectedCategory.value) return;

    if (subcategory.children && subcategory.children.length > 0) {
        selectedSubcategory.value = subcategory;
        selectedNestedSubcategory.value = null;
        formData.value.category = '';
        formData.value.categoryId = null;
        formData.value.categoryPath = '';
    } else {
        selectedSubcategory.value = subcategory;
        selectedNestedSubcategory.value = null;
        formData.value.category = subcategory.name;
        formData.value.categoryId = subcategory.id;
        formData.value.categoryPath = `${selectedCategory.value.name} > ${subcategory.name}`;
        await saveStepToSession();
        // Load custom fields when category is selected
        if (currentStep.value >= 2) {
            await loadCategoryCustomFields();
        }
    }
};

const selectNestedSubcategory = async (nestedSubcategory: Category) => {
    if (!selectedSubcategory.value || !selectedCategory.value) return;

    selectedNestedSubcategory.value = nestedSubcategory;
    formData.value.category = nestedSubcategory.name;
    formData.value.categoryId = nestedSubcategory.id;
    formData.value.categoryPath = `${selectedCategory.value.name} > ${selectedSubcategory.value.name} > ${nestedSubcategory.name}`;
    await saveStepToSession();
    // Load custom fields when nested subcategory is selected
    if (currentStep.value >= 2) {
        await loadCategoryCustomFields();
    }
};

const handleBackToCategories = () => {
    selectedCategory.value = null;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

const handleBackToSubcategories = () => {
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

const handleChangeSelection = () => {
    selectedCategory.value = null;
    selectedSubcategory.value = null;
    selectedNestedSubcategory.value = null;
    formData.value.category = '';
    formData.value.categoryId = null;
    formData.value.categoryPath = '';
};

// ============================================
// IMAGE MANAGEMENT
// ============================================

const handleImageUpload = async (files: File[]) => {
    if (!files || files.length === 0) {
        return;
    }

    const formDataUpload = new FormData();

    // Append all files - they've already been validated in StepImages component
    files.forEach((file) => {
        formDataUpload.append('images[]', file);
    });

    try {
        loading.value = true;
        const response = await axios.post(route('ads.upload-images'), formDataUpload, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        if (response.data.success) {
            formData.value.uploadedImages = response.data.images || [];
            formData.value.imagePreviews = formData.value.uploadedImages.map(img => img.url);
        }
    } catch (error: any) {
        console.error('Failed to upload images:', error);
        const data = error.response?.data;
        if (data?.limit_exceeded && data?.upgrade_url) {
            await showUpgradePopup(data.message || 'Your plan limits the number of images per ad. Upgrade for more.', data.upgrade_url);
            return;
        }
        let errorMessage = 'Failed to upload images. Please try again.';
        if (error.response?.data?.errors) {
            const errors = error.response.data.errors;
            if (errors.images) {
                errorMessage = Array.isArray(errors.images)
                    ? errors.images.join('\n')
                    : errors.images;
            } else if (error.response.data.message) {
                errorMessage = error.response.data.message;
            }
        } else if (error.response?.data?.message) {
            errorMessage = error.response.data.message;
        }
        toast(errorMessage, 'error');
    } finally {
        loading.value = false;
    }
};

const removeImage = async (index: number) => {
    try {
        if (formData.value.uploadedImages[index]) {
            await axios.post(route('ads.remove-image'), {
                index,
            });
        }

        formData.value.images.splice(index, 1);
        formData.value.imagePreviews.splice(index, 1);
        formData.value.uploadedImages.splice(index, 1);
    } catch (error) {
        console.error('Failed to remove image:', error);
        formData.value.images.splice(index, 1);
        formData.value.imagePreviews.splice(index, 1);
        formData.value.uploadedImages.splice(index, 1);
    }
};

const reorderImages = async (newOrder: Array<{ path: string; url: string; name: string }>) => {
    try {
        // Update local state immediately for better UX
        formData.value.uploadedImages = newOrder;

        // Persist the new order to the backend
        const response = await axios.post(route('ads.reorder-images'), {
            images: newOrder,
        });

        if (response.data.success) {
            // Update with the response to ensure sort_order is synced
            formData.value.uploadedImages = response.data.images;
        }
    } catch (error) {
        console.error('Failed to reorder images:', error);
        // Optionally show an error message to the user
    }
};

// ============================================
// NAVIGATION
// ============================================

const nextStep = async () => {
    // For step 5 (StepDetails), validate required fields before proceeding
    if (currentStep.value === 5 && stepDetailsRef.value) {
        const isValid = stepDetailsRef.value.validateRequiredFields();
        if (!isValid) {
            return; // Stop navigation if validation fails
        }
    }

    if (isStepValid(currentStep.value) && currentStep.value < steps.length) {
        loading.value = true;
        try {
            // Save current step data before moving forward
            await saveStepToSession(currentStep.value);
            currentStep.value++;
        } finally {
            loading.value = false;
        }
    }
};

const previousStep = async () => {
    if (currentStep.value > 1) {
        loading.value = true;
        try {
            // Save current step data before going back (in case user made changes)
            await saveStepToSession(currentStep.value);
            currentStep.value--;
        } finally {
            loading.value = false;
        }
    }
};

const goToStep = async (step: number) => {
    // Allow going to any completed step for editing, or next step if previous is completed
    if (isStepCompleted(step) || step <= currentStep.value || isStepCompleted(step - 1)) {
        // Save current step data BEFORE navigating to another step
        // This ensures any edits made to the current step are saved
        await saveStepToSession(currentStep.value);
        currentStep.value = step;
    }
};

// ============================================
// FORM SUBMISSION
// ============================================

const submitForm = async () => {
    if (!isStepValid(currentStep.value)) {
        return;
    }

    try {
        loading.value = true;

        // Ensure all step data is saved before submitting
        // Save current step and all previous steps to ensure data is synced
        for (let step = 1; step <= currentStep.value; step++) {
            await saveStepToSession(step);
        }

        // Force sync by reading current values from detailsData/addressData and ensuring formData is updated
        // This handles any cases where updates might not have propagated
        if (currentStep.value >= 5) {
            // Read current detailsData to ensure formData has latest values
            const currentDetails = detailsData.value;
            // Explicitly update formData with current values to ensure sync
            formData.value.price = currentDetails.price ?? formData.value.price ?? '';
            formData.value.phoneNumber = currentDetails.phoneNumber ?? formData.value.phoneNumber ?? '';
            formData.value.website = currentDetails.website ?? formData.value.website ?? '';
            formData.value.condition = currentDetails.condition ?? formData.value.condition ?? '';
            formData.value.canShip = currentDetails.canShip ?? formData.value.canShip ?? false;
            formData.value.shippingCost = currentDetails.shippingCost ?? formData.value.shippingCost ?? '';
            if (currentDetails.attributes) {
                formData.value.attributes = { ...currentDetails.attributes };
            }
        }
        if (currentStep.value >= 6) {
            const currentAddress = addressData.value;
            formData.value.address = currentAddress.address ?? formData.value.address ?? '';
            formData.value.city = currentAddress.city ?? formData.value.city ?? '';
            formData.value.postalCode = currentAddress.postalCode ?? formData.value.postalCode ?? '';
            formData.value.country_id = currentAddress.country_id ?? formData.value.country_id ?? null;
            formData.value.state_id = currentAddress.state_id ?? formData.value.state_id ?? null;
            formData.value.latitude = currentAddress.latitude ?? formData.value.latitude ?? null;
            formData.value.longitude = currentAddress.longitude ?? formData.value.longitude ?? null;
        }

        console.log('Submitting form with data:', {
            price: formData.value.price,
            phoneNumber: formData.value.phoneNumber,
            website: formData.value.website,
            condition: formData.value.condition,
            attributes: formData.value.attributes,
            address: formData.value.address,
            city: formData.value.city,
            postalCode: formData.value.postalCode,
        });

        const response = await axios.post(route('ads.store'), {
            category_id: formData.value.categoryId,
            title: formData.value.title,
            description: formData.value.description,
            price: formData.value.price ? parseFloat(formData.value.price.replace(/[^\d.]/g, '')) : null,
            phone_number: formData.value.phoneNumber,
            website: formData.value.website,
            condition: formData.value.condition,
            address: formData.value.address,
            city: formData.value.city,
            postal_code: formData.value.postalCode,
            country_id: formData.value.country_id,
            state_id: formData.value.state_id,
            latitude: formData.value.latitude,
            longitude: formData.value.longitude,
            can_ship: formData.value.canShip,
            shipping_cost: formData.value.shippingCost ? parseFloat(formData.value.shippingCost.replace(/[^\d.]/g, '')) : null,
            attributes: formData.value.attributes,
        });

        if (response.data.success) {
            router.visit(`${route('packages')}?adId=${response.data.ad_id}`);
        }
    } catch (error: any) {
        console.error('Failed to submit ad:', error);
        const data = error.response?.data;
        if (data?.limit_exceeded && data?.upgrade_url) {
            await showUpgradePopup(data.message || 'Your plan limits the number of ads. Upgrade for unlimited ads.', data.upgrade_url);
            return;
        }
        if (error.response?.data?.message) {
            toast(error.response.data.message, 'error');
        } else {
            toast('Failed to create ad. Please try again.', 'error');
        }
    } finally {
        loading.value = false;
    }
};

// ============================================
// LIFECYCLE HOOKS
// ============================================

watch(currentStep, async (newStep, oldStep) => {
    // Load category custom fields when entering step 5
    if (newStep === 5 && formData.value.categoryId) {
        await loadCategoryCustomFields();
    }
    // Note: We don't save here because saveStepToSession is called explicitly
    // in nextStep, previousStep, and goToStep before changing the step
});

// Watch for category changes to load custom fields
watch(() => formData.value.categoryId, async (newCategoryId) => {
    if (newCategoryId && currentStep.value >= 2) {
        await loadCategoryCustomFields();
    } else if (!newCategoryId) {
        categoryCustomFields.value = [];
        carCompanies.value = [];
    }
});

// Watch detailsData changes to ensure formData is always in sync
// This handles cases where updates might not propagate immediately
watch(() => detailsData.value, (newDetails) => {
    // Only update if values actually changed to avoid infinite loops
    if (formData.value.price !== newDetails.price) {
        formData.value.price = newDetails.price ?? '';
    }
    if (formData.value.phoneNumber !== newDetails.phoneNumber) {
        formData.value.phoneNumber = newDetails.phoneNumber ?? '';
    }
    if (formData.value.website !== newDetails.website) {
        formData.value.website = newDetails.website ?? '';
    }
    if (formData.value.condition !== newDetails.condition) {
        formData.value.condition = newDetails.condition ?? '';
    }
    if (formData.value.canShip !== newDetails.canShip) {
        formData.value.canShip = newDetails.canShip ?? false;
    }
    if (formData.value.shippingCost !== newDetails.shippingCost) {
        formData.value.shippingCost = newDetails.shippingCost ?? '';
    }
    // Deep compare attributes
    const currentAttrs = JSON.stringify(formData.value.attributes || {});
    const newAttrs = JSON.stringify(newDetails.attributes || {});
    if (currentAttrs !== newAttrs) {
        formData.value.attributes = newDetails.attributes && typeof newDetails.attributes === 'object'
            ? { ...newDetails.attributes }
            : {};
    }
}, { deep: true, immediate: false });

// Debounce timer for auto-saving
let saveTimer: ReturnType<typeof setTimeout> | null = null;

// Debounced auto-save function
const debouncedSave = (step: number, delay: number = 1000) => {
    if (saveTimer) {
        clearTimeout(saveTimer);
    }
    saveTimer = setTimeout(async () => {
        await saveStepToSession(step);
    }, delay);
};

// Watch formData changes to ensure validation updates reactively
watch([
    () => formData.value.address,
    () => formData.value.city,
    () => formData.value.postalCode,
    () => formData.value.price,
    () => formData.value.phoneNumber,
    () => formData.value.attributes,
    () => categoryCustomFields.value, // Add categoryCustomFields to trigger validation updates
    () => currentStep.value // Also watch current step
], () => {
    // Force reactivity update - accessing currentStepValid will trigger re-evaluation
    // This ensures the Next button state updates when form data changes
    if (currentStep.value === 5) {
        console.log('Step 5: Form data changed, re-validating...', {
            price: formData.value.price,
            phoneNumber: formData.value.phoneNumber,
            isValid: currentStepValid.value
        });
        // Auto-save StepDetails when data changes
        debouncedSave(5);
    } else if (currentStep.value === 6) {
        // Auto-save StepAddress when data changes
        debouncedSave(6);
    }
}, { deep: true, immediate: true });

onMounted(async () => {
    const limits = props.adLimits;
    if (limits && !limits.can_create_ad && limits.upgrade_url) {
        await showUpgradePopup(
            `You can post up to ${limits.posts_limit ?? 1} ad(s) on your current plan. Upgrade to Premium for unlimited ads.`,
            limits.upgrade_url
        );
        router.visit(limits.upgrade_url);
        return;
    }
    await loadDraftData();

    // Pre-fill title from URL when coming from PostAdCtaSection "Post Free AD" (overrides empty draft)
    const titleParam = new URLSearchParams(window.location.search).get('title');
    if (titleParam?.trim()) {
        formData.value.title = titleParam.trim();
    }

    // Save data when page visibility changes (tab switch, minimize, etc.)
    document.addEventListener('visibilitychange', async () => {
        if (document.visibilityState === 'hidden') {
            // Clear any pending debounced saves
            if (saveTimer) {
                clearTimeout(saveTimer);
            }
            // Save current step data immediately
            if (currentStep.value === 5 || currentStep.value === 6) {
                await saveStepToSession(currentStep.value);
            }
        }
    });

    // Save data before page unload (refresh/close) - use synchronous XMLHttpRequest
    window.addEventListener('beforeunload', () => {
        // Clear any pending debounced saves
        if (saveTimer) {
            clearTimeout(saveTimer);
        }

        const stepToSave = currentStep.value;
        if (stepToSave !== 5 && stepToSave !== 6) return;

        // Always create a fresh object to avoid contamination
        const stepData: Record<string, any> = {};

        if (stepToSave === 5) {
            // Only save step 5 (Details) fields
            stepData.price = formData.value.price || '';
            stepData.phoneNumber = formData.value.phoneNumber || '';
            stepData.website = formData.value.website || '';
            stepData.condition = formData.value.condition || '';
            stepData.canShip = formData.value.canShip || false;
            stepData.shippingCost = formData.value.shippingCost || '';
            stepData.attributes = formData.value.attributes && typeof formData.value.attributes === 'object'
                ? { ...formData.value.attributes }
                : {};
        } else if (stepToSave === 6) {
            stepData.address = formData.value.address || '';
            stepData.city = formData.value.city || '';
            stepData.postalCode = formData.value.postalCode || '';
            stepData.country_id = formData.value.country_id ?? null;
            stepData.state_id = formData.value.state_id ?? null;
            stepData.latitude = formData.value.latitude ?? null;
            stepData.longitude = formData.value.longitude ?? null;
        }

        // Use synchronous XMLHttpRequest for reliable saving on page unload
        try {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', route('ads.save-step'), false); // false = synchronous
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
            xhr.send(JSON.stringify({ step: stepToSave, data: stepData }));
        } catch (error) {
            console.error('Failed to save on page unload:', error);
        }
    });
});

const reloadPage = () => {
    if (typeof window !== 'undefined') {
        window.location.reload();
    }
};

// Save draft - saves all current data
const saveDraft = async () => {
    try {
        // Save all steps that have data
        const stepsToSave = [];

        if (formData.value.title) stepsToSave.push(1);
        if (formData.value.category) stepsToSave.push(2);
        if (formData.value.description) stepsToSave.push(3);
        if (formData.value.uploadedImages && formData.value.uploadedImages.length > 0) stepsToSave.push(4);
        if (formData.value.price || formData.value.phoneNumber || formData.value.website ||
            formData.value.condition || Object.keys(formData.value.attributes || {}).length > 0) stepsToSave.push(5);
        if (formData.value.address || formData.value.city || formData.value.postalCode ||
            formData.value.country_id || formData.value.state_id) stepsToSave.push(6);

        // Save all applicable steps
        for (const step of stepsToSave) {
            await saveStepToSession(step);
        }

        // Also save current step if not already saved
        if (!stepsToSave.includes(currentStep.value)) {
            await saveStepToSession(currentStep.value);
        }

        toast('Draft saved successfully', 'success');
    } catch (error) {
        console.error('Failed to save draft:', error);
        toast('Failed to save draft', 'error');
    }
};

// Discard ad draft
const discardAd = async () => {
    if (!confirm('Are you sure you want to discard this ad? All your progress will be lost.')) {
        return;
    }

    try {
        await axios.post(route('ads.discard'));
        // Reset form data
        currentStep.value = 1;
        formData.value = {
            title: '',
            category: '',
            categoryId: null,
            categoryPath: '',
            description: '',
            images: [],
            imagePreviews: [],
            uploadedImages: [],
            price: '',
            phoneNumber: '',
            website: '',
            condition: '',
            canShip: false,
            shippingCost: '',
            address: '',
            city: '',
            postalCode: '',
            country_id: null,
            state_id: null,
            latitude: null,
            longitude: null,
            attributes: {},
        };
        selectedCategory.value = null;
        selectedSubcategory.value = null;
        selectedNestedSubcategory.value = null;
        categoryCustomFields.value = [];
        carCompanies.value = [];
        // Initialize new session
        await initAdSession();
        // Reload page to start fresh
        reloadPage();
    } catch (error) {
        console.error('Failed to discard ad:', error);
        alert('Failed to discard ad. Please try again.');
    }
};
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="pageDescription" name="description" :content="pageDescription" />
        <meta v-if="pageKeywords" name="keywords" :content="pageKeywords" />
    </Head>
    <WebLayout :show-navbar="false" :show-search="false">
        <template #mobile-header>
            <PostAdMobileHeader
                :current-step="currentStep"
                :steps="steps"
                :on-back="previousStep"
                @save-draft="saveDraft"
                @go-back="previousStep" />
        </template>
        <div class="container md:myboxpd mx-auto">
            <!-- Header - Desktop/Tablet Only -->
            <div v-if="!isMobile" class="mb-1 grid grid-cols-3 items-center mt-4  pe-6 ">
                <div></div>
                <h1 class="justify-self-center text-xxlarge font-medium text-black-light">{{ pageTitle }}</h1>
                <div class="flex items-center justify-end gap-3">
                    <!-- Discard Button -->
                    <button @click="discardAd" class="flex items-center  transition-colors"
                        title="Discard this ad and start over">
                        <svg class="h-6 w-5" fill="none" stroke="#445F77" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                    <!-- Reload Button -->
                    <button class="rounded-md   text-gray-600 hover:bg-gray-100 " @click="reloadPage"
                        title="Reload page">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M3.9 8.4C5.25 5.25 8.4 3 12 3C16.5 3 20.1 6.3 20.85 10.5H23.85C23.1 4.65 18.15 0 12 0C7.5 0 3.6 2.4 1.65 6.15L0 4.5V10.5H6L3.9 8.4ZM24 13.5H17.85L20.1 15.6C18.75 18.75 15.6 21 11.85 21C7.5 21 3.75 17.7 3 13.5H0C0.75 19.35 5.85 24 11.85 24C16.35 24 20.25 21.45 22.35 17.85L24 19.5V13.5Z"
                                fill="#445F77" />
                        </svg>

                    </button>
                </div>
            </div>

            <!-- Form Content -->
            <div class="bg-white md:px-6 pt-4 md:pt-0 pb-10 md:pb-0 ">
                <!-- Progress Bar -->
                <PostAdProgressBar :current-step="currentStep" :total-steps="steps.length" />

                <!-- Previous Steps Summary (Tablet/Desktop Only) -->
                <PreviousStepsSummary v-if="currentStep > 1 && !isMobile" :completed-steps="completedStepsSummary"
                    @edit-step="goToStep" />

                <!-- Step Components -->
                <StepTitle v-if="currentStep === 1" v-model="formData.title" :is-completed="isStepCompleted(1)" />

                <StepCategory v-if="currentStep === 2" :categories="categories" :selected-category="selectedCategory"
                    :selected-subcategory="selectedSubcategory" :selected-nested-subcategory="selectedNestedSubcategory"
                    :category-path="formData.categoryPath" :is-completed="isStepCompleted(2)"
                    @select-main-category="selectMainCategory" @select-subcategory="selectSubcategory"
                    @select-nested-subcategory="selectNestedSubcategory" @back-to-categories="handleBackToCategories"
                    @back-to-subcategories="handleBackToSubcategories" @change-selection="handleChangeSelection" />

                <StepDescription v-if="currentStep === 3" v-model="formData.description" :title="formData.title"
                    :is-completed="isStepCompleted(3)" />

                <StepImages v-if="currentStep === 4" :uploaded-images="formData.uploadedImages" :loading="loading"
                    :title="formData.title" :description="formData.description"
                    :max-images="adLimits?.images_per_ad_limit ?? undefined"
                    :upgrade-url="adLimits?.upgrade_url ?? ''"
                    @upload="handleImageUpload"
                    @remove="removeImage" @reorder="reorderImages" />

                <StepDetails ref="stepDetailsRef" v-if="currentStep === 5" v-model="detailsData"
                    :custom-fields="categoryCustomFields" :car-companies="carCompanies"
                    :is-completed="isStepCompleted(5)"
                    :user-phone-number="userPhoneNumber" />

                <StepAddress v-if="currentStep === 6" v-model="addressData" :is-completed="isStepCompleted(6)"
                    :google-place-api-key="props.googlePlaceApiKey" :countries="props.countries" />

                <!-- Ad Preview (Mobile Only) -->
                <AdPreview v-if="currentStep === 7 && isMobile" :preview-data="{
                    title: formData.title,
                    categoryPath: formData.categoryPath,
                    description: formData.description,
                    uploadedImages: formData.uploadedImages,
                    price: formData.price,
                    phoneNumber: formData.phoneNumber,
                    website: formData.website,
                    condition: formData.condition,
                    canShip: formData.canShip,
                    shippingCost: formData.shippingCost,
                    address: formData.address,
                    city: formData.city,
                    postalCode: formData.postalCode,
                    attributes: formData.attributes,
                    customFields: categoryCustomFields,
                }" />

                <!-- <StepReview v-if="currentStep === 7" :review-data="{
                    title: formData.title,
                    categoryPath: formData.categoryPath,
                    description: formData.description,
                    uploadedImages: formData.uploadedImages,
                    price: formData.price,
                    phoneNumber: formData.phoneNumber,
                    website: formData.website,
                    condition: formData.condition,
                    canShip: formData.canShip,
                    shippingCost: formData.shippingCost,
                    address: formData.address,
                    city: formData.city,
                    postalCode: formData.postalCode,
                    attributes: formData.attributes,
                    customFields: categoryCustomFields,
                }" :is-completed="isStepCompleted(7)" /> -->

                <!-- Navigation -->
                <StepNavigation :current-step="currentStep" :total-steps="steps.length" :is-valid="currentStepValid"
                    :loading="loading" @previous="previousStep" @next="nextStep" @submit="submitForm" />
            </div>
        </div>
    </WebLayout>
</template>
