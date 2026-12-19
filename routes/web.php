<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Public Portfolio Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('projects.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Secure media serving endpoint (supports private S3 / Railway buckets & draft protection)
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');

// Admin Authentication (No Public Registration)
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.store');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Protected Admin Dashboard & Full Portfolio CMS
    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/setup/toggle', [SettingsController::class, 'toggleSetupStep'])->name('setup.toggle');

        // Site Settings (Profile, Page Content, Contact, SEO, General)
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

        Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
        Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');

        Route::get('/settings/content', [SettingsController::class, 'content'])->name('settings.content');
        Route::put('/settings/content', [SettingsController::class, 'updateContent'])->name('settings.content.update');

        Route::get('/settings/general', [SettingsController::class, 'general'])->name('settings.general');
        Route::put('/settings/general', [SettingsController::class, 'updateGeneral'])->name('settings.general.update');

        Route::get('/settings/contact', [SettingsController::class, 'contact'])->name('settings.contact');
        Route::put('/settings/contact', [SettingsController::class, 'updateContact'])->name('settings.contact.update');
        Route::post('/settings/contact/test-email', [SettingsController::class, 'sendTestEmail'])->name('settings.contact.test-email');

        Route::get('/settings/seo', [SettingsController::class, 'seo'])->name('settings.seo');
        Route::put('/settings/seo', [SettingsController::class, 'updateSeo'])->name('settings.seo.update');

        // Projects CRUD
        Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');
        Route::get('/projects/{project}/preview', [AdminProjectController::class, 'preview'])->name('projects.preview');
        Route::patch('/projects/{project}/toggle-published', [AdminProjectController::class, 'togglePublished'])->name('projects.toggle-published');
        Route::patch('/projects/{project}/toggle-featured', [AdminProjectController::class, 'toggleFeatured'])->name('projects.toggle-featured');
        Route::patch('/projects/{project}/order', [AdminProjectController::class, 'updateOrder'])->name('projects.order');

        // Social Links CRUD
        Route::get('/social-links', [SocialLinkController::class, 'index'])->name('social-links.index');
        Route::post('/social-links', [SocialLinkController::class, 'store'])->name('social-links.store');
        Route::put('/social-links/{socialLink}', [SocialLinkController::class, 'update'])->name('social-links.update');
        Route::patch('/social-links/{socialLink}/toggle', [SocialLinkController::class, 'toggle'])->name('social-links.toggle');
        Route::delete('/social-links/{socialLink}', [SocialLinkController::class, 'destroy'])->name('social-links.destroy');

        // Skills & Skill Categories CRUD
        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills/categories', [SkillController::class, 'storeCategory'])->name('skills.categories.store');
        Route::put('/skills/categories/{category}', [SkillController::class, 'updateCategory'])->name('skills.categories.update');
        Route::delete('/skills/categories/{category}', [SkillController::class, 'destroyCategory'])->name('skills.categories.destroy');
        Route::post('/skills', [SkillController::class, 'storeSkill'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'updateSkill'])->name('skills.update');
        Route::patch('/skills/{skill}/toggle', [SkillController::class, 'toggleSkill'])->name('skills.toggle');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroySkill'])->name('skills.destroy');

        // Media Library CRUD
        Route::get('/media', [AdminMediaController::class, 'index'])->name('media.index');
        Route::post('/media', [AdminMediaController::class, 'store'])->name('media.store');
        Route::put('/media/{media}', [AdminMediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [AdminMediaController::class, 'destroy'])->name('media.destroy');

        // Account Management
        Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');
    });
});
