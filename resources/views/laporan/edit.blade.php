@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">
        <i class="fa fa-edit me-2"></i> Edit Laporan
    </h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Karyawan</label>
                    <input type="text" class="form-control" value="{{ $laporan->karyawan->nama }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIK</label>
                    <input type="text" class="form-control" value="{{ $laporan->karyawan->nik }}" disabled>
                </div>

                {{-- Upload Evidence (hanya untuk user, admin tidak perlu) --}}
                @if(auth()->user()->role !== 'admin')
                    <div class="mb-3">
                        <label class="form-label">Evidence</label>
                        @if($laporan->evidence)
                            <p>
                                <a href="{{ asset('storage/'.$laporan->evidence) }}" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fa fa-eye"></i> Lihat Evidence Lama
                                </a>
                            </p>
                        @endif
                        <input type="file" name="evidence" class="form-control">
                        <small class="text-muted">Boleh upload ulang jika ingin mengganti evidence</small>
                    </div>
                @endif

                {{-- Khusus Admin --}}
                @if(auth()->user()->role === 'admin')
                    <div class="mb-3">
                        <label class="form-label">Checker</label>
                        <select name="checker_id" class="form-control">
                            <option value="">-- Pilih Checker --</option>
                            @foreach(\App\Models\User::where('role','admin')->get() as $checker)
                                <option value="{{ $checker->id }}" 
                                    {{ $laporan->checker_id == $checker->id ? 'selected' : '' }}>
                                    {{ $checker->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Validasi</label>
                        <select name="validasi" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="approve" {{ $laporan->validasi === 'approve' ? 'selected' : '' }}>Approve</option>
                            <option value="revisi" {{ $laporan->validasi === 'revisi' ? 'selected' : '' }}>Revisi</option>
                            <option value="reject" {{ $laporan->validasi === 'reject' ? 'selected' : '' }}>Reject</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan Validasi</label>
                        <textarea name="keterangan_validasi" class="form-control" rows="3">{{ $laporan->keterangan_validasi }}</textarea>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
