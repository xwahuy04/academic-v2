<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_wali_kelas', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_guru_wali');
            $table->date('tanggal_catatan');
            $table->enum('jenis_catatan', ['Positif', 'Negatif', 'Umum']);
            $table->text('isi_catatan');
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
            $table->foreign('id_guru_wali')->references('id_guru')->on('guru')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_wali_kelas');
    }
};
