<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShowArticle extends Controller
{
    public function index()
    {
        // Artikel terbaru
        $articles = Article::with('user')
            ->where('status', 'public')
            ->latest()
            ->get();

        // Artikel trending
        $trendingArticles = $this->getTrendingArticles();

        // Artikel rekomendasi personal
        $recommendedArticles = $this->getRecommendedArticles(10);

        return view('foryou', compact(
            'articles',
            'trendingArticles',
            'recommendedArticles'
        ));
    }

    public function show($slug)
    {
        $article = Article::with('user')
            ->where('slug', $slug)
            ->firstOrFail();
        $article->increment('views');
        $related = Article::where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(5)
            ->get();

        return view('detail', compact(
            'article',
            'related'
        ));
    }

    public function trendingArticle()
    {
        $trendingArticles = $this->getTrendingArticles();

        return view('trending', compact(
            'trendingArticles'
        ));
    }

    private function getTrendingArticles()
    {
        return Article::with('user')
            ->withCount([
                'likes',
                'saves',
                // 'comments',
            ])
            ->where('status', 'public')
            ->get()
            ->map(function ($article) {

                $age = max(
                    1,
                    now()->diffInDays($article->created_at)
                );

                $score =
                    ($article->views * 1) +
                    ($article->likes_count * 5) +
                    ($article->saves_count * 4);
                // ($article->comments_count * 6);

                $article->trending_score =
                    $score / pow($age + 2, 1.2);

                return $article;
            })
            ->sortByDesc('trending_score')
            ->take(10)
            ->values();
    }

    /**
     * Rekomendasi personal: kecocokan kategori + collaborative filtering + popularitas.
     */
    private function getRecommendedArticles($limit = 10)
    {
        $userId = Auth::id();

        // Guest -> fallback trending
        if (!$userId) {
            return $this->getTrendingArticles()->take($limit);
        }

        // Artikel yang pernah di-like/save user (dipakai utk hitung minat kategori & exclude)
        $interacted = Article::select('id', 'category')
            ->withCount([
                'likes as liked_by_me' => fn($q) => $q->where('user_id', $userId),
                'saves as saved_by_me' => fn($q) => $q->where('user_id', $userId),
            ])
            ->where(function ($q) use ($userId) {
                $q->whereHas('likes', fn($q2) => $q2->where('user_id', $userId))
                    ->orWhereHas('saves', fn($q2) => $q2->where('user_id', $userId));
            })
            ->get();

        // User baru, belum ada histori -> fallback trending
        if ($interacted->isEmpty()) {
            return $this->getTrendingArticles()->take($limit);
        }

        $excludedIds = $interacted->pluck('id')->all();

        // Skor minat per kategori (save = sinyal lebih kuat drpd like)
        $categoryScores = [];
        foreach ($interacted as $article) {
            $weight = ($article->liked_by_me * 2) + ($article->saved_by_me * 3);
            $categoryScores[$article->category] = ($categoryScores[$article->category] ?? 0) + $weight;
        }

        // Collaborative filtering: user lain yg nge-like artikel yg sama, apa lagi yg mereka suka?
        $similarUserIds = DB::table('article_likes')
            ->whereIn('article_id', $excludedIds)
            ->where('user_id', '!=', $userId)
            ->distinct()
            ->pluck('user_id');

        $collabScores = collect();
        if ($similarUserIds->isNotEmpty()) {
            $collabScores = DB::table('article_likes')
                ->whereIn('user_id', $similarUserIds)
                ->whereNotIn('article_id', $excludedIds)
                ->select('article_id', DB::raw('COUNT(*) as overlap'))
                ->groupBy('article_id')
                ->pluck('overlap', 'article_id');
        }

        // Kandidat: artikel publik yang belum pernah di-like/save user
        $candidates = Article::with('user')
            ->where('status', 'public')
            ->whereNotIn('id', $excludedIds)
            ->withCount(['likes', 'saves'])
            ->get();

        if ($candidates->isEmpty()) {
            return collect();
        }

        $maxCategoryScore = max($categoryScores ?: [1]);
        $maxCollabScore   = $collabScores->isNotEmpty() ? $collabScores->max() : 1;

        // Hitung popularitas semua kandidat dulu supaya bisa dinormalisasi
        $popularity = $candidates->mapWithKeys(function ($article) {
            $age = max(1, now()->diffInDays($article->created_at));
            $score = ($article->views + ($article->likes_count * 5) + ($article->saves_count * 4))
                / pow($age + 2, 1.2);
            return [$article->id => $score];
        });
        $maxPopularity = $popularity->max() ?: 1;

        $scored = $candidates->map(function ($article) use (
            $categoryScores,
            $collabScores,
            $popularity,
            $maxCategoryScore,
            $maxCollabScore,
            $maxPopularity
        ) {
            $categoryScore   = ($categoryScores[$article->category] ?? 0) / $maxCategoryScore;
            $collabScore     = ($collabScores[$article->id] ?? 0) / $maxCollabScore;
            $popularityScore = $popularity[$article->id] / $maxPopularity;

            // Bobot: kecocokan kategori paling dominan, lalu collaborative, lalu popularitas
            $article->recommendation_score =
                ($categoryScore * 0.5) +
                ($collabScore * 0.3) +
                ($popularityScore * 0.2);

            return $article;
        });

        return $scored->sortByDesc('recommendation_score')->values()->take($limit);
    }

    public function myArticle()
    {
        $articles = Article::withCount('likes')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('myarticle', compact('articles'));
    }
    public function home()
    {
        $articles = Article::with('user')
            ->where('status', 'public')
            ->latest()
            ->take(6) // ganti angka ini kalau mau tampilkan lebih banyak/sedikit
            ->get();

        return view('home', compact('articles'));
    }
    public function search(Request $request)
{
    $query = trim($request->input('q', ''));

    if (mb_strlen($query) < 2) {
        return response()->json([]);
    }

    $results = Article::where('status', 'public')
        ->where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('category', 'like', "%{$query}%");
        })
        ->select('title', 'slug', 'category', 'img')
        ->latest()
        ->limit(6) // <- ini yang "membatasi" hasilnya, sama seperti pola search Laravel docs
        ->get();

    return response()->json($results);
}
}
