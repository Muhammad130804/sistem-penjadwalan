<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    protected $table = 'mata_kuliah';

    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'status_mk_id',
        'deskripsi'
    ];

    // Relasi: Mata Kuliah belongs to Status MK
    public function statusMk()
    {
        return $this->belongsTo(StatusMk::class, 'status_mk_id');
    }

    // Relasi: 1 Mata Kuliah ada di banyak Jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'mata_kuliah_id');
    }
}
