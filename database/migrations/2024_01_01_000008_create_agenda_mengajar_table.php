<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda_mengajar', function (Blueprint $table) {
            $table->id('id_agenda');
            $table->unsignedBigInteger('id_guru');
            $table->date('tanggal_agenda');
            $table->string('jam_ke', 20);
            $table->string('kelas', 50);
            $table->string('mata_pelajaran', 100);
            $table->text('pokok_bahasan');
            $table->string('jenis_pertemuan', 20);
            $table->string('absensi_ringkas', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_mengajar');
    }
};
