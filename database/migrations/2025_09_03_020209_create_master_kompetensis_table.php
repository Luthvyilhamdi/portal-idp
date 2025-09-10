<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('master_kompetensis', function (Blueprint $table) {
            $table->id();
            $table->string('jenis'); // 'inti' | 'sekunder' | 'primer'
            $table->string('nama');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_kompetensis');
    }
};
