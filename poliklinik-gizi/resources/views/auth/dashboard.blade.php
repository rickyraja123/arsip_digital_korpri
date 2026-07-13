@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<div class="container my-5">
    <div class="row">
        {{-- Bagian Kiri (Utama) --}}
        <div class="col-md-8">
            <h1 class="mb-4">Selamat Datang, {{ Auth::user()->name }}</h1>
            <p>Ini adalah halaman dashboard Anda.</p>

            <form method="GET" action="{{ route('dashboard') }}">
    <div class="row mb-4">

        <div class="col-md-3">
            <select name="bulan" class="form-select">
                <option value="">Semua Bulan</option>

                @for($i=1;$i<=12;$i++)
                    <option value="{{ $i }}"
                        {{ request('bulan') == $i ? 'selected' : '' }}>
                        {{ date('F', mktime(0,0,0,$i,1)) }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-3">
            <select name="tahun" class="form-select">
                <option value="">Semua Tahun</option>

                @for($y=date('Y');$y>=2024;$y--)
                    <option value="{{ $y }}"
                        {{ request('tahun') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
        </div>

    </div>
</form>

            {{-- Tombol menuju daftar pasien --}}
            <div class="d-flex justify-content-start gap-2 mb-3">

            <a href="{{ route('pasien.index') }}" class="btn btn-primary">
                Tambah Pasien
            </a>

            <a href="{{ route('poli_anak.index') }}" class="btn btn-success">
                Poli Anak
            </a>

            <a href="{{ route('poligigi.index') }}" class="btn btn-success">
                Poli Gigi
            </a>

            <a href="{{ route('poli-kia.index') }}" class="btn btn-success">
                Poli KIA
            </a>

            <a href="{{ route('backup.database') }}"
            class="btn btn-warning">
                Backup Database
            </a>

            <a href="{{ route('recovery.form') }}"
            class="btn btn-danger">
                Recovery Database
            </a>

        </div>

            {{-- Statistik Ringkas --}}
            <div class="row mb-4">

            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Total Pasien</h5>
                        <h3>{{ $totalPasien }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Laki-laki</h5>
                        <h3>{{ $pasienLaki }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Perempuan</h5>
                        <h3>{{ $pasienPerempuan }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5>Total Kunjungan</h5>
                        <h3>
                            {{ $totalPoliAnak + $totalPoliGigi + $totalPoliKia }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">

            <div class="col-md-4">
                <div class="card border-primary shadow-sm">
                    <div class="card-body text-center">
                        <h5>Poli Anak</h5>
                        <h2>{{ $totalPoliAnak }}</h2>
                        <small>Total Data</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-danger shadow-sm">
                    <div class="card-body text-center">
                        <h5>Poli Gigi</h5>
                        <h2>{{ $totalPoliGigi }}</h2>
                        <small>Total Data</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-success shadow-sm">
                    <div class="card-body text-center">
                        <h5>Poli KIA</h5>
                        <h2>{{ $totalPoliKia }}</h2>
                        <small>Total Data</small>
                    </div>
                </div>
            </div>
        </div>
            {{-- Grafik Pasien per Bulan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Statistik Pasien per Bulan</h5>
                    <canvas id="pasienChart" height="150"></canvas>
                </div>
            </div>

            {{-- Grafik Pie Laki-laki vs Perempuan --}}
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Distribusi Jenis Kelamin</h5>
                    <div style="width:250px; height:250px; margin:auto;">
                        <canvas id="genderChart"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- Bagian Kanan (Recent Activity) --}}
        <div class="col-md-4">
            <h4 class="mb-3">Aktivitas Terbaru</h4>
            <div class="list-group" style="max-height: 400px; overflow-y: auto;">
                @forelse($activities as $activity)
                    <div class="list-group-item">
                        <small class="text-muted">
                            @if($activity->created_at)
                                {{ $activity->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                            @else
                                -
                            @endif
                        </small>
                        <p class="mb-1"><strong>{{ $activity->activity_name }}</strong></p>
                        <p class="mb-0">{{ $activity->description }}</p>
                    </div>
                @empty
                    <div class="list-group-item text-muted">
                        Belum ada aktivitas terbaru
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Script Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    // =========================
    // LINE CHART MULTI POLI
    // =========================
    const ctx = document.getElementById('pasienChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: @json($bulanLabels),

            datasets: [

                {
                    label: 'Poli Anak',
                    data: @json($jumlahPoliAnak),
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false
                },

                {
                    label: 'Poli Gigi',
                    data: @json($jumlahPoliGigi),
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false
                },

                {
                    label: 'Poli KIA',
                    data: @json($jumlahPoliKia),
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: false
                }

            ]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    position: 'top'
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // =========================
    // PIE CHART GENDER
    // =========================
    const ctxPie = document.getElementById('genderChart').getContext('2d');

    new Chart(ctxPie, {
        type: 'pie',

        data: {
            labels: ['Laki-laki', 'Perempuan'],

            datasets: [{
                data: [{{ $pasienLaki }}, {{ $pasienPerempuan }}],

                backgroundColor: [
                    'rgba(54,162,235,0.7)',
                    'rgba(255,99,132,0.7)'
                ],

                borderColor: [
                    'rgba(54,162,235,1)',
                    'rgba(255,99,132,1)'
                ],

                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

</script>
@endsection