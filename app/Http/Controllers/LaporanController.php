<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\ProgramPengembanganLaporan;
use App\Models\Karyawan;
use App\Models\User;

class LaporanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil karyawan yang tidak ready
        $karyawansQuery = Karyawan::whereIn('rekomendasi', ['ready with development', 'not ready yet', 'not ready']);
        if ($user->role !== 'admin') {
            $karyawansQuery->where('nik', $user->username);
        }
        $karyawans = $karyawansQuery->get();

        // Sinkronisasi otomatis: buat laporan jika belum ada
        foreach ($karyawans as $karyawan) {
            ProgramPengembanganLaporan::firstOrCreate(
                ['karyawan_id' => $karyawan->id],
                ['proses_submit' => 0, 'progres_final' => 0]
            );
        }

        // Hapus laporan & file jika status berubah jadi "ready" atau "ready now"
        $readyKaryawans = Karyawan::whereIn('rekomendasi', ['ready', 'ready now'])->pluck('id');
        if ($readyKaryawans->isNotEmpty()) {
            $laporans = ProgramPengembanganLaporan::whereIn('karyawan_id', $readyKaryawans)->get();
            foreach ($laporans as $laporan) {
                if ($laporan->evidence && Storage::disk('public')->exists($laporan->evidence)) {
                    Storage::disk('public')->delete($laporan->evidence);
                }
                $laporan->delete();
            }
        }

        // Ambil laporan sesuai role
        $laporanQuery = ProgramPengembanganLaporan::with(['karyawan', 'checker'])
            ->whereHas('karyawan', function ($q) {
                $q->whereNotIn('rekomendasi', ['ready', 'ready now']);
            });
        if ($user->role !== 'admin') {
            $laporanQuery->whereHas('karyawan', function ($q) use ($user) {
                $q->where('nik', $user->username);
            });
        }
        $laporan = $laporanQuery->paginate(10);

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        $user = Auth::user();
        $karyawansQuery = Karyawan::whereIn('rekomendasi', ['ready with development', 'not ready yet', 'not ready']);
        if ($user->role !== 'admin') {
            $karyawansQuery->where('nik', $user->username);
        }
        $karyawans = $karyawansQuery->get();

        return view('laporan.create', compact('karyawans'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'karyawan_id' => 'required|exists:karyawans,id',
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];

        if ($user->role === 'admin') {
            $rules['checker_id'] = 'nullable|exists:users,id';
            $rules['validasi'] = 'nullable|in:approve,revisi,reject';
            $rules['keterangan_validasi'] = 'nullable|string';
        }

        $request->validate($rules);

        $data = [
            'karyawan_id' => $request->karyawan_id,
        ];

        // Upload evidence
        if ($request->hasFile('evidence')) {
            $data['evidence'] = $request->file('evidence')->store('evidence', 'public');
            $data['proses_submit'] = 100;
        } else {
            $data['proses_submit'] = 0;
        }

        if ($user->role === 'admin') {
            $data['checker_id'] = $request->checker_id;
            $data['validasi'] = $request->validasi;
            $data['keterangan_validasi'] = $request->keterangan_validasi;

            $data['progres_final'] = match ($request->validasi) {
                'approve' => 100,
                'revisi' => 50,
                'reject' => 0,
                default => 0
            };
        } else {
            $data['checker_id'] = null;
            $data['validasi'] = null;
            $data['keterangan_validasi'] = null;
            $data['progres_final'] = 0;
        }

        ProgramPengembanganLaporan::create($data);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $laporan = ProgramPengembanganLaporan::with(['karyawan', 'checker'])->findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $laporan->karyawan->nik !== $user->username) {
            return redirect()->route('laporan.index')->with('error', 'Anda tidak memiliki akses ke laporan ini');
        }

        return view('laporan.edit', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = ProgramPengembanganLaporan::findOrFail($id);
        $user = Auth::user();

        $rules = [
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];

        if ($user->role === 'admin') {
            $rules['checker_id'] = 'nullable|exists:users,id';
            $rules['validasi'] = 'nullable|in:approve,revisi,reject';
            $rules['keterangan_validasi'] = 'nullable|string';
        }

        $request->validate($rules);

        // Hapus & replace evidence lama
        if ($request->hasFile('evidence')) {
            if ($laporan->evidence && Storage::disk('public')->exists($laporan->evidence)) {
                Storage::disk('public')->delete($laporan->evidence);
            }
            $laporan->evidence = $request->file('evidence')->store('evidence', 'public');
            $laporan->proses_submit = 100;
        }

        if ($user->role === 'admin') {
            $laporan->checker_id = $request->checker_id;
            $laporan->validasi = $request->validasi;
            $laporan->keterangan_validasi = $request->keterangan_validasi;

            $laporan->progres_final = match ($request->validasi) {
                'approve' => 100,
                'revisi' => 50,
                'reject' => 0,
                default => $laporan->progres_final
            };
        }

        $laporan->save();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui');
    }
}
