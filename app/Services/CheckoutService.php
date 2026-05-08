<?php

namespace App\Services;

use App\Models\Ad;
use App\Models\Cart;
use App\Models\Country;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPayment;
use App\Models\Package;
use App\Models\State;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\UserSubscription;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        protected PackageService $packageService,
        protected UserNotificationService $userNotificationService
    ) {}

    /**
     * Split full name into first + remaining words (same idea as CustomerService::getFirstName / getLastName).
     *
     * @return array{first: string, last: string}
     */
    private static function splitDisplayName(?string $name): array
    {
        $trim = trim((string) $name);
        if ($trim === '') {
            return ['first' => '', 'last' => ''];
        }
        $parts = preg_split('/\s+/u', $trim, -1, PREG_SPLIT_NO_EMPTY);
        if ($parts === false || $parts === []) {
            return ['first' => '', 'last' => ''];
        }
        $first = array_shift($parts);

        return ['first' => $first, 'last' => implode(' ', $parts)];
    }

    /**
     * City label for cart/checkout product blocks. Matches listing cards (AdService `location`):
     * use `ad.city` when set; otherwise use the last comma-separated segment of `address, city`.
     */
    private function resolveAdLocationCity(?Ad $ad): ?string
    {
        if (! $ad) {
            return null;
        }
        $direct = $ad->city !== null && $ad->city !== '' ? trim((string) $ad->city) : null;
        if ($direct !== null && $direct !== '') {
            return $direct;
        }
        $loc = trim(($ad->address ?? '').', '.($ad->city ?? ''));
        $loc = trim($loc, " \t\n\r\0\x0B,");
        if ($loc === '') {
            return null;
        }
        $parts = array_values(array_filter(array_map('trim', explode(',', $loc)), fn ($p) => $p !== ''));
        if ($parts === []) {
            return null;
        }

        return $parts[count($parts) - 1];
    }

    /**
     * Session draft seed from profile + default address so navigating away still has data before JS saves.
     *
     * @param  array<string, mixed>  $pageData  Must include userContactInfo, defaultAddress from getCheckoutPageData.
     * @return array{contact_info: array<string, string>, address_info: array<string, mixed>}
     */
    public function buildCheckoutDraftSeedFromPageData(array $pageData): array
    {
        $uc = is_array($pageData['userContactInfo'] ?? null) ? $pageData['userContactInfo'] : [];
        $da = is_array($pageData['defaultAddress'] ?? null) ? $pageData['defaultAddress'] : [];

        $country = (string) ($da['country'] ?? '');
        if ($country === '') {
            $country = 'United Arab Emirates';
        }

        $contact = [
            'companyName' => (string) ($uc['companyName'] ?? $da['companyName'] ?? ''),
            'firstName' => (string) ($uc['firstName'] ?? $da['firstName'] ?? ''),
            'lastName' => (string) ($uc['lastName'] ?? $da['lastName'] ?? ''),
            'email' => (string) ($uc['email'] ?? ''),
            'phone' => (string) ($uc['phone'] ?? ''),
            'street' => (string) ($da['street'] ?? ''),
            'postcode' => (string) ($da['postcode'] ?? ''),
            'city' => (string) ($da['city'] ?? ''),
            'emirate' => (string) ($da['emirate'] ?? ''),
            'country' => $country,
        ];

        $address = [];
        if ($da !== []) {
            $address = array_merge($da, [
                'selectedAddressId' => $da['id'] ?? null,
            ]);
        }

        return [
            'contact_info' => $contact,
            'address_info' => $address,
        ];
    }

    /**
     * Add ad package batch to user's cart (used after payment when persisting from order_item selection).
     */
    public function addAdPackageBatchToCart(int $userId, string $adPackageBatchId, float $price, ?string $currency = null): Cart
    {
        $currency = $currency ?? default_currency();

        return Cart::create([
            'user_id' => $userId,
            'ad_package_batch_id' => $adPackageBatchId,
            'subscription_id' => null,
            'price' => $price,
            'currency' => $currency,
        ]);
    }

    /**
     * Normalize selection for duplicate comparison (order-independent, type-consistent).
     */
    private function normalizeSelectionForComparison(array $selection): string
    {
        $simple = $selection['simple_packages'] ?? [];
        $promo = $selection['promotion_packages'] ?? [];
        $boost = $selection['boost_packages'] ?? [];
        // Normalize to integers so "5" and 5 compare equal
        $simple = array_map(function ($item) {
            return [
                'package_id' => (int) ($item['package_id'] ?? 0),
                'option_id' => (int) ($item['option_id'] ?? 0),
            ];
        }, $simple);
        $promo = array_map(fn ($id) => (int) $id, $promo);
        $boost = array_map(fn ($id) => (int) $id, $boost);
        usort($simple, fn ($a, $b) => $a['package_id'] <=> $b['package_id'] ?: $a['option_id'] <=> $b['option_id']);
        sort($promo);
        sort($boost);

        return json_encode(['simple_packages' => $simple, 'promotion_packages' => $promo, 'boost_packages' => $boost]);
    }

    /**
     * Add ad package selection to cart (pending; not saved to ad_package until after payment).
     * Does not add if the cart already has the same ad_id with the same package selection.
     *
     * @param  array  $selection  ['simple_packages' => [['package_id'=>x,'option_id'=>y]], 'promotion_packages' => [id], 'boost_packages' => [id]]
     *
     * @throws \InvalidArgumentException if same ad with same packages is already in cart
     */
    public function addAdPackageSelectionToCart(int $userId, int $adId, array $selection, float $price, ?string $currency = null): Cart
    {
        $normalized = $this->normalizeSelectionForComparison($selection);
        $existing = Cart::where('user_id', $userId)
            ->where('ad_id', $adId)
            ->whereNotNull('selection')
            ->get();
        foreach ($existing as $cart) {
            $existingNormalized = $this->normalizeSelectionForComparison($cart->selection ?? []);
            if ($existingNormalized === $normalized) {
                throw new \InvalidArgumentException('This ad with the same packages is already in your cart.');
            }
        }

        $currency = $currency ?? default_currency();

        return Cart::create([
            'user_id' => $userId,
            'ad_id' => $adId,
            'selection' => $selection,
            'ad_package_batch_id' => null,
            'subscription_id' => null,
            'price' => $price,
            'currency' => $currency,
        ]);
    }

    /**
     * Add subscription (upgrade) to user's cart.
     * Does not add if the user already has an active subscription.
     *
     * @throws \InvalidArgumentException if user already has an active subscription
     */
    public function addSubscriptionToCart(int $userId, int $subscriptionId, float $price, ?string $currency = null): Cart
    {
        $hasActive = UserSubscription::where('user_id', $userId)
            ->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->exists();

        if ($hasActive) {
            throw new \InvalidArgumentException('You already have an active subscription.');
        }

        $currency = $currency ?? default_currency();

        return Cart::create([
            'user_id' => $userId,
            'ad_package_batch_id' => null,
            'subscription_id' => $subscriptionId,
            'price' => $price,
            'currency' => $currency,
        ]);
    }

    /**
     * Get cart items with display data (title, description, icon) for cart/checkout pages.
     * Merges duplicate ad_package items (same ad_id + same package selection) into one display row with combined price.
     */
    public function getCartForDisplay(int $userId): array
    {
        $carts = Cart::where('user_id', $userId)->orderBy('id')->get();
        $items = [];
        $total = 0;
        $currency = default_currency();
        $adPackageSelectionRows = [];
        $selectionFirstIdByKey = [];
        $batchByCartId = [];
        $subscriptionByCartId = [];

        foreach ($carts as $cart) {
            if ($cart->ad_id && $cart->selection) {
                $display = $this->getAdPackageSelectionDisplay($cart->ad_id, $cart->selection);
                $detail = $this->getAdPackageSelectionDetail($cart->ad_id, $cart->selection);
                $key = $cart->ad_id.':'.$this->normalizeSelectionForComparison($cart->selection ?? []);
                if (! isset($selectionFirstIdByKey[$key])) {
                    $selectionFirstIdByKey[$key] = $cart->id;
                }
                $adPackageSelectionRows[] = [
                    'id' => $cart->id,
                    'key' => $key,
                    'type' => 'ad_package',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $cart->price,
                    'currency' => $cart->currency ?? $currency,
                    'icon' => $display['icon'] ?? null,
                    'ad_id' => $cart->ad_id,
                    'selection' => $cart->selection,
                    'product' => $detail['product'],
                    'packages' => $detail['packages'],
                ];
                if ($cart->currency) {
                    $currency = $cart->currency;
                }
            } elseif ($cart->ad_package_batch_id) {
                $display = $this->getAdPackageBatchDisplay($cart->ad_package_batch_id);
                $detail = $this->getAdPackageBatchDetail($cart->ad_package_batch_id);
                $batchByCartId[$cart->id] = [
                    'id' => $cart->id,
                    'type' => 'ad_package',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $cart->price,
                    'currency' => $cart->currency ?? $currency,
                    'icon' => $display['icon'] ?? null,
                    'ad_package_batch_id' => $cart->ad_package_batch_id,
                    'product' => $detail['product'],
                    'packages' => $detail['packages'],
                ];
                if ($cart->currency) {
                    $currency = $cart->currency;
                }
            } elseif ($cart->subscription_id) {
                $display = $this->getSubscriptionDisplay($cart->subscription_id);
                $subscriptionByCartId[$cart->id] = [
                    'id' => $cart->id,
                    'type' => 'subscription',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $cart->price,
                    'currency' => $cart->currency ?? $currency,
                    'icon' => 'premium',
                    'subscription_id' => $cart->subscription_id,
                ];
                if ($cart->currency) {
                    $currency = $cart->currency;
                }
            }
        }

        // Merge duplicate selection items by key; keep first cart id per group so remove can delete all duplicates
        $mergedSelection = [];
        foreach ($adPackageSelectionRows as $row) {
            $key = $row['key'];
            unset($row['key']);
            if (! isset($mergedSelection[$key])) {
                $mergedSelection[$key] = $row;
                $mergedSelection[$key]['id'] = $selectionFirstIdByKey[$key];
            } else {
                $mergedSelection[$key]['price'] += $row['price'];
            }
        }

        // Emit items in cart order: selection (merged once per group), batch, subscription
        $selectionEmitted = [];
        foreach ($carts as $cart) {
            if ($cart->ad_id && $cart->selection) {
                $key = $cart->ad_id.':'.$this->normalizeSelectionForComparison($cart->selection ?? []);
                if (empty($selectionEmitted[$key]) && isset($mergedSelection[$key])) {
                    $selectionEmitted[$key] = true;
                    $items[] = $mergedSelection[$key];
                    $total += (float) $mergedSelection[$key]['price'];
                }
            } elseif (isset($batchByCartId[$cart->id])) {
                $items[] = $batchByCartId[$cart->id];
                $total += (float) $batchByCartId[$cart->id]['price'];
            } elseif (isset($subscriptionByCartId[$cart->id])) {
                $items[] = $subscriptionByCartId[$cart->id];
                $total += (float) $subscriptionByCartId[$cart->id]['price'];
            }
        }

        return [
            'cartItems' => $items,
            'total' => round($total, 2),
            'currency' => $currency,
        ];
    }

    /**
     * User profile + saved addresses for checkout (no cart query). Used to seed session draft on cart or checkout.
     *
     * @return array{
     *     userContactInfo: array<string, mixed>,
     *     defaultAddress: array<string, mixed>|null,
     *     existingAddresses: array<int, array<string, mixed>>
     * }
     */
    public function getCheckoutProfileLayersForUser(int $userId): array
    {
        $existingAddresses = [];
        $userContactInfo = [];
        $defaultAddress = null;
        $user = User::find($userId);
        if ($user) {
            $nameParts = self::splitDisplayName($user->name ?? '');
            $userContactInfo = [
                'companyName' => $user->company_name ?? '',
                'firstName' => $nameParts['first'],
                'lastName' => $nameParts['last'],
                'email' => $user->email ?? '',
                'phone' => '',
            ];
            $user->loadMissing(['address.country', 'address.state']);
            $primaryAddressId = $user->address?->id;

            $addressQuery = UserAddress::query()
                ->where('user_id', $user->id)
                ->with(['country', 'state']);
            if ($primaryAddressId) {
                $addressQuery->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [$primaryAddressId]);
            }
            $addresses = $addressQuery
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get();

            $formatRow = function (UserAddress $addr) use ($user): array {
                $parts = self::splitDisplayName($user->name ?? '');

                return [
                    'id' => $addr->id,
                    'company' => $user->company_name ?? null,
                    'firstName' => $parts['first'],
                    'lastName' => $parts['last'],
                    'street' => $addr->street ?? '',
                    'postcode' => $addr->postcode ?? '',
                    'city' => $addr->city ?? '',
                    'emirate' => $addr->state?->name ?? '',
                    'country' => $addr->country?->name ?? '',
                    'phone_number' => $addr->phone_number ?? '',
                ];
            };

            $existingAddresses = $addresses->map(fn (UserAddress $addr) => $formatRow($addr))->values()->toArray();

            if ($existingAddresses !== []) {
                $merged = [
                    'id' => null,
                    'companyName' => $user->company_name ?? '',
                    'firstName' => $nameParts['first'],
                    'lastName' => $nameParts['last'],
                    'street' => '',
                    'postcode' => '',
                    'city' => '',
                    'emirate' => '',
                    'country' => '',
                    'phone_number' => '',
                ];
                foreach ($existingAddresses as $row) {
                    foreach (['street', 'postcode', 'city', 'emirate', 'country', 'phone_number'] as $field) {
                        $current = $merged[$field] ?? '';
                        $next = $row[$field] ?? '';
                        if (($current === '' || $current === null) && $next !== '' && $next !== null) {
                            $merged[$field] = $next;
                        }
                    }
                    if (($merged['id'] ?? null) === null && ! empty($row['id'])) {
                        $merged['id'] = $row['id'];
                    }
                }
                if (($merged['country'] ?? '') === '' || $merged['country'] === null) {
                    $merged['country'] = 'United Arab Emirates';
                }

                $userContactInfo['phone'] = $merged['phone_number'] ?? '';

                $defaultAddress = [
                    'id' => $merged['id'],
                    'companyName' => $merged['companyName'],
                    'firstName' => $merged['firstName'],
                    'lastName' => $merged['lastName'],
                    'street' => $merged['street'] ?? '',
                    'postcode' => $merged['postcode'] ?? '',
                    'city' => $merged['city'] ?? '',
                    'emirate' => $merged['emirate'] ?? '',
                    'country' => $merged['country'] ?? '',
                    'phone_number' => $merged['phone_number'] ?? '',
                ];
            }
        }

        return [
            'userContactInfo' => $userContactInfo,
            'defaultAddress' => $defaultAddress,
            'existingAddresses' => $existingAddresses,
        ];
    }

    /**
     * Get full checkout page data (cart, wallet, addresses, emirates, countries, flash).
     */
    public function getCheckoutPageData(int $userId, int $initialStep = 1, ?array $completedOrder = null): array
    {
        $cartData = $this->getCartForDisplay($userId);
        $user = User::find($userId);
        $wallet = $user?->wallet;
        $currency = $cartData['currency'];

        $emirates = State::whereHas('country', fn ($q) => $q->where('iso_code', 'AE'))
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($state) => ['id' => $state->id, 'name' => $state->name, 'iso_code' => $state->iso_code]);

        $countries = Country::orderBy('sort_order')
            ->get()
            ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'iso_code' => $c->iso_code]);

        $walletBalance = $wallet ? (float) $wallet->balance : 0.0;
        $walletCurrency = $wallet ? ($wallet->currency ?? $currency) : $currency;

        $profile = $this->getCheckoutProfileLayersForUser($userId);

        return [
            'cartItems' => $cartData['cartItems'],
            'total' => $cartData['total'],
            'currency' => $cartData['currency'],
            'walletBalance' => $walletBalance,
            'walletCurrency' => $walletCurrency,
            'defaultCurrency' => default_currency(),
            'emirates' => $emirates,
            'countries' => $countries,
            'existingAddresses' => $profile['existingAddresses'],
            'userContactInfo' => $profile['userContactInfo'],
            'defaultAddress' => $profile['defaultAddress'],
            'completedOrder' => $completedOrder,
            'initialStep' => $initialStep,
        ];
    }

    /**
     * Create a new user address and return it in the same shape as existingAddresses.
     *
     * @throws \InvalidArgumentException
     */
    public function createAddress(int $userId, array $data): array
    {
        $user = User::findOrFail($userId);
        $country = Country::where('name', $data['country'] ?? '')->first();
        if (! $country) {
            throw new \InvalidArgumentException('Invalid country.');
        }
        $stateId = null;
        if (! empty($data['emirate'] ?? '')) {
            $state = State::where('name', $data['emirate'])->where('country_id', $country->id)->first();
            $stateId = $state?->id;
        }
        $addr = UserAddress::create([
            'user_id' => $userId,
            'street' => $data['street'] ?? null,
            'postcode' => $data['postcode'] ?? null,
            'city' => $data['city'] ?? null,
            'country_id' => $country->id,
            'state_id' => $stateId,
            'phone_number' => $data['phone_number'] ?? null,
        ]);
        $addr->load(['country', 'state']);
        $nameParts = explode(' ', trim($user->name ?? ''), 2);

        return [
            'id' => $addr->id,
            'company' => $user->company_name ?? null,
            'firstName' => $nameParts[0] ?? '',
            'lastName' => $nameParts[1] ?? '',
            'street' => $addr->street,
            'postcode' => $addr->postcode,
            'city' => $addr->city,
            'emirate' => $addr->state?->name,
            'country' => $addr->country?->name ?? '',
            'phone_number' => $addr->phone_number,
        ];
    }

    /**
     * Validate and compute total/currency for ad package selection. Returns selection + total + currency; throws on invalid.
     *
     * @throws \InvalidArgumentException
     */
    public function computeAndValidateAdPackageSelection(array $validated): array
    {
        $hasSimple = ! empty($validated['simple_packages']);
        $hasPromotion = ! empty($validated['promotion_packages']);
        $hasBoost = ! empty($validated['boost_packages']);
        if (! $hasSimple && ! $hasPromotion && ! $hasBoost) {
            throw new \InvalidArgumentException('Please select at least one package.');
        }

        $ad = Ad::findOrFail($validated['ad_id']);
        $totalPrice = 0.0;
        $currency = default_currency();

        if ($hasSimple) {
            foreach ($validated['simple_packages'] as $sp) {
                $option = \App\Models\PackageOption::find($sp['option_id'] ?? null);
                if (! $option || (int) $option->package_id !== (int) ($sp['package_id'] ?? 0)) {
                    throw new \InvalidArgumentException('Invalid package option selected.');
                }
                $linePackage = Package::query()->whereKey($sp['package_id'] ?? 0)->first();
                if ($linePackage && (int) $linePackage->type === 0 && $linePackage->is_spotlight) {
                    $this->assertAdHasAllNonSpotlightPrerequisites($ad);
                }
                $totalPrice += (float) $option->price;
                $currency = $option->currency ?? $currency;
            }
        }
        if ($hasPromotion) {
            foreach ($validated['promotion_packages'] as $id) {
                $pkg = Package::find($id);
                if (! $pkg || $pkg->type !== 1) {
                    throw new \InvalidArgumentException('Invalid promotion package.');
                }
                $totalPrice += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }
        if ($hasBoost) {
            foreach ($validated['boost_packages'] as $item) {
                $packageId = is_array($item) ? ($item['package_id'] ?? null) : $item;
                $pkg = Package::find($packageId);
                if (! $pkg || $pkg->type !== 2) {
                    throw new \InvalidArgumentException('Invalid boost package.');
                }
                $totalPrice += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }
        if ($totalPrice <= 0) {
            throw new \InvalidArgumentException('Invalid selection. Total must be greater than zero.');
        }

        $selection = [
            'simple_packages' => $validated['simple_packages'] ?? [],
            'promotion_packages' => $validated['promotion_packages'] ?? [],
            'boost_packages' => $validated['boost_packages'] ?? [],
        ];

        return ['selection' => $selection, 'totalPrice' => $totalPrice, 'currency' => $currency];
    }

    /**
     * Get title/description/icon for an ad_package selection (from cart selection, not yet saved).
     */
    protected function getAdPackageSelectionDisplay(int $adId, array $selection): array
    {
        $ad = Ad::find($adId);
        $packageTitles = [];
        $firstIcon = null;
        $simplePackages = $selection['simple_packages'] ?? [];
        foreach ($simplePackages as $sp) {
            $pkg = Package::find($sp['package_id'] ?? null);
            if ($pkg) {
                $packageTitles[] = $pkg->title;
                if (! $firstIcon) {
                    $firstIcon = $pkg->icon;
                }
            }
        }
        $promotionPackages = $selection['promotion_packages'] ?? [];
        foreach ($promotionPackages as $id) {
            $pkg = Package::find($id);
            if ($pkg) {
                $packageTitles[] = $pkg->title;
                if (! $firstIcon) {
                    $firstIcon = $pkg->icon;
                }
            }
        }
        $boostPackages = $selection['boost_packages'] ?? [];
        foreach ($boostPackages as $item) {
            $packageId = is_array($item) ? ($item['package_id'] ?? null) : $item;
            $pkg = Package::find($packageId);
            if ($pkg) {
                $packageTitles[] = $pkg->title;
                if (! $firstIcon) {
                    $firstIcon = $pkg->icon;
                }
            }
        }
        $description = implode(', ', array_unique($packageTitles)) ?: 'Package selection for your ad';

        return [
            'title' => $ad ? "Packages for: {$ad->title}" : 'Ad packages',
            'description' => $description,
            'icon' => $firstIcon,
        ];
    }

    /**
     * Get full ad + packages detail for AdProductAccount from selection (ad_id + selection JSON).
     * Loads ad, expands simple/promotion/boost packages with options and prices.
     */
    public function getAdPackageSelectionDetail(int $adId, array $selection): array
    {
        $ad = Ad::with(['images' => fn ($q) => $q->orderBy('is_primary', 'desc')->orderBy('sort_order')])->find($adId);
        $productImage = null;
        if ($ad && $ad->relationLoaded('images') && $ad->images->isNotEmpty()) {
            $img = $ad->images->first();
            $productImage = $img->thumb_image_url
                ?? $img->mobile_thumb_image_url
                ?? $img->detail_image_url
                ?? $img->image_url
                ?? ($img->image_path ? \Illuminate\Support\Facades\Storage::url($img->image_path) : null);
        }
        if (! $productImage && $ad) {
            $productImage = url('/assets/images/no-image-available.jpg');
        }
        $product = [
            'id' => $ad?->id,
            'title' => $ad ? $ad->title : 'Ad packages',
            'slug' => $ad?->slug,
            'image' => $productImage,
            'description' => $ad?->description,
            'locationCity' => $this->resolveAdLocationCity($ad),
            'price' => $ad?->price !== null ? (float) $ad->price : null,
        ];
        $typeMap = [0 => 'gallery', 1 => 'pole', 2 => 'top'];
        $packages = [];

        $simplePackages = $selection['simple_packages'] ?? [];
        foreach ($simplePackages as $sp) {
            $packageId = $sp['package_id'] ?? null;
            $optionId = $sp['option_id'] ?? null;
            if (! $packageId || ! $optionId) {
                continue;
            }
            $pkg = Package::find($packageId);
            $option = \App\Models\PackageOption::find($optionId);
            if (! $pkg || ! $option || $option->package_id != $pkg->id) {
                continue;
            }
            $duration = $option->duration_value.' '.\Illuminate\Support\Str::plural($option->duration_type ?? 'days', (int) $option->duration_value);
            $packages[] = [
                'id' => $pkg->id,
                'type' => $typeMap[$pkg->type] ?? 'gallery',
                'title' => $pkg->title,
                'duration' => $duration,
                'price' => (float) ($option->price ?? 0),
                'option_id' => $optionId,
                'icon' => $pkg->icon,
                'ribbon_color' => $pkg->ribbon_color,
            ];
        }

        $promotionPackages = $selection['promotion_packages'] ?? [];
        foreach ($promotionPackages as $packageId) {
            $pkg = Package::with(['simplePackages' => fn ($q) => $q->withPivot('package_option_id')])->find($packageId);
            if (! $pkg || $pkg->type != 1) {
                continue;
            }
            $packages[] = [
                'id' => $pkg->id,
                'type' => 'pole',
                'title' => $pkg->title,
                'duration' => null,
                'price' => (float) ($pkg->price ?? 0),
                'icon' => $pkg->icon,
                'ribbon_color' => $pkg->ribbon_color,
            ];
            foreach ($pkg->simplePackages as $sp) {
                $optionId = $sp->pivot->package_option_id ?? null;
                if (! $optionId) {
                    continue;
                }
                $option = \App\Models\PackageOption::find($optionId);
                if (! $option || $option->package_id != $sp->id) {
                    continue;
                }
                $duration = $option->duration_value.' '.\Illuminate\Support\Str::plural($option->duration_type ?? 'days', (int) $option->duration_value);
                $packages[] = [
                    'id' => $sp->id,
                    'type' => 'gallery',
                    'title' => $sp->title,
                    'duration' => $duration,
                    'price' => (float) ($option->price ?? 0),
                    'remove_package_id' => $packageId,
                    'icon' => $sp->icon,
                    'ribbon_color' => $sp->ribbon_color,
                ];
            }
        }

        $boostPackages = $selection['boost_packages'] ?? [];
        foreach ($boostPackages as $item) {
            $packageId = is_array($item) ? ($item['package_id'] ?? null) : $item;
            $pkg = Package::find($packageId);
            if (! $pkg || $pkg->type != 2) {
                continue;
            }
            $packages[] = [
                'id' => $pkg->id,
                'type' => 'top',
                'title' => $pkg->title,
                'duration' => '7 days',
                'price' => (float) ($pkg->price ?? 0),
                'icon' => $pkg->icon,
                'ribbon_color' => $pkg->ribbon_color,
            ];
        }

        return ['product' => $product, 'packages' => $packages];
    }

    /**
     * Get title/description/icon for an ad_package batch (from ad_package table by batch_id).
     */
    protected function getAdPackageBatchDisplay(string $batchId): array
    {
        $rows = DB::table('ad_package')->where('batch_id', $batchId)->get();
        if ($rows->isEmpty()) {
            return ['title' => 'Ad packages', 'description' => 'Package selection for your ad', 'icon' => null];
        }
        $adId = $rows->first()->ad_id;
        $ad = Ad::find($adId);
        $packageIds = $rows->pluck('package_id')->unique();
        $packages = \App\Models\Package::whereIn('id', $packageIds)->get(['id', 'title', 'icon']);
        $packageTitles = $packages->pluck('title')->implode(', ');
        $firstIcon = $packages->first()?->icon;

        return [
            'title' => $ad ? "Packages for: {$ad->title}" : 'Ad packages',
            'description' => $packageTitles ?: 'Package selection for your ad',
            'icon' => $firstIcon,
        ];
    }

    /**
     * Get full ad + packages detail for AdProductAccount (product + packages list with type, duration, price).
     * Returns product { title, image } and packages [ { id, type, title, duration, price } ].
     * Package type is mapped: 0 simple -> gallery, 1 promotion -> pole, 2 boost -> top.
     */
    public function getAdPackageBatchDetail(string $batchId): array
    {
        $rows = DB::table('ad_package')->where('batch_id', $batchId)->get();
        if ($rows->isEmpty()) {
            return ['product' => ['title' => 'Ad packages', 'image' => null, 'description' => null, 'locationCity' => null], 'packages' => []];
        }
        $adId = $rows->first()->ad_id;
        $ad = Ad::with(['images' => fn ($q) => $q->orderBy('is_primary', 'desc')->orderBy('sort_order')])->find($adId);
        $productImage = null;
        if ($ad && $ad->relationLoaded('images') && $ad->images->isNotEmpty()) {
            $img = $ad->images->first();
            $productImage = $img->image_url ?? ($img->image_path ? \Illuminate\Support\Facades\Storage::url($img->image_path) : null);
        }
        if (! $productImage && $ad) {
            $productImage = 'https://via.placeholder.com/300x200?text=No+Image';
        }
        $product = [
            'id' => $ad?->id,
            'title' => $ad ? $ad->title : 'Ad packages',
            'image' => $productImage,
            'description' => $ad?->description,
            'locationCity' => $this->resolveAdLocationCity($ad),
            'price' => $ad?->price !== null ? (float) $ad->price : null,
        ];

        $packageIds = $rows->pluck('package_id')->unique();
        $packagesModels = \App\Models\Package::whereIn('id', $packageIds)->get();
        $packages = [];
        foreach ($rows as $row) {
            $pkg = $packagesModels->firstWhere('id', $row->package_id);
            if (! $pkg) {
                continue;
            }
            $duration = null;
            if (! empty($row->duration_value) && ! empty($row->duration_type)) {
                $duration = $row->duration_value.' '.\Illuminate\Support\Str::plural($row->duration_type, $row->duration_value);
            }
            $typeMap = [0 => 'gallery', 1 => 'pole', 2 => 'top'];
            $packages[] = [
                'id' => $pkg->id,
                'type' => $typeMap[$pkg->type] ?? 'gallery',
                'title' => $pkg->title,
                'duration' => $duration,
                'price' => (float) ($row->price ?? $pkg->price ?? 0),
                'icon' => $pkg->icon,
                'ribbon_color' => $pkg->ribbon_color,
            ];
        }

        return ['product' => $product, 'packages' => $packages];
    }

    /**
     * Get title/description for a subscription.
     */
    protected function getSubscriptionDisplay(int $subscriptionId): array
    {
        $sub = Subscription::find($subscriptionId);
        if (! $sub) {
            return ['title' => 'Account upgrade', 'description' => 'Subscription'];
        }

        return [
            'title' => $sub->title,
            'description' => $sub->description ?? $sub->getFormattedDurationAttribute(),
        ];
    }

    /**
     * Compute total price and currency for an ad package selection.
     */
    public function computeSelectionTotal(int $adId, array $selection): array
    {
        $total = 0.0;
        $currency = default_currency();
        $simple = $selection['simple_packages'] ?? [];
        foreach ($simple as $sp) {
            $option = \App\Models\PackageOption::find($sp['option_id'] ?? null);
            if ($option && ($option->package_id ?? 0) == ($sp['package_id'] ?? 0)) {
                $total += (float) $option->price;
                $currency = $option->currency ?? $currency;
            }
        }
        foreach ($selection['promotion_packages'] ?? [] as $id) {
            $pkg = Package::find($id);
            if ($pkg && $pkg->type === 1) {
                $total += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }
        foreach ($selection['boost_packages'] ?? [] as $item) {
            $packageId = is_array($item) ? ($item['package_id'] ?? null) : $item;
            $pkg = Package::find($packageId);
            if ($pkg && $pkg->type === 2) {
                $total += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }

        return ['total' => $total, 'currency' => $currency];
    }

    /**
     * Remove a single package from an ad-package cart item (ad_id + selection). Updates selection and price; deletes cart if empty.
     *
     * @param  int  $packageId  Package id to remove (for simple: use package_id; for promotion/boost: use package id; for promotion gallery child use promotion package id via frontend remove_package_id)
     * @param  int|null  $optionId  If set, remove from simple_packages; otherwise remove from promotion_packages and boost_packages
     */
    public function removePackageFromCart(int $userId, int $cartId, int $packageId, ?int $optionId = null): bool
    {
        $cart = Cart::where('user_id', $userId)->where('id', $cartId)->first();
        if (! $cart || ! $cart->ad_id || ! $cart->selection) {
            return false;
        }
        $selection = $cart->selection;
        if ($optionId !== null) {
            $simple = $selection['simple_packages'] ?? [];
            $selection['simple_packages'] = array_values(array_filter($simple, function ($sp) use ($packageId, $optionId) {
                return (int) ($sp['package_id'] ?? 0) !== $packageId || (int) ($sp['option_id'] ?? 0) !== $optionId;
            }));
        } else {
            $promo = $selection['promotion_packages'] ?? [];
            $selection['promotion_packages'] = array_values(array_filter($promo, fn ($id) => (int) $id !== $packageId));
            $boost = $selection['boost_packages'] ?? [];
            $selection['boost_packages'] = array_values(array_filter($boost, function ($item) use ($packageId) {
                $id = is_array($item) ? ($item['package_id'] ?? null) : $item;

                return (int) $id !== $packageId;
            }));
        }
        $computed = $this->computeSelectionTotal($cart->ad_id, $selection);
        if ($computed['total'] <= 0) {
            return $cart->delete();
        }
        $cart->selection = $selection;
        $cart->price = $computed['total'];
        $cart->currency = $computed['currency'];
        $cart->save();

        return true;
    }

    /**
     * Remove a cart item (by cart id); ensure it belongs to user.
     * If the item is an ad_package selection, also remove any duplicate rows (same ad_id + same package selection).
     */
    public function removeCartItem(int $userId, int $cartId): bool
    {
        $cart = Cart::where('user_id', $userId)->where('id', $cartId)->first();
        if (! $cart) {
            return false;
        }
        if ($cart->ad_id && $cart->selection !== null) {
            $key = $this->normalizeSelectionForComparison($cart->selection ?? []);
            // Delete this row and any other row with same user, ad_id and same selection
            $toDelete = Cart::where('user_id', $userId)
                ->where('ad_id', $cart->ad_id)
                ->whereNotNull('selection')
                ->get()
                ->filter(fn ($c) => $this->normalizeSelectionForComparison($c->selection ?? []) === $key);
            $ids = $toDelete->pluck('id')->toArray();

            return Cart::whereIn('id', $ids)->delete() > 0;
        }

        return $cart->delete();
    }

    /**
     * Empty user's cart.
     */
    public function emptyCart(int $userId): int
    {
        return Cart::where('user_id', $userId)->delete();
    }

    /**
     * Create order from current cart with contact, address, payment method, subtotal, discount, total.
     * Creates order_items from cart and order_payment record; does not clear cart (caller may clear after payment success).
     */
    public function createOrder(
        int $userId,
        array $contactInfo,
        ?int $userAddressId,
        string $paymentMethod,
        float $subtotal,
        float $discount,
        float $total,
        ?string $currency = null
    ): Order {
        $currency = $currency ?? default_currency();
        $cartItems = Cart::where('user_id', $userId)->get();
        if ($cartItems->isEmpty()) {
            throw new \InvalidArgumentException('Cart is empty.');
        }

        return DB::transaction(function () use ($userId, $contactInfo, $userAddressId, $paymentMethod, $subtotal, $discount, $total, $currency, $cartItems) {
            $order = Order::create([
                'user_id' => $userId,
                'user_address_id' => $userAddressId,
                'contact_email' => $contactInfo['email'] ?? null,
                'contact_phone' => $contactInfo['phone'] ?? null,
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'currency' => $currency,
                'order_status' => Order::ORDER_STATUS_PENDING,
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
            ]);

            foreach ($cartItems as $cart) {
                $title = null;
                if ($cart->ad_id && $cart->selection) {
                    $display = $this->getAdPackageSelectionDisplay($cart->ad_id, $cart->selection);
                    $title = $display['title'];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'type' => OrderItem::TYPE_AD_PACKAGE_SELECTION,
                        'ad_id' => $cart->ad_id,
                        'selection' => $cart->selection,
                        'ad_package_batch_id' => null,
                        'subscription_id' => null,
                        'title' => $title,
                        'price' => $cart->price,
                        'currency' => $cart->currency ?? $currency,
                    ]);
                } elseif ($cart->ad_package_batch_id) {
                    $display = $this->getAdPackageBatchDisplay($cart->ad_package_batch_id);
                    $title = $display['title'];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'type' => OrderItem::TYPE_AD_PACKAGE_BATCH,
                        'ad_package_batch_id' => $cart->ad_package_batch_id,
                        'subscription_id' => null,
                        'title' => $title,
                        'price' => $cart->price,
                        'currency' => $cart->currency ?? $currency,
                    ]);
                } elseif ($cart->subscription_id) {
                    $display = $this->getSubscriptionDisplay($cart->subscription_id);
                    $title = $display['title'];
                    OrderItem::create([
                        'order_id' => $order->id,
                        'type' => OrderItem::TYPE_SUBSCRIPTION,
                        'subscription_id' => $cart->subscription_id,
                        'title' => $title,
                        'price' => $cart->price,
                        'currency' => $cart->currency ?? $currency,
                    ]);
                }
            }

            OrderPayment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'payment_method' => $paymentMethod,
                'status' => OrderPayment::STATUS_PENDING,
                'reference' => null,
            ]);

            return $order;
        });
    }

    /**
     * Place order with wallet: create order from cart, check balance, deduct, persist ad_packages/subscriptions, empty cart.
     * Returns order summary for flash so thanks page can show last purchase.
     *
     * @param  array  $contactInfo  e.g. ['email' => ..., 'phone' => ...]
     *
     * @throws \InvalidArgumentException if cart empty or wallet insufficient
     */
    public function placeOrderWithWallet(int $userId, array $contactInfo, ?int $userAddressId): array
    {
        $cartData = $this->getCartForDisplay($userId);
        $cartItems = $cartData['cartItems'];
        $total = (float) $cartData['total'];
        $currency = $cartData['currency'];

        if (empty($cartItems)) {
            throw new \InvalidArgumentException('Cart is empty.');
        }

        $wallet = Wallet::where('user_id', $userId)->first();
        if (! $wallet) {
            throw new \InvalidArgumentException('No wallet found.');
        }
        $balance = (float) $wallet->balance;
        if ($balance < $total) {
            throw new \InvalidArgumentException('Insufficient wallet balance.');
        }

        return DB::transaction(function () use ($userId, $contactInfo, $userAddressId, $total, $currency, $wallet) {
            $order = $this->createOrder(
                $userId,
                $contactInfo,
                $userAddressId,
                Order::PAYMENT_METHOD_WALLET,
                $total,
                0,
                $total,
                $currency
            );

            $wallet->decrement('balance', $total);
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $total,
                'debit' => 0,
                'credit' => $total,
                'type' => WalletTransaction::TYPE_PURCHASE,
                'status' => WalletTransaction::STATUS_COMPLETED,
            ]);

            $this->markOrderPaid($order);

            return $this->getOrderSummaryForDisplay($order->fresh());
        });
    }

    /**
     * Mark order and payment as complete (e.g. after successful wallet/card charge).
     * Persists ad_package_selection order items to ad_package table via PackageService.
     * Links subscription order items to user via user_subscriptions table.
     * Empties the user's cart (carts table) after payment.
     */
    public function markOrderPaid(Order $order): void
    {
        if (
            $order->order_status === Order::ORDER_STATUS_COMPLETE
            && $order->payment_status === Order::PAYMENT_STATUS_COMPLETE
        ) {
            return;
        }

        $order->update([
            'order_status' => Order::ORDER_STATUS_COMPLETE,
            'payment_status' => Order::PAYMENT_STATUS_COMPLETE,
        ]);
        $order->orderPayments()->update(['status' => OrderPayment::STATUS_COMPLETED]);
        $this->processOrderAdPackageSelections($order);
        // Reload order with items so subscription order items are present
        $order->load('orderItems');
        $this->processOrderSubscriptions($order);
        $this->processOrderAdPackagePurchaseNotifications($order);
        $this->emptyCart($order->user_id);
    }

    /**
     * Build order summary for display (same shape as getCartForDisplay).
     * Use after order is completed to show items/total on Complete Order step when cart is empty.
     * Call before or after markOrderPaid; if after, ad_package items will be TYPE_AD_PACKAGE_BATCH.
     */
    public function getOrderSummaryForDisplay(Order $order): array
    {
        $order->load('orderItems');
        $items = [];
        $currency = $order->currency ?? default_currency();

        foreach ($order->orderItems as $item) {
            if ($item->type === OrderItem::TYPE_AD_PACKAGE_SELECTION && $item->ad_id && is_array($item->selection)) {
                $display = $this->getAdPackageSelectionDisplay($item->ad_id, $item->selection);
                $detail = $this->getAdPackageSelectionDetail($item->ad_id, $item->selection);
                $items[] = [
                    'id' => $item->id,
                    'type' => 'ad_package',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $item->price,
                    'currency' => $item->currency ?? $currency,
                    'icon' => $display['icon'] ?? null,
                    'product' => $detail['product'],
                    'packages' => $detail['packages'],
                ];
            } elseif ($item->type === OrderItem::TYPE_AD_PACKAGE_BATCH && $item->ad_package_batch_id) {
                $display = $this->getAdPackageBatchDisplay($item->ad_package_batch_id);
                $detail = $this->getAdPackageBatchDetail($item->ad_package_batch_id);
                $items[] = [
                    'id' => $item->id,
                    'type' => 'ad_package',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $item->price,
                    'currency' => $item->currency ?? $currency,
                    'icon' => $display['icon'] ?? null,
                    'product' => $detail['product'],
                    'packages' => $detail['packages'],
                ];
            } elseif ($item->type === OrderItem::TYPE_SUBSCRIPTION && $item->subscription_id) {
                $display = $this->getSubscriptionDisplay($item->subscription_id);
                $items[] = [
                    'id' => $item->id,
                    'type' => 'subscription',
                    'title' => $display['title'],
                    'description' => $display['description'],
                    'price' => (float) $item->price,
                    'currency' => $item->currency ?? $currency,
                    'icon' => 'premium',
                ];
            }
        }

        $summary = [
            'cartItems' => $items,
            'total' => round((float) $order->total, 2),
            'currency' => $currency,
        ];

        return array_merge($summary, $this->getCompletedOrderPackageSummaryExtras($order));
    }

    /**
     * Extra fields for the Complete Order step pricing row (package subtotal, duration label, expiry from ad_package).
     *
     * @return array{packagePrice: float|null, packageDurationLabel: string|null, packageExpiryFormatted: string|null}
     */
    protected function getCompletedOrderPackageSummaryExtras(Order $order): array
    {
        $extras = [
            'packagePrice' => null,
            'packageDurationLabel' => null,
            'packageExpiryFormatted' => null,
        ];

        foreach ($order->orderItems as $item) {
            if ($item->type !== OrderItem::TYPE_AD_PACKAGE_BATCH || empty($item->ad_package_batch_id)) {
                continue;
            }

            $batchId = (string) $item->ad_package_batch_id;
            $detail = $this->getAdPackageBatchDetail($batchId);

            $sum = 0.0;
            $durations = [];
            foreach ($detail['packages'] ?? [] as $p) {
                $sum += (float) ($p['price'] ?? 0);
                if (! empty($p['duration'])) {
                    $durations[] = (string) $p['duration'];
                }
            }

            if ($sum > 0) {
                $extras['packagePrice'] = round($sum, 2);
            }

            if ($durations !== []) {
                $extras['packageDurationLabel'] = implode(' · ', array_values(array_unique($durations)));
            }

            $maxExpiry = DB::table('ad_package')
                ->where('batch_id', $batchId)
                ->whereNotNull('expires_at')
                ->max('expires_at');

            if ($maxExpiry) {
                $tz = (string) config('app.timezone', 'UTC');
                $extras['packageExpiryFormatted'] = \Carbon\Carbon::parse($maxExpiry)->timezone($tz)->format('j F Y');
            }

            break;
        }

        return $extras;
    }

    /**
     * Confirm order payment for user: find order by id (must belong to user), mark paid, return summary for flash.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException if order not found or not owned by user
     */
    public function confirmOrderPaymentForUser(int $userId, int $orderId): array
    {
        $order = Order::where('id', $orderId)->where('user_id', $userId)->firstOrFail();
        $this->markOrderPaid($order);

        return $this->getOrderSummaryForDisplay($order->fresh());
    }

    /**
     * For each order item that is ad_package_selection (ad_id + selection), persist to ad_package table and set batch_id.
     */
    protected function processOrderAdPackageSelections(Order $order): void
    {
        $items = $order->orderItems()
            ->where('type', OrderItem::TYPE_AD_PACKAGE_SELECTION)
            ->whereNotNull('ad_id')
            ->whereNotNull('selection')
            ->get();
        foreach ($items as $item) {
            $ad = Ad::find($item->ad_id);
            if (! $ad || ! is_array($item->selection)) {
                continue;
            }
            $request = new Request([
                'simple_packages' => $item->selection['simple_packages'] ?? [],
                'promotion_packages' => $item->selection['promotion_packages'] ?? [],
                'boost_packages' => $item->selection['boost_packages'] ?? [],
            ]);
            $batchId = $this->packageService->storePackagesForAd($request, $ad);
            $item->update([
                'type' => OrderItem::TYPE_AD_PACKAGE_BATCH,
                'ad_package_batch_id' => $batchId,
                'ad_id' => null,
                'selection' => null,
            ]);
        }
    }

    /**
     * For each order item that is a subscription, create user_subscription (link subscription to user).
     */
    protected function processOrderSubscriptions(Order $order): void
    {
        $items = $order->orderItems()
            ->where('type', OrderItem::TYPE_SUBSCRIPTION)
            ->whereNotNull('subscription_id')
            ->get();

        $userId = (int) $order->user_id;
        $user = User::find($userId);
        $order->loadMissing(['orderPayments']);
        foreach ($items as $item) {
            $subscriptionId = $item->subscription_id ? (int) $item->subscription_id : null;
            if (! $subscriptionId) {
                continue;
            }
            $sub = Subscription::find($subscriptionId);
            if (! $sub) {
                continue;
            }
            $startDate = now();
            $endDate = $this->computeSubscriptionEndDate($startDate, $sub->duration_value, $sub->duration_type);
            UserSubscription::create([
                'user_id' => $userId,
                'subscription_id' => $sub->id,
                'plan_name' => $sub->title ?? '',
                'price' => $item->price ?? 0,
                'status' => 'active',
                'payment_status' => 'completed',
                'auto_renew' => false,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
            if ($user) {
                $currency = $item->currency ?? $order->currency ?? default_currency();
                $priceAmount = (float) ($item->price ?? 0);
                $amountPaidFormatted = trim((string) $currency).' '.number_format($priceAmount, 2);
                $paymentLabel = match ((string) $order->payment_method) {
                    Order::PAYMENT_METHOD_WALLET => 'Wallet',
                    Order::PAYMENT_METHOD_CARD => 'Card',
                    default => ucfirst((string) $order->payment_method),
                };
                $completedPayment = $order->orderPayments
                    ->where('status', OrderPayment::STATUS_COMPLETED)
                    ->sortByDesc('id')
                    ->first();
                $reference = $completedPayment ? trim((string) ($completedPayment->reference ?? '')) : '';
                $transactionId = $reference !== '' ? $reference : 'ORDER-'.$order->id;
                $tz = (string) config('app.timezone', 'UTC');
                $activatedOnFormatted = \Carbon\Carbon::parse($startDate)->timezone($tz)->format('M j, Y');
                $validUntilFormatted = $endDate !== null
                    ? \Carbon\Carbon::parse($endDate)->timezone($tz)->format('M j, Y')
                    : '—';
                $planTitle = trim((string) ($sub->title ?? $item->title ?? '')) !== ''
                    ? trim((string) ($sub->title ?? $item->title))
                    : 'Premium';

                $this->userNotificationService->sendAccountUpdate(
                    $user,
                    'subscription_created',
                    'Subscription activated',
                    'Your '.$planTitle.' subscription has been activated successfully.',
                    url('/my-account'),
                    [
                        'appName' => config('app.name'),
                        'activatedOn' => $activatedOnFormatted,
                        'validUntilDate' => $validUntilFormatted,
                        'planName' => $planTitle,
                        'planStatusLabel' => 'Active',
                        'amountPaid' => $amountPaidFormatted,
                        'paymentMethod' => $paymentLabel,
                        'transactionId' => (string) $transactionId,
                        'postAdUrl' => route('post'),
                        'exploreBenefitsUrl' => url('/my-account'),
                    ]
                );
            }
        }
    }

    /**
     * Send a single ad-package purchase confirmation for orders that include ad packages.
     */
    protected function processOrderAdPackagePurchaseNotifications(Order $order): void
    {
        $adPackageItems = $order->orderItems()
            ->where('type', OrderItem::TYPE_AD_PACKAGE_BATCH)
            ->whereNotNull('ad_package_batch_id')
            ->get();
        $adPackageItemsCount = $adPackageItems->count();

        if ($adPackageItemsCount <= 0) {
            return;
        }

        $user = User::find((int) $order->user_id);
        if (! $user) {
            return;
        }

        $mailContext = [];

        $batchIds = $adPackageItems
            ->pluck('ad_package_batch_id')
            ->filter(fn ($id) => is_string($id) && trim($id) !== '')
            ->unique()
            ->values();

        if ($batchIds->isNotEmpty()) {
            $details = [];
            foreach ($batchIds as $batchId) {
                $details[] = $this->getAdPackageBatchDetail((string) $batchId);
            }

            $firstDetail = $details[0] ?? ['product' => [], 'packages' => []];
            $product = $firstDetail['product'] ?? [];
            $adSlug = trim((string) ($product['slug'] ?? ''));
            $viewAdUrl = $adSlug !== '' ? route('ad.details', ['slug' => $adSlug]) : route('my-account.my-ads');

            $allPackages = [];
            foreach ($details as $detail) {
                foreach (($detail['packages'] ?? []) as $pkg) {
                    $key = ($pkg['id'] ?? 'x').'|'.($pkg['duration'] ?? '');
                    $allPackages[$key] = $pkg;
                }
            }
            $packages = array_values($allPackages);

            $amountTotal = collect($adPackageItems)->sum(fn (OrderItem $item) => (float) ($item->price ?? 0));
            $currency = (string) (($adPackageItems->first()?->currency) ?: $order->currency ?: default_currency());
            $amountTotalFormatted = trim($currency).' '.number_format($amountTotal, 2);

            $packageSummary = $packages[0] ?? [];
            $duration = trim((string) ($packageSummary['duration'] ?? ''));

            $packageItems = [];
            foreach ($packages as $pkg) {
                $lineTitle = trim((string) ($pkg['title'] ?? ''));
                if ($lineTitle === '') {
                    $lineTitle = match ((string) ($pkg['type'] ?? '')) {
                        'top' => 'Top Ad',
                        'pole' => 'Pole Position',
                        'gallery' => 'Gallery Ad',
                        default => 'Package',
                    };
                }
                $lineDuration = trim((string) ($pkg['duration'] ?? ''));
                $lineLabel = $lineTitle !== ''
                    ? ($lineDuration !== '' ? "{$lineDuration} {$lineTitle}" : $lineTitle)
                    : '';
                if ($lineLabel === '') {
                    continue;
                }
                $iconRaw = trim((string) ($pkg['icon'] ?? ''));

                $packageItems[] = [
                    'title' => $lineLabel,
                    'icon_svg' => (str_contains($iconRaw, '<svg') || str_contains($iconRaw, '<SVG')) ? $iconRaw : null,
                    'icon_url' => $iconRaw !== '' && ! str_contains($iconRaw, '<svg') && ! str_contains($iconRaw, '<SVG')
                        ? $this->toAbsoluteUrl($iconRaw)
                        : null,
                ];
            }

            $mailContext = [
                'customerName' => trim((string) ($user->name ?? '')),
                'adTitleDisplay' => trim((string) ($product['title'] ?? 'Your ad')),
                'adDescriptionDisplay' => trim((string) ($product['description'] ?? '')),
                'adReferenceDisplay' => 'BYL-'.($product['id'] ?? 'NA'),
                'adImageUrl' => $this->toAbsoluteUrl((string) ($product['image'] ?? '')),
                'packageNameDisplay' => trim((string) ($packageSummary['title'] ?? 'PRO PACKAGE')),
                'packageStatusDisplay' => 'Active',
                'packageItems' => $packageItems,
                'packageDurationDisplay' => $duration !== '' ? $duration : '—',
                'packageTotalPaidDisplay' => $amountTotalFormatted,
                'viewAdUrl' => $viewAdUrl,
                'postAnotherAdUrl' => route('post'),
            ];
        }

        $this->userNotificationService->sendAdPackagePurchased($user, $adPackageItemsCount, $mailContext);
    }

    private function toAbsoluteUrl(string $value): ?string
    {
        $url = trim($value);
        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return url('/'.ltrim($url, '/'));
    }

    /**
     * Compute end date from start date + duration (e.g. 1 month, 12 months).
     */
    protected function computeSubscriptionEndDate(\DateTimeInterface $start, ?int $value, ?string $type): ?\Carbon\Carbon
    {
        if ($value === null || $value <= 0 || ! $type) {
            return null;
        }
        $carbon = \Carbon\Carbon::instance($start instanceof \Carbon\Carbon ? $start : \Carbon\Carbon::parse($start));

        return match (strtolower((string) $type)) {
            'day', 'days' => $carbon->copy()->addDays($value),
            'week', 'weeks' => $carbon->copy()->addWeeks($value),
            'month', 'months' => $carbon->copy()->addMonths($value),
            'year', 'years' => $carbon->copy()->addYears($value),
            default => $carbon->copy()->addMonths($value),
        };
    }

    /**
     * Spotlight may only be purchased if the ad already has every other active non-Spotlight simple package.
     *
     * @throws \InvalidArgumentException
     */
    protected function assertAdHasAllNonSpotlightPrerequisites(Ad $ad): void
    {
        foreach ($this->packageService->getPrerequisiteNonSpotlightSimplePackageIds() as $packageId) {
            if (! $this->adHasActiveSimplePackageOnAd($ad, (int) $packageId)) {
                throw new \InvalidArgumentException(
                    'Add all other simple ad packages to this ad (and wait until they are active) before purchasing Spotlight.'
                );
            }
        }
    }

    protected function adHasActiveSimplePackageOnAd(Ad $ad, int $packageId): bool
    {
        return $ad->packages()
            ->where('packages.id', $packageId)
            ->where('packages.type', 0)
            ->where(function ($q) {
                $q->whereNull('ad_package.expires_at')
                    ->orWhere('ad_package.expires_at', '>', now());
            })
            ->where(function ($q) {
                $q->whereNull('ad_package.starts_at')
                    ->orWhere('ad_package.starts_at', '<=', now());
            })
            ->whereNull('ad_package.parent_package_id')
            ->exists();
    }
}
