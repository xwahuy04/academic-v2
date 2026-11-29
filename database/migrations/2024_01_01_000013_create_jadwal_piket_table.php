<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_piket', function (Blueprint $table) {
            $table->id('id_piket');
            $table->unsignedBigInteger('id_kelas');
            $table->string('hari', 20);
            $table->text('id_siswa_list');
            $table->timestamps();

            $table->unique(['id_kelas', 'hari'], 'unik_hari');
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_piket');
    }
};
