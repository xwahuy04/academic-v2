<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanWaliKelas extends Model
{
    protected $table = 'catatan_wali_kelas';
    protected $primaryKey = 'id_catatan';

    protected $fillable = [
        'id_siswa',
        'id_guru_wali',
        'tanggal_catatan',
        'jenis_catatan',
        'isi_catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_catatan' => 'date',
        ];
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru_wali', 'id_guru');
    }
}
