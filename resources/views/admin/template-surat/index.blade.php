@extends('admin.layouts.app')

@section('title', 'Template Surat')

@section('breadcrumb')
    <li class="breadcrumb-item active">Template Surat</li>
@endsection

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
            <div class="card-body text-dark py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2 fw-bold">
                            <i class="fas fa-file-code me-2"></i>
                            Template Surat Keterangan
                        </h3>
                        <p class="mb-0 opacity-75">Kelola template HTML untuk berbagai jenis surat keterangan</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.template-surat.create') }}" class="btn btn-dark btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Template
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-file-code text-primary fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Total Template</div>
                        <div class="fs-4 fw-bold text-dark">{{ $templates->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-check-circle text-success fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Template Aktif</div>
                        <div class="fs-4 fw-bold text-dark">{{ $templates->where('status', 'aktif')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-envelope text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Surat Dibuat</div>
                        <div class="fs-4 fw-bold text-dark">{{ App\Models\Surat::count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-day text-info fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Hari Ini</div>
                        <div class="fs-4 fw-bold text-dark">{{ App\Models\Surat::whereDate('created_at', today())->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="mb-0 fw-semibold">
                            <i class="fas fa-list me-2 text-primary"></i>
                            Daftar Template Surat
                        </h5>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                                <i class="fas fa-print me-1"></i>Cetak
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @if($templates->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4 py-3 fw-semibold">#</th>
                                <th class="border-0 py-3 fw-semibold">Jenis Surat</th>
                                <th class="border-0 py-3 fw-semibold">Tanggal Dibuat</th>
                                <th class="border-0 py-3 fw-semibold">Penggunaan</th>
                                <th class="border-0 py-3 fw-semibold">Status</th>
                                <th class="border-0 py-3 fw-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $index => $template)
                            <tr class="border-bottom">
                                <td class="px-4 py-3">
                                    <div class="fw-semibold text-primary">
                                        {{ $index + 1 + ($templates->currentPage() - 1) * $templates->perPage() }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-file-alt text-info"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $template->jenis_surat }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-code me-1"></i>
                                                Template HTML
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $template->dibuat_pada->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $template->dibuat_pada->format('H:i') }}</small>
                                </td>
                                <td class="py-3">
                                    @php
                                        $suratCount = \App\Models\Surat::where('jenis_surat', $template->jenis_surat)->count();
                                    @endphp
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                            <div class="progress-bar bg-info" 
                                                 style="width: {{ $suratCount > 0 ? min(($suratCount / 10) * 100, 100) : 0 }}%"></div>
                                        </div>
                                        <span class="badge bg-info bg-opacity-10 text-info px-2 py-1">
                                            {{ $suratCount }} surat
                                        </span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    @if($suratCount > 0)
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                            <i class="fas fa-clock me-1"></i>
                                            Belum Digunakan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.template-surat.preview', $template->id) }}" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Preview Template"
                                           target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.template-surat.show', $template->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Detail Template">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                        <a href="{{ route('admin.template-surat.edit', $template->id) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Edit Template">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($suratCount == 0)
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Hapus Template"
                                                    onclick="deleteTemplate({{ $template->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary" 
                                                    disabled 
                                                    title="Tidak dapat dihapus karena masih digunakan">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($templates->hasPages())
                <div class="card-footer bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Menampilkan {{ $templates->firstItem() }} - {{ $templates->lastItem() }} dari {{ $templates->total() }} template
                            </small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $templates->links() }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-file-code fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum Ada Template</h5>
                    <p class="text-muted mb-4">
                        Belum ada template surat yang dibuat. Mulai buat template pertama Anda.
                    </p>
                    <a href="{{ route('admin.template-surat.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>
                        Buat Template Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-info-circle me-2 text-info"></i>
                    Informasi Template
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-lightbulb text-info fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-2">Tentang Template</h6>
                            <ul class="mb-0 small">
                                <li>Template berisi format HTML untuk surat</li>
                                <li>Gunakan placeholder seperti [NAMA_PEMOHON], [NIK], dll</li>
                                <li>Template yang sudah digunakan tidak bisa dihapus</li>
                                <li>Preview template dengan data dummy tersedia</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-code me-2 text-success"></i>
                    Placeholder Tersedia
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <td><code class="text-primary">[NAMA_PEMOHON]</code></td>
                                <td class="small text-muted">Nama lengkap pemohon</td>
                            </tr>
                            <tr>
                                <td><code class="text-primary">[NIK]</code></td>
                                <td class="small text-muted">Nomor Induk Kependudukan</td>
                            </tr>
                            <tr>
                                <td><code class="text-primary">[ALAMAT]</code></td>
                                <td class="small text-muted">Alamat lengkap pemohon</td>
                            </tr>
                            <tr>
                                <td><code class="text-primary">[KETERANGAN_TAMBAHAN]</code></td>
                                <td class="small text-muted">Keterangan tambahan surat</td>
                            </tr>
                            <tr>
                                <td><code class="text-primary">[TANGGAL SURAT]</code></td>
                                <td class="small text-muted">Tanggal pembuatan surat</td>
                            </tr>
                            <tr>
                                <td><code class="text-primary">[NOMOR SURAT]</code></td>
                                <td class="small text-muted">Nomor surat otomatis</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Apakah Anda yakin ingin menghapus template ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </form>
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

    .table tbody tr:hover {
        background-color: rgba(168, 237, 234, 0.02);
    }

    .btn-group .btn {
        border-radius: 8px !important;
        margin-right: 2px;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    code {
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }

    .progress-bar {
        border-radius: 4px;
    }
</style>
@endpush

@push('js')
<script>
    // Delete Template Function
    function deleteTemplate(id) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `{{ route('admin.template-surat.index') }}/${id}`;
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Add loading state to action buttons
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!this.hasAttribute('onclick') && this.tagName === 'A') {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.classList.add('disabled');
            }
        });
    });

    // Auto-refresh usage statistics every 30 seconds
    setInterval(function() {
        // You can implement AJAX refresh here if needed
    }, 30000);
</script>
@endpush