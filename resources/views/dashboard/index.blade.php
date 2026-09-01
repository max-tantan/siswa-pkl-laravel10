@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num stat-num--yellow">{{ $totalPerusahaan }}</div>
            <div class="stat-label">Total Perusahaan</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--blue">{{ $totalSiswa }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--green">{{ $siswaAktif }}</div>
            <div class="stat-label">Siswa PKL Aktif</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--red">{{ $totalKompetensi }}</div>
            <div class="stat-label">Total Kompetensi</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h1>Dashboard</h1>
                <p class="muted">Statistik keseluruhan program PKL.</p>
            </div>
        </div>

        <div class="chart-grid">
            <div class="chart-box">
                <h2>Siswa per Perusahaan</h2>
                <canvas id="chartPerusahaan" height="260"></canvas>
            </div>

            <div class="chart-box">
                <h2>Kompetensi per Kategori</h2>
                <canvas id="chartKategori" height="260"></canvas>
            </div>

            <div class="chart-box chart-box--full">
                <h2>Siswa per Kelas</h2>
                <canvas id="chartKelas" height="220"></canvas>
            </div>
        </div>
    </div>

    <style>
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
        }

        .chart-box {
            border: 3px solid var(--ink);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: 20px;
            background: #fff;
        }

        .chart-box h2 {
            font-family: "Space Grotesk", sans-serif;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }

        .chart-box--full {
            grid-column: 1 / -1;
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ink = '#111111';
        const yellow = '#FDE047';
        const blue = '#3B82F6';
        const green = '#22C55E';
        const red = '#EF4444';
        const muted = '#6B7280';

        function neoStyle(ctx) {
            const chart = ctx.chart;
            chart.canvas.style.background = '#fff';
            return {
                plugins: {
                    legend: {
                        labels: {
                            color: ink,
                            font: { family: 'Space Grotesk', weight: '700' }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: ink,
                            font: { family: 'Space Grotesk', weight: '700', size: 11 }
                        },
                        grid: { color: '#e5dcc3' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: ink,
                            font: { family: 'Space Grotesk', weight: '700', size: 11 },
                            stepSize: 1
                        },
                        grid: { color: '#e5dcc3' }
                    }
                }
            };
        }

        const perusahaanLabels = @json($siswaPerPerusahaan->pluck('nama_perusahaan')->map(fn($n) => \Illuminate\Support\Str::limit($n, 14)));
        const perusahaanData = @json($siswaPerPerusahaan->pluck('siswa_count'));

        new Chart(document.getElementById('chartPerusahaan'), {
            type: 'bar',
            data: {
                labels: perusahaanLabels,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: perusahaanData,
                    backgroundColor: blue,
                    borderColor: ink,
                    borderWidth: 3,
                    borderRadius: 6
                }]
            },
            options: neoStyle
        });

        const kategoriLabels = @json($kompetensiPerKategori->pluck('label'));
        const kategoriData = @json($kompetensiPerKategori->pluck('total'));
        const kategoriColors = @json($kompetensiPerKategori->pluck('warna'));

        new Chart(document.getElementById('chartKategori'), {
            type: 'pie',
            data: {
                labels: kategoriLabels,
                datasets: [{
                    data: kategoriData,
                    backgroundColor: kategoriColors,
                    borderColor: ink,
                    borderWidth: 3
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: ink,
                            font: { family: 'Space Grotesk', weight: '700' }
                        }
                    }
                }
            }
        });

        const kelasLabels = @json($siswaPerKelas->pluck('kelas'));
        const kelasData = @json($siswaPerKelas->pluck('total'));

        new Chart(document.getElementById('chartKelas'), {
            type: 'bar',
            data: {
                labels: kelasLabels,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: kelasData,
                    backgroundColor: yellow,
                    borderColor: ink,
                    borderWidth: 3,
                    borderRadius: 6
                }]
            },
            options: neoStyle
        });
    </script>
@endsection
