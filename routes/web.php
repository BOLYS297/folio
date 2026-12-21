<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Locale Switcher (FR <-> EN)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fr', 'en'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

// Public Portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'showProject'])->name('projects.show');
Route::get('/articles/{article:slug}', [PortfolioController::class, 'showArticle'])->name('articles.show');
Route::post('/contact', [PortfolioController::class, 'storeContact'])->name('contact.store');
Route::get('/api/v1/portfolio', [PortfolioController::class, 'apiOverview'])->name('api.overview');

// Auth
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

// Protected Admin Panel
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::view('/password', 'admin.password')->name('password.edit');
        Route::put('/password', [AdminAuthController::class, 'updatePassword'])
            ->middleware('throttle:5,1')->name('password.update');

        Route::post('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');

        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::resource('articles', ArticleController::class)->except(['show']);

        Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
        Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
        Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
        Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{message}/status', [MessageController::class, 'updateStatus'])->name('messages.status');
        Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
