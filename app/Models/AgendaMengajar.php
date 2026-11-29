<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaMengajar extends Model
{
    protected $table = 'agenda_mengajar';
    protected $primaryKey = 'id_agenda';

    protected $fillable = [
        'id_guru',
        'tanggal_agenda',
        'jam_ke',
        'kelas',
        'mata_pelajaran',
        'pokok_bahasan',
        'jenis_pertemuan',
        'absensi_ringkas',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_agenda' => 'date',
        ];
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }
}
