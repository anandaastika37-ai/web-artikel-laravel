<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Tampilkan daftar artikel milik user yang sedang login (halaman "My Article").
     */
    public function myArticle()
    {
        $articles = Article::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('myarticle', compact('articles'));
    }

    /**
     * Form tulis artikel baru. Memakai view yang sama dengan alur /write
     * supaya tidak ada dua form yang harus dirawat terpisah.
     */
    public function create()
    {
        return view('write');
    }

    /**
     * Simpan artikel baru dari dashboard.
     * Logikanya sama dengan DataArticleController@store (upload ke Cloudinary).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'min:10'],
            'img' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:10048'],
            'category' => ['required'],
            'status' => ['required', 'in:draft,published'],
            'body' => ['required', 'string', 'min:150'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.min' => 'Judul artikel minimal 10 karakter.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'img.required' => 'Gambar artikel wajib diupload.',
            'img.image' => 'File yang diupload harus berupa gambar.',
            'img.mimes' => 'Format gambar harus PNG, JPG, atau JPEG.',
            'img.max' => 'Ukuran gambar maksimal 10 MB.',
            'category.required' => 'Kategori artikel wajib dipilih.',
            'status.required' => 'Status artikel wajib dipilih.',
            'body.required' => 'Isi artikel wajib diisi.',
            'body.min' => 'Isi artikel minimal 150 karakter.',
        ]);

        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        $timestamp = time();
        $folder = 'articles';

        $paramsToSign = "folder={$folder}&timestamp={$timestamp}";
        $signature = sha1($paramsToSign.$apiSecret);

        $response = Http::attach(
            'file',
            file_get_contents($request->file('img')->getRealPath()),
            $request->file('img')->getClientOriginalName()
        )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
            'folder' => $folder,
        ]);

        if ($response->failed()) {
            return back()->withErrors(['img' => 'Upload gambar gagal, coba lagi.']);
        }

        $imageUrl = $response->json('secure_url');

        Article::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.uniqid(),
            'category' => $validated['category'],
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'status' => $validated['status'],
            'img' => $imageUrl,
        ]);

        return redirect()->route('dashboard.myarticle')->with('success', 'Artikel berhasil dibuat.');
    }

    /**
     * Form edit artikel belum tersedia di UI (belum ada halaman edit-nya).
     * Method ini hanya menjaga agar rute tidak fatal error jika diakses,
     * sambil memastikan hanya pemilik artikel yang bisa mengaksesnya.
     */
    public function edit(Article $article)
    {
        abort_unless($article->user_id === Auth::id(), 403);

        return back()->with('info', 'Fitur edit artikel belum tersedia.');
    }

    public function update(Request $request, Article $article)
    {
        abort_unless($article->user_id === Auth::id(), 403);

        return back()->with('info', 'Fitur edit artikel belum tersedia.');
    }

    /**
     * Hapus artikel milik user yang sedang login.
     */
    public function destroy(Article $article)
    {
        abort_unless($article->user_id === Auth::id(), 403);

        $article->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
