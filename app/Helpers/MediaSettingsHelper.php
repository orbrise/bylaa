<?php

namespace App\Helpers;

class MediaSettingsHelper
{
    private const DEFAULTS = [
        'general' => ['size_mb' => 10, 'max_width' => 1024, 'max_height' => 900, 'target_kb' => 500],
        'ads' => ['size_mb' => 10, 'max_width' => 1024, 'max_height' => 900, 'target_kb' => 500],
        'profiles' => ['size_mb' => 10, 'max_width' => 1024, 'max_height' => 900, 'target_kb' => 500],
        'categories' => ['size_mb' => 10, 'max_width' => 1024, 'max_height' => 900, 'target_kb' => 500],
    ];

    /** Ad image role limits inherit from ads when their own setting is unset or zero. */
    private const AD_IMAGE_ROLE_TYPES = ['ads_main', 'ads_thumb', 'ads_mobile_thumb', 'ads_detail'];

    private static function isAdImageRoleType(string $type): bool
    {
        return in_array($type, self::AD_IMAGE_ROLE_TYPES, true);
    }

    public static function getMaxSizeMb(string $type): int
    {
        if (self::isAdImageRoleType($type)) {
            $value = (int) SettingsHelper::get("image_max_size_mb_{$type}", 0);
            if ($value > 0) {
                return max(1, $value);
            }

            return self::getMaxSizeMb('ads');
        }

        $default = self::DEFAULTS[$type]['size_mb'] ?? self::DEFAULTS['general']['size_mb'];
        $value = (int) SettingsHelper::get("image_max_size_mb_{$type}", 0);
        if ($value <= 0) {
            $value = (int) SettingsHelper::get('image_max_size_mb_general', $default);
        }

        return max(1, $value);
    }

    public static function getMaxSizeKb(string $type): int
    {
        return self::getMaxSizeMb($type) * 1024;
    }

    public static function getMaxWidth(string $type): int
    {
        if (self::isAdImageRoleType($type)) {
            $value = (int) SettingsHelper::get("image_max_width_{$type}", 0);
            if ($value > 0) {
                return max(1, $value);
            }

            return self::getMaxWidth('ads');
        }

        $default = self::DEFAULTS[$type]['max_width'] ?? self::DEFAULTS['general']['max_width'];
        $value = (int) SettingsHelper::get("image_max_width_{$type}", 0);
        if ($value <= 0) {
            $value = (int) SettingsHelper::get('image_max_width_general', $default);
        }

        return max(1, $value);
    }

    public static function getMaxHeight(string $type): int
    {
        if (self::isAdImageRoleType($type)) {
            $value = (int) SettingsHelper::get("image_max_height_{$type}", 0);
            if ($value > 0) {
                return max(1, $value);
            }

            return self::getMaxHeight('ads');
        }

        $default = self::DEFAULTS[$type]['max_height'] ?? self::DEFAULTS['general']['max_height'];
        $value = (int) SettingsHelper::get("image_max_height_{$type}", 0);
        if ($value <= 0) {
            $value = (int) SettingsHelper::get('image_max_height_general', $default);
        }

        return max(1, $value);
    }

    public static function getDimensionsRule(string $type): string
    {
        return 'dimensions:max_width='.self::getMaxWidth($type).',max_height='.self::getMaxHeight($type);
    }

    public static function getFrontendLimits(): array
    {
        $types = ['general', 'ads', 'ads_main', 'ads_thumb', 'ads_mobile_thumb', 'ads_detail', 'profiles', 'categories'];
        $limits = [];
        foreach ($types as $type) {
            $limits[$type] = [
                'max_size_mb' => self::getMaxSizeMb($type),
                'max_width' => self::getMaxWidth($type),
                'max_height' => self::getMaxHeight($type),
                'target_max_kb' => self::getTargetMaxKb($type),
                'allowed_mimes' => self::getAllowedMimesList($type),
            ];
        }

        return $limits;
    }

    public static function getTargetMaxKb(string $type): ?int
    {
        if (self::isAdImageRoleType($type)) {
            $value = (int) SettingsHelper::get("image_target_max_kb_{$type}", 0);
            if ($value > 0) {
                return $value;
            }

            return self::getTargetMaxKb('ads');
        }

        $default = self::DEFAULTS[$type]['target_kb'] ?? self::DEFAULTS['general']['target_kb'];
        $value = (int) SettingsHelper::get("image_target_max_kb_{$type}", 0);
        if ($value <= 0) {
            $value = (int) SettingsHelper::get('image_target_max_kb_general', $default);
        }

        return $value > 0 ? $value : null;
    }

    public static function getTargetMaxBytes(string $type): ?int
    {
        $kb = self::getTargetMaxKb($type);

        return $kb ? $kb * 1024 : null;
    }

    /**
     * Allowed upload extensions for validation (mimes:...). Empty type-specific setting inherits general.
     *
     * @return list<string>
     */
    public static function getAllowedMimesList(string $type): array
    {
        if (self::isAdImageRoleType($type)) {
            return self::getAllowedMimesList('ads');
        }

        $keys = [
            'general' => 'image_allowed_mimes_general',
            'ads' => 'image_allowed_mimes_ads',
            'profiles' => 'image_allowed_mimes_profiles',
            'categories' => 'image_allowed_mimes_categories',
        ];
        $fallback = 'jpeg,jpg,png,gif,webp,svg,heic,heif';
        $key = $keys[$type] ?? $keys['general'];
        $raw = SettingsHelper::get($key);
        if ($type !== 'general' && ($raw === null || trim((string) $raw) === '')) {
            $raw = SettingsHelper::get('image_allowed_mimes_general', $fallback);
        }
        if ($raw === null || trim((string) $raw) === '') {
            $raw = $fallback;
        }
        $parts = preg_split('/[\s,]+/', strtolower((string) $raw), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique($parts));
    }

    public static function getAllowedMimesRule(string $type): string
    {
        return implode(',', self::getAllowedMimesList($type));
    }
}
