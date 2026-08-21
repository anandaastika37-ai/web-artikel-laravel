<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
    {
        $userId = auth()->id();

        $articles = Article::where('user_id', $userId)->get();

        $totalArtikel   = $articles->count();
        $totalPublished = $articles->where('status', 'published')->count();
        $totalDraft     = $articles->where('status', 'draft')->count();
        // asumsi ada kolom "views" di tabel articles, sesuaikan/hapus kalau belum ada
        $totalViews     = $articles->sum('views');

        // Artikel dibuat per bulan, 6 bulan terakhir
        $articlePerBulan = collect(range(5, 0))->map(function ($i) use ($userId) {
            $date = now()->subMonths($i);

            return [
                'label' => $date->translatedFormat('M'),
                'count' => Article::where('user_id', $userId)
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        });

        $maxBulan = max($articlePerBulan->max('count'), 1);

        // Distribusi kategori (donut chart), asumsi kolom "category" berupa string
        $warna = ['#1d4ed8', '#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#c7d2fe'];
        $kategoriChart = [];
        $startDeg = 0;
        $i = 0;

        foreach ($articles->groupBy(fn ($a) => $a->category ?: 'Lainnya') as $nama => $items) {
            $persen  = $totalArtikel > 0 ? round(($items->count() / $totalArtikel) * 100) : 0;
            $endDeg  = $startDeg + ($persen * 3.6);

            $kategoriChart[] = [
                'nama'   => $nama,
                'jumlah' => $items->count(),
                'persen' => $persen,
                'warna'  => $warna[$i % count($warna)],
                'start'  => $startDeg,
                'end'    => $endDeg,
            ];

            $startDeg = $endDeg;
            $i++;
        }

        return view('dashboard', compact(
            'totalArtikel', 'totalPublished', 'totalDraft', 'totalViews',
            'articlePerBulan', 'maxBulan', 'kategoriChart'
        ));
    }
}

