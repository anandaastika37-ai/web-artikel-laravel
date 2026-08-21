<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ShowArticle extends Controller
{
    public function index()
    {
        $articles = Article::with('user')
            ->where('status', 'public')
            ->latest()
            ->get();

        return view('foryou', compact('articles'));
    }


    public function show($slug)
    {
        $article = Article::with('user')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(5)
            ->get();

        return view('detail', compact('article', 'related'));
    }

    public function trendingArticle(){

    }
}

