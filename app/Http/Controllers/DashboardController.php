<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Ruang;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Data untuk semua role
        $totalJadwal = Jadwal::count();
        $totalDosen = Dosen::count();
        $totalRuang = Ruang::count();
        $totalMK = MataKuliah::count();
        $totalUser = User::count();

        // Jadwal hari ini
        $hariIni = now()->locale('id')->dayName;
        $hariIndonesia = $this->convertHari($hariIni);
        $jadwalHariIni = Jadwal::with(['mataKuliah', 'dosen', 'ruang', 'shift'])
            ->where('hari', $hariIndonesia)
            ->orderBy('shift_id')
            ->get();

        // Jadwal minggu ini (5 jadwal terdekat)
        $jadwalTerdekat = Jadwal::with(['mataKuliah', 'dosen', 'ruang', 'shift'])
            ->orderBy('hari')
            ->orderBy('shift_id')
            ->limit(5)
            ->get();

        // Statistik per hari
        $statistikHari = Jadwal::selectRaw('hari, COUNT(*) as total')
            ->groupBy('hari')
            ->get()
            ->pluck('total', 'hari');

        // Dosen dengan jadwal terbanyak
        $dosenTerbanyak = Jadwal::selectRaw('dosen_id, COUNT(*) as total')
            ->groupBy('dosen_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('dosen')
            ->get();

        // Ruang paling sering digunakan
        $ruangTerbanyak = Jadwal::selectRaw('ruang_id, COUNT(*) as total')
            ->groupBy('ruang_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('ruang')
            ->get();

        return view('dashboard', compact(
            'user',
            'totalJadwal',
            'totalDosen',
            'totalRuang',
            'totalMK',
            'totalUser',
            'jadwalHariIni',
            'jadwalTerdekat',
            'statistikHari',
            'dosenTerbanyak',
            'ruangTerbanyak',
            'hariIndonesia'
        ));
    }

    private function convertHari($hari)
    {
        $hariMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $hariMap[$hari] ?? 'Senin';
    }
}
