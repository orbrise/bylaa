<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageOption extends Model
{
    protected $fillable = [
        'package_id',
        'duration_value',
        'duration_type',
        'price',
        'currency',
        'sort_order',
    ];

    protected $casts = [
        'duration_value' => 'integer',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    /**
     * Get the package that owns this option.
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Get formatted duration string.
     */
    public function getFormattedDurationAttribute(): string
    {
        if (!$this->duration_value || !$this->duration_type) {
            return '';
        }

        $type = ucfirst($this->duration_type);
        if ($this->duration_value > 1) {
            $type .= 's';
        }

        return $this->duration_value . ' ' . $type;
    }

    /**
     * Get duration in days.
     */
    public function getDurationInDaysAttribute(): int
    {
        if (!$this->duration_value || !$this->duration_type) {
            return 0;
        }

        $multipliers = [
            'day' => 1,
            'week' => 7,
            'month' => 30,
            'year' => 365,
        ];

        return $this->duration_value * ($multipliers[$this->duration_type] ?? 0);
    }

    /**
     * Get formatted price string.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2) . ' ' . $this->currency;
    }
}
