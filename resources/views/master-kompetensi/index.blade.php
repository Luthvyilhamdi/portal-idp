@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Master Kamus Kompetensi</h2>
        <a href="{{ route('master-kompetensi.create') }}" class="btn btn-success btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Tambah Kompetensi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle custom-table">
            <thead class="table-light">
                <tr>
                    <th style="width: 8%">Jenis</th>
                    <th style="width: 15%">Nama</th>
                    <th style="width: 30%">Definisi</th>
                    <th style="width: 30%">Indikator Perilaku Utama</th>
                    <th style="width: 17%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kompetensis as $k)
                <tr>
                    <td>{{ ucfirst($k->jenis) }}</td>
                    <td>{{ $k->nama }}</td>
                    <td class="text-wrap prewrap">{!! nl2br(e($k->definisi)) !!}</td>
                    <td class="text-wrap prewrap">{!! nl2br(e($k->indikator_prilaku)) !!}</td>
                    <td>
                        <a href="{{ route('master-kompetensi.show',$k->id) }}" class="btn btn-info btn-sm mb-1">Detail</a>
                        <a href="{{ route('master-kompetensi.edit',$k->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>
                        <form action="{{ route('master-kompetensi.destroy',$k->id) }}" method="POST" style="display:inline;" class="delete-form">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn btn-danger btn-sm btn-delete mb-1" data-name="{{ $k->nama }}">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-3">Tidak ada data kompetensi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Custom --}}
    <div class="d-flex justify-content-center mt-5">
        @if ($kompetensis->hasPages())
            <ul class="pagination pagination-sm mb-0">
                {{-- Tombol Previous --}}
                @if ($kompetensis->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fa-solid fa-angle-left"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $kompetensis->previousPageUrl() }}" rel="prev">
                            <i class="fa-solid fa-angle-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Nomor Halaman --}}
                @foreach ($kompetensis->getUrlRange(1, $kompetensis->lastPage()) as $page => $url)
                    @if ($page == $kompetensis->currentPage())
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
                @if ($kompetensis->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $kompetensis->nextPageUrl() }}" rel="next">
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

{{-- CSS Khusus --}}
<style>
.table-responsive { overflow-x: auto; }
.custom-table { width: 100%; border-collapse: collapse; }
.custom-table th, .custom-table td { vertical-align: top; padding: 0.75rem; border: 1px solid #dee2e6; text-align: left; }
.custom-table td.text-wrap { max-width: 350px; }
.custom-table td.prewrap { 
    white-space: pre-wrap;       
    word-break: break-word;      
    overflow-wrap: break-word; 
    line-height: 1.5; 
    padding: 0.5rem 0.75rem; 
    background-color: #f8f9fa; 
    border-radius: 6px;
    border: 1px solid #e2e3e5;
    color: #495057;
}
.custom-table td a, .custom-table td button { display: inline-block; margin-bottom: 4px; }
.custom-table thead { background-color: #f1f3f5; font-weight: 600; }

/* Pagination bulat */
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

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const form = this.closest('form');
            const name = this.dataset.name;
            Swal.fire({
                title: 'Yakin hapus?',
                text: `Kompetensi "${name}" akan dihapus!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        });
    });
});
</script>
@endsection
