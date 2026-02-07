<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class matakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('matakuliah')->insert([
            [
                'kode_matakuliah' => 101,
                'nama_matakuliah' => 'Pemrograman Berbasis Web Lanjut',
                'sks' => 3,
            ],
            [
                'kode_matakuliah' => 102,
                'nama_matakuliah' => 'Bahasa Inggris2',
                'sks' => 3,
            ],
            [
                'kode_matakuliah' => 103,
                'nama_matakuliah' => 'Agama',
                'sks' => 4,
            ],
        ]);
    }
}