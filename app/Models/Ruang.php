<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Jadwal; // ✅ tambahkan ini

class Ruang extends Model
{
    use HasFactory;

    protected $table = 'ruang'; // ubah ke 'ruangs' jika tabel kamu plural

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'kapasitas',
        'gedung',
    ];

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'ruang_id');
    }
}
