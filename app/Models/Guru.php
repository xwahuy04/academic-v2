<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'nip',
        'nama_guru',
        'mata_pelajaran_diampu',
        'nomor_telepon',
        'id_user',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'id_guru_wali', 'id_guru');
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_guru', 'id_guru');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_guru', 'id_guru');
    }

    public function agendaMengajar()
    {
        return $this->hasMany(AgendaMengajar::class, 'id_guru', 'id_guru');
    }

    public function catatanWaliKelas()
    {
        return $this->hasMany(CatatanWaliKelas::class, 'id_guru_wali', 'id_guru');
    }

    public function isWaliKelas(): bool
    {
        return $this->kelasWali()->exists();
    }

    public function getInisialAttribute(): string
    {
        $words = explode(' ', $this->nama_guru);
        $init = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $init .= strtoupper(substr($w, 0, 1));
        }
        return $init ?: 'G';
    }
}
