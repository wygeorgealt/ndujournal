<?php

use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\VolumeController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/current-issue', [IssueController::class, 'current'])->name('issues.current');
Route::get('/archives', [ArchiveController::class, 'index'])->name('archives');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/issues/{issue}', [IssueController::class, 'show'])->name('issues.show');
Route::get('/volumes/{volume}', [VolumeController::class, 'show'])->name('volumes.show');
Route::get('/search', [ArticleController::class, 'search'])->name('search');
Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('pages.show');

// Storage serving routes for scoped non-article files (preliminaries & page-1 previews)
Route::get('/storage/preliminaries/{path}', [StorageController::class, 'preliminary'])
    ->where('path', '.+')
    ->name('storage.preliminaries');

Route::get('/storage/previews/{path}', [StorageController::class, 'preview'])
    ->where('path', '.+')
    ->name('storage.previews');

// Download routes
Route::post('/articles/{article}/download', [DownloadController::class, 'download'])
    ->name('articles.download');

Route::get('/articles/{article}/download', [DownloadController::class, 'download'])
    ->name('articles.download.get');

Route::get('/articles/{article}/check-permission', [DownloadController::class, 'checkPermission'])
    ->name('articles.check-permission');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'store'])->name('login.store');
    
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    
    Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [\App\Http\Controllers\Auth\LogoutController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Auth routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/home', function () {
        return redirect('/admin');
    })->name('home.redirect');
});


