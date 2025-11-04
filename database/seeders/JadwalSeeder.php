<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $jadwals = [
            // Senin
            ['mata_kuliah_id' => 1, 'dosen_id' => 1, 'ruang_id' => 7, 'shift_id' => 1, 'semester_id' => 1, 'tahun_ajar_id' => 3, 'hari' => 'Senin', 'kelas' => 'A'],
            ['mata_kuliah_id' => 2, 'dosen_id' => 2, 'ruang_id' => 1, 'shift_id' => 2, 'semester_id' => 3, 'tahun_ajar_id' => 3, 'hari' => 'Senin', 'kelas' => 'A'],
            ['mata_kuliah_id' => 3, 'dosen_id' => 3, 'ruang_id' => 2, 'shift_id' => 3, 'semester_id' => 3, 'tahun_ajar_id' => 3, 'hari' => 'Senin', 'kelas' => 'B'],

            // Selasa
            ['mata_kuliah_id' => 4, 'dosen_id' => 4, 'ruang_id' => 8, 'shift_id' => 1, 'semester_id' => 3, 'tahun_ajar_id' => 3, 'hari' => 'Selasa', 'kelas' => 'A'],
            ['mata_kuliah_id' => 5, 'dosen_id' => 5, 'ruang_id' => 3, 'shift_id' => 2, 'semester_id' => 5, 'tahun_ajar_id' => 3, 'hari' => 'Selasa', 'kelas' => 'A'],
            ['mata_kuliah_id' => 6, 'dosen_id' => 6, 'ruang_id' => 4, 'shift_id' => 3, 'semester_id' => 5, 'tahun_ajar_id' => 3, 'hari' => 'Selasa', 'kelas' => 'B'],

            // Rabu
            ['mata_kuliah_id' => 7, 'dosen_id' => 7, 'ruang_id' => 5, 'shift_id' => 1, 'semester_id' => 5, 'tahun_ajar_id' => 3, 'hari' => 'Rabu', 'kelas' => 'A'],
            ['mata_kuliah_id' => 8, 'dosen_id' => 8, 'ruang_id' => 9, 'shift_id' => 2, 'semester_id' => 7, 'tahun_ajar_id' => 3, 'hari' => 'Rabu', 'kelas' => 'A'],
            ['mata_kuliah_id' => 9, 'dosen_id' => 9, 'ruang_id' => 6, 'shift_id' => 3, 'semester_id' => 7, 'tahun_ajar_id' => 3, 'hari' => 'Rabu', 'kelas' => 'B'],

            // Kamis
            ['mata_kuliah_id' => 10, 'dosen_id' => 10, 'ruang_id' => 1, 'shift_id' => 1, 'semester_id' => 7, 'tahun_ajar_id' => 3, 'hari' => 'Kamis', 'kelas' => 'A'],
            ['mata_kuliah_id' => 1, 'dosen_id' => 1, 'ruang_id' => 7, 'shift_id' => 4, 'semester_id' => 1, 'tahun_ajar_id' => 3, 'hari' => 'Kamis', 'kelas' => 'B'],
            ['mata_kuliah_id' => 2, 'dosen_id' => 2, 'ruang_id' => 2, 'shift_id' => 5, 'semester_id' => 3, 'tahun_ajar_id' => 3, 'hari' => 'Kamis', 'kelas' => 'B'],

            // Jumat
            ['mata_kuliah_id' => 11, 'dosen_id' => 11, 'ruang_id' => 8, 'shift_id' => 1, 'semester_id' => 5, 'tahun_ajar_id' => 3, 'hari' => 'Jumat', 'kelas' => 'A'],
            ['mata_kuliah_id' => 12, 'dosen_id' => 12, 'ruang_id' => 3, 'shift_id' => 2, 'semester_id' => 7, 'tahun_ajar_id' => 3, 'hari' => 'Jumat', 'kelas' => 'A'],
            ['mata_kuliah_id' => 13, 'dosen_id' => 1, 'ruang_id' => 9, 'shift_id' => 3, 'semester_id' => 7, 'tahun_ajar_id' => 3, 'hari' => 'Jumat', 'kelas' => 'B'],

            // Sabtu (bonus)
            ['mata_kuliah_id' => 14, 'dosen_id' => 2, 'ruang_id' => 4, 'shift_id' => 1, 'semester_id' => 5, 'tahun_ajar_id' => 3, 'hari' => 'Sabtu', 'kelas' => 'C'],
            ['mata_kuliah_id' => 15, 'dosen_id' => 3, 'ruang_id' => 5, 'shift_id' => 2, 'semester_id' => 3, 'tahun_ajar_id' => 3, 'hari' => 'Sabtu', 'kelas' => 'C'],
            ['mata_kuliah_id' => 16, 'dosen_id' => 4, 'ruang_id' => 6, 'shift_id' => 3, 'semester_id' => 1, 'tahun_ajar_id' => 3, 'hari' => 'Sabtu', 'kelas' => 'C'],
        ];

        foreach ($jadwals as $jadwal) {
            DB::table('jadwal')->insert([
                'mata_kuliah_id' => $jadwal['mata_kuliah_id'],
                'dosen_id' => $jadwal['dosen_id'],
                'ruang_id' => $jadwal['ruang_id'],
                'shift_id' => $jadwal['shift_id'],
                'semester_id' => $jadwal['semester_id'],
                'tahun_ajar_id' => $jadwal['tahun_ajar_id'],
                'hari' => $jadwal['hari'],
                'kelas' => $jadwal['kelas'],
                'keterangan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
