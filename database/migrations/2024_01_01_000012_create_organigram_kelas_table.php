<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organigram_kelas', function (Blueprint $table) {
            $table->id('id_organigram');
            $table->unsignedBigInteger('id_kelas');
            $table->string('jabatan', 100);
            $table->unsignedBigInteger('id_siswa');
            $table->timestamps();

            $table->unique(['id_kelas', 'jabatan'], 'unik_jabatan');
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organigram_kelas');
    }
};
