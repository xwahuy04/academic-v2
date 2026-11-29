<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id('id_penilaian');
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_mapel');
            $table->unsignedBigInteger('id_guru');
            $table->enum('jenis_nilai', ['Tugas', 'UTS', 'UAS', 'Lainnya']);
            $table->string('deskripsi', 100)->default('Utama');
            $table->decimal('nilai', 5, 2);
            $table->date('tanggal_penilaian');
            $table->timestamps();

            $table->unique(['id_siswa', 'id_mapel', 'jenis_nilai', 'deskripsi'], 'unik_nilai_baru');
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
            $table->foreign('id_mapel')->references('id_mapel')->on('mata_pelajaran')->onDelete('cascade');
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
