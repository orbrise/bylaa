<?php

use App\Http\Controllers\Web\WebController;
use App\Http\Controllers\Web\MyAccountController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [WebController::class, 'home'])->name('home');

Route::get('category/{slug?}', [WebController::class, 'category'])->name('category');
Route::get('ad/{id}', [WebController::class, 'adDetails'])->name('ad.details');
Route::get('my-profile', [WebController::class, 'myProfile'])->middleware(['auth'])->name('my-profile');
Route::get('post', [WebController::class, 'postAd'])->name('post');














Route::get('my-account', [MyAccountController::class, 'myAccount'])->middleware(['auth'])->name('my-account');
Route::get('my-account/my-ads', [MyAccountController::class, 'myAds'])->middleware(['auth'])->name('my-account.my-ads');


Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
// Route::get('dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/settings.php';
