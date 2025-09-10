@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-user-plus me-2"></i> Tambah Karyawan
                    </h5>
                    <a href="{{ route('karyawans.index') }}" class="btn btn-light btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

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

                    <form action="{{ route('karyawans.store') }}" method="POST">
                        @csrf

                        {{-- ===== Data Karyawan ===== --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-id-card me-2"></i> NIK</label>
                                <input type="number" name="nik" value="{{ old('nik') }}"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    placeholder="Masukkan NIK" required>
                                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-user me-2"></i> Nama</label>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    placeholder="Masukkan Nama" required>
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="fa-solid fa-briefcase me-2"></i> Jabatan Saat Ini</label>
                            <input type="text" name="jabatan_saat_ini" value="{{ old('jabatan_saat_ini') }}"
                                class="form-control @error('jabatan_saat_ini') is-invalid @enderror"
                                placeholder="Masukkan Jabatan" required>
                            @error('jabatan_saat_ini') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold"><i class="fa-solid fa-user-tie me-2"></i> Jenis Jabatan</label>
                            <select name="jenis_jabatan" class="form-select @error('jenis_jabatan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Jabatan --</option>
                                <option value="Struktural" {{ old('jenis_jabatan') == 'Struktural' ? 'selected' : '' }}>Struktural</option>
                                <option value="Fungsional" {{ old('jenis_jabatan') == 'Fungsional' ? 'selected' : '' }}>Fungsional</option>
                            </select>
                            @error('jenis_jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold"><i class="fa-solid fa-calendar-days me-2"></i> Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                                class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                            @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-building me-2"></i> Direktorat</label>
                                <select name="direktorat" class="form-select">
                                    <option value="">-- Pilih Direktorat --</option>
                                    <option value="Direktorat Keuangan & Manajemen Risiko">Direktorat Keuangan & Manajemen Risiko</option>
                                    <option value="Direktorat Operasi & Produksi">Direktorat Operasi & Produksi</option>
                                    <option value="Direktorat Utama">Direktorat Utama</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-diagram-project me-2"></i> Kompartemen</label>
                                <select name="kompartemen" class="form-select">
                                    <option value="">-- Pilih Kompartemen --</option>
                                    <option value="Sumber Daya Manusia">Sumber Daya Manusia</option>
                                    <option value="Administrasi Keuangan">Administrasi Keuangan</option>
                                    <option value="Operasi">Operasi</option>
                                    <option value="Pemelihataan">Pemelihataan</option>
                                    <option value="Pengembangan & Portofolio Bisnis">Pengembangan & Portofolio Bisnis</option>
                                    <option value="Satuan Pengawasan Intern">Satuan Pengawasan Intern</option>
                                    <option value="Tata Kelola & Manajemen Risiko">Tata Kelola & Manajemen Risiko</option>
                                    <option value="Teknologi & K3LH">Teknologi & K3LH</option>
                                    <option value="Transformasi Bisnis">Transformasi Bisnis</option>
                                    <option value="Umum & Rantai Pasok">Umum & Rantai Pasok</option>
                                    <option value="Sekretaris Perusahaan">Sekretaris Perusahaan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-sitemap me-2"></i> Departemen</label>
                                <select name="departemen" class="form-select">
                                    <option value="">-- Pilih Departemen --</option>
                                    <option value="Departemen Administrasi Pemasaran & Penjualan">Departemen Administrasi Pemasaran & Penjualan</option>
                                    <option value="Departemen Akuntansi">Departemen Akuntansi</option>
                                    <option value="Departemen Bengkel & Alat Berat">Departemen Bengkel & Alat Berat</option>
                                    <option value="Departemen Bisnis Jasa Pemeliharaan Pabrik">Departemen Bisnis Jasa Pemeliharaan Pabrik</option>
                                    <option value="Departemen Hukum & Kesekretariatan">Departemen Hukum & Kesekretariatan</option>
                                    <option value="Departemen Inspeksi Teknik & Keandalan">Departemen Inspeksi Teknik & Keandalan</option>
                                    <option value="Departemen K3 & LH">Departemen K3 & LH</option>
                                    <option value="Departemen Keamanan">Departemen Keamanan</option>
                                    <option value="Departemen Keuangan & Anggaran">Departemen Keuangan & Anggaran</option>
                                    <option value="Departemen Komunikasi & Administrasi Korporat">Departemen Komunikasi & Administrasi Korporat</option>
                                    <option value="Departemen Manajemen & Pengembangan SDM">Departemen Manajemen & Pengembangan SDM</option>
                                    <option value="Departemen Pemeliharaan Mekanik, Listrik & Instrument">Departemen Pemeliharaan Mekanik, Listrik & Instrument</option>
                                    <option value="Departemen Operasi Pabrik-1">Departemen Operasi Pabrik-1</option>
                                    <option value="Departemen Operasi Pabrik-2">Departemen Operasi Pabrik-2</option>
                                    <option value="Departemen Operasi Pabrik-3">Departemen Operasi Pabrik-3</option>
                                    <option value="Departemen Operasional SDM">Departemen Operasional SDM</option>
                                    <option value="Departemen Pelayanan Umum">Departemen Pelayanan Umum</option>
                                    <option value="Departemen Pengadaan Barang & Jasa">Departemen Pengadaan Barang & Jasa</option>
                                    <option value="Departemen Pengawasan">Departemen Pengawasan</option>
                                    <option value="Departemen Pengelolaan  Pelanggan">Departemen Pengelolaan  Pelanggan</option>
                                    <option value="Departemen Pengelolaan Transformasi Bisnis">Departemen Pengelolaan Transformasi Bisnis</option>
                                    <option value="Departemen Pengembangan Bisnis">Departemen Pengembangan Bisnis</option>
                                    <option value="Departemen Pengendalian Proses & Energi">Departemen Pengendalian Proses & Energi</option>
                                    <option value="Departemen Perencanaan Pemeliharaan">Departemen Perencanaan Pemeliharaan</option>
                                    <option value="Departemen Perencanaan, Penerimaan & Pergudangan">Departemen Perencanaan, Penerimaan & Pergudangan</option>
                                    <option value="Departemen Proses & Pengelolaan Energi">Departemen Proses & Pengelolaan Energi</option>
                                    <option value="Departemen QA, Perencanaan & Pelaporan">Departemen QA, Perencanaan & Pelaporan</option>
                                    <option value="Departemen Rancang Bangun">Departemen Rancang Bangun</option>
                                    <option value="Departemen Sistem Manajemen Terpadu & Inovasi">Departemen Sistem Manajemen Terpadu & Inovasi</option>
                                    <option value="Departemen Tata Kelola & Manajemen Risiko">Departemen Tata Kelola & Manajemen Risiko</option>
                                    <option value="Departemen TJSL">Departemen TJSL</option>
                                    <option value="Kantor Perwakilan Jakarta">Kantor Perwakilan Jakarta</option>
                                    <option value="Kompartemen Adm Keuangan">Kompartemen Adm Keuangan</option>
                                    <option value="Kompartemen Transformasi Bisnis">Kompartemen Transformasi Bisnis</option>
                                    <option value="Proyek Agrosolution">Proyek Agrosolution</option>
                                    <option value="Proyek Komersialisasi Aset IMIA">Proyek Komersialisasi Aset IMIA</option>
                                    <option value="Proyek Pembangunan Tangki Amoniak">Proyek Pembangunan Tangki Amoniak</option>
                                    <option value="Proyek Program Penilaian Peringkat Kinerja Perusahaan Dalam Pengelolaan Lingkungan Hidup (PROPER)">Proyek Program Penilaian Peringkat Kinerja Perusahaan Dalam Pengelolaan Lingkungan Hidup (PROPER)</option>
                                    <option value="Proyek Retail Management">Proyek Retail Management</option>
                                    <option value="Sekretaris Perusahaan">Sekretaris Perusahaan</option>
                                    <option value="Sumber Daya Manusia">Sumber Daya Manusia</option>
                                    <option value="Transformasi Bisnis">Transformasi Bisnis</option>
                                    <option value="-">-</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-layer-group me-2"></i> Job Grade</label>
                                <select name="job_grade" class="form-select">
                                    <option value="">-- Pilih Job Grade --</option>
                                    <option value="1A">1A</option>
                                    <option value="1B">1B</option>
                                    <option value="2A">2A</option>
                                    <option value="2B">2B</option>
                                    <option value="3A">3A</option>
                                    <option value="3B">3B</option>
                                    <option value="4A">4A</option>
                                    <option value="4B">4B</option>
                                    <option value="5A">5A</option>
                                    <option value="5B">5B</option>
                                    <option value="6A">6A</option>
                                    <option value="6B">6B</option>
                                    <option value="7A">7A</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-user-tie me-2"></i> Person Grade</label>
                                <select name="person_grade" class="form-select">
                                    <option value="">-- Pilih Person Grade --</option>
                                    <option value="1A">1A</option>
                                    <option value="1B">1B</option>
                                    <option value="2A">2A</option>
                                    <option value="2B">2B</option>
                                    <option value="3A">3A</option>
                                    <option value="3B">3B</option>
                                    <option value="4A">4A</option>
                                    <option value="4B">4B</option>
                                    <option value="5A">5A</option>
                                    <option value="5B">5B</option>
                                    <option value="6A">6A</option>
                                    <option value="6B">6B</option>
                                    <option value="7A">7A</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="fa-solid fa-stream me-2"></i> Job Stream</label>
                            <select name="job_stream" class="form-select">
                                <option value="">-- Pilih Job Stream --</option>
                                <option value="Business Development">Business Development</option>
                                <option value="Business Enabler">Business Enabler</option>
                                <option value="Compliance">Compliance</option>
                                <option value="Corporate Service">Corporate Service</option>
                                <option value="Finance & Invesment">Finance & Invesment</option>
                                <option value="Marketing Management">Marketing Management</option>
                                <option value="Operasi">Operasi</option>
                                <option value="Operations">Operations</option>
                                <option value="-">-</option>
                            </select>
                        </div>

                        {{-- ===== Kompetensi Inti ===== --}}
                        <h5 class="mt-4">Kompetensi Inti</h5>
                        <div id="kompetensi-inti" class="table-responsive mb-3">
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Kompetensi</th>
                                        <th>Standar</th>
                                        <th>Pribadi</th>
                                        <th>Gap</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="kompetensi-row">
                                        <td>
                                            <select name="kompetensi[inti][0][nama]" class="form-select">
                                                <option value="">-- Pilih Kompetensi Inti --</option>
                                                @foreach($inti as $item)
                                                    <option value="{{ $item->nama }}">{{ $item->nama }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="kompetensi[inti][0][standar]" class="form-control kompetensi-standar"></td>
                                        <td><input type="number" name="kompetensi[inti][0][pribadi]" class="form-control kompetensi-pribadi"></td>
                                        <td><input type="number" class="form-control kompetensi-gap" readonly></td>
                                        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow('inti')"><i class="fa-solid fa-plus"></i> Tambah Inti</button>

                        {{-- ===== Kompetensi Primer ===== --}}
                        <h5 class="mt-4">Kompetensi Primer</h5>
                        <div id="kompetensi-primer" class="table-responsive mb-3">
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Kompetensi</th>
                                        <th>Standar</th>
                                        <th>Pribadi</th>
                                        <th>Gap</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="kompetensi-row">
                                        <td>
                                            <select name="kompetensi[primer][0][nama]" class="form-select">
                                                <option value="">-- Pilih Kompetensi Primer --</option>
                                                @foreach($primer as $item)
                                                    <option value="{{ $item->nama }}">{{ $item->nama }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="kompetensi[primer][0][standar]" class="form-control kompetensi-standar"></td>
                                        <td><input type="number" name="kompetensi[primer][0][pribadi]" class="form-control kompetensi-pribadi"></td>
                                        <td><input type="number" class="form-control kompetensi-gap" readonly></td>
                                        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow('primer')"><i class="fa-solid fa-plus"></i> Tambah Primer</button>

                        {{-- ===== Kompetensi Sekunder ===== --}}
                        <h5 class="mt-4">Kompetensi Sekunder</h5>
                        <div id="kompetensi-sekunder" class="table-responsive mb-3">
                            <table class="table table-bordered align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Kompetensi</th>
                                        <th>Standar</th>
                                        <th>Pribadi</th>
                                        <th>Gap</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="kompetensi-row">
                                        <td>
                                            <select name="kompetensi[sekunder][0][nama]" class="form-select">
                                                <option value="">-- Pilih Kompetensi Sekunder --</option>
                                                @foreach($sekunder as $item)
                                                    <option value="{{ $item->nama }}">{{ $item->nama }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="kompetensi[sekunder][0][standar]" class="form-control kompetensi-standar"></td>
                                        <td><input type="number" name="kompetensi[sekunder][0][pribadi]" class="form-control kompetensi-pribadi"></td>
                                        <td><input type="number" class="form-control kompetensi-gap" readonly></td>
                                        <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow('sekunder')"><i class="fa-solid fa-plus"></i> Tambah Sekunder</button>
                        {{-- ===== Presentase & Rekomendasi ===== --}}
                        <h5 class="mt-4">Presentase & Rekomendasi</h5>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Presentase Kompetensi Inti</label>
                                <div class="input-group">
                                    <input type="number" name="presentase_inti" value="{{ old('presentase_inti') }}" class="form-control" placeholder="0-100" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Presentase Kompetensi Primer</label>
                                <div class="input-group">
                                    <input type="number" name="presentase_primer" value="{{ old('presentase_primer') }}" class="form-control" placeholder="0-100" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Presentase Kompetensi Sekunder</label>
                                <div class="input-group">
                                    <input type="number" name="presentase_sekunder" value="{{ old('presentase_sekunder') }}" class="form-control" placeholder="0-100" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Rekomendasi</label>
                            <select name="rekomendasi" class="form-select">
                                <option value="">-- Pilih Rekomendasi --</option>
                                <option value="READY">READY</option>
                                <option value="READY WITH DEVELOPMENT">READY WITH DEVELOPMENT</option>
                                <option value="NOT READY YET">NOT READY YET</option>
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa-solid fa-save me-2"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script --}}
<script>
let rowIndex = { inti: 1, sekunder: 1, primer: 1 };

// Hitung Gap otomatis
document.addEventListener("input", function(e) {
    if (e.target.classList.contains("kompetensi-standar") || e.target.classList.contains("kompetensi-pribadi")) {
        let row = e.target.closest("tr");
        let standar = parseFloat(row.querySelector(".kompetensi-standar").value) || 0;
        let pribadi = parseFloat(row.querySelector(".kompetensi-pribadi").value) || 0;
        row.querySelector(".kompetensi-gap").value = pribadi - standar;
    }
});

// Tambah baris kompetensi
function addRow(type) {
    let container = document.querySelector(`#kompetensi-${type} tbody`);
    let index = rowIndex[type]++;

    let options = '';
    if(type === 'inti'){
        @foreach($inti as $item)
            options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`;
        @endforeach
    } else if(type === 'sekunder'){
        @foreach($sekunder as $item)
            options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`;
        @endforeach
    } else {
        @foreach($primer as $item)
            options += `<option value="{{ $item->nama }}">{{ $item->nama }}</option>`;
        @endforeach
    }

    let template = `
        <tr class="kompetensi-row">
            <td><select name="kompetensi[${type}][${index}][nama]" class="form-select"><option value="">-- Pilih Kompetensi --</option>${options}</select></td>
            <td><input type="number" name="kompetensi[${type}][${index}][standar]" class="form-control kompetensi-standar"></td>
            <td><input type="number" name="kompetensi[${type}][${index}][pribadi]" class="form-control kompetensi-pribadi"></td>
            <td><input type="number" class="form-control kompetensi-gap" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fa-solid fa-trash"></i></button></td>
        </tr>
    `;
    container.insertAdjacentHTML('beforeend', template);
}

// Hapus baris
document.addEventListener("click", function(e) {
    if (e.target.closest(".remove-row")) {
        e.target.closest("tr").remove();
    }
});
</script>
@endsection
