<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Domisili</title>
    @include('templates._css')
</head>
<body>

@include('templates._kop')

<div class="judul">SURAT KETERANGAN DOMISILI</div>
<div class="nomor">No : {{ $surat->nomor_surat ?? '140/'.str_pad($surat->id ?? 1, 2, '0', STR_PAD_LEFT).'/WN.BBBS/SKD/'.now()->isoFormat('M').'-'.now()->year }}</div>

<div class="isi">
    <p>Yang bertanda tangan di bawah ini Wali Nagari Barung-Barung Balantai Selatan, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan. Dengan ini menerangkan Sesungguhnya bahwa:</p>

    <div class="tabel-data">
        <table>
            <tr><td class="col-label">Nama</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->nama_pemohon ?? '-' }}</td></tr>
            <tr><td class="col-label">Tempat/Tgl Lahir</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->tempat_lahir ?? '-' }}, {{ $surat->tanggal_lahir ?? '-' }}</td></tr>
            <tr><td class="col-label">Jenis Kelamin</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->jenis_kelamin ?? '-' }}</td></tr>
            <tr><td class="col-label">Suku/Bangsa</td><td class="col-titik">:</td><td class="col-isi">Minang/Indonesia</td></tr>
            <tr><td class="col-label">Pekerjaan</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->pekerjaan ?? '-' }}</td></tr>
            <tr><td class="col-label">Alamat</td><td class="col-titik">:</td><td class="col-isi">{{ $surat->alamat ?? '-' }}</td></tr>
        </table>
    </div>

    <p>Bahwa nama tersebut di atas memang benar Berdomisili di {{ $surat->alamat ?? 'Nagari Barung-Barung Balantai Selatan' }}, Nagari Barung-Barung Balantai Selatan, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan. Adapun surat ini digunakan untuk <strong>{{ $surat->keterangan_tambahan ?: 'pengurusan administrasi kependudukan' }}</strong>.</p>

    <p>Demikianlah Keterangan ini kami berikan untuk dapat digunakan sebagaimana mestinya.</p>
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
