@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="card shadow-lg border-0 rounded-4">
        <!-- Header -->
        <div class="card-header bg-gradient bg-warning text-dark rounded-top-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fa-solid fa-user-pen me-2"></i> Edit Karyawan
            </h5>
            <a href="{{ route('karyawans.index') }}" class="btn btn-light btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <!-- Body -->
        <div class="card-body p-4">
            {{-- Error global --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('karyawans.update', $karyawan->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ================== Data Utama ================== --}}
                <h5 class="fw-bold mb-3">Data Karyawan</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIK</label>
                        <input type="number" name="nik" value="{{ old('nik', $karyawan->nik) }}"
                            class="form-control @error('nik') is-invalid @enderror" required>
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $karyawan->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jabatan Saat Ini</label>
                        <input type="text" name="jabatan_saat_ini"
                            value="{{ old('jabatan_saat_ini', $karyawan->jabatan_saat_ini) }}"
                            class="form-control @error('jabatan_saat_ini') is-invalid @enderror" required>
                        @error('jabatan_saat_ini') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jabatan Saat Ini</label>
                        <input type="text" name="jabatan_saat_ini"
                            value="{{ old('jabatan_saat_ini', $karyawan->jabatan_saat_ini) }}"
                            class="form-control @error('jabatan_saat_ini') is-invalid @enderror" required>
                        @error('jabatan_saat_ini') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jenis Jabatan</label>
                        <select name="jenis_jabatan" class="form-select @error('jenis_jabatan') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Jabatan --</option>
                            <option value="Struktural" {{ old('jenis_jabatan', $karyawan->jenis_jabatan) == 'Struktural' ? 'selected' : '' }}>Struktural</option>
                            <option value="Fungsional" {{ old('jenis_jabatan', $karyawan->jenis_jabatan) == 'Fungsional' ? 'selected' : '' }}>Fungsional</option>
                        </select>
                        @error('jenis_jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Direktorat</label>
                        <select name="direktorat" class="form-select">
                            <option value="">-- Pilih Direktorat --</option>
                            <option value="Direktorat Keuangan & Manajemen Risiko" {{ $karyawan->direktorat == 'Direktorat Keuangan & Manajemen Risiko' ? 'selected' : '' }}>Direktorat Keuangan & Manajemen Risiko</option>
                            <option value="Direktorat Operasi & Produksi" {{ $karyawan->direktorat == 'Direktorat Operasi & Produksi' ? 'selected' : '' }}>Direktorat Operasi & Produksi</option>
                            <option value="Direktorat Utama" {{ $karyawan->direktorat == 'Direktorat Utama' ? 'selected' : '' }}>Direktorat Utama</option>
                        </select>
                    </div>
                </div>

                {{-- ================== Tambahan Tanggal Mulai ================== --}}
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $karyawan->tanggal_mulai) }}"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror">
                        @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kompartemen</label>
                        <select name="kompartemen" class="form-select">
                            <option value="">-- Pilih Kompartemen --</option>
                            @php
                                $kompartemens = [
                                    'Sumber Daya Manusia','Administrasi Keuangan','Operasi','Pemelihataan',
                                    'Pengembangan & Portofolio Bisnis','Satuan Pengawasan Intern','Tata Kelola & Manajemen Risiko',
                                    'Teknologi & K3LH','Transformasi Bisnis','Umum & Rantai Pasok','Sekretaris Perusahaan'
                                ];
                            @endphp
                            @foreach($kompartemens as $item)
                                <option value="{{ $item }}" {{ $karyawan->kompartemen == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Departemen</label>
                        <select name="departemen" class="form-select">
                            <option value="">-- Pilih Departemen --</option>
                            @php
                                $departemens = [
                                    'Departemen Administrasi Pemasaran & Penjualan','Departemen Akuntansi','Departemen Bengkel & Alat Berat',
                                    'Departemen Bisnis Jasa Pemeliharaan Pabrik','Departemen Hukum & Kesekretariatan','Departemen Inspeksi Teknik & Keandalan',
                                    'Departemen K3 & LH','Departemen Keamanan','Departemen Keuangan & Anggaran','Departemen Komunikasi & Administrasi Korporat',
                                    'Departemen Manajemen & Pengembangan SDM','Departemen Pemeliharaan Mekanik, Listrik & Instrument','Departemen Operasi Pabrik-1',
                                    'Departemen Operasi Pabrik-2','Departemen Operasi Pabrik-3','Departemen Operasional SDM','Departemen Pelayanan Umum',
                                    'Departemen Pengadaan Barang & Jasa','Departemen Pengawasan','Departemen Pengelolaan  Pelanggan',
                                    'Departemen Pengelolaan Transformasi Bisnis','Departemen Pengembangan Bisnis','Departemen Pengendalian Proses & Energi',
                                    'Departemen Perencanaan Pemeliharaan','Departemen Perencanaan, Penerimaan & Pergudangan','Departemen Proses & Pengelolaan Energi',
                                    'Departemen QA, Perencanaan & Pelaporan','Departemen Rancang Bangun','Departemen Sistem Manajemen Terpadu & Inovasi',
                                    'Departemen Tata Kelola & Manajemen Risiko','Departemen TJSL','Kantor Perwakilan Jakarta','Kompartemen Adm Keuangan',
                                    'Kompartemen Transformasi Bisnis','Proyek Agrosolution','Proyek Komersialisasi Aset IMIA','Proyek Pembangunan Tangki Amoniak',
                                    'Proyek Program Penilaian Peringkat Kinerja Perusahaan Dalam Pengelolaan Lingkungan Hidup (PROPER)','Proyek Retail Management',
                                    'Sekretaris Perusahaan','Sumber Daya Manusia','Transformasi Bisnis','-'
                                ];
                            @endphp
                            @foreach($departemens as $item)
                                <option value="{{ $item }}" {{ $karyawan->departemen == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Job Grade</label>
                        <select name="job_grade" class="form-select">
                            <option value="">-- Pilih Job Grade --</option>
                            @php
                                $job_grades = ['1A','1B','2A','2B','3A','3B','4A','4B','5A','5B','6A','6B','7A'];
                            @endphp
                            @foreach($job_grades as $item)
                                <option value="{{ $item }}" {{ $karyawan->job_grade == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Person Grade</label>
                        <select name="person_grade" class="form-select">
                            <option value="">-- Pilih Person Grade --</option>
                            @foreach($job_grades as $item)
                                <option value="{{ $item }}" {{ $karyawan->person_grade == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Job Stream</label>
                        @php
                            $job_streams = ['Business Development','Business Enabler','Compliance','Corporate Service','Finance & Invesment','Marketing Management','Operasi','Operations','-'];
                        @endphp
                        <select name="job_stream" class="form-select">
                            <option value="">-- Pilih Job Stream --</option>
                            @foreach($job_streams as $item)
                                <option value="{{ $item }}" {{ $karyawan->job_stream == $item ? 'selected' : '' }}>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- ================== Presentase & Rekomendasi ================== --}}
                <hr class="my-4">
                <h5 class="fw-bold mb-3">Presentase & Rekomendasi</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Presentase Inti</label>
                        <div class="input-group">
                            <input type="number" name="presentase_inti" class="form-control"
                                   value="{{ old('presentase_inti',$karyawan->presentase_inti) }}" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Presentase Primer</label>
                        <div class="input-group">
                            <input type="number" name="presentase_primer" class="form-control"
                                   value="{{ old('presentase_primer',$karyawan->presentase_primer) }}" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Presentase Sekunder</label>
                        <div class="input-group">
                            <input type="number" name="presentase_sekunder" class="form-control"
                                   value="{{ old('presentase_sekunder',$karyawan->presentase_sekunder) }}" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-bold">Rekomendasi</label>
                    <select name="rekomendasi" class="form-select">
                        <option value="">-- Pilih Rekomendasi --</option>
                        <option value="READY" {{ $karyawan->rekomendasi=='READY'?'selected':'' }}>READY</option>
                        <option value="READY WITH DEVELOPMENT" {{ $karyawan->rekomendasi=='READY WITH DEVELOPMENT'?'selected':'' }}>READY WITH DEVELOPMENT</option>
                        <option value="NOT READY YET" {{ $karyawan->rekomendasi=='NOT READY YET'?'selected':'' }}>NOT READY YET</option>
                    </select>
                </div>

                {{-- ================== Kompetensi ================== --}}
                <hr class="my-4">
                <h5 class="fw-bold mb-3">Kompetensi</h5>

                @php
                    $kelompok = [
                        'inti' => 'Kompetensi Inti',
                        'primer' => 'Kompetensi Primer',
                        'sekunder' => 'Kompetensi Sekunder',
                    ];
                @endphp

                @foreach ($kelompok as $jenis => $label)
                    <h6 class="fw-bold mt-3">{{ $label }}</h6>
                    <div class="table-responsive mb-2" id="kompetensi-{{ $jenis }}">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Standar</th>
                                    <th>Pribadi</th>
                                    <th>Gap</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $kompetensi = $karyawan->kompetensis->where('jenis',$jenis)->values(); @endphp
                                @forelse ($kompetensi as $i => $item)
                                    <tr class="kompetensi-row">
                                        <td>
                                            <select name="kompetensi[{{ $jenis }}][{{ $i }}][nama]" class="form-select">
                                                <option value="{{ $item->nama }}" selected>{{ $item->nama }}</option>
                                            </select>
                                        </td>
                                        <td><input type="number" name="kompetensi[{{ $jenis }}][{{ $i }}][standar]" class="form-control kompetensi-standar" value="{{ $item->standar }}"></td>
                                        <td><input type="number" name="kompetensi[{{ $jenis }}][{{ $i }}][pribadi]" class="form-control kompetensi-pribadi" value="{{ $item->pribadi }}"></td>
                                        <td><input type="number" name="kompetensi[{{ $jenis }}][{{ $i }}][gap]" class="form-control kompetensi-gap" value="{{ $item->gap }}" readonly></td>
                                        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-muted fst-italic">Belum ada data {{ strtolower($label) }}.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow('{{ $jenis }}')">
                            <i class="fa-solid fa-plus"></i> Tambah {{ ucfirst($jenis) }}
                        </button>
                    </div>
                @endforeach

                {{-- ================== Tombol Aksi ================== --}}
                <div class="mt-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa-solid fa-check me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Script tambah, hapus, dan auto gap --}}
<script>
let rowIndex = {
    inti: {{ $karyawan->kompetensis->where('jenis','inti')->count() }},
    sekunder: {{ $karyawan->kompetensis->where('jenis','sekunder')->count() }},
    primer: {{ $karyawan->kompetensis->where('jenis','primer')->count() }}
};

function addRow(type){
    let container = document.querySelector(`#kompetensi-${type} tbody`);
    let index = rowIndex[type]++;

    let options = '';
    @foreach($inti as $item)
        if(type==='inti'){ options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`; }
    @endforeach
    @foreach($sekunder as $item)
        if(type==='sekunder'){ options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`; }
    @endforeach
    @foreach($primer as $item)
        if(type==='primer'){ options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`; }
    @endforeach

    let row = `<tr class="kompetensi-row">
        <td><select name="kompetensi[${type}][${index}][nama]" class="form-select">${options}</select></td>
        <td><input type="number" name="kompetensi[${type}][${index}][standar]" class="form-control kompetensi-standar"></td>
        <td><input type="number" name="kompetensi[${type}][${index}][pribadi]" class="form-control kompetensi-pribadi"></td>
        <td><input type="number" name="kompetensi[${type}][${index}][gap]" class="form-control kompetensi-gap" readonly></td>
        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
    </tr>`;
    container.insertAdjacentHTML('beforeend', row);
}

document.addEventListener('click', function(e){
    if(e.target.closest('.remove-row')){
        e.target.closest('tr').remove();
    }
});

document.addEventListener('input', function(e){
    if(e.target.classList.contains('kompetensi-standar') || e.target.classList.contains('kompetensi-pribadi')){
        let tr = e.target.closest('tr');
        let standar = parseFloat(tr.querySelector('.kompetensi-standar').value) || 0;
        let pribadi = parseFloat(tr.querySelector('.kompetensi-pribadi').value) || 0;
        tr.querySelector('.kompetensi-gap').value = standar - pribadi;
    }
});
</script>
@endsection
