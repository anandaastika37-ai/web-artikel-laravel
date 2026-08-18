<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryArticle;
use App\Http\Controllers\DataArticleController;
use App\Http\Controllers\ShowArticle;
use Illuminate\Support\Facades\Route;
use App\Models\Article;

Route::get('/', function () {
    return view('home');
});
Route::get('/detail', function () {
    return view('detail');
});
Route::get('/autor', function () {
    return view('autor');
});
Route::get('/dashboard', function () {
    return view('dashboard' ,['articles' => Article::all()]);
});

Route::get('/login' , function(){
    return View('auth.login');
});
Route::get('/register' , function(){
    return View('auth.register');
});
Route::get('/foryou', [ShowArticle::class , 'index']);
Route::get('/category' , [CategoryArticle::class , 'index'])->name('category.index');
Route::get('/category/{category}', [CategoryArticle::class , 'category'])->name('category.show');
Route::get('/write', [DataArticleController::class, 'create'])->name('write');
Route::resource('write', DataArticleController::class)->except(['index', 'create']);
Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
