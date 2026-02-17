<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_active',
        'is_published',
        'is_default',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'is_default' => 'boolean',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });

        static::updating(function ($page) {
            if ($page->isDirty('title') && empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });
    }

    /**
     * Human-readable label for system pages (is_default) used in the app.
     */
    public static function usageLabelForSlug(string $slug): ?string
    {
        return match ($slug) {
            'post-ad' => 'Post Ad',
            'my-account' => 'My Account',
            'my-ads' => 'My Ads',
            'login' => 'Login',
            'register' => 'Register',
            'not-found' => '404 Page',
            'contact-us' => 'Contact Us',
            'terms-and-conditions' => 'Terms',
            'privacy-policy' => 'Privacy Policy',
            'anti-scam' => 'Anti Scam',
            'sitemap' => 'Sitemap',
            'pricing' => 'Pricing',
            'upgrade-account' => 'Upgrade Account',
            'notifications' => 'Notifications',
            'messages' => 'Messages',
            'wallet' => 'Wallet',
            'reviews' => 'Reviews',
            'settings' => 'Settings',
            'following' => 'Following',
            'cart' => 'Cart',
            'checkout' => 'Checkout',
            'search' => 'Search Ads',
            default => null,
        };
    }

    /**
     * Export title/meta for use as pageContent prop in Vue (Head + optional on-page content).
     *
     * @return array{title: string|null, description: string|null, keywords: string|null}
     */
    public function toPageContentArray(): array
    {
        return [
            'title' => $this->meta_title ?? $this->title,
            'description' => $this->meta_description,
            'keywords' => $this->meta_keywords,
        ];
    }
}
