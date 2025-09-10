@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-users me-2"></i> Data Karyawan IDP
            </h4>

            <div class="d-flex flex-wrap mt-2 mt-md-0">
                {{-- Form Pencarian --}}
                <form action="{{ route('karyawans.index') }}" method="GET" class="d-flex me-2">
                    <input type="text" name="search" 
                           class="form-control form-control-sm" 
                           placeholder="Cari nama atau NIK..." 
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary btn-sm ms-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>

                {{-- Tombol Tambah --}}
                <a href="{{ route('karyawans.create') }}" class="btn btn-success btn-sm ms-2">
                    <i class="fa-solid fa-plus me-1"></i> Tambah
                </a>
            </div>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 15%;">NIK</th>
                        <th style="width: 20%;">Nama</th>
                        <th style="width: 20%;">Jabatan</th>
                        <th style="width: 15%;">Jenis Jabatan</th>
                        <th style="width: 15%;">Job Stream</th>
                        <th style="width: 10%;">Job Grade</th>
                        <th style="width: 10%;">Person Grade</th>
                        <th style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($karyawans as $karyawan)
                        <tr>
                            <td class="text-center">{{ $loop->iteration + ($karyawans->currentPage() - 1) * $karyawans->perPage() }}</td>
                            <td>{{ $karyawan->nik }}</td>
                            <td>{{ $karyawan->nama }}</td>
                            <td>{{ $karyawan->jabatan_saat_ini }}</td>
                            <td class="text-center">{{ $karyawan->jenis_jabatan ?? '-' }}</td>
                            <td class="text-center">{{ $karyawan->job_stream ?? '-' }}</td>
                            <td class="text-center">{{ $karyawan->job_grade }}</td>
                            <td class="text-center">{{ $karyawan->person_grade }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('karyawans.show', $karyawan->id) }}" class="btn btn-info text-white">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('karyawans.edit', $karyawan->id) }}" class="btn btn-warning text-white">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $karyawan->id }}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>

                                {{-- Modal Konfirmasi Delete --}}
                                <div class="modal fade" id="deleteModal{{ $karyawan->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $karyawan->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $karyawan->id }}">Konfirmasi Hapus</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus karyawan berikut?</p>
                                                <p class="fw-bold">{{ $karyawan->nama }} ({{ $karyawan->nik }})</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('karyawans.destroy', $karyawan->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> Tidak ada data karyawan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center mt-5">
        @if ($karyawans->hasPages())
            <ul class="pagination pagination-sm mb-0">
                {{-- Tombol Previous --}}
                @if ($karyawans->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fa-solid fa-angle-left"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $karyawans->previousPageUrl() }}" rel="prev">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Nomor Halaman --}}
                @foreach ($karyawans->getUrlRange(1, $karyawans->lastPage()) as $page => $url)
                    @if ($page == $karyawans->currentPage())
                        <li class="page-item active">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Tombol Next --}}
                @if ($karyawans->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $karyawans->nextPageUrl() }}" rel="next">
                            <i class="fa-solid fa-angle-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fa-solid fa-angle-right"></i></span>
                    </li>
                @endif
            </ul>
        @endif
    </div>
</div>

{{-- Custom CSS --}}
@push('styles')
<style>
.table td, .table th {
    vertical-align: middle;
}
.btn-info, .btn-warning, .btn-danger {
    transition: all 0.3s ease;
}
.btn-info:hover { background-color: #0dcaf0; color: #fff; }
.btn-warning:hover { background-color: #ffc107; color: #212529; }
.btn-danger:hover { background-color: #dc3545; color: #fff; }

/* Modal style */
.modal-content {
    border-radius: 12px;
    padding: 0;
}
.modal-header {
    border-bottom: none;
    padding: 1rem 1.25rem;
}
.modal-body {
    padding: 1rem 1.25rem;
    color: #333;
}
.modal-footer {
    border-top: none;
    padding: 0.75rem 1.25rem;
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
}
.btn-secondary {
    background-color: #6c757d;
    border: none;
}
.btn-secondary:hover {
    background-color: #5a6268;
}
.btn-danger {
    background-color: #dc3545;
    border: none;
}
.btn-danger:hover {
    background-color: #c82333;
}

/* Custom Pagination */
.pagination .page-link {
    padding: 8px 14px;
    font-size: 14px;
    border-radius: 50% !important;
    margin: 0 4px;
    color: #0d6efd;
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}
.pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: white;
    font-weight: bold;
}
.pagination .page-link:hover {
    background-color: #e9ecef;
    color: #0a58ca;
}
.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}
</style>
@endpush
@endsection
