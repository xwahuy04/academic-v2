<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nis',
        'nama_siswa',
        'kelas',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'nama_wali',
        'telepon_wali',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_siswa', 'id_siswa');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'id_siswa', 'id_siswa');
    }

    public function catatanWaliKelas()
    {
        return $this->hasMany(CatatanWaliKelas::class, 'id_siswa', 'id_siswa');
    }

    public function getKelasModelAttribute(): ?Kelas
    {
        return Kelas::where('nama_kelas', $this->kelas)->first();
    }

    public function getInisialAttribute(): string
    {
        $words = explode(' ', $this->nama_siswa);
        $init = '';
        foreach (array_slice($words, 0, 2) as $w) {
            $init .= strtoupper(substr($w, 0, 1));
        }
        return $init ?: 'S';
    }

    // Hitung rekap absensi per bulan
    public function rekapAbsensi(?int $bulan = null, ?int $tahun = null): array
    {
        $query = $this->absensi();
        if ($bulan) $query->whereMonth('tanggal', $bulan);
        if ($tahun) $query->whereYear('tanggal', $tahun);

        $data = $query->selectRaw('status, COUNT(*) as jumlah')
                      ->groupBy('status')
                      ->pluck('jumlah', 'status')
                      ->toArray();

        return [
            'hadir' => $data['Hadir'] ?? 0,
            'sakit' => $data['Sakit'] ?? 0,
            'izin'  => $data['Izin'] ?? 0,
            'alfa'  => $data['Alfa'] ?? 0,
        ];
    }
}
