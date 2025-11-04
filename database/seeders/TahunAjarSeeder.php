<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAjarSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjars = [
            ['tahun' => '2023/2024', 'periode' => 'Ganjil', 'is_active' => false],
            ['tahun' => '2023/2024', 'periode' => 'Genap', 'is_active' => false],
            ['tahun' => '2024/2025', 'periode' => 'Ganjil', 'is_active' => true],
            ['tahun' => '2024/2025', 'periode' => 'Genap', 'is_active' => false],
        ];

        foreach ($tahunAjars as $tahunAjar) {
            DB::table('tahun_ajar')->insert([
                'tahun' => $tahunAjar['tahun'],
                'periode' => $tahunAjar['periode'],
                'is_active' => $tahunAjar['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
