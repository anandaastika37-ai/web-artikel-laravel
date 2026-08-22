<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ReadLaterController extends Controller
{
    public function index()
    {
        $savedArticles = Auth::user()
            ->articleSaves()
            ->with([
                'article' => function ($query) {
                    $query->with('user')
                        ->where('status', 'public');
                }
            ])
            ->latest()
            ->get()
            ->filter(fn ($saved) => $saved->article !== null) // buang saved yang artikelnya sudah private/dihapus
            ->values();

        return view('readlater', compact('savedArticles'));
    }

    public function destroy($articleId)
    {
        $deleted = Auth::user()
            ->articleSaves()
            ->where('article_id', $articleId) // sesuaikan nama kolom FK kalau berbeda
            ->delete();

        return response()->json(['success' => (bool) $deleted]);
    }
}
