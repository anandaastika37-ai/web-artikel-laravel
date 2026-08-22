<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class DataArticleController extends Controller
{
    public function index() {}

    public function create()
    {
        return view('write');
    }
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'title' => [
                    'required',
                    'string',
                    'max:255',
                    'min:10',
                ],

                'img' => [
                    'required',
                    'image',
                    'mimes:png,jpg,jpeg',
                    'max:10048',
                ],

                'category' => [
                    'required',
                ],

                'status' =>
                [
                    'required',
                    'in:draft,public'
                ],

                'body' => [
                    'required',
                    'string',
                    'min:150',
                ],
            ],
            [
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
            ]
        );


        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey    = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        $timestamp = time();
        $folder    = 'articles';

        // Signature wajib untuk signed upload
        $paramsToSign = "folder={$folder}&timestamp={$timestamp}";
        $signature = sha1($paramsToSign . $apiSecret);

        $response = Http::attach(
            'file',
            file_get_contents($request->file('img')->getRealPath()),
            $request->file('img')->getClientOriginalName()
        )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
            'api_key'   => $apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
            'folder'    => $folder,
        ]);

        if ($response->failed()) {
            return back()->withErrors(['img' => 'Upload gambar gagal, coba lagi.']);
        }

        $imageUrl = $response->json('secure_url');

        Article::create([
            'title'    => $validated['title'],
            'slug'     => Str::slug($validated['title']),
            'category' => $validated['category'],
            'user_id' => Auth::id(),
            'body'     => $validated['body'],
            'status'     => $validated['status'],
            'img'      => $imageUrl,
        ]);

        return redirect('/dashboard')->with('success', 'The article was successfully created');
    }
    public function show(string $id) {}

    public function edit(Article $article)
    {
        abort_if($article->user_id !== Auth::id(), 403);

        return view('write', [
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        abort_if($article->user_id !== Auth::id(), 403);

        $validated = $request->validate(
            [
                'title'    => ['required', 'string', 'max:255', 'min:10'],
                'img'      => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:10048'], // opsional saat edit
                'category' => ['required'],
                'status'   => ['required', 'in:draft,public'],
                'body'     => ['required', 'string', 'min:150'],
            ],
            [
                'title.required' => 'Judul artikel wajib diisi.',
                'title.min' => 'Judul artikel minimal 10 karakter.',
                'title.max' => 'Judul artikel maksimal 255 karakter.',
                'img.image' => 'File yang diupload harus berupa gambar.',
                'img.mimes' => 'Format gambar harus PNG, JPG, atau JPEG.',
                'img.max' => 'Ukuran gambar maksimal 10 MB.',
                'category.required' => 'Kategori artikel wajib dipilih.',
                'status.required' => 'Status artikel wajib dipilih.',
                'body.required' => 'Isi artikel wajib diisi.',
                'body.min' => 'Isi artikel minimal 150 karakter.',
            ]
        );

        $imageUrl = $article->img; // default: pakai gambar lama

        if ($request->hasFile('img')) {
            $cloudName = config('services.cloudinary.cloud_name');
            $apiKey    = config('services.cloudinary.api_key');
            $apiSecret = config('services.cloudinary.api_secret');

            $timestamp = time();
            $folder    = 'articles';

            $paramsToSign = "folder={$folder}&timestamp={$timestamp}";
            $signature = sha1($paramsToSign . $apiSecret);

            $response = Http::attach(
                'file',
                file_get_contents($request->file('img')->getRealPath()),
                $request->file('img')->getClientOriginalName()
            )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                'api_key'   => $apiKey,
                'timestamp' => $timestamp,
                'signature' => $signature,
                'folder'    => $folder,
            ]);

            if ($response->failed()) {
                return back()->withErrors(['img' => 'Upload gambar gagal, coba lagi.']);
            }

            $imageUrl = $response->json('secure_url');
        }

        $article->update([
            'title'    => $validated['title'],
            'slug'     => Str::slug($validated['title']),
            'category' => $validated['category'],
            'body'     => $validated['body'],
            'status'   => $validated['status'],
            'img'      => $imageUrl,
        ]);

        return redirect()->route('dashboard.myarticle')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        abort_if($article->user_id !== Auth::id(), 403);

        $article->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    public function toggleStatus(Article $article)
    {
        $article->update([
            'status' => $article->status === 'public' ? 'draft' : 'public',
        ]);

        return back()->with('success', 'Status artikel berhasil diperbarui.');
    }
}
