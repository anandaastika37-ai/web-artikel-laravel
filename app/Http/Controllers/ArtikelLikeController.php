<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Auth;

class ArtikelLikeController extends Controller
{
    public function toggle(Article $article)
    {
        $like = $article->likes()
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $article->likes()->create([
                'user_id' => Auth::id(),
            ]);

            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $article->likes()->count(),
        ]);
    }
}
