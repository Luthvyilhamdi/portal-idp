<?php

namespace App\Http\Controllers;

use App\Models\MasterKompetensi;
use App\Models\ProgramPengembangan;
use Illuminate\Http\Request;

class MasterKompetensiController extends Controller
{
    // Halaman daftar master kompetensi dengan pagination
    public function index()
    {
        $kompetensis = MasterKompetensi::with('programPengembangan')
            ->orderBy('nama')
            ->paginate(10);

        return view('master-kompetensi.index', compact('kompetensis'));
    }

    public function create()
    {
        return view('master-kompetensi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:inti,sekunder,primer',
            'nama' => 'required|string|max:255',
            'definisi' => 'nullable|string',
            'indikator_prilaku' => 'nullable|string',
            'teknik_pengembangan' => 'nullable|string',
            'uraian_teknik' => 'nullable|string',
        ]);

        // Simpan master kompetensi (gunakan "-" jika kosong)
        $master = MasterKompetensi::create([
            'jenis' => $validated['jenis'],
            'nama' => $validated['nama'],
            'definisi' => $validated['definisi'] ?: '-',
            'indikator_prilaku' => $validated['indikator_prilaku'] ?: '-',
        ]);

        // Simpan program pengembangan (gunakan "-" jika kosong)
        ProgramPengembangan::create([
            'master_kompetensi_id' => $master->id,
            'teknik_pengembangan' => $request->teknik_pengembangan ?: '-',
            'uraian_teknik' => $request->uraian_teknik ?: '-',
        ]);

        return redirect()
            ->route('master-kompetensi.index')
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    public function show(MasterKompetensi $masterKompetensi)
    {
        $masterKompetensi->load('programPengembangan');
        return view('master-kompetensi.show', compact('masterKompetensi'));
    }

    public function edit(MasterKompetensi $masterKompetensi)
    {
        $masterKompetensi->load('programPengembangan');
        return view('master-kompetensi.edit', compact('masterKompetensi'));
    }

    public function update(Request $request, MasterKompetensi $masterKompetensi)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:inti,sekunder,primer',
            'nama' => 'required|string|max:255',
            'definisi' => 'nullable|string',
            'indikator_prilaku' => 'nullable|string',
            'teknik_pengembangan' => 'nullable|string',
            'uraian_teknik' => 'nullable|string',
        ]);

        // Update master kompetensi
        $masterKompetensi->update([
            'jenis' => $validated['jenis'],
            'nama' => $validated['nama'],
            'definisi' => $validated['definisi'] ?: '-',
            'indikator_prilaku' => $validated['indikator_prilaku'] ?: '-',
        ]);

        // Update atau buat baru program pengembangan
        $masterKompetensi->programPengembangan()->updateOrCreate(
            ['master_kompetensi_id' => $masterKompetensi->id],
            [
                'teknik_pengembangan' => $request->teknik_pengembangan ?: '-',
                'uraian_teknik' => $request->uraian_teknik ?: '-',
            ]
        );

        return redirect()
            ->route('master-kompetensi.index')
            ->with('success', 'Kompetensi berhasil diperbarui.');
    }

    public function destroy(MasterKompetensi $masterKompetensi)
    {
        // Hapus relasi program pengembangan
        $masterKompetensi->programPengembangan()->delete();
        $masterKompetensi->delete();

        return redirect()
            ->route('master-kompetensi.index')
            ->with('success', 'Kompetensi berhasil dihapus.');
    }
}
