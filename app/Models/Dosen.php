<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'id_dosen';

    protected $fillable = [
        'nama_dosen',
        'email'
    ];

    public function mataKuliah() {
        return $this->hasMany(MataKuliah::class, 'id_dosen');
    }
};
