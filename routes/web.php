<?php

use App\Http\Controllers\ArticleSaveController;
use App\Http\Controllers\ArtikelLikeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryArticle;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReadLaterController;
use App\Http\Controllers\ShowArticle;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [ShowArticle::class, 'home']);

Route::get('/trending', [ShowArticle::class, 'trendingArticle'])
    ->name('article.trending');

Route::get('/autor', function () {
    return view('autor');
});

Route::get('/foryou', [ShowArticle::class, 'index']);

Route::get('/category', [CategoryArticle::class, 'index'])
    ->name('category.index');

Route::get('/search', [ShowArticle::class, 'search'])->name('search');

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
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('articles.comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');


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
    // GET /dashboard/profile, POST untuk update
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    // Artikel milik user: /dashboard/my-article, /create, /edit, dst
    Route::get('/my-article', [ShowArticle::class, 'myArticle'])->name('myarticle');
    Route::get('/write', [DataArticleController::class, 'create'])->name('write');
    Route::post('/write', [DataArticleController::class, 'store'])->name('write.store');
    Route::get('/my-article/{article}/edit', [DataArticleController::class, 'edit'])->name('myarticle.edit');
    Route::put('/my-article/{article}', [DataArticleController::class, 'update'])->name('myarticle.update');
    Route::delete('/my-article/{article}', [DataArticleController::class, 'destroy'])->name('myarticle.destroy');

    Route::get('/read-later', [ReadLaterController::class, 'index'])->name('readlater');
    Route::delete('/read-later/{article}', [ReadLaterController::class, 'destroy'])->name('readlater.destroy');
});
