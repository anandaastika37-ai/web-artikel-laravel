<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticleSaveController;
use App\Http\Controllers\ArtikelLikeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryArticle;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReadLaterController;
use App\Http\Controllers\ShowArticle;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', function () {
    return view('home');
});

Route::get('/autor', function () {
    return view('autor');
});

Route::get('/foryou', [ShowArticle::class, 'index']);

Route::get('/category', [CategoryArticle::class, 'index'])
    ->name('category.index');

Route::get('/category/{category}', [CategoryArticle::class, 'category'])
    ->name('category.show');

Route::get('/detail/{slug}', [ShowArticle::class, 'show'])
    ->name('article.detail');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

// User harus login
Route::middleware('auth')->group(function () {

    Route::patch('/articles/{article}/toggle-status', [DataArticleController::class, 'toggleStatus'])
        ->name('admin.articles.toggle-status');

    Route::resource('write', DataArticleController::class)
        ->except(['index', 'create']);

    Route::get('/write', [DataArticleController::class, 'create'])
        ->name('write');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/article/{article}/like', [ArtikelLikeController::class, 'toggle'])
        ->name('articles.like');

    Route::post('/articles/{article}/save', [ArticleSaveController::class, 'toggle'])
        ->name('articles.save');
});

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {

    // GET /dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // GET /dashboard/profile, PUT untuk update
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Artikel milik user: /dashboard/my-article, /create, /edit, dst
    Route::get('/my-article', [ArticleController::class, 'myArticle'])->name('myarticle');
    Route::get('/write', [ArticleController::class, 'create'])->name('write');
    Route::post('/write', [ArticleController::class, 'store'])->name('write.store');
    Route::get('/my-article/{article}/edit', [ArticleController::class, 'edit'])->name('myarticle.edit');
    Route::put('/my-article/{article}', [ArticleController::class, 'update'])->name('myarticle.update');
    Route::delete('/my-article/{article}', [ArticleController::class, 'destroy'])->name('myarticle.destroy');

    // GET /dashboard/read-later
    Route::get('/read-later', [ReadLaterController::class, 'index'])->name('readlater');

});
