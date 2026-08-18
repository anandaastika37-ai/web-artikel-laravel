<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ShowArticle extends Controller
{
    public function index(){
        $article = Article::all();
        $trendiArtikel = Article::limit(5)->get();
        $recomandArtikel = Article::limit(10)->get();
        return view('foryou' , ['articles' => $article , 'trending' => $trendiArtikel , 'recomand' => $recomandArtikel]);
    }
}

