<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MatkulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "ADSI",
            "Pemrograman Web Lanjut",
            "Pemrograman Desktop",
            "Keamanan Sistem Informasi",
        ];

        foreach ($data as $mk){
            \App\Models\Matkul::create([
                'nama_mk' => $mk
            ]);
        }
    }
}
