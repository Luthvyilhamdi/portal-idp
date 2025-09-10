<?php

namespace App\Exports;

use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProgramPengembanganExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $data = Karyawan::whereIn(DB::raw('LOWER(rekomendasi)'), ['ready with development', 'not ready yet'])
            ->select(
                'nik',
                'nama',
                'jabatan_saat_ini',
                'jenis_jabatan',
                'job_stream',
                'job_grade',
                'person_grade',
                'rekomendasi'
            )
            ->get();

        // Kalau tidak ada data, kembalikan collection kosong
        return $data->isNotEmpty() ? $data : collect([]);
    }

    public function headings(): array
    {
        return [
            'NIK',
            'Nama',
            'Jabatan',
            'Jenis Jabatan',
            'Job Stream',
            'Job Grade',
            'Person Grade',
            'Rekomendasi',
        ];
    }
}
