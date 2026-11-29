<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'id_guru_wali',
        'tahun_ajaran',
    ];

    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'id_guru_wali', 'id_guru');
    }

    public function siswa()
    {
        // Siswa berdasarkan kolom kelas (string) yang cocok dengan nama_kelas
        return Siswa::where('kelas', $this->nama_kelas)->get();
    }

    public function organigram()
    {
        return $this->hasMany(OrganigramKelas::class, 'id_kelas', 'id_kelas');
    }

    public function jadwalPiket()
    {
        return $this->hasMany(JadwalPiket::class, 'id_kelas', 'id_kelas');
    }

    public function getSiswaCountAttribute(): int
    {
        return Siswa::where('kelas', $this->nama_kelas)->count();
    }
}
