@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
            <div class="card-body text-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">Selamat Datang, {{ Auth::user()->nama }}! 👋</h2>
                        <p class="mb-0 opacity-75">Kelola sistem surat menyurat Nagari Barung Barung Belantai Selatan dengan mudah dan efisien.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex justify-content-end">
                            <div class="bg-white bg-opacity-20 rounded-3 p-3">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                        </div>
                        <small class="opacity-75">{{ now()->format('l, d F Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stats-number">{{ App\Models\Surat::count() }}</div>
            <div class="stats-label">Total Surat</div>
            <div class="mt-3">
                <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-eye me-1"></i>Lihat Detail
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stats-number">{{ App\Models\Surat::whereDate('created_at', today())->count() }}</div>
            <div class="stats-label">Surat Hari Ini</div>
            <div class="mt-3">
                <a href="{{ route('admin.surat.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus me-1"></i>Buat Surat
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-number">{{ App\Models\User::count() }}</div>
            <div class="stats-label">Total Pengguna</div>
            <div class="mt-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-users-cog me-1"></i>Kelola
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="stats-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stats-number">{{ App\Models\TemplateSurat::count() }}</div>
            <div class="stats-label">Template Surat</div>
            <div class="mt-3">
                <a href="{{ route('admin.template-surat.index') }}" class="btn btn-sm btn-info">
                    <i class="fas fa-cog me-1"></i>Template
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Row -->
<div class="row">
    <!-- Recent Letters -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope-open-text me-2 text-primary"></i>
                    Surat Terbaru
                </h5>
                <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-arrow-right me-1"></i>Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="border-0">Nama Pemohon</th>
                                <th class="border-0">Jenis Surat</th>
                                <th class="border-0">Tanggal</th>
                                <th class="border-0">Status</th>
                                <th class="border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(App\Models\Surat::latest()->take(5)->get() as $surat)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $surat->nama_pemohon }}</div>
                                            <small class="text-muted">{{ $surat->nik ?? 'NIK tidak tersedia' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        {{ $surat->jenis_surat }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $surat->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $surat->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Selesai
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.surat.show', $surat->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.surat.edit', $surat->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.surat.print', $surat->id) }}" class="btn btn-sm btn-outline-success" title="Cetak" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <div>Belum ada surat yang dibuat</div>
                                        <a href="{{ route('admin.surat.create') }}" class="btn btn-primary mt-3">
                                            <i class="fas fa-plus me-2"></i>Buat Surat Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Timeline -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2 text-success"></i>
                    Aktivitas Terbaru
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse(App\Models\Surat::latest()->take(5)->get() as $index => $surat)
                    <div class="timeline-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="timeline-marker">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <h6 class="mb-1">Surat Baru Dibuat</h6>
                                <small class="text-muted">{{ $surat->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="timeline-body">
                                <p class="mb-1">{{ $surat->nama_pemohon }} mengajukan {{ $surat->jenis_surat }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ Str::limit($surat->alamat, 30) }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <i class="fas fa-history fa-2x text-muted opacity-50 mb-3"></i>
                        <p class="text-muted mb-0">Belum ada aktivitas</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <!-- Monthly Statistics -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2 text-info"></i>
                    Statistik Surat Bulanan
                </h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- Letter Types Distribution -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2 text-warning"></i>
                    Jenis Surat
                </h5>
            </div>
            <div class="card-body">
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt me-2 text-danger"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.surat.create') }}" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-plus-circle fa-2x mb-2 d-block"></i>
                            <div class="fw-semibold">Buat Surat Baru</div>
                            <small class="opacity-75">Buat surat keterangan</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.template-surat.create') }}" class="btn btn-success w-100 py-3">
                            <i class="fas fa-file-plus fa-2x mb-2 d-block"></i>
                            <div class="fw-semibold">Template Baru</div>
                            <small class="opacity-75">Buat template surat</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-warning w-100 py-3">
                            <i class="fas fa-user-plus fa-2x mb-2 d-block"></i>
                            <div class="fw-semibold">Tambah Pengguna</div>
                            <small class="opacity-75">Daftarkan pengguna baru</small>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.laporan.surat') }}" class="btn btn-info w-100 py-3">
                            <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                            <div class="fw-semibold">Lihat Laporan</div>
                            <small class="opacity-75">Analisis dan statistik</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
    .avatar-sm {
        width: 40px;
        height: 40px;
    }

    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #667eea, #764ba2);
        opacity: 0.3;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }

    .timeline-marker {
        position: absolute;
        left: -2rem;
        top: 0;
        width: 2rem;
        height: 2rem;
        background: white;
        border: 3px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        color: #718096;
        transition: all 0.3s ease;
    }

    .timeline-item.active .timeline-marker {
        border-color: #667eea;
        background: #667eea;
        color: white;
        transform: scale(1.1);
    }

    .timeline-content {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1rem;
        border-left: 3px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .timeline-item.active .timeline-content {
        border-left-color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }

    .timeline-header h6 {
        color: #2d3748;
        font-weight: 600;
    }

    .timeline-body p {
        color: #4a5568;
        font-size: 0.9rem;
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Chart
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Jumlah Surat',
                data: [12, 19, 8, 15, 12, 18, 25, 22, 30, 28, 35, 32],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#718096'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#718096'
                    }
                }
            },
            elements: {
                point: {
                    hoverBackgroundColor: '#667eea'
                }
            }
        }
    });

    // Type Distribution Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Surat Keterangan Miskin', 'Surat Keterangan Domisili', 'Surat Keterangan Usaha', 'Surat Keterangan Tidak Mampu'],
            datasets: [{
                data: [30, 25, 20, 25],
                backgroundColor: [
                    '#667eea',
                    '#4facfe',
                    '#fa709a',
                    '#a8edea'
                ],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Add animation to stats cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.stats-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
});
</script>
@endpush