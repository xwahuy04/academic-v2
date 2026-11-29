<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPiket extends Model
{
    protected $table = 'jadwal_piket';
    protected $primaryKey = 'id_piket';

    protected $fillable = [
        'id_kelas',
        'hari',
        'id_siswa_list',
    ];

    protected function casts(): array
    {
        return [
            'id_siswa_list' => 'array',
        ];
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function getSiswaAttribute()
    {
        $ids = json_decode($this->id_siswa_list, true) ?? [];
        return Siswa::whereIn('id_siswa', $ids)->get();
    }
}
