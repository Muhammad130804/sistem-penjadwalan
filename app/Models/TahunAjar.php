<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjar extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajar';

    protected $fillable = [
        'tahun_mulai',
        'tahun_selesai',
        'semester',
    ];

    // Tambahkan accessor agar gabungan tahun + semester bisa ditampilkan
    public function getPeriodeAttribute()
    {
        if ($this->tahun_mulai && $this->tahun_selesai && $this->semester) {
            return "{$this->tahun_mulai}/{$this->tahun_selesai} - {$this->semester}";
        }

       
    }

    // Relasi: 1 Tahun Ajar punya banyak jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'tahun_ajar_id');
    }
}
