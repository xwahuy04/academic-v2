<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KalenderAkademik extends Model
{
    protected $table = 'kalender_akademik';
    protected $primaryKey = 'id_kegiatan';

    protected $fillable = [
        'judul_kegiatan',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'warna_acara',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    // Format untuk FullCalendar
    public function toCalendarEvent(): array
    {
        return [
            'id'              => $this->id_kegiatan,
            'title'           => $this->judul_kegiatan,
            'start'           => $this->tanggal_mulai->toDateString(),
            'end'             => $this->tanggal_selesai?->toDateString(),
            'backgroundColor' => $this->warna_acara,
            'borderColor'     => $this->warna_acara,
            'extendedProps'   => ['keterangan' => $this->keterangan],
        ];
    }
}
