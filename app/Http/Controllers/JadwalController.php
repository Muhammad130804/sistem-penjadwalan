<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Ruang;
use App\Models\MataKuliah;
use App\Models\Shift;
use App\Models\Semester;
use App\Models\TahunAjar;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Tampilkan daftar seluruh jadwal
     */
    public function index()
    {
        $jadwals = Jadwal::with([
            'mataKuliah.statusMk',
            'dosen',
            'ruang',
            'shift',
            'semester',
            'tahunAjar'
        ])
        ->orderBy('hari')
        ->orderBy('shift_id')
        ->get();

        return view('jadwal.index', compact('jadwals'));
    }

    /**
     * Form tambah jadwal baru
     */
    public function create()
    {
        $mataKuliahs = MataKuliah::all();
        $dosens = Dosen::all();
        $ruangs = Ruang::all();
        $shifts = Shift::all();
        $semesters = Semester::all();

        // Format nama tahun ajar, contoh: 2024/2025 - Ganjil
        $tahunAjars = TahunAjar::all()->map(function ($tahun) {
            $label = '';

            if (!empty($tahun->tahun_mulai) && !empty($tahun->tahun_selesai)) {
                $label = "{$tahun->tahun_mulai}/{$tahun->tahun_selesai}";
            } elseif (!empty($tahun->tahun)) {
                $label = $tahun->tahun;
            }

            if (!empty($tahun->semester)) {
                $label .= " - {$tahun->semester}";
            }

            $tahun->label = $label ?: 'Tahun ajar belum lengkap';
            return $tahun;
        });

        return view('jadwal.create', compact(
            'mataKuliahs',
            'dosens',
            'ruangs',
            'shifts',
            'semesters',
            'tahunAjars'
        ));
    }

    /**
     * Simpan data jadwal baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id'       => 'required|exists:dosen,id',
            'ruang_id'       => 'required|exists:ruang,id',
            'shift_id'       => 'required|exists:shift,id',
            'semester_id'    => 'required|exists:semester,id',
            'tahun_ajar_id'  => 'required|exists:tahun_ajar,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'kelas'          => 'required|string|max:10',
            'keterangan'     => 'nullable|string',
        ]);

        // 🔹 Cek bentrok ruang
        $bentrokRuang = Jadwal::where('ruang_id', $request->ruang_id)
            ->where('hari', $request->hari)
            ->where('shift_id', $request->shift_id)
            ->where('tahun_ajar_id', $request->tahun_ajar_id)
            ->exists();

        if ($bentrokRuang) {
            return back()->with('error', '❌ Ruang sudah digunakan pada hari dan jam yang sama!')
                         ->withInput();
        }

        // 🔹 Cek bentrok dosen
        $bentrokDosen = Jadwal::where('dosen_id', $request->dosen_id)
            ->where('hari', $request->hari)
            ->where('shift_id', $request->shift_id)
            ->where('tahun_ajar_id', $request->tahun_ajar_id)
            ->exists();

        if ($bentrokDosen) {
            return back()->with('error', '❌ Dosen sudah mengajar pada hari dan jam yang sama!')
                         ->withInput();
        }

        // 🔹 Simpan ke database
        Jadwal::create($validated);

        return redirect()->route('jadwal.index')
                         ->with('success', '✅ Jadwal berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail jadwal
     */
    public function show($id)
    {
        $jadwal = Jadwal::with([
            'mataKuliah.statusMk',
            'dosen',
            'ruang',
            'shift',
            'semester',
            'tahunAjar'
        ])->findOrFail($id);

        return view('jadwal.show', compact('jadwal'));
    }

    /**
     * Form edit jadwal
     */
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $mataKuliahs = MataKuliah::all();
        $dosens = Dosen::all();
        $ruangs = Ruang::all();
        $shifts = Shift::all();
        $semesters = Semester::all();

        $tahunAjars = TahunAjar::all()->map(function ($tahun) {
            $label = '';

            if (!empty($tahun->tahun_mulai) && !empty($tahun->tahun_selesai)) {
                $label = "{$tahun->tahun_mulai}/{$tahun->tahun_selesai}";
            } elseif (!empty($tahun->tahun)) {
                $label = $tahun->tahun;
            }

            if (!empty($tahun->semester)) {
                $label .= " - {$tahun->semester}";
            }

            $tahun->label = $label ?: 'Tahun ajar belum lengkap';
            return $tahun;
        });

        return view('jadwal.edit', compact(
            'jadwal',
            'mataKuliahs',
            'dosens',
            'ruangs',
            'shifts',
            'semesters',
            'tahunAjars'
        ));
    }

    /**
     * Update data jadwal
     */
    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'mata_kuliah_id' => 'required|exists:mata_kuliah,id',
            'dosen_id'       => 'required|exists:dosen,id',
            'ruang_id'       => 'required|exists:ruang,id',
            'shift_id'       => 'required|exists:shift,id',
            'semester_id'    => 'required|exists:semester,id',
            'tahun_ajar_id'  => 'required|exists:tahun_ajar,id',
            'hari'           => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'kelas'          => 'required|string|max:10',
            'keterangan'     => 'nullable|string',
        ]);

        // 🔹 Cek bentrok ruang
        $bentrokRuang = Jadwal::where('ruang_id', $request->ruang_id)
            ->where('hari', $request->hari)
            ->where('shift_id', $request->shift_id)
            ->where('tahun_ajar_id', $request->tahun_ajar_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($bentrokRuang) {
            return back()->with('error', '❌ Ruang sudah digunakan pada hari dan jam yang sama!')
                         ->withInput();
        }

        // 🔹 Cek bentrok dosen
        $bentrokDosen = Jadwal::where('dosen_id', $request->dosen_id)
            ->where('hari', $request->hari)
            ->where('shift_id', $request->shift_id)
            ->where('tahun_ajar_id', $request->tahun_ajar_id)
            ->where('id', '!=', $id)
            ->exists();

        if ($bentrokDosen) {
            return back()->with('error', '❌ Dosen sudah mengajar pada hari dan jam yang sama!')
                         ->withInput();
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')
                         ->with('success', '✅ Jadwal berhasil diperbarui!');
    }

    /**
     * Hapus jadwal
     */
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('jadwal.index')
                         ->with('success', '🗑️ Jadwal berhasil dihapus!');
    }

    /**
     * Placeholder untuk export jadwal (belum diimplementasi)
     */
    public function export()
    {
        return redirect()->route('jadwal.index')
                         ->with('info', 'ℹ️ Fitur export sedang dalam pengembangan.');
    }

    /**
     * Filter jadwal berdasarkan dosen
     */
    public function filterByDosen($dosen_id)
    {
        $jadwals = Jadwal::with([
            'mataKuliah.statusMk',
            'dosen',
            'ruang',
            'shift',
            'semester',
            'tahunAjar'
        ])
        ->where('dosen_id', $dosen_id)
        ->orderBy('hari')
        ->orderBy('shift_id')
        ->get();

        $dosen = Dosen::findOrFail($dosen_id);

        return view('jadwal.index', compact('jadwals', 'dosen'));
    }

    /**
     * Filter jadwal berdasarkan ruang
     */
    public function filterByRuang($ruang_id)
    {
        $jadwals = Jadwal::with([
            'mataKuliah.statusMk',
            'dosen',
            'ruang',
            'shift',
            'semester',
            'tahunAjar'
        ])
        ->where('ruang_id', $ruang_id)
        ->orderBy('hari')
        ->orderBy('shift_id')
        ->get();

        $ruang = Ruang::findOrFail($ruang_id);

        return view('jadwal.index', compact('jadwals', 'ruang'));
    }
}
