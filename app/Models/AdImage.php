<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdImage extends Model
{
    /** @use HasFactory<\Database\Factories\AdImageFactory> */
    use HasFactory;

    protected $fillable = [
        'ad_id',
        'image_path',
        'main_image_path',
        'detail_image_path',
        'thumb_image_path',
        'mobile_thumb_image_path',
        'image_url',
        'is_primary',
        'sort_order',
        'alt_text',
        'file_size',
        'mime_type',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
        'file_size' => 'integer',
    ];

    protected $appends = [
        'image_url',
        'main_image_url',
        'detail_image_url',
        'thumb_image_url',
        'mobile_thumb_image_url',
    ];

    /**
     * Get the ad that owns the image.
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    /**
     * Get the image URL, generating it from path if not set.
     */
    public function getImageUrlAttribute($value)
    {
        if ($value) {
            return $value;
        }

        if ($this->image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->image_path);
        }

        return null;
    }

    /**
     * Get the main image URL, fallback to original image.
     */
    public function getMainImageUrlAttribute(): ?string
    {
        if ($this->main_image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->main_image_path);
        }

        return $this->image_url;
    }

    /**
     * Get the detail image URL, fallback to original image.
     */
    public function getDetailImageUrlAttribute(): ?string
    {
        if ($this->detail_image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->detail_image_path);
        }

        return $this->image_url;
    }

    /**
     * Get the thumb image URL, fallback to original image.
     */
    public function getThumbImageUrlAttribute(): ?string
    {
        if ($this->thumb_image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->thumb_image_path);
        }

        return $this->image_url;
    }

    /**
     * Get the mobile thumb image URL, fallback to thumb and original image.
     */
    public function getMobileThumbImageUrlAttribute(): ?string
    {
        if ($this->mobile_thumb_image_path) {
            return \Illuminate\Support\Facades\Storage::url($this->mobile_thumb_image_path);
        }

        return $this->thumb_image_url;
    }
}
