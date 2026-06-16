@extends('admin.layouts.app')

@section('title', 'Edit Template Surat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.template-surat.index') }}">Template Surat</a></li>
    <li class="breadcrumb-item active">Edit: {{ $templateSurat->jenis_surat }}</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-file-edit me-2"></i>Edit Template: {{ $templateSurat->jenis_surat }}</h4>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.template-surat.update', $templateSurat->id) }}" method="POST" id="form-template">
    @csrf @method('PUT')
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold"><i class="fas fa-edit me-2 text-warning"></i>Editor Template</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama / Jenis Surat <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_surat" id="jenis_surat"
                            class="form-control @error('jenis_surat') is-invalid @enderror"
                            value="{{ old('jenis_surat', $templateSurat->jenis_surat) }}" required>
                        @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Template <span class="text-danger">*</span></label>
                        <div id="quill-toolbar" class="border border-bottom-0 rounded-top" style="border-color:#e2e8f0!important;">
                            <span class="ql-formats">
                                <select class="ql-font"></select>
                                <select class="ql-size"></select>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-bold"></button>
                                <button class="ql-italic"></button>
                                <button class="ql-underline"></button>
                            </span>
                            <span class="ql-formats">
                                <select class="ql-align"></select>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-list" value="ordered"></button>
                                <button class="ql-list" value="bullet"></button>
                            </span>
                            <span class="ql-formats">
                                <button class="ql-clean"></button>
                            </span>
                        </div>
                        <div id="quill-editor" style="min-height:350px;border:1px solid #e2e8f0;border-top:0;border-radius:0 0 10px 10px;font-size:12pt;"></div>
                        <textarea name="isi_template" id="isi_template" style="display:none">{{ old('isi_template', $templateSurat->isi_template) }}</textarea>
                        @error('isi_template')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4">
                <button type="submit" class="btn btn-warning btn-lg px-4">
                    <i class="fas fa-save me-2"></i>Update Template
                </button>
                <a href="{{ route('admin.template-surat.preview', $templateSurat->id) }}" target="_blank"
                   class="btn btn-outline-info btn-lg px-4">
                    <i class="fas fa-eye me-2"></i>Preview
                </a>
                <a href="{{ route('admin.template-surat.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold"><i class="fas fa-tags me-2 text-success"></i>Variabel Tersedia</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Klik untuk insert ke posisi kursor:</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach([
                            '[NAMA_PEMOHON]', '[NIK]', '[ALAMAT]', '[TEMPAT_LAHIR]',
                            '[TANGGAL_LAHIR]', '[JENIS_KELAMIN]', '[STATUS_PERKAWINAN]',
                            '[KEWARGANEGARAAN]', '[AGAMA]', '[PEKERJAAN]',
                            '[NOMOR_SURAT]', '[TANGGAL_SURAT]', '[TANGGAL_BERLAKU]',
                            '[KETERANGAN_TAMBAHAN]', '[NAMA_WALI_NAGARI]'
                        ] as $var)
                        <button type="button" class="btn btn-sm btn-outline-primary btn-variabel"
                            data-var="{{ $var }}">{{ $var }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold"><i class="fas fa-info-circle me-2 text-info"></i>Info</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-1">Dibuat: {{ $templateSurat->dibuat_pada->format('d/m/Y H:i') }}</p>
                    <p class="text-muted small mb-0">
                        Digunakan: {{ \App\Models\Surat::where('jenis_surat', $templateSurat->jenis_surat)->count() }} surat
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('css')
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<style>
.ql-editor { font-family: "Times New Roman", serif; font-size: 12pt; min-height: 350px; }
.btn-variabel:hover { background: #667eea; color: white; border-color: #667eea; }
</style>
@endpush

@push('js')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
const quill = new Quill('#quill-editor', {
    modules: { toolbar: '#quill-toolbar' },
    theme: 'snow'
});

// Isi editor dengan konten yang ada
const existingContent = document.getElementById('isi_template').value;
if (existingContent) {
    quill.root.innerHTML = existingContent;
}

document.getElementById('form-template').addEventListener('submit', function (e) {
    const isi = quill.root.innerHTML.trim();
    if (isi === '' || isi === '<p><br></p>') {
        e.preventDefault();
        alert('Isi template tidak boleh kosong!');
        return false;
    }
    document.getElementById('isi_template').value = isi;
});

document.querySelectorAll('.btn-variabel').forEach(btn => {
    btn.addEventListener('click', function () {
        const variable = this.dataset.var;
        const range = quill.getSelection(true);
        quill.insertText(range ? range.index : quill.getLength(), variable);
        quill.focus();
    });
});
</script>
@endpush
