@extends('admin.layouts.app')

@section('title', 'Tambah Data Warga')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.warga.index') }}">Data Warga</a></li>
    <li class="breadcrumb-item active">Tambah Warga</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-body text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Data Warga Baru</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-id-card me-2 text-success"></i>Formulir Data Warga</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.warga.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama') }}" placeholder="Nama lengkap sesuai KTP" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">NIK</label>
                            <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="16">
                            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                value="{{ old('tempat_lahir') }}" placeholder="Tempat lahir">
                            @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="Laki-Laki" {{ old('jenis_kelamin','Laki-Laki')=='Laki-Laki'?'selected':'' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin')=='Perempuan'?'selected':'' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                            <select name="status_perkawinan" class="form-select @error('status_perkawinan') is-invalid @enderror" required>
                                <option value="Kawin" {{ old('status_perkawinan','Kawin')=='Kawin'?'selected':'' }}>Kawin</option>
                                <option value="Belum Kawin" {{ old('status_perkawinan')=='Belum Kawin'?'selected':'' }}>Belum Kawin</option>
                                <option value="Cerai Hidup" {{ old('status_perkawinan')=='Cerai Hidup'?'selected':'' }}>Cerai Hidup</option>
                                <option value="Cerai Mati" {{ old('status_perkawinan')=='Cerai Mati'?'selected':'' }}>Cerai Mati</option>
                            </select>
                            @error('status_perkawinan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kewarganegaraan <span class="text-danger">*</span></label>
                            <select name="kewarganegaraan" class="form-select @error('kewarganegaraan') is-invalid @enderror" required>
                                <option value="WNI" {{ old('kewarganegaraan','WNI')=='WNI'?'selected':'' }}>WNI</option>
                                <option value="WNA" {{ old('kewarganegaraan')=='WNA'?'selected':'' }}>WNA</option>
                            </select>
                            @error('kewarganegaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Agama <span class="text-danger">*</span></label>
                            <select name="agama" class="form-select @error('agama') is-invalid @enderror" required>
                                <option value="Islam" {{ old('agama','Islam')=='Islam'?'selected':'' }}>Islam</option>
                                <option value="Kristen" {{ old('agama')=='Kristen'?'selected':'' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama')=='Katolik'?'selected':'' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama')=='Hindu'?'selected':'' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama')=='Buddha'?'selected':'' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama')=='Konghucu'?'selected':'' }}>Konghucu</option>
                            </select>
                            @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror"
                                value="{{ old('pekerjaan') }}" placeholder="Pekerjaan">
                            @error('pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Alamat lengkap sesuai KTP" required>{{ old('alamat') }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. KK</label>
                            <input type="text" name="no_kk" id="no_kk" class="form-control @error('no_kk') is-invalid @enderror"
                                value="{{ old('no_kk') }}" placeholder="Nomor Kartu Keluarga" maxlength="16">
                            @error('no_kk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                                value="{{ old('no_telepon') }}" placeholder="08xxxxxxxxxx" maxlength="15">
                            @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-2"></i>Simpan Data
                        </button>
                        <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-info-circle me-2 text-info"></i>Informasi</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10 small">
                    <ul class="mb-0">
                        <li>NIK harus 16 digit dan unik</li>
                        <li>Data ini akan digunakan untuk auto-fill saat membuat surat</li>
                        <li>Field bertanda <span class="text-danger">*</span> wajib diisi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.getElementById('nik').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
});
document.getElementById('no_kk').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
});
</script>
@endpush
