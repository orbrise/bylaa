<?php

namespace App\Helpers;

use App\Models\Country;
use App\Models\Setting;
use App\Services\VersionedCache;

class SettingsHelper
{
    /** Cache duration in seconds (24 hours). */
    const CACHE_DURATION = 86400;

    /**
     * Per-request memo so repeated SettingsHelper::get(...) calls in the same
     * request don't even hit the cache store. Cleared automatically at end of request.
     *
     * @var array<string, mixed>|null
     */
    private static ?array $memo = null;

    /**
     * Load all settings (cached). One Redis read per request — repeated lookups
     * within the same request are served from the static $memo.
     */
    public static function loadAll(): array
    {
        if (self::$memo !== null) {
            return self::$memo;
        }

        $cache = app(VersionedCache::class);

        return self::$memo = $cache->remember(
            VersionedCache::DOMAIN_SETTINGS,
            'all',
            self::CACHE_DURATION,
            static function (): array {
                $settings = Setting::all(['key', 'value', 'is_array']);
                $result = [];

                foreach ($settings as $setting) {
                    $value = $setting->value;
                    if ($setting->is_array && $value) {
                        $value = json_decode($value, true);
                    }
                    $result[$setting->key] = $value;
                }

                return $result;
            }
        );
    }

    /**
     * Get a setting value by key. Hits the in-request memo first, then VersionedCache.
     *
     * @param  mixed  $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        $all = self::loadAll();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /**
     * Set a setting value by key. The Setting model observer bumps the
     * 'settings' version so the next read rebuilds.
     *
     * @param  mixed  $value
     */
    public static function set(string $key, $value, bool $isArray = false): void
    {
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

        self::clearCache();
    }

    /**
     * Delete a setting by key.
     */
    public static function delete(string $key): void
    {
        Setting::where('key', $key)->delete();
        self::clearCache();
    }

    /**
     * Drop the cached settings payload (constant-time version bump).
     */
    public static function clearCache(): void
    {
        self::$memo = null;
        app(VersionedCache::class)->bump(VersionedCache::DOMAIN_SETTINGS);
    }

    /**
     * Get default currency.
     * Falls back to 'PKR' if not set.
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
     */
    public static function has(string $key): bool
    {
        $allSettings = self::loadAll();

        return isset($allSettings[$key]);
    }

    /**
     * Get multiple settings at once.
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

    /**
     * Contact email shown in footers (admin Website settings).
     */
    public static function getContactEmail(): string
    {
        $v = trim((string) self::get('email', ''));

        if ($v !== '') {
            return $v;
        }

        $fallback = trim((string) config('mail.support_email', 'support@bylaa.com'));

        return $fallback !== '' ? $fallback : 'support@bylaa.com';
    }

    /**
     * Contact phone as entered in admin (display string).
     */
    public static function getContactPhoneDisplay(): string
    {
        $v = trim((string) self::get('phone', ''));

        if ($v !== '') {
            return $v;
        }

        return (string) config('app.support_phone', '+971 50 000 0000');
    }

    /**
     * Digits-only international number for wa.me and tel links.
     */
    public static function getContactPhoneDigits(): string
    {
        $raw = trim((string) self::get('phone', ''));
        if ($raw !== '') {
            return (string) preg_replace('/\D+/', '', $raw);
        }

        $fallbackDisplay = trim((string) config('app.support_phone', ''));
        if ($fallbackDisplay !== '') {
            $digits = (string) preg_replace('/\D+/', '', $fallbackDisplay);

            return $digits;
        }

        $tel = (string) config('app.support_phone_tel', 'tel:+971500000000');

        return (string) preg_replace('/\D+/', '', $tel);
    }

    public static function getContactPhoneTelHref(): string
    {
        $digits = self::getContactPhoneDigits();
        if ($digits !== '') {
            return 'tel:+'.$digits;
        }

        return (string) config('app.support_phone_tel', 'tel:+971500000000');
    }

    public static function getWhatsappSupportUrl(): string
    {
        $digits = self::getContactPhoneDigits();
        if ($digits !== '') {
            return 'https://wa.me/'.$digits;
        }

        return (string) config('app.whatsapp_support_url', 'https://wa.me/971500000000');
    }

    /**
     * Default contact block for transactional HTML emails.
     *
     * @return array{supportEmail: string, supportPhone: string, supportPhoneTel: string, whatsappSupportUrl: string}
     */
    public static function mailContactDefaults(): array
    {
        return [
            'supportEmail' => self::getContactEmail(),
            'supportPhone' => self::getContactPhoneDisplay(),
            'supportPhoneTel' => self::getContactPhoneTelHref(),
            'whatsappSupportUrl' => self::getWhatsappSupportUrl(),
        ];
    }
}
