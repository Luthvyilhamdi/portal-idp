<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MasterKompetensi;

class Kompetensi extends Model
{
    use HasFactory;

    protected $table = 'kompetensis'; // pastikan nama tabel sesuai
    protected $fillable = [
        'karyawan_id','jenis','nama','standar','pribadi' // dan kolom lain jika ada
    ];

    public function karyawan()
    {
        return $this->belongsTo(\App\Models\Karyawan::class, 'karyawan_id');
    }

    // Gap: pribadi - standar (bisa negatif)
    public function getGapAttribute()
    {
        return (int)$this->pribadi - (int)$this->standar;
    }

    // Ambil master kompetensi berdasarkan nama (case-insensitive)
    public function masterKompetensiByName()
    {
        return MasterKompetensi::whereRaw('LOWER(nama) = ?', [strtolower($this->nama)])
            ->with('programPengembangans')
            ->first();
    }
}
