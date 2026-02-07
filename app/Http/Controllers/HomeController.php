<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mengembalikan tampilan untuk halaman Home
        return view('home');  // Pastikan ada file resources/views/home.blade.php
    }

}
