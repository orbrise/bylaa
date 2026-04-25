<?php

use App\Console\Commands\RebuildPublicWebCache;
use App\Http\Controllers\Web\AdController;
use App\Http\Controllers\Web\AdListingController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ChatController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\EmailTemplatePreviewController;
use App\Http\Controllers\Web\FollowController;
use App\Http\Controllers\Web\LocationListingController;
use App\Http\Controllers\Web\MyAccountController;
use App\Http\Controllers\Web\PackageController;
use App\Http\Controllers\Web\PageController;
use App\Http\Controllers\Web\SearchAlertController;
use App\Http\Controllers\Web\WebController;
use App\Http\Controllers\Web\WishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

// Dev/MCP: browser log shim — avoids 404 HTML responses that Inertia surfaces as overlays.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');

Route::get('/', [WebController::class, 'home'])->name('home');
Route::post('/visitor-location', [WebController::class, 'storeVisitorLocation'])->name('visitor-location.store');
Route::get('/sitemap', [WebController::class, 'sitemap'])->name('sitemap');
Route::get('/dev/email-preview', EmailTemplatePreviewController::class)
    ->withoutMiddleware([
        \App\Http\Middleware\HandleInertiaRequests::class,
        \App\Http\Middleware\SetVisitorLocation::class,
        \App\Http\Middleware\UpdateUserLastActivity::class,
        \App\Http\Middleware\HandleAppearance::class,
    ])
    ->name('dev.email-preview');
// Tooling compatibility endpoint: avoid noisy 404 overlays from browser log watchers.
Route::match(['get', 'post'], '/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok'], 200);
})->name('boost.browser-logs.fallback');
Route::get('/locations-section', [LocationListingController::class, 'locationsSection'])->name('locations.section');
Route::get('/locations-tree', [LocationListingController::class, 'locationsTree'])->name('locations.tree');
Route::get('/categories-tree', [CategoryController::class, 'tree'])->name('categories.tree');
Route::get('/search/ads', [WebController::class, 'searchAds'])->name('search.ads');
Route::get('/rebuild-public-cache', function (RebuildPublicWebCache $cacheCommand) {
    $cacheCommand->rebuildPublicWebCache();

    return response()->json(['message' => 'Public web caches rebuilt successfully.']);
})->name('web.rebuild-public-cache');

// Google OAuth (login / register)
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

/** Request a passwordless login link (email implementation TODO). */
Route::post('/auth/magic-link', function (Request $request) {
    $request->validate([
        'email' => ['required', 'string', 'max:255'],
    ]);

    return response()->json([
        'message' => 'If an account exists for this email, we will send a login link shortly.',
    ]);
})->name('auth.magic-link');

Route::get('/category/{slug}', [CategoryController::class, 'index'])->name('category');
Route::get('/ads', fn () => app(AdListingController::class)->index(null))->name('categoryListing');
Route::get('/ad/{slug}', [WebController::class, 'adDetails'])->name('ad.details')->where('slug', '[a-zA-Z0-9\-]+');
Route::post('/ad/{ad}/contact-seller', [AdController::class, 'contactSeller'])->name('ad.contact-seller');
// Start or get chat conversation (from ad details or elsewhere)
Route::post('/chat/start', [ChatController::class, 'startConversation'])->middleware(['auth'])->name('chat.start');
Route::get('/seller/{id}', [WebController::class, 'sellerProfile'])->name('seller.profile');
Route::get('/post', [WebController::class, 'postAd'])->middleware(['auth'])->name('post');
Route::get('/packages', [PackageController::class, 'index'])->middleware(['auth'])->name('packages');
Route::post('/ad/packages/store', [PackageController::class, 'store'])->middleware(['auth'])->name('packages.store');
Route::post('/search-alerts', [SearchAlertController::class, 'store'])->middleware(['auth'])->name('search-alerts.store');

// Blog routes (must stay before catch-all slug routes)
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Static Pages
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/privacy-policy', function () {
    return app(PageController::class)->show('privacy-policy');
})->name('privacy');
Route::get('/terms', function () {
    return app(PageController::class)->show('terms-and-conditions');
})->name('terms');
Route::get('/anti-scam', function () {
    return app(PageController::class)->show('anti-scam');
})->name('anti-scam');
Route::get('/contact-us', function () {
    return app(PageController::class)->show('contact-us');
})->name('contact');
Route::post('/contact-us', [ContactController::class, 'submit'])->name('contact.submit');

// Cart and Checkout routes (auth required)
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CheckoutController::class, 'cart'])->name('cart');
    Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::get('/checkout/debug-draft', [CheckoutController::class, 'debugCheckoutDraft'])->name('checkout.debug-draft');
    Route::post('/checkout/save-draft', [CheckoutController::class, 'saveCheckoutDraft'])->name('checkout.save-draft');
    Route::post('/checkout/save-address', [CheckoutController::class, 'storeAddress'])->name('checkout.save-address');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::post('/checkout/confirm-payment', [CheckoutController::class, 'confirmOrderPayment'])->name('checkout.confirm-payment');
    Route::post('/cart/remove', [CheckoutController::class, 'removeCartItem'])->name('cart.remove');
    Route::post('/cart/remove-package', [CheckoutController::class, 'removePackageFromCart'])->name('cart.remove-package');
    Route::post('/cart/empty', [CheckoutController::class, 'emptyCart'])->name('cart.empty');
    Route::post('/cart/add-subscription', [CheckoutController::class, 'addSubscription'])->name('cart.add-subscription');
    Route::post('/cart/add-ad-packages', [CheckoutController::class, 'addAdPackageSelection'])->name('cart.add-ad-packages');
});

// Ad creation routes
Route::prefix('/ads')->middleware(['auth'])->group(function () {
    Route::post('/init', [AdController::class, 'init'])->name('ads.init');
    Route::post('/save-step', [AdController::class, 'saveStep'])->name('ads.save-step');
    Route::get('/draft', [AdController::class, 'getDraft'])->name('ads.draft');
    Route::post('/discard', [AdController::class, 'discard'])->name('ads.discard');
    Route::get('/category-custom-fields', [AdController::class, 'getCategoryCustomFields'])->name('ads.category-custom-fields');
    Route::get('/category-attributes', [AdController::class, 'getCategoryCustomFields'])->name('ads.category-attributes'); // Backward compatibility
    Route::get('/car-models', [AdController::class, 'getCarModels'])->name('ads.car-models');
    Route::post('/upload-images', [AdController::class, 'uploadImages'])->name('ads.upload-images');
    Route::post('/remove-image', [AdController::class, 'removeImage'])->name('ads.remove-image');
    Route::post('/reorder-images', [AdController::class, 'reorderImages'])->name('ads.reorder-images');
    Route::post('/store', [AdController::class, 'store'])->name('ads.store');
    Route::patch('/{ad}/deactivate', [AdController::class, 'deactivate'])->name('ads.deactivate');
    Route::patch('/{ad}/activate', [AdController::class, 'activate'])->name('ads.activate');
});

Route::get('/my-profile', [WebController::class, 'myProfile'])->middleware(['auth'])->name('my-profile');

// My Account routes
Route::prefix('/my-account')->middleware(['auth'])->group(function () {
    Route::get('/', [MyAccountController::class, 'myAccount'])->name('my-account');
    Route::get('/my-menu', [MyAccountController::class, 'myMenu'])->name('my-account.my-menu');
    Route::get('/my-ads', [MyAccountController::class, 'myAds'])->name('my-account.my-ads');
    Route::get('/upgrade', [MyAccountController::class, 'upgradeAccount'])->name('my-account.upgrade');
    Route::get('/notifications', [MyAccountController::class, 'notificationCentre'])->name('my-account.notifications');
    Route::post('/notifications/settings', [MyAccountController::class, 'updateNotificationSettings'])->name('my-account.notifications.settings');
    Route::post('/notifications/read-all', [MyAccountController::class, 'markAllNotificationsRead'])->name('my-account.notifications.read-all');
    Route::post('/notifications/{id}/read', [MyAccountController::class, 'markNotificationRead'])->name('my-account.notifications.read');
    Route::post('/notifications/{id}/delete', [MyAccountController::class, 'deleteNotification'])->name('my-account.notifications.delete');
    Route::get('/messages', [MyAccountController::class, 'messages'])->name('my-account.messages');
    Route::get('/my-purchase', [MyAccountController::class, 'myPurchase'])->name('my-account.my-purchase');
    // Chat API (JSON) for messages page and chat modal
    Route::get('/chat/conversations', [ChatController::class, 'index'])->name('chat.conversations.index');
    Route::get('/chat/media', [ChatController::class, 'allMedia'])->name('chat.media');
    Route::get('/chat/conversations/{id}', [ChatController::class, 'show'])->name('chat.conversations.show');
    Route::get('/chat/conversations/{id}/messages', [ChatController::class, 'messages'])->name('chat.conversations.messages');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/send-media', [ChatController::class, 'sendMedia'])->name('chat.send-media');
    Route::post('/chat/sneak-viewed', [ChatController::class, 'markSneakViewed'])->name('chat.sneak-viewed');
    Route::post('/chat/conversations/{id}/starred', [ChatController::class, 'toggleStarred'])->name('chat.conversations.starred');
    Route::post('/chat/conversations/{id}/archived', [ChatController::class, 'toggleArchived'])->name('chat.conversations.archived');
    Route::post('/chat/conversations/{id}/deleted', [ChatController::class, 'toggleDeleted'])->name('chat.conversations.deleted');
    Route::get('/chat/conversations/{id}/media', [ChatController::class, 'media'])->name('chat.conversations.media');
    Route::get('/wallet', [MyAccountController::class, 'walletIndex'])->name('my-account.wallet');
    Route::post('/wallet/topup-request', [MyAccountController::class, 'walletCreateTopupRequest'])->name('my-account.wallet.topup-request');
    Route::get('/wallet/transactions', [MyAccountController::class, 'walletGetTransactions'])->name('my-account.wallet.transactions');
    Route::get('/wallet/topup-requests', [MyAccountController::class, 'walletGetTopupRequests'])->name('my-account.wallet.topup-requests');
    Route::get('/reviews', [MyAccountController::class, 'myReviews'])->name('my-account.reviews');
    Route::get('/settings', [MyAccountController::class, 'settings'])->name('my-account.settings');
    Route::get('/wishlist', function () {
        return redirect()->route('my-account.favorites');
    })->name('my-account.wishlist');
    Route::get('/favorites', [MyAccountController::class, 'favorites'])->name('my-account.favorites');
    Route::get('/following', [MyAccountController::class, 'followPage'])->name('my-account.following');

    // Settings update routes
    Route::post('/settings/account', [MyAccountController::class, 'updateAccount'])->name('my-account.settings.account');
    Route::post('/settings/password', [MyAccountController::class, 'updatePassword'])->name('my-account.settings.password');
    Route::post('/settings/profile', [MyAccountController::class, 'updateProfile'])->name('my-account.settings.profile');
    Route::post('/settings/profile-image', [MyAccountController::class, 'uploadProfileImage'])->name('my-account.settings.profile-image');
    Route::post('/settings/address', [MyAccountController::class, 'saveAddress'])->name('my-account.settings.address');
    Route::delete('/settings/account', [MyAccountController::class, 'deleteAccount'])->name('my-account.settings.delete');
    Route::get('/settings/categories', [MyAccountController::class, 'getCategories'])->name('my-account.settings.categories.get');
    Route::post('/settings/categories', [MyAccountController::class, 'saveCategories'])->name('my-account.settings.categories');
    Route::get('/settings/states', [MyAccountController::class, 'getStates'])->name('my-account.settings.states');
});

// Wish list routes
Route::prefix('/wishlist')->middleware(['auth'])->group(function () {
    Route::post('/toggle/{ad}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/status', [WishlistController::class, 'getStatus'])->name('wishlist.status');
    Route::delete('/{ad}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

// Follow routes
Route::middleware(['auth'])->group(function () {
    Route::post('/user/{user}/follow', [FollowController::class, 'follow'])->name('user.follow');
    Route::delete('/user/{user}/unfollow', [FollowController::class, 'unfollow'])->name('user.unfollow');
});

// Listing filters page (mobile full-screen) - must be before catch-all {slug}
// JSON endpoint for infinite scroll on listing pages
Route::get('/listing/page', [AdListingController::class, 'listingPageJson'])->name('listing.page.json');
Route::get('/listing/filters', [AdListingController::class, 'filtersPage'])->name('listing.filters');
// Category + location: app_url/{categorySlug}/{locationSlug} (any level for each). Before single {slug}.
Route::get('/{categorySlug}/{locationSlug}', [AdListingController::class, 'categoryWithLocation'])
    ->name('listing.category-location')
    ->where('categorySlug', '[a-zA-Z0-9\-]+')
    ->where('locationSlug', '[a-zA-Z0-9\-]+');

// Category or location by slug: app_url/{slug} (main/sub category or state/city/area). Must be last.
Route::get('/{slug}', [AdListingController::class, 'index'])
    ->name('listing')
    ->where('slug', '[a-zA-Z0-9\-]+');
require __DIR__.'/settings.php';
