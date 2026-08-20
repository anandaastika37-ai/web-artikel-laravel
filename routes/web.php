<?php

use App\Http\Controllers\ArticleSaveController;
use App\Http\Controllers\ArtikelLikeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryArticle;
use App\Http\Controllers\DataArticleController;
use App\Http\Controllers\ShowArticle;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Models\Article;

// Public
Route::get('/', function () {
    return view('home');
});


Route::get('/autor', function () {
    return view('autor');
});

Route::get('/dashboard', [DashboardController::class , 'index']);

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
