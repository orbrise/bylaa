<?php

use App\Http\Controllers\Web\WebController;
use App\Http\Controllers\Web\MyAccountController;
use App\Http\Controllers\Web\AdController;
use App\Http\Controllers\Web\AdListingController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\WishlistController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [WebController::class, 'home'])->name('home');

Route::get('category/{slug}', [CategoryController::class, 'index'])->name('category');
Route::get('categoryListing/{slug?}', [AdListingController::class, 'index'])->name('categoryListing');
Route::get('ad/{slug}', [WebController::class, 'adDetails'])->name('ad.details');
Route::get('seller/{id}', [WebController::class, 'sellerProfile'])->name('seller.profile');
Route::get('my-profile', [WebController::class, 'myProfile'])->middleware(['auth'])->name('my-profile');
Route::get('post', [WebController::class, 'postAd'])->middleware(['auth'])->name('post');

// Ad creation routes
Route::prefix('ads')->middleware(['auth'])->group(function () {
    Route::post('init', [AdController::class, 'init'])->name('ads.init');
    Route::post('save-step', [AdController::class, 'saveStep'])->name('ads.save-step');
    Route::get('draft', [AdController::class, 'getDraft'])->name('ads.draft');
    Route::get('category-attributes', [AdController::class, 'getCategoryAttributes'])->name('ads.category-attributes');
    Route::post('upload-images', [AdController::class, 'uploadImages'])->name('ads.upload-images');
    Route::post('remove-image', [AdController::class, 'removeImage'])->name('ads.remove-image');
    Route::post('store', [AdController::class, 'store'])->name('ads.store');
});














Route::get('my-account', [MyAccountController::class, 'myAccount'])->middleware(['auth'])->name('my-account');
Route::get('my-account/my-ads', [MyAccountController::class, 'myAds'])->middleware(['auth'])->name('my-account.my-ads');
Route::get('my-account/upgrade', [MyAccountController::class, 'upgradeAccount'])->middleware(['auth'])->name('my-account.upgrade');
Route::get('my-account/notifications', [MyAccountController::class, 'notificationCentre'])->middleware(['auth'])->name('my-account.notifications');
Route::get('my-account/messages', [MyAccountController::class, 'messages'])->middleware(['auth'])->name('my-account.messages');
Route::get('my-account/wallet', [MyAccountController::class, 'myWallet'])->middleware(['auth'])->name('my-account.wallet');
Route::get('my-account/reviews', [MyAccountController::class, 'myReviews'])->middleware(['auth'])->name('my-account.reviews');
Route::get('my-account/settings', [MyAccountController::class, 'settings'])->middleware(['auth'])->name('my-account.settings');
Route::get('my-account/wishlist', [WishlistController::class, 'index'])->middleware(['auth'])->name('my-account.wishlist');
Route::get('my-account/favorites', [WishlistController::class, 'favorites'])->middleware(['auth'])->name('my-account.favorites');

// Wishlist routes
Route::prefix('wishlist')->middleware(['auth'])->group(function () {
    Route::post('toggle/{ad}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('status', [WishlistController::class, 'getStatus'])->name('wishlist.status');
    Route::delete('{ad}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});


require __DIR__ . '/settings.php';
