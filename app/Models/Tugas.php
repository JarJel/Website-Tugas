<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $primaryKey = 'id_tugas';

    protected $fillable = [
        'judul_tugas',
        'deskripsi',
        'deadline',
        'status',
        'id_matkul'
    ];

    public function mataKuliah() {
        return $this->belongsTo(MataKuliah::class, 'id_matkul');
    }
}
