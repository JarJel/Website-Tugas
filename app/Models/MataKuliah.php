<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = "mata_kuliah";
    protected $primaryKey = 'id_matkul';

    protected $fillable = [
        'nama_matkul',
        'id_dosen'
    ];

    public function dosen() {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function tugas() {
        return $this->hasMany(Tugas::class, 'id_matkul');
    }
}
