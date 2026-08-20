<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleSave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleSaveController extends Controller
{
    public function toggle(Article $article)
    {
        $save = ArticleSave::where('user_id', Auth::id())
            ->where('article_id', $article->id)
            ->first();

        if ($save) {
            $save->delete();

            return response()->json([
                'success' => true,
                'saved' => false,
                'save_count' => $article->saves()->count(),
            ]);
        }

        ArticleSave::create([
            'user_id' => Auth::id(),
            'article_id' => $article->id,
        ]);

        return response()->json([
            'success' => true,
            'saved' => true,
            'save_count' => $article->saves()->count(),
        ]);
    }
}
