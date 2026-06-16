@extends('admin.layouts.app')

@section('title', 'Edit Data Warga')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.warga.index') }}">Data Warga</a></li>
    <li class="breadcrumb-item active">Edit: {{ $warga->nama }}</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body text-white py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Data: {{ $warga->nama }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.warga.update', $warga->id) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $warga->nama) }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">NIK</label>
                            <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $warga->nik) }}" maxlength="16">
                            @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control"
                                value="{{ old('tempat_lahir', $warga->tempat_lahir) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $warga->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="Laki-Laki" {{ old('jenis_kelamin',$warga->jenis_kelamin)=='Laki-Laki'?'selected':'' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin',$warga->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                            <select name="status_perkawinan" class="form-select" required>
                                @foreach(['Kawin','Belum Kawin','Cerai Hidup','Cerai Mati'] as $s)
                                <option value="{{ $s }}" {{ old('status_perkawinan',$warga->status_perkawinan)==$s?'selected':'' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kewarganegaraan <span class="text-danger">*</span></label>
                            <select name="kewarganegaraan" class="form-select" required>
                                <option value="WNI" {{ old('kewarganegaraan',$warga->kewarganegaraan)=='WNI'?'selected':'' }}>WNI</option>
                                <option value="WNA" {{ old('kewarganegaraan',$warga->kewarganegaraan)=='WNA'?'selected':'' }}>WNA</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Agama <span class="text-danger">*</span></label>
                            <select name="agama" class="form-select" required>
                                @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                                <option value="{{ $a }}" {{ old('agama',$warga->agama)==$a?'selected':'' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control"
                                value="{{ old('pekerjaan', $warga->pekerjaan) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $warga->alamat) }}</textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. KK</label>
                            <input type="text" name="no_kk" id="no_kk" class="form-control"
                                value="{{ old('no_kk', $warga->no_kk) }}" maxlength="16">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control"
                                value="{{ old('no_telepon', $warga->no_telepon) }}" maxlength="15">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="fas fa-save me-2"></i>Update Data
                        </button>
                        <a href="{{ route('admin.warga.show', $warga->id) }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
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
