<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class CategoryArticle extends Controller
{
    public function index(Request $request){
        $query = Article::where('status', 'public');

        $this->applySort($query , $request);

        $articles = $query->get();
        return view('category' , ['articles' => $articles , 'category' => 'All Category' , 'activeLabel' => 'All']);
    }

    public function category($category , Request $request){
        $query = Article::where('status', 'public')
            ->whereRaw('LOWER(category) = ?' , [strtolower($category)]);
        $this->applySort($query , $request);
        $articles = $query->get();
        return view('category' , [
            'articles' => $articles,
            'category' => ucfirst($category),
            'activeLabel' => ucfirst($category),
        ]);
    }
    public function applySort($query , Request $request){
        match ($request->input('sort' , 'newest')) {
             'oldest' => $query->oldest() ,
             default => $query->latest(),
        };
    }
}
