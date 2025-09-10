<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Kompetensi;
use App\Models\MasterKompetensi;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $karyawans = $query->paginate(10);

        return view('karyawans.index', compact('karyawans'));
    }

    public function create()
    {
        $inti = MasterKompetensi::where('jenis', 'inti')->get();
        $sekunder = MasterKompetensi::where('jenis', 'sekunder')->get();
        $primer = MasterKompetensi::where('jenis', 'primer')->get();

        $jobStreams = [
            'Business Development', 'Business Enabler', 'Compliance',
            'Corporate Service', 'Finance & Invesment', 'Marketing Management',
            'Operasi', 'Operations'
        ];

        return view('karyawans.create', compact('inti', 'sekunder', 'primer', 'jobStreams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|numeric|unique:karyawans,nik',
            'nama' => 'required|string|max:255',
            'jabatan_saat_ini' => 'required|string|max:255',
            'jenis_jabatan' => 'required|in:Struktural,Fungsional',
            'direktorat' => 'nullable|string',
            'kompartemen' => 'nullable|string',
            'departemen' => 'nullable|string',
            'job_grade' => 'nullable|string',
            'person_grade' => 'nullable|string',
            'presentase_inti' => 'nullable|integer|min:0|max:100',
            'presentase_primer' => 'nullable|integer|min:0|max:100',
            'presentase_sekunder' => 'nullable|integer|min:0|max:100',
            'rekomendasi' => 'nullable|in:READY,READY WITH DEVELOPMENT,NOT READY YET',
            'job_stream' => 'required|string',
            'tanggal_mulai' => 'nullable|date', // ✅ validasi tanggal mulai
            'kompetensi' => 'nullable|array',
            'kompetensi.*.*.nama' => 'nullable|string',
            'kompetensi.*.*.standar' => 'nullable|numeric',
            'kompetensi.*.*.pribadi' => 'nullable|numeric',
        ]);

        $karyawan = Karyawan::create($request->only([
            'nik', 'nama', 'jabatan_saat_ini', 'jenis_jabatan', 'direktorat',
            'kompartemen', 'departemen', 'job_grade', 'person_grade',
            'presentase_inti', 'presentase_primer', 'presentase_sekunder',
            'rekomendasi', 'job_stream', 'tanggal_mulai' // ✅ simpan tanggal mulai
        ]));

        if (!$request->filled('rekomendasi')) {
            $this->setAutoRekomendasi($karyawan);
        }

        if ($request->filled('kompetensi')) {
            foreach ($request->kompetensi as $jenis => $items) {
                foreach ($items as $item) {
                    if (!empty($item['nama'])) {
                        $standar = (int)($item['standar'] ?? 0);
                        $pribadi = (int)($item['pribadi'] ?? 0);

                        Kompetensi::create([
                            'karyawan_id' => $karyawan->id,
                            'jenis' => $jenis,
                            'nama' => $item['nama'],
                            'standar' => $standar,
                            'pribadi' => $pribadi,
                            'gap' => $standar - $pribadi,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('karyawans.index')->with('success', 'Karyawan & kompetensi berhasil ditambahkan');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load('kompetensis');
        return view('karyawans.show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        $inti = MasterKompetensi::where('jenis', 'inti')->get();
        $sekunder = MasterKompetensi::where('jenis', 'sekunder')->get();
        $primer = MasterKompetensi::where('jenis', 'primer')->get();

        $karyawan->load('kompetensis');

        $jobStreams = [
            'Business Development', 'Business Enabler', 'Compliance',
            'Corporate Service', 'Finance & Invesment', 'Marketing Management',
            'Operasi', 'Operations'
        ];

        return view('karyawans.edit', compact('karyawan', 'inti', 'sekunder', 'primer', 'jobStreams'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $validated = $request->validate([
            'nik' => 'required|numeric|unique:karyawans,nik,' . $karyawan->id,
            'nama' => 'required|string|max:255',
            'jabatan_saat_ini' => 'required|string|max:255',
            'jenis_jabatan' => 'required|in:Struktural,Fungsional',
            'direktorat' => 'nullable|string',
            'kompartemen' => 'nullable|string',
            'departemen' => 'nullable|string',
            'job_grade' => 'nullable|string',
            'person_grade' => 'nullable|string',
            'presentase_inti' => 'nullable|integer|min:0|max:100',
            'presentase_primer' => 'nullable|integer|min:0|max:100',
            'presentase_sekunder' => 'nullable|integer|min:0|max:100',
            'rekomendasi' => 'nullable|in:READY,READY WITH DEVELOPMENT,NOT READY YET',
            'job_stream' => 'required|string',
            'tanggal_mulai' => 'nullable|date', // ✅ validasi tanggal mulai
            'kompetensi' => 'nullable|array',
            'kompetensi.*.*.nama' => 'nullable|string',
            'kompetensi.*.*.standar' => 'nullable|numeric',
            'kompetensi.*.*.pribadi' => 'nullable|numeric',
        ]);

        $karyawan->update($request->only([
            'nik', 'nama', 'jabatan_saat_ini', 'jenis_jabatan', 'direktorat',
            'kompartemen', 'departemen', 'job_grade', 'person_grade',
            'presentase_inti', 'presentase_primer', 'presentase_sekunder',
            'rekomendasi', 'job_stream', 'tanggal_mulai' // ✅ update tanggal mulai
        ]));

        if (!$request->filled('rekomendasi')) {
            $this->setAutoRekomendasi($karyawan);
        }

        $karyawan->kompetensis()->delete();

        if ($request->filled('kompetensi')) {
            foreach ($request->kompetensi as $jenis => $items) {
                foreach ($items as $item) {
                    if (!empty($item['nama'])) {
                        $standar = (int)($item['standar'] ?? 0);
                        $pribadi = (int)($item['pribadi'] ?? 0);

                        Kompetensi::create([
                            'karyawan_id' => $karyawan->id,
                            'jenis' => $jenis,
                            'nama' => $item['nama'],
                            'standar' => $standar,
                            'pribadi' => $pribadi,
                            'gap' => $standar - $pribadi,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil diperbarui');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawans.index')->with('success', 'Data karyawan berhasil dihapus');
    }

    private function setAutoRekomendasi(Karyawan $karyawan)
    {
        $pi = (int)($karyawan->presentase_inti ?? 0);
        $pp = (int)($karyawan->presentase_primer ?? 0);
        $ps = (int)($karyawan->presentase_sekunder ?? 0);
        $avg = ($pi + $pp + $ps) / 3;

        if ($pi >= 75 && $pp >= 75 && $ps >= 75) {
            $rekom = 'READY';
        } elseif ($avg >= 50) {
            $rekom = 'READY WITH DEVELOPMENT';
        } else {
            $rekom = 'NOT READY YET';
        }

        $karyawan->update(['rekomendasi' => $rekom]);
    }
}
