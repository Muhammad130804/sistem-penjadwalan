<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            ['nama_shift' => '1', 'jam_mulai' => '07:00:00', 'jam_selesai' => '08:40:00', 'keterangan' => 'Shift Pagi 1'],
            ['nama_shift' => '2', 'jam_mulai' => '08:40:00', 'jam_selesai' => '10:20:00', 'keterangan' => 'Shift Pagi 2'],
            ['nama_shift' => '3', 'jam_mulai' => '10:20:00', 'jam_selesai' => '12:00:00', 'keterangan' => 'Shift Pagi 3'],
            ['nama_shift' => '4', 'jam_mulai' => '13:00:00', 'jam_selesai' => '14:40:00', 'keterangan' => 'Shift Siang 1'],
            ['nama_shift' => '5', 'jam_mulai' => '14:40:00', 'jam_selesai' => '16:20:00', 'keterangan' => 'Shift Siang 2'],
            ['nama_shift' => '6', 'jam_mulai' => '16:20:00', 'jam_selesai' => '18:00:00', 'keterangan' => 'Shift Sore'],
        ];

        foreach ($shifts as $shift) {
            DB::table('shift')->insert([
                'nama_shift' => $shift['nama_shift'],
                'jam_mulai' => $shift['jam_mulai'],
                'jam_selesai' => $shift['jam_selesai'],
                'keterangan' => $shift['keterangan'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
