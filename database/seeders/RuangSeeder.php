<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuangSeeder extends Seeder
{
    public function run(): void
    {
        $ruangs = [
            ['kode_ruang' => 'R101', 'nama_ruang' => 'Ruang 101', 'kapasitas' => 40, 'gedung' => 'Gedung A'],
            ['kode_ruang' => 'R102', 'nama_ruang' => 'Ruang 102', 'kapasitas' => 40, 'gedung' => 'Gedung A'],
            ['kode_ruang' => 'R103', 'nama_ruang' => 'Ruang 103', 'kapasitas' => 35, 'gedung' => 'Gedung A'],
            ['kode_ruang' => 'R201', 'nama_ruang' => 'Ruang 201', 'kapasitas' => 45, 'gedung' => 'Gedung B'],
            ['kode_ruang' => 'R202', 'nama_ruang' => 'Ruang 202', 'kapasitas' => 45, 'gedung' => 'Gedung B'],
            ['kode_ruang' => 'R203', 'nama_ruang' => 'Ruang 203', 'kapasitas' => 40, 'gedung' => 'Gedung B'],
            ['kode_ruang' => 'LAB1', 'nama_ruang' => 'Lab Komputer 1', 'kapasitas' => 30, 'gedung' => 'Gedung C'],
            ['kode_ruang' => 'LAB2', 'nama_ruang' => 'Lab Komputer 2', 'kapasitas' => 30, 'gedung' => 'Gedung C'],
            ['kode_ruang' => 'LAB3', 'nama_ruang' => 'Lab Komputer 3', 'kapasitas' => 35, 'gedung' => 'Gedung C'],
            ['kode_ruang' => 'R301', 'nama_ruang' => 'Ruang 301', 'kapasitas' => 50, 'gedung' => 'Gedung D'],
            ['kode_ruang' => 'R302', 'nama_ruang' => 'Ruang 302', 'kapasitas' => 50, 'gedung' => 'Gedung D'],
            ['kode_ruang' => 'AULA', 'nama_ruang' => 'Aula Utama', 'kapasitas' => 100, 'gedung' => 'Gedung E'],
        ];

        foreach ($ruangs as $ruang) {
            DB::table('ruang')->insert([
                'kode_ruang' => $ruang['kode_ruang'],
                'nama_ruang' => $ruang['nama_ruang'],
                'kapasitas' => $ruang['kapasitas'],
                'gedung' => $ruang['gedung'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
