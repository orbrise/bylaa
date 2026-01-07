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
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        // If is_array is true, decode JSON value
        if ($setting->is_array && $setting->value) {
            return json_decode($setting->value, true);
        }

        return $setting->value;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, $value, bool $isArray = false): void
    {
        // Auto-detect if value is an array
        if (is_array($value)) {
            $isArray = true;
            $value = json_encode($value);
        }

        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'is_array' => $isArray,
            ]
        );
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
