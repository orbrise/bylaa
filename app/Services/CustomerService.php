<?php

namespace App\Services;

use App\Helpers\MediaSettingsHelper;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CustomerService
{
    /**
     * Update user account information
     */
    public function updateAccount(array $data): User
    {
        $user = Auth::user();
        
        $updateData = [];
        
        if (isset($data['form_of_address'])) {
            $updateData['form_of_address'] = $data['form_of_address'];
        }
        
        if (isset($data['first_name']) || isset($data['last_name'])) {
            $firstName = $data['first_name'] ?? $this->getFirstName($user->name);
            $lastName = $data['last_name'] ?? $this->getLastName($user->name);
            $updateData['name'] = trim($firstName . ' ' . $lastName);
        }
        
        if (isset($data['birthday'])) {
            $updateData['birthday'] = $data['birthday'];
        }
        
        if (isset($data['company_name'])) {
            $updateData['company_name'] = $data['company_name'];
        }
        
        $user->update($updateData);
        
        return $user->fresh();
    }
    
    /**
     * Update user password
     */
    public function updatePassword(string $currentPassword, string $newPassword): bool
    {
        $user = Auth::user();
        
        if (!Hash::check($currentPassword, $user->password)) {
            throw new \Exception('Current password is incorrect.');
        }
        
        $user->update([
            'password' => Hash::make($newPassword),
        ]);
        
        return true;
    }
    
    /**
     * Update user profile information
     */
    public function updateProfile(array $data): User
    {
        $user = Auth::user();
        
        $updateData = [];
        
        if (isset($data['about'])) {
            $updateData['about'] = $data['about'];
        }
        
        if (isset($data['imprint'])) {
            $updateData['imprint'] = $data['imprint'];
        }
        
        if (isset($data['display_european_dispute'])) {
            $updateData['display_european_dispute'] = $data['display_european_dispute'];
        }
        
        if (isset($data['share_favorites'])) {
            $updateData['share_favorites'] = $data['share_favorites'];
        }
        
        $user->update($updateData);
        
        return $user->fresh();
    }
    
    /**
     * Upload and update profile image
     */
    public function uploadProfileImage(UploadedFile $file): array
    {
        $user = Auth::user();
        $oldProfileImage = $user->profile_image;
        $originalBytes = (int) ($file->getSize() ?: 0);
        
        // Validate against admin-configured extensions with MIME fallback support (HEIC/HEIF included).
        $allowedExtensions = MediaSettingsHelper::getAllowedMimesList('profiles');
        $mime = strtolower((string) $file->getMimeType());
        $originalExtension = strtolower((string) $file->getClientOriginalExtension());
        if (! $this->isAllowedImageUpload($mime, $originalExtension, $allowedExtensions)) {
            throw new \Exception('Invalid file type. Allowed types are set in admin image settings.');
        }
        
        $maxSizeMb = MediaSettingsHelper::getMaxSizeMb('profiles');
        if ($file->getSize() > $maxSizeMb * 1024 * 1024) {
            throw new \Exception("File size exceeds maximum allowed size of {$maxSizeMb}MB.");
        }

        // Store with source extension first, then try to convert to WebP during processing.
        // This avoids broken files when WebP conversion is unavailable for HEIC/HEIF.
        $ext = $originalExtension !== '' ? $originalExtension : 'jpg';
        $filename = 'profile_' . $user->id . '_' . Str::uuid()->toString() . '.' . $ext;
        
        $targetBytes = MediaSettingsHelper::getTargetMaxBytes('profiles') ?? (500 * 1024);
        $targetWidth = MediaSettingsHelper::getMaxWidth('profiles');
        $targetHeight = MediaSettingsHelper::getMaxHeight('profiles');
        if (config('app.debug') || filter_var(\App\Helpers\SettingsHelper::get('image_compression_debug', false), FILTER_VALIDATE_BOOLEAN)) {
            Log::debug('Profile image upload params', [
                'user_id' => $user->id,
                'mime' => $mime,
                'original_bytes' => $file->getSize(),
                'target_bytes' => $targetBytes,
                'target_width' => $targetWidth,
                'target_height' => $targetHeight,
                'filename' => $filename,
            ]);
        }
        $path = app(ImageUploadService::class)->upload(
            $file,
            'profiles',
            'public',
            $filename,
            true,
            $targetBytes,
            $targetWidth,
            $targetHeight,
            'webp'
        );
        if ($path === false) {
            throw new \Exception('Failed to save profile image. Check storage permissions: storage/app/public/profiles');
        }

        $fullPath = Storage::disk('public')->path($path);
        $finalSizeBytes = @filesize($fullPath) ?: 0;
        if (config('app.debug') || filter_var(\App\Helpers\SettingsHelper::get('image_compression_debug', false), FILTER_VALIDATE_BOOLEAN)) {
            Log::debug('Profile image upload result', [
                'user_id' => $user->id,
                'path' => $path,
                'final_bytes' => $finalSizeBytes,
                'target_bytes' => $targetBytes,
            ]);
        }
        $warning = null;
        if ($finalSizeBytes > $targetBytes) {
            $targetKb = (int) ceil($targetBytes / 1024);
            $finalKb = (int) ceil($finalSizeBytes / 1024);
            $originalKb = (int) ceil($originalBytes / 1024);
            if ($originalBytes > 0 && $finalSizeBytes < $originalBytes) {
                $warning = "Could not reach {$targetKb}KB, but image was optimized from {$originalKb}KB to {$finalKb}KB.";
            } else {
                $warning = "Could not compress under {$targetKb}KB. Uploaded image is {$finalKb}KB.";
            }
        }
        
        // Delete previous file only after new file is persisted, and never delete the newly saved file.
        if ($oldProfileImage && $oldProfileImage !== $path) {
            Storage::disk('public')->delete($oldProfileImage);
        }
        
        // Update user profile image
        $user->update([
            'profile_image' => $path,
        ]);
        
        // Refresh user model to get updated data
        $user->refresh();
        
        return [
            'url' => $user->profile_image_url,
            'warning' => $warning,
            'final_kb' => (int) ceil($finalSizeBytes / 1024),
            'target_kb' => (int) ceil($targetBytes / 1024),
        ];
    }

    /**
     * @param  list<string>  $allowedExtensions
     */
    private function isAllowedImageUpload(string $mime, string $extension, array $allowedExtensions): bool
    {
        if ($extension !== '' && in_array($extension, $allowedExtensions, true)) {
            return true;
        }

        foreach ($allowedExtensions as $allowedExtension) {
            if (in_array($mime, $this->mimeTypesForExtension($allowedExtension), true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private function mimeTypesForExtension(string $extension): array
    {
        return match (strtolower($extension)) {
            'jpeg', 'jpg' => ['image/jpeg', 'image/jpg', 'image/pjpeg'],
            'png' => ['image/png', 'image/x-png'],
            'gif' => ['image/gif'],
            'webp' => ['image/webp'],
            'svg' => ['image/svg+xml'],
            'heic' => ['image/heic', 'image/heic-sequence'],
            'heif' => ['image/heif', 'image/heif-sequence'],
            default => [],
        };
    }
    
    /**
     * Save or update user address
     */
    public function saveAddress(array $data): UserAddress
    {
        $user = Auth::user();
        
        return UserAddress::updateOrCreate(
            ['user_id' => $user->id],
            [
                'street' => $data['street'] ?? null,
                'postcode' => $data['postcode'] ?? null,
                'city' => $data['city'] ?? null,
                'website' => $data['website'] ?? null,
                'country_id' => $data['country_id'] ?? null,
                'state_id' => $data['state_id'] ?? null,
                'phone_number' => $data['phone_number'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
            ]
        );
    }
    
    /**
     * Get user address
     */
    public function getAddress(): ?UserAddress
    {
        $user = Auth::user();
        return $user->address;
    }
    
    /**
     * Check if two-factor authentication is enabled
     */
    public function isTwoFactorEnabled(): bool
    {
        $user = Auth::user();
        return $user->hasEnabledTwoFactorAuthentication();
    }
    
    /**
     * Soft delete user account
     */
    public function deleteAccount(string $password): bool
    {
        $user = Auth::user();
        
        if (!Hash::check($password, $user->password)) {
            throw new \Exception('Password is incorrect.');
        }
        
        $user->delete();
        
        return true;
    }
    
    /**
     * Get first name from full name
     */
    private function getFirstName(string $name): string
    {
        $parts = explode(' ', $name);
        return $parts[0] ?? '';
    }
    
    /**
     * Get last name from full name
     */
    private function getLastName(string $name): string
    {
        $parts = explode(' ', $name);
        array_shift($parts);
        return implode(' ', $parts);
    }

    /**
     * Get main categories (categories with no parent)
     */
    public function getMainCategories(): \Illuminate\Database\Eloquent\Collection
    {
        try {
            return Category::where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);
        } catch (\Exception $e) {
            Log::error('Error loading main categories: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get user's selected profile categories
     */
    public function getUserProfileCategories(): array
    {
        try {
            $user = Auth::user();
            return $user->profileCategories()->pluck('category_id')->toArray();
        } catch (\Exception $e) {
            Log::error('Error loading user profile categories: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Save user profile categories
     */
    public function saveProfileCategories(array $categoryIds): bool
    {
        try {
            $user = Auth::user();
            
            if (empty($categoryIds)) {
                // If no categories provided, clear all
                $user->profileCategories()->sync([]);
                return true;
            }
            
            // Validate category IDs exist and are main categories (no parent)
            $validCategoryIds = Category::where('is_active', true)
                ->whereNull('parent_id')
                ->whereIn('id', $categoryIds)
                ->pluck('id')
                ->toArray();
            
            // Log for debugging
            Log::info('Saving profile categories', [
                'user_id' => $user->id,
                'requested_ids' => $categoryIds,
                'valid_ids' => $validCategoryIds,
            ]);
            
            // Sync the categories
            $user->profileCategories()->sync($validCategoryIds);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Error saving profile categories: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'category_ids' => $categoryIds,
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Get all countries
     */
    public function getCountries(): \Illuminate\Database\Eloquent\Collection
    {
        try {
            return Country::orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'iso_code', 'slug']);
        } catch (\Exception $e) {
            Log::error('Error loading countries: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get default country (first country or from config)
     */
    public function getDefaultCountry(): ?Country
    {
        try {
            // Try to get from config first, otherwise get first country
            $defaultCountryId = config('app.default_country_id');
            if ($defaultCountryId) {
                return Country::find($defaultCountryId);
            }
            return Country::orderBy('sort_order')->first();
        } catch (\Exception $e) {
            Log::error('Error loading default country: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get states by country ID
     */
    public function getStatesByCountry(int $countryId): \Illuminate\Database\Eloquent\Collection
    {
        try {
            return State::where('country_id', $countryId)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'iso_code', 'slug', 'country_id']);
        } catch (\Exception $e) {
            Log::error('Error loading states: ' . $e->getMessage());
            return collect();
        }
    }
}

