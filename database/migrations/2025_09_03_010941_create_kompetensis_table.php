<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kompetensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->onDelete('cascade'); // relasi ke karyawan
            $table->enum('jenis', ['inti', 'primer', 'sekunder']); // jenis kompetensi
            $table->string('nama'); // contoh: "Authenticity", "Continuous Learning"
            $table->integer('standar')->default(0);
            $table->integer('pribadi')->default(0);
            $table->integer('gap')->default(0); // bisa diisi otomatis
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kompetensis');
    }
};
