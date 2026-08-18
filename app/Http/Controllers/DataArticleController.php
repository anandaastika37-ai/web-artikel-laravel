<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class DataArticleController extends Controller
{
    public function index()
    {
    }

    public function create()
    {
        return view('write');
    }
   public function store(Request $request)
{
    $validated = $request->validate([
        'title'    => ['required','max:255', 'min:50'],
        'img' => ['required','image','mimes:png,jpg,jpeg','max:10048'],
        'category' => 'required',
        'status' => 'required',
        'autor'    => ['required' , 'max:50' , 'min:5'],
        'body'     => ['required', 'min:150'] ,
        [
        // Title
        'title.required' => 'Judul artikel wajib diisi.',
        'title.min' => 'Judul artikel minimal 50 karakter.',
        'title.max' => 'Judul artikel maksimal 255 karakter.',

        // Image
        'img.required' => 'Gambar artikel wajib diupload.',
        'img.image' => 'File yang diupload harus berupa gambar.',
        'img.mimes' => 'Format gambar harus PNG, JPG, atau JPEG.',
        'img.max' => 'Ukuran gambar maksimal 10 MB.',

        // Category
        'category.required' => 'Kategori artikel wajib dipilih.',

        // Author
        'autor.required' => 'Nama author wajib diisi.',
        'autor.min' => 'Nama author minimal 5 karakter.',
        'autor.max' => 'Nama author maksimal 50 karakter.',

        // Body
        'body.required' => 'Isi artikel wajib diisi.',
        'body.min' => 'Isi artikel minimal 150 karakter.',
        ]
    ]);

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
        'autor'    => $validated['autor'],
        'body'     => $validated['body'],
        'status'     => $validated['status'],
        'img'      => $imageUrl,
    ]);

    return redirect('/dashboard')->with('success', 'The article was successfully created');
}
    public function show(string $id)
    {
    }

    public function edit(string $id)
    {
    }


    public function update(Request $request, string $id)
    {
    }

    public function destroy(string $id)
    {
    }
}
