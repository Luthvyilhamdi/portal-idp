@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Profil Akun</h4>
    <form method="POST" action="{{ route('pengaturan.profil.update') }}">
        @csrf
        <div class="mb-3">
            <label>Username / NIK</label>
            <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>
        <div class="mb-3">
            <label>Password <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
            <input type="password" name="password" class="form-control" placeholder="Password baru">
            <input type="password" name="password_confirmation" class="form-control mt-1" placeholder="Konfirmasi Password">
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('password_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session("password_success") }}',
        timer: 2500,
        showConfirmButton: false
    });
</script>
@endif
@endsection
