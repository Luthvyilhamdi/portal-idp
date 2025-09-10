<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('program_pengembangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_kompetensi_id')
                  ->constrained('master_kompetensis')
                  ->onDelete('cascade');
            $table->string('teknik_pengembangan');
            $table->text('uraian_teknik')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_pengembangans');
    }
};
