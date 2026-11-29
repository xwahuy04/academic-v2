<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_siswa',
        'id_mapel',
        'id_guru',
        'jenis_nilai',
        'deskripsi',
        'nilai',
        'tanggal_penilaian',
    ];

    protected function casts(): array
    {
        return [
            'nilai'            => 'float',
            'tanggal_penilaian'=> 'date',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mapel', 'id_mapel');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }
}
