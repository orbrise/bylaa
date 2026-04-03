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
use App\Http\Controllers\Admin\Auth\AdminPasswordResetController;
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

    Route::get('/forgot-password', [AdminPasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [AdminPasswordResetController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [AdminPasswordResetController::class, 'show'])->name('password.reset');
    Route::post('/reset-password', [AdminPasswordResetController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

// Admin Protected Routes (RBAC via admin.permission middleware)
Route::middleware(['auth:admin', 'verified', 'admin.permission'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])
        ->middleware('permission:View Dashboard')
        ->name('dashboard');

    // Users Management (Admin Users)
    Route::prefix('users')->name('users.')->middleware('permission:View Admin Users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/create', [AdminUserController::class, 'create'])->middleware('permission:Create Admin Users')->name('create');
        Route::post('/', [AdminUserController::class, 'store'])->middleware('permission:Create Admin Users')->name('store');
        Route::get('/roles', [AdminUserController::class, 'roles'])->middleware('permission:View Roles')->name('roles');
        Route::get('/roles/create', [AdminUserController::class, 'createRole'])->middleware('permission:Create Roles')->name('roles.create');
        Route::post('/roles', [AdminUserController::class, 'storeRole'])->middleware('permission:Create Roles')->name('roles.store');
        Route::get('/roles/{role}/edit', [AdminUserController::class, 'editRole'])->middleware('permission:Edit Roles')->name('roles.edit');
        Route::get('/roles/{role}', [AdminUserController::class, 'showRole'])->middleware('permission:View Roles')->name('roles.show');
        Route::put('/roles/{role}', [AdminUserController::class, 'updateRole'])->middleware('permission:Edit Roles')->name('roles.update');
        Route::get('/{admin}', [AdminUserController::class, 'show'])->name('show');
        Route::get('/{admin}/edit', [AdminUserController::class, 'edit'])->middleware('permission:Edit Admin Users')->name('edit');
        Route::put('/{admin}', [AdminUserController::class, 'update'])->middleware('permission:Edit Admin Users')->name('update');
        Route::delete('/{admin}', [AdminUserController::class, 'destroy'])->middleware('permission:Delete Admin Users')->name('destroy');
    });

    // Orders
    Route::prefix('orders')->name('orders.')->middleware('permission:View Orders')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    });

    // Customers (Website Users)
    Route::prefix('customers')->name('customers.')->middleware('permission:View Customers')->group(function () {
        Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
        Route::get('/{customer}', [AdminCustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [AdminCustomerController::class, 'edit'])->middleware('permission:Edit Customers')->name('edit');
        Route::post('/{customer}/subscription', [AdminCustomerController::class, 'updateSubscription'])->middleware('permission:Edit Customers')->name('update-subscription');
    });

    // Wallets Management
    Route::prefix('wallets')->name('wallets.')->middleware('permission:View Wallets')->group(function () {
        Route::get('/', [AdminWalletController::class, 'index'])->name('index');
        Route::post('/topup', [AdminWalletController::class, 'topup'])->middleware('permission:Manage Wallet Topups')->name('topup');
        Route::post('/transfer', [AdminWalletController::class, 'transfer'])->middleware('permission:Manage Wallet Transfers')->name('transfer');
        Route::get('/search-users', [AdminWalletController::class, 'searchUsers'])->name('search-users');
        Route::get('/get-wallet-by-user', [AdminWalletController::class, 'getWalletByUserId'])->name('get-wallet-by-user');
        Route::put('/{wallet}/toggle-status', [AdminWalletController::class, 'toggleStatus'])->middleware('permission:Edit Wallets')->name('toggle-status');
        Route::get('/{wallet}/transactions', [AdminWalletController::class, 'transactions'])->name('transactions');
    });

    // Transfer Requests
    Route::prefix('transfer-requests')->name('transfer-requests.')->middleware('permission:View Wallets')->group(function () {
        Route::get('/', [AdminWalletController::class, 'transferRequests'])->name('index');
        Route::post('/{transferRequest}/accept', [AdminWalletController::class, 'acceptTransferRequest'])->middleware('permission:Manage Wallet Transfers')->name('accept');
        Route::post('/{transferRequest}/reject', [AdminWalletController::class, 'rejectTransferRequest'])->middleware('permission:Manage Wallet Transfers')->name('reject');
    });

    // Wallet Transactions (All)
    Route::prefix('wallet-transactions')->name('wallet-transactions.')->middleware('permission:View Wallets')->group(function () {
        Route::get('/', [AdminWalletController::class, 'allTransactions'])->name('index');
    });

    // Categories
    Route::prefix('categories')->name('categories.')->middleware('permission:View Categories')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/order', [AdminCategoryController::class, 'order'])->middleware('permission:Manage Category Order')->name('order');
        Route::post('/order', [AdminCategoryController::class, 'updateOrder'])->middleware('permission:Manage Category Order')->name('order.update');
        Route::get('/create', [AdminCategoryController::class, 'create'])->middleware('permission:Create Categories')->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->middleware('permission:Create Categories')->name('store');
        Route::post('/bulk-update', [AdminCategoryController::class, 'bulkUpdate'])->middleware('permission:Edit Categories')->name('bulk-update');

        Route::match(['put', 'patch', 'post'], '/{category}', [AdminCategoryController::class, 'update'])->middleware('permission:Edit Categories')->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->middleware('permission:Delete Categories')->name('destroy');
        Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->middleware('permission:Edit Categories')->name('edit');

        // Subcategories
        Route::get('/{category}/subcategories/create', [AdminCategoryController::class, 'createSubcategory'])->middleware('permission:Create Categories')->name('subcategories.create');
        Route::post('/{category}/subcategories', [AdminCategoryController::class, 'storeSubcategory'])->middleware('permission:Create Categories')->name('subcategories.store');
        Route::get('/{category}/subcategories/{subcategory}/edit', [AdminCategoryController::class, 'editSubcategory'])->middleware('permission:Edit Categories')->name('subcategories.edit');
        Route::match(['put', 'patch', 'post'], '/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'updateSubcategory'])->middleware('permission:Edit Categories')->name('subcategories.update');
        Route::delete('/{category}/subcategories/{subcategory}', [AdminCategoryController::class, 'destroySubcategory'])->middleware('permission:Delete Categories')->name('subcategories.destroy');
    });

    // Category Custom Fields
    Route::get('/categories/{category}/custom-fields', [AdminCustomFieldController::class, 'categoryCustomFields'])->middleware('permission:View Custom Fields')->name('categories.custom-fields');
    Route::get('/categories/{category}/custom-fields/create', [AdminCustomFieldController::class, 'create'])->middleware('permission:Create Custom Fields')->name('categories.custom-fields.create');
    Route::post('/categories/{category}/custom-fields', [AdminCustomFieldController::class, 'store'])->middleware('permission:Create Custom Fields')->name('categories.custom-fields.store');
    Route::get('/categories/{category}/custom-fields/{customField}/edit', [AdminCustomFieldController::class, 'edit'])->middleware('permission:Edit Custom Fields')->name('categories.custom-fields.edit');
    Route::put('/categories/{category}/custom-fields/{customField}', [AdminCustomFieldController::class, 'update'])->middleware('permission:Edit Custom Fields')->name('categories.custom-fields.update');
    Route::patch('/categories/{category}/custom-fields/{customField}/highlighted', [AdminCustomFieldController::class, 'toggleHighlighted'])->middleware('permission:Edit Custom Fields')->name('categories.custom-fields.toggle-highlighted');
    Route::delete('/categories/{category}/custom-fields/{customField}', [AdminCustomFieldController::class, 'destroy'])->middleware('permission:Delete Custom Fields')->name('categories.custom-fields.destroy');

    // Custom Fields (All)
    Route::get('/custom-fields', [AdminCustomFieldController::class, 'index'])->middleware('permission:View Custom Fields')->name('custom-fields.index');

    // Ads
    Route::prefix('ads')->name('ads.')->middleware('permission:View Ads')->group(function () {
        Route::get('/', [AdminAdController::class, 'index'])->name('index');
        Route::get('/create', [AdminAdController::class, 'create'])->middleware('permission:Create Ads')->name('create');
        Route::post('/', [AdminAdController::class, 'store'])->middleware('permission:Create Ads')->name('store');
        Route::get('/{ad}', [AdminAdController::class, 'show'])->name('show');
        Route::get('/{ad}/edit', [AdminAdController::class, 'edit'])->middleware('permission:Edit Ads')->name('edit');
        Route::put('/{ad}', [AdminAdController::class, 'update'])->middleware('permission:Edit Ads')->name('update');
        Route::delete('/{ad}', [AdminAdController::class, 'destroy'])->middleware('permission:Delete Ads')->name('destroy');
    });

    // Locations Management
    Route::prefix('locations')->name('locations.')->middleware('permission:View Locations')->group(function () {
        // City Areas Manage (standalone hub - must be before routes that could match /city-areas/*)
        Route::get('/city-areas/manage', [AdminLocationController::class, 'cityAreasManage'])->name('city-areas.manage');
        Route::get('/city-areas/search', [AdminLocationController::class, 'searchCityAreas'])->name('city-areas.search');
        Route::get('/city-areas/sample-csv', [AdminLocationController::class, 'downloadCityAreasSample'])->name('city-areas.sample-csv');
        Route::post('/city-areas/import', [AdminLocationController::class, 'importCityAreas'])->middleware('permission:Manage City Area Imports')->name('city-areas.import');
        Route::post('/city-areas', [AdminLocationController::class, 'storeSingleCityArea'])->middleware('permission:Create Locations')->name('city-areas.store-single');
        Route::put('/city-areas/{cityArea}', [AdminLocationController::class, 'updateCityAreaManage'])->middleware('permission:Edit Locations')->name('city-areas.update-manage');
        Route::delete('/city-areas/{cityArea}', [AdminLocationController::class, 'destroyCityAreaManage'])->middleware('permission:Delete Locations')->name('city-areas.destroy-manage');

        // Countries
        Route::get('/countries', [AdminLocationController::class, 'countriesIndex'])->name('countries.index');
        Route::get('/countries/create', [AdminLocationController::class, 'createCountry'])->middleware('permission:Create Locations')->name('countries.create');
        Route::post('/countries', [AdminLocationController::class, 'storeCountry'])->middleware('permission:Create Locations')->name('countries.store');
        Route::get('/countries/{country}/edit', [AdminLocationController::class, 'editCountry'])->middleware('permission:Edit Locations')->name('countries.edit');
        Route::put('/countries/{country}', [AdminLocationController::class, 'updateCountry'])->middleware('permission:Edit Locations')->name('countries.update');
        Route::put('/countries/{country}/toggle-top', [AdminLocationController::class, 'toggleCountryTop'])->middleware('permission:Edit Locations')->name('countries.toggle-top');
        Route::delete('/countries/{country}', [AdminLocationController::class, 'destroyCountry'])->middleware('permission:Delete Locations')->name('countries.destroy');

        // States
        Route::get('/states', [AdminLocationController::class, 'statesHub'])->name('states.hub');
        Route::get('/countries/{country}/states', [AdminLocationController::class, 'statesIndex'])->name('states.index');
        Route::get('/countries/{country}/states/create', [AdminLocationController::class, 'createState'])->middleware('permission:Create Locations')->name('states.create');
        Route::post('/countries/{country}/states', [AdminLocationController::class, 'storeState'])->middleware('permission:Create Locations')->name('states.store');
        Route::get('/countries/{country}/states/{state}/edit', [AdminLocationController::class, 'editState'])->middleware('permission:Edit Locations')->name('states.edit');
        Route::put('/countries/{country}/states/{state}', [AdminLocationController::class, 'updateState'])->middleware('permission:Edit Locations')->name('states.update');
        Route::put('/countries/{country}/states/{state}/toggle-top', [AdminLocationController::class, 'toggleStateTop'])->middleware('permission:Edit Locations')->name('states.toggle-top');
        Route::delete('/countries/{country}/states/{state}', [AdminLocationController::class, 'destroyState'])->middleware('permission:Delete Locations')->name('states.destroy');

        // Cities (more specific route first to avoid matching conflicts)
        Route::get('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'citiesIndex'])->name('cities.index');
        Route::get('/cities', [AdminLocationController::class, 'citiesHub'])->name('cities.hub');
        Route::get('/countries/{country}/states/{state}/cities/create', [AdminLocationController::class, 'createCity'])->middleware('permission:Create Locations')->name('cities.create');
        Route::post('/countries/{country}/states/{state}/cities', [AdminLocationController::class, 'storeCity'])->middleware('permission:Create Locations')->name('cities.store');
        Route::post('/countries/{country}/states/{state}/cities/import', [AdminLocationController::class, 'importCities'])->middleware('permission:Manage City Area Imports')->name('cities.import');
        Route::get('/countries/{country}/states/{state}/cities/{city}/edit', [AdminLocationController::class, 'editCity'])->middleware('permission:Edit Locations')->name('cities.edit');
        Route::put('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'updateCity'])->middleware('permission:Edit Locations')->name('cities.update');
        Route::put('/countries/{country}/states/{state}/cities/{city}/toggle-top', [AdminLocationController::class, 'toggleCityTop'])->middleware('permission:Edit Locations')->name('cities.toggle-top');
        Route::put('/countries/{country}/states/{state}/cities/{city}/toggle-popular', [AdminLocationController::class, 'toggleCityPopular'])->middleware('permission:Edit Locations')->name('cities.toggle-popular');
        Route::delete('/countries/{country}/states/{state}/cities/{city}', [AdminLocationController::class, 'destroyCity'])->middleware('permission:Delete Locations')->name('cities.destroy');

        // City Areas
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas', [AdminLocationController::class, 'cityAreasIndex'])->name('city-areas.index');
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas/create', [AdminLocationController::class, 'createCityArea'])->middleware('permission:Create Locations')->name('city-areas.create');
        Route::post('/countries/{country}/states/{state}/cities/{city}/areas', [AdminLocationController::class, 'storeCityArea'])->middleware('permission:Create Locations')->name('city-areas.store');
        Route::get('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}/edit', [AdminLocationController::class, 'editCityArea'])->middleware('permission:Edit Locations')->name('city-areas.edit');
        Route::put('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}', [AdminLocationController::class, 'updateCityArea'])->middleware('permission:Edit Locations')->name('city-areas.update');
        Route::put('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}/toggle-popular', [AdminLocationController::class, 'toggleCityAreaPopular'])->middleware('permission:Edit Locations')->name('city-areas.toggle-popular');
        Route::delete('/countries/{country}/states/{state}/cities/{city}/areas/{cityArea}', [AdminLocationController::class, 'destroyCityArea'])->middleware('permission:Delete Locations')->name('city-areas.destroy');
    });

    // Content: one page; no filters = default content, with filters = scope-specific content
    Route::get('/default-content', [AdminContentController::class, 'showDefault'])->middleware('permission:View Content')->name('content.default');
    Route::put('/default-content', [AdminContentController::class, 'updateDefault'])->middleware('permission:Edit Content')->name('content.default.update');
    Route::put('/content/scope', [AdminContentController::class, 'updateOrCreateByScope'])->middleware('permission:Edit Content')->name('content.update-or-create');
    Route::post('/content', [AdminContentController::class, 'store'])->middleware('permission:Create Content')->name('content.store');
    // Options for Search Content dropdowns (must be before /content/{content} to avoid route conflict)
    Route::get('/default-content/options/subcategories', [AdminContentController::class, 'optionsSubcategories'])->middleware('permission:View Content')->name('content.options.subcategories');
    Route::get('/default-content/options/states', [AdminContentController::class, 'optionsStates'])->middleware('permission:View Content')->name('content.options.states');
    Route::get('/default-content/options/cities', [AdminContentController::class, 'optionsCities'])->middleware('permission:View Content')->name('content.options.cities');
    Route::put('/content/{content}', [AdminContentController::class, 'update'])->middleware('permission:Edit Content')->name('content.update');

    // Pages Management
    Route::prefix('pages')->name('pages.')->middleware('permission:View Pages')->group(function () {
        Route::get('/', [AdminPageController::class, 'index'])->name('index');
        Route::get('/create', [AdminPageController::class, 'create'])->middleware('permission:Create Pages')->name('create');
        Route::post('/', [AdminPageController::class, 'store'])->middleware('permission:Create Pages')->name('store');
        Route::get('/{page}', [AdminPageController::class, 'show'])->name('show');
        Route::get('/{page}/edit', [AdminPageController::class, 'edit'])->middleware('permission:Edit Pages')->name('edit');
        Route::put('/{page}', [AdminPageController::class, 'update'])->middleware('permission:Edit Pages')->name('update');
        Route::delete('/{page}', [AdminPageController::class, 'destroy'])->middleware('permission:Delete Pages')->name('destroy');
    });

    // Blog posts
    Route::prefix('blogs')->name('blogs.')->middleware('permission:View Blogs')->group(function () {
        Route::get('/', [AdminBlogController::class, 'index'])->name('index');
        Route::get('/create', [AdminBlogController::class, 'create'])->middleware('permission:Create Blogs')->name('create');
        Route::post('/', [AdminBlogController::class, 'store'])->middleware('permission:Create Blogs')->name('store');
        Route::get('/{blog_post}', [AdminBlogController::class, 'show'])->name('show');
        Route::get('/{blog_post}/edit', [AdminBlogController::class, 'edit'])->middleware('permission:Edit Blogs')->name('edit');
        Route::put('/{blog_post}', [AdminBlogController::class, 'update'])->middleware('permission:Edit Blogs')->name('update');
        Route::patch('/{blog_post}/publish-status', [AdminBlogController::class, 'updatePublishStatus'])->middleware('permission:Publish Blogs')->name('publish-status');
        Route::delete('/{blog_post}', [AdminBlogController::class, 'destroy'])->middleware('permission:Delete Blogs')->name('destroy');
    });

    // Blog navigation menu (horizontal links on public blog pages)
    Route::prefix('blog-menu')->name('blog-menu.')->group(function () {
        Route::get('/', [AdminBlogController::class, 'blogMenuIndex'])->name('index');
        Route::post('/', [AdminBlogController::class, 'blogMenuStore'])->name('store');
        Route::get('/{blog_menu_item}/edit', [AdminBlogController::class, 'blogMenuEdit'])->name('edit');
        Route::get('/{blog_menu_item}/delete', [AdminBlogController::class, 'blogMenuConfirmDelete'])->name('delete');
        Route::put('/{blog_menu_item}', [AdminBlogController::class, 'blogMenuUpdate'])->name('update');
        Route::delete('/{blog_menu_item}', [AdminBlogController::class, 'blogMenuDestroy'])->name('destroy');
    });

    // Subscriptions Management
    Route::prefix('subscriptions')->name('subscriptions.')->middleware('permission:View Subscriptions')->group(function () {
        Route::get('/', [AdminSubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [AdminSubscriptionController::class, 'create'])->middleware('permission:Create Subscriptions')->name('create');
        Route::post('/', [AdminSubscriptionController::class, 'store'])->middleware('permission:Create Subscriptions')->name('store');
        Route::get('/{subscription}', [AdminSubscriptionController::class, 'show'])->name('show');
        Route::get('/{subscription}/edit', [AdminSubscriptionController::class, 'edit'])->middleware('permission:Edit Subscriptions')->name('edit');
        Route::put('/{subscription}', [AdminSubscriptionController::class, 'update'])->middleware('permission:Edit Subscriptions')->name('update');
        Route::delete('/{subscription}', [AdminSubscriptionController::class, 'destroy'])->middleware('permission:Delete Subscriptions')->name('destroy');
        Route::post('/{subscription}/toggle-status', [AdminSubscriptionController::class, 'toggleStatus'])->middleware('permission:Toggle Subscription Status')->name('toggle-status');
    });

    // Notifications Management
    Route::prefix('notifications')->name('notifications.')->middleware('permission:View Notifications')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/create', [AdminNotificationController::class, 'create'])->middleware('permission:Create Notifications')->name('create');
        Route::post('/', [AdminNotificationController::class, 'store'])->middleware('permission:Create Notifications')->name('store');
        Route::post('/send', [AdminNotificationController::class, 'send'])->middleware('permission:Send Notifications')->name('send');
        Route::get('/email-logs', [AdminNotificationController::class, 'emailLogs'])->name('email-logs');
        Route::get('/templates', [AdminNotificationController::class, 'templates'])->name('templates');
        Route::post('/templates', [AdminNotificationController::class, 'storeTemplate'])->middleware('permission:Create Notifications')->name('templates.store');
        Route::get('/templates/{template}', [AdminNotificationController::class, 'getTemplate'])->name('templates.get');
        Route::put('/templates/{template}', [AdminNotificationController::class, 'updateTemplate'])->middleware('permission:Edit Notifications')->name('templates.update');
        Route::delete('/templates/{template}', [AdminNotificationController::class, 'destroyTemplate'])->middleware('permission:Delete Notifications')->name('templates.destroy');
        Route::get('/{notification}', [AdminNotificationController::class, 'show'])->name('show');
        Route::get('/{notification}/edit', [AdminNotificationController::class, 'edit'])->middleware('permission:Edit Notifications')->name('edit');
        Route::put('/{notification}', [AdminNotificationController::class, 'update'])->middleware('permission:Edit Notifications')->name('update');
        Route::delete('/{notification}', [AdminNotificationController::class, 'destroy'])->middleware('permission:Delete Notifications')->name('destroy');
    });

    // Packages Management
    Route::prefix('packages')->name('packages.')->middleware('permission:View Packages')->group(function () {
        Route::get('/', [AdminPackageController::class, 'index'])->name('index');
        Route::get('/create', [AdminPackageController::class, 'create'])->middleware('permission:Create Packages')->name('create');
        Route::post('/', [AdminPackageController::class, 'store'])->middleware('permission:Create Packages')->name('store');
        Route::post('/bulk-update', [AdminPackageController::class, 'bulkUpdate'])->middleware('permission:Edit Packages')->name('bulk-update');
        Route::get('/{package}', [AdminPackageController::class, 'show'])->name('show');
        Route::get('/{package}/edit', [AdminPackageController::class, 'edit'])->middleware('permission:Edit Packages')->name('edit');
        Route::put('/{package}', [AdminPackageController::class, 'update'])->middleware('permission:Edit Packages')->name('update');
        Route::delete('/{package}', [AdminPackageController::class, 'destroy'])->middleware('permission:Delete Packages')->name('destroy');
    });

    // Contact Submissions (under Settings)
    Route::prefix('contact-submissions')->name('contact-submissions.')->middleware('permission:View Contact Submissions')->group(function () {
        Route::get('/', [AdminContactSubmissionController::class, 'index'])->name('index');
        Route::get('/{contactSubmission}', [AdminContactSubmissionController::class, 'show'])->name('show');
    });

    // Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->middleware('permission:View Settings')->name('settings.index');
    Route::put('/settings', [AdminSettingsController::class, 'update'])->middleware('permission:Edit Settings')->name('settings.update');
    Route::put('/settings/email', [AdminSettingsController::class, 'updateEmail'])->middleware('permission:Edit Settings')->name('settings.update-email');
    Route::put('/settings/payment-methods', [AdminSettingsController::class, 'updatePaymentMethods'])->middleware('permission:Edit Settings')->name('settings.update-payment-methods');
    Route::post('/settings/clear-cache', [AdminSettingsController::class, 'clearCache'])->middleware('permission:Edit Settings')->name('settings.clear-cache');

    // Admin profile (self-service: any authenticated admin; not gated by module permissions)
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/edit', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::get('/account-settings', [AdminProfileController::class, 'accountSettings'])->name('account-settings');
    Route::post('/account-settings/password', [AdminProfileController::class, 'updatePassword'])->name('account-settings.password');

    // Redirect Links (Settings module)
    Route::get('/settings/redirect-links', [AdminRedirectLinkController::class, 'index'])->middleware('permission:Manage Redirect Links')->name('settings.redirect-links.index');
    Route::post('/settings/redirect-links', [AdminRedirectLinkController::class, 'store'])->middleware('permission:Manage Redirect Links')->name('settings.redirect-links.store');
    Route::put('/settings/redirect-links/{redirectLink}', [AdminRedirectLinkController::class, 'update'])->middleware('permission:Manage Redirect Links')->name('settings.redirect-links.update');
    Route::delete('/settings/redirect-links/{redirectLink}', [AdminRedirectLinkController::class, 'destroy'])->middleware('permission:Manage Redirect Links')->name('settings.redirect-links.destroy');

    // Blacklists (Settings module)
    Route::get('/settings/blacklists', [AdminBlacklistController::class, 'index'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.index');
    Route::get('/settings/blacklists/create', [AdminBlacklistController::class, 'create'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.create');
    Route::post('/settings/blacklists', [AdminBlacklistController::class, 'store'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.store');
    Route::get('/settings/blacklists/{blacklist}/edit', [AdminBlacklistController::class, 'edit'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.edit');
    Route::put('/settings/blacklists/{blacklist}', [AdminBlacklistController::class, 'update'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.update');
    Route::delete('/settings/blacklists/{blacklist}', [AdminBlacklistController::class, 'destroy'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.destroy');
    Route::post('/settings/blacklists/bulk-destroy', [AdminBlacklistController::class, 'bulkDestroy'])->middleware('permission:Manage Blacklists')->name('settings.blacklists.bulk-destroy');

    // Car Models Management
    Route::prefix('car-models')->name('car-models.')->middleware('permission:View Car Models')->group(function () {
        Route::get('/manage', [CarModelController::class, 'index'])->name('manage');
        Route::post('/', [CarModelController::class, 'store'])->middleware('permission:Create Car Models')->name('store');
        Route::get('/search', [CarModelController::class, 'search'])->name('search');
        Route::put('/{carModel}', [CarModelController::class, 'update'])->middleware('permission:Edit Car Models')->name('update');
        Route::delete('/{carModel}', [CarModelController::class, 'destroy'])->middleware('permission:Delete Car Models')->name('destroy');
        Route::post('/import', [CarModelController::class, 'import'])->middleware('permission:Create Car Models')->name('import');
        Route::get('/sample-csv', [CarModelController::class, 'downloadSample'])->name('sample-csv');
    });
});
