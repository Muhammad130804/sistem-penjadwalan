<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $table = 'shift';

    protected $fillable = [
        'nama_shift',
        'jam_mulai',
        'jam_selesai',
        'keterangan'
    ];

    // Relasi: 1 Shift digunakan di banyak Jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'shift_id');
    }
}
