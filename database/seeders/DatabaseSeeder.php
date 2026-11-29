<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'password'     => Hash::make('admin123'),
                'nama_lengkap' => 'Administrator',
                'role'         => 'admin',
            ]
        );

        // ── Kepala Sekolah ────────────────────────────────────────────────────
        $userKepsek = User::firstOrCreate(
            ['username' => 'kepsek'],
            [
                'password'     => Hash::make('kepsek123'),
                'nama_lengkap' => 'Drs. Kepala Sekolah',
                'role'         => 'kepsek',
            ]
        );
        Guru::firstOrCreate(
            ['nip' => '196501011990011001'],
            [
                'nama_guru'   => 'Drs. Kepala Sekolah',
                'nomor_telepon'=> '081200000001',
                'id_user'     => $userKepsek->id,
            ]
        );

        // ── Guru BK ───────────────────────────────────────────────────────────
        $userBk = User::firstOrCreate(
            ['username' => 'guruBK'],
            [
                'password'     => Hash::make('bk12345'),
                'nama_lengkap' => 'Siti Rahayu, S.Pd',
                'role'         => 'bk',
            ]
        );
        Guru::firstOrCreate(
            ['nip' => '198503152010012015'],
            [
                'nama_guru'             => 'Siti Rahayu, S.Pd',
                'mata_pelajaran_diampu' => 'Bimbingan Konseling',
                'nomor_telepon'         => '081200000002',
                'id_user'               => $userBk->id,
            ]
        );

        // ── Guru Matematika (juga wali kelas) ─────────────────────────────────
        $userGuru = User::firstOrCreate(
            ['username' => 'guruMTK'],
            [
                'password'     => Hash::make('guru123'),
                'nama_lengkap' => 'Budi Santoso, S.Pd',
                'role'         => 'guru',
            ]
        );
        $guru = Guru::firstOrCreate(
            ['nip' => '198801012015011010'],
            [
                'nama_guru'             => 'Budi Santoso, S.Pd',
                'mata_pelajaran_diampu' => 'Matematika',
                'nomor_telepon'         => '081200000003',
                'id_user'               => $userGuru->id,
            ]
        );

        // ── Guru Bahasa Indonesia ─────────────────────────────────────────────
        $userGuru2 = User::firstOrCreate(
            ['username' => 'guruBI'],
            [
                'password'     => Hash::make('guru123'),
                'nama_lengkap' => 'Dewi Lestari, S.Pd',
                'role'         => 'guru',
            ]
        );
        Guru::firstOrCreate(
            ['nip' => '199002202018012020'],
            [
                'nama_guru'             => 'Dewi Lestari, S.Pd',
                'mata_pelajaran_diampu' => 'Bahasa Indonesia',
                'nomor_telepon'         => '081200000004',
                'id_user'               => $userGuru2->id,
            ]
        );

        // ── Kelas ─────────────────────────────────────────────────────────────
        $kelas1 = Kelas::firstOrCreate(
            ['nama_kelas' => 'X IPA 1', 'tahun_ajaran' => '2024/2025'],
            ['id_guru_wali' => $guru->id_guru]
        );
        Kelas::firstOrCreate(
            ['nama_kelas' => 'X IPA 2', 'tahun_ajaran' => '2024/2025'],
        );
        Kelas::firstOrCreate(
            ['nama_kelas' => 'XI IPA 1', 'tahun_ajaran' => '2024/2025'],
        );
        Kelas::firstOrCreate(
            ['nama_kelas' => 'XII IPA 1', 'tahun_ajaran' => '2024/2025'],
        );

        // ── Mata Pelajaran ────────────────────────────────────────────────────
        $mapel = [
            ['MTK',  'Matematika'],
            ['BI',   'Bahasa Indonesia'],
            ['BIG',  'Bahasa Inggris'],
            ['FIS',  'Fisika'],
            ['KIM',  'Kimia'],
            ['BIO',  'Biologi'],
            ['SEJ',  'Sejarah'],
            ['GEO',  'Geografi'],
            ['PKN',  'PKN'],
            ['PJOK', 'PJOK'],
        ];
        foreach ($mapel as [$kode, $nama]) {
            MataPelajaran::firstOrCreate(['kode_mapel' => $kode], ['nama_mapel' => $nama]);
        }
    }
}
// Username	Password	Role
// admin	admin123	Admin
// guruMTK	guru123	    Guru (Wali Kelas X IPA 1)
// guruBI	guru123	    Guru
// kepsek	kepsek123	Kepala Sekolah
// guruBK	bk12345	    Guru BK
