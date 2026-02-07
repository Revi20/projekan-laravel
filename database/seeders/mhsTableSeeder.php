<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class mhsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('mahasiswa')->insert(array(
            ['nim' => '2307077',
            'nama' => 'Revi',
            'prodi' => 'D4SIKC',
            'angkatan' => '2023'],
            ['nim' => '2307078',
            'nama' => 'Salma',
            'prodi' => 'D4SIKC',
            'angkatan' => '2023'],
            ['nim' => '2307076',
            'nama' => 'Ocha',
            'prodi' => 'D4SIKC',
            'angkatan' => '2023'],
        ));
    }
}
