<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\profil;

class profil2Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // controller profil
        $mhs = "Revi Nur Fadillah";
        $title ="profil";
        $slug = "profil";
        $dataprofil = profil::all();
        return view('konten.profil', compact('mhs', 'title', 'slug', 'dataprofil'));
    }
     
    public function show()
    {
        // //data diri saya 
        // $data = array(
        //     [
        //         'nama' => 'Revi Nur Fadillah',
        //         'nim' => '2307077',
        //         'kelas' => 'D4SIKC2C',
        //         'prodi' => 'D4 Sistem Informasi Kota Cerdas'
        //     ]
        //     );
        //     return $data;
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Eloquent ORM biasa 
        $dataprofil = new profil();
        $dataprofil->nama = 'Revi Nur Fadillah';
        $dataprofil->nim = 2307077;
        $dataprofil->kelas = 'D4 SIKC2C';
        $dataprofil->prodi = 'D4 Sistem Informasi Kota Cerdas';
        $dataprofil->created_at = now();
        $dataprofil->updated_at = now();
        $dataprofil->save();
        
        echo "Data Profil berhasil ditambahkan, 
        <a href='/profil'>kembali</a>";

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    
     

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update()
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }
}
