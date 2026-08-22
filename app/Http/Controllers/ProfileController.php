<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil.
     */
    public function index()
    {
        $user = auth()->user();

        $totalArtikel = $user->articles()->count();

        $totalDilihat = $user->articles()->sum('views');

        return view('profile', [
            'user' => $user,
            'totalArtikel' => $totalArtikel,
            'totalDilihat' => $totalDilihat,
        ]);
    }

    /**
     * Update profil user.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'fullname' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            'bio' => [
                'nullable',
                'string',
                'max:200',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload avatar ke Cloudinary
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('avatar')) {

            $cloudName = config('services.cloudinary.cloud_name');
            $apiKey = config('services.cloudinary.api_key');
            $apiSecret = config('services.cloudinary.api_secret');

            $timestamp = time();
            $folder = 'avatars';

            // Parameter yang akan ditandatangani
            $paramsToSign = "folder={$folder}&timestamp={$timestamp}";

            // Buat signature Cloudinary
            $signature = sha1($paramsToSign . $apiSecret);

            // Upload ke Cloudinary
            $response = Http::attach(
                'file',
                file_get_contents(
                    $request->file('avatar')->getRealPath()
                ),
                $request->file('avatar')->getClientOriginalName()
            )->post(
                "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload",
                [
                    'api_key' => $apiKey,
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                    'folder' => $folder,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Cek apakah upload berhasil
            |--------------------------------------------------------------------------
            */

            if ($response->failed()) {
                return back()->withErrors([
                    'avatar' => 'Upload avatar gagal, coba lagi.'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Ambil URL gambar dari Cloudinary
            |--------------------------------------------------------------------------
            */

            $validated['avatar'] = $response->json('secure_url');
        }

        /*
        |--------------------------------------------------------------------------
        | Update user
        |--------------------------------------------------------------------------
        */

        $user->update($validated);

        /*
        |--------------------------------------------------------------------------
        | Response AJAX
        |--------------------------------------------------------------------------
        */

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Profil berhasil diperbarui.',
                'user' => $user->fresh(),
            ]);
        }

        return back()->with(
            'status',
            'Profil berhasil diperbarui.'
        );
    }
}
