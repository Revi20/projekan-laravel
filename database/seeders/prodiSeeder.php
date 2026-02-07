<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class prodiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     *@return void 
     */
    public function run()
    {
        DB::table('prodi')->insert([
            [
                'id' => '111',
                'nama' => 'Sistem Informasi Kota Cerdas',
                'akreditasi' => 'B'
            ],
            [
                'id' => '222',
                'nama' => 'Teknnik Informatika',
                'akreditasi' => 'B'
            ],
            [
                'id' => '333',
                'nama' => 'Rekayasa Perangkat Lunak',
                'akreditasi' => 'B'
            ],
            [
                'id' => '444',
                'nama' => 'Keperawatan',
                'akreditasi' => 'B'
            ],
            [
                'id' => '555',
                'nama' => 'Teknik Mesin',
                'akreditasi' => 'A'
            ],
            [
                'id' => '666',
                'nama' => 'Perancangan Manufaktur',
                'akreditasi' => 'B'
            ],
        ]);
    }
}