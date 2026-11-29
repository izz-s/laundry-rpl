# Sistem Informasi Pengelolaan Layanan Jasa Laundry

Laravel 11.57.2 / PHP >= 8.2 / Blade / CSS lokal / MySQL. Project berasal dari skeleton Laravel 11 yang diberikan. Tidak perlu npm atau Vite untuk menjalankan tampilan.

## Instalasi (Laragon)
1. Ekstrak folder `laundry` ke `C:\laragon\www\laundry`. Jangan timpa project lama tanpa backup.
2. Start All di Laragon. Buat database **kosong** bernama `laundry_rpl` di HeidiSQL/phpMyAdmin. Jika database dari project PHP lama sudah ada, buat database baru misalnya `laundry_laravel` dan ganti DB_DATABASE di .env.
3. Buka terminal Laragon, masuk folder tersebut. Jalankan:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Untuk CMD, gunakan `copy .env.example .env` sebagai pengganti Copy-Item. Vendor sudah disertakan dari ZIP pengguna. Jika vendor tidak cocok dengan PHP lokal, jalankan `composer install`.

Buka http://127.0.0.1:8000. Default MySQL: root, password kosong, port 3306. Sesuaikan .env jika berbeda. PHP lokal perlu ekstensi standar Laravel termasuk PDO MySQL, mbstring, DOM/XML, openssl, fileinfo.

### Alternatif SQL
Boleh import `database/laundry.sql` ke database kosong `laundry_rpl` (SQL membuat database). Setelah menyalin .env dan menjalankan key:generate, langsung `php artisan serve`. **Jangan menjalankan migrate --seed setelah import SQL** karena tabel sudah dibuat dan data akun/layanan sudah ada. Disarankan menggunakan migrasi Laravel agar riwayat migrasi tercatat. SQL tidak menghapus data yang ada.

## Akun awal
- pemilik / Laundry123!
- petugas / Laundry123!

Ubah password default melalui menu pengguna sebelum pemakaian nyata. Tidak ada akun pelanggan. Data layanan awal disediakan; tambahkan pelanggan dari menu pelanggan.

## Alur demo
1. Login petugas, tambah pelanggan.
2. Buat transaksi dengan satu atau beberapa layanan. Harga dihitung ulang di server; estimasi mengikuti layanan terlama jika kosong.
3. Cetak nota dan ubah status: Baru Diterima -> Diproses -> Selesai -> Siap Diambil.
4. Catat pembayaran penuh (Tunai/Transfer/QRIS hanya pencatatan manual), lalu ubah status ke Sudah Diambil. Pembayaran juga bisa dilakukan saat penerimaan.
5. Login pemilik dan buka laporan. Pendapatan dihitung berdasarkan tanggal pembayaran, bukan tanggal masuk pesanan.

## Struktur MVC
- `app/Models`: 7 model Eloquent, mengikuti tabel laporan.
- `app/Http/Controllers`: 8 controller sesuai fitur.
- `app/Http/Middleware/Pemilik.php`: pembatasan menu pemilik.
- `resources/views`: Blade layout dan halaman fitur.
- `routes/web.php`: rute GET/POST/PUT/PATCH.
- `database/migrations`: skema tujuh tabel bisnis; Laravel menambahkan tabel tracking `migrations` ketika memakai migrasi.
- `database/seeders`: akun dan harga awal.
- `public/css/laundry.css`: styling lokal, tanpa CDN.

## Keputusan implementasi
Sesuai teks laporan halaman 17, satu pesanan memiliki nol atau satu pembayaran. ERD sketsa menunjukkan 1:M, sehingga ini perlu diselaraskan nanti. Sistem hanya menerima satu pelunasan penuh, bukan cicilan. Tidak ada pengelolaan inventaris, pengantaran, payment gateway atau portal pelanggan. Data master yang telah dipakai dipertahankan demi riwayat transaksi; layanan bisa dinonaktifkan. Cetak laporan mencetak halaman rekap yang sedang ditampilkan (bukan ekspor seluruh data).

## Verifikasi
- `php artisan --version`: Laravel Framework 11.57.2.
- `php artisan route:list --except-vendor`: 29 rute terdaftar.
- Pemeriksaan sintaks PHP aplikasi/migrasi/controller dan kompilasi Blade langsung: lolos.
- `php artisan view:cache` tidak berhasil di lingkungan pembuatan karena ekstensi DOM tidak tersedia. Ini bukan hasil uji browser.
- Pengujian HTTP dan database belum dijalankan karena PHP lingkungan pembuatan tidak memiliki PDO MySQL/SQLite dan DOM. Jalankan `php artisan test` di Laragon dengan PDO SQLite + ekstensi PHPUnit tersedia; skenario menggunakan SQLite in-memory agar tidak menghapus database MySQL. Uji manual juga diperlukan pada MySQL.
