@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h2 class="mb-4 text-primary">
        <i class="fa-solid fa-plus-circle me-2"></i> Tambah Laporan
    </h2>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Pilih Karyawan --}}
                <div class="mb-3">
                    <label for="karyawan_id" class="form-label">Karyawan</label>
                    <select name="karyawan_id" id="karyawan_id" class="form-select" required>
                        @foreach($karyawans as $karyawan)
                            <option value="{{ $karyawan->id }}">{{ $karyawan->nama }} ({{ $karyawan->nik }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Upload Evidence --}}
                <div class="mb-3">
                    <label for="evidence" class="form-label">Upload Evidence</label>
                    <input type="file" name="evidence" id="evidence" class="form-control" accept=".pdf,.jpg,.png">
                </div>

                {{-- Bagian khusus Admin --}}
                @if(auth()->user()->role === 'admin')
                    {{-- Checker --}}
                    <div class="mb-3">
                        <label for="checker_id" class="form-label">Checker</label>
                        <select name="checker_id" id="checker_id" class="form-select">
                            <option value="">-- Pilih Checker --</option>
                            @foreach(App\Models\User::where('role','admin')->get() as $admin)
                                <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Validasi --}}
                    <div class="mb-3">
                        <label for="validasi" class="form-label">Validasi</label>
                        <select name="validasi" id="validasi" class="form-select">
                            <option value="">-- Pilih --</option>
                            <option value="approve">Approve</option>
                            <option value="revisi">Revisi</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div>

                    {{-- Keterangan Validasi --}}
                    <div class="mb-3">
                        <label for="keterangan_validasi" class="form-label">Keterangan Validasi</label>
                        <textarea name="keterangan_validasi" id="keterangan_validasi" class="form-control" rows="3"></textarea>
                    </div>
                @endif

                {{-- Tombol Submit --}}
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Simpan Laporan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
