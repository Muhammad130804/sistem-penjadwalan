<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $table = 'dosen';

    protected $fillable = [
        'kode_dosen',
        'nama_dosen',
        'nidn',
        'email',
        'no_telp'
    ];

    // Relasi: 1 Dosen mengajar di banyak Jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'dosen_id');
    }
}
