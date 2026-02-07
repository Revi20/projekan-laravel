<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\prodi;

class prodi2Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $mhs = "Revi Nur Fadilah";
    //     $title = "prodi";
    //     $slug = "prodi";
    //     // $prodi = $this->show();
    //     $dataprodi = DB::table('prodi')->get();
    //     return view('konten.prodi', compact('mhs', 'title', 'slug', 'dataprodi'));

    // }
    public function index()
    {
        $mhs = "Revi Nur Fadillah";
        $title = "Program Studi WebSaya.Com ";
        $slug = "prodi";
        $dataprodi = prodi::all();
        return view('konten.prodi', compact('mhs', 'title', 'slug', 'dataprodi'));

    }
    public function show()
    {
        $prodi = array(
            ['nama_prodi' => 'Teknik Informatika', 'jenjang' => 'D3', 'jurusan' => 'Teknik Informatika'],
            ['nama_prodi' => 'Teknik Mesin', 'jenjang' => 'D3', 'jurusan' => 'Teknik'],
            ['nama_prodi' => 'Keperawatan', 'jenjang' => 'D3', 'jurusan' => 'Kesehatan'],
            ['nama_prodi' => 'Rekayasa Perangkat Lunak', 'jenjang' => 'D4', 'jurusan' => 'Teknik Informatika'],
            ['nama_prodi' => 'Perancangan Manufaktur', 'jenjang' => 'D4', 'jurusan' => 'Teknik'],
            ['nama_prodi' => 'Teknik Pendingin dan Tata Udara', 'jenjang' => 'D3', 'jurusan' => 'Teknik'],
            ['nama_prodi' => 'Sistem Informasi Kota Cerdas', 'jenjang' => 'D4', 'jurusan' => 'Teknik Informatika'],
            ['nama_prodi' => 'Teknologi Rekayasa Instrumentasi dan Kontrol', 'jenjang' => 'D4', 'jurusan' => 'Teknik'],
        );
        
        return $prodi;
    }
    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     DB::table('prodi')
    //                 ->insert([
    //                     'kd_prodi' => 'D3TI',
    //                     'nama_prodi' => 'Teknik Informatika'                   
    //                 ]);
    //     echo "Data Prodi berhasil ditambah";
    // }
    public function create()
    {
        // //Eloquent ORM biasa
        // $dataprodi = new prodi();
        // $dataprodi->kd_prodi = 'D3TI';
        // $dataprodi->nama_prodi = 'D3 Teknik Informatika';
        // $dataprodi->created_at = now();
        // $dataprodi->updated_at = now();
        // $dataprodi->save();

        //Eloquent ORM Mass Assigment
        prodi::insert(array(
            // [
            //     'kd_prodi' => 'D4RPL',
            //     'nama_prodi' => 'D4 Rekayasa Perangkat Lunak',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D3KP',
            //     'nama_prodi' => 'D3 Keperawatan',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D4TPTU',
            //     'nama_prodi' => 'D4 Teknik pendingin dan tata uadara',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D4SIKC',
            //     'nama_prodi' => 'D4 Sistem Informasi Kota Cerdas',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D5nana',
            //     'nama_prodi' => 'D5 nur fajrina',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     // 'kd_prodi' => 'D7SIIKC',
            //     // 'nama_prodi' => 'D7 SISTEM INFORMASI',
            //     // 'created_at' => now(),
            //     // 'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D8KP',
            //     'nama_prodi' => 'D8 KESEHATAN',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D3 TI',
            //     'nama_prodi' => 'Trik',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D8Najmi',
            //     'nama_prodi' => 'Manufaktur',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D4salma',
            //     'nama_prodi' => 'Manufaktur',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D3KP',
            //     'nama_prodi' => 'Keperawatan',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D3TI',
            //     'nama_prodi' => 'Teknik Sipil',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            // [
            //     // 'kd_prodi' => 'D3 PU',
            //     // 'nama_prodi' => 'Perancangan uang',
            //     // 'created_at' => now(),
            //     // 'updated_at' => now()
            // ],
            // [
            //     'kd_prodi' => 'D3KP',
            //     'nama_prodi' => 'Keperawatan',
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ],
            [
                'kd_prodi' => 'D3TM',
                'nama_prodi' => 'Teknik Mesin',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ));
        echo "Data Prodi berhasil ditambahkan,
        <a href='/prodi'>kembali</a>";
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
        //  prodi::where('kd_prodi', '=', 'D3KP')->update([
        //     'nama_prodi' => 'Keperawatan'
        //  ]);
        //  echo "Data prodi D3KP berhasil diperbarui,
        //  <a href='prodi'>kembali</a>";
         prodi::where('kd_prodi', '=', 'D3TI')->update([
            'nama_prodi' => 'Teknik Informatika'
         ]);
         echo "Data prodi berhasil diperbarui, 
<a href='/prodi'>kembali</a>";

         
     }

    /**
     * Remove the specified resource from storage.
     */
    // 
    
    public function destroy()
    {
        // prodi::where('kd_prodi','D3KP')->delete();
        // return redirect('/prodi');

        prodi::where('kd_prodi','D3TM')->delete();
        return redirect('/prodi');
    }
}
