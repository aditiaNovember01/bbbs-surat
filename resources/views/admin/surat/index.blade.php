@extends('admin.layouts.app')

@section('title', 'Kelola Surat')

@section('breadcrumb')
    <li class="breadcrumb-item active">Kelola Surat</li>
@endsection

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none;">
            <div class="card-body text-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2">
                            <i class="fas fa-envelope-open-text me-2"></i>
                            Kelola Surat Keterangan
                        </h3>
                        <p class="mb-0 opacity-75">Kelola semua surat keterangan yang telah dibuat dengan mudah dan efisien</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.surat.create') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            Buat Surat Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter and Search -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.surat.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Surat</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   name="search" 
                                   placeholder="Nama pemohon, NIK, atau jenis surat..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jenis Surat</label>
                        <select class="form-select" name="jenis_surat">
                            <option value="">Semua Jenis</option>
                            <option value="Surat Keterangan Miskin" {{ request('jenis_surat') == 'Surat Keterangan Miskin' ? 'selected' : '' }}>
                                Surat Keterangan Miskin
                            </option>
                            <option value="Surat Keterangan Domisili" {{ request('jenis_surat') == 'Surat Keterangan Domisili' ? 'selected' : '' }}>
                                Surat Keterangan Domisili
                            </option>
                            <option value="Surat Keterangan Usaha" {{ request('jenis_surat') == 'Surat Keterangan Usaha' ? 'selected' : '' }}>
                                Surat Keterangan Usaha
                            </option>
                            <option value="Surat Keterangan Tidak Mampu" {{ request('jenis_surat') == 'Surat Keterangan Tidak Mampu' ? 'selected' : '' }}>
                                Surat Keterangan Tidak Mampu
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" 
                               class="form-control" 
                               name="tanggal"
                               value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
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
                            <i class="fas fa-envelope text-primary fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Total Surat</div>
                        <div class="fs-4 fw-bold text-dark">{{ $surat->total() }}</div>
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
                            <i class="fas fa-calendar-day text-success fa-lg"></i>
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
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calendar-week text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Minggu Ini</div>
                        <div class="fs-4 fw-bold text-dark">{{ App\Models\Surat::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count() }}</div>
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
                            <i class="fas fa-calendar-alt text-info fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold text-muted small">Bulan Ini</div>
                        <div class="fs-4 fw-bold text-dark">{{ App\Models\Surat::whereMonth('created_at', now()->month)->count() }}</div>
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
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2 text-primary"></i>
                            Daftar Surat Keterangan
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
                @if($surat->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 px-4 py-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                        <label class="form-check-label fw-semibold" for="selectAll">
                                            #
                                        </label>
                                    </div>
                                </th>
                                <th class="border-0 py-3 fw-semibold">Pemohon</th>
                                <th class="border-0 py-3 fw-semibold">Jenis Surat</th>
                                <th class="border-0 py-3 fw-semibold">Nomor Surat</th>
                                <th class="border-0 py-3 fw-semibold">Tanggal</th>
                                <th class="border-0 py-3 fw-semibold">Status</th>
                                <th class="border-0 py-3 fw-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($surat as $index => $item)
                            <tr class="border-bottom">
                                <td class="px-4 py-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="{{ $item->id }}">
                                        <label class="form-check-label">
                                            {{ $surat->firstItem() + $index }}
                                        </label>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $item->nama_pemohon }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-id-card me-1"></i>
                                                {{ $item->nik ?? 'NIK tidak tersedia' }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    @php
                                        $badgeClass = match($item->jenis_surat) {
                                            'Surat Keterangan Miskin' => 'bg-danger',
                                            'Surat Keterangan Domisili' => 'bg-info',
                                            'Surat Keterangan Usaha' => 'bg-success',
                                            'Surat Keterangan Tidak Mampu' => 'bg-warning',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} bg-opacity-10 text-{{ str_replace('bg-', '', $badgeClass) }} px-3 py-2">
                                        {{ $item->jenis_surat }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $item->nomor_surat ?? 'Belum ada nomor' }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ Str::limit($item->alamat, 30) }}
                                    </small>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold text-dark">{{ $item->created_at->format('d/m/Y') }}</div>
                                    <small class="text-muted">{{ $item->created_at->format('H:i') }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Selesai
                                    </span>
                                </td>
                                <td class="py-3 text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.surat.show', $item->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.surat.edit', $item->id) }}" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Edit Surat">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('admin.surat.print', $item->id) }}" 
                                           class="btn btn-sm btn-outline-success" 
                                           title="Cetak Surat"
                                           target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Hapus Surat"
                                                onclick="deleteSurat({{ $item->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($surat->hasPages())
                <div class="card-footer bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Menampilkan {{ $surat->firstItem() }} - {{ $surat->lastItem() }} dari {{ $surat->total() }} data
                            </small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                {{ $surat->links() }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-inbox fa-4x text-muted opacity-50"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum Ada Surat</h5>
                    <p class="text-muted mb-4">
                        Belum ada surat keterangan yang dibuat. Mulai buat surat pertama Anda.
                    </p>
                    <a href="{{ route('admin.surat.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>
                        Buat Surat Pertama
                    </a>
                </div>
                @endif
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
                <p class="mb-0">Apakah Anda yakin ingin menghapus surat ini? Tindakan ini tidak dapat dibatalkan.</p>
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
        background-color: rgba(102, 126, 234, 0.02);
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

    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
</style>
@endpush

@push('js')
<script>
    // Select All Checkbox
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Delete Surat Function
    function deleteSurat(id) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `{{ route('admin.surat.index') }}/${id}`;
        
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Auto-submit form on filter change
    document.querySelectorAll('select[name="jenis_surat"], input[name="tanggal"]').forEach(element => {
        element.addEventListener('change', function() {
            this.form.submit();
        });
    });

    // Add loading state to action buttons
    document.querySelectorAll('.btn-group .btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!this.hasAttribute('onclick') && this.tagName === 'A') {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.classList.add('disabled');
            }
        });
    });
</script>
@endpush