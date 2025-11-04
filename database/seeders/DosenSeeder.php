<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = [
            ['kode_dosen' => 'D001', 'nama_dosen' => 'Dr. Ahmad Fauzi, M.Kom', 'nidn' => '0101088901', 'email' => 'ahmad.fauzi@univ.ac.id', 'no_telp' => '081234567801'],
            ['kode_dosen' => 'D002', 'nama_dosen' => 'Prof. Siti Nurhaliza, M.T', 'nidn' => '0102078902', 'email' => 'siti.nurhaliza@univ.ac.id', 'no_telp' => '081234567802'],
            ['kode_dosen' => 'D003', 'nama_dosen' => 'Dr. Budi Santoso, M.Sc', 'nidn' => '0103098903', 'email' => 'budi.santoso@univ.ac.id', 'no_telp' => '081234567803'],
            ['kode_dosen' => 'D004', 'nama_dosen' => 'Ir. Dewi Lestari, M.Kom', 'nidn' => '0104068904', 'email' => 'dewi.lestari@univ.ac.id', 'no_telp' => '081234567804'],
            ['kode_dosen' => 'D005', 'nama_dosen' => 'Dr. Eko Prasetyo, M.T', 'nidn' => '0105078905', 'email' => 'eko.prasetyo@univ.ac.id', 'no_telp' => '081234567805'],
            ['kode_dosen' => 'D006', 'nama_dosen' => 'Fitri Rahmawati, S.Kom, M.Kom', 'nidn' => '0106088906', 'email' => 'fitri.rahmawati@univ.ac.id', 'no_telp' => '081234567806'],
            ['kode_dosen' => 'D007', 'nama_dosen' => 'Dr. Gunawan Wijaya, M.Sc', 'nidn' => '0107098907', 'email' => 'gunawan.wijaya@univ.ac.id', 'no_telp' => '081234567807'],
            ['kode_dosen' => 'D008', 'nama_dosen' => 'Hendra Kusuma, S.T, M.T', 'nidn' => '0108068908', 'email' => 'hendra.kusuma@univ.ac.id', 'no_telp' => '081234567808'],
            ['kode_dosen' => 'D009', 'nama_dosen' => 'Indah Permata, S.Kom, M.Kom', 'nidn' => '0109078909', 'email' => 'indah.permata@univ.ac.id', 'no_telp' => '081234567809'],
            ['kode_dosen' => 'D010', 'nama_dosen' => 'Dr. Joko Widodo, M.Kom', 'nidn' => '0110088910', 'email' => 'joko.widodo@univ.ac.id', 'no_telp' => '081234567810'],
            ['kode_dosen' => 'D011', 'nama_dosen' => 'Kartika Sari, S.T, M.T', 'nidn' => '0111098911', 'email' => 'kartika.sari@univ.ac.id', 'no_telp' => '081234567811'],
            ['kode_dosen' => 'D012', 'nama_dosen' => 'Dr. Lukman Hakim, M.Sc', 'nidn' => '0112068912', 'email' => 'lukman.hakim@univ.ac.id', 'no_telp' => '081234567812'],
        ];

        foreach ($dosens as $dosen) {
            DB::table('dosen')->insert([
                'kode_dosen' => $dosen['kode_dosen'],
                'nama_dosen' => $dosen['nama_dosen'],
                'nidn' => $dosen['nidn'],
                'email' => $dosen['email'],
                'no_telp' => $dosen['no_telp'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
