<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusMk extends Model
{
    use HasFactory;

    protected $table = 'status_mk';

    protected $fillable = [
        'nama_status',
        'keterangan'
    ];

    // Relasi: 1 Status MK memiliki banyak Mata Kuliah
    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class, 'status_mk_id');
    }
}
