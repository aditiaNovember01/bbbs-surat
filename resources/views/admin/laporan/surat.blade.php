@extends('admin.layouts.app')

@section('title', 'Laporan Surat')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Laporan Surat</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak Laporan
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('admin.laporan.surat') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-2">
                                <label>Dari Tanggal:</label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label>Sampai Tanggal:</label>
                                <input type="date" name="end_date" class="form-control"
                                    value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-2">
                                <label>Jenis Surat:</label>
                                <select name="jenis_surat" class="form-control">
                                    <option value="">Semua Jenis</option>
                                    @foreach (\App\Models\TemplateSurat::pluck('jenis_surat', 'jenis_surat') as $jenis)
                                        <option value="{{ $jenis }}"
                                            {{ request('jenis_surat') == $jenis ? 'selected' : '' }}>
                                            {{ $jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Pengguna:</label>
                                <select name="user_id" class="form-control">
                                    <option value="">Semua Pengguna</option>
                                    @foreach (\App\Models\User::all() as $user)
                                        <option value="{{ $user->id }}"
                                            {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-info btn-block">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <a href="{{ route('admin.laporan.surat') }}" class="btn btn-secondary btn-block">
                                    <i class="fas fa-refresh"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Statistik -->
                    <div class="row mb-3">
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
                                    <h3>{{ \App\Models\Surat::whereDate('created_at', today())->count() }}</h3>
                                    <p>Surat Hari Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3>{{ \App\Models\Surat::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}
                                    </h3>
                                    <p>Surat Minggu Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-week"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3>{{ \App\Models\Surat::whereMonth('created_at', now()->month)->count() }}</h3>
                                    <p>Surat Bulan Ini</p>
                                </div>
                                <div class="icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabel Laporan -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nomor Surat</th>
                                    <th>Jenis Surat</th>
                                    <th>Nama Pemohon</th>
                                    <th>NIK</th>
                                    <th>Pengguna</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $surat = \App\Models\Surat::with('pengguna');

                                    if (request('start_date')) {
                                        $surat = $surat->whereDate('created_at', '>=', request('start_date'));
                                    }
                                    if (request('end_date')) {
                                        $surat = $surat->whereDate('created_at', '<=', request('end_date'));
                                    }
                                    if (request('jenis_surat')) {
                                        $surat = $surat->where('jenis_surat', request('jenis_surat'));
                                    }
                                    if (request('user_id')) {
                                        $surat = $surat->where('id_pengguna', request('user_id'));
                                    }

                                    $surat = $surat->latest()->paginate(20);
                                @endphp

                                @forelse($surat as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 + ($surat->currentPage() - 1) * $surat->perPage() }}</td>
                                        <td>SKM/{{ $item->id }}/{{ $item->created_at->format('Y') }}</td>
                                        <td>{{ $item->jenis_surat }}</td>
                                        <td>{{ $item->nama_pemohon }}</td>
                                        <td>{{ $item->nik ?: '-' }}</td>
                                        <td>{{ $item->pengguna->nama }}</td>
                                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if ($item->file_surat)
                                                <span class="badge badge-success">Selesai</span>
                                            @else
                                                <span class="badge badge-warning">Draft</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data surat</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $surat->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Statistik -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik per Jenis Surat</h3>
                </div>
                <div class="card-body">
                    <canvas id="jenisSuratChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statistik per Pengguna</h3>
                </div>
                <div class="card-body">
                    <canvas id="penggunaChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        @media print {

            .card-tools,
            .btn,
            form {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }

        .table th {
            background-color: #f4f6f9;
        }
    </style>
@endpush

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Chart Jenis Surat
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

            // Chart Pengguna
            var penggunaCtx = document.getElementById('penggunaChart').getContext('2d');
            var penggunaChart = new Chart(penggunaCtx, {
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
        });
    </script>
@endpush
