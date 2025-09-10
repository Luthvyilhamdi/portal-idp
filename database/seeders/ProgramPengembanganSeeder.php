<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterKompetensi;
use App\Models\ProgramPengembangan;

class ProgramPengembanganSeeder extends Seeder
{
    public function run()
    {
        $mk = MasterKompetensi::whereRaw('LOWER(nama) = ?', ['continuous learning'])->first();
        if ($mk) {
            ProgramPengembangan::updateOrCreate(
                ['master_kompetensi_id' => $mk->id, 'teknik_pengembangan' => 'Pembelajaran / Training'],
                ['uraian_teknik' => 'Mengikuti Training melalui LXP sesuai jabatan selama 30 jam']
            );
            ProgramPengembangan::updateOrCreate(
                ['master_kompetensi_id' => $mk->id, 'teknik_pengembangan' => 'Knowledge Management'],
                ['uraian_teknik' => 'Mengisi sharing session; membuat modul pembelajaran']
            );
        }

        // tambahkan untuk kompetensi lain sesuai kebutuhan...
    }
}
