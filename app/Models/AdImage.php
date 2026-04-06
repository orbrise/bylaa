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

    protected $appends = ['image_url'];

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
        $path = $this->attributes['image_path'] ?? null;
        if ($path && $path !== 'pending' && ! str_starts_with($path, 'http')) {
            return '/storage/'.ltrim(str_replace('\\', '/', $path), '/');
        }

        if ($value) {
            return $value;
        }

        if ($path) {
            return \Illuminate\Support\Facades\Storage::url($path);
        }

        return null;
    }
}
