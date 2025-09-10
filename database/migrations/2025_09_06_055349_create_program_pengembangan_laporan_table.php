<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgramPengembanganLaporanTable extends Migration
{
    public function up()
    {
        Schema::create('program_pengembangan_laporan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('karyawan_id');   // relasi ke karyawan
            $table->string('evidence')->nullable();      // upload file
            $table->unsignedBigInteger('checker_id')->nullable();  // user yang validasi
            $table->enum('validasi', ['approve','revisi','reject'])->nullable();
            $table->text('keterangan_validasi')->nullable();
            $table->integer('proses_submit')->default(0);   // persentase
            $table->string('progres_final')->nullable();
            $table->timestamps();

            // foreign key
            $table->foreign('karyawan_id')->references('id')->on('karyawans')->onDelete('cascade');
            $table->foreign('checker_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('program_pengembangan_laporan');
    }
}
