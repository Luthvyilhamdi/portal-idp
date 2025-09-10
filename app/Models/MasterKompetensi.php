<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProgramPengembangan;

class MasterKompetensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis',
        'nama',
        'definisi',
        'indikator_prilaku'
    ];

    // Setiap kompetensi hanya punya 1 teknik pengembangan
    public function programPengembangan()
    {
        return $this->hasOne(ProgramPengembangan::class, 'master_kompetensi_id');
    }

    public function scopeFilterPeriode($query, $bulan, $tahun)
    {
        return $query->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan);
    }

}
