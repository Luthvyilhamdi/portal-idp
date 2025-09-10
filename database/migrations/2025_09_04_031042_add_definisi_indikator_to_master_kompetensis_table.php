<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('master_kompetensis', function (Blueprint $table) {
            if (! Schema::hasColumn('master_kompetensis','definisi')) {
                $table->text('definisi')->nullable()->after('nama');
            }
            if (! Schema::hasColumn('master_kompetensis','indikator_prilaku')) {
                $table->text('indikator_prilaku')->nullable()->after('definisi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('master_kompetensis', function (Blueprint $table) {
            $table->dropColumn(['definisi','indikator_prilaku']);
        });
    }
};
