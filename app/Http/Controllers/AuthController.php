<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Fungsi untuk menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Fungsi untuk memproses data login (Sederhana dulu)
    public function loginProses(Request $request)
    {
        // Untuk sementara, kita buat: jika diklik langsung pindah ke dashboard
        return redirect('/dashboard');
    }
}