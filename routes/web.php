<?php

use App\Http\Controllers\DataArticleController;
use App\Http\Controllers\ShowArticle;
use Illuminate\Support\Facades\Route;
use App\Models\Article;

Route::get('/', function () {
    return view('home');
});
Route::get('/category', function () {
    return view('category' ,['articles' => Article::all()]);
});
Route::get('/detail', function () {
    return view('detail');
});
Route::get('/autor', function () {
    return view('autor');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/foryou', [ShowArticle::class , 'index']);

Route::get('/write', [DataArticleController::class, 'create'])->name('write');
Route::resource('write', DataArticleController::class)->except(['index', 'create']);
