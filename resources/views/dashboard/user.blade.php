@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-2">Dashboard</h2>
    <h3>Selamat datang, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->username }})</h3>

    <div class="row">
        {{-- Profil Karyawan --}}
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    Profil Karyawan
                </div>
                <div class="card-body">
                    @php
                        $karyawan = Auth::user()->karyawan;
                    @endphp

                    <p><strong>NIK:</strong> {{ $karyawan->nik ?? '-' }}</p>
                    <p><strong>Nama:</strong> {{ $karyawan->nama ?? Auth::user()->name }}</p>
                    <p><strong>Jabatan:</strong> {{ $karyawan->jabatan_saat_ini ?? '-' }}</p>
                    <p><strong>Jenis Jabatan:</strong> {{ $karyawan->jenis_jabatan ?? '-' }}</p>
                    <p><strong>Job Stream:</strong> {{ $karyawan->job_stream ?? '-' }}</p>
                    <p><strong>Job Grade:</strong> {{ $karyawan->job_grade ?? '-' }}</p>
                    <p><strong>Person Grade:</strong> {{ $karyawan->person_grade ?? '-' }}</p>

                    <p><strong>Rekomendasi:</strong>
                        @php
                            $rek = strtolower(trim($karyawan->rekomendasi ?? ''));
                        @endphp
                        @if($rek === 'ready with development')
                            <span class="badge bg-warning text-dark">Ready with Development</span>
                        @elseif($rek === 'not ready' || $rek === 'not ready yet')
                            <span class="badge bg-danger">Not Ready Yet</span>
                        @elseif($rek === 'ready')
                            <span class="badge bg-success">Ready Now</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Ringkasan Laporan --}}
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Ringkasan Laporan
                </div>
                <div class="card-body">
                    @php
                        $laporan = \App\Models\ProgramPengembanganLaporan::where('karyawan_id', $karyawan->id ?? 0)->get();

                        $total = $laporan->count();
                        $approved = $laporan->where('validasi', 'approve')->count();
                        $revisi = $laporan->where('validasi', 'revisi')->count();
                        $reject = $laporan->where('validasi', 'reject')->count();
                        $pending = $laporan->whereNull('validasi')->count();

                        $lastLaporan = $laporan->last();

                        // default progress
                        $progress = 0;
                        if ($lastLaporan && isset($lastLaporan->proses_submit)) {
                            $progress = $lastLaporan->proses_submit ?? 0;
                        }
                    @endphp

                    <p><strong>Total Laporan:</strong> {{ $total }}</p>
                    <p>
                        <span class="badge bg-success">Approve: {{ $approved }}</span>
                        <span class="badge bg-warning text-dark">Revisi: {{ $revisi }}</span>
                        <span class="badge bg-danger">Reject: {{ $reject }}</span>
                        <span class="badge bg-secondary">Pending: {{ $pending }}</span>
                    </p>

                    {{-- Progress Submit --}}
                    @if($lastLaporan)
                        <p class="mt-3"><strong>Proses Submit Terakhir:</strong></p>
                        <div class="progress">
                            <div class="progress-bar 
                                @if($progress == 100) bg-success 
                                @elseif($progress >= 50) bg-warning 
                                @else bg-danger @endif" 
                                role="progressbar" 
                                style="width: {{ $progress }}%;" 
                                aria-valuenow="{{ $progress }}" 
                                aria-valuemin="0" 
                                aria-valuemax="100">
                                {{ $progress }}%
                            </div>
                        </div>
                    @else
                        <p class="text-muted">Belum ada laporan yang di-submit</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
