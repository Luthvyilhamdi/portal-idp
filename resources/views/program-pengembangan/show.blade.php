@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fa-solid fa-user-tie me-2 text-primary"></i> 
                Program Pengembangan - <span class="text-capitalize">{{ $karyawan->nama }}</span>
            </h2>
            <p class="text-muted mb-0">Detail kompetensi & rekomendasi pengembangan karyawan</p>
        </div>
        <div>
            <a href="{{ route('program-pengembangan.index') }}" 
               class="btn btn-outline-primary px-4 rounded-pill shadow-sm">
                <i class="fa-solid fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Tabel Kompetensi -->
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="mb-4 fw-bold text-primary">
                <i class="fa-solid fa-list-check me-2"></i> Kompetensi dengan GAP
            </h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle custom-table">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis</th>
                            <th>Nama Kompetensi</th>
                            <th>Definisi</th>
                            <th>Indikator Perilaku Utama</th>
                            <th>Teknik Pengembangan</th>
                            <th>Uraian Teknik Pengembangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kompetensis as $kompetensi)
                            <tr>
                                <td class="fw-semibold">{{ ucfirst($kompetensi->jenis) }}</td>
                                <td>{{ $kompetensi->nama }}</td>

                                <!-- Definisi & Indikator -->
                                <td class="text-wrap prewrap">{{ $kompetensi->definisi ?? '-' }}</td>
                                <td class="text-wrap prewrap">{{ $kompetensi->indikator_prilaku ?? '-' }}</td>

                                <!-- Teknik Pengembangan & Uraian Teknik tanpa bullet -->
                                <td class="text-wrap prewrap">
                                    {{ $kompetensi->teknik_pengembangan ?? '-' }}
                                </td>
                                <td class="text-wrap prewrap">
                                    {{ $kompetensi->uraian_teknik ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-circle-info me-2"></i>
                                    Tidak ada GAP pada kompetensi karyawan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- CSS Khusus --}}
<style>
.custom-table th, .custom-table td {
    vertical-align: top;
    padding: 0.75rem;
    border: 1px solid #dee2e6;
    text-align: left;
}

.custom-table td.text-wrap.prewrap {
    white-space: pre-wrap;   /* pertahankan line break / enter */
    word-break: break-word;   /* pecah kata panjang */
    overflow-wrap: break-word;
    line-height: 1.5;
}

.custom-table thead {
    background-color: #f8f9fa;
    font-weight: 600;
}

.table-responsive { overflow-x: auto; }
</style>
@endsection
