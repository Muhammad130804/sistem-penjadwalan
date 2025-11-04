@extends('layouts.app')

@section('title', 'Jadwal Kuliah')
@section('page-title', 'Jadwal Kuliah')
@section('page-subtitle', 'Semester Ganjil 2024/2025')

@section('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Calibri, sans-serif;
        background-color: #fff;
        font-size: 11pt;
    }

    .container {
        max-width: 100%;
        padding: 10px;
    }

    .header {
        background-color: #7030a0;
        color: white;
        padding: 15px 20px;
        border-bottom: none;
        margin-bottom: 15px;
    }

    .header h1 {
        font-size: 20px;
        font-weight: 600;
        color: white;
    }

    .header p {
        color: rgba(255, 255, 255, 0.95);
        font-size: 12px;
        margin-top: 3px;
    }

    .toolbar {
        margin-bottom: 10px;
        padding: 8px 0;
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn {
        padding: 6px 14px;
        border: 1px solid #ccc;
        background-color: #fff;
        color: #333;
        font-size: 11px;
        cursor: pointer;
        border-radius: 4px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s;
    }

    .btn:hover {
        background-color: #f0f0f0;
        transform: translateY(-1px);
    }

    .btn-primary {
        background-color: #7030a0;
        color: white;
        border-color: #7030a0;
    }

    .btn-primary:hover {
        background-color: #5a2580;
    }

    .btn-success {
        background-color: #28a745;
        color: white;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-warning {
        background-color: #ffc107;
        color: #333;
        border-color: #ffc107;
        font-size: 10px;
        padding: 4px 10px;
    }

    .btn-warning:hover {
        background-color: #e0a800;
    }

    .btn-danger {
        background-color: #dc3545;
        color: white;
        border-color: #dc3545;
        font-size: 10px;
        padding: 4px 10px;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .btn-info {
        background-color: #17a2b8;
        color: white;
        border-color: #17a2b8;
        font-size: 10px;
        padding: 4px 10px;
    }

    .btn-info:hover {
        background-color: #138496;
    }

    /* Excel-like Table */
    .excel-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000;
        background-color: #fff;
        font-size: 11pt;
    }

    .excel-table th,
    .excel-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        text-align: left;
        vertical-align: top;
    }

    /* Header Row - Purple */
    .excel-table .header-row {
        background-color: #7030a0;
        color: white;
        font-weight: bold;
        text-align: center;
        font-size: 12pt;
    }

    /* Yellow Row */
    .yellow-row {
        background-color: #ffff00;
    }

    /* Green Row (Shalat Dzuhur) */
    .green-row {
        background-color: #92d050;
        text-align: center;
        font-weight: bold;
    }

    /* Waktu Column */
    .waktu-col {
        width: 120px;
        text-align: center;
        font-weight: normal;
    }

    /* Content styling */
    .mata-kuliah {
        font-weight: normal;
        margin-bottom: 2px;
    }

    .dosen {
        font-style: italic;
        margin-bottom: 2px;
    }

    .ruang {
        font-weight: normal;
    }

    .kelas-info {
        font-size: 9pt;
        color: #333;
        margin-top: 2px;
    }

    /* Empty cell */
    .empty-cell {
        height: 50px;
    }

    /* Action buttons in table */
    .action-buttons {
        display: flex;
        gap: 3px;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Print styles */
    @media print {
        .no-print {
            display: none;
        }

        body {
            background-color: #fff;
        }

        .container {
            padding: 0;
        }

        .excel-table th,
        .excel-table td {
            font-size: 10pt;
            padding: 4px 6px;
        }

        .header-row {
            background-color: #7030a0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .yellow-row {
            background-color: #ffff00 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .green-row {
            background-color: #92d050 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endsection

@section('content')

<div class="toolbar no-print">
    <!-- Tombol Tambah Jadwal (hanya untuk Admin) -->
    @if(Auth::check() && Auth::user()->isAdmin())
    <a href="{{ route('jadwal.create') }}" class="btn btn-success">
        ➕ Tambah Jadwal Baru
    </a>
    @endif

    <button class="btn btn-primary" onclick="window.print()">
        🖨️ Print
    </button>

    <button class="btn" onclick="location.reload()">
        🔄 Refresh
    </button>

    <button class="btn" onclick="exportExcel()" style="opacity: 0.7;">
        📥 Export Excel
    </button>
</div>

@php
    $shifts = \App\Models\Shift::orderBy('id')->get();
    $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $tahunAjar = \App\Models\TahunAjar::where('is_active', true)->first();
@endphp

@foreach($hariList as $hari)
    @php
        $jadwalHari = $jadwals->where('hari', $hari)->sortBy('shift_id');
    @endphp

    @if($jadwalHari->count() > 0 || $hari == 'Senin')
    <!-- Yellow Separator Row -->
    <table class="excel-table" style="margin-bottom: 2px;">
        <tr class="yellow-row">
            <td colspan="4" style="height: 15px;"></td>
        </tr>
    </table>

    <!-- Main Table for Each Day -->
    <table class="excel-table" style="margin-bottom: 20px;">
        <!-- Header Row -->
        <tr class="header-row">
            <th style="width: 120px;">WAKTU</th>
            <th>{{ strtoupper($hari) }}</th>
            <th style="width: 120px;">R</th>
            <th style="width: 180px;">AKSI</th>
        </tr>

        @php
            $shiftProcessed = [];
        @endphp

        @foreach($shifts as $shift)
            @php
                $jadwalShift = $jadwalHari->where('shift_id', $shift->id);
            @endphp

            <tr>
                <!-- Waktu Column -->
                <td class="waktu-col">
                    {{ date('H.i', strtotime($shift->jam_mulai)) }} - {{ date('H.i', strtotime($shift->jam_selesai)) }}
                </td>

                <!-- Content Column -->
                @if($jadwalShift->count() > 0)
                    @php
                        $jadwal = $jadwalShift->first();
                    @endphp
                    <td>
                        <div class="mata-kuliah">{{ $jadwal->mataKuliah->nama_mk }}</div>
                        <div class="dosen">{{ $jadwal->dosen->nama_dosen }}</div>
                        <div class="kelas-info">Kelas {{ $jadwal->kelas }} | Semester {{ $jadwal->semester->nomor_semester }}</div>
                    </td>

                    <!-- Ruang Column -->
                    <td class="ruang" style="text-align: center;">
                        {{ $jadwal->ruang->kode_ruang }}
                    </td>

                    <!-- Aksi Column -->
                    <td style="text-align: center;">
                        <div class="action-buttons">
                            @if(Auth::check() && Auth::user()->isAdmin())
                                <!-- Tombol Edit (Admin Only) -->
                                @if(Route::has('jadwal.edit'))
                                <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning" title="Edit">
                                    ✏️ Edit
                                </a>
                                @endif

                                <!-- Tombol Hapus (Admin Only) -->
                                @if(Route::has('jadwal.destroy'))
                                <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jadwal {{ $jadwal->mataKuliah->nama_mk }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Hapus">
                                        🗑️ Hapus
                                    </button>
                                </form>
                                @endif
                            @else
                                <!-- Tombol Detail (untuk non-Admin) -->
                                @if(Route::has('jadwal.show'))
                                <a href="{{ route('jadwal.show', $jadwal->id) }}" class="btn btn-info" title="Lihat Detail">
                                    👁️ Detail
                                </a>
                                @endif
                            @endif
                        </div>
                    </td>
                @else
                    <td class="empty-cell"></td>
                    <td class="empty-cell"></td>
                    <td class="empty-cell"></td>
                @endif
            </tr>

            <!-- Insert Shalat Dzuhur after shift 3 (around 12:00) -->
            @if($shift->id == 3)
            <tr>
                <td class="waktu-col">12.00 - 12.30</td>
                <td colspan="3" class="green-row">Shalat Dzuhur</td>
            </tr>
            @endif
        @endforeach
    </table>
    @endif
@endforeach

<!-- Summary Section - IMPROVED VERSION -->
<div style="margin-top: 30px;" class="no-print">
    <table class="excel-table">
        <!-- Header -->
        <tr class="header-row">
            <th colspan="4">📊 RINGKASAN JADWAL PERKULIAHAN</th>
        </tr>

        <!-- Info Umum -->
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold; width: 25%;">Tahun Ajaran</td>
            <td style="width: 25%;">{{ $tahunAjar ? $tahunAjar->tahun . ' - ' . $tahunAjar->periode : 'N/A' }}</td>
            <td style="background-color: #f0f0f0; font-weight: bold; width: 25%;">Total Jadwal</td>
            <td style="width: 25%; font-weight: bold; color: #7030a0;">{{ $jadwals->count() }} Mata Kuliah</td>
        </tr>

        <!-- Statistik -->
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold;">Jumlah Dosen</td>
            <td>{{ $jadwals->unique('dosen_id')->count() }} Dosen</td>
            <td style="background-color: #f0f0f0; font-weight: bold;">Jumlah Ruangan</td>
            <td>{{ $jadwals->unique('ruang_id')->count() }} Ruangan</td>
        </tr>

        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold;">Jumlah Kelas</td>
            <td>{{ $jadwals->unique('kelas')->count() }} Kelas ({{ $jadwals->unique('kelas')->pluck('kelas')->implode(', ') }})</td>
            <td style="background-color: #f0f0f0; font-weight: bold;">Jumlah Semester</td>
            <td>{{ $jadwals->unique('semester_id')->count() }} Semester</td>
        </tr>
    </table>

    <!-- Breakdown per Hari -->
    <table class="excel-table" style="margin-top: 15px;">
        <tr class="header-row">
            <th colspan="6">📅 DISTRIBUSI JADWAL PER HARI</th>
        </tr>
        <tr style="background-color: #e0e0e0; font-weight: bold; text-align: center;">
            <td>Senin</td>
            <td>Selasa</td>
            <td>Rabu</td>
            <td>Kamis</td>
            <td>Jumat</td>
            <td>Sabtu</td>
        </tr>
        <tr style="text-align: center; font-size: 14pt; font-weight: bold;">
            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                @php
                    $count = $jadwals->where('hari', $hari)->count();
                    $bgColor = $count > 0 ? '#e8f5e9' : '#fff';
                @endphp
                <td style="background-color: {{ $bgColor }}; color: #7030a0;">{{ $count }}</td>
            @endforeach
        </tr>
    </table>

    <!-- Daftar Dosen -->
    <table class="excel-table" style="margin-top: 15px;">
        <tr class="header-row">
            <th style="width: 50px;">No</th>
            <th>Nama Dosen</th>
            <th style="width: 150px;">Kode Dosen</th>
            <th style="width: 150px;">Jumlah Mengajar</th>
        </tr>
        @php
            $dosenList = $jadwals->groupBy('dosen_id')->map(function($items) {
                return [
                    'dosen' => $items->first()->dosen,
                    'count' => $items->count()
                ];
            })->sortByDesc('count');
        @endphp
        @foreach($dosenList as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $item['dosen']->nama_dosen }}</td>
            <td style="text-align: center;">{{ $item['dosen']->kode_dosen }}</td>
            <td style="text-align: center; font-weight: bold; color: #7030a0;">{{ $item['count'] }} Kelas</td>
        </tr>
        @endforeach
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="3" style="text-align: right; padding-right: 10px;">TOTAL:</td>
            <td style="text-align: center; color: #7030a0;">{{ $jadwals->count() }} Kelas</td>
        </tr>
    </table>

    <!-- Daftar Ruangan -->
    <table class="excel-table" style="margin-top: 15px;">
        <tr class="header-row">
            <th style="width: 50px;">No</th>
            <th>Kode Ruang</th>
            <th>Nama Ruang</th>
            <th style="width: 120px;">Gedung</th>
            <th style="width: 120px;">Kapasitas</th>
            <th style="width: 150px;">Penggunaan</th>
        </tr>
        @php
            $ruangList = $jadwals->groupBy('ruang_id')->map(function($items) {
                return [
                    'ruang' => $items->first()->ruang,
                    'count' => $items->count()
                ];
            })->sortByDesc('count');
        @endphp
        @foreach($ruangList as $index => $item)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td style="text-align: center;">{{ $item['ruang']->kode_ruang }}</td>
            <td>{{ $item['ruang']->nama_ruang }}</td>
            <td style="text-align: center;">{{ $item['ruang']->gedung }}</td>
            <td style="text-align: center;">{{ $item['ruang']->kapasitas }} orang</td>
            <td style="text-align: center; font-weight: bold; color: #7030a0;">{{ $item['count'] }} kali/minggu</td>
        </tr>
        @endforeach
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="5" style="text-align: right; padding-right: 10px;">TOTAL PENGGUNAAN:</td>
            <td style="text-align: center; color: #7030a0;">{{ $jadwals->count() }} kali/minggu</td>
        </tr>
    </table>

    <!-- Mata Kuliah per Semester -->
    <table class="excel-table" style="margin-top: 15px;">
        <tr class="header-row">
            <th style="width: 50px;">No</th>
            <th style="width: 120px;">Kode MK</th>
            <th>Mata Kuliah</th>
            <th style="width: 80px;">SKS</th>
            <th style="width: 100px;">Semester</th>
            <th style="width: 120px;">Status</th>
            <th style="width: 100px;">Kelas</th>
        </tr>
        @php
            $mkList = $jadwals->sortBy('semester_id')->groupBy('mata_kuliah_id')->map(function($items) {
                return $items->first();
            });
        @endphp
        @foreach($mkList as $index => $jadwal)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td style="text-align: center;">{{ $jadwal->mataKuliah->kode_mk }}</td>
            <td>{{ $jadwal->mataKuliah->nama_mk }}</td>
            <td style="text-align: center; font-weight: bold;">{{ $jadwal->mataKuliah->sks }}</td>
            <td style="text-align: center;">Semester {{ $jadwal->semester->nomor_semester }}</td>
            <td style="text-align: center;">{{ $jadwal->mataKuliah->statusMk->nama_status }}</td>
            <td style="text-align: center;">
                {{ $jadwals->where('mata_kuliah_id', $jadwal->mata_kuliah_id)->pluck('kelas')->unique()->implode(', ') }}
            </td>
        </tr>
        @endforeach
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="2" style="text-align: right; padding-right: 10px;">TOTAL:</td>
            <td colspan="2" style="color: #7030a0;">{{ $mkList->count() }} Mata Kuliah</td>
            <td colspan="3" style="text-align: center; color: #7030a0;">Total {{ $mkList->sum(fn($j) => $j->mataKuliah->sks) }} SKS</td>
        </tr>
    </table>

    <!-- Statistik Bentrok (Bonus) -->
    <table class="excel-table" style="margin-top: 15px;">
        <tr class="header-row">
            <th colspan="2">⚠️ CEK POTENSI BENTROK</th>
        </tr>
        @php
            // Cek bentrok dosen
            $bentrokDosen = 0;
            foreach($jadwals as $jadwal) {
                $duplicate = $jadwals->where('dosen_id', $jadwal->dosen_id)
                                    ->where('hari', $jadwal->hari)
                                    ->where('shift_id', $jadwal->shift_id)
                                    ->where('id', '!=', $jadwal->id)
                                    ->count();
                if($duplicate > 0) $bentrokDosen++;
            }

            // Cek bentrok ruang
            $bentrokRuang = 0;
            foreach($jadwals as $jadwal) {
                $duplicate = $jadwals->where('ruang_id', $jadwal->ruang_id)
                                    ->where('hari', $jadwal->hari)
                                    ->where('shift_id', $jadwal->shift_id)
                                    ->where('id', '!=', $jadwal->id)
                                    ->count();
                if($duplicate > 0) $bentrokRuang++;
            }
        @endphp
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold; width: 50%;">Potensi Bentrok Dosen</td>
            <td style="text-align: center; font-weight: bold; color: {{ $bentrokDosen > 0 ? '#d93025' : '#1e8e3e' }};">
                {{ $bentrokDosen > 0 ? '⚠️ ' . $bentrokDosen . ' Bentrok' : '✅ Tidak Ada Bentrok' }}
            </td>
        </tr>
        <tr>
            <td style="background-color: #f0f0f0; font-weight: bold;">Potensi Bentrok Ruangan</td>
            <td style="text-align: center; font-weight: bold; color: {{ $bentrokRuang > 0 ? '#d93025' : '#1e8e3e' }};">
                {{ $bentrokRuang > 0 ? '⚠️ ' . $bentrokRuang . ' Bentrok' : '✅ Tidak Ada Bentrok' }}
            </td>
        </tr>
    </table>

    <!-- Footer Info -->
    <div style="margin-top: 15px; padding: 12px; background-color: #e8f0fe; border-left: 4px solid #7030a0; border-radius: 4px;">
        <p style="font-size: 11px; color: #333; margin: 0;">
            <strong>📌 Catatan:</strong>
            Ringkasan ini dihasilkan secara otomatis berdasarkan data jadwal yang tersimpan.
            Terakhir diupdate: <strong>{{ now()->format('d F Y, H:i') }} WIB</strong>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Print configuration
    window.onbeforeprint = function() {
        document.querySelector('.container').style.padding = '5px';
    }

    window.onafterprint = function() {
        document.querySelector('.container').style.padding = '10px';
    }

    // Export to Excel function
    function exportExcel() {
        alert('Fitur Export Excel akan segera hadir!\n\nUntuk sementara, silakan gunakan Print lalu Save as PDF.');
        // TODO: Uncomment jika sudah ada route jadwal.export
        // window.location.href = "{{ route('jadwal.export') }}";
    }
</script>
@endsection
