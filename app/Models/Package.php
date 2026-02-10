<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'type',
        'slug',
        'title',
        'icon',
        'short_description',
        'description',
        'duration_value',
        'duration_type',
        'price',
        'currency',
        'country_id',
        'is_ribbon',
        'ribbon_color',
        'status',
        'sort_order',
        'recommended',
        'items_in_list',
        'number_of_item_display',
        'boost_options',
        'is_spotlight',
    ];

    protected $casts = [
        'type' => 'integer',
        'duration_value' => 'integer',
        'price' => 'decimal:2',
        'is_ribbon' => 'boolean',
        'status' => 'integer',
        'sort_order' => 'integer',
        'recommended' => 'boolean',
        'number_of_item_display' => 'integer',
        'boost_options' => 'array',
        'is_spotlight' => 'boolean',
    ];

    /**
     * Get the country that owns this package (for simple packages).
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get package options (for simple packages with multiple duration/price combinations).
     */
    public function options(): HasMany
    {
        return $this->hasMany(PackageOption::class)->orderBy('sort_order');
    }

    /**
     * Get all ads that have this package.
     */
    public function ads(): BelongsToMany
    {
        return $this->belongsToMany(Ad::class, 'ad_package')
            ->withPivot('starts_at', 'expires_at')
            ->withTimestamps();
    }

    /**
     * Get simple packages included in this promotion package.
     */
    public function simplePackages(): BelongsToMany
    {
        return $this->belongsToMany(
            Package::class,
            'promotion_package',
            'package_id',
            'simple_package_id'
        )
            ->withPivot('package_option_id', 'sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    /**
     * Get promotion packages that include this simple package.
     */
    public function promotionPackages(): BelongsToMany
    {
        return $this->belongsToMany(
            Package::class,
            'promotion_package',
            'simple_package_id',
            'package_id'
        )
            ->withPivot('duration_value', 'duration_type', 'sort_order')
            ->withTimestamps();
    }


    /**
     * Scope a query to only include simple packages (type = 0).
     */
    public function scopeSimple($query)
    {
        return $query->where('type', 0);
    }

    /**
     * Scope a query to only include promotion packages (type = 1).
     */
    public function scopePromotion($query)
    {
        return $query->where('type', 1);
    }

    /**
     * Scope a query to only include boost packages (type = 2).
     */
    public function scopeBoost($query)
    {
        return $query->where('type', 2);
    }

    /**
     * Scope a query to only include active packages (status = 1).
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope a query to only include recommended packages.
     */
    public function scopeRecommended($query)
    {
        return $query->where('recommended', true);
    }

    /**
     * Scope a query to order by sort_order (highest first).
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'desc');
    }

    /**
     * Check if this is a simple package (type = 0).
     */
    public function isSimple(): bool
    {
        return $this->type === 0;
    }

    /**
     * Check if this is a promotion package (type = 1).
     */
    public function isPromotion(): bool
    {
        return $this->type === 1;
    }

    /**
     * Check if this is a boost package (type = 2).
     */
    public function isBoost(): bool
    {
        return $this->type === 2;
    }

    /**
     * Check if package is active.
     */
    public function isActive(): bool
    {
        return $this->status === 1;
    }

    /**
     * Check if this is a free/basic package (price is 0 or null).
     */
    public function isFree(): bool
    {
        return $this->price == 0.00 || $this->price === null;
    }

    /**
     * Get formatted price with currency.
     */
    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return 'Free';
        }
        return number_format((float) $this->price, 2) . ' ' . ($this->currency ?? 'PKR');
    }

    /**
     * Get total price of all included simple packages (for promotion packages).
     * This represents the original/cut price before discount.
     */
    public function getTotalSimplePackagesPriceAttribute(): float
    {
        if (!$this->isPromotion() || !$this->relationLoaded('simplePackages')) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($this->simplePackages as $simplePackage) {
            if ($simplePackage->pivot->package_option_id) {
                $option = \App\Models\PackageOption::find($simplePackage->pivot->package_option_id);
                if ($option) {
                    $total += $option->price;
                }
            }
        }

        return $total;
    }

    /**
     * Get formatted total price of simple packages (cut price).
     */
    public function getFormattedTotalSimplePackagesPriceAttribute(): string
    {
        $total = $this->total_simple_packages_price;
        if ($total == 0) {
            return '0.00 PKR';
        }
        
        // Get currency from first simple package option
        $currency = 'PKR';
        if ($this->isPromotion() && $this->relationLoaded('simplePackages')) {
            foreach ($this->simplePackages as $simplePackage) {
                if ($simplePackage->pivot->package_option_id) {
                    $option = \App\Models\PackageOption::find($simplePackage->pivot->package_option_id);
                    if ($option) {
                        $currency = $option->currency;
                        break;
                    }
                }
            }
        }
        
        return number_format($total, 2) . ' ' . $currency;
    }

    /**
     * Get the actual promotion price (discounted price).
     * For promotion packages, this is the price set by admin.
     * For simple packages, this returns the package price.
     */
    public function getActualPriceAttribute(): ?float
    {
        return $this->price;
    }

    /**
     * Get formatted actual price (promotion price).
     */
    public function getFormattedActualPriceAttribute(): string
    {
        if ($this->actual_price === null) {
            return 'Free';
        }
        return number_format((float) $this->actual_price, 2) . ' ' . ($this->currency ?? 'PKR');
    }

    /**
     * Check if promotion package has a discount.
     */
    public function hasDiscount(): bool
    {
        if (!$this->isPromotion()) {
            return false;
        }

        $totalSimplePrice = $this->total_simple_packages_price;
        return $this->price !== null && $this->price < $totalSimplePrice && $totalSimplePrice > 0;
    }

    /**
     * Get discount amount (difference between total simple packages price and promotion price).
     */
    public function getDiscountAmountAttribute(): float
    {
        if (!$this->hasDiscount()) {
            return 0.0;
        }

        return $this->total_simple_packages_price - ($this->price ?? 0);
    }

    /**
     * Get formatted discount amount.
     */
    public function getFormattedDiscountAmountAttribute(): string
    {
        $discount = $this->discount_amount;
        if ($discount == 0) {
            return '0.00 PKR';
        }
        
        return number_format($discount, 2) . ' ' . ($this->currency ?? 'PKR');
    }

    /**
     * Get display name (title).
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->title ?? '';
    }

    /**
     * Get formatted duration string.
     */
    public function getFormattedDurationAttribute(): ?string
    {
        if (!$this->duration_value || !$this->duration_type) {
            return null;
        }

        $plural = $this->duration_value > 1 ? 's' : '';
        return $this->duration_value . ' ' . ucfirst($this->duration_type) . $plural;
    }

    /**
     * Convert duration to days based on duration_type.
     */
    public function getDurationInDaysAttribute(): ?int
    {
        if (!$this->duration_value || !$this->duration_type) {
            return null;
        }

        $days = match ($this->duration_type) {
            'day' => $this->duration_value,
            'week' => $this->duration_value * 7,
            'month' => $this->duration_value * 30, // Approximate
            'year' => $this->duration_value * 365, // Approximate
            default => null,
        };

        return $days;
    }

    /**
     * Get duration in days for a given value and type.
     */
    public static function convertToDays(int $value, string $type): ?int
    {
        return match ($type) {
            'day' => $value,
            'week' => $value * 7,
            'month' => $value * 30, // Approximate
            'year' => $value * 365, // Approximate
            default => null,
        };
    }

    /**
     * Calculate total price for multiple package options.
     * 
     * @param array $packageOptions Array of ['package_id' => int, 'option_id' => int]
     * @param array $promotionPackages Array of promotion package IDs
     * @return float Total price
     */
    public static function calculateTotalPrice(array $packageOptions = [], array $promotionPackages = []): float
    {
        $total = 0.0;

        // Calculate total from simple package options
        foreach ($packageOptions as $pkgOption) {
            if (isset($pkgOption['package_id']) && isset($pkgOption['option_id'])) {
                $option = PackageOption::find($pkgOption['option_id']);
                if ($option) {
                    $total += (float) $option->price;
                }
            }
        }

        // Calculate total from promotion packages
        foreach ($promotionPackages as $packageId) {
            $package = static::find($packageId);
            if ($package && $package->isPromotion()) {
                $total += (float) ($package->price ?? 0);
            }
        }

        return $total;
    }

    /**
     * Get price for a specific package option.
     * 
     * @param int $packageId
     * @param int $optionId
     * @return float|null
     */
    public static function getOptionPrice(int $packageId, int $optionId): ?float
    {
        $package = static::find($packageId);
        if (!$package || !$package->isSimple()) {
            return null;
        }

        $option = PackageOption::where('package_id', $packageId)
            ->where('id', $optionId)
            ->first();

        return $option ? (float) $option->price : null;
    }
}
