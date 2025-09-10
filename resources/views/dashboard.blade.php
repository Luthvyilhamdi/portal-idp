@extends('layouts.app')

@section('content')
<div class="container my-4">

    {{-- Header --}}
    <div class="mb-4 text-center">
        <h2 class="fw-bold">Selamat Datang, {{ Auth::user()->name ?? 'User' }}</h2>
        <p class="text-muted">Ringkasan karyawan dan kompetensi perusahaan</p>
    </div>

    {{-- Statistik Utama --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-4 rounded-4 hover-card bg-primary text-white">
                <i class="fa-solid fa-users fa-3x mb-2"></i>
                <h6 class="mb-1">Total Karyawan IDP</h6>
                <h3 class="fw-bold">{{ $totalKaryawan }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-4 rounded-4 hover-card bg-secondary text-white">
                <i class="fa-solid fa-book fa-3x mb-2"></i>
                <h6 class="mb-1">Total Kompetensi</h6>
                <h3 class="fw-bold">{{ $totalKompetensi }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-4 rounded-4 hover-card bg-info text-white">
                <i class="fa-solid fa-layer-group fa-3x mb-2"></i>
                <h6 class="mb-1">Total Job Stream</h6>
                <h3 class="fw-bold">{{ $totalJobStream }}</h3>
            </div>
        </div>
    </div>

    {{-- Status Rekomendasi --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-3 rounded-4 hover-card bg-success text-white">
                <i class="fa-solid fa-check-circle fa-2x mb-1"></i>
                <h6>Ready</h6>
                <h3 class="fw-bold">{{ $readyNow }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-3 rounded-4 hover-card bg-warning text-dark">
                <i class="fa-solid fa-exclamation-circle fa-2x mb-1"></i>
                <h6>Ready With Development</h6>
                <h3 class="fw-bold">{{ $readyWithDev }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center py-3 rounded-4 hover-card bg-danger text-white">
                <i class="fa-solid fa-times-circle fa-2x mb-1"></i>
                <h6>Not Ready Yet</h6>
                <h3 class="fw-bold">{{ $notReady }}</h3>
            </div>
        </div>
    </div>

    {{-- Job & Person Grade --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3 rounded-4 hover-card">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-ranking-star me-2"></i>Distribusi Job Grade</h6>
                @php
                    $maxJob = max($jobGradeDistribusi->values()->toArray() ?? [1]);
                @endphp
                @foreach($jobGradeDistribusi as $grade => $count)
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <small>{{ $grade }}</small>
                        <small>{{ $count }}</small>
                    </div>
                    <div class="progress" style="height: 18px;">
                        <div class="progress-bar bg-info" role="progressbar" 
                             style="width: {{ ($count/$maxJob)*100 }}%" 
                             aria-valuenow="{{ $count }}" aria-valuemin="0" aria-valuemax="{{ $maxJob }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 p-3 rounded-4 hover-card">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-check me-2"></i>Distribusi Person Grade</h6>
                @php
                    $maxPerson = max($personGradeDistribusi->values()->toArray() ?? [1]);
                @endphp
                @foreach($personGradeDistribusi as $grade => $count)
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <small>{{ $grade }}</small>
                        <small>{{ $count }}</small>
                    </div>
                    <div class="progress" style="height: 18px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ ($count/$maxPerson)*100 }}%" 
                             aria-valuenow="{{ $count }}" aria-valuemin="0" aria-valuemax="{{ $maxPerson }}">
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-3 hover-card">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-column me-2"></i>Karyawan per Departemen</h6>
                <canvas id="departemenChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 p-3 hover-card">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-chart-pie me-2"></i>Kompetensi per Jenis</h6>
                <canvas id="kompetensiChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const departemenLabels = {!! json_encode($karyawanPerDepartemen->keys()) !!};
const departemenData = {!! json_encode($karyawanPerDepartemen->values()) !!};
const kompetensiLabels = {!! json_encode($kompetensiPerJenis->keys()) !!};
const kompetensiData = {!! json_encode($kompetensiPerJenis->values()) !!};

// Bar Chart - Departemen
new Chart(document.getElementById('departemenChart'), {
    type: 'bar',
    data: {
        labels: departemenLabels,
        datasets: [{
            label: 'Jumlah Karyawan',
            data: departemenData,
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1,
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { enabled: true } },
        scales: { y: { beginAtZero: true, precision:0 } }
    }
});

// Pie Chart - Kompetensi
new Chart(document.getElementById('kompetensiChart'), {
    type: 'pie',
    data: {
        labels: kompetensiLabels,
        datasets: [{
            label: 'Kompetensi',
            data: kompetensiData,
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(255, 206, 86, 0.7)',
                'rgba(75, 192, 192, 0.7)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 20, padding: 15 } } }
    }
});
</script>

{{-- CSS Tambahan --}}
<style>
.card h6 { font-weight: 600; }
.card h3 { margin: 0; font-size: 1.75rem; }
.hover-card:hover { transform: translateY(-5px); transition: all 0.3s ease; }
.progress { background-color: #e9ecef; border-radius: 10px; }
.progress-bar { border-radius: 10px; }
</style>
@endsection
