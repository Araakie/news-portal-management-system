<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;

// Auth Central Redirect Dashboard Controller
use App\Http\Controllers\DashboardRedirectController;

// Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ActivityLogController;

// Editor
use App\Http\Controllers\Editor\EditorController;

// Jurnalis
use App\Http\Controllers\Jurnalis\ArticleController as JurnalisArticleController;

// Author
use App\Http\Controllers\Author\ArticleController as AuthorArticleController;

// Media Upload (Jika diperlukan terpisah)
use App\Http\Controllers\MediaAssetController;

/*
|--------------------------------------------------------------------------
| Frontend / Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/article/{slug}', [FrontendController::class, 'show'])->name('article.show');
Route::get('/category/{slug}', [FrontendController::class, 'category'])->name('category.show'); // TAMBAHAN: Untuk filter rubrik berita
Route::get('/tag/{slug}', [FrontendController::class, 'tag'])->name('tag.show'); // TAMBAHAN: Untuk filter tag berita

/*
|--------------------------------------------------------------------------
| Authenticated & Tracked Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'last_seen'])->group(function () {
    
    // TAMBAHAN: Rute Central Pembagi Dashboard Setelah Login Berhasil
    Route::get('/dashboard', [DashboardRedirectController::class, 'handle'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // TAMBAHAN: Global Async Media/Image Upload for Articles
    Route::post('/media/upload', [MediaAssetController::class, 'upload'])->name('media.upload');

    /*
    |--- Admin Routes ---
    |----------------------------------------------------------------------
    */
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('tags', TagController::class);
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
    });

    /*
    |--- Editor Routes ---
    |----------------------------------------------------------------------
    */
    Route::middleware(['editor'])->prefix('editor')->name('editor.')->group(function () {
        Route::get('/dashboard', [EditorController::class, 'dashboard'])->name('dashboard');
        
        // Editor Review Queue & Moderation
        Route::get('/articles', [EditorController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}/edit', [EditorController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [EditorController::class, 'update'])->name('articles.update');
        Route::put('/articles/{article}/approve', [EditorController::class, 'approve'])->name('articles.approve');
        Route::put('/articles/{article}/reject', [EditorController::class, 'reject'])->name('articles.reject');
        
        // Direct Upload
        Route::get('/articles/create', [EditorController::class, 'create'])->name('articles.create');
        Route::post('/articles', [EditorController::class, 'store'])->name('articles.store');

        // Editor Analytics
        Route::get('/analytics', [EditorController::class, 'analytics'])->name('analytics');
    });

    /*
    |--- Author Routes ---
    |----------------------------------------------------------------------
    */
    Route::middleware(['author'])->prefix('author')->name('author.')->group(function () {
        Route::get('/dashboard', [AuthorArticleController::class, 'dashboard'])->name('dashboard');
        Route::resource('articles', AuthorArticleController::class);
        Route::put('/articles/{article}/submit', [AuthorArticleController::class, 'submit'])->name('articles.submit');
    });

    /*
    |--- Jurnalis Routes ---
    |----------------------------------------------------------------------
    */
    Route::middleware(['jurnalis'])->prefix('jurnalis')->name('jurnalis.')->group(function () {
        Route::get('/dashboard', [JurnalisArticleController::class, 'dashboard'])->name('dashboard');
        Route::resource('articles', JurnalisArticleController::class);
        Route::put('/articles/{article}/submit', [JurnalisArticleController::class, 'submit'])->name('articles.submit');
    });
});

require __DIR__.'/auth.php';