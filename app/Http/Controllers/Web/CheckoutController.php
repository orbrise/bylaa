<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use App\Models\UserAddress;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService
    ) {}

    /**
     * Display the shopping cart page.
     */
    public function cart(): Response
    {
        $user = Auth::user();
        $data = $this->checkoutService->getCartForDisplay($user->id);

        return Inertia::render('web/Cart', [
            'cartItems' => $data['cartItems'],
            'total' => $data['total'],
            'currency' => $data['currency'],
            'defaultCurrency' => default_currency(),
        ]);
    }

    /**
     * Remove a cart item.
     */
    public function removeCartItem(Request $request)
    {
        $request->validate(['cart_id' => 'required|integer']);
        $user = Auth::user();
        $removed = $this->checkoutService->removeCartItem($user->id, (int) $request->cart_id);
        if ($removed) {
            return redirect()->route('cart')->with('success', 'Item removed from cart.');
        }
        return back()->withErrors(['cart' => 'Could not remove item.']);
    }

    /**
     * Remove a single package from an ad-package cart item.
     */
    public function removePackageFromCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer',
            'package_id' => 'required|integer',
            'option_id' => 'nullable|integer',
        ]);
        $user = Auth::user();
        $removed = $this->checkoutService->removePackageFromCart(
            $user->id,
            (int) $request->cart_id,
            (int) $request->package_id,
            $request->filled('option_id') ? (int) $request->option_id : null
        );
        if ($removed) {
            return redirect()->route('cart')->with('success', 'Package removed from cart.');
        }
        return back()->withErrors(['cart' => 'Could not remove package.']);
    }

    /**
     * Empty the cart.
     */
    public function emptyCart()
    {
        $user = Auth::user();
        $this->checkoutService->emptyCart($user->id);
        return redirect()->route('cart')->with('success', 'Cart emptied.');
    }

    /**
     * Add a subscription (account upgrade) to the cart and redirect to cart page.
     */
    public function addSubscription(Request $request)
    {
        $request->validate([
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
        ]);
        $user = Auth::user();
        $subscriptionId = (int) $request->subscription_id;
        $price = (float) $request->price;
        $currency = $request->filled('currency') ? $request->currency : null;
        $this->checkoutService->addSubscriptionToCart($user->id, $subscriptionId, $price, $currency);
        return redirect()->route('cart')->with('success', 'Subscription added to cart.');
    }

    /**
     * Add ad package selection to cart (pending; not saved to ad_package until after payment).
     */
    public function addAdPackageSelection(Request $request)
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
        $hasSimple = ! empty($validated['simple_packages']);
        $hasPromotion = ! empty($validated['promotion_packages']);
        $hasBoost = ! empty($validated['boost_packages']);
        if (! $hasSimple && ! $hasPromotion && ! $hasBoost) {
            return back()->withErrors(['packages' => 'Please select at least one package.']);
        }
        $ad = \App\Models\Ad::findOrFail($validated['ad_id']);
        $totalPrice = 0;
        $currency = default_currency();
        if ($hasSimple) {
            foreach ($validated['simple_packages'] as $sp) {
                $option = \App\Models\PackageOption::find($sp['option_id']);
                if (! $option || $option->package_id != ($sp['package_id'] ?? 0)) {
                    return back()->withErrors(['packages' => 'Invalid package option selected.']);
                }
                $totalPrice += (float) $option->price;
                $currency = $option->currency ?? $currency;
            }
        }
        if ($hasPromotion) {
            foreach ($validated['promotion_packages'] as $id) {
                $pkg = \App\Models\Package::find($id);
                if (! $pkg || $pkg->type !== 1) {
                    return back()->withErrors(['packages' => 'Invalid promotion package.']);
                }
                $totalPrice += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }
        if ($hasBoost) {
            foreach ($validated['boost_packages'] as $id) {
                $pkg = \App\Models\Package::find($id);
                if (! $pkg || $pkg->type !== 2) {
                    return back()->withErrors(['packages' => 'Invalid boost package.']);
                }
                $totalPrice += (float) ($pkg->price ?? 0);
                $currency = $pkg->currency ?? $currency;
            }
        }
        if ($totalPrice <= 0) {
            return back()->withErrors(['packages' => 'Invalid selection. Total must be greater than zero.']);
        }
        $selection = [
            'simple_packages' => $validated['simple_packages'] ?? [],
            'promotion_packages' => $validated['promotion_packages'] ?? [],
            'boost_packages' => $validated['boost_packages'] ?? [],
        ];
        $user = Auth::user();
        $this->checkoutService->addAdPackageSelectionToCart($user->id, (int) $validated['ad_id'], $selection, (float) $totalPrice, $currency);
        return redirect()->route('cart')->with('success', 'Packages added to cart.');
    }

    /**
     * Display the checkout page.
     */
    public function checkout(Request $request): Response
    {
        $user = Auth::user();
        $data = $this->checkoutService->getCartForDisplay($user->id);

        $cartItems = $data['cartItems'];
        $total = $data['total'];
        $currency = $data['currency'];

        // Emirates (States for UAE)
        $emirates = State::whereHas('country', function ($q) {
            $q->where('iso_code', 'AE');
        })->orderBy('sort_order')->get()->map(fn ($state) => [
            'id' => $state->id,
            'name' => $state->name,
            'iso_code' => $state->iso_code,
        ]);

        $countries = Country::orderBy('sort_order')->get()->map(fn ($country) => [
            'id' => $country->id,
            'name' => $country->name,
            'iso_code' => $country->iso_code,
        ]);

        $wallet = $user->wallet;
        $walletBalance = $wallet ? (float) $wallet->balance : 0.0;
        $walletCurrency = $wallet ? ($wallet->currency ?? $currency) : $currency;

        $existingAddresses = [];
        $userContactInfo = [];
        $defaultAddress = null;
        if ($user) {
            $nameParts = explode(' ', trim($user->name ?? ''), 2);
            $userContactInfo = [
                'companyName' => $user->company_name ?? '',
                'firstName' => $nameParts[0] ?? '',
                'lastName' => $nameParts[1] ?? '',
                'email' => $user->email ?? '',
                'phone' => '',
            ];
            $addresses = UserAddress::where('user_id', $user->id)
                ->with(['country', 'state'])
                ->get();
            $existingAddresses = $addresses->map(function ($addr) use ($user) {
                return [
                    'id' => $addr->id,
                    'company' => $user->company_name ?? null,
                    'firstName' => (explode(' ', trim($user->name ?? ''), 2))[0] ?? '',
                    'lastName' => (explode(' ', trim($user->name ?? ''), 2))[1] ?? '',
                    'street' => $addr->street,
                    'postcode' => $addr->postcode,
                    'city' => $addr->city,
                    'emirate' => $addr->state?->name,
                    'country' => $addr->country?->name ?? '',
                    'phone_number' => $addr->phone_number,
                ];
            })->toArray();
            if (!empty($existingAddresses)) {
                $first = $existingAddresses[0];
                $userContactInfo['phone'] = $first['phone_number'] ?? '';
                $defaultAddress = [
                    'id' => $first['id'],
                    'companyName' => $first['company'] ?? '',
                    'firstName' => $first['firstName'] ?? '',
                    'lastName' => $first['lastName'] ?? '',
                    'street' => $first['street'] ?? '',
                    'postcode' => $first['postcode'] ?? '',
                    'city' => $first['city'] ?? '',
                    'emirate' => $first['emirate'] ?? '',
                    'country' => $first['country'] ?? '',
                    'phone_number' => $first['phone_number'] ?? '',
                ];
            }
        }

        // Flash data: after order is completed and cart emptied, show completed order on step 4
        $completedOrder = session('completedOrder');
        $initialStep = (int) $request->query('step', 1);
        if ($initialStep < 1 || $initialStep > 4) {
            $initialStep = 1;
        }

        return Inertia::render('web/Checkout', [
            'cartItems' => $cartItems,
            'total' => $total,
            'currency' => $currency,
            'walletBalance' => $walletBalance,
            'walletCurrency' => $walletCurrency,
            'defaultCurrency' => default_currency(),
            'emirates' => $emirates,
            'countries' => $countries,
            'existingAddresses' => $existingAddresses,
            'userContactInfo' => $userContactInfo,
            'defaultAddress' => $defaultAddress,
            'completedOrder' => $completedOrder,
            'initialStep' => $initialStep,
        ]);
    }

    /**
     * Place order with wallet: create order, deduct balance, persist ad_packages/subscriptions, empty cart, redirect to thanks step.
     */
    public function placeOrder(Request $request)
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
            $summary = $this->checkoutService->placeOrderWithWallet(
                $user->id,
                $contactInfo,
                $userAddressId
            );
        } catch (\InvalidArgumentException $e) {
            return redirect()->route('checkout', ['step' => 3])->withErrors(['payment' => $e->getMessage()]);
        }

        return redirect()->route('checkout', ['step' => 4])->with('completedOrder', $summary);
    }

    /**
     * Mark order as paid and redirect to checkout step 4 with completed order data (flash).
     * Call this after payment success; flashes order summary so Complete Order step shows data when cart is empty.
     */
    public function confirmOrderPayment(Request $request)
    {
        $request->validate(['order_id' => 'required|integer|exists:orders,id']);
        $user = Auth::user();
        $order = \App\Models\Order::where('id', $request->order_id)->where('user_id', $user->id)->firstOrFail();
        $this->checkoutService->markOrderPaid($order);
        $summary = $this->checkoutService->getOrderSummaryForDisplay($order->fresh());
        return redirect()->route('checkout', ['step' => 4])->with('completedOrder', $summary);
    }
}
