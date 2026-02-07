<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        // Mengembalikan tampilan untuk halaman Prodi
        return view('prodi');  // Pastikan ada file resources/views/prodi.blade.php
    }

}
