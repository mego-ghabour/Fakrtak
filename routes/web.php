<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\Tenant\PortalController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1')->name('password.update');

// Root Route (when no subdomain or custom domain matched)
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isSuperAdmin()
            ? redirect()->route('sites.index')
            : redirect()->route('tenant.dashboard');
    }
    return view('welcome');
})->name('welcome');

// Tenant Owner Portal (Protected)
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    Route::get('/', [PortalController::class, 'index'])->name('tenant.dashboard');
    Route::get('/editor', [PortalController::class, 'editor'])->name('tenant.editor');
    Route::post('/site', [PortalController::class, 'update'])->name('tenant.site.update');
    Route::post('/switch-theme/{theme}', [PortalController::class, 'switchTheme'])->name('tenant.site.switch-theme');
    
    // AI Copywriter Generation (Rate Limited)
    Route::post('/ai/generate', [PortalController::class, 'generateAI'])
        ->middleware('throttle:20,1')
        ->name('tenant.ai.generate');

    // Customer Inquiries / Leads & Export
    Route::get('/leads/export', [PortalController::class, 'exportLeads'])->name('tenant.leads.export');
    Route::post('/leads/{lead}/status', [PortalController::class, 'updateLeadStatus'])->name('tenant.leads.status');
    Route::delete('/leads/{lead}', [PortalController::class, 'destroyLead'])->name('tenant.leads.destroy');

    // Custom Static Pages
    Route::post('/pages', [PortalController::class, 'storePage'])->name('tenant.pages.store');
    Route::put('/pages/{page}', [PortalController::class, 'updatePage'])->name('tenant.pages.update');
    Route::delete('/pages/{page}', [PortalController::class, 'destroyPage'])->name('tenant.pages.destroy');

    // Gallery Management
    Route::delete('/gallery/{index}', [PortalController::class, 'destroyGalleryPhoto'])->name('tenant.gallery.destroy');

    // Products & Catalog Management
    Route::post('/products', [PortalController::class, 'storeProduct'])->name('tenant.products.store');
    Route::put('/products/{product}', [PortalController::class, 'updateProduct'])->name('tenant.products.update');
    Route::post('/products/{product}/toggle', [PortalController::class, 'toggleProduct'])->name('tenant.products.toggle');
    Route::delete('/products/{product}', [PortalController::class, 'destroyProduct'])->name('tenant.products.destroy');

    // Account Profile & Password
    Route::post('/profile', [PortalController::class, 'updateProfile'])->name('tenant.profile.update');

    // Domain DNS Verification Check
    Route::post('/verify-domain', [PortalController::class, 'verifyDomain'])->name('tenant.domain.verify');
});

// Super Admin Management (Protected / Admin Area)
Route::middleware(['auth', 'super_admin'])->prefix('admin')->group(function () {
    Route::resource('sites', SiteController::class)->except(['show']);
    Route::post('sites/{site}/switch-theme/{theme}', [SiteController::class, 'switchTheme'])->name('sites.switch-theme');
    Route::post('sites/{site}/toggle-status', [SiteController::class, 'toggleStatus'])->name('sites.toggle-status');
});

// SEO & Search Engine Routes
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('seo.robots');

// Public Site Views & Actions
Route::get('/site/{slug}', [SiteController::class, 'show'])->name('sites.show');
Route::get('/s/{slug}', [SiteController::class, 'show']); // Short URL
Route::get('/site/{slug}/p/{page_slug}', [SiteController::class, 'showPage'])->name('sites.page');
Route::get('/p/{page_slug}', function ($page_slug) {
    $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
    if ($tenant) {
        return app(SiteController::class)->showPage($tenant->slug, $page_slug);
    }
    abort(404);
});
Route::post('/site/{slug}/contact', [SiteController::class, 'submitLead'])
    ->middleware('throttle:10,1')
    ->name('sites.contact');
Route::get('/site/{slug}/whatsapp', [SiteController::class, 'trackWhatsapp'])->name('sites.whatsapp');
Route::post('/site/{slug}/whatsapp-hit', [SiteController::class, 'trackWhatsappHit'])
    ->middleware('throttle:30,1')
    ->name('sites.whatsapp.hit');
