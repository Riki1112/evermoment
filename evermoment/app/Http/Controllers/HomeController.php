<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // Jika user sudah login, tampilkan dashboard
        if (Auth::check()) {
            return view('client.dashboard');
        }

        // Jika belum login, tampilkan halaman publik (homepage client)
        return view('home');
    }
}