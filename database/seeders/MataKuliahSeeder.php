<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $mataKuliahs = [
            ['kode_mk' => 'SI101', 'nama_mk' => 'Pemrograman Dasar', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI102', 'nama_mk' => 'Basis Data', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI103', 'nama_mk' => 'Algoritma dan Struktur Data', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI104', 'nama_mk' => 'Pemrograman Web', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI105', 'nama_mk' => 'Sistem Operasi', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI106', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI107', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI108', 'nama_mk' => 'Pemrograman Mobile', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI109', 'nama_mk' => 'Keamanan Sistem Informasi', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI110', 'nama_mk' => 'Sistem Informasi Manajemen', 'sks' => 3, 'status_mk_id' => 1],
            ['kode_mk' => 'SI201', 'nama_mk' => 'Data Mining', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI202', 'nama_mk' => 'Kecerdasan Buatan', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI203', 'nama_mk' => 'Cloud Computing', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI204', 'nama_mk' => 'Internet of Things', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI205', 'nama_mk' => 'Game Development', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI206', 'nama_mk' => 'Blockchain Technology', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI207', 'nama_mk' => 'Big Data Analytics', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI208', 'nama_mk' => 'Computer Vision', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI209', 'nama_mk' => 'DevOps Engineering', 'sks' => 3, 'status_mk_id' => 2],
            ['kode_mk' => 'SI210', 'nama_mk' => 'Cyber Security', 'sks' => 3, 'status_mk_id' => 2],
        ];

        foreach ($mataKuliahs as $mk) {
            DB::table('mata_kuliah')->insert([
                'kode_mk' => $mk['kode_mk'],
                'nama_mk' => $mk['nama_mk'],
                'sks' => $mk['sks'],
                'status_mk_id' => $mk['status_mk_id'],
                'deskripsi' => 'Mata kuliah ' . $mk['nama_mk'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
