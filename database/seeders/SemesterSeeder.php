<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SemesterSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            DB::table('semester')->insert([
                'nomor_semester' => $i,
                'nama_semester' => 'Semester ' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
