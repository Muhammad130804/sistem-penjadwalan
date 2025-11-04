<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    $this->call([
        StatusMkSeeder::class,
        RuangSeeder::class,
        DosenSeeder::class,
        ShiftSeeder::class,
        SemesterSeeder::class,
        TahunAjarSeeder::class,
        MataKuliahSeeder::class,
        JadwalSeeder::class,
        UserSeeder::class,
    ]);
}
}
