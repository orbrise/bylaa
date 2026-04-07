<?php

namespace App\Helpers;

use App\Models\Country;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingsHelper
{
    /**
     * Cache key for all settings
     */
    const CACHE_KEY = 'app_settings_all';
    
    /**
     * Cache key prefix for individual settings
     */
    const CACHE_KEY_PREFIX = 'app_setting_';
    
    /**
     * Cache duration in minutes (24 hours)
     */
    const CACHE_DURATION = 1440;

    /**
     * Load all settings and cache them.
     * 
     * @return array
     */
    public static function loadAll(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_DURATION, function () {
            $settings = Setting::all();
            $result = [];
            
            foreach ($settings as $setting) {
                $value = $setting->value;
                
                // Decode JSON if it's an array
                if ($setting->is_array && $value) {
                    $value = json_decode($value, true);
                }
                
                $result[$setting->key] = $value;
            }
            
            return $result;
        });
    }

    /**
     * Get a setting value by key.
     * Uses cache for better performance.
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        // Try to get from cache first
        $cacheKey = self::CACHE_KEY_PREFIX . $key;
        $value = Cache::get($cacheKey);
        
        if ($value !== null) {
            return $value;
        }
        
        // If not in cache, load all settings and cache them
        $allSettings = self::loadAll();
        
        // Return the value or default
        return $allSettings[$key] ?? $default;
    }

    /**
     * Set a setting value by key.
     * Clears cache after setting.
     * 
     * @param string $key
     * @param mixed $value
     * @param bool $isArray
     * @return void
     */
    public static function set(string $key, $value, bool $isArray = false): void
    {
        // Auto-detect if value is an array
        if (is_array($value)) {
            $isArray = true;
            $value = json_encode($value);
        }

        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'is_array' => $isArray,
            ]
        );
        
        // Clear cache
        self::clearCache();
    }

    /**
     * Delete a setting by key.
     * Clears cache after deletion.
     * 
     * @param string $key
     * @return void
     */
    public static function delete(string $key): void
    {
        Setting::where('key', $key)->delete();
        self::clearCache();
    }

    /**
     * Clear all settings cache.
     * 
     * @return void
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        
        // Also clear individual setting caches
        $settings = Setting::pluck('key');
        foreach ($settings as $key) {
            Cache::forget(self::CACHE_KEY_PREFIX . $key);
        }
    }

    /**
     * Get default currency.
     * Falls back to 'PKR' if not set.
     * 
     * @return string
     */
    public static function getDefaultCurrency(): string
    {
        return self::get('currency', 'PKR');
    }

    /**
     * Get default currency.
     * Falls back to 'PKR' if not set.
     * 
     * @return string
     */
    public static function getDefaultCountry(): int
    {
        return self::get('country_id', '5');
    }
 /**
     * Get default currency.
     * Falls back to 'PKR' if not set.
     * 
     * @return string
     */
    public static function getDefaultCountryObject(): Country
    {
        $countryId = self::getDefaultCountry();
        return Country::find($countryId);
    }

    /**
     * Check if a setting exists.
     * 
     * @param string $key
     * @return bool
     */
    public static function has(string $key): bool
    {
        $allSettings = self::loadAll();
        return isset($allSettings[$key]);
    }

    /**
     * Get multiple settings at once.
     * 
     * @param array $keys
     * @param array $defaults
     * @return array
     */
    public static function getMultiple(array $keys, array $defaults = []): array
    {
        $allSettings = self::loadAll();
        $result = [];
        
        foreach ($keys as $key) {
            $result[$key] = $allSettings[$key] ?? ($defaults[$key] ?? null);
        }
        
        return $result;
    }
}

