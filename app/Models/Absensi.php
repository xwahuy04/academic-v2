<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'mata_pelajaran',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    // Scope filter per kelas & tanggal
    public function scopeByKelas($query, string $kelas)
    {
        return $query->whereHas('siswa', fn($q) => $q->where('kelas', $kelas));
    }

    public function scopeByTanggal($query, string $tanggal)
    {
        return $query->where('tanggal', $tanggal);
    }

    public function scopeByMapel($query, string $mapel)
    {
        return $query->where('mata_pelajaran', $mapel);
    }
}
