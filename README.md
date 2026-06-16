<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Sistem Manajemen Surat Nagari Barung Barung Belantai Selatan

Aplikasi web untuk mengelola surat-menyurat di Pemerintah Nagari Barung Barung Belantai Selatan, Kecamatan Koto IX Tarusan, Kabupaten Pesisir Selatan, Provinsi Sumatera Barat.

## Fitur Utama

- **Manajemen Surat**: Membuat, mengedit, melihat, dan mencetak berbagai jenis surat keterangan
- **Template Surat**: Mengelola template untuk berbagai jenis surat resmi
- **Manajemen Pengguna**: CRUD pengguna dengan sistem role-based access
- **Dashboard**: Statistik dan monitoring aktivitas surat real-time
- **Laporan**: Laporan surat dan statistik komprehensif

## Jenis Surat yang Didukung

1. **Surat Keterangan Tidak Mampu** - Untuk keperluan bantuan sosial
2. **Surat Keterangan Domisili** - Untuk keperluan administrasi kependudukan
3. **Surat Keterangan Usaha** - Untuk keperluan perizinan usaha
4. **Surat Keterangan Miskin** - Untuk keperluan bantuan dan dispensasi

## Teknologi yang Digunakan

- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: AdminLTE 3 dengan Bootstrap
- **Authentication**: Laravel Auth dengan custom middleware
- **PDF Generation**: Browser print functionality

## Informasi Geografis

- **Nagari**: Barung Barung Belantai Selatan
- **Kecamatan**: Koto IX Tarusan
- **Kabupaten**: Pesisir Selatan
- **Provinsi**: Sumatera Barat
- **Alamat Kantor**: Jl. Raya Padang - Painan Km 45
- **Email**: barungbarungbelantaiselatan@gmail.com
- **Kode Pos**: 25654

## Instalasi

1. Clone repository
```bash
git clone [repository-url]
cd barung-barung-belantai-selatan
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`
```env
DB_DATABASE=dbbarungbarungbelantaiselatan
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migrasi dan seeder
```bash
php artisan migrate
php artisan db:seed
```

6. Jalankan aplikasi
```bash
php artisan serve
npm run dev
```

## Akun Default

Setelah menjalankan seeder, akun berikut akan tersedia:

- **Admin**: admin@barungbarungbelantaiselatan.com / admin123
- **Wali Nagari**: walinagari@barungbarungbelantaiselatan.com / wali123 (Hendro Wardani S.Or)
- **Sekretaris**: sekretaris@barungbarungbelantaiselatan.com / sekretaris123
- **Bendahara**: bendahara@barungbarungbelantaiselatan.com / bendahara123

## Format Nomor Surat

Sistem menggunakan format nomor surat: `XXX/YYY/Nag-BBBS/MM-YYYY`

Dimana:
- `XXX`: Nomor urut surat
- `YYY`: Kode jenis surat (001=Usaha, 180=Tidak Mampu, 003=Domisili, 004=Miskin)
- `Nag-BBBS`: Kode Nagari Barung Barung Belantai Selatan
- `MM`: Bulan dalam angka Romawi
- `YYYY`: Tahun

## Struktur Project

```
├── app/
│   ├── Http/Controllers/Admin/    # Controller untuk admin
│   ├── Models/                    # Model Eloquent
│   └── Http/Middleware/           # Custom middleware
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
├── resources/views/
│   ├── admin/                     # Views admin
│   └── templates/                 # Template surat
└── routes/
    └── web.php                    # Route definitions
```

## Kontribusi

Untuk berkontribusi pada project ini:

1. Fork repository
2. Buat feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## License

Project ini menggunakan [MIT license](https://opensource.org/licenses/MIT).

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.
