@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="mb-5 text-center">
        <h1 class="fw-bold">Dashboard Admin</h1>
        <p class="text-muted">
            Selamat datang, <b>{{ Auth::user()->name }}</b> 👋
        </p>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4">
        <!-- Total User -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 text-primary mb-2">👤</div>
                    <h5 class="fw-bold">Total User</h5>
                    <p class="text-muted fs-5">{{ \App\Models\User::count() }}</p>
                </div>
            </div>
        </div>

        <!-- Total Karyawan -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 text-success mb-2">👨‍💼</div>
                    <h5 class="fw-bold">Total Karyawan</h5>
                    <p class="text-muted fs-5">{{ \App\Models\Karyawan::count() }}</p>
                </div>
            </div>
        </div>

        <!-- Total Absensi Hari Ini -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <div class="display-4 text-warning mb-2">⏰</div>
                    <h5 class="fw-bold">Absensi Hari Ini</h5>
                    <p class="text-muted fs-5">
                        {{ \App\Models\Absensi::whereDate('tanggal', today())->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Kehadiran Mingguan -->
    <div class="card shadow-sm mt-5">
        <div class="card-header">
            <h5 class="mb-0">📊 Statistik Kehadiran Mingguan</h5>
        </div>
        <div class="card-body">
            <div style="width: 100%; height: 300px;">
                <canvas id="absensiChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Ringkasan Sistem -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">📌 Ringkasan Sistem</h5>
                    <p class="text-muted">
                        Sistem absensi ini mempermudah pengelolaan <b>data user</b>, <b>data karyawan</b>, 
                        serta <b>rekap absensi</b>. Gunakan menu di sidebar untuk mengelola data lebih detail.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('absensiChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json(
                collect(range(0, 6))
                    ->map(fn($i) => now()->subDays($i)->format('d M'))
                    ->reverse()
                    ->values()
            ),
            datasets: [{
                label: 'Jumlah Kehadiran',
                data: @json(
                    collect(range(0, 6))
                        ->map(fn($i) => \App\Models\Absensi::whereDate('tanggal', now()->subDays($i))->count())
                        ->reverse()
                        ->values()
                ),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // supaya bisa atur tinggi custom
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
