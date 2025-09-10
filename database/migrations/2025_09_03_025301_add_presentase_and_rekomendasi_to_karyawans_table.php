<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->integer('presentase_inti')->nullable()->after('person_grade');
            $table->integer('presentase_primer')->nullable()->after('presentase_inti');
            $table->integer('presentase_sekunder')->nullable()->after('presentase_primer');
            $table->enum('rekomendasi', ['READY', 'READY WITH DEVELOPMENT', 'NOT READY YET'])->nullable()->after('presentase_sekunder');
        });
    }

    public function down(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropColumn(['presentase_inti','presentase_primer','presentase_sekunder','rekomendasi']);
        });
    }
};
