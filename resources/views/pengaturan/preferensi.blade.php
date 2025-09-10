@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Preferensi Aplikasi</h4>
    <form method="POST" action="{{ route('pengaturan.preferensi.update') }}">
        @csrf
        <div class="mb-3">
            <label>Tema</label>
            <select name="tema" class="form-control">
                <option value="light" {{ session('tema')=='light' ? 'selected' : '' }}>Light</option>
                <option value="dark" {{ session('tema')=='dark' ? 'selected' : '' }}>Dark</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Bahasa</label>
            <select name="bahasa" class="form-control">
                <option value="id" {{ session('bahasa')=='id' ? 'selected' : '' }}>Indonesia</option>
                <option value="en" {{ session('bahasa')=='en' ? 'selected' : '' }}>English</option>
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
