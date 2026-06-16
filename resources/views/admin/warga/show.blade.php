@extends('admin.layouts.app')

@section('title', 'Detail Warga')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.warga.index') }}">Data Warga</a></li>
    <li class="breadcrumb-item active">{{ $warga->nama }}</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-4">
                <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                    style="width:80px;height:80px;background:linear-gradient(135deg,#11998e,#38ef7d);">
                    <i class="fas fa-user fa-2x text-white"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $warga->nama }}</h4>
                <p class="text-muted mb-0">NIK: {{ $warga->nik ?? '-' }}</p>
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.warga.edit', $warga->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('admin.surat.create') }}?warga_id={{ $warga->id }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-file-alt me-1"></i>Buat Surat
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-id-card me-2 text-success"></i>Data Kependudukan</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                        <strong>{{ $warga->tempat_lahir ?? '-' }}, {{ $warga->tanggal_lahir?->format('d/m/Y') ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Jenis Kelamin</small>
                        <strong>{{ $warga->jenis_kelamin }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Status Perkawinan</small>
                        <strong>{{ $warga->status_perkawinan }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Kewarganegaraan</small>
                        <strong>{{ $warga->kewarganegaraan }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Agama</small>
                        <strong>{{ $warga->agama }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Pekerjaan</small>
                        <strong>{{ $warga->pekerjaan ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">No. KK</small>
                        <strong>{{ $warga->no_kk ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">No. Telepon</small>
                        <strong>{{ $warga->no_telepon ?? '-' }}</strong>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Alamat</small>
                        <strong>{{ $warga->alamat }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 fw-semibold"><i class="fas fa-envelope me-2 text-primary"></i>Riwayat Surat ({{ $riwayatSurat->total() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nomor Surat</th>
                        <th>Jenis Surat</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatSurat as $surat)
                    <tr>
                        <td class="ps-4">{{ $surat->nomor_surat ?? '-' }}</td>
                        <td><span class="badge bg-info bg-opacity-10 text-info">{{ $surat->jenis_surat }}</span></td>
                        <td>{{ $surat->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <a href="{{ route('admin.surat.show', $surat->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat surat</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($riwayatSurat->hasPages())
    <div class="card-footer bg-white border-0">{{ $riwayatSurat->links() }}</div>
    @endif
</div>
@endsection
