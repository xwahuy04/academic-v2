<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganigramKelas extends Model
{
    protected $table = 'organigram_kelas';
    protected $primaryKey = 'id_organigram';

    protected $fillable = [
        'id_kelas',
        'jabatan',
        'id_siswa',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
