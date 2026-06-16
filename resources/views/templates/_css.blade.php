{{-- CSS Bersama untuk semua template surat --}}
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    html {
        font-family: "Times New Roman", Times, serif;
        font-size: 12pt;
        line-height: 1.5;
    }

    body {
        width: 210mm;
        min-height: 297mm;
        padding: 15mm 20mm 15mm 25mm;
        background: #fff;
        color: #000;
    }

    /* ── KOP ── */
    .kop {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 5px;
    }
    .kop img {
        width: 75px;
        height: 75px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .kop-teks { flex: 1; text-align: center; }
    .kop-teks p { margin: 0; font-weight: bold; }
    .kop-teks .t1 { font-size: 14pt; letter-spacing: 0.5px; }
    .kop-teks .t2 { font-size: 12pt; }
    .kop-teks .t3 { font-size: 12pt; }
    .kop-teks .alamat {
        font-size: 9pt;
        font-weight: normal;
        margin-top: 4px;
        letter-spacing: 0.3px;
    }
    .kop-kanan { width: 75px; flex-shrink: 0; }

    .garis-tipis { border-top: 1px solid #000; margin-bottom: 2px; }
    .garis-tebal { border-top: 4px solid #000; margin-bottom: 0; }

    /* ── JUDUL ── */
    .judul {
        text-align: center;
        font-size: 13pt;
        font-weight: bold;
        text-decoration: underline;
        text-transform: uppercase;
        margin: 16px 0 3px;
        letter-spacing: 1px;
    }
    .nomor {
        text-align: center;
        font-size: 11pt;
        margin-bottom: 14px;
    }

    /* ── ISI ── */
    .isi p {
        text-align: justify;
        margin-bottom: 8px;
        font-size: 11.5pt;
        line-height: 1.6;
    }
    .underline { text-decoration: underline; }

    /* ── TABEL DATA ── */
    .tabel-data { margin: 6px 0 8px 10px; }
    .tabel-data table { border-collapse: collapse; }
    .tabel-data td {
        padding: 1px 0;
        vertical-align: top;
        font-size: 11.5pt;
        line-height: 1.5;
    }
    .tabel-data .col-label { width: 155px; white-space: nowrap; }
    .tabel-data .col-titik { width: 15px; text-align: center; padding: 1px 4px; }
    .tabel-data .col-isi { }

    /* ── TANDA TANGAN ── */
    .ttd-wrap {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-top: 25px;
    }
    .ttd-kiri { width: 40%; }
    .ttd-kiri p { font-size: 11.5pt; margin-bottom: 3px; }
    .ttd-kiri .garis-nama {
        margin-top: 65px;
        border-top: 1px solid #000;
        width: 150px;
    }

    .ttd-kanan { width: 55%; text-align: center; }
    .ttd-kanan p { font-size: 11.5pt; margin-bottom: 2px; }
    .ttd-kanan img.ttd-img {
        display: block;
        margin: 4px auto;
        width: 160px;
        height: 60px;
        object-fit: contain;
    }
    .ttd-kanan .nama-wali {
        font-weight: bold;
        text-decoration: underline;
        font-size: 11.5pt;
        margin-top: 2px;
    }

    /* ── PRINT ── */
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm 20mm 15mm 25mm;
        }
        html, body { width: 100%; padding: 0; margin: 0; }
        .no-print { display: none !important; }
    }
</style>
