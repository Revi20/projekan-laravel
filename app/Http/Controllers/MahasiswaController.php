<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Mengembalikan tampilan untuk halaman Mahasiswa
        return view('mahasiswa');  
    }

}
