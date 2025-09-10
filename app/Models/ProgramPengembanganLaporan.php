<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramPengembanganLaporan extends Model
{
    use HasFactory;

    // Nama tabel sesuai migration
    protected $table = 'program_pengembangan_laporan';

    // Kolom yang bisa diisi mass assignment
    protected $fillable = [
        'karyawan_id',
        'rekomendasi',
        'evidence',
        'checker_id',
        'validasi',
        'keterangan_validasi',
        'proses_submit',
        'progres_final'
    ];

    /**
     * Relasi ke karyawan
     */
    public function karyawan() {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }

    /**
     * Relasi ke checker (user)
     */
    public function checker() {
        return $this->belongsTo(User::class, 'checker_id');
    }

    public function scopeFilterPeriode($query, $bulan, $tahun)
    {
        return $query->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan);
    }

}
