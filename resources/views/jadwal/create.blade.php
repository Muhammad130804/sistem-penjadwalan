@extends('layouts.app')

@section('title', 'Tambah Jadwal')
@section('page-title', 'Tambah Jadwal Baru')
@section('page-subtitle', 'Form Penambahan Jadwal Perkuliahan')

@section('styles')
<style>
    .form-container {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        max-width: 900px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #7030a0;
        box-shadow: 0 0 0 3px rgba(112, 48, 160, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .btn-group {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }

    .btn-submit {
        flex: 1;
        padding: 12px 20px;
        background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .btn-cancel {
        padding: 12px 20px;
        background-color: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <h2 style="margin-bottom: 25px; font-size: 20px; color: #333;">
        ➕ Form Tambah Jadwal Baru
    </h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>⚠️ Error:</strong>
        <ul style="margin: 10px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="mata_kuliah_id">Mata Kuliah *</label>
                <select name="mata_kuliah_id" id="mata_kuliah_id" class="form-control" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($mataKuliahs as $mk)
                        <option value="{{ $mk->id }}" {{ old('mata_kuliah_id') == $mk->id ? 'selected' : '' }}>
                            {{ $mk->kode_mk }} - {{ $mk->nama_mk }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="dosen_id">Dosen *</label>
                <select name="dosen_id" id="dosen_id" class="form-control" required>
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                            {{ $dosen->nama_dosen }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="hari">Hari *</label>
                <select name="hari" id="hari" class="form-control" required>
                    <option value="">-- Pilih Hari --</option>
                    <option value="Senin" {{ old('hari') == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ old('hari') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ old('hari') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ old('hari') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ old('hari') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    <option value="Sabtu" {{ old('hari') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                </select>
            </div>

            <div class="form-group">
                <label for="shift_id">Shift / Jam *</label>
                <select name="shift_id" id="shift_id" class="form-control" required>
                    <option value="">-- Pilih Shift --</option>
                    @foreach($shifts as $shift)
                        <option value="{{ $shift->id }}" {{ old('shift_id') == $shift->id ? 'selected' : '' }}>
                            Shift {{ $shift->nama_shift }} ({{ date('H:i', strtotime($shift->jam_mulai)) }} - {{ date('H:i', strtotime($shift->jam_selesai)) }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="ruang_id">Ruangan *</label>
                <select name="ruang_id" id="ruang_id" class="form-control" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($ruangs as $ruang)
                        <option value="{{ $ruang->id }}" {{ old('ruang_id') == $ruang->id ? 'selected' : '' }}>
                            {{ $ruang->kode_ruang }} - {{ $ruang->nama_ruang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="kelas">Kelas *</label>
                <select name="kelas" id="kelas" class="form-control" required>
                    <option value="">-- Pilih Kelas --</option>
                    <option value="A" {{ old('kelas') == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ old('kelas') == 'B' ? 'selected' : '' }}>B</option>
                    <option value="C" {{ old('kelas') == 'C' ? 'selected' : '' }}>C</option>
                    <option value="D" {{ old('kelas') == 'D' ? 'selected' : '' }}>D</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="semester_id">Semester *</label>
                <select name="semester_id" id="semester_id" class="form-control" required>
                    <option value="">-- Pilih Semester --</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}" {{ old('semester_id') == $semester->id ? 'selected' : '' }}>
                            Semester {{ $semester->nomor_semester }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tahun_ajar_id">Tahun Ajaran *</label>
                <select name="tahun_ajar_id" id="tahun_ajar_id" class="form-control" required>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($tahunAjars as $ta)
                        <option value="{{ $ta->id }}" {{ old('tahun_ajar_id') == $ta->id ? 'selected' : '' }}>
                            {{ $ta->tahun }} - {{ $ta->periode }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (Opsional)</label>
            <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan jika ada...">{{ old('keterangan') }}</textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-submit">
                ✅ Simpan Jadwal
            </button>
            <a href="{{ route('jadwal.index') }}" class="btn-cancel">
                ❌ Batal
            </a>
        </div>
    </form>
</div>
@endsection
