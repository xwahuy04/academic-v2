<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->string('nama_kelas', 50);
            $table->unsignedBigInteger('id_guru_wali')->nullable();
            $table->string('tahun_ajaran', 20);
            $table->unique(['nama_kelas', 'tahun_ajaran']);
            $table->timestamps();

            $table->foreign('id_guru_wali')->references('id_guru')->on('guru')->onDelete('set null')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
