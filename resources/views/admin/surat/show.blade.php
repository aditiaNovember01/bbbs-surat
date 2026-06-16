@extends('admin.layouts.app')

@section('title', 'Detail Surat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.surat.index') }}">Kelola Surat</a></li>
    <li class="breadcrumb-item active">Detail Surat</li>
@endsection

@section('content')

{{-- HEADER BANNER --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body text-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-1 fw-bold"><i class="fas fa-file-alt me-2"></i>Detail Surat Keterangan</h4>
                        <p class="mb-0 opacity-75 small">{{ $surat->jenis_surat }} &mdash; {{ $surat->nomor_surat }}</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.surat.print', $surat->id) }}" target="_blank"
                           class="btn btn-white btn-lg fw-semibold shadow-sm">
                            <i class="fas fa-print me-2"></i>Cetak / Print
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- KOLOM KIRI: Info + Aksi --}}
    <div class="col-xl-3 col-lg-4">

        {{-- Aksi --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-cogs me-2 text-success"></i>Aksi Surat</h6>
            </div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.surat.print', $surat->id) }}" target="_blank"
                   class="btn btn-success">
                    <i class="fas fa-print me-2"></i>Cetak Surat
                </a>
                <a href="{{ route('admin.surat.edit', $surat->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit Surat
                </a>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="fas fa-trash me-2"></i>Hapus Surat
                </button>
                <a href="{{ route('admin.surat.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        {{-- Info Pemohon --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-user me-2 text-primary"></i>Data Pemohon</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-borderless mb-0 small">
                    <tbody>
                        <tr><td class="text-muted ps-3">Nama</td><td class="fw-semibold pe-3">{{ $surat->nama_pemohon }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">NIK</td><td class="pe-3">{{ $surat->nik ?: '-' }}</td></tr>
                        <tr><td class="text-muted ps-3">Tempat Lahir</td><td class="pe-3">{{ $surat->tempat_lahir ?: '-' }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">Tanggal Lahir</td><td class="pe-3">{{ $surat->tanggal_lahir?->format('d/m/Y') ?: '-' }}</td></tr>
                        <tr><td class="text-muted ps-3">Jenis Kelamin</td><td class="pe-3">{{ $surat->jenis_kelamin ?: '-' }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">Status Kawin</td><td class="pe-3">{{ $surat->status_perkawinan ?: '-' }}</td></tr>
                        <tr><td class="text-muted ps-3">Agama</td><td class="pe-3">{{ $surat->agama ?: '-' }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">Pekerjaan</td><td class="pe-3">{{ $surat->pekerjaan ?: '-' }}</td></tr>
                        <tr><td class="text-muted ps-3">Kewarganegaraan</td><td class="pe-3">{{ $surat->kewarganegaraan ?: '-' }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">Alamat</td><td class="pe-3">{{ $surat->alamat }}</td></tr>
                        <tr><td class="text-muted ps-3">Tujuan</td><td class="pe-3">{{ $surat->keterangan_tambahan ?: 'Bantuan BPJS' }}</td></tr>
                        <tr class="table-light"><td class="text-muted ps-3">Dibuat</td><td class="pe-3">{{ $surat->created_at->format('d/m/Y H:i') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: Preview iframe --}}
    <div class="col-xl-9 col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-eye me-2 text-primary"></i>Preview Surat</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.surat.print', $surat->id) }}" target="_blank"
                       class="btn btn-sm btn-outline-success">
                        <i class="fas fa-external-link-alt me-1"></i>Buka di Tab Baru
                    </a>
                    <button class="btn btn-sm btn-outline-secondary" onclick="reloadPreview()">
                        <i class="fas fa-sync-alt me-1"></i>Refresh
                    </button>
                </div>
            </div>
            <div class="card-body p-0 bg-light">
                {{-- Container dengan rasio A4 --}}
                <div style="
                    background: #e8e8e8;
                    padding: 20px;
                    display: flex;
                    justify-content: center;
                    min-height: 700px;
                    overflow-y: auto;
                ">
                    <div style="
                        background: white;
                        width: 210mm;
                        min-height: 297mm;
                        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                        position: relative;
                        overflow: hidden;
                    ">
                        <iframe
                            id="suratIframe"
                            src="{{ route('admin.surat.print', $surat->id) }}"
                            style="
                                width: 210mm;
                                height: 297mm;
                                border: none;
                                display: block;
                            "
                            scrolling="no"
                        ></iframe>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-2 text-center">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Klik <strong>"Cetak Surat"</strong> untuk membuka dialog print / simpan PDF
                </small>
            </div>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Hapus surat <strong>{{ $surat->nama_pemohon }}</strong> &mdash; {{ $surat->jenis_surat }}?</p>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 small">
                    Tindakan ini permanen dan tidak dapat dibatalkan.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.surat.destroy', $surat->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
/* Pastikan iframe tidak ada scroll bar */
#suratIframe { overflow: hidden; }

/* Responsive scale untuk layar kecil */
@media (max-width: 1400px) {
    #suratIframe, #suratIframe + div > div {
        transform-origin: top left;
        transform: scale(0.85);
    }
}
</style>
@endpush

@push('js')
<script>
function reloadPreview() {
    const iframe = document.getElementById('suratIframe');
    iframe.src = iframe.src;
}

// Sesuaikan tinggi iframe setelah load agar tidak terpotong
document.getElementById('suratIframe').addEventListener('load', function() {
    try {
        const doc = this.contentDocument || this.contentWindow.document;
        const height = doc.documentElement.scrollHeight;
        if (height > 0) {
            this.style.height = height + 'px';
        }
    } catch(e) {
        // cross-origin fallback: tetap 297mm
    }
});
</script>
@endpush
