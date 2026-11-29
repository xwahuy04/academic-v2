<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'id_mapel';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
    ];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_mapel', 'id_mapel');
    }
}
