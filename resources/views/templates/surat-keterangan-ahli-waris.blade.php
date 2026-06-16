<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Ahli Waris</title>
    @include('templates._css')
    <style>
        .tabel-ahliwaris table { width: 100%; border-collapse: collapse; margin: 6px 0; }
        .tabel-ahliwaris th {
            background: #f0f0f0;
            border: 1px solid #000;
            padding: 4px 8px;
            font-size: 11pt;
            text-align: center;
        }
        .tabel-ahliwaris td {
            border: 1px solid #000;
            padding: 3px 8px;
            font-size: 11pt;
            vertical-align: top;
        }
    </style>
</head>
<body>

@include('templates._kop')

<div class="judul">SURAT KETERANGAN AHLI WARIS</div>
<div class="nomor">No : {{ $surat->nomor_surat ?? '140/'.str_pad($surat->id ?? 1, 2, '0', STR_PAD_LEFT).'/WN.BBBS/SKAW/'.now()->isoFormat('M').'-'.now()->year }}</div>

<div class="isi">
    <p>Yang bertanda tangan di bawah ini Wali Nagari Barung-Barung Balantai Selatan, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan dengan ini menerangkan sesungguhnya bahwa:</p>

    <p>Nama <strong>{{ $surat->nama_pemohon ?? '-' }}</strong>, NIK: <strong>{{ $surat->nik ?? '-' }}</strong>, yang bertempat tinggal di <strong>{{ $surat->alamat ?? '-' }}</strong>, Nagari Barung-Barung Balantai Selatan, Kecamatan Koto XI Tarusan, Kabupaten Pesisir Selatan, telah meninggal dunia.</p>

    <p>Adapun yang berhak menjadi ahli waris dari almarhum/almarhumah tersebut adalah:</p>

    @php
        // keterangan_tambahan: nama ahli waris dipisah koma, atau keterangan bebas
        $keterangan = $surat->keterangan_tambahan ?? '';
    @endphp

    <div class="tabel-ahliwaris">
        <table>
            <tr>
                <th style="width:30px">No</th>
                <th>Nama Ahli Waris</th>
                <th>Hubungan</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td style="text-align:center">1</td>
                <td>{{ $keterangan ?: '-' }}</td>
                <td>-</td>
                <td>-</td>
            </tr>
        </table>
    </div>

    <p>Demikianlah Surat Keterangan ini kami berikan dengan sebenarnya untuk dapat digunakan sebagaimana mestinya.</p>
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
