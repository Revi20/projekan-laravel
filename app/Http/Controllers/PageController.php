<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home'); // Mengembalikan tampilan home
    }

    public function mahasiswa() {
        return view('mahasiswa'); // Mengembalikan tampilan mahasiswa
    }

    public function prodi() {
        return view('prodi'); // Mengembalikan tampilan prodi
    }
}
