<?php

use App\Http\Controllers\ShowArticle;
use Illuminate\Support\Facades\Route;
use App\Models\Article;

Route::get('/', function () {
    return view('home');
});
Route::get('/foryou', [ShowArticle::class , 'index']);
Route::get('/category', function () {
    return view('category' ,['articles' => Article::all()]);
});
Route::get('/detail', function () {
    return view('detail');
});
Route::get('/autor', function () {
    return view('autor');
});
Route::get('/write', function () {
    return view('write');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
