<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Mahasiswa2Controller extends Controller
{
    public function index()
    {
        $title = "Mahasiswa";
        $mhs = "Revi";
        $slug = "mahasiswa";
        $konten = "Ini adalah halaman mahasiswa.";
        $dataMhs = $this->dataMahasiswa();
        return view('konten.mahasiswa', compact('title', 'slug','dataMhs','konten','mhs'));
    }

    public function dataMahasiswa() {
        return [
            [
                'nim' => '2307077', 
                'nama' => 'Revi', 
                'prodi' => 'Sistem Informasi Kota Cerdas'
            ],
            [
                'nim' => '2307078', 
                'nama' => 'Salma', 
                'prodi' => 'TI'
            ],
            [
                'nim' => '2307075', 
                'nama' => 'Nana', 
                'prodi' => 'Keperawatan'
            ]
        ];
    }
}
