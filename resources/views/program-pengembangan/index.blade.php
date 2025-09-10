@extends('layouts.app')

@section('content')
<div class="container pt-4">
    <!-- Header: Judul + Pencarian + Export -->
    <div class="row mb-3 align-items-center">
        <div class="col-md-6 d-flex align-items-center gap-2">
            <h3 class="mb-0">
                <i class="fa-solid fa-file-alt me-2"></i> Hasil Assessment
            </h3>
            <!-- Tombol Export Excel -->
            <a href="{{ route('program-pengembangan.export') }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-file-excel me-1"></i> Export Excel
            </a>
        </div>
        <div class="col-md-6">
            <form action="{{ route('program-pengembangan.index') }}" method="GET">
                <div class="input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Cari nama, NIK, jabatan..." 
                        value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card tabel -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            
            <!-- Table tanpa scrollable -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Jenis Jabatan</th>
                            <th>Job Stream</th>
                            <th>Job Grade</th>
                            <th>Person Grade</th>
                            <th>Rekomendasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($karyawans as $karyawan)
                            @php $rekom = strtolower(trim($karyawan->rekomendasi)); @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($karyawans->currentPage() - 1) * $karyawans->perPage() }}</td>
                                <td>{{ $karyawan->nik }}</td>
                                <td>{{ $karyawan->nama }}</td>
                                <td>{{ $karyawan->jabatan_saat_ini }}</td>
                                <td>{{ $karyawan->jenis_jabatan ?? '-' }}</td>
                                <td>{{ $karyawan->job_stream }}</td>
                                <td>{{ $karyawan->job_grade }}</td>
                                <td>{{ $karyawan->person_grade }}</td>
                                <td>
                                    @if($rekom === 'ready with development')
                                        <span class="badge bg-warning text-dark">
                                            <i class="fa-solid fa-hourglass-half me-1"></i>
                                            Ready With Development
                                        </span>
                                    @elseif($rekom === 'not ready yet')
                                        <span class="badge bg-danger">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>
                                            Not Ready Yet
                                        </span>
                                    @elseif($rekom === 'ready now')
                                        <span class="badge bg-success">
                                            <i class="fa-solid fa-check-circle me-1"></i>
                                            Ready Now
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($karyawan->rekomendasi) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('program-pengembangan.show', $karyawan->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-3">
                                    Tidak ada karyawan yang memerlukan program pengembangan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Custom --}}
            <div class="d-flex justify-content-center mt-4 mb-3">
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
    </div>
</div>
@endsection

@push('styles')
<style>
/* Pagination custom bulat */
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

/* Hover tabel */
.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
}

/* Badge */
.badge {
    font-size: 0.8rem;
}
</style>
@endpush
