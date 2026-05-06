<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\UserResetPassword;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'password',
        'username',
        'form_of_address',
        'birthday',
        'company_name',
        'profile_image',
        'about',
        'imprint',
        'display_european_dispute',
        'share_favorites',
        'last_activity_at',
        'notification_settings',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected $appends = ['profile_image_url'];

    public function getProfileImageUrlAttribute(): ?string
    {
        if (empty($this->profile_image)) {
            return null;
        }
        if (preg_match('/^https?:\/\//i', $this->profile_image) === 1) {
            return $this->profile_image;
        }
        $version = $this->updated_at?->timestamp ?? time();
        $url = '/storage/'.ltrim($this->profile_image, '/');

        return $url.'?v='.$version;
    }

    /**
     * Find a user by email (with common case variants) or username.
     */
    public static function firstByEmailOrUsername(string $value): ?self
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        $lower = Str::lower($trimmed);

        return static::query()
            ->where(function (Builder $q) use ($trimmed, $lower): void {
                $q->where('email', $trimmed)
                    ->orWhere('email', $lower)
                    ->orWhere('username', $trimmed)
                    ->orWhere('username', $lower);
            })
            ->first();
    }

    /**
     * @return HasMany<MagicLinkToken, $this>
     */
    public function magicLinkTokens(): HasMany
    {
        return $this->hasMany(MagicLinkToken::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'notification_settings' => 'array',
        ];
    }

    /**
     * Default notification preferences (category => [ push => bool, email => bool ]).
     *
     * @return array<string, array{push: bool, email: bool}>
     */
    public static function defaultNotificationSettings(): array
    {
        return [
            'messages' => ['push' => true, 'email' => true],
            'newsletter' => ['push' => true, 'email' => true],
            'account_updates' => ['push' => true, 'email' => true],
            'user_reviews' => ['push' => false, 'email' => true],
        ];
    }

    /**
     * Get merged notification settings (saved + defaults).
     *
     * @return array<string, array{push: bool, email: bool}>
     */
    public function getNotificationSettings(): array
    {
        $defaults = self::defaultNotificationSettings();
        $saved = $this->notification_settings ?? [];
        $merged = [];
        foreach ($defaults as $category => $channels) {
            $merged[$category] = [
                'push' => $saved[$category]['push'] ?? $channels['push'],
                'email' => $saved[$category]['email'] ?? $channels['email'],
            ];
        }

        return $merged;
    }

    /**
     * The channel on which broadcast notifications are sent.
     * All push notifications use this channel: App.Models.User.{id}
     */
    public function receivesBroadcastNotificationsOn(object $notification): string
    {
        return 'App.Models.User.'.$this->getKey();
    }

    /**
     * Check if user wants a given channel for a category (e.g. 'messages', 'push').
     */
    public function wantsNotification(string $category, string $channel): bool
    {
        $settings = $this->getNotificationSettings();

        return (bool) ($settings[$category][$channel] ?? true);
    }

    /**
     * Get all ads created by the user.
     */
    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    /**
     * Get all wishlisted ads.
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Check if user has wishlisted a specific ad.
     */
    public function hasWishlisted(int $adId): bool
    {
        return $this->wishlists()->where('ad_id', $adId)->exists();
    }

    /**
     * Get the user's wallet.
     */
    public function wallet(): HasOne
    {
        return $this->hasOne(Wallet::class);
    }

    /**
     * Get the user's address.
     */
    public function address(): HasOne
    {
        return $this->hasOne(UserAddress::class)->latestOfMany('updated_at');
    }

    /**
     * Get the categories that should be displayed on the user's profile.
     */
    public function profileCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'user_profile_categories', 'user_id', 'category_id')
            ->withTimestamps();
    }

    /**
     * Get all user subscriptions.
     */
    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Get the user's cart items.
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Get the user's orders.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the user's search alerts.
     */
    public function searchAlerts(): HasMany
    {
        return $this->hasMany(SearchAlert::class);
    }

    /**
     * Get the active user subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(UserSubscription::class)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->latest();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows', 'follower_id', 'following_id')->withTimestamps();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_follows', 'following_id', 'follower_id')->withTimestamps();
    }

    public function isFollowedBy(?int $userId): bool
    {
        if ($userId === null) {
            return false;
        }

        return $this->followers()->wherePivot('follower_id', $userId)->exists();
    }

    /**
     * Whether the user is considered online (active within the last N minutes).
     */
    public function isOnline(int $withinMinutes = 5): bool
    {
        if ($this->last_activity_at === null) {
            return false;
        }

        return $this->last_activity_at->gte(now()->subMinutes($withinMinutes));
    }

    /**
     * Conversations where user is participant (user1 or user2).
     */
    public function conversationsAsUser1(): HasMany
    {
        return $this->hasMany(Conversation::class, 'user1_id');
    }

    public function conversationsAsUser2(): HasMany
    {
        return $this->hasMany(Conversation::class, 'user2_id');
    }

    public function conversationPivots(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user')
            ->withPivot(['is_starred', 'is_archived', 'last_read_at'])
            ->withTimestamps();
    }

    /**
     * Send the password reset notification using the branded HTML template.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new UserResetPassword($token));
    }
}
