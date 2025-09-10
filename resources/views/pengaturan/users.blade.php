@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Manajemen User</h4>

    {{-- Form Tambah User --}}
    <form method="POST" action="{{ route('pengaturan.users.store') }}" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col"><input type="text" name="username" class="form-control" placeholder="Username / NIK" required></div>
            <div class="col"><input type="text" name="name" class="form-control" placeholder="Nama" required></div>
            <div class="col"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
            <div class="col"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
            <div class="col">
                <select name="role" class="form-control" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-success">Tambah</button>
            </div>
        </div>
    </form>

    {{-- Tabel User --}}
    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>Username</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th width="100">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->username }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ ucfirst($u->role) }}</td>
                <td>
                    <form action="{{ route('pengaturan.users.delete', $u->id) }}" method="POST" class="delete-form d-inline">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm w-100 btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- SweetAlert Konfirmasi Hapus --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let form = this.closest('form');

            Swal.fire({
                title: 'Yakin menghapus akun ini?',
                text: "Data tidak bisa dikembalikan setelah dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
