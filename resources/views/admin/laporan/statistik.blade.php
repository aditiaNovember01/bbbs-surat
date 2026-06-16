@extends('admin.layouts.app')

@section('title', 'Laporan Statistik')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Dashboard Statistik</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Statistik Utama -->
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3>{{ \App\Models\Surat::count() }}</h3>
                                    <p>Total Surat</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-success">
                                <div class="inner">
                                    <h3>{{ \App\Models\User::count() }}</h3>
                                    <p>Total Pengguna</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ \App\Models\TemplateSurat::count() }}</h3>
                                    <p>Template Surat</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ \App\Models\Surat::whereDate('created_at', today())->count() }}</h3>
                                    <p>Surat Hari Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Peran -->
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-user-shield"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Admin</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\User::where('role', 'admin')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-user"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Wali Nagari</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\User::where('role', 'wali')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Surat Selesai</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\Surat::whereNotNull('file_surat')->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Surat Draft</span>
                                    <span
                                        class="info-box-number">{{ \App\Models\Surat::whereNull('file_surat')->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Statistik -->
    <div class="row">
        <!-- Grafik Surat Bulanan -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik Surat Bulanan ({{ date('Y') }})</h3>
                </div>
                <div class="card-body">
                    <canvas id="suratBulananChart"
                        style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik Jenis Surat -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Distribusi Jenis Surat</h3>
                </div>
                <div class="card-body">
                    <canvas id="jenisSuratChart"
                        style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Grafik Aktivitas Pengguna -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Aktivitas Pengguna</h3>
                </div>
                <div class="card-body">
                    <canvas id="aktivitasPenggunaChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik Tren Harian -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tren Surat 7 Hari Terakhir</h3>
                </div>
                <div class="card-body">
                    <canvas id="trenHarianChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Statistik Detail -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Top 5 Pengguna Aktif</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Peran</th>
                                    <th>Jumlah Surat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $topUsers = \App\Models\User::withCount('surat')
                                        ->orderBy('surat_count', 'desc')
                                        ->take(5)
                                        ->get();
                                @endphp
                                @foreach ($topUsers as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $user->nama }}</td>
                                        <td>
                                            @if ($user->role == 'admin')
                                                <span class="badge badge-danger">Admin</span>
                                            @else
                                                <span class="badge badge-info">Wali Nagari</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->surat_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik Jenis Surat</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Jenis Surat</th>
                                    <th>Jumlah</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalSurat = \App\Models\Surat::count();
                                    $jenisSuratStats = \App\Models\TemplateSurat::get()
                                        ->map(function ($template) use ($totalSurat) {
                                            $count = \App\Models\Surat::where(
                                                'jenis_surat',
                                                $template->jenis_surat,
                                            )->count();
                                            $percentage = $totalSurat > 0 ? round(($count / $totalSurat) * 100, 1) : 0;
                                            return [
                                                'jenis_surat' => $template->jenis_surat,
                                                'count' => $count,
                                                'percentage' => $percentage,
                                            ];
                                        })
                                        ->sortByDesc('count');
                                @endphp
                                @foreach ($jenisSuratStats as $stat)
                                    <tr>
                                        <td>{{ $stat['jenis_surat'] }}</td>
                                        <td>{{ $stat['count'] }}</td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar" style="width: {{ $stat['percentage'] }}%">
                                                    {{ $stat['percentage'] }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        @media print {

            .card-tools,
            .btn {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }

        .info-box {
            display: flex;
            min-height: 80px;
            background: #fff;
            width: 100%;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            border-radius: 0.25rem;
            margin-bottom: 10px;
        }

        .info-box-icon {
            border-radius: 0.25rem 0 0 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.875rem;
            font-weight: 700;
            text-align: center;
            text-shadow: 0 0 1px rgba(0, 0, 0, .2);
            width: 70px;
            color: #fff;
        }

        .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.8;
            flex: 1;
            padding: 0 10px;
        }

        .info-box-text {
            display: block;
            font-size: 0.875rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-box-number {
            display: block;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .progress {
            height: 20px;
        }

        .progress-bar {
            line-height: 20px;
            font-size: 12px;
        }
    </style>
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Data untuk grafik
            var bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
            var dataBulanan = {!! json_encode(
                \App\Models\Surat::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')->whereYear('created_at', date('Y'))->groupBy('bulan')->pluck('total', 'bulan')->toArray(),
            ) !!};

            var dataBulananArray = [];
            for (var i = 1; i <= 12; i++) {
                dataBulananArray.push(dataBulanan[i] || 0);
            }

            // Grafik Surat Bulanan
            var suratBulananCtx = document.getElementById('suratBulananChart').getContext('2d');
            var suratBulananChart = new Chart(suratBulananCtx, {
                type: 'line',
                data: {
                    labels: bulanLabels,
                    datasets: [{
                        label: 'Jumlah Surat',
                        data: dataBulananArray,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Grafik Jenis Surat
            var jenisSuratCtx = document.getElementById('jenisSuratChart').getContext('2d');
            var jenisSuratChart = new Chart(jenisSuratCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(\App\Models\TemplateSurat::pluck('jenis_surat')) !!},
                    datasets: [{
                        data: {!! json_encode(
                            \App\Models\TemplateSurat::get()->map(function ($template) {
                                return \App\Models\Surat::where('jenis_surat', $template->jenis_surat)->count();
                            }),
                        ) !!},
                        backgroundColor: [
                            '#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc',
                            '#d2d6de', '#6c757d', '#28a745', '#17a2b8', '#ffc107'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Grafik Aktivitas Pengguna
            var aktivitasPenggunaCtx = document.getElementById('aktivitasPenggunaChart').getContext('2d');
            var aktivitasPenggunaChart = new Chart(aktivitasPenggunaCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(\App\Models\User::pluck('nama')) !!},
                    datasets: [{
                        label: 'Jumlah Surat',
                        data: {!! json_encode(
                            \App\Models\User::get()->map(function ($user) {
                                return $user->surat()->count();
                            }),
                        ) !!},
                        backgroundColor: 'rgba(60,141,188,0.9)',
                        borderColor: 'rgba(60,141,188,0.8)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Grafik Tren Harian
            var trenHarianCtx = document.getElementById('trenHarianChart').getContext('2d');
            var trenHarianChart = new Chart(trenHarianCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(
                        collect(range(6, 0))->map(function ($day) {
                            return now()->subDays($day)->format('d/m');
                        }),
                    ) !!},
                    datasets: [{
                        label: 'Jumlah Surat',
                        data: {!! json_encode(
                            collect(range(6, 0))->map(function ($day) {
                                return \App\Models\Surat::whereDate('created_at', now()->subDays($day))->count();
                            }),
                        ) !!},
                        backgroundColor: 'rgba(255, 99, 132, 0.8)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
@endpush
