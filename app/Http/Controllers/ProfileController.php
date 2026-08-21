<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil. View saat ini masih memakai data contoh
     * (Alpine.js) di sisi front-end, jadi belum perlu data dari server.
     */
    public function index()
    {
        return view('profile');
    }

    /**
     * Placeholder update profil. Belum ada form nyata yang submit ke sini
     * (form di halaman profil masih simulasi di sisi client), tapi rute
     * ini tetap harus ada targetnya supaya tidak fatal error.
     */
    public function update(Request $request)
    {
        return back()->with('info', 'Fitur update profil belum tersedia.');
    }
}
