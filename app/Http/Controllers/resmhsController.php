<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\mahasiswa;
class resmhsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // 
    public function index()
    {
        $title = "Mahasiswa WebSaya.Com";
        $slug = "mahasiswa";
        $mhs = "Revi Nur Fadillah";
        $dataMhs = mahasiswa::all();
        return view('resmhs.index',compact('mhs','title','slug','dataMhs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function create()
    {
        //Eloquent ORM biasa
        // $dataMhs = new mahasiswa();
        // $dataMhs->nim = 2307077;
        // $dataMhs->nama = 'Revi Nur Fadillah';
        // $dataMhs->prodi = 'D4 Sistem Informasi Kota Cerdas';
        // $dataMhs->angkatan = 2023;
        // $dataMhs->created_at = now();
        // $dataMhs->updated_at = now();
        // $dataMhs->save();

        // //Eloquent ORM Mass Assigment
        mahasiswa::insert(array(
        //     [
        //         'nim' => 2307078,
        //         'nama' => 'salma',
        //         'prodi' => 'D3 Teknik Informatika',
        //         'angkatan' => 2023,
        //         'created_at' => now(),
        //         'updated_at' => now()
        //     ]
            [
                'nim' => 231440061,
                'nama' => 'Panjul',
                'prodi' => 'D4 instrumentasi kilang',
                'angkatan' => 2023,
                'created_at' => now(),
                'updated_at' => now()
            ]
            ));echo "Data Mahasiswa berhasil ditambahkan,
            <a href='/mahasiswa'>kembali</a>";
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
     public function show($id="")
     {
         $id = array(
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
             );
             return $id;
     }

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
        mahasiswa::where('nim', '=', 2307078)->update([
            'prodi' => 'D4 Sistem Informasi Kota Cerdas'
        ]);
        echo "Data mahasiswa 2307078 berhasil diperbarui, 
        <a href='/mahasiswa'>kembali</a>";
        
    }
    /**
     * Remove the specified resource from storage.
     */
     public function destroy()
    {
        mahasiswa::where('nim',  231440061)->delete();
        return redirect('/mahasiswa');

    }
    

   
}
