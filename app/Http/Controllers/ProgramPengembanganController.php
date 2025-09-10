<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Exports\ProgramPengembanganExport;
use Maatwebsite\Excel\Facades\Excel;

class ProgramPengembanganController extends Controller
{
    /**
     * Halaman utama: daftar karyawan yang butuh program pengembangan
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Base query: hanya ambil yang butuh pengembangan
        $query = Karyawan::whereIn('rekomendasi', ['ready with development', 'not ready yet']);

        // Jika user bukan admin → filter data berdasarkan NIK
        if ($user->role !== 'admin') {
            $query->where('nik', $user->username ?? 0);
        }

        // Fitur search (nama, nik, jabatan)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('jabatan_saat_ini', 'like', "%{$search}%");
            });
        }

        // Pagination biar tidak berat
        $karyawans = $query->orderBy('nama')->paginate(10);

        return view('program-pengembangan.index', compact('karyawans'));
    }

    /**
     * Halaman detail: tampilkan kompetensi dengan GAP + teknik pengembangan
     */
    public function show($id)
    {
        $user = Auth::user();
        $karyawan = Karyawan::findOrFail($id);

        // Jika user bukan admin → hanya boleh lihat datanya sendiri
        if ($user->role !== 'admin' && $karyawan->nik != $user->username) {
            abort(403, 'Anda tidak punya akses ke data ini.');
        }

        // Ambil kompetensi + join dengan master + program pengembangan
        $kompetensis = $karyawan->kompetensis()
            ->whereColumn('standar', '!=', 'pribadi')
            ->leftJoin('master_kompetensis as mk', function ($join) {
                $join->on(DB::raw('LOWER(mk.nama)'), '=', DB::raw('LOWER(kompetensis.nama)'));
            })
            ->leftJoin('program_pengembangans as pp', 'pp.master_kompetensi_id', '=', 'mk.id')
            ->select(
                'kompetensis.jenis',
                'kompetensis.nama',
                'kompetensis.standar',
                'kompetensis.pribadi',
                DB::raw('MAX(mk.definisi) as definisi'),
                DB::raw('MAX(mk.indikator_prilaku) as indikator_prilaku'),
                DB::raw('GROUP_CONCAT(DISTINCT pp.teknik_pengembangan SEPARATOR "; ") as teknik_pengembangan'),
                DB::raw('GROUP_CONCAT(DISTINCT pp.uraian_teknik SEPARATOR "; ") as uraian_teknik')
            )
            ->groupBy('kompetensis.jenis', 'kompetensis.nama', 'kompetensis.standar', 'kompetensis.pribadi')
            ->get();

        return view('program-pengembangan.show', compact('karyawan', 'kompetensis'));
    }

    /**
     * Export data program pengembangan ke Excel
     */
    public function export()
    {
        return Excel::download(new ProgramPengembanganExport, 'program_pengembangan.xlsx');
    }
}
