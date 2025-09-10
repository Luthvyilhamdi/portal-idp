@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    {{-- ===== Card Data Karyawan + Job Stream ===== --}}
    <div class="card shadow-lg border-0 rounded-4 mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
            <h5 class="mb-0">
                <i class="fa-solid fa-id-card me-2"></i> Detail Karyawan
            </h5>
            <a href="{{ route('karyawans.index') }}" class="btn btn-light btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="row g-4">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fa-solid fa-id-card me-2 text-secondary"></i> 
                            <strong>NIK:</strong> {{ $karyawan->nik }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-user me-2 text-primary"></i> 
                            <strong>Nama:</strong> {{ $karyawan->nama }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-briefcase me-2 text-dark"></i> 
                            <strong>Jabatan:</strong> {{ $karyawan->jabatan_saat_ini }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-building me-2 text-info"></i> 
                            <strong>Direktorat:</strong> {{ $karyawan->direktorat }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-calendar-day me-2 text-success"></i> 
                            <strong>Tanggal Mulai:</strong> {{ $karyawan->tanggal_mulai ?? '-' }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-calendar-xmark me-2 text-danger"></i> 
                            <strong>Tanggal Expired:</strong> {{ $karyawan->tanggal_expired ?? '-' }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-hourglass-half me-2 text-warning"></i> 
                            <strong>Status:</strong> 
                            @if($karyawan->is_expired)
                                <span class="badge bg-danger px-3 py-2">Expired</span>
                            @else
                                <span class="badge bg-success px-3 py-2">Aktif</span>
                            @endif
                        </li>
                    </ul>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fa-solid fa-sitemap me-2 text-primary"></i> 
                            <strong>Kompartemen:</strong> {{ $karyawan->kompartemen }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-users me-2 text-success"></i> 
                            <strong>Departemen:</strong> {{ $karyawan->departemen }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-gear me-2 text-secondary"></i> 
                            <strong>Jenis Jabatan:</strong> {{ $karyawan->jenis_jabatan ?? '-' }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-layer-group me-2 text-info"></i> 
                            <strong>Job Grade:</strong> {{ $karyawan->job_grade }}
                        </li>
                        <li class="list-group-item">
                            <i class="fa-solid fa-star me-2 text-warning"></i> 
                            <strong>Person Grade:</strong> {{ $karyawan->person_grade }}
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Presentase & Rekomendasi --}}
            <div class="row g-4 mt-3">
                <div class="col-md-3">
                    <div class="p-3 border rounded text-center bg-light">
                        <strong>Presentase Inti</strong><br>
                        <span class="fs-5 text-primary">{{ $karyawan->presentase_inti ?? '-' }}%</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border rounded text-center bg-light">
                        <strong>Presentase Primer</strong><br>
                        <span class="fs-5 text-success">{{ $karyawan->presentase_primer ?? '-' }}%</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border rounded text-center bg-light">
                        <strong>Presentase Sekunder</strong><br>
                        <span class="fs-5 text-warning">{{ $karyawan->presentase_sekunder ?? '-' }}%</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border rounded text-center bg-light">
                        <strong>Rekomendasi</strong><br>
                        @php $rek = strtoupper(trim($karyawan->rekomendasi ?? '')); @endphp
                        @if($rek === 'READY')
                            <span class="badge bg-success px-3 py-2 fs-6">READY</span>
                        @elseif($rek === 'READY WITH DEVELOPMENT')
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6">READY WITH DEVELOPMENT</span>
                        @elseif($rek === 'NOT READY YET')
                            <span class="badge bg-danger px-3 py-2 fs-6">NOT READY YET</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 fs-6">-</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Job Stream --}}
            <div class="mt-4">
                <h6 class="fw-bold mb-3">
                    <i class="fa-solid fa-diagram-project me-2 text-info"></i> Job Stream
                </h6>
                @if ($karyawan->job_stream)
                    <p class="fw-semibold">{{ $karyawan->job_stream }}</p>
                @else
                    <p class="text-muted fst-italic">Belum ada data job stream untuk karyawan ini.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== Card Kompetensi ===== --}}
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-secondary text-white rounded-top-4">
            <h5 class="mb-0">
                <i class="fa-solid fa-chart-line me-2"></i> Kompetensi
            </h5>
        </div>
        <div class="card-body">

            @php
                $kelompok = [
                    'inti' => ['label' => 'Kompetensi Inti', 'class' => 'table-primary'],
                    'primer' => ['label' => 'Kompetensi Primer', 'class' => 'table-warning'],
                    'sekunder' => ['label' => 'Kompetensi Sekunder', 'class' => 'table-success'],
                ];
            @endphp

            @foreach ($kelompok as $jenis => $info)
                <h6 class="fw-bold mt-4">{{ $info['label'] }}</h6>
                @php
                    $kompetensi = $karyawan->kompetensis->where('jenis', $jenis);
                @endphp

                @if ($kompetensi->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover align-middle text-center shadow-sm rounded">
                            <thead class="{{ $info['class'] }}">
                                <tr>
                                    <th class="text-start px-3">Nama Kompetensi</th>
                                    <th width="120">Standar</th>
                                    <th width="120">Pribadi</th>
                                    <th width="100">Gap</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kompetensi as $k)
                                    <tr>
                                        <td class="text-start fw-semibold px-3">{{ $k->nama }}</td>
                                        <td>{{ $k->standar }}</td>
                                        <td>{{ $k->pribadi }}</td>
                                        <td>
                                            @if($k->gap > 0)
                                                <span class="badge bg-success fs-6 px-3">{{ $k->gap }}</span>
                                            @elseif($k->gap < 0)
                                                <span class="badge bg-danger fs-6 px-3">{{ $k->gap }}</span>
                                            @else
                                                <span class="badge bg-secondary fs-6 px-3">0</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted fst-italic">Belum ada data {{ strtolower($info['label']) }}.</p>
                @endif
            @endforeach
        </div>
    </div>

</div>
@endsection
