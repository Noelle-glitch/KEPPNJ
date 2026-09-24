@extends('layouts.app')

@section('title', 'Dashboard KEP')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Tentang KEP</span>
                <span aria-hidden="true">/</span>
                <span>Dashboard KEP</span>
            </p>
            <h1 class="page-title">Dashboard KEP</h1>
            <p class="page-lead">
                Statistik kinerja Komite Etik Penelitian dalam memproses pengajuan kaji etik.
            </p>
        </div>
    </section>

    {{-- ===== KARTU STATISTIK ===== --}}
    <section class="dash-section">
        <div class="shell">
            <ul class="stat-grid">
                @foreach ($stats as $stat)
                    <li class="stat-card" data-stat-card data-count="{{ $stat['value'] }}">
                        <span class="stat-value" data-stat-value>0</span>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <span class="stat-note">{{ $stat['note'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ===== GRAFIK TREN + BREAKDOWN KATEGORI ===== --}}
    <section class="dash-section">
        <div class="shell dash-grid">

            <div class="dash-card dash-card--wide">
                <h2 class="dash-card-title">Tren Pengajuan (12 Bulan Terakhir)</h2>
                <canvas id="trendChart" height="110"></canvas>
            </div>

            <div class="dash-card">
                <h2 class="dash-card-title">Berdasarkan Kategori</h2>
                <canvas id="categoryChart" height="180"></canvas>
            </div>

        </div>
    </section>

    {{-- ===== RATA-RATA WAKTU PROSES ===== --}}
    <section class="dash-section">
        <div class="shell">
            <div class="dash-highlight">
                <div>
                    <span class="dash-highlight-value">{{ $avgProcessDays }}</span>
                    <span class="dash-highlight-unit">hari</span>
                </div>
                <p>Rata-rata waktu proses pengajuan dari pengajuan hingga terbit Ethical Clearance</p>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Grafik garis tren bulanan
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: @json($trend['labels']),
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: @json($trend['values']),
                    borderColor: '#1e3a8a',
                    backgroundColor: 'rgba(30, 58, 138, 0.08)',
                    tension: 0.35,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#1e3a8a',
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });

        // Grafik donat breakdown kategori
        new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: {
                labels: @json(collect($categoryBreakdown)->pluck('label')),
                datasets: [{
                    data: @json(collect($categoryBreakdown)->pluck('value')),
                    backgroundColor: ['#3a9dc0', '#1e3a8a', '#0e9f6e'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 12 } } }
                }
            }
        });

        // Animasi angka naik pada kartu statistik
        document.querySelectorAll('[data-stat-card]').forEach(function (card) {
            var target = parseInt(card.getAttribute('data-count'), 10) || 0;
            var el = card.querySelector('[data-stat-value]');
            var current = 0;
            var step = Math.max(1, Math.ceil(target / 40));

            var timer = setInterval(function () {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                el.textContent = current;
            }, 25);
        });

    });
</script>
@endpush