<?php

use App\Http\Controllers\Web\WebController;
use App\Http\Controllers\Web\MyAccountController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [WebController::class, 'home'])->name('home');

Route::get('category/{slug?}', [WebController::class, 'category'])->name('category');
Route::get('ad/{id}', [WebController::class, 'adDetails'])->name('ad.details');
Route::get('my-profile', [WebController::class, 'myProfile'])->middleware(['auth'])->name('my-profile');
Route::get('post', [WebController::class, 'postAd'])->middleware(['auth'])->name('post');

// Ad creation routes
Route::prefix('ads')->middleware(['auth'])->group(function () {
    Route::post('init', [\App\Http\Controllers\Web\WebAdController::class, 'init'])->name('ads.init');
    Route::post('save-step', [\App\Http\Controllers\Web\WebAdController::class, 'saveStep'])->name('ads.save-step');
    Route::get('draft', [\App\Http\Controllers\Web\WebAdController::class, 'getDraft'])->name('ads.draft');
    Route::get('category-attributes', [\App\Http\Controllers\Web\WebAdController::class, 'getCategoryAttributes'])->name('ads.category-attributes');
    Route::post('upload-images', [\App\Http\Controllers\Web\WebAdController::class, 'uploadImages'])->name('ads.upload-images');
    Route::post('remove-image', [\App\Http\Controllers\Web\WebAdController::class, 'removeImage'])->name('ads.remove-image');
    Route::post('store', [\App\Http\Controllers\Web\WebAdController::class, 'store'])->name('ads.store');
});














Route::get('my-account', [MyAccountController::class, 'myAccount'])->middleware(['auth'])->name('my-account');
Route::get('my-account/my-ads', [MyAccountController::class, 'myAds'])->middleware(['auth'])->name('my-account.my-ads');


require __DIR__ . '/settings.php';
