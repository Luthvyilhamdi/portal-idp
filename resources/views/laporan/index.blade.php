@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text mb-4">
        <i class="fa-solid fa-graduation-cap me-2"></i> Form Evidence
    </h3>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tombol Tambah Evidence --}}
    @if(auth()->user()->role !== 'admin')
        <div class="mb-3 text-end">
            <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm">
                <i class="fa fa-plus me-1"></i> Tambah Evidence
            </a>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>NIK</th>
                        <th>Rekomendasi</th>
                        <th>Evidence</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Checker</th>
                            <th>Validasi</th>
                            <th>Keterangan Validasi</th>
                            <th>Progres Final</th>
                            <th>Aksi</th>
                        @else
                            <th>Proses Submit (%)</th>
                            <th>Status Validasi</th>
                            <th>Keterangan Validasi (Dari Admin)</th>
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $index => $item)
                        <tr>
                            <td>{{ $laporan->firstItem() + $index }}</td>
                            <td>{{ $item->karyawan->nama ?? '-' }}</td>
                            <td>{{ $item->karyawan->nik ?? '-' }}</td>
                            <td>
                                @php $rek = strtolower(trim($item->karyawan->rekomendasi ?? '')); @endphp
                                @if($rek === 'ready with development')
                                    <span class="badge bg-warning text-dark">{{ $item->karyawan->rekomendasi }}</span>
                                @elseif($rek === 'not ready' || $rek === 'not ready yet')
                                    <span class="badge bg-danger">{{ $item->karyawan->rekomendasi }}</span>
                                @elseif($rek === 'ready now')
                                    <span class="badge bg-success">{{ $item->karyawan->rekomendasi }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->karyawan->rekomendasi ?? '-' }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->evidence)
                                    <a href="{{ asset('storage/'.$item->evidence) }}" target="_blank" class="btn btn-sm btn-success">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </td>

                            {{-- Kolom Admin / User --}}
                            @if(auth()->user()->role === 'admin')
                                <td>{{ $item->checker->name ?? '-' }}</td>
                                <td>
                                    @if($item->validasi === 'approve')
                                        <span class="badge bg-success">Approve</span>
                                    @elseif($item->validasi === 'revisi')
                                        <span class="badge bg-warning text-dark">Revisi</span>
                                    @elseif($item->validasi === 'reject')
                                        <span class="badge bg-danger">Reject</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $item->keterangan_validasi ?? '-' }}</td>
                                <td>{{ $item->progres_final }}%</td>
                                <td>
                                    <a href="{{ route('laporan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i> Check
                                    </a>
                                </td>
                            @else
                                <td>{{ $item->proses_submit }}%</td>
                                <td>
                                    @if($item->validasi === 'approve')
                                        <span class="badge bg-success">Approve</span>
                                    @elseif($item->validasi === 'revisi')
                                        <span class="badge bg-warning text-dark">Revisi</span>
                                    @elseif($item->validasi === 'reject')
                                        <span class="badge bg-danger">Reject</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $item->keterangan_validasi ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('laporan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fa fa-edit"></i> Upload
                                    </a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Belum ada laporan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination Custom --}}
            <div class="d-flex justify-content-center mt-5">
                @if ($laporan->hasPages())
                    <ul class="pagination pagination-sm mb-0">
                        {{-- Tombol Previous --}}
                        @if ($laporan->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link"><i class="fa-solid fa-angle-left"></i></span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $laporan->previousPageUrl() }}" rel="prev">
                                    <i class="fa-solid fa-angle-left"></i>
                                </a>
                            </li>
                        @endif

                        {{-- Nomor Halaman --}}
                        @foreach ($laporan->getUrlRange(1, $laporan->lastPage()) as $page => $url)
                            @if ($page == $laporan->currentPage())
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
                        @if ($laporan->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $laporan->nextPageUrl() }}" rel="next">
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

{{-- Tambahan style pagination --}}
<style>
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
@endsection
