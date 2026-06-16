@extends('admin.layouts.app')

@section('title', 'Edit Surat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.surat.index') }}">Kelola Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.surat.show', $surat->id) }}">Detail Surat</a></li>
    <li class="breadcrumb-item active">Edit Surat</li>
@endsection

@section('content')
<!-- Header Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body text-white py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2 fw-bold">
                            <i class="fas fa-edit me-2"></i>
                            Edit Surat Keterangan
                        </h3>
                        <p class="mb-0 opacity-75">Perbarui data surat keterangan sesuai kebutuhan</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="d-flex align-items-center justify-content-end">
                            <div class="bg-white bg-opacity-20 rounded-circle p-3">
                                <i class="fas fa-file-edit fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-user-edit me-2 text-warning"></i>
                    Edit Data Pemohon
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.surat.update', $surat->id) }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="jenis_surat" class="form-label fw-semibold">
                                <i class="fas fa-file-contract me-2 text-primary"></i>
                                Jenis Surat <span class="text-danger">*</span>
                            </label>
                            <select name="jenis_surat" id="jenis_surat"
                                class="form-select @error('jenis_surat') is-invalid @enderror" required>
                                <option value="">Pilih Jenis Surat</option>
                                @foreach ($jenisSurat as $jenis)
                                    <option value="{{ $jenis }}"
                                        {{ old('jenis_surat', $surat->jenis_surat) == $jenis ? 'selected' : '' }}>
                                        {{ $jenis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_surat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Pilih jenis surat keterangan yang akan dibuat</div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="nama_pemohon" class="form-label fw-semibold">
                                <i class="fas fa-user me-2 text-success"></i>
                                Nama Pemohon <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_pemohon" id="nama_pemohon"
                                class="form-control @error('nama_pemohon') is-invalid @enderror"
                                value="{{ old('nama_pemohon', $surat->nama_pemohon) }}"
                                placeholder="Masukkan nama lengkap pemohon" required>
                            @error('nama_pemohon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="tempat_lahir" class="form-label fw-semibold">
                                <i class="fas fa-map-marker-alt me-2 text-info"></i>
                                Tempat Lahir
                            </label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir"
                                class="form-control @error('tempat_lahir') is-invalid @enderror"
                                value="{{ old('tempat_lahir', $surat->tempat_lahir ?: 'Barung Barung Belantai Selatan') }}"
                                placeholder="Tempat lahir pemohon">
                            @error('tempat_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_lahir" class="form-label fw-semibold">
                                <i class="fas fa-calendar me-2 text-info"></i>
                                Tanggal Lahir
                            </label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir', $surat->tanggal_lahir ? $surat->tanggal_lahir->format('Y-m-d') : '1990-01-01') }}">
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label fw-semibold">
                                <i class="fas fa-venus-mars me-2 text-warning"></i>
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin" id="jenis_kelamin"
                                class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="Laki-Laki"
                                    {{ old('jenis_kelamin', $surat->jenis_kelamin ?: 'Laki-Laki') == 'Laki-Laki' ? 'selected' : '' }}>
                                    Laki-Laki</option>
                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $surat->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status_perkawinan" class="form-label fw-semibold">
                                <i class="fas fa-heart me-2 text-danger"></i>
                                Status Perkawinan
                            </label>
                            <select name="status_perkawinan" id="status_perkawinan"
                                class="form-select @error('status_perkawinan') is-invalid @enderror">
                                <option value="Kawin"
                                    {{ old('status_perkawinan', $surat->status_perkawinan ?: 'Kawin') == 'Kawin' ? 'selected' : '' }}>
                                    Kawin</option>
                                <option value="Belum Kawin"
                                    {{ old('status_perkawinan', $surat->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>
                                    Belum Kawin</option>
                                <option value="Cerai Hidup"
                                    {{ old('status_perkawinan', $surat->status_perkawinan) == 'Cerai Hidup' ? 'selected' : '' }}>
                                    Cerai Hidup</option>
                                <option value="Cerai Mati"
                                    {{ old('status_perkawinan', $surat->status_perkawinan) == 'Cerai Mati' ? 'selected' : '' }}>
                                    Cerai Mati</option>
                            </select>
                            @error('status_perkawinan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="kewarganegaraan" class="form-label fw-semibold">
                                <i class="fas fa-flag me-2 text-primary"></i>
                                Kewarganegaraan
                            </label>
                            <select name="kewarganegaraan" id="kewarganegaraan"
                                class="form-select @error('kewarganegaraan') is-invalid @enderror">
                                <option value="WNI"
                                    {{ old('kewarganegaraan', $surat->kewarganegaraan ?: 'WNI') == 'WNI' ? 'selected' : '' }}>
                                    WNI</option>
                                <option value="WNA"
                                    {{ old('kewarganegaraan', $surat->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>
                                    WNA</option>
                            </select>
                            @error('kewarganegaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="agama" class="form-label fw-semibold">
                                <i class="fas fa-praying-hands me-2 text-success"></i>
                                Agama
                            </label>
                            <select name="agama" id="agama"
                                class="form-select @error('agama') is-invalid @enderror">
                                <option value="Islam"
                                    {{ old('agama', $surat->agama ?: 'Islam') == 'Islam' ? 'selected' : '' }}>Islam
                                </option>
                                <option value="Kristen"
                                    {{ old('agama', $surat->agama) == 'Kristen' ? 'selected' : '' }}>Kristen
                                </option>
                                <option value="Katolik"
                                    {{ old('agama', $surat->agama) == 'Katolik' ? 'selected' : '' }}>Katolik
                                </option>
                                <option value="Hindu"
                                    {{ old('agama', $surat->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha"
                                    {{ old('agama', $surat->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu"
                                    {{ old('agama', $surat->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu
                                </option>
                            </select>
                            @error('agama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="pekerjaan" class="form-label fw-semibold">
                                <i class="fas fa-briefcase me-2 text-warning"></i>
                                Pekerjaan
                            </label>
                            <input type="text" name="pekerjaan" id="pekerjaan"
                                class="form-control @error('pekerjaan') is-invalid @enderror"
                                value="{{ old('pekerjaan', $surat->pekerjaan ?: 'Petani') }}"
                                placeholder="Pekerjaan pemohon">
                            @error('pekerjaan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="nik" class="form-label fw-semibold">
                                <i class="fas fa-id-card me-2 text-info"></i>
                                NIK (Opsional)
                            </label>
                            <input type="text" name="nik" id="nik"
                                class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $surat->nik) }}" placeholder="Masukkan NIK pemohon" maxlength="16">
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Kosongkan jika tidak memiliki NIK</div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="alamat" class="form-label fw-semibold">
                                <i class="fas fa-home me-2 text-primary"></i>
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap pemohon" required>{{ old('alamat', $surat->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="keterangan_tambahan" class="form-label fw-semibold" id="label_keterangan">
                                <i class="fas fa-sticky-note me-2 text-warning"></i>
                                Keterangan Tambahan
                            </label>
                            <input type="text" name="keterangan_tambahan" id="keterangan_tambahan"
                                class="form-control @error('keterangan_tambahan') is-invalid @enderror"
                                value="{{ old('keterangan_tambahan', $surat->keterangan_tambahan) }}"
                                placeholder="Isi keterangan sesuai jenis surat">
                            @error('keterangan_tambahan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text" id="hint_keterangan">Keterangan tambahan sesuai kebutuhan surat.</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-warning btn-lg px-4">
                                    <i class="fas fa-save me-2"></i> Update Surat
                                </button>
                                <a href="{{ route('admin.surat.show', $surat->id) }}" class="btn btn-outline-secondary btn-lg px-4">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-file-alt me-2 text-primary"></i>
                    Informasi Surat
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-4 text-muted small">Nomor Surat:</div>
                    <div class="col-8 fw-semibold">{{ $surat->nomor_surat ?: 'SKM/' . str_pad($surat->id, 3, '0', STR_PAD_LEFT) . '/' . date('Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-muted small">Dibuat:</div>
                    <div class="col-8 fw-semibold">{{ $surat->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-muted small">Diupdate:</div>
                    <div class="col-8 fw-semibold">{{ $surat->updated_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 text-muted small">Status:</div>
                    <div class="col-8">
                        <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                            <i class="fas fa-check-circle me-1"></i>Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-info-circle me-2 text-info"></i>
                    Petunjuk Edit
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-lightbulb text-info fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-2">Tips Edit</h6>
                            <ul class="mb-0 small">
                                <li>Edit data surat sesuai kebutuhan</li>
                                <li>Perubahan akan langsung terlihat di preview</li>
                                <li>Setelah update, surat akan di-generate ulang</li>
                                <li>Pastikan data yang diubah sudah benar</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning border-0 bg-warning bg-opacity-10">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="alert-heading mb-2">Perhatian</h6>
                            <p class="mb-0 small">Perubahan pada surat akan mempengaruhi konten surat yang di-generate.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="fas fa-bolt me-2 text-warning"></i>
                    Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.surat.show', $surat->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye me-2"></i>Lihat Detail
                    </a>
                    <a href="{{ route('admin.surat.print', $surat->id) }}" class="btn btn-outline-success btn-sm" target="_blank">
                        <i class="fas fa-print me-2"></i>Cetak Surat
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteSurat()">
                        <i class="fas fa-trash me-2"></i>Hapus Surat
                    </button>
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
                <p class="mb-2">Apakah Anda yakin ingin menghapus surat ini?</p>
                <div class="bg-light rounded p-3">
                    <div class="row">
                        <div class="col-4 text-muted small">Nama:</div>
                        <div class="col-8 fw-semibold">{{ $surat->nama_pemohon }}</div>
                    </div>
                    <div class="row">
                        <div class="col-4 text-muted small">Jenis:</div>
                        <div class="col-8 fw-semibold">{{ $surat->jenis_surat }}</div>
                    </div>
                </div>
                <p class="mb-0 mt-2 text-danger small">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.surat.destroy', $surat->id) }}" method="POST" style="display: inline;">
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
    .form-control, .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #fa709a;
        box-shadow: 0 0 0 0.2rem rgba(250, 112, 154, 0.1);
        transform: translateY(-1px);
    }

    .form-label {
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .btn {
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .btn-warning:hover {
        box-shadow: 0 8px 25px rgba(250, 112, 154, 0.3);
    }

    .btn-outline-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .alert {
        border-radius: 12px;
        border: none;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .invalid-feedback {
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }

    .form-text {
        font-size: 0.8rem;
        color: #718096;
        margin-top: 0.25rem;
    }

    /* Animation for form elements */
    .form-control, .form-select {
        animation: slideInUp 0.3s ease-out;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Loading state */
    .btn.loading {
        pointer-events: none;
        position: relative;
    }

    .btn.loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-format NIK (hanya angka)
        const nikInput = document.getElementById('nik');
        if (nikInput) {
            nikInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }

        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const jenisSurat = document.getElementById('jenis_surat').value;
                const namaPemohon = document.getElementById('nama_pemohon').value;
                const alamat = document.getElementById('alamat').value;

                if (!jenisSurat) {
                    e.preventDefault();
                    alert('Pilih jenis surat terlebih dahulu!');
                    document.getElementById('jenis_surat').focus();
                    return false;
                }

                if (!namaPemohon.trim()) {
                    e.preventDefault();
                    alert('Nama pemohon harus diisi!');
                    document.getElementById('nama_pemohon').focus();
                    return false;
                }

                if (!alamat.trim()) {
                    e.preventDefault();
                    alert('Alamat harus diisi!');
                    document.getElementById('alamat').focus();
                    return false;
                }

                // Add loading state to submit button
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mengupdate...';
                }

                return true;
            });
        }

        // Auto-resize textarea
        const textarea = document.getElementById('alamat');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
    });

    // Delete function
    function deleteSurat() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
@endpush