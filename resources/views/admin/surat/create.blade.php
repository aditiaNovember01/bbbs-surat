@extends('admin.layouts.app')

@section('title', 'Buat Surat Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.surat.index') }}">Kelola Surat</a></li>
    <li class="breadcrumb-item active">Buat Surat Baru</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="mb-2 fw-bold"><i class="fas fa-plus-circle me-2"></i>Buat Surat Keterangan Baru</h3>
                        <p class="mb-0 opacity-75">Cari data warga terlebih dahulu, atau isi manual</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="bg-white bg-opacity-20 rounded-circle p-3 d-inline-flex">
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">

        {{-- PANEL CARI WARGA --}}
        <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #38ef7d !important;">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-search me-2 text-success"></i>Cari Data Warga</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">Ketik Nama atau NIK Warga</label>
                        <div class="position-relative">
                            <input type="text" id="cari_warga" class="form-control ps-4"
                                placeholder="Contoh: Ahmad, atau 1234..." autocomplete="off">
                            <i class="fas fa-search position-absolute text-muted" style="top:50%;left:12px;transform:translateY(-50%)"></i>
                            <div id="hasil_cari" class="list-group position-absolute w-100 shadow-sm"
                                style="z-index:1000;display:none;max-height:250px;overflow-y:auto;top:100%;"></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.warga.create') }}" target="_blank" class="btn btn-outline-success w-100">
                            <i class="fas fa-user-plus me-1"></i>Warga Baru
                        </a>
                    </div>
                </div>
                <div id="info_warga_terpilih" class="mt-3" style="display:none;">
                    <div class="alert alert-success border-0 d-flex align-items-center gap-3 mb-0">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <div>
                            <strong id="nama_terpilih"></strong>
                            <small class="d-block text-muted" id="detail_terpilih"></small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="hapus_pilihan">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM SURAT --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-edit me-2 text-primary"></i>Formulir Data Pemohon</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.surat.store') }}" method="POST" id="form_surat">
                    @csrf
                    <input type="hidden" name="warga_id" id="warga_id" value="{{ $wargaTerpilih?->id }}">

                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="fas fa-file-contract me-2 text-primary"></i>Jenis Surat <span class="text-danger">*</span></label>
                        <select name="jenis_surat" id="jenis_surat" class="form-select @error('jenis_surat') is-invalid @enderror" required>
                            <option value="">Pilih Jenis Surat</option>
                            @foreach ($jenisSurat as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_surat') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="fas fa-user me-2 text-success"></i>Nama Pemohon <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemohon" id="nama_pemohon"
                            class="form-control @error('nama_pemohon') is-invalid @enderror"
                            value="{{ old('nama_pemohon', $wargaTerpilih?->nama) }}"
                            placeholder="Nama lengkap pemohon" required>
                        @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-map-marker-alt me-2 text-info"></i>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir"
                                class="form-control" value="{{ old('tempat_lahir', $wargaTerpilih?->tempat_lahir) }}"
                                placeholder="Tempat lahir">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-calendar me-2 text-info"></i>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                class="form-control" value="{{ old('tanggal_lahir', $wargaTerpilih?->tanggal_lahir?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-venus-mars me-2 text-warning"></i>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                <option value="Laki-Laki" {{ old('jenis_kelamin', $wargaTerpilih?->jenis_kelamin ?? 'Laki-Laki') == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $wargaTerpilih?->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-heart me-2 text-danger"></i>Status Perkawinan</label>
                            <select name="status_perkawinan" id="status_perkawinan" class="form-select">
                                @foreach(['Kawin','Belum Kawin','Cerai Hidup','Cerai Mati'] as $s)
                                <option value="{{ $s }}" {{ old('status_perkawinan', $wargaTerpilih?->status_perkawinan ?? 'Kawin') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-flag me-2 text-primary"></i>Kewarganegaraan</label>
                            <select name="kewarganegaraan" id="kewarganegaraan" class="form-select">
                                <option value="WNI" {{ old('kewarganegaraan', $wargaTerpilih?->kewarganegaraan ?? 'WNI') == 'WNI' ? 'selected' : '' }}>WNI</option>
                                <option value="WNA" {{ old('kewarganegaraan', $wargaTerpilih?->kewarganegaraan) == 'WNA' ? 'selected' : '' }}>WNA</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-praying-hands me-2 text-success"></i>Agama</label>
                            <select name="agama" id="agama" class="form-select">
                                @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                                <option value="{{ $a }}" {{ old('agama', $wargaTerpilih?->agama ?? 'Islam') == $a ? 'selected' : '' }}>{{ $a }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-briefcase me-2 text-warning"></i>Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="pekerjaan" class="form-control"
                                value="{{ old('pekerjaan', $wargaTerpilih?->pekerjaan) }}" placeholder="Pekerjaan pemohon">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold"><i class="fas fa-id-card me-2 text-info"></i>NIK</label>
                            <input type="text" name="nik" id="nik" class="form-control"
                                value="{{ old('nik', $wargaTerpilih?->nik) }}" placeholder="NIK pemohon" maxlength="16">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold"><i class="fas fa-home me-2 text-primary"></i>Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" id="alamat" rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Alamat lengkap pemohon" required>{{ old('alamat', $wargaTerpilih?->alamat) }}</textarea>
                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" id="label_keterangan"><i class="fas fa-sticky-note me-2 text-warning"></i>Keterangan Tambahan</label>
                        <input type="text" name="keterangan_tambahan" id="keterangan_tambahan" class="form-control"
                            value="{{ old('keterangan_tambahan') }}"
                            placeholder="Isi sesuai jenis surat yang dipilih">
                        <div class="form-text" id="hint_keterangan">Pilih jenis surat terlebih dahulu.</div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fas fa-save me-2"></i>Buat Surat
                        </button>
                        <a href="{{ route('admin.surat.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-info-circle me-2 text-info"></i>Petunjuk</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info border-0 bg-info bg-opacity-10 small">
                    <ol class="mb-0 ps-3">
                        <li class="mb-1">Cari nama / NIK warga di kolom pencarian</li>
                        <li class="mb-1">Klik nama warga → semua data otomatis terisi</li>
                        <li class="mb-1">Pilih jenis surat</li>
                        <li class="mb-1">Isi tujuan jika diperlukan</li>
                        <li>Klik <strong>Buat Surat</strong></li>
                    </ol>
                </div>
                <div class="alert alert-warning border-0 bg-warning bg-opacity-10 small mb-0">
                    Warga belum terdaftar? Klik tombol <strong>"Warga Baru"</strong> untuk mendaftarkan terlebih dahulu.
                </div>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold"><i class="fas fa-chart-pie me-2 text-success"></i>Statistik</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-envelope text-primary fa-2x mb-2"></i>
                            <div class="fw-bold text-dark">{{ App\Models\Surat::count() }}</div>
                            <small class="text-muted">Total Surat</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-users text-success fa-2x mb-2"></i>
                            <div class="fw-bold text-dark">{{ App\Models\Warga::count() }}</div>
                            <small class="text-muted">Data Warga</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cariInput   = document.getElementById('cari_warga');
    const hasilDiv    = document.getElementById('hasil_cari');
    const infoDiv     = document.getElementById('info_warga_terpilih');
    const namaTerpilih = document.getElementById('nama_terpilih');
    const detailTerpilih = document.getElementById('detail_terpilih');
    const hapusBtn    = document.getElementById('hapus_pilihan');
    const wargaIdInput = document.getElementById('warga_id');

    let timer = null;

    // Jika sudah ada warga terpilih (dari query string)
    @if($wargaTerpilih)
        tampilkanWargaTerpilih({
            id: {{ $wargaTerpilih->id }},
            nama: "{{ $wargaTerpilih->nama }}",
            nik: "{{ $wargaTerpilih->nik }}",
            pekerjaan: "{{ $wargaTerpilih->pekerjaan }}"
        });
    @endif

    cariInput.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();
        if (q.length < 2) { hasilDiv.style.display = 'none'; return; }
        timer = setTimeout(() => cariWarga(q), 300);
    });

    document.addEventListener('click', function (e) {
        if (!cariInput.contains(e.target) && !hasilDiv.contains(e.target)) {
            hasilDiv.style.display = 'none';
        }
    });

    hapusBtn.addEventListener('click', function () {
        wargaIdInput.value = '';
        infoDiv.style.display = 'none';
        cariInput.value = '';
        // Kosongkan semua field
        ['nama_pemohon','tempat_lahir','tanggal_lahir','pekerjaan','nik','alamat'].forEach(id => {
            document.getElementById(id).value = '';
        });
        document.getElementById('jenis_kelamin').value = 'Laki-Laki';
        document.getElementById('status_perkawinan').value = 'Kawin';
        document.getElementById('kewarganegaraan').value = 'WNI';
        document.getElementById('agama').value = 'Islam';
    });

    function cariWarga(q) {
        fetch(`{{ route('admin.warga.search') }}?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(data => {
                hasilDiv.innerHTML = '';
                if (data.length === 0) {
                    hasilDiv.innerHTML = '<div class="list-group-item text-muted small">Warga tidak ditemukan</div>';
                } else {
                    data.forEach(w => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'list-group-item list-group-item-action';
                        item.innerHTML = `<strong>${w.nama}</strong><br><small class="text-muted">NIK: ${w.nik ?? '-'} | ${w.pekerjaan ?? '-'}</small>`;
                        item.addEventListener('click', () => pilihWarga(w));
                        hasilDiv.appendChild(item);
                    });
                }
                hasilDiv.style.display = 'block';
            });
    }

    function pilihWarga(w) {
        wargaIdInput.value = w.id;
        document.getElementById('nama_pemohon').value    = w.nama ?? '';
        document.getElementById('tempat_lahir').value    = w.tempat_lahir ?? '';
        document.getElementById('tanggal_lahir').value   = w.tanggal_lahir ? w.tanggal_lahir.split('T')[0] : '';
        document.getElementById('pekerjaan').value       = w.pekerjaan ?? '';
        document.getElementById('nik').value             = w.nik ?? '';
        document.getElementById('alamat').value          = w.alamat ?? '';

        if (w.jenis_kelamin) document.getElementById('jenis_kelamin').value = w.jenis_kelamin;
        if (w.status_perkawinan) document.getElementById('status_perkawinan').value = w.status_perkawinan;
        if (w.kewarganegaraan) document.getElementById('kewarganegaraan').value = w.kewarganegaraan;
        if (w.agama) document.getElementById('agama').value = w.agama;

        tampilkanWargaTerpilih(w);
        hasilDiv.style.display = 'none';
        cariInput.value = '';
    }

    function tampilkanWargaTerpilih(w) {
        namaTerpilih.textContent = w.nama;
        detailTerpilih.textContent = `NIK: ${w.nik ?? '-'} | ${w.pekerjaan ?? '-'}`;
        infoDiv.style.display = 'block';
    }

    // Hanya angka untuk NIK
    document.getElementById('nik').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });

    // ── Label keterangan dinamis per jenis surat ──
    const keteranganConfig = {
        'Surat Keterangan Tidak Mampu':          { label: 'Keperluan / Tujuan Bantuan',        hint: 'Contoh: Bantuan BPJS, KIS, dll', placeholder: 'Bantuan BPJS' },
        'Surat Keterangan Miskin':               { label: 'Keperluan / Tujuan Bantuan',        hint: 'Contoh: Bantuan BPJS, KIP, dll', placeholder: 'Bantuan BPJS' },
        'Surat Keterangan Domisili':             { label: 'Tujuan Penggunaan Surat',           hint: 'Contoh: Pengurusan BPJS KIS, BAZNAS, dll', placeholder: 'Pengurusan BPJS KIS' },
        'Surat Keterangan Usaha':                { label: 'Nama & Jenis Usaha',                hint: 'Contoh: GAMBIR yang dikelola sendiri', placeholder: 'Jenis usaha yang dimiliki' },
        'Surat Keterangan Meninggal Dunia':      { label: 'Hari | Tanggal | Tempat Dikebumikan', hint: 'Format: Senin|25 Januari 2026|Pekuburan Nagari', placeholder: 'Senin|25 Januari 2026|Pekuburan Nagari' },
        'Surat Keterangan Kehilangan':           { label: 'Barang / Dokumen yang Hilang',      hint: 'Contoh: KTP Elektronik dan Kartu Keluarga', placeholder: 'KTP Elektronik' },
        'Surat Keterangan Penghasilan':          { label: 'Besaran Penghasilan per Bulan',     hint: 'Contoh: ± Rp. 3.000.000,-/Bulan', placeholder: '± Rp. 3.000.000,-' },
        'Surat Keterangan Penghasilan Orang Tua':{ label: 'Nama Anak | Tgl Lahir Anak | Penghasilan | Tanggungan', hint: 'Format: Nama Anak|Tgl Lahir|Rp.800.000,-|4 Orang', placeholder: 'Nama Anak|01-01-2005|Rp. 800.000,-|4' },
        'Surat Keterangan Ahli Waris':           { label: 'Nama Ahli Waris',                   hint: 'Nama ahli waris dari almarhum/almarhumah', placeholder: 'Nama ahli waris' },
        'Surat Keterangan Tidak Memiliki Rumah': { label: 'Keperluan Surat',                   hint: 'Contoh: Permohonan Bantuan Rumah', placeholder: 'Permohonan Bantuan Rumah' },
        'Surat Keterangan Kepemilikan Tanaman':  { label: 'Keperluan Surat',                   hint: 'Contoh: Biaya Tebang/Ganti Rugi SUTT 150 Kv', placeholder: 'Biaya Ganti Rugi SUTT' },
    };

    document.getElementById('jenis_surat').addEventListener('change', function() {
        const val    = this.value;
        const config = keteranganConfig[val] || { label: 'Keterangan Tambahan', hint: 'Isi keterangan sesuai kebutuhan.', placeholder: '' };
        document.getElementById('label_keterangan').innerHTML = '<i class="fas fa-sticky-note me-2 text-warning"></i>' + config.label;
        document.getElementById('hint_keterangan').textContent = config.hint;
        document.getElementById('keterangan_tambahan').placeholder = config.placeholder;
    });

    // Trigger on load jika sudah ada nilai
    document.getElementById('jenis_surat').dispatchEvent(new Event('change'));
});
</script>
@endpush
