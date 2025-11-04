@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('page-title', 'Edit Jadwal Kuliah')
@section('page-subtitle', 'Perbarui data jadwal perkuliahan')

@section('content')
<div class="form-wrapper" style="max-width: 800px; margin: 0 auto;">
    <div style="background: white; padding: 30px 35px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">

        <h2 style="margin-bottom: 25px; font-size: 20px; font-weight: 600; color: #1e88e5; border-bottom: 2px solid #1e88e5; padding-bottom: 10px;">
            ✏️ Edit Jadwal Kuliah
        </h2>

        <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">

                <!-- Mata Kuliah -->
                <div>
                    <label for="mata_kuliah_id" style="font-weight: 600; color: #444;">Mata Kuliah</label>
                    <select name="mata_kuliah_id" id="mata_kuliah_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" {{ $jadwal->mata_kuliah_id == $mk->id ? 'selected' : '' }}>
                                {{ $mk->nama_mk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Dosen -->
                <div>
                    <label for="dosen_id" style="font-weight: 600; color: #444;">Dosen Pengampu</label>
                    <select name="dosen_id" id="dosen_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosens as $d)
                            <option value="{{ $d->id }}" {{ $jadwal->dosen_id == $d->id ? 'selected' : '' }}>
                                {{ $d->nama_dosen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ruang -->
                <div>
                    <label for="ruang_id" style="font-weight: 600; color: #444;">Ruang</label>
                    <select name="ruang_id" id="ruang_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Ruang --</option>
                        @foreach($ruangs as $r)
                            <option value="{{ $r->id }}" {{ $jadwal->ruang_id == $r->id ? 'selected' : '' }}>
                                {{ $r->nama_ruang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Shift -->
                <div>
                    <label for="shift_id" style="font-weight: 600; color: #444;">Shift</label>
                    <select name="shift_id" id="shift_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Shift --</option>
                        @foreach($shifts as $s)
                            <option value="{{ $s->id }}" {{ $jadwal->shift_id == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_shift }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Semester -->
                <div>
                    <label for="semester_id" style="font-weight: 600; color: #444;">Semester</label>
                    <select name="semester_id" id="semester_id" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Semester --</option>
                        @foreach($semesters as $sm)
                            <option value="{{ $sm->id }}" {{ $jadwal->semester_id == $sm->id ? 'selected' : '' }}>
                                {{ $sm->nama_semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tahun Ajar -->
            <div class="form-group">
                <label for="tahun_ajar_id">Tahun Ajar</label>
                <select name="tahun_ajar_id" id="tahun_ajar_id" class="form-control" required>
                    <option value="">-- Pilih Tahun Ajar --</option>
                    @foreach($tahunAjars as $tahun)
                        <option value="{{ $tahun->id }}"
                            {{ $jadwal->tahun_ajar_id == $tahun->id ? 'selected' : '' }}>
                            {{ $tahun->label }}
                        </option>

        @endforeach
    </select>
</div>


                <!-- Hari -->
                <div>
                    <label for="hari" style="font-weight: 600; color: #444;">Hari</label>
                    <select name="hari" id="hari" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                        <option value="">-- Pilih Hari --</option>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
                            <option value="{{ $h }}" {{ $jadwal->hari == $h ? 'selected' : '' }}>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kelas -->
                <div>
                    <label for="kelas" style="font-weight: 600; color: #444;">Kelas</label>
                    <input type="text" name="kelas" id="kelas" value="{{ $jadwal->kelas }}" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">
                </div>

                <!-- Keterangan -->
                <div style="grid-column: span 2;">
                    <label for="keterangan" style="font-weight: 600; color: #444;">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3"
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px;">{{ $jadwal->keterangan }}</textarea>
                </div>
            </div>

            <!-- Tombol -->
            <div style="margin-top: 25px; text-align: right;">
                <a href="{{ route('jadwal.index') }}"
                    style="display: inline-block; background: #bbb; color: white; text-decoration: none; padding: 10px 20px; border-radius: 8px; margin-right: 10px;">
                    ← Kembali
                </a>
                <button type="submit"
                    style="background: #1e88e5; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
