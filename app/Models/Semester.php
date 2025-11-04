<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    use HasFactory;

    protected $table = 'semester';

    protected $fillable = [
        'nomor_semester',
        'nama_semester'
    ];

    // Relasi: 1 Semester memiliki banyak Jadwal
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'semester_id');
    }
}
