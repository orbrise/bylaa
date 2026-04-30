<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Helpers\MediaSettingsHelper;
use App\Models\Ad;
use App\Models\AdContactMessage;
use App\Models\CarCompany;
use App\Models\CarModel;
use App\Models\Category;
use App\Models\CustomField;
use App\Services\AdService;
use App\Services\ImageUploadService;
use App\Services\SubscriptionLimitService;
use App\Services\UserNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class AdController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected SubscriptionLimitService $subscriptionLimitService,
        protected ImageUploadService $imageUploadService,
        protected UserNotificationService $userNotificationService
    ) {}
    /**
     * Initialize ad creation session.
     */
    public function init(Request $request)
    {
        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // If session exists but user_id doesn't match, reset it
        if (isset($draft['user_id']) && $draft['user_id'] !== Auth::id()) {
            $draft = [
                'user_id' => Auth::id(),
                'step' => 1,
                'data' => [],
            ];
        } else {
            // Ensure user_id is set
            $draft['user_id'] = Auth::id();
        }

        $request->session()->put('ad_draft', $draft);

        return response()->json(['success' => true]);
    }

    /**
     * Save step data to session.
     */
    public function saveStep(Request $request)
    {
        $step = $request->input('step');
        $data = $request->input('data', []);

        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Ensure user_id matches
        if (!isset($draft['user_id']) || $draft['user_id'] !== Auth::id()) {
            $draft = [
                'user_id' => Auth::id(),
                'step' => 1,
                'data' => [],
            ];
        }

        $draft['step'] = $step;
        $draft['data'] = array_merge($draft['data'], $data);
        $draft['user_id'] = Auth::id(); // Always update user_id

        $request->session()->put('ad_draft', $draft);

        return response()->json([
            'success' => true,
            'step' => $step,
        ]);
    }

    /**
     * Get current draft data from session.
     */
    public function getDraft(Request $request)
    {
        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Only return draft if it belongs to the current user
        if (isset($draft['user_id']) && $draft['user_id'] !== Auth::id()) {
            return response()->json([
                'user_id' => Auth::id(),
                'step' => 1,
                'data' => [],
            ]);
        }

        // Ensure user_id is set
        $draft['user_id'] = Auth::id();

        return response()->json($draft);
    }

    /**
     * Discard/delete the ad draft session.
     */
    public function discard(Request $request)
    {
        $request->session()->forget('ad_draft');
        return response()->json(['success' => true, 'message' => 'Ad draft discarded successfully']);
    }

    /**
     * Get category custom fields (and car companies for vehicle category) for listing filters or post-ad step.
     * Returns ['customFields' => array, 'carCompanies' => array (only for vehicle category)].
     */
    public function getCategoryCustomFieldsForListing(int $categoryId): array
    {
        $category = Category::with([
            'customFields' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            },
            'parent.customFields' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            },
            'parent.parent.customFields' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }
        ])->find($categoryId);

        if (!$category) {
            return ['customFields' => [], 'carCompanies' => []];
        }

        $allCustomFields = collect();

        if ($category->parent && $category->parent->parent && $category->parent->parent->customFields) {
            $mainCategoryCustomFields = $category->parent->parent->customFields->map(function ($customField) {
                return [
                    'id' => $customField->id,
                    'name' => $customField->name,
                    'slug' => $customField->slug,
                    'type' => $customField->type,
                    'select_option_style' => $customField->select_option_style ?? 'list',
                    'options' => $customField->options,
                    'is_required' => $customField->is_required,
                    'help_text' => $customField->help_text,
                    'validation_rules' => $customField->validation_rules,
                    'category_level' => 'main',
                ];
            });
            $allCustomFields = $allCustomFields->merge($mainCategoryCustomFields);
        } elseif (!$category->parent) {
            if ($category->customFields) {
                $mainCategoryCustomFields = $category->customFields->map(function ($customField) {
                    return [
                        'id' => $customField->id,
                        'name' => $customField->name,
                        'slug' => $customField->slug,
                        'type' => $customField->type,
                        'select_option_style' => $customField->select_option_style ?? 'list',
                        'options' => $customField->options,
                        'is_required' => $customField->is_required,
                        'help_text' => $customField->help_text,
                        'validation_rules' => $customField->validation_rules,
                        'category_level' => 'main',
                    ];
                });
                $allCustomFields = $allCustomFields->merge($mainCategoryCustomFields);
            }
        }

        if ($category->parent && $category->parent->customFields) {
            $subcategoryCustomFields = $category->parent->customFields->map(function ($customField) {
                return [
                    'id' => $customField->id,
                    'name' => $customField->name,
                    'slug' => $customField->slug,
                    'type' => $customField->type,
                    'select_option_style' => $customField->select_option_style ?? 'list',
                    'options' => $customField->options,
                    'is_required' => $customField->is_required,
                    'help_text' => $customField->help_text,
                    'validation_rules' => $customField->validation_rules,
                    'category_level' => 'subcategory',
                ];
            });
            $allCustomFields = $allCustomFields->merge($subcategoryCustomFields);
        }

        if ($category->customFields) {
            $nestedSubcategoryCustomFields = $category->customFields->map(function ($customField) {
                return [
                    'id' => $customField->id,
                    'name' => $customField->name,
                    'slug' => $customField->slug,
                    'type' => $customField->type,
                    'select_option_style' => $customField->select_option_style ?? 'list',
                    'options' => $customField->options,
                    'is_required' => $customField->is_required,
                    'help_text' => $customField->help_text,
                    'validation_rules' => $customField->validation_rules,
                    'category_level' => 'nested',
                ];
            });
            $allCustomFields = $allCustomFields->merge($nestedSubcategoryCustomFields);
        }

        $uniqueCustomFields = $allCustomFields->reverse()->unique('slug')->reverse()->values();
        $mainCategory = $this->getRootCategory($category);
        $rootSlug = $mainCategory ? strtolower(trim($mainCategory->slug)) : '';
        $isVehicleCategory = $rootSlug && in_array($rootSlug, ['vehicles', 'cars', 'vehicle', 'car'], true);

        if ($isVehicleCategory) {
            $carCompanies = CarCompany::where('status', true)->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);
            $carCompaniesArray = $carCompanies->map(fn ($c) => ['id' => $c->id, 'name' => $c->name])->values()->all();
            $hasMake = $uniqueCustomFields->contains(fn ($f) => in_array($f['slug'] ?? '', ['make', 'make_company'], true));
            $hasModel = $uniqueCustomFields->contains(fn ($f) => in_array($f['slug'] ?? '', ['model', 'car_model'], true));

            $uniqueCustomFields = $uniqueCustomFields->map(function ($field) use ($carCompaniesArray) {
                $slug = $field['slug'] ?? '';
                if ($slug === 'make' || $slug === 'make_company') {
                    return array_merge($field, ['slug' => 'make', 'type' => 'car_make', 'options' => $carCompaniesArray]);
                }
                if ($slug === 'model' || $slug === 'car_model') {
                    return array_merge($field, ['slug' => 'model', 'type' => 'car_model', 'options' => []]);
                }
                return $field;
            });
            if (!$hasMake) {
                $uniqueCustomFields = $uniqueCustomFields->prepend([
                    'id' => 'car_make', 'name' => 'Make', 'slug' => 'make', 'type' => 'car_make',
                    'options' => $carCompaniesArray, 'is_required' => true, 'help_text' => 'Vehicle manufacturer (e.g., Toyota, Honda)', 'category_level' => 'main',
                ]);
            }
            if (!$hasModel) {
                $uniqueCustomFields = $uniqueCustomFields->push([
                    'id' => 'car_model', 'name' => 'Model', 'slug' => 'model', 'type' => 'car_model',
                    'options' => [], 'is_required' => false, 'help_text' => 'Like: Civic, Corolla, Swift etc.', 'category_level' => 'main',
                ]);
            }
            return [
                'customFields' => $uniqueCustomFields->values()->all(),
                'carCompanies' => $carCompaniesArray,
            ];
        }

        return ['customFields' => $uniqueCustomFields->values()->all(), 'carCompanies' => []];
    }

    /**
     * Get category custom fields for the details step.
     * Loads custom fields from main category, subcategory, and nested subcategory (all levels).
     */
    public function getCategoryCustomFields(Request $request)
    {
        $categoryId = $request->input('category_id');

        if (!$categoryId) {
            return response()->json(['customFields' => []]);
        }

        $data = $this->getCategoryCustomFieldsForListing((int) $categoryId);
        return response()->json($data);
    }

    /**
     * Get the root (main) category by traversing parent up.
     */
    private function getRootCategory(Category $category): ?Category
    {
        $current = $category;
        while ($current->parent_id) {
            $current = $current->parent;
        }
        return $current;
    }

    /**
     * Get car models for a car company (for post-ad details step, car category only).
     */
    public function getCarModels(Request $request)
    {
        $request->validate(['car_company_id' => ['required', 'integer', 'exists:car_companies,id']]);
        $models = CarModel::where('car_company_id', $request->car_company_id)
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);
        return response()->json(['carModels' => $models->map(fn ($m) => ['id' => $m->id, 'name' => $m->name])->values()->all()]);
    }

    /**
     * Upload images for the ad.
     */
    public function uploadImages(Request $request)
    {
        $request->validate([
            'images.*' => [
                'file',
                'mimes:'.MediaSettingsHelper::getAllowedMimesRule('ads'),
                'max:' . MediaSettingsHelper::getMaxSizeKb('ads'),
            ],
        ]);

        $user = Auth::user();
        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Ensure user_id matches
        if (!isset($draft['user_id']) || $draft['user_id'] !== Auth::id()) {
            $draft = [
                'user_id' => Auth::id(),
                'step' => 1,
                'data' => [],
            ];
        }

        $existingImages = $draft['data']['images'] ?? [];
        $currentCount = count($existingImages);
        $addingCount = $request->hasFile('images') ? count($request->file('images')) : 0;

        if ($addingCount > 0 && ! $this->subscriptionLimitService->canAddImages($user, $currentCount, $addingCount)) {
            $limits = $this->subscriptionLimitService->getAdLimits($user);
            $maxImages = $limits['images_per_ad'] ?? 5;
            return response()->json([
                'success' => false,
                'message' => "Your plan allows up to {$maxImages} image(s) per ad. Upgrade to Premium for more images per ad.",
                'limit_exceeded' => true,
                'upgrade_url' => route('my-account.upgrade'),
            ], 403);
        }

        $uploadedImages = [];
        $targetBytes = MediaSettingsHelper::getTargetMaxBytes('ads');

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                try {
                    $path = $this->imageUploadService->upload($image, 'ad-drafts', 'public', null, true, $targetBytes, null, null, 'webp');
                } catch (\Throwable $e) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                    ], 422);
                }
                $uploadedImages[] = [
                    'path' => $path,
                    'url' => Storage::url($path),
                    'name' => $image->getClientOriginalName(),
                    'size' => $image->getSize(),
                    'mime_type' => $image->getMimeType(),
                    'sort_order' => $currentCount + $index,
                ];
            }
        }

        // Merge with existing images
        $allImages = array_merge($existingImages, $uploadedImages);

        $draft['data']['images'] = $allImages;
        $request->session()->put('ad_draft', $draft);

        return response()->json([
            'success' => true,
            'images' => $allImages,
        ]);
    }

    /**
     * Remove an image from draft.
     */
    public function removeImage(Request $request)
    {
        $index = $request->input('index');
        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Ensure user_id matches
        if (!isset($draft['user_id']) || $draft['user_id'] !== Auth::id()) {
            $draft = [
                'user_id' => Auth::id(),
                'step' => 1,
                'data' => [],
            ];
        }

        $images = $draft['data']['images'] ?? [];
        if (isset($images[$index])) {
            // Delete file if exists
            if (isset($images[$index]['path'])) {
                Storage::disk('public')->delete($images[$index]['path']);
            }
            unset($images[$index]);
            $images = array_values($images); // Re-index array

            // Reassign sort_order to maintain order
            foreach ($images as $i => $image) {
                $images[$i]['sort_order'] = $i;
            }

            $draft['data']['images'] = $images;
        }

        $request->session()->put('ad_draft', $draft);

        return response()->json(['success' => true, 'images' => $draft['data']['images']]);
    }

    /**
     * Reorder images in draft.
     */
    public function reorderImages(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*.path' => 'required|string',
        ]);

        $newOrder = $request->input('images');
        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Ensure user_id matches
        if (!isset($draft['user_id']) || $draft['user_id'] !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Reassign sort_order based on new order
        foreach ($newOrder as $index => $image) {
            $newOrder[$index]['sort_order'] = $index;
        }

        $draft['data']['images'] = $newOrder;
        $request->session()->put('ad_draft', $draft);

        return response()->json(['success' => true, 'images' => $newOrder]);
    }

    /**
     * Store the final ad.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (! $this->subscriptionLimitService->canCreateAd($user)) {
            $limits = $this->subscriptionLimitService->getAdLimits($user);
            $maxPosts = $limits['posts_per_account'] ?? 1;
            return response()->json([
                'success' => false,
                'message' => "Your plan allows up to {$maxPosts} ad(s). Upgrade to Premium for unlimited ads.",
                'limit_exceeded' => true,
                'upgrade_url' => route('my-account.upgrade'),
            ], 403);
        }

        $draft = $request->session()->get('ad_draft', [
            'user_id' => Auth::id(),
            'step' => 1,
            'data' => [],
        ]);

        // Ensure user_id matches
        if (!isset($draft['user_id']) || $draft['user_id'] !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please start over.',
            ], 403);
        }

        $data = $draft['data'] ?? [];

        // Map condition before validation
        $conditionInput = $request->input('condition', $data['condition'] ?? null);
        $mappedCondition = $this->adService->mapCondition($conditionInput);

        // Replace condition in request data for validation
        $requestData = $request->all();
        $requestData['condition'] = $mappedCondition;
        $request->replace($requestData);

        // Validate required fields
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:70',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'phone_number' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'condition' => 'nullable|in:new,used,for_parts',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'nullable|integer|exists:countries,id',
            'state_id' => 'nullable|integer|exists:states,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'can_ship' => 'boolean',
            'shipping_cost' => 'nullable|numeric|min:0',
            'customFields' => 'nullable|array',
            'attributes' => 'nullable|array', // Backward compatibility
        ]);

        DB::beginTransaction();
        try {
            // Create the ad
            $ad = Ad::create([
                'user_id' => Auth::id(),
                'category_id' => $request->input('category_id', $data['category_id'] ?? null),
                'title' => $request->input('title', $data['title'] ?? ''),
                'slug' => $this->adService->generateUniqueSlug($request->input('title', $data['title'] ?? '')),
                'description' => $request->input('description', $data['description'] ?? ''),
                'price' => $request->input('price', $data['price'] ?? null),
                'condition' => $mappedCondition,
                'phone_number' => $request->input('phone_number', $data['phoneNumber'] ?? null),
                'website' => $request->input('website', $data['website'] ?? null),
                'address' => $request->input('address', $data['address'] ?? null),
                'city' => $request->input('city', $data['city'] ?? null),
                'postal_code' => $request->input('postal_code', $data['postalCode'] ?? null),
                'country_id' => $request->input('country_id', $data['country_id'] ?? null),
                'state_id' => $request->input('state_id', $data['state_id'] ?? null),
                'latitude' => $request->input('latitude', $data['latitude'] ?? null),
                'longitude' => $request->input('longitude', $data['longitude'] ?? null),
                'can_ship' => $request->input('can_ship', $data['canShip'] ?? false),
                'shipping_cost' => $request->input('shipping_cost', $data['shippingCost'] ?? null),
                'status' => 'active', // Set to active when submitted
            ]);

            // Save category-specific custom fields
            $customFields = $request->input('customFields', $request->input('attributes', $data['customFields'] ?? $data['attributes'] ?? []));
            if (!empty($customFields)) {
                // Load category relationship to access parent category
                $ad->load('category');

                foreach ($customFields as $slug => $value) {
                    if ($value !== null && $value !== '') {
                        try {
                            $ad->setAttributeValue($slug, $value);
                        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                            // Log the error but continue with other custom fields
                            logger()->warning("Custom field '{$slug}' not found for ad {$ad->id}: " . $e->getMessage());
                            // Skip this custom field instead of failing the entire ad creation
                            continue;
                        }
                    }
                }
            }

            // Move and save images
            $images = $data['images'] ?? [];
            if (!empty($images)) {
                foreach ($images as $index => $imageData) {
                    if (isset($imageData['path'])) {
                        // Move from draft to permanent location
                        $oldPath = $imageData['path'];
                        $newPath = 'ads/' . $ad->id . '/' . basename($oldPath);

                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->move($oldPath, $newPath);
                            $variants = $this->generateAdImageVariants($newPath);

                            $ad->images()->create([
                                'image_path' => $newPath,
                                'image_url' => Storage::url($newPath),
                                'main_image_path' => $variants['main_image_path'],
                                'detail_image_path' => $variants['detail_image_path'],
                                'thumb_image_path' => $variants['thumb_image_path'],
                                'mobile_thumb_image_path' => $variants['mobile_thumb_image_path'],
                                'is_primary' => $index === 0,
                                'sort_order' => $index,
                                'file_size' => $imageData['size'] ?? null,
                                'mime_type' => $imageData['mime_type'] ?? mime_content_type(Storage::disk('public')->path($newPath)),
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            if ($user instanceof \App\Models\User) {
                $adTitle = (string) ($ad->title ?? 'Your ad');
                $this->userNotificationService->sendAdActivated($user, $adTitle, $ad);
            }

            // Clear draft session
            $request->session()->forget('ad_draft');

            return response()->json([
                'success' => true,
                'ad_id' => $ad->id,
                'ad_slug' => $ad->slug,
                'message' => 'Ad created successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            logger( 'error', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create ad: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Build role-based ad image variants with fallback to original path.
     *
     * @return array{main_image_path: string, detail_image_path: string, thumb_image_path: string, mobile_thumb_image_path: string}
     */
    private function generateAdImageVariants(string $sourcePath): array
    {
        $variants = [
            'main_image_path' => $sourcePath,
            'detail_image_path' => $sourcePath,
            'thumb_image_path' => $sourcePath,
            'mobile_thumb_image_path' => $sourcePath,
        ];

        $disk = Storage::disk('public');
        if (! $disk->exists($sourcePath)) {
            return $variants;
        }

        $roles = [
            'main' => 'ads_main',
            'detail' => 'ads_detail',
            'thumb' => 'ads_thumb',
            'mobile_thumb' => 'ads_mobile_thumb',
        ];

        $sourceAbsolutePath = $disk->path($sourcePath);
        $pathInfo = pathinfo($sourcePath);
        $dir = $pathInfo['dirname'] ?? '';
        $baseName = $pathInfo['filename'] ?? 'image';
        $extension = strtolower($pathInfo['extension'] ?? 'webp');

        foreach ($roles as $role => $settingsType) {
            $targetWidth = MediaSettingsHelper::getMaxWidth($settingsType);
            $targetHeight = MediaSettingsHelper::getMaxHeight($settingsType);
            $targetBytes = MediaSettingsHelper::getTargetMaxBytes($settingsType);
            $variantRelativePath = trim(
                $dir.'/'.$baseName.'_'.$role.'_'.$targetWidth.'x'.$targetHeight.'.'.$extension,
                '/'
            );
            $variantAbsolutePath = $disk->path($variantRelativePath);

            try {
                if (! @copy($sourceAbsolutePath, $variantAbsolutePath)) {
                    throw new \RuntimeException("Failed to copy source image for {$role} variant.");
                }

                $processedAbsolutePath = $this->imageUploadService->compressImage(
                    $variantAbsolutePath,
                    $targetBytes,
                    $targetWidth,
                    $targetHeight,
                    $extension
                );

                $resolvedRelativePath = $this->publicDiskAbsoluteToRelativePath($processedAbsolutePath);
                if ($resolvedRelativePath !== null && $disk->exists($resolvedRelativePath)) {
                    $variants[$role.'_image_path'] = $resolvedRelativePath;
                    continue;
                }

                if ($disk->exists($variantRelativePath)) {
                    $variants[$role.'_image_path'] = $variantRelativePath;
                }
            } catch (\Throwable $e) {
                Log::warning('Ad image variant generation failed; using original image.', [
                    'source_path' => $sourcePath,
                    'role' => $role,
                    'error' => $e->getMessage(),
                ]);
                $variants[$role.'_image_path'] = $sourcePath;
            }
        }

        return $variants;
    }

    /**
     * Convert public disk absolute path to disk-relative path.
     */
    private function publicDiskAbsoluteToRelativePath(string $absolutePath): ?string
    {
        $diskRoot = rtrim(Storage::disk('public')->path(''), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        if (str_starts_with($absolutePath, $diskRoot)) {
            return ltrim(substr($absolutePath, strlen($diskRoot)), DIRECTORY_SEPARATOR);
        }

        return null;
    }

    /**
     * Deactivate an ad (set status to inactive). Only the owner can deactivate.
     * Returns redirect for Inertia (router.patch); page reloads with updated data.
     */
    public function deactivate(Request $request, Ad $ad)
    {
        if ((int) $ad->user_id != (int) Auth::id()) {
            if ($request->header('X-Inertia')) {
                return redirect()->back()->withErrors(['message' => 'Unauthorized']);
            }
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        if ($ad->status === 'inactive') {
            return redirect()->back()->with('success', 'Ad is already inactive');
        }
        $updated = DB::table('ads')
            ->where('id', $ad->id)
            ->where('user_id', Auth::id())
            ->update(['status' => 'inactive', 'updated_at' => now()]);
        if ($updated === 0) {
            if ($request->header('X-Inertia')) {
                return redirect()->back()->withErrors(['message' => 'Update failed']);
            }
            return response()->json(['success' => false, 'message' => 'Update failed'], 500);
        }
        return redirect()->back()->with('success', 'Ad deactivated');
    }

    /**
     * Activate an ad (set status to active). Only the owner can activate.
     * Respects plan limit: e.g. free plan allows only one active ad.
     */
    public function activate(Request $request, Ad $ad)
    {
        Log::info('AdController@activate start', [
            'ad_id' => $ad->id,
            'ad_status' => $ad->status,
            'ad_user_id' => $ad->user_id,
            'auth_user_id' => Auth::id(),
        ]);

        if ((int) $ad->user_id !== (int) Auth::id()) {
            Log::warning('AdController@activate unauthorized', [
                'ad_id' => $ad->id,
                'ad_user_id' => $ad->user_id,
                'auth_user_id' => Auth::id(),
            ]);
            if ($request->header('X-Inertia')) {
                return redirect()->back()->withErrors(['message' => 'Unauthorized']);
            }
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        if ($ad->status === 'active') {
            Log::info('AdController@activate skipped, already active', ['ad_id' => $ad->id]);
            return redirect()->back()->with('success', 'Ad is already active');
        }
        $user = Auth::user();
        if (! $this->subscriptionLimitService->canCreateAd($user)) {
            $limits = $this->subscriptionLimitService->getAdLimits($user);
            $maxPosts = $limits['posts_per_account'] ?? 1;
            $message = "Your plan allows up to {$maxPosts} active ad(s). Deactivate an ad first or upgrade for more.";
            Log::warning('AdController@activate blocked by plan limit', [
                'ad_id' => $ad->id,
                'user_id' => $user?->id,
                'max_posts' => $maxPosts,
            ]);
            if ($request->header('X-Inertia')) {
                return redirect()->back()->withErrors(['message' => $message]);
            }
            return response()->json(['success' => false, 'message' => $message], 403);
        }
        $updated = DB::table('ads')
            ->where('id', $ad->id)
            ->where('user_id', Auth::id())
            ->update(['status' => 'active', 'updated_at' => now()]);

        Log::info('AdController@activate DB update result', [
            'ad_id' => $ad->id,
            'updated_rows' => $updated,
        ]);

        if ($updated === 0) {
            if ($request->header('X-Inertia')) {
                return redirect()->back()->withErrors(['message' => 'Update failed']);
            }
            return response()->json(['success' => false, 'message' => 'Update failed'], 500);
        }
        if ($user instanceof \App\Models\User) {
            $adTitle = (string) ($ad->title ?? 'Your ad');
            Log::info('AdController@activate sending ad_activated notification', [
                'ad_id' => $ad->id,
                'user_id' => $user->id,
                'account_updates_email_enabled' => $user->wantsNotification('account_updates', 'email'),
                'account_updates_push_enabled' => $user->wantsNotification('account_updates', 'push'),
            ]);
            $this->userNotificationService->sendAdActivated($user, $adTitle, $ad);
            Log::info('AdController@activate sendAdActivated dispatched', [
                'ad_id' => $ad->id,
                'user_id' => $user->id,
            ]);
        }
        return redirect()->back()->with('success', 'Ad activated');
    }

    /**
     * Send contact message to ad seller.
     */
    public function contactSeller(Request $request, Ad $ad)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
            'notify' => 'boolean',
        ]);

        $user = Auth::user();
        $seller = $ad->user;

        if (!$seller || (int) $seller->id === (int) ($user?->id)) {
            return response()->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $senderEmail = $user?->email ?? $request->input('sender_email', '');
        $senderName = $user?->name ?? $request->input('sender_name', 'Guest');

        if (empty($senderEmail)) {
            return response()->json(['success' => false, 'message' => 'Please log in or provide your email'], 422);
        }

        try {
            AdContactMessage::create([
                'ad_id' => $ad->id,
                'seller_id' => $seller->id,
                'sender_user_id' => $user?->id,
                'sender_email' => $senderEmail,
                'sender_name' => $senderName,
                'message' => $request->message,
                'notify' => (bool) $request->input('notify', true),
            ]);

            // Send email to seller
            try {
                Mail::send([], [], function ($m) use ($seller, $senderName, $senderEmail, $ad, $request) {
                    $m->to($seller->email)
                        ->subject('New message about your ad: ' . ($ad->title ?? 'Ad'))
                        ->html(
                            '<p><strong>' . e($senderName) . '</strong> (' . e($senderEmail) . ') sent you a message:</p>'
                            . '<p>' . nl2br(e($request->message)) . '</p>'
                            . '<p><small>Reply to: ' . e($senderEmail) . '</small></p>'
                        );
                });
            } catch (\Throwable $e) {
                Log::warning('Ad contact email failed: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Message sent to seller']);
        } catch (\Throwable $e) {
            Log::warning('Ad contact message failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to send message'], 500);
        }
    }
}
