<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Penghasilan Orang Tua</title>
    @include('templates._css')
    <style>
        .subjudul { font-weight: bold; margin: 8px 0 4px 0; font-size: 11.5pt; }
    </style>
</head>
<body>

@include('templates._kop')

<div class="judul">SURAT KETERANGAN PENGHASILAN ORANG TUA</div>
<div class="nomor">No : {{ $surat->nomor_surat ?? '140/'.str_pad($surat->id ?? 1, 2, '0', STR_PAD_LEFT).'/WN-BBB.S/SKPOT/'.now()->isoFormat('M').'-'.now()->year }}</div>

<div class="isi">
    <p>Yang bertanda tangan di bawah ini Wali Nagari Barung-Barung Balantai Selatan, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan dengan ini menerangkan bahwa:</p>

    {{-- DATA ORANG TUA --}}
    <div class="tabel-data">
        <table>
            <tr><td class="col-label">Nama</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->nama_pemohon ?? '-' }}</td></tr>
            <tr><td class="col-label">NIK</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->nik ?? '-' }}</td></tr>
            <tr><td class="col-label">Tempat/Tgl Lahir</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->tempat_lahir ?? '-' }}, {{ $surat->tanggal_lahir ?? '-' }}</td></tr>
            <tr><td class="col-label">Jenis Kelamin</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->jenis_kelamin ?? '-' }}</td></tr>
            <tr><td class="col-label">Suku/Bangsa</td><td class="col-titik">:</td><td class="col-isi">Minang/Indonesia</td></tr>
            <tr><td class="col-label">Pekerjaan</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->pekerjaan ?? '-' }}</td></tr>
            <tr><td class="col-label">Status Perkawinan</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->status_perkawinan ?? '-' }}</td></tr>
            <tr><td class="col-label">Nagari</td><td class="col-titik">:</td><td class="col-isi">Barung Barung Balantai Selatan</td></tr>
            <tr><td class="col-label">Kecamatan</td><td class="col-titik">:</td><td class="col-isi">Koto XI Tarusan</td></tr>
            <tr><td class="col-label">Kabupaten</td><td class="col-titik">:</td><td class="col-isi">Pesisir Selatan</td></tr>
        </table>
    </div>

    @php
        // keterangan_tambahan format: "NamaAnak|TtlAnak|Penghasilan|Tanggungan"
        $parts = explode('|', $surat->keterangan_tambahan ?? '');
        $namaAnak     = $parts[0] ?? '-';
        $ttlAnak      = $parts[1] ?? '-';
        $penghasilan  = $parts[2] ?? '-';
        $tanggungan   = $parts[3] ?? '-';
    @endphp

    <p>Adalah benar orang tua kandung dari:</p>

    <div class="tabel-data">
        <table>
            <tr><td class="col-label">Nama</td><td class="col-titik">:</td><td class="col-isi">{{ $namaAnak }}</td></tr>
            <tr><td class="col-label">Tempat/Tgl Lahir</td><td class="col-titik">:</td><td class="col-isi">{{ $ttlAnak }}</td></tr>
            <tr><td class="col-label">Alamat</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->alamat ?? '-' }}, Nagari Barung-Barung Balantai Selatan</td></tr>
            <tr><td class="col-label">Kecamatan</td><td class="col-titik">:</td><td class="col-isi">Koto XI Tarusan</td></tr>
        </table>
    </div>

    <p>Dengan ini menerangkan bahwa nama yang tersebut di atas (poin 1) mempunyai penghasilan sebesar <strong>{{ $penghasilan }}</strong>/Bulan dengan tanggungan <strong>{{ $tanggungan }}</strong> orang anggota keluarga.</p>

    <p>Demikianlah surat Keterangan ini kami keluarkan untuk dapat digunakan sebagaimana mestinya.</p>
</div>

<div class="ttd-wrap">
    <div class="ttd-kiri">
        <p>Mengetahui,</p>
        <p>Camat Koto XI Tarusan</p>
        <div class="garis-nama"></div>
    </div>
    <div class="ttd-kanan">
        <p>Brg-Brg Balantai Selatan, {{ $surat->tanggal_surat ?? now()->translatedFormat('d F Y') }}</p>
        <p>Wali Nagari</p>
        <img class="ttd-img" src="{{ asset('assets/images/ttd/ttd-wali-nagari.png') }}" alt="TTD" onerror="this.style.visibility='hidden'">
        <p class="nama-wali">{{ $wali_nagari ?? 'HENDRO PUTRA MARDANI, S.Or' }}</p>
    </div>
</div>

@if(isset($autoPrint) && $autoPrint)
<script>window.addEventListener('load', function(){ setTimeout(window.print, 400); });</script>
@endif
</body>
</html>
