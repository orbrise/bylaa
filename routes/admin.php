<?php

use App\Http\Controllers\Admin\AdminAdController;
use App\Http\Controllers\Admin\AdminAttributeController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLocationController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "admin" middleware group. Make sure to use the
| admin guard for authentication.
|
*/

// Admin Auth Routes (Public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.store');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

// Admin Protected Routes
Route::middleware(['auth:admin', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    
    // Users Management (Admin Users)
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/roles', [AdminUserController::class, 'roles'])->name('roles');
    });
    
    // Customers (Website Users)
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    
    // Categories
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [AdminCategoryController::class, 'show'])->name('categories.show');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        
    // Subcategories
    Route::post('/categories/{category}/subcategories', [AdminCategoryController::class, 'storeSubcategory'])->name('categories.subcategories.store');
    Route::put('/categories/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'updateSubcategory'])->name('categories.subcategories.update');
    Route::delete('/categories/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'destroySubcategory'])->name('categories.subcategories.destroy');
    
    // Category Attributes
    Route::get('/categories/{category}/attributes', [AdminAttributeController::class, 'categoryAttributes'])->name('categories.attributes');
    Route::post('/categories/{category}/attributes', [AdminAttributeController::class, 'store'])->name('categories.attributes.store');
    Route::put('/categories/{category}/attributes/{attribute}', [AdminAttributeController::class, 'update'])->name('categories.attributes.update');
    Route::delete('/categories/{category}/attributes/{attribute}', [AdminAttributeController::class, 'destroy'])->name('categories.attributes.destroy');
    
    // Attributes (All)
    Route::get('/attributes', [AdminAttributeController::class, 'index'])->name('attributes.index');
    
    // Ads
    Route::get('/ads', [AdminAdController::class, 'index'])->name('ads.index');
    
    // Locations Management
    Route::prefix('locations')->name('locations.')->group(function () {
        // Countries
        Route::get('/countries', [AdminLocationController::class, 'countriesIndex'])->name('countries.index');
        Route::post('/countries', [AdminLocationController::class, 'storeCountry'])->name('countries.store');
        Route::put('/countries/{country}', [AdminLocationController::class, 'updateCountry'])->name('countries.update');
        Route::delete('/countries/{country}', [AdminLocationController::class, 'destroyCountry'])->name('countries.destroy');
        
        // States
        Route::get('/countries/{country}/states', [AdminLocationController::class, 'statesIndex'])->name('states.index');
        Route::post('/countries/{country}/states', [AdminLocationController::class, 'storeState'])->name('states.store');
        Route::put('/countries/{country}/states/{state}', [AdminLocationController::class, 'updateState'])->name('states.update');
        Route::delete('/countries/{country}/states/{state}', [AdminLocationController::class, 'destroyState'])->name('states.destroy');
        
        // Cities
        Route::get('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'citiesIndex'])->name('cities.index');
        Route::post('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'storeCity'])->name('cities.store');
        Route::put('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'updateCity'])->name('cities.update');
        Route::delete('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'destroyCity'])->name('cities.destroy');
    });
    
    // Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/email', [AdminSettingsController::class, 'updateEmail'])->name('settings.update-email');
});

