@extends('admin.layouts.app')

@section('title', 'Tambah Template Surat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.template-surat.index') }}">Template Surat</a></li>
    <li class="breadcrumb-item active">Tambah Template</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-file-plus me-2"></i>Buat Template Surat Baru</h4>
                <p class="mb-0 opacity-75 small">Gunakan editor di bawah, atau pilih template dasar yang tersedia</p>
            </div>
        </div>
    </div>
</div>

<form action="{{ route('admin.template-surat.store') }}" method="POST" id="form-template">
    @csrf
    <div class="row">
        {{-- KOLOM KIRI: Editor --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold"><i class="fas fa-edit me-2 text-primary"></i>Editor Template</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama / Jenis Surat <span class="text-danger">*</span></label>
                        <input type="text" name="jenis_surat" id="jenis_surat"
                            class="form-control @error('jenis_surat') is-invalid @enderror"
                            value="{{ old('jenis_surat') }}"
                            placeholder="Contoh: Surat Keterangan Miskin" required>
                        @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Nama ini harus unik dan akan digunakan sebagai pengenal template</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Template Surat <span class="text-danger">*</span></label>
                        {{-- Toolbar Quill akan muncul di sini --}}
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
                        <textarea name="isi_template" id="isi_template" style="display:none"
                            class="@error('isi_template') is-invalid @enderror">{{ old('isi_template') }}</textarea>
                        @error('isi_template')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4">
                <button type="submit" class="btn btn-primary btn-lg px-4">
                    <i class="fas fa-save me-2"></i>Simpan Template
                </button>
                <a href="{{ route('admin.template-surat.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        {{-- KOLOM KANAN: Toolbox --}}
        <div class="col-lg-4">
            {{-- Template Starter --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold"><i class="fas fa-magic me-2 text-warning"></i>Template Dasar</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Pilih template dasar untuk memulai lebih cepat:</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-secondary text-start btn-template-dasar"
                            data-template="miskin">
                            <i class="fas fa-file me-2 text-danger"></i>Surat Keterangan Miskin
                        </button>
                        <button type="button" class="btn btn-outline-secondary text-start btn-template-dasar"
                            data-template="tidak-mampu">
                            <i class="fas fa-file me-2 text-warning"></i>Surat Keterangan Tidak Mampu
                        </button>
                        <button type="button" class="btn btn-outline-secondary text-start btn-template-dasar"
                            data-template="domisili">
                            <i class="fas fa-file me-2 text-info"></i>Surat Keterangan Domisili
                        </button>
                        <button type="button" class="btn btn-outline-secondary text-start btn-template-dasar"
                            data-template="usaha">
                            <i class="fas fa-file me-2 text-success"></i>Surat Keterangan Usaha
                        </button>
                    </div>
                </div>
            </div>

            {{-- Variabel Placeholder --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-semibold"><i class="fas fa-tags me-2 text-success"></i>Variabel Tersedia</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Klik untuk menyalin variabel, lalu tempel di editor:</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach([
                            '[NAMA_PEMOHON]', '[NIK]', '[ALAMAT]', '[TEMPAT_LAHIR]',
                            '[TANGGAL_LAHIR]', '[JENIS_KELAMIN]', '[STATUS_PERKAWINAN]',
                            '[KEWARGANEGARAAN]', '[AGAMA]', '[PEKERJAAN]',
                            '[NOMOR_SURAT]', '[TANGGAL_SURAT]', '[TANGGAL_BERLAKU]',
                            '[KETERANGAN_TAMBAHAN]', '[NAMA_WALI_NAGARI]'
                        ] as $var)
                        <button type="button" class="btn btn-sm btn-outline-primary btn-variabel"
                            data-var="{{ $var }}" title="Klik untuk insert ke editor">
                            {{ $var }}
                        </button>
                        @endforeach
                    </div>
                    <div class="alert alert-info border-0 bg-info bg-opacity-10 small mt-3 mb-0">
                        <i class="fas fa-lightbulb me-1"></i>
                        Klik tombol variabel di atas untuk langsung menyisipkannya ke posisi kursor di editor.
                    </div>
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

// Isi editor jika ada old value
const oldVal = document.getElementById('isi_template').value;
if (oldVal) {
    quill.root.innerHTML = oldVal;
}

// Sync ke hidden textarea sebelum submit
document.getElementById('form-template').addEventListener('submit', function (e) {
    const isi = quill.root.innerHTML.trim();
    if (isi === '' || isi === '<p><br></p>') {
        e.preventDefault();
        alert('Isi template tidak boleh kosong!');
        return false;
    }
    document.getElementById('isi_template').value = isi;
});

// Insert variabel ke posisi kursor
document.querySelectorAll('.btn-variabel').forEach(btn => {
    btn.addEventListener('click', function () {
        const variable = this.dataset.var;
        const range = quill.getSelection(true);
        quill.insertText(range ? range.index : quill.getLength(), variable);
        quill.focus();
    });
});

// Template dasar
const templateDasar = {
    'miskin': `<p style="text-align:center;"><strong>SURAT KETERANGAN MISKIN</strong></p>
<p style="text-align:center;">Nomor: [NOMOR_SURAT]</p>
<p>Yang bertanda tangan di bawah ini Wali Nagari Barung Barung Belantai Selatan, Kecamatan Koto IX Tarusan, Kabupaten Pesisir Selatan menerangkan bahwa:</p>
<p>Nama : [NAMA_PEMOHON]<br>NIK : [NIK]<br>Tempat, Tgl Lahir : [TEMPAT_LAHIR], [TANGGAL_LAHIR]<br>Jenis Kelamin : [JENIS_KELAMIN]<br>Status Perkawinan : [STATUS_PERKAWINAN]<br>Kewarganegaraan : [KEWARGANEGARAAN]<br>Agama : [AGAMA]<br>Pekerjaan : [PEKERJAAN]<br>Alamat : [ALAMAT]</p>
<p>Bahwa yang tersebut di atas adalah benar warga Nagari Barung Barung Belantai Selatan yang termasuk dalam kategori keluarga miskin dan tidak memiliki penghasilan tetap.</p>
<p>Surat keterangan ini diberikan untuk keperluan [KETERANGAN_TAMBAHAN].</p>
<p>Demikian surat keterangan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>`,

    'tidak-mampu': `<p style="text-align:center;"><strong>SURAT KETERANGAN TIDAK MAMPU</strong></p>
<p style="text-align:center;">Nomor: [NOMOR_SURAT]</p>
<p>Yang bertanda tangan di bawah ini Wali Nagari Barung Barung Belantai Selatan menerangkan bahwa:</p>
<p>Nama : [NAMA_PEMOHON]<br>NIK : [NIK]<br>Tempat, Tgl Lahir : [TEMPAT_LAHIR], [TANGGAL_LAHIR]<br>Jenis Kelamin : [JENIS_KELAMIN]<br>Status Perkawinan : [STATUS_PERKAWINAN]<br>Agama : [AGAMA]<br>Pekerjaan : [PEKERJAAN]<br>Alamat : [ALAMAT]</p>
<p>Adalah benar warga yang secara ekonomi tidak mampu dan memerlukan bantuan untuk keperluan [KETERANGAN_TAMBAHAN].</p>
<p>Demikian surat keterangan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>`,

    'domisili': `<p style="text-align:center;"><strong>SURAT KETERANGAN DOMISILI</strong></p>
<p style="text-align:center;">Nomor: [NOMOR_SURAT]</p>
<p>Yang bertanda tangan di bawah ini Wali Nagari Barung Barung Belantai Selatan menerangkan bahwa:</p>
<p>Nama : [NAMA_PEMOHON]<br>NIK : [NIK]<br>Tempat, Tgl Lahir : [TEMPAT_LAHIR], [TANGGAL_LAHIR]<br>Jenis Kelamin : [JENIS_KELAMIN]<br>Pekerjaan : [PEKERJAAN]<br>Alamat : [ALAMAT]</p>
<p>Adalah benar-benar berdomisili di Nagari Barung Barung Belantai Selatan, Kecamatan Koto IX Tarusan, Kabupaten Pesisir Selatan.</p>
<p>Surat keterangan ini dibuat untuk keperluan [KETERANGAN_TAMBAHAN].</p>
<p>Demikian surat keterangan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>`,

    'usaha': `<p style="text-align:center;"><strong>SURAT KETERANGAN USAHA</strong></p>
<p style="text-align:center;">Nomor: [NOMOR_SURAT]</p>
<p>Yang bertanda tangan di bawah ini Wali Nagari Barung Barung Belantai Selatan menerangkan bahwa:</p>
<p>Nama : [NAMA_PEMOHON]<br>NIK : [NIK]<br>Tempat, Tgl Lahir : [TEMPAT_LAHIR], [TANGGAL_LAHIR]<br>Jenis Kelamin : [JENIS_KELAMIN]<br>Pekerjaan : [PEKERJAAN]<br>Alamat : [ALAMAT]</p>
<p>Adalah benar memiliki usaha [KETERANGAN_TAMBAHAN] yang berlokasi di Nagari Barung Barung Belantai Selatan.</p>
<p>Surat keterangan ini dibuat untuk keperluan pengurusan dokumen usaha.</p>
<p>Demikian surat keterangan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.</p>`
};

document.querySelectorAll('.btn-template-dasar').forEach(btn => {
    btn.addEventListener('click', function () {
        const key = this.dataset.template;
        if (confirm('Ganti isi editor dengan template dasar ini?')) {
            quill.root.innerHTML = templateDasar[key] || '';
        }
    });
});
</script>
@endpush
