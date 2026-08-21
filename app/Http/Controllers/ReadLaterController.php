<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadLaterController extends Controller
{
    /**
     * Tampilkan halaman "Read Later". View saat ini masih memakai data
     * contoh statis; infrastruktur ArticleSave sudah ada dan siap
     * dihubungkan kalau view-nya nanti diubah untuk memakai data asli.
     */
    public function index()
    {
        $savedArticles = Auth::user()
            ->articleSaves()
            ->with('article')
            ->latest()
            ->get();

        return view('readlater', compact('savedArticles'));
    }
}
