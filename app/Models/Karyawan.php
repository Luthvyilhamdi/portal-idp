<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kompetensi;
use Carbon\Carbon;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nik',
        'nama',
        'jabatan_saat_ini',
        'direktorat',
        'kompartemen',
        'departemen',
        'job_grade',
        'person_grade',
        'presentase_inti',
        'presentase_primer',
        'presentase_sekunder',
        'rekomendasi',
        'job_stream',
        'jenis_jabatan',
        'tanggal_mulai',   // ⬅️ kita tambahin biar bisa mass-assign
    ];

    // Relasi: satu karyawan punya banyak kompetensi
    public function kompetensis()
    {
        return $this->hasMany(Kompetensi::class);
    }

    // Getter: hitung tanggal expired (2 tahun dari tanggal_mulai)
    public function getTanggalExpiredAttribute()
    {
        return $this->tanggal_mulai
            ? Carbon::parse($this->tanggal_mulai)->addYears(2)->format('Y-m-d')
            : null;
    }

    // Getter: status expired true/false
    public function getIsExpiredAttribute()
    {
        return $this->tanggal_mulai
            ? Carbon::parse($this->tanggal_mulai)->addYears(2)->isPast()
            : false;
    }

    public function scopeFilterPeriode($query, $bulan, $tahun)
    {
        return $query->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan);
    }
}
