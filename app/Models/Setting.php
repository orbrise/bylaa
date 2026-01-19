<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'is_array',
    ];

    protected $casts = [
        'is_array' => 'boolean',
    ];

    /**
     * Get a setting value by key.
     * Uses SettingsHelper for caching.
     */
    public static function get(string $key, $default = null)
    {
        return \App\Helpers\SettingsHelper::get($key, $default);
    }

    /**
     * Set a setting value by key.
     * Uses SettingsHelper for caching.
     */
    public static function set(string $key, $value, bool $isArray = false): void
    {
        \App\Helpers\SettingsHelper::set($key, $value, $isArray);
    }

    /**
     * Get the decoded value attribute.
     */
    public function getDecodedValueAttribute()
    {
        if ($this->is_array && $this->value) {
            return json_decode($this->value, true);
        }

        return $this->value;
    }
}
