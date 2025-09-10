@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2 class="fw-bold text-primary">Dashboard</h2>
            <h2>Selamat datang, <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->username }})</h2>
            <p class="text-muted">
                Ringkasan IDP Karyawan (
                    {{ \Carbon\Carbon::createFromDate($tahun, (int)$bulan, 1)->translatedFormat('F') }} {{ $tahun }}
                )
            </p>
        </div>
        {{-- Filter --}}
        <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap gap-2 filter-form">
            <select name="bulan" class="form-select shadow-sm">
                @for ($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate($tahun, $i, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="tahun" class="form-select shadow-sm">
                @for ($i = now()->year; $i >= now()->year - 5; $i--)
                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-gradient shadow-sm">
                <i class="fa-solid fa-filter me-1"></i> Filter
            </button>
        </form>
    </div>

    {{-- Statistik Utama --}}
    <div class="row g-4 mb-5">
        @php
            $stats = [
                ['icon'=>'fa-users','label'=>'Total Karyawan','value'=>$totalKaryawan,'bg'=>'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'],
                ['icon'=>'fa-book','label'=>'Total Kompetensi','value'=>$totalKompetensi,'bg'=>'linear-gradient(135deg, #ff6a00 0%, #ee0979 100%)'],
                ['icon'=>'fa-layer-group','label'=>'Job Stream','value'=>$totalJobStream,'bg'=>'linear-gradient(135deg, #00c6ff 0%, #0072ff 100%)'],
            ];
        @endphp
        @foreach($stats as $stat)
        <div class="col-md-4">
            <div class="card shadow border-0 text-center py-4 rounded-4 stat-card" style="background: {{ $stat['bg'] }}; color:#fff;">
                <i class="fa-solid {{ $stat['icon'] }} fa-3x mb-3"></i>
                <h6 class="mb-2">{{ $stat['label'] }}</h6>
                <h3 class="fw-bold">{{ $stat['value'] }}</h3>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Status Rekomendasi --}}
    <div class="row g-4 mb-5">
        @php
            $statusCards = [
                ['icon'=>'fa-check-circle','label'=>'Ready','value'=>$readyNow,'bg'=>'#28a745','color'=>'#fff'],
                ['icon'=>'fa-exclamation-circle','label'=>'Ready With Development','value'=>$readyWithDev,'bg'=>'#ffc107','color'=>'#212529'],
                ['icon'=>'fa-times-circle','label'=>'Not Ready Yet','value'=>$notReady,'bg'=>'#dc3545','color'=>'#fff'],
            ];
        @endphp
        @foreach($statusCards as $status)
        <div class="col-md-4">
            <div class="card shadow border-0 text-center py-3 rounded-4 stat-card" style="background-color: {{ $status['bg'] }}; color: {{ $status['color'] }};">
                <i class="fa-solid {{ $status['icon'] }} fa-2x mb-2"></i>
                <h6 class="fw-semibold">{{ $status['label'] }}</h6>
                <h3 class="fw-bold">{{ $status['value'] }}</h3>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Grafik Modern --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow border-0 p-4 rounded-4 chart-card">
                <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-chart-bar me-2"></i>Karyawan per Departemen</h6>
                <canvas id="departemenChart" height="300"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow border-0 p-4 rounded-4 chart-card">
                <h6 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-chart-pie me-2"></i>Kompetensi per Jenis</h6>
                <canvas id="kompetensiChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Chart JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const departemenLabels = @json($karyawanPerDepartemen->keys());
const departemenData   = @json($karyawanPerDepartemen->values());
const kompetensiLabels = @json($kompetensiPerJenis->keys());
const kompetensiData   = @json($kompetensiPerJenis->values());

// Horizontal Bar Chart
new Chart(document.getElementById('departemenChart'), {
    type: 'bar',
    data: {
        labels: departemenLabels,
        datasets: [{
            label: 'Jumlah Karyawan',
            data: departemenData,
            backgroundColor: '#2575fc',
            borderRadius: 8
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { precision:0 } } }
    }
});

// Doughnut Chart Kompetensi
new Chart(document.getElementById('kompetensiChart'), {
    type: 'doughnut',
    data: {
        labels: kompetensiLabels,
        datasets: [{
            label: 'Kompetensi',
            data: kompetensiData,
            backgroundColor: [
                '#ff6384', '#ff9f40', '#ffcd56', '#4bc0c0', '#36a2eb', '#9966ff'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { 
            legend: { 
                position: 'bottom',
                labels: { boxWidth: 20, padding: 15 }
            } 
        }
    }
});
</script>

<style>
/* General Styling */
body {
    background-color: #f8faff;
    font-family: 'Poppins', sans-serif;
}
h2.fw-bold {
    color: #2c3e50;
}
.filter-form select, .filter-form button {
    border-radius: 8px;
    font-size: 0.9rem;
}
.btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: #fff;
    transition: all 0.3s ease;
}
.btn-gradient:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

/* Stat Cards */
.card h6 { font-weight: 600; margin-bottom: 6px; }
.card h3 { font-size: 1.9rem; margin:0; }
.stat-card { transition: all 0.3s ease; cursor: pointer; border-radius: 16px; }
.stat-card:hover { 
    transform: translateY(-6px) scale(1.02); 
    box-shadow: 0 12px 24px rgba(0,0,0,0.2); 
}

/* Chart Cards */
.chart-card {
    border-radius: 16px;
    transition: all 0.3s ease;
}
.chart-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}

/* ChartJS tweak */
canvas {
    max-height: 280px;
}
</style>
@endsection

