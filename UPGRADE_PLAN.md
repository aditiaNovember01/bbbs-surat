# 🏗️ Rencana Upgrade Sistem BBBS Surat

**Project:** Sistem Manajemen Surat Nagari Barung-Barung Balantai Selatan
**Tanggal Rencana:** Juni 2026
**Versi Sekarang:** 1.0 → **Target:** 2.0

---

## ✅ Status Pengerjaan

| # | Fitur | Status |
|---|-------|--------|
| 1 | Data Master Warga + Auto-fill Surat | ✅ Selesai |
| 2 | Tanda Tangan Digital di Setiap Surat | ✅ Selesai (menunggu upload file TTD) |
| 3 | Template Surat WYSIWYG Editor | ✅ Selesai |
| 4 | Semua 11 Template Surat Resmi | ✅ Selesai |
| 5 | Nomor Surat Format Resmi Nagari | ✅ Selesai |
| 6 | Kop Surat Sesuai Dokumen Asli | ✅ Selesai |

---

## 📋 Koreksi Penting dari Dokumen Asli

Berdasarkan file contoh surat di `folder-surat/`, ditemukan beberapa koreksi:

| Field | Sebelum (salah) | Sesudah (benar) |
|-------|-----------------|-----------------|
| Nama Instansi | PEMERINTAH DAERAH KABUPATEN PESISIR SELATAN | PEMERINTAH KABUPATEN PESISIR SELATAN |
| Kecamatan | KOTO IX TARUSAN | **KOTO XI TARUSAN** |
| Nama Nagari | BARUNG BARUNG BELANTAI SELATAN | **BARUNG-BARUNG BALANTAI SELATAN** |
| Nama Wali Nagari | HENDRO WARDANI S.Or | **HENDRO PUTRA MARDANI, S.Or** |
| Format Nomor | 470/001/Nag-BBBS/VI-2026 | **140/01/WN.BBBS/KODE/VI-2026** |

---

## 📄 11 Template Surat yang Tersedia

| No | Jenis Surat | File Template | Kode Nomor |
|----|-------------|---------------|------------|
| 1  | Surat Keterangan Tidak Mampu | `surat-keterangan-tidak-mampu.blade.php` | SKTM |
| 2  | Surat Keterangan Miskin | `surat-keterangan-miskin.blade.php` | SKM |
| 3  | Surat Keterangan Domisili | `surat-keterangan-domisili.blade.php` | SKD |
| 4  | Surat Keterangan Usaha | `surat-keterangan-usaha.blade.php` | SKU |
| 5  | Surat Keterangan Meninggal Dunia | `surat-keterangan-meninggal-dunia.blade.php` | SKMD |
| 6  | Surat Keterangan Kehilangan | `surat-keterangan-kehilangan.blade.php` | SKK |
| 7  | Surat Keterangan Penghasilan | `surat-keterangan-penghasilan.blade.php` | SKP |
| 8  | Surat Keterangan Penghasilan Orang Tua | `surat-keterangan-penghasilan-orang-tua.blade.php` | SKPOT |
| 9  | Surat Keterangan Ahli Waris | `surat-keterangan-ahli-waris.blade.php` | SKAW |
| 10 | Surat Keterangan Tidak Memiliki Rumah | `surat-keterangan-tidak-memiliki-rumah.blade.php` | SKTR |
| 11 | Surat Keterangan Kepemilikan Tanaman | `surat-keterangan-kepemilikan-tanaman.blade.php` | SKKT |

---

## 📐 Format Nomor Surat Resmi

```
140 / [urut per jenis per tahun] / WN.BBBS / [KODE] / [BULAN_ROMAWI]-[TAHUN]

Contoh:
140/01/WN.BBBS/SKMD/I-2026   → Surat Keterangan Meninggal Dunia ke-1 Januari 2026
140/05/WN.BBBS/SKD/V-2026    → Surat Keterangan Domisili ke-5 Mei 2026
140/03/WN.BBBS/SKU/III-2026  → Surat Keterangan Usaha ke-3 Maret 2026
```

---

## 🏛️ Kop Surat Resmi

```
Logo Pesisir Selatan  |  PEMERINTAH KABUPATEN PESISIR SELATAN
                          KECAMATAN KOTO XI TARUSAN
                          NAGARI BARUNG-BARUNG BALANTAI SELATAN
                      |  Jln.Raya Padang - Painan Km 45  |  Telp (0756)  |  Kode Pos: 25654
──────────────────────────────────────────────────────────────
████████████████████████████████████████████████████████████
```

---

## 🗂️ File yang Sudah Dibuat / Diubah

### File Baru
```
database/migrations/2025_08_04_000001_create_warga_table.php        ✅
database/migrations/2025_08_04_000002_add_warga_id_to_surat_table.php ✅
app/Models/Warga.php                                                  ✅
app/Http/Controllers/Admin/WargaController.php                        ✅
resources/views/admin/warga/index.blade.php                           ✅
resources/views/admin/warga/create.blade.php                          ✅
resources/views/admin/warga/edit.blade.php                            ✅
resources/views/admin/warga/show.blade.php                            ✅
resources/views/templates/_kop.blade.php      ← partial kop surat     ✅
resources/views/templates/_css.blade.php      ← CSS bersama           ✅
resources/views/templates/surat-keterangan-tidak-mampu.blade.php      ✅
resources/views/templates/surat-keterangan-miskin.blade.php           ✅
resources/views/templates/surat-keterangan-domisili.blade.php         ✅
resources/views/templates/surat-keterangan-usaha.blade.php            ✅
resources/views/templates/surat-keterangan-meninggal-dunia.blade.php  ✅
resources/views/templates/surat-keterangan-kehilangan.blade.php       ✅
resources/views/templates/surat-keterangan-penghasilan.blade.php      ✅
resources/views/templates/surat-keterangan-penghasilan-orang-tua.blade.php ✅
resources/views/templates/surat-keterangan-ahli-waris.blade.php       ✅
resources/views/templates/surat-keterangan-tidak-memiliki-rumah.blade.php  ✅
resources/views/templates/surat-keterangan-kepemilikan-tanaman.blade.php   ✅
public/assets/images/ttd/                     ← folder TTD (kosong, perlu upload file) ⚠️
```

### File yang Diubah
```
app/Http/Controllers/Admin/SuratController.php   ← support 11 jenis surat + nomor format resmi ✅
app/Models/Surat.php                             ← relasi ke warga ✅
routes/web.php                                   ← route warga + search API ✅
resources/views/admin/layouts/app.blade.php      ← menu Data Warga di sidebar ✅
resources/views/admin/surat/create.blade.php     ← live search warga + 11 jenis surat ✅
resources/views/admin/surat/edit.blade.php       ← 11 jenis surat ✅
resources/views/admin/surat/show.blade.php       ← preview via iframe ✅
resources/views/admin/template-surat/create.blade.php ← Quill WYSIWYG editor ✅
resources/views/admin/template-surat/edit.blade.php   ← Quill WYSIWYG editor ✅
```

---

## ⚠️ Yang Masih Perlu Dilakukan (Manual)

### 1. Upload File Tanda Tangan
Simpan file gambar TTD Wali Nagari ke:
```
public/assets/images/ttd/ttd-wali-nagari.png
```
- Format: PNG (transparan lebih baik)
- Ukuran rekomendasi: 300×100px
- File ini sudah pernah dikirim via chat sebagai gambar

### 2. Jalankan Migrasi
```bash
php artisan migrate
```
Untuk membuat tabel `warga` dan kolom `warga_id` di tabel `surat`.

---

## 📌 Catatan Teknis

- **Framework:** Laravel 12 + Bootstrap 5 (custom layout, bukan AdminLTE template)
- **Database:** MySQL via Laragon
- **Nomor Surat:** Dihitung per jenis surat per tahun (urutan terpisah antar jenis)
- **Kop Surat:** Partial `_kop.blade.php` dipakai semua template (DRY principle)
- **CSS Surat:** Partial `_css.blade.php` dipakai semua template (konsisten)
- **Print:** Browser native print / Save as PDF — 1 halaman A4
- **TTD:** `asset('assets/images/ttd/ttd-wali-nagari.png')` — fallback `visibility:hidden` jika file tidak ada
- **WYSIWYG:** Quill.js 1.3.7 via CDN untuk editor template surat
- **Auto-fill:** Fetch API AJAX → endpoint `GET /admin/warga/search?q=`

---

*Dokumen ini diperbarui: Juni 2026*
