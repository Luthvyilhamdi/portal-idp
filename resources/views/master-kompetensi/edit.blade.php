@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm p-4">
        <h2 class="mb-4 text-primary">Edit Kompetensi</h2>

        <form action="{{ route('master-kompetensi.update', $masterKompetensi->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Jenis Kompetensi --}}
            <div class="mb-3">
                <label class="form-label">Jenis Kompetensi</label>
                <select name="jenis" class="form-select">
                    <option value="inti" {{ old('jenis', $masterKompetensi->jenis) == 'inti' ? 'selected' : '' }}>Inti</option>
                    <option value="sekunder" {{ old('jenis', $masterKompetensi->jenis) == 'sekunder' ? 'selected' : '' }}>Sekunder</option>
                    <option value="primer" {{ old('jenis', $masterKompetensi->jenis) == 'primer' ? 'selected' : '' }}>Primer</option>
                </select>
            </div>

            {{-- Nama Kompetensi --}}
            <div class="mb-3">
                <label class="form-label">Nama Kompetensi</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $masterKompetensi->nama) }}">
            </div>

            {{-- Definisi --}}
            <div class="mb-3">
                <label class="form-label">Definisi</label>
                <textarea name="definisi" class="form-control text-wrap" rows="4">{{ old('definisi', $masterKompetensi->definisi) }}</textarea>
            </div>

            {{-- Indikator Perilaku Utama --}}
            <div class="mb-3">
                <label class="form-label">Indikator Perilaku Utama</label>
                <textarea name="indikator_prilaku" class="form-control text-wrap" rows="4">{{ old('indikator_prilaku', $masterKompetensi->indikator_prilaku) }}</textarea>
            </div>

            {{-- Teknik Pengembangan --}}
            <div class="mb-3">
                <label class="form-label">Teknik Pengembangan</label>
                <textarea name="teknik_pengembangan" class="form-control text-wrap" rows="6" wrap="soft">{{ old('teknik_pengembangan', $masterKompetensi->programPengembangan->teknik_pengembangan ?? '') }}</textarea>
            </div>

            {{-- Uraian Teknik --}}
            <div class="mb-3">
                <label class="form-label">Uraian Teknik</label>
                <textarea name="uraian_teknik" class="form-control text-wrap" rows="8" wrap="soft">{{ old('uraian_teknik', $masterKompetensi->programPengembangan->uraian_teknik ?? '') }}</textarea>
            </div>

            {{-- Tombol --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('master-kompetensi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

{{-- CSS Khusus --}}
<style>
.card {
    border-radius: 12px;
    background-color: #ffffff;
    padding: 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card h2 {
    font-weight: 600;
}

.form-label {
    font-weight: 500;
    color: #333333;
}

.text-wrap {
    white-space: pre-wrap;  /* mempertahankan enter / line break */
    word-wrap: break-word;   /* pecah teks panjang ke baris baru */
}

.btn-success {
    background: linear-gradient(90deg, #28a745, #218838);
    border: none;
    transition: all 0.3s ease;
}
.btn-success:hover {
    background: linear-gradient(90deg, #218838, #1e7e34);
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
}
.btn-secondary:hover {
    background-color: #5a6268;
}
</style>
@endsection
