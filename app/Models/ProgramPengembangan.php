<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramPengembangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_kompetensi_id',
        'teknik_pengembangan',
        'uraian_teknik',
    ];

    public function masterKompetensi()
    {
        return $this->belongsTo(MasterKompetensi::class, 'master_kompetensi_id');
    }
}
