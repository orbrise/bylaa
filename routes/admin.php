<?php

use App\Http\Controllers\Admin\AdminAdController;
use App\Http\Controllers\Admin\AdminBlacklistController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactSubmissionController;
use App\Http\Controllers\Admin\AdminContentController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminCustomFieldController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLocationController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminRedirectLinkController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\CarModelController;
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
    Route::get('/', [AdminLoginController::class, 'showLoginForm'])->name('index');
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
        Route::get('/create', [AdminUserController::class, 'create'])->name('create');
        Route::post('/', [AdminUserController::class, 'store'])->name('store');
        Route::get('/{admin}', [AdminUserController::class, 'show'])->name('show');
        Route::get('/{admin}/edit', [AdminUserController::class, 'edit'])->name('edit');
        Route::put('/{admin}', [AdminUserController::class, 'update'])->name('update');
        Route::delete('/{admin}', [AdminUserController::class, 'destroy'])->name('destroy');
        Route::get('/roles', [AdminUserController::class, 'roles'])->name('roles');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    });

    // Customers (Website Users)
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
        Route::get('/{customer}', [AdminCustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('edit');
        Route::post('/{customer}/subscription', [AdminCustomerController::class, 'updateSubscription'])->name('update-subscription');
    });

    // Wallets Management
    Route::prefix('wallets')->name('wallets.')->group(function () {
        Route::get('/', [AdminWalletController::class, 'index'])->name('index');
        Route::post('/topup', [AdminWalletController::class, 'topup'])->name('topup');
        Route::post('/transfer', [AdminWalletController::class, 'transfer'])->name('transfer');
        Route::get('/search-users', [AdminWalletController::class, 'searchUsers'])->name('search-users');
        Route::get('/get-wallet-by-user', [AdminWalletController::class, 'getWalletByUserId'])->name('get-wallet-by-user');
        Route::put('/{wallet}/toggle-status', [AdminWalletController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/{wallet}/transactions', [AdminWalletController::class, 'transactions'])->name('transactions');
    });

    // Transfer Requests
    Route::prefix('transfer-requests')->name('transfer-requests.')->group(function () {
        Route::get('/', [AdminWalletController::class, 'transferRequests'])->name('index');
        Route::post('/{transferRequest}/accept', [AdminWalletController::class, 'acceptTransferRequest'])->name('accept');
        Route::post('/{transferRequest}/reject', [AdminWalletController::class, 'rejectTransferRequest'])->name('reject');
    });

    // Wallet Transactions (All)
    Route::prefix('wallet-transactions')->name('wallet-transactions.')->group(function () {
        Route::get('/', [AdminWalletController::class, 'allTransactions'])->name('index');
    });

    // Categories
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/order', [AdminCategoryController::class, 'order'])->name('order');
        Route::post('/order', [AdminCategoryController::class, 'updateOrder'])->name('order.update');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::post('/bulk-update', [AdminCategoryController::class, 'bulkUpdate'])->name('bulk-update');

        Route::match(['put', 'patch', 'post'], '/{category}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');

        // Subcategories
        Route::get('/{category}/subcategories/create', [AdminCategoryController::class, 'createSubcategory'])->name('subcategories.create');
        Route::post('/{category}/subcategories', [AdminCategoryController::class, 'storeSubcategory'])->name('subcategories.store');
        Route::get('/{category}/subcategories/{subcategory}/edit', [AdminCategoryController::class, 'editSubcategory'])->name('subcategories.edit');
        Route::match(['put', 'patch', 'post'], '/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'updateSubcategory'])->name('subcategories.update');
        Route::delete('/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'destroySubcategory'])->name('subcategories.destroy');
    });

    // Category Custom Fields
    Route::get('/categories/{category}/custom-fields', [AdminCustomFieldController::class, 'categoryCustomFields'])->name('categories.custom-fields');
    Route::get('/categories/{category}/custom-fields/create', [AdminCustomFieldController::class, 'create'])->name('categories.custom-fields.create');
    Route::post('/categories/{category}/custom-fields', [AdminCustomFieldController::class, 'store'])->name('categories.custom-fields.store');
    Route::get('/categories/{category}/custom-fields/{customField}/edit', [AdminCustomFieldController::class, 'edit'])->name('categories.custom-fields.edit');
    Route::put('/categories/{category}/custom-fields/{customField}', [AdminCustomFieldController::class, 'update'])->name('categories.custom-fields.update');
    Route::patch('/categories/{category}/custom-fields/{customField}/highlighted', [AdminCustomFieldController::class, 'toggleHighlighted'])->name('categories.custom-fields.toggle-highlighted');
    Route::delete('/categories/{category}/custom-fields/{customField}', [AdminCustomFieldController::class, 'destroy'])->name('categories.custom-fields.destroy');

    // Custom Fields (All)
    Route::get('/custom-fields', [AdminCustomFieldController::class, 'index'])->name('custom-fields.index');

    // Ads
    Route::prefix('ads')->name('ads.')->group(function () {
        Route::get('/', [AdminAdController::class, 'index'])->name('index');
        Route::get('/create', [AdminAdController::class, 'create'])->name('create');
        Route::post('/', [AdminAdController::class, 'store'])->name('store');
        Route::get('/{ad}', [AdminAdController::class, 'show'])->name('show');
        Route::get('/{ad}/edit', [AdminAdController::class, 'edit'])->name('edit');
        Route::put('/{ad}', [AdminAdController::class, 'update'])->name('update');
        Route::delete('/{ad}', [AdminAdController::class, 'destroy'])->name('destroy');
    });

    // Locations Management
    Route::prefix('locations')->name('locations.')->group(function () {
        // City Areas Manage (standalone hub - must be before routes that could match /city-areas/*)
        Route::get('/city-areas/manage', [AdminLocationController::class, 'cityAreasManage'])->name('city-areas.manage');
        Route::get('/city-areas/search', [AdminLocationController::class, 'searchCityAreas'])->name('city-areas.search');
        Route::get('/city-areas/sample-csv', [AdminLocationController::class, 'downloadCityAreasSample'])->name('city-areas.sample-csv');
        Route::post('/city-areas/import', [AdminLocationController::class, 'importCityAreas'])->name('city-areas.import');
        Route::post('/city-areas', [AdminLocationController::class, 'storeSingleCityArea'])->name('city-areas.store-single');
        Route::put('/city-areas/{cityArea}', [AdminLocationController::class, 'updateCityAreaManage'])->name('city-areas.update-manage');
        Route::delete('/city-areas/{cityArea}', [AdminLocationController::class, 'destroyCityAreaManage'])->name('city-areas.destroy-manage');

        // Countries
        Route::get('/countries', [AdminLocationController::class, 'countriesIndex'])->name('countries.index');
        Route::get('/countries/create', [AdminLocationController::class, 'createCountry'])->name('countries.create');
        Route::post('/countries', [AdminLocationController::class, 'storeCountry'])->name('countries.store');
        Route::get('/countries/{country}/edit', [AdminLocationController::class, 'editCountry'])->name('countries.edit');
        Route::put('/countries/{country}', [AdminLocationController::class, 'updateCountry'])->name('countries.update');
        Route::put('/countries/{country}/toggle-top', [AdminLocationController::class, 'toggleCountryTop'])->name('countries.toggle-top');
        Route::delete('/countries/{country}', [AdminLocationController::class, 'destroyCountry'])->name('countries.destroy');

        // States
        Route::get('/states', [AdminLocationController::class, 'statesHub'])->name('states.hub');
        Route::get('/countries/{country}/states', [AdminLocationController::class, 'statesIndex'])->name('states.index');
        Route::get('/countries/{country}/states/create', [AdminLocationController::class, 'createState'])->name('states.create');
        Route::post('/countries/{country}/states', [AdminLocationController::class, 'storeState'])->name('states.store');
        Route::get('/countries/{country}/states/{state}/edit', [AdminLocationController::class, 'editState'])->name('states.edit');
        Route::put('/countries/{country}/states/{state}', [AdminLocationController::class, 'updateState'])->name('states.update');
        Route::put('/countries/{country}/states/{state}/toggle-top', [AdminLocationController::class, 'toggleStateTop'])->name('states.toggle-top');
        Route::delete('/countries/{country}/states/{state}', [AdminLocationController::class, 'destroyState'])->name('states.destroy');

        // Cities (more specific route first to avoid matching conflicts)
        Route::get('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'citiesIndex'])->name('cities.index');
        Route::get('/cities', [AdminLocationController::class, 'citiesHub'])->name('cities.hub');
        Route::get('/countries/{country}/states/{state}/cities/create', [AdminLocationController::class, 'createCity'])->name('cities.create');
        Route::post('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'storeCity'])->name('cities.store');
        Route::post('/countries/{country}/states/{state}/cities/import', [AdminLocationController::class, 'importCities'])->name('cities.import');
        Route::get('/countries/{country}/states/{state}/cities/{city}/edit', [AdminLocationController::class, 'editCity'])->name('cities.edit');
        Route::put('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'updateCity'])->name('cities.update');
        Route::put('/countries/{country}/states/{state}/cities/{city}/toggle-top', [AdminLocationController::class, 'toggleCityTop'])->name('cities.toggle-top');
        Route::put('/countries/{country}/states/{state}/cities/{city}/toggle-popular', [AdminLocationController::class, 'toggleCityPopular'])->name('cities.toggle-popular');
        Route::delete('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'destroyCity'])->name('cities.destroy');

        // City Areas
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas', [AdminLocationController::class, 'cityAreasIndex'])->name('city-areas.index');
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas/create', [AdminLocationController::class, 'createCityArea'])->name('city-areas.create');
        Route::post('/countries/{country}/states/{state}/cities/{city}/areas', [AdminLocationController::class, 'storeCityArea'])->name('city-areas.store');
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}/edit', [AdminLocationController::class, 'editCityArea'])->name('city-areas.edit');
        Route::put('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}', [AdminLocationController::class, 'updateCityArea'])->name('city-areas.update');
        Route::put('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}/toggle-popular', [AdminLocationController::class, 'toggleCityAreaPopular'])->name('city-areas.toggle-popular');
        Route::delete('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}', [AdminLocationController::class, 'destroyCityArea'])->name('city-areas.destroy');
    });

    // Content: one page; no filters = default content, with filters = scope-specific content
    Route::get('/default-content', [AdminContentController::class, 'showDefault'])->name('content.default');
    Route::put('/default-content', [AdminContentController::class, 'updateDefault'])->name('content.default.update');
    Route::put('/content/scope', [AdminContentController::class, 'updateOrCreateByScope'])->name('content.update-or-create');
    Route::post('/content', [AdminContentController::class, 'store'])->name('content.store');
    // Options for Search Content dropdowns (must be before /content/{content} to avoid route conflict)
    Route::get('/default-content/options/subcategories', [AdminContentController::class, 'optionsSubcategories'])->name('content.options.subcategories');
    Route::get('/default-content/options/states', [AdminContentController::class, 'optionsStates'])->name('content.options.states');
    Route::get('/default-content/options/cities', [AdminContentController::class, 'optionsCities'])->name('content.options.cities');
    Route::put('/content/{content}', [AdminContentController::class, 'update'])->name('content.update');

    // Pages Management
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('/', [AdminPageController::class, 'index'])->name('index');
        Route::get('/create', [AdminPageController::class, 'create'])->name('create');
        Route::post('/', [AdminPageController::class, 'store'])->name('store');
        Route::get('/{page}', [AdminPageController::class, 'show'])->name('show');
        Route::get('/{page}/edit', [AdminPageController::class, 'edit'])->name('edit');
        Route::put('/{page}', [AdminPageController::class, 'update'])->name('update');
        Route::delete('/{page}', [AdminPageController::class, 'destroy'])->name('destroy');
    });

    // Blog posts
    Route::prefix('blogs')->name('blogs.')->group(function () {
        Route::get('/', [AdminBlogController::class, 'index'])->name('index');
        Route::get('/create', [AdminBlogController::class, 'create'])->name('create');
        Route::post('/', [AdminBlogController::class, 'store'])->name('store');
        Route::get('/{blog_post}', [AdminBlogController::class, 'show'])->name('show');
        Route::get('/{blog_post}/edit', [AdminBlogController::class, 'edit'])->name('edit');
        Route::put('/{blog_post}', [AdminBlogController::class, 'update'])->name('update');
        Route::patch('/{blog_post}/publish-status', [AdminBlogController::class, 'updatePublishStatus'])->name('publish-status');
        Route::delete('/{blog_post}', [AdminBlogController::class, 'destroy'])->name('destroy');
    });

    // Subscriptions Management
    Route::prefix('subscriptions')->name('subscriptions.')->group(function () {
        Route::get('/', [AdminSubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [AdminSubscriptionController::class, 'create'])->name('create');
        Route::post('/', [AdminSubscriptionController::class, 'store'])->name('store');
        Route::get('/{subscription}', [AdminSubscriptionController::class, 'show'])->name('show');
        Route::get('/{subscription}/edit', [AdminSubscriptionController::class, 'edit'])->name('edit');
        Route::put('/{subscription}', [AdminSubscriptionController::class, 'update'])->name('update');
        Route::delete('/{subscription}', [AdminSubscriptionController::class, 'destroy'])->name('destroy');
        Route::post('/{subscription}/toggle-status', [AdminSubscriptionController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Notifications Management
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/create', [AdminNotificationController::class, 'create'])->name('create');
        Route::post('/', [AdminNotificationController::class, 'store'])->name('store');
        Route::post('/send', [AdminNotificationController::class, 'send'])->name('send');
        Route::get('/email-logs', [AdminNotificationController::class, 'emailLogs'])->name('email-logs');
        Route::get('/templates', [AdminNotificationController::class, 'templates'])->name('templates');
        Route::post('/templates', [AdminNotificationController::class, 'storeTemplate'])->name('templates.store');
        Route::get('/templates/{template}', [AdminNotificationController::class, 'getTemplate'])->name('templates.get');
        Route::put('/templates/{template}', [AdminNotificationController::class, 'updateTemplate'])->name('templates.update');
        Route::delete('/templates/{template}', [AdminNotificationController::class, 'destroyTemplate'])->name('templates.destroy');
        Route::get('/{notification}', [AdminNotificationController::class, 'show'])->name('show');
        Route::get('/{notification}/edit', [AdminNotificationController::class, 'edit'])->name('edit');
        Route::put('/{notification}', [AdminNotificationController::class, 'update'])->name('update');
        Route::delete('/{notification}', [AdminNotificationController::class, 'destroy'])->name('destroy');
    });

    // Packages Management
    Route::prefix('packages')->name('packages.')->group(function () {
        Route::get('/', [AdminPackageController::class, 'index'])->name('index');
        Route::get('/create', [AdminPackageController::class, 'create'])->name('create');
        Route::post('/', [AdminPackageController::class, 'store'])->name('store');
        Route::post('/bulk-update', [AdminPackageController::class, 'bulkUpdate'])->name('bulk-update');
        Route::get('/{package}', [AdminPackageController::class, 'show'])->name('show');
        Route::get('/{package}/edit', [AdminPackageController::class, 'edit'])->name('edit');
        Route::put('/{package}', [AdminPackageController::class, 'update'])->name('update');
        Route::delete('/{package}', [AdminPackageController::class, 'destroy'])->name('destroy');
    });

    // Contact Submissions (under Settings)
    Route::prefix('contact-submissions')->name('contact-submissions.')->group(function () {
        Route::get('/', [AdminContactSubmissionController::class, 'index'])->name('index');
        Route::get('/{contactSubmission}', [AdminContactSubmissionController::class, 'show'])->name('show');
    });

    // Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
    Route::put('/settings/email', [AdminSettingsController::class, 'updateEmail'])->name('settings.update-email');
    Route::put('/settings/payment-methods', [AdminSettingsController::class, 'updatePaymentMethods'])->name('settings.update-payment-methods');
    Route::post('/settings/clear-cache', [AdminSettingsController::class, 'clearCache'])->name('settings.clear-cache');

    // Admin profile
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::get('/account-settings', [AdminProfileController::class, 'accountSettings'])->name('account-settings');
    Route::post('/account-settings/password', [AdminProfileController::class, 'updatePassword'])->name('account-settings.password');

    // Redirect Links (Settings module)
    Route::get('/settings/redirect-links', [AdminRedirectLinkController::class, 'index'])->name('settings.redirect-links.index');
    Route::post('/settings/redirect-links', [AdminRedirectLinkController::class, 'store'])->name('settings.redirect-links.store');
    Route::put('/settings/redirect-links/{redirectLink}', [AdminRedirectLinkController::class, 'update'])->name('settings.redirect-links.update');
    Route::delete('/settings/redirect-links/{redirectLink}', [AdminRedirectLinkController::class, 'destroy'])->name('settings.redirect-links.destroy');

    // Blacklists (Settings module)
    Route::get('/settings/blacklists', [AdminBlacklistController::class, 'index'])->name('settings.blacklists.index');
    Route::get('/settings/blacklists/create', [AdminBlacklistController::class, 'create'])->name('settings.blacklists.create');
    Route::post('/settings/blacklists', [AdminBlacklistController::class, 'store'])->name('settings.blacklists.store');
    Route::get('/settings/blacklists/{blacklist}/edit', [AdminBlacklistController::class, 'edit'])->name('settings.blacklists.edit');
    Route::put('/settings/blacklists/{blacklist}', [AdminBlacklistController::class, 'update'])->name('settings.blacklists.update');
    Route::delete('/settings/blacklists/{blacklist}', [AdminBlacklistController::class, 'destroy'])->name('settings.blacklists.destroy');
    Route::post('/settings/blacklists/bulk-destroy', [AdminBlacklistController::class, 'bulkDestroy'])->name('settings.blacklists.bulk-destroy');

    // Car Models Management
    Route::prefix('car-models')->name('car-models.')->group(function () {
        Route::get('/manage', [CarModelController::class, 'index'])->name('manage');
        Route::post('/', [CarModelController::class, 'store'])->name('store');
        Route::get('/search', [CarModelController::class, 'search'])->name('search');
        Route::put('/{carModel}', [CarModelController::class, 'update'])->name('update');
        Route::delete('/{carModel}', [CarModelController::class, 'destroy'])->name('destroy');
        Route::post('/import', [CarModelController::class, 'import'])->name('import');
        Route::get('/sample-csv', [CarModelController::class, 'downloadSample'])->name('sample-csv');
    });
});
