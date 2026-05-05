<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    /**
     * @return array<string, mixed>|null Only associative arrays (JSON objects); reject list shapes that break Vue spread merge.
     */
    private static function draftAssocArrayOrNull(mixed $value): ?array
    {
        if ($value instanceof \stdClass) {
            $value = json_decode(json_encode($value), true);
        }
        if (! is_array($value) || $value === []) {
            return null;
        }
        if (array_is_list($value)) {
            return null;
        }

        return $value;
    }

    /**
     * Merge draft layers: if the client sends an empty value for certain keys, keep the previous session value
     * (avoids wiping lastName/emirate when a save races before Vue flushes the form).
     *
     * @param  array<string, mixed>  $prev
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private static function mergeDraftLayerPreservingFilled(array $prev, array $incoming, array $preserveKeysWhenIncomingEmpty): array
    {
        foreach ($preserveKeysWhenIncomingEmpty as $k) {
            if (! array_key_exists($k, $incoming)) {
                continue;
            }
            $iv = $incoming[$k];
            $pv = $prev[$k] ?? null;
            if (($iv === '' || $iv === null) && $pv !== null && (string) $pv !== '') {
                unset($incoming[$k]);
            }
        }

        return array_merge($prev, $incoming);
    }

    /**
     * Keep billing fields aligned between contact and address layers so step 1 and step 2 / session reload
     * never drop city (or other shared keys) when one payload omits them.
     *
     * @param  array<string, mixed>  $contact
     * @param  array<string, mixed>  $address
     */
    private static function syncCheckoutDraftContactAddressLayers(array &$contact, array &$address): void
    {
        $keys = ['companyName', 'firstName', 'lastName', 'street', 'postcode', 'city', 'emirate', 'country'];
        foreach ($keys as $k) {
            $cv = $contact[$k] ?? null;
            $av = $address[$k] ?? null;
            $cEmpty = $cv === null || $cv === '' || (is_string($cv) && trim($cv) === '');
            $aEmpty = $av === null || $av === '' || (is_string($av) && trim($av) === '');
            if ($cEmpty && ! $aEmpty) {
                $contact[$k] = $av;
            }
            if ($aEmpty && ! $cEmpty) {
                $address[$k] = $cv;
            }
        }

        $cPhone = trim((string) ($contact['phone'] ?? ''));
        $aPhone = trim((string) ($address['phone_number'] ?? $address['phone'] ?? ''));
        if ($cPhone === '' && $aPhone !== '') {
            $contact['phone'] = $aPhone;
        }
        if ($aPhone === '' && $cPhone !== '') {
            $address['phone_number'] = $cPhone;
        }
    }

    /**
     * New session checkout_draft from account profile + saved addresses + visitor geo (no merge with prior draft).
     *
     * @return array<string, mixed>
     */
    private function createSeededCheckoutDraftForUser(Request $request, int $userId, int $currentStep): array
    {
        $layers = $this->checkoutService->getCheckoutProfileLayersForUser($userId);
        $defaultAddr = $layers['defaultAddress'];
        $seed = $this->checkoutService->buildCheckoutDraftSeedFromPageData([
            'userContactInfo' => $layers['userContactInfo'],
            'defaultAddress' => is_array($defaultAddr) ? $defaultAddr : [],
        ]);
        $seedContact = &$seed['contact_info'];
        $seedAddress = &$seed['address_info'];
        if (! is_array($seedContact)) {
            $seedContact = [];
        }
        if (! is_array($seedAddress)) {
            $seedAddress = [];
        }
        $visitorGeo = $request->session()->get('visitor_geo');
        if (is_array($visitorGeo)) {
            $vCity = isset($visitorGeo['city']) ? trim((string) $visitorGeo['city']) : '';
            if ($vCity !== '' && (($seedContact['city'] ?? '') === '' || $seedContact['city'] === null)) {
                $seedContact['city'] = $vCity;
            }
            $vRegion = isset($visitorGeo['region']) ? trim((string) $visitorGeo['region']) : '';
            if ($vRegion !== '' && (($seedContact['emirate'] ?? '') === '' || $seedContact['emirate'] === null)) {
                $seedContact['emirate'] = $vRegion;
            }
        }
        self::syncCheckoutDraftContactAddressLayers($seedContact, $seedAddress);

        return [
            'user_id' => $userId,
            'contact_info' => $seed['contact_info'],
            'address_info' => $seed['address_info'],
            'payment_method' => '',
            'current_step' => max(1, min(4, $currentStep)),
        ];
    }

    public function __construct(
        protected CheckoutService $checkoutService,
        protected \App\Services\ContentService $contentService
    ) {}

    /**
     * Display the shopping cart page.
     */
    public function cart(Request $request): Response|RedirectResponse
    {
        try {
            $user = Auth::user();
            $data = $this->checkoutService->getCartForDisplay($user->id);
            $slug = current_page_slug();
            $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            $hasItems = ! empty($data['cartItems']);
            if (! $hasItems) {
                $request->session()->forget('checkout_draft');
            } else {
                $existing = $request->session()->get('checkout_draft');
                $validDraft = is_array($existing) && (int) ($existing['user_id'] ?? 0) === (int) $user->id;
                if (! $validDraft) {
                    $draftRow = $this->createSeededCheckoutDraftForUser($request, (int) $user->id, 1);
                    $request->session()->put('checkout_draft', $draftRow);
                }
            }

            return Inertia::render('web/Cart', [
                'cartItems' => $data['cartItems'],
                'total' => $data['total'],
                'currency' => $data['currency'],
                'defaultCurrency' => default_currency(),
                'pageContent' => $pageContent,
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout cart failed: '.$e->getMessage());

            return redirect()->to(web_route('home'))->withErrors(['cart' => 'Failed to load cart.']);
        }
    }

    /**
     * Remove a cart item.
     */
    public function removeCartItem(Request $request): RedirectResponse
    {
        $request->validate(['cart_id' => 'required|integer']);
        try {
            $user = Auth::user();
            $removed = $this->checkoutService->removeCartItem($user->id, (int) $request->cart_id);
            if ($removed) {
                return redirect()->to(web_route('cart'))->with('success', 'Item removed from cart.');
            }
        } catch (\Throwable $e) {
            Log::warning('Remove cart item failed: '.$e->getMessage());
        }

        return back()->withErrors(['cart' => 'Could not remove item.']);
    }

    /**
     * Remove a single package from an ad-package cart item.
     */
    public function removePackageFromCart(Request $request): RedirectResponse
    {
        $request->validate([
            'cart_id' => 'required|integer',
            'package_id' => 'required|integer',
            'option_id' => 'nullable|integer',
        ]);
        try {
            $user = Auth::user();
            $removed = $this->checkoutService->removePackageFromCart(
                $user->id,
                (int) $request->cart_id,
                (int) $request->package_id,
                $request->filled('option_id') ? (int) $request->option_id : null
            );
            if ($removed) {
                return redirect()->to(web_route('cart'))->with('success', 'Package removed from cart.');
            }
        } catch (\Throwable $e) {
            Log::warning('Remove package from cart failed: '.$e->getMessage());
        }

        return back()->withErrors(['cart' => 'Could not remove package.']);
    }

    /**
     * Empty the cart.
     */
    public function emptyCart(): RedirectResponse
    {
        try {
            $user = Auth::user();
            $this->checkoutService->emptyCart($user->id);
            session()->forget('checkout_draft');

            return redirect()->to(web_route('cart'))->with('success', 'Cart emptied.');
        } catch (\Throwable $e) {
            Log::warning('Empty cart failed: '.$e->getMessage());

            return back()->withErrors(['cart' => 'Could not empty cart.']);
        }
    }

    /**
     * Add a subscription to the cart.
     */
    public function addSubscription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
        ]);
        try {
            $user = Auth::user();
            $this->checkoutService->addSubscriptionToCart(
                $user->id,
                (int) $validated['subscription_id'],
                (float) $validated['price'],
                $validated['currency'] ?? null
            );

            return redirect()->to(web_route('cart'))->with('success', 'Subscription added to cart.');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        } catch (\Throwable $e) {
            Log::warning('Add subscription to cart failed: '.$e->getMessage());

            return back()->withErrors(['cart' => 'Could not add subscription.']);
        }
    }

    /**
     * Add ad package selection to cart (validates and computes via service).
     */
    public function addAdPackageSelection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ad_id' => 'required|integer|exists:ads,id',
            'simple_packages' => 'nullable|array',
            'simple_packages.*.package_id' => 'required|integer|exists:packages,id',
            'simple_packages.*.option_id' => 'required|integer|exists:package_options,id',
            'promotion_packages' => 'nullable|array',
            'promotion_packages.*' => 'integer|exists:packages,id',
            'boost_packages' => 'nullable|array',
            'boost_packages.*' => 'integer|exists:packages,id',
        ]);
        try {
            $result = $this->checkoutService->computeAndValidateAdPackageSelection($validated);
            $user = Auth::user();
            $this->checkoutService->addAdPackageSelectionToCart(
                $user->id,
                (int) $validated['ad_id'],
                $result['selection'],
                $result['totalPrice'],
                $result['currency']
            );

            return redirect()->to(web_route('cart'))->with('success', 'Packages added to cart.');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['packages' => $e->getMessage()]);
        } catch (\Throwable $e) {
            Log::warning('Add ad package selection failed: '.$e->getMessage());

            return back()->withErrors(['packages' => 'Could not add packages.']);
        }
    }

    /**
     * Display the checkout page (data loaded from service).
     */
    public function checkout(Request $request): Response|RedirectResponse
    {
        try {
            $user = Auth::user();
            $completedOrder = session('completedOrder');
            $draftRaw = session('checkout_draft');

            if (! is_array($draftRaw) || (int) ($draftRaw['user_id'] ?? 0) !== (int) $user->id) {
                $draftRaw = null;
            }

            $initialStep = 1;
            if ($request->filled('step')) {
                $initialStep = max(1, min(4, (int) $request->query('step')));
            } elseif ($draftRaw && isset($draftRaw['current_step'])) {
                $initialStep = max(1, min(4, (int) $draftRaw['current_step']));
            }

            $data = $this->checkoutService->getCheckoutPageData(
                $user->id,
                $initialStep,
                $completedOrder
            );
            $slug = current_page_slug();
            $data['pageContent'] = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            // No draft yet: seed session from profile/address so data survives first navigation (e.g. Home) without waiting for JS save.
            if ($draftRaw === null && $initialStep < 4) {
                $draftRaw = $this->createSeededCheckoutDraftForUser($request, (int) $user->id, $initialStep);
                $request->session()->put('checkout_draft', $draftRaw);
                $request->session()->save();
            }

            if (is_array($draftRaw) && isset($draftRaw['contact_info'], $draftRaw['address_info'])
                && is_array($draftRaw['contact_info']) && ! array_is_list($draftRaw['contact_info'])
                && is_array($draftRaw['address_info']) && ! array_is_list($draftRaw['address_info'])) {
                self::syncCheckoutDraftContactAddressLayers($draftRaw['contact_info'], $draftRaw['address_info']);
                $request->session()->put('checkout_draft', $draftRaw);
            }

            $data['checkoutDraft'] = $draftRaw ? [
                'contact' => self::draftAssocArrayOrNull($draftRaw['contact_info'] ?? null),
                'address' => self::draftAssocArrayOrNull($draftRaw['address_info'] ?? null),
                'paymentMethod' => $draftRaw['payment_method'] ?? null,
                /** Same as session `current_step`; `initialStep` is the source for the active step. */
                'currentStep' => isset($draftRaw['current_step']) ? (int) $draftRaw['current_step'] : null,
            ] : null;

            return Inertia::render('web/Checkout', $data);
        } catch (\Throwable $e) {
            Log::error('Checkout page failed: '.$e->getMessage());

            return redirect()->to(web_route('cart'))->withErrors(['checkout' => 'Failed to load checkout.']);
        }
    }

    /**
     * Save current checkout draft in session for this logged in user.
     */
    public function saveCheckoutDraft(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'contact_info' => 'nullable|array',
            'address_info' => 'nullable|array',
            'payment_method' => 'nullable|string|max:50',
            'current_step' => 'nullable|integer|min:1|max:4',
        ]);

        $existingDraft = $request->session()->get('checkout_draft', []);
        if (! is_array($existingDraft) || (int) ($existingDraft['user_id'] ?? 0) !== (int) $user->id) {
            $existingDraft = [];
        }

        $incomingContact = $validated['contact_info'] ?? [];
        $incomingAddress = $validated['address_info'] ?? [];
        if (! is_array($incomingContact) || array_is_list($incomingContact)) {
            $incomingContact = [];
        }
        if (! is_array($incomingAddress) || array_is_list($incomingAddress)) {
            $incomingAddress = [];
        }

        $prevContact = $existingDraft['contact_info'] ?? [];
        if (! is_array($prevContact) || array_is_list($prevContact)) {
            $prevContact = [];
        }
        $prevAddress = $existingDraft['address_info'] ?? [];
        if (! is_array($prevAddress) || array_is_list($prevAddress)) {
            $prevAddress = [];
        }

        $contactPreserve = ['companyName', 'firstName', 'lastName', 'email', 'phone', 'street', 'postcode', 'city', 'emirate', 'country'];
        // Note: selectedAddressId is intentionally omitted — incoming null means "New address" tab and must overwrite a previous saved id.
        $addressPreserve = ['street', 'postcode', 'city', 'emirate', 'country', 'phone_number', 'companyName', 'firstName', 'lastName'];

        $contactIn = self::mergeDraftLayerPreservingFilled($prevContact, $incomingContact, $contactPreserve);
        $addressIn = self::mergeDraftLayerPreservingFilled($prevAddress, $incomingAddress, $addressPreserve);
        self::syncCheckoutDraftContactAddressLayers($contactIn, $addressIn);

        $draft = [
            'user_id' => (int) $user->id,
            'contact_info' => $contactIn,
            'address_info' => $addressIn,
            'payment_method' => $validated['payment_method'] ?? ($existingDraft['payment_method'] ?? ''),
            'current_step' => isset($validated['current_step'])
                ? (int) $validated['current_step']
                : (int) ($existingDraft['current_step'] ?? 1),
        ];

        $request->session()->put('checkout_draft', $draft);
        $request->session()->save();

        return response()->json(['success' => true, 'draft' => $draft]);
    }

    /**
     * Debug helper to inspect current checkout draft in browser.
     */
    public function debugCheckoutDraft(Request $request): \Illuminate\Http\JsonResponse
    {
        abort_unless(config('app.debug'), 404);

        return response()->json([
            'session_id' => $request->session()->getId(),
            'checkout_draft' => session('checkout_draft'),
            'completed_order' => session('completedOrder'),
        ]);
    }

    /**
     * Save a new address for the current user (JSON response for checkout).
     */
    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'street' => 'required|string|max:255',
            'postcode' => 'nullable|string|max:50',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'emirate' => 'nullable|string|max:100',
            'phone_number' => 'nullable|string|max:50',
        ]);
        $user = Auth::user();
        try {
            $address = $this->checkoutService->createAddress($user->id, $validated);

            return response()->json(['address' => $address]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::error('Save address failed: '.$e->getMessage());

            return response()->json(['message' => 'Failed to save address.'], 500);
        }
    }

    /**
     * Place order with wallet and redirect to thanks step.
     */
    public function placeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:wallet',
            'contact_info' => 'required|array',
            'contact_info.email' => 'nullable|email',
            'contact_info.phone' => 'nullable|string|max:50',
            'user_address_id' => 'nullable|integer|exists:user_addresses,id',
        ]);
        $user = Auth::user();
        $contactInfo = $validated['contact_info'];
        $userAddressId = isset($validated['user_address_id']) ? (int) $validated['user_address_id'] : null;

        try {
            $summary = $this->checkoutService->placeOrderWithWallet($user->id, $contactInfo, $userAddressId);
        } catch (\InvalidArgumentException $e) {
            return redirect()->to(web_route('checkout', ['step' => 3]))->withErrors(['payment' => $e->getMessage()]);
        } catch (\Throwable $e) {
            Log::error('Place order failed: '.$e->getMessage());

            return redirect()->to(web_route('checkout', ['step' => 3]))->withErrors(['payment' => 'Failed to place order.']);
        }
        $request->session()->forget('checkout_draft');

        return redirect()->to(web_route('checkout', ['step' => 4]))->with('completedOrder', $summary);
    }

    /**
     * Mark order as paid and redirect to checkout step 4 (data from CheckoutService).
     */
    public function confirmOrderPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate(['order_id' => 'required|integer|exists:orders,id']);
        try {
            $user = Auth::user();
            $summary = $this->checkoutService->confirmOrderPaymentForUser($user->id, (int) $validated['order_id']);
            $request->session()->forget('checkout_draft');

            return redirect()->to(web_route('checkout', ['step' => 4]))->with('completedOrder', $summary);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->withErrors(['order' => 'Order not found.']);
        } catch (\Throwable $e) {
            Log::warning('Confirm order payment failed: '.$e->getMessage());

            return back()->withErrors(['order' => 'Could not confirm payment.']);
        }
    }
}
