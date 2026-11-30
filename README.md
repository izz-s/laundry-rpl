# Sistem Informasi Pengelolaan Layanan Jasa Laundry

Aplikasi berbasis web yang dirancang untuk membantu pengelolaan operasional jasa laundry, mulai dari pendataan pelanggan, pencatatan transaksi, pemantauan status pengerjaan, pembayaran, hingga pembuatan laporan.

Project ini dikembangkan sebagai tugas kelompok mata kuliah Rekayasa Perangkat Lunak (RPL), Program Studi Sistem Informasi, Universitas Nusa Mandiri.

## Teknologi yang Digunakan

- Laravel 11.57.2
- PHP 8.2 atau lebih tinggi
- MySQL
- Blade Template Engine
- HTML, CSS, dan JavaScript
- Eloquent ORM
- Model-View-Controller (MVC)
- Git dan GitHub
- Laragon

Aplikasi menggunakan CSS dan JavaScript lokal sehingga tidak memerlukan instalasi NPM maupun proses build menggunakan Vite.

## Fitur Aplikasi

- Login dan logout.
- Dashboard.
- Pengelolaan data pelanggan.
- Pengelolaan jenis layanan laundry.
- Pencatatan transaksi laundry.
- Perhitungan biaya otomatis.
- Pencarian dan pemantauan pesanan.
- Pembaruan status pengerjaan.
- Riwayat perubahan status.
- Pencatatan pembayaran.
- Pencetakan nota transaksi.
- Laporan transaksi dan pendapatan.
- Pengelolaan pengguna dan hak akses.

## Hak Akses Pengguna

| Fitur | Pemilik Usaha | Petugas Laundry |
|---|---|---|
| Dashboard | Ya | Ya |
| Kelola pelanggan | Ya | Ya |
| Lihat layanan | Ya | Ya |
| Kelola layanan | Ya | Tidak |
| Transaksi laundry | Ya | Ya |
| Pembaruan status | Ya | Ya |
| Pembayaran | Ya | Ya |
| Cetak nota | Ya | Ya |
| Laporan | Ya | Tidak |
| Kelola pengguna | Ya | Tidak |

## Persyaratan Instalasi

Pastikan perangkat telah memiliki software berikut:

- Laragon: https://laragon.com/download
- Git: https://git-scm.com/download/win
- Composer: https://getcomposer.org/download/
- Visual Studio Code: https://code.visualstudio.com/download

Gunakan PHP minimal versi 8.2 dengan ekstensi yang diperlukan Laravel, termasuk PDO MySQL, Mbstring, DOM/XML, OpenSSL, dan Fileinfo.

## Instalasi Project

### 1. Clone Repository

Buka terminal Laragon, kemudian jalankan:

```bash
cd C:\laragon\www
git clone https://github.com/izz-s/laundry-rpl.git laundry
cd laundry
```

Pastikan sudah memiliki akses repository GitHub.

Apabila folder laundry sudah tersedia, lakukan backup atau ubah nama folder tersebut terlebih dahulu.

### 2. Instalasi Dependency

```bash
composer install
```

### 3. Konfigurasi Environment

Untuk CMD:

```bash
copy .env.example .env
```

Untuk PowerShell:

```powershell
Copy-Item .env.example .env
```

Kemudian generate application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buka Laragon dan klik Start All.

Buat database baru dengan nama `laundry` menggunakan HeidiSQL atau phpMyAdmin.

```sql
CREATE DATABASE IF NOT EXISTS laundry;
```

Sesuaikan konfigurasi pada file `.env`:

```env
APP_NAME=Laundry
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Sesuaikan username, password, dan port MySQL apabila menggunakan konfigurasi yang berbeda.

### 5. Import Database

Import file SQL yang tersedia pada:

```text
database/laundry.sql
```

Pastikan database tujuan bernama `laundry`. File SQL berisi struktur tabel, akun awal, dan data layanan awal.

Sebagai alternatif, database kosong dapat disiapkan menggunakan Laravel Migration dan Seeder:

```bash
php artisan migrate --seed
```

Gunakan salah satu metode saja, yaitu import SQL atau migration. Jangan menjalankan migration setelah melakukan import SQL pada database yang sama.

### 6. Menjalankan Aplikasi

```bash
php artisan optimize:clear
php artisan serve
```

Buka aplikasi melalui browser:

http://127.0.0.1:8000

## Akun Default

| Role | Username | Password |
|---|---|---|
| Pemilik Usaha | pemilik | Laundry123! |
| Petugas Laundry | petugas | Laundry123! |

Akun tersebut disediakan untuk kebutuhan pengembangan, pengujian, dan demonstrasi aplikasi.

Ubah password default sebelum menggunakan aplikasi pada lingkungan operasional nyata.

## Alur Bisnis Sistem

1. Pelanggan datang membawa cucian.
2. Petugas memeriksa atau menambahkan data pelanggan.
3. Petugas memilih jenis layanan serta memasukkan berat atau jumlah cucian.
4. Sistem menghitung total biaya dan menyimpan transaksi.
5. Petugas mencetak nota transaksi.
6. Petugas memperbarui status sesuai tahapan pengerjaan laundry.
7. Petugas mencatat pembayaran pelanggan.
8. Cucian diserahkan setelah pesanan siap diambil dan pembayaran lunas.
9. Sistem menyimpan riwayat transaksi sebagai data laporan.

### Tahapan Status Laundry

```text
Baru Diterima
      |
      v
   Diproses
      |
      v
    Selesai
      |
      v
 Siap Diambil
      |
      v
 Sudah Diambil
```

Setiap perubahan status dilakukan secara berurutan dan dicatat dalam riwayat status pesanan.

## Aturan Bisnis

- Setiap pesanan wajib memiliki pelanggan dan minimal satu detail layanan.
- Satu pesanan dapat memiliki beberapa jenis layanan.
- Total biaya dihitung berdasarkan harga layanan dan berat atau jumlah cucian.
- Harga transaksi dihitung kembali pada server.
- Estimasi penyelesaian mengikuti durasi layanan terlama apabila tidak diisi secara manual.
- Perubahan status laundry harus dilakukan secara berurutan.
- Pembayaran dapat dilakukan saat penerimaan maupun pengambilan cucian.
- Setiap pesanan hanya dapat memiliki satu pembayaran penuh.
- Sistem tidak mendukung pembayaran cicilan.
- Pesanan hanya dapat dikonfirmasi sebagai Sudah Diambil apabila berstatus Siap Diambil dan pembayaran telah lunas.
- Pembayaran Tunai, Transfer, dan QRIS merupakan pencatatan manual tanpa integrasi payment gateway.
- Pendapatan dihitung berdasarkan tanggal pembayaran.
- Layanan yang tidak digunakan lagi dapat dinonaktifkan tanpa menghilangkan riwayat transaksi.

## Struktur Project

```text
laundry/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── laundry.sql
├── public/
│   └── css/
│       └── laundry.css
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
└── README.md
```

## Arsitektur MVC

Aplikasi menerapkan arsitektur Model-View-Controller (MVC) untuk memisahkan pengelolaan data, antarmuka, dan logika aplikasi.

### Model

Model digunakan untuk mengelola data dan hubungan antartabel melalui Eloquent ORM.

- User
- Pelanggan
- Layanan
- Pesanan
- DetailPesanan
- RiwayatStatus
- Pembayaran

### View

View menggunakan Blade Template Engine untuk menampilkan antarmuka aplikasi kepada pengguna.

Seluruh file view berada pada direktori `resources/views/`.

### Controller

Controller bertanggung jawab menangani permintaan pengguna, validasi input, logika bisnis, dan pengelolaan respons aplikasi.

- AuthController
- DashboardController
- PelangganController
- LayananController
- PesananController
- PembayaranController
- LaporanController
- UserController

### Middleware

Middleware digunakan untuk mengatur autentikasi dan membatasi hak akses pengguna berdasarkan peran masing-masing.

## Struktur Database

Database terdiri atas tujuh tabel utama:

| Tabel | Keterangan |
|---|---|
| users | Menyimpan akun pengguna |
| pelanggan | Menyimpan data pelanggan |
| layanan | Menyimpan jenis layanan dan harga |
| pesanan | Menyimpan transaksi laundry |
| detail_pesanan | Menyimpan rincian layanan pesanan |
| riwayat_status | Menyimpan riwayat perubahan status |
| pembayaran | Menyimpan data pembayaran |

## Pemodelan Sistem

Perancangan sistem didokumentasikan menggunakan diagram berikut:

- Use Case Diagram.
- Activity Diagram.
- Sequence Diagram.
- Class Diagram.
- Component Diagram.
- Deployment Diagram.
- Entity Relationship Diagram (ERD).

Diagram digunakan untuk menggambarkan kebutuhan fungsional, alur bisnis, interaksi antarobjek, struktur aplikasi, arsitektur sistem, dan hubungan database.

## Ruang Lingkup

Aplikasi berfokus pada pengelolaan pelayanan jasa laundry, mulai dari penerimaan hingga pengambilan cucian oleh pelanggan.

Sistem tidak mencakup:

- Pengelolaan inventaris.
- Pembelian perlengkapan laundry.
- Layanan antar-jemput.
- Integrasi payment gateway.
- Portal atau akun pelanggan.

## Pengujian Sistem

Pengujian dilakukan menggunakan pendekatan White Box Testing dan Black Box Testing.

Skenario pengujian meliputi:

- Autentikasi pengguna.
- Validasi input pelanggan.
- Pembuatan transaksi.
- Perhitungan total biaya.
- Perubahan status laundry.
- Validasi pembayaran.
- Pencegahan pembayaran ganda.
- Konfirmasi pengambilan cucian.
- Pembatasan hak akses.
- Pembuatan laporan.

Automated testing dapat dijalankan menggunakan:

```bash
php artisan test
```

Pengujian otomatis memerlukan ekstensi PHP yang sesuai, termasuk PDO SQLite untuk konfigurasi pengujian in-memory.

Pastikan konfigurasi database pengujian terpisah dari database operasional sebelum menjalankan pengujian.

Hasil pengujian aktual didokumentasikan secara terpisah dalam laporan proyek.

## Memperbarui Project

Apabila terdapat pembaruan source code, jalankan perintah berikut:

```bash
cd C:\laragon\www\laundry
git pull origin main
php artisan optimize:clear
```

Apabila terdapat perubahan dependency, jalankan:

```bash
composer install
```

Jalankan kembali aplikasi:

```bash
php artisan serve
```

Tidak perlu melakukan clone atau import database ulang setiap terdapat pembaruan, kecuali terdapat instruksi khusus mengenai perubahan struktur database.

## Version Control

Repository:

https://github.com/izz-s/laundry-rpl

Git dan GitHub digunakan untuk mengelola versi source code, mendokumentasikan perubahan, serta mendukung kolaborasi anggota kelompok.

## Tim Pengembang

| Nama | NIM |
|---|---|
| Athfali Isma Zhafirah | 11250110 |
| Sabrina Kartika | 11250092 |
| Faiz Pratama | 11250089 |
| Naufal Aprianto Hermawan | 11250024 |
| Muhammad Rafli | 11250079 |

## Informasi Akademik

- Program Studi: Sistem Informasi
- Fakultas: Teknologi Informasi
- Universitas: Universitas Nusa Mandiri
- Mata Kuliah: Rekayasa Perangkat Lunak
- Tahun: 2026

Project ini dikembangkan untuk memenuhi tugas akademik sekaligus menerapkan konsep analisis kebutuhan, perancangan sistem, implementasi perangkat lunak, dan pengujian sistem informasi berbasis web.
