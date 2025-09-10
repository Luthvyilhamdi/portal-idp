@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm p-4 border-0">
        <h2 class="mb-4 text-primary fw-bold">Detail Kompetensi</h2>

        <div class="mb-3 text-box">
            <h4 class="fw-semibold">{{ $masterKompetensi->nama }}</h4>
            <p><strong>Jenis:</strong> {{ ucfirst($masterKompetensi->jenis) }}</p>
        </div>

        <div class="mb-3 text-box">
            <strong>Definisi:</strong>
            <div class="text-wrap">{!! nl2br(e($masterKompetensi->definisi)) !!}</div>
        </div>

        <div class="mb-3 text-box">
            <strong>Indikator Perilaku Utama:</strong>
            <div class="text-wrap">{!! nl2br(e($masterKompetensi->indikator_prilaku)) !!}</div>
        </div>

        <div class="mb-3 text-box">
            <strong>Teknik Pengembangan:</strong>
            <div class="text-wrap">{!! nl2br(e($masterKompetensi->programPengembangan->teknik_pengembangan ?? '-')) !!}</div>
        </div>

        <div class="mb-3 text-box">
            <strong>Uraian Teknik:</strong>
            <div class="text-wrap">{!! nl2br(e($masterKompetensi->programPengembangan->uraian_teknik ?? '-')) !!}</div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('master-kompetensi.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            <a href="{{ route('master-kompetensi.edit', $masterKompetensi->id) }}" class="btn btn-warning btn-sm">Edit</a>
        </div>
    </div>
</div>

{{-- CSS Khusus --}}
<style>
.card {
    border-radius: 12px;
    background-color: #ffffff;
    padding: 2rem;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.card h2 {
    font-weight: 700;
    color: #0d6efd;
}

.text-wrap {
    white-space: pre-wrap; /* mempertahankan enter dari database */
    word-break: break-word; /* pecah kata panjang */
    padding: 0.5rem 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e2e3e5;
    margin-top: 0.25rem;
    color: #495057;
}

.text-box strong {
    font-size: 1rem;
    color: #343a40;
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
}
.btn-secondary:hover {
    background-color: #5a6268;
}

.btn-warning {
    background-color: #ffc107;
    border: none;
    color: #212529;
}
.btn-warning:hover {
    background-color: #e0a800;
}
</style>
@endsection
