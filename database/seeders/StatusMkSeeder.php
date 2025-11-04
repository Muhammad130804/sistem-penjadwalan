<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusMkSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('status_mk')->insert([
            [
                'nama_status' => 'Wajib',
                'keterangan' => 'Mata kuliah wajib diambil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_status' => 'Pilihan',
                'keterangan' => 'Mata kuliah pilihan sesuai minat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
